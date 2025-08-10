<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    // Add one image to a product
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'image'    => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'color_id' => 'required|exists:colors,id',
            'is_main'  => 'sometimes|boolean',
        ]);

        $path = $request->file('image')->store("products/{$product->id}", 'public');

        $image = ProductImage::create([
            'product_id' => $product->id,
            'color_id'   => $request->color_id,
            'path'       => $path,
            'is_main'    => (bool) ($request->is_main ?? false),
        ]);

        // If this was marked main, clear other mains for the same product
        if ($image->is_main) {
            ProductImage::where('product_id', $product->id)
                ->where('id', '!=', $image->id)
                ->update(['is_main' => false]);
        } else {
            // Ensure exactly one main image exists
            $this->ensureSingleMain($product->id);
        }

        return back()->with('success', 'تم إضافة الصورة بنجاح');
    }

    // Set image as main (shallow route: product-images/{image}/set-main)
    public function setAsMain(ProductImage $image)
    {
        ProductImage::where('product_id', $image->product_id)->update(['is_main' => false]);
        $image->update(['is_main' => true]);

        return back()->with('success', 'تم تحديث الصورة الرئيسية');
    }

    // Soft delete an image (don’t touch the product)
    public function destroy(ProductImage $image)
    {
        // Prevent deleting the last remaining image
        $currentCount = $image->product->images()->count();
        if ($currentCount <= 1) {
            return back()->withErrors(['image' => 'لا يمكن حذف آخر صورة للمنتج']);
        }

        $wasMain   = (bool) $image->is_main;
        $productId = (int) $image->product_id;

        // Soft delete only the image record
        $image->delete();

        // If we removed the main image, promote another one deterministically
        if ($wasMain) {
            $this->promoteAnotherMain($productId);
        } else {
            // Still guarantee exactly one main (in case of prior data issues)
            $this->ensureSingleMain($productId);
        }

        return back()->with('success', 'تم حذف الصورة بنجاح');
    }

    // =========================
    // Trash / Restore / Force Delete
    // =========================

    public function trashed()
    {
        $images = ProductImage::onlyTrashed()
            ->with(['product', 'color'])
            ->latest('deleted_at')
            ->paginate(15);

        return view('admin.product_images.trashed', compact('images'));
    }

    public function restore($id)
    {
        $image = ProductImage::onlyTrashed()->findOrFail($id);

        // If the original file is missing, still restore the DB row but inform user
        if ($image->path && !Storage::disk('public')->exists($image->path)) {
            $image->restore();

            return redirect()
                ->route('admin.product_images.trashed')
                ->with('success', 'تم استعادة السجل، لكن الملف غير موجود على الخادم');
        }

        $image->restore();

        // After restoring, make sure exactly one main exists for the product
        $this->ensureSingleMain($image->product_id);

        return redirect()
            ->route('admin.product_images.trashed')
            ->with('success', 'تم استعادة الصورة بنجاح');
    }

    public function forceDelete($id)
    {
        $image = ProductImage::onlyTrashed()->findOrFail($id);

        if ($image->path && Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }

        $productId = (int) $image->product_id;
        $image->forceDelete();

        // After permanent deletion, still ensure one main remains (if any images remain)
        $this->ensureSingleMain($productId);

        return redirect()
            ->route('admin.product_images.trashed')
            ->with('success', 'تم حذف الصورة نهائيًا');
    }

    // -------------------
    // Helpers
    // -------------------

    // Ensure there is exactly one main image for the product (if any images exist)
    private function ensureSingleMain(int $productId): void
    {
        $images = ProductImage::where('product_id', $productId)->get();
        if ($images->isEmpty()) {
            return;
        }

        $mains = $images->where('is_main', true);

        if ($mains->count() === 0) {
            // Pick the newest image as main
            $images->sortByDesc('id')->first()->update(['is_main' => true]);
            return;
        }

        if ($mains->count() > 1) {
            // Keep the newest "main", unset the rest
            $keep = $mains->sortByDesc('id')->first()->id;
            ProductImage::where('product_id', $productId)
                ->where('id', '!=', $keep)
                ->where('is_main', true)
                ->update(['is_main' => false]);
        }
    }

    // If the main image was removed, promote another one
    private function promoteAnotherMain(int $productId): void
    {
        $candidate = ProductImage::where('product_id', $productId)
            ->orderByDesc('id')
            ->first();

        if ($candidate && !$candidate->is_main) {
            $candidate->update(['is_main' => true]);
        }
    }
}

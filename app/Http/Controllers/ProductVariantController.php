<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    // Update variant stock
    public function updateStock(Request $request, ProductVariant $variant)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
            'is_unlimited' => 'sometimes|boolean'
        ]);

        $variant->update([
            'quantity' => $request->quantity,
            'is_unlimited' => $request->is_unlimited ?? false
        ]);

        return back()->with('success', 'تم تحديث المخزون بنجاح');
    }

    // Add new variant
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'color_id' => 'required|exists:colors,id',
            'size_id' => 'required|exists:sizes,id',
            'quantity' => 'required|integer|min:0',
            'is_unlimited' => 'sometimes|boolean',
            'sku' => 'required|string|unique:product_variants,sku'
        ]);

        // Check for duplicate (color + size) for this product
        $exists = ProductVariant::where('product_id', $product->id)
            ->where('color_id', $request->color_id)
            ->where('size_id', $request->size_id)
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'variant' => 'هذا التركيب (لون + مقاس) موجود مسبقاً'
            ]);
        }

        ProductVariant::create([
            'product_id' => $product->id,
            'color_id' => $request->color_id,
            'size_id' => $request->size_id,
            'quantity' => $request->quantity,
            'is_unlimited' => $request->is_unlimited ?? false,
            'sku' => $request->sku
        ]);

        return back()->with('success', 'تم إضافة المتغير بنجاح');
    }

    // Soft delete variant
    public function destroy(ProductVariant $variant)
    {
       
        $variant->delete();
        return back()->with('success', 'تم حذف المتغير بنجاح');
    }

    // =========================
    // Trash / Restore / Force Delete
    // =========================

    // List trashed variants
    public function trashed()
    {
        $variants = ProductVariant::onlyTrashed()
            ->with(['product', 'color', 'size'])
            ->latest('deleted_at')
            ->paginate(15);

        return view('admin.product_variants.trashed', compact('variants'));
    }

    // Restore a trashed variant
    public function restore($id)
    {
        $variant = ProductVariant::onlyTrashed()->findOrFail($id);
        $variant->restore();

        return redirect()->route('admin.product_variants.trashed')
            ->with('success', 'تم استعادة المتغير بنجاح');
    }

    // Permanently delete a trashed variant
    public function forceDelete($id)
    {
        $variant = ProductVariant::onlyTrashed()->findOrFail($id);

       

        $variant->forceDelete();

        return redirect()->route('admin.product_variants.trashed')
            ->with('success', 'تم حذف المتغير نهائيًا');
    }
}

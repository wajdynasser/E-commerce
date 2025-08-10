<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Supplier;
use App\Models\Color;
use App\Models\Size;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // ===============================
    // Listing / read
    // ===============================

    public function index(Request $request)
    {
        $products = Product::with(['brand', 'categories', 'images', 'mainImage'])
            ->withCount('variants')
            ->withSum('variants as total_stock', 'quantity')
            ->orderByDesc('created_at')
            ->paginate(12);

        $categories = Category::where('is_active', 1)->orderBy('name')->get();
        $brands     = Brand::where('is_active', 1)->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'brands'));
    }

    // ProductController@create
    public function create()
    {
        $brands    = Brand::active()->get();
        $suppliers = Supplier::active()->get();
        $colors    = Color::all();
        $sizes     = Size::all();

        $defaultSupplierId = old('supplier_id'); // nothing selected yet
        $categories = collect(); // <- start empty

        if ($defaultSupplierId) {
            $categories = Category::with('children')
                ->whereNull('parent_id')
                ->where('supplier_id', $defaultSupplierId)
                ->active()
                ->orderBy('name')
                ->get();
        }

        return view('admin.products.create', compact(
            'brands',
            'suppliers',
            'colors',
            'sizes',
            'categories',
            'defaultSupplierId'
        ));
    }

    public function categoriesBySupplier(Supplier $supplier)
    {
        return Category::with('children')
            ->whereNull('parent_id')
            ->where('supplier_id', $supplier->id)
            ->active()
            ->orderBy('name')
            ->get();
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        $product = Product::create($validated);

        // Categories
        $product->categories()->sync($validated['categories']);

        // ✅ Basic size (compact UI)
        if (($validated['size_type'] ?? null) === 'basic' && !empty($validated['basic_size_id'])) {
            $product->sizes()->sync([$validated['basic_size_id']]);
        } else {
            $product->sizes()->sync([]);
        }

        // Create variants (expects color_id, size_id, quantity, sku, is_unlimited)
        $this->createVariants($product, $validated['variants']);

        // Upload images (expects file, color_id, is_main)
        $this->uploadImages($product, $validated['images']);

        // Guarantee exactly one main image exists
        $this->ensureSingleMainImage($product->id);

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'تم إضافة المنتج بنجاح');
    }

    public function show(Product $product)
    {
        $product->load([
            'brand',
            'supplier',
            'categories',
            'variants.color',
            'variants.size',
            'images',
            'mainImage',
            'sizes', // 👈 load sizes for the compact UI state if needed
        ]);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load(['categories', 'variants.color', 'variants.size', 'images.color', 'sizes']); // 👈 sizes

        $brands    = Brand::active()->get();
        $suppliers = Supplier::active()->get();
        $colors    = Color::all();
        $sizes     = Size::all();

        // ✅ parents only, for THIS product's supplier, with children
        $categories = Category::with(['children' => function ($q) {
            $q->active()->orderBy('name');
        }])
            ->whereNull('parent_id')
            ->where('supplier_id', $product->supplier_id)
            ->active()
            ->orderBy('name')
            ->get();

        return view('admin.products.edit', compact(
            'product',
            'brands',
            'suppliers',
            'colors',
            'sizes',
            'categories'
        ));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProductForUpdate($request, $product);

        // Basic fields
        $product->update([
            'name'              => $validated['name'],
            'description'       => $validated['description'] ?? null,
            'brand_id'          => $validated['brand_id'],
            'supplier_id'       => $validated['supplier_id'],
            'cost_price'        => $validated['cost_price'],
            'selling_price'     => $validated['selling_price'],
            'fabric_type'       => $validated['fabric_type'] ?? null,
            'care_instructions' => $validated['care_instructions'] ?? null,
            'is_active'         => (bool)($validated['is_active'] ?? false),
        ]);

        // Categories
        $product->categories()->sync($validated['categories']);

        // ✅ Basic size (compact UI)
        if (($validated['size_type'] ?? null) === 'basic' && !empty($validated['basic_size_id'])) {
            $product->sizes()->sync([$validated['basic_size_id']]);
        } else {
            $product->sizes()->sync([]);
        }

        // Update existing variants (keyed by id)
        if (!empty($validated['variants'])) {
            foreach ($validated['variants'] as $variantId => $data) {
                $variant = $product->variants()->find($variantId);
                if ($variant) {
                    $variant->update([
                        'quantity'     => $data['quantity'],
                        'is_unlimited' => (bool)($data['is_unlimited'] ?? false),
                        'sku'          => $data['sku'],
                    ]);
                }
            }
        }

        // Create new variants (array of rows with color_id/size_id/quantity/sku/is_unlimited)
        if (!empty($validated['new_variants'])) {
            $this->createVariants($product, $validated['new_variants']);
        }

        // Upload new images (if any)
        if (!empty($validated['new_images'])) {
            $this->uploadImages($product, $validated['new_images']);
        }

        // After any image changes, guarantee exactly one main image
        $this->ensureSingleMainImage($product->id);

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'تم تحديث المنتج بنجاح');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم نقل المنتج إلى الأرشيف');
    }

    public function trashed()
    {
        $products = Product::onlyTrashed()
            ->with(['brand', 'supplier'])
            ->orderByDesc('deleted_at')
            ->paginate(12);

        return view('admin.products.trashed', compact('products'));
    }

    public function restore($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'تم استعادة المنتج بنجاح');
    }

    public function forceDelete($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);

        // delete image files + image rows (including soft-deleted)
        foreach ($product->images()->withTrashed()->get() as $image) {
            if ($image->path && Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }
            $image->forceDelete();
        }

        // delete variants (including soft-deleted)
        $product->variants()->withTrashed()->forceDelete();

        // detach categories (cleanup)
        $product->categories()->detach();

        // finally delete product
        $product->forceDelete();

        return redirect()
            ->route('admin.products.trashed')
            ->with('success', 'تم حذف المنتج نهائيًا');
    }

    // ===============================
    // Validation
    // ===============================

    /** Create rules */
    private function validateProduct(Request $request, $productId = null)
    {
        $rules = [
            'name'               => 'required|string|max:255',
            'description'        => 'required|string',
            'brand_id'           => 'required|exists:brands,id',
            'supplier_id'        => 'required|exists:suppliers,id',
            'cost_price'         => 'required|numeric|min:0',
            'selling_price'      => 'required|numeric|min:0|gt:cost_price',
            'fabric_type'        => 'required|in:cotton,polyester,silk,wool,denim',
            'care_instructions'  => 'required|in:machine_wash,hand_wash,dry_clean',
            'is_active'          => 'sometimes|boolean',

            'categories'         => 'required|array|min:1',
            'categories.*'       => 'exists:categories,id',

            // Sizes (compact UI)
            'size_type'          => 'required|in:basic,length_width,numeric',
            'basic_size_id'      => 'nullable|required_if:size_type,basic|exists:sizes,id',
            'length'             => 'nullable|required_if:size_type,length_width|numeric|min:0',
            'width'              => 'nullable|required_if:size_type,length_width|numeric|min:0',
            'numeric_size'       => 'nullable|required_if:size_type,numeric|numeric|min:0',

            // Variants (create)
            'variants'                   => 'required|array|min:1',
            'variants.*.color_id'        => 'required|exists:colors,id',
            'variants.*.size_id'         => 'required|exists:sizes,id',
            'variants.*.quantity'        => 'required|integer|min:0',
            'variants.*.is_unlimited'    => 'sometimes|boolean',
            'variants.*.sku'             => [
                'required',
                'string',
                Rule::unique('product_variants', 'sku')->ignore($productId, 'product_id'),
            ],

            // Images (create)
            'images'                     => 'required|array|min:1',
            'images.*.file'              => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'images.*.color_id'          => 'required|exists:colors,id',
            'images.*.is_main'           => 'sometimes|boolean',
            'images.*.main_price'        => 'nullable|numeric|min:0',
        ];

        $validated = $request->validate($rules, [
            'selling_price.gt'      => 'يجب أن يكون سعر البيع أكبر من سعر التكلفة',
            'variants.*.sku.unique' => 'SKU مكرر للحجم: :input',
        ]);

        // Supplier-category compatibility
        $supplierCategories = Category::where('supplier_id', $validated['supplier_id'])
            ->pluck('id')->toArray();

        foreach ($validated['categories'] as $categoryId) {
            if (!in_array($categoryId, $supplierCategories)) {
                return back()->withErrors([
                    'categories' => 'الفئة المحددة غير مرتبطة بالمورد المختار'
                ])->withInput();
            }
        }

        // Unique color-size combos (create)
        $variants = collect($validated['variants']);
        $unique   = $variants->unique(fn($v) => $v['color_id'] . '-' . $v['size_id']);
        if ($unique->count() !== $variants->count()) {
            return back()->withErrors([
                'variants' => 'يوجد تكرار في تركيبات اللون والمقاس'
            ])->withInput();
        }

        // Ensure at least one main image in payload
        $hasMain = collect($validated['images'])->contains('is_main', true);
        if (!$hasMain) {
            return back()->withErrors([
                'images' => 'يجب تحديد صورة رئيسية واحدة على الأقل'
            ])->withInput();
        }

        return $validated;
    }

    /** Update rules matching the edit form payload */
    private function validateProductForUpdate(Request $request, Product $product)
    {
        $rules = [
            'name'               => 'required|string|max:255',
            'description'        => 'nullable|string',
            'brand_id'           => 'required|exists:brands,id',
            'supplier_id'        => 'required|exists:suppliers,id',
            'cost_price'         => 'required|numeric|min:0',
            'selling_price'      => 'required|numeric|min:0|gt:cost_price',
            'fabric_type'        => 'nullable|in:cotton,polyester,silk,wool,denim',
            'care_instructions'  => 'nullable|in:machine_wash,hand_wash,dry_clean',
            'is_active'          => 'sometimes|boolean',

            'categories'         => 'required|array|min:1',
            'categories.*'       => 'exists:categories,id',

            // Sizes (compact UI)
            'size_type'          => 'required|in:basic,length_width,numeric',
            'basic_size_id'      => 'nullable|required_if:size_type,basic|exists:sizes,id',
            'length'             => 'nullable|required_if:size_type,length_width|numeric|min:0',
            'width'              => 'nullable|required_if:size_type,length_width|numeric|min:0',
            'numeric_size'       => 'nullable|required_if:size_type,numeric|numeric|min:0',

            // existing variants keyed by id
            'variants'                   => 'sometimes|array',
            'variants.*.quantity'        => 'required|integer|min:0',
            'variants.*.is_unlimited'    => 'sometimes|boolean',
            'variants.*.sku'             => 'required|string',

            // new variants
            'new_variants'               => 'sometimes|array|min:1',
            'new_variants.*.color_id'    => 'required|exists:colors,id',
            'new_variants.*.size_id'     => 'required|exists:sizes,id',
            'new_variants.*.quantity'    => 'required|integer|min:0',
            'new_variants.*.is_unlimited' => 'sometimes|boolean',
            'new_variants.*.sku'         => 'required|string|unique:product_variants,sku',

            // new images only
            'new_images'                 => 'sometimes|array|min:1',
            'new_images.*.file'          => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'new_images.*.color_id'      => 'required|exists:colors,id',
            'new_images.*.is_main'       => 'sometimes|boolean',
            'new_images.*.main_price'    => 'nullable|numeric|min:0',
        ];

        $messages = [
            'selling_price.gt' => 'يجب أن يكون سعر البيع أكبر من سعر التكلفة',
        ];

        $validated = $request->validate($rules, $messages);

        // Supplier-category compatibility
        $supplierCategories = Category::where('supplier_id', $validated['supplier_id'])
            ->pluck('id')->toArray();

        foreach ($validated['categories'] as $categoryId) {
            if (!in_array($categoryId, $supplierCategories)) {
                return back()->withErrors([
                    'categories' => 'الفئة المحددة غير مرتبطة بالمورد المختار'
                ])->withInput();
            }
        }

        // Ensure existing variant SKUs are unique (ignore by variant id)
        if (!empty($validated['variants'])) {
            foreach ($validated['variants'] as $variantId => $data) {
                Validator::make(
                    ['sku' => $data['sku']],
                    ['sku' => [
                        'required',
                        'string',
                        Rule::unique('product_variants', 'sku')->ignore($variantId),
                    ]]
                )->validate();
            }
        }

        // Avoid duplicate color-size pairs vs existing
        if (!empty($validated['new_variants'])) {
            $existingPairs = $product->variants()
                ->get(['color_id', 'size_id'])
                ->map(fn($v) => $v->color_id . '-' . $v->size_id)
                ->toArray();

            $newPairs = collect($validated['new_variants'])
                ->map(fn($v) => $v['color_id'] . '-' . $v['size_id']);

            if ($newPairs->duplicates()->isNotEmpty() || $newPairs->intersect($existingPairs)->isNotEmpty()) {
                return back()->withErrors([
                    'new_variants' => 'يوجد تكرار في تركيبات اللون والمقاس'
                ])->withInput();
            }
        }

        return $validated;
    }

    // ===============================
    // Helpers
    // ===============================

    /**
     * @param Product $product
     * @param array   $variants  array of rows: color_id, size_id, quantity, sku, is_unlimited?
     */
    private function createVariants(Product $product, array $variants)
    {
        foreach ($variants as $variant) {
            ProductVariant::create([
                'product_id'   => $product->id,
                'color_id'     => $variant['color_id'],
                'size_id'      => $variant['size_id'],
                'quantity'     => $variant['quantity'],
                'is_unlimited' => $variant['is_unlimited'] ?? false,
                'sku'          => $variant['sku'],
            ]);
        }
    }

    /**
     * @param Product $product
     * @param array   $images  array of rows: file(UploadedFile), color_id, is_main?
     */
    private function uploadImages(Product $product, array $images)
    {
        foreach ($images as $imageData) {
            $file     = $imageData['file'];
            $filename = \Illuminate\Support\Str::uuid() . '.' . $file->getClientOriginalExtension();

            $path = $file->storeAs("products/{$product->id}", $filename, 'public');

            ProductImage::create([
                'product_id' => $product->id,
                'color_id'   => $imageData['color_id'],
                'path'       => $path,
                'is_main'    => (bool) ($imageData['is_main'] ?? false),
                'main_price' => isset($imageData['main_price']) && $imageData['main_price'] !== ''
                    ? (float)$imageData['main_price']
                    : null,
            ]);
        }
    }

    /**
     * Keep exactly one main image for a product (if it has images).
     */
    private function ensureSingleMainImage(int $productId): void
    {
        $images = ProductImage::where('product_id', $productId)->get();
        if ($images->isEmpty()) {
            return;
        }

        $mains = $images->where('is_main', true);

        if ($mains->count() === 0) {
            // no main -> set the latest as main
            $images->sortByDesc('id')->first()->update(['is_main' => true]);
            return;
        }

        if ($mains->count() > 1) {
            // multiple mains -> keep the newest, unset the rest
            $keepId = $mains->sortByDesc('id')->first()->id;
            ProductImage::where('product_id', $productId)
                ->where('id', '!=', $keepId)
                ->where('is_main', true)
                ->update(['is_main' => false]);
        }
    }
}

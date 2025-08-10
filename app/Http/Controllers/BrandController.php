<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    // Show all brands
    public function index()
    {
        $brands = Brand::orderBy('name')->paginate(15);
        return view('admin.brands.index', compact('brands'));
    }

    // Show create brand form
    public function create()
    {
        return view('admin.brands.create');
    }

    // Store new brand
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:brands',
            // NOTE: if you need SVGs, see note below about validation
            'logo' => 'nullable|mimes:jpeg,png,jpg,svg|max:2048',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean'
        ]);

        $brand = Brand::create($validated);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('brand-logos', 'public');
            $brand->update(['logo_path' => $path]);
        }

        return redirect()->route('admin.brands.index')
            ->with('success', 'تم إضافة العلامة التجارية بنجاح');
    }

    // Show brand details
    public function show(Brand $brand)
    {
        $brand->load('products');
        return view('admin.brands.show', compact('brand'));
    }

    // Show edit brand form
    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    // Update brand
    public function update(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $brand->id,
            // NOTE: if you need SVGs, see note below about validation
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean'
        ]);

        $brand->update($validated);

        // Update logo if new one uploaded
        if ($request->hasFile('logo')) {
            // store new first, then delete old to avoid orphan state if store fails
            $newPath = $request->file('logo')->store('brand-logos', 'public');
            if ($brand->logo_path) {
                Storage::disk('public')->delete($brand->logo_path);
            }
            $brand->update(['logo_path' => $newPath]);
        }

        return redirect()->route('admin.brands.show', $brand)
            ->with('success', 'تم تحديث العلامة التجارية بنجاح');
    }

    // Soft delete brand (do NOT delete logo file)
    public function destroy(Brand $brand)
    {
        // Prevent deletion if associated with products
        if ($brand->products()->exists()) {
            return back()->withErrors([
                'brand' => 'لا يمكن حذف علامة تجارية مرتبطة بمنتجات'
            ]);
        }

        $brand->delete();

        return redirect()->route('admin.brands.index')
            ->with('success', 'تم حذف العلامة التجارية بنجاح');
    }

    // =========================
    // Trash / Restore / Force Delete
    // =========================

    // List trashed brands
    public function trashed()
    {
        $brands = Brand::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->paginate(15);

        return view('admin.brands.trashed', compact('brands'));
    }

    // Restore a trashed brand
    public function restore($id)
    {
        $brand = Brand::onlyTrashed()->findOrFail($id);
        $brand->restore();

        return redirect()->route('admin.brands.trashed')
            ->with('success', 'تم استعادة العلامة التجارية بنجاح');
    }

    // Permanently delete a trashed brand (delete file + row)
    public function forceDelete($id)
    {
        $brand = Brand::onlyTrashed()->findOrFail($id);

        // Optional safety: still block if it has products
        if ($brand->products()->exists()) {
            return back()->withErrors([
                'brand' => 'لا يمكن الحذف النهائي لعلامة مرتبطة بمنتجات'
            ]);
        }

        if ($brand->logo_path && Storage::disk('public')->exists($brand->logo_path)) {
            Storage::disk('public')->delete($brand->logo_path);
        }

        $brand->forceDelete();

        return redirect()->route('admin.brands.trashed')
            ->with('success', 'تم حذف العلامة التجارية نهائيًا');
    }
}

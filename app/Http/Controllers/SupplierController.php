<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Show all suppliers
    public function index()
    {
        $suppliers = Supplier::orderBy('name')->paginate(15);
        return view('admin.suppliers.index', compact('suppliers'));
    }

    // Show create supplier form
    public function create()
    {
        return view('admin.suppliers.create');
    }

    // Store new supplier
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:suppliers',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|unique:suppliers',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'is_active' => 'required|boolean'
        ]);

        Supplier::create($validated);

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'تم إضافة المورد بنجاح');
    }

    // Show supplier details
    public function show(Supplier $supplier)
    {
        $supplier->load(['categories', 'products']);
        return view('admin.suppliers.show', compact('supplier'));
    }

    // Show edit supplier form
    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    // Update supplier
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:suppliers,name,' . $supplier->id,
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|unique:suppliers,email,' . $supplier->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'is_active' => 'required|boolean'
        ]);

        $supplier->update($validated);

        return redirect()->route('admin.suppliers.show', $supplier)
            ->with('success', 'تم تحديث بيانات المورد بنجاح');
    }

    // Soft delete supplier
    public function destroy(Supplier $supplier)
    {
        if ($supplier->products()->exists()) {
            return back()->withErrors([
                'supplier' => 'لا يمكن حذف مورد مرتبط بمنتجات'
            ]);
        }

        $supplier->delete();

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'تم حذف المورد بنجاح');
    }

    // Show all trashed suppliers
    public function trashed()
    {
        $suppliers = Supplier::onlyTrashed()->orderBy('name')->paginate(15);
        return view('admin.suppliers.trashed', compact('suppliers'));
    }

    // Restore a trashed supplier
    public function restore($id)
    {
        $supplier = Supplier::onlyTrashed()->findOrFail($id);
        $supplier->restore();

        return redirect()->route('admin.suppliers.trashed')
            ->with('success', 'تم استعادة المورد بنجاح');
    }

    // Permanently delete a supplier
    public function forceDelete($id)
    {
        $supplier = Supplier::onlyTrashed()->findOrFail($id);
        $supplier->forceDelete();

        return redirect()->route('admin.suppliers.trashed')
            ->with('success', 'تم حذف المورد نهائيًا');
    }
}

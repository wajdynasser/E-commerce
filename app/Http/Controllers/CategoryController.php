<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with(['parent', 'supplier'])
            ->orderBy('name')
            ->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $parentCategories = Category::whereNull('parent_id')->active()->get();
        $suppliers = Supplier::active()->get();

        return view('admin.categories.create', compact('parentCategories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'type' => 'required|in:men,women,kids,accessories',
            'is_active' => 'required|boolean'
        ]);

        if ($request->parent_id) {
            $parent = Category::find($request->parent_id);
            if ($parent->type !== $request->type) {
                return back()->withErrors([
                    'parent_id' => 'الفئة الفرعية يجب أن تكون من نفس النوع (رجالي/نسائي/أطفال)'
                ])->withInput();
            }
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم إضافة الفئة بنجاح');
    }

    public function edit(Category $category)
    {
        $parents = Category::whereNull('parent_id')
            ->where('type', $category->type)
            ->active()
            ->get();

        $suppliers = Supplier::active()->get();

        return view('admin.categories.edit', compact('category', 'parents', 'suppliers'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id|not_in:' . $category->id,
            'supplier_id' => 'required|exists:suppliers,id',
            'type' => 'required|in:men,women,kids,accessories',
            'is_active' => 'required|boolean'
        ]);

        if ($request->parent_id) {
            $parent = Category::find($request->parent_id);
            if ($parent->type !== $request->type) {
                return back()->withErrors([
                    'parent_id' => 'الفئة الفرعية يجب أن تكون من نفس النوع (رجالي/نسائي/أطفال)'
                ])->withInput();
            }
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم تحديث الفئة بنجاح');
    }

    public function destroy(Category $category)
    {
        // منع الحذف إذا كانت تحتوي على منتجات
        if ($category->products()->exists()) {
            return back()->withErrors([
                'category' => 'لا يمكن حذف فئة تحتوي على منتجات'
            ]);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم حذف الفئة بنجاح');
    }

    // =========================
    // Trash / Restore / Force Delete
    // =========================

    // عرض الفئات المحذوفة
    public function trashed()
    {
        $categories = Category::onlyTrashed()
            ->with(['parent', 'supplier'])
            ->orderByDesc('deleted_at')
            ->paginate(15);

        return view('admin.categories.trashed', compact('categories'));
    }

    // استعادة فئة محذوفة
    public function restore($id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();

        return redirect()->route('admin.categories.trashed')
            ->with('success', 'تم استعادة الفئة بنجاح');
    }

    // حذف نهائي لفئة محذوفة
    public function forceDelete($id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);

        // اختياري: منع الحذف النهائي إذا كانت مرتبطة بمنتجات (أكثر أماناً)
        if ($category->products()->exists()) {
            return back()->withErrors([
                'category' => 'لا يمكن الحذف النهائي لفئة مرتبطة بمنتجات'
            ]);
        }

        $category->forceDelete();

        return redirect()->route('admin.categories.trashed')
            ->with('success', 'تم حذف الفئة نهائيًا');
    }
}

@extends('layouts.admin')

@section('title', 'إضافة منتج جديد')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">إضافة منتج جديد</h3>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="p-6">
                @include('components.form.errors')

                @include('admin.products._fields', [
                    'mode' => 'create',
                    'product' => null,
                    'brands' => $brands,
                    'suppliers' => $suppliers,
                    'categories' => null, // حمّلها ديناميكياً حسب المورد
                    'colors' => $colors,
                    'sizes' => $sizes,
                    'selectedSupplierId' => old('supplier_id', $defaultSupplierId ?? null),
                    'preselectedCatIds' => old('categories', []),
                    'categoriesUrlTemplate' => route('admin.suppliers.categories', ['supplier' => '__ID__']),
                ])
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-right">
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition">
                    <i class="fas fa-save mr-2"></i> حفظ المنتج
                </button>
            </div>
        </form>
    </div>
@endsection

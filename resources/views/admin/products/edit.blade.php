@extends('layouts.admin')

@section('title', 'تعديل المنتج: ' . $product->name)

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">تعديل المنتج: {{ $product->name }}</h3>
        </div>

        @if (session('success'))
            <div class="px-6 pt-6">
                <div class="mb-6 bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <form id="product-update" action="{{ route('admin.products.update', ['product' => $product]) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="p-6">
                @include('components.form.errors')

                {{-- صور ومتغيرات حالية --}}
                @include('admin.products._existing', [
                    'product' => $product,
                ])

                {{-- حقول مشتركة (نفس فورم الإنشاء) --}}
                @include('admin.products._fields', [
                    'mode' => 'edit',
                    'product' => $product,
                    'brands' => $brands,
                    'suppliers' => $suppliers,
                    'categories' => $categories, // متاحة هنا مسبقاً
                    'colors' => $colors,
                    'sizes' => $sizes,
                    'selectedSupplierId' => old('supplier_id', $product->supplier_id),
                    'preselectedCatIds' => collect(old('categories', $product->categories->pluck('id')->all()))->map(fn($x) => (string) $x)->all(),
                    'categoriesUrlTemplate' => route('admin.suppliers.categories', ['supplier' => '__ID__']),
                ])
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-right">
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition">
                    <i class="fas fa-save mr-2"></i> تحديث المنتج
                </button>
            </div>
        </form>
    </div>

    {{-- فورمات صغيرة للإجراءات --}}
    @foreach ($product->images as $image)
        <form id="img-set-main-{{ $image->id }}" action="{{ route('admin.product_images.set-main', $image->id) }}"
            method="POST">@csrf</form>
        <form id="img-delete-{{ $image->id }}" action="{{ route('admin.product_images.destroy', $image->id) }}"
            method="POST">@csrf @method('DELETE')</form>
    @endforeach
    @foreach ($product->variants as $variant)
        <form id="variant-delete-{{ $variant->id }}" action="{{ route('admin.product_variants.destroy', $variant->id) }}"
            method="POST">@csrf @method('DELETE')</form>
    @endforeach
@endsection

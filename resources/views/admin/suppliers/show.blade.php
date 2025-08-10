@extends('layouts.admin')

@section('title', $supplier->name)

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="flex justify-between items-center px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">{{ $supplier->name }}</h3>
            <div>
                <a href="{{ route('admin.suppliers.edit', $supplier->id) }}"
                    class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="fas fa-edit mr-2"></i> تعديل المورد
                </a>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Supplier Details -->
                <div>
                    <h4 class="text-md font-medium text-gray-800 mb-4">معلومات المورد</h4>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div
                                class="bg-gray-200 border-2 border-dashed rounded-xl w-16 h-16 flex items-center justify-center">
                                <i class="fas fa-truck text-gray-400 text-xl"></i>
                            </div>
                            <div class="mr-4">
                                <div class="text-sm text-gray-600">اسم المورد</div>
                                <div class="text-lg font-medium">{{ $supplier->name }}</div>
                            </div>
                        </div>

                        <div>
                            <div class="text-sm text-gray-600">جهة الاتصال</div>
                            <div class="text-lg font-medium">{{ $supplier->contact_person }}</div>
                        </div>

                        <div>
                            <div class="text-sm text-gray-600">البريد الإلكتروني</div>
                            <div class="text-lg font-medium">{{ $supplier->email }}</div>
                        </div>

                        <div>
                            <div class="text-sm text-gray-600">الهاتف</div>
                            <div class="text-lg font-medium">{{ $supplier->phone }}</div>
                        </div>

                        <div>
                            <div class="text-sm text-gray-600">العنوان</div>
                            <div class="text-lg font-medium">{{ $supplier->address ?? '--' }}</div>
                        </div>

                        <div>
                            <div class="text-sm text-gray-600">الحالة</div>
                            <div>
                                <span
                                    class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $supplier->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $supplier->is_active ? 'نشط' : 'غير نشط' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products & Categories -->
                <div>
                    <h4 class="text-md font-medium text-gray-800 mb-4">المنتجات والفئات</h4>

                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h5 class="font-medium text-gray-800">المنتجات</h5>
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                {{ $supplier->products_count }} منتج
                            </span>
                        </div>
                        <div class="space-y-3">
                            @foreach ($supplier->products->take(3) as $product)
                                <div class="flex items-center justify-between border-b pb-2">
                                    <div class="flex items-center">
                                        @if ($product->mainImage)
                                            <img src="{{ $product->mainImage->url }}" alt="{{ $product->name }}"
                                                class="w-10 h-10 object-cover rounded mr-3">
                                        @else
                                            <div
                                                class="bg-gray-200 border-2 border-dashed rounded-xl w-10 h-10 flex items-center justify-center mr-3">
                                                <i class="fas fa-image text-gray-400"></i>
                                            </div>
                                        @endif
                                        <span class="text-sm">{{ $product->name }}</span>
                                    </div>
                                    <span class="text-sm text-gray-500">{{ number_format($product->selling_price, 2) }}
                                        ر.س</span>
                                </div>
                            @endforeach
                            @if ($supplier->products_count > 3)
                                <div class="text-center mt-2">
                                    <a href="{{ route('admin.products.index') }}?supplier_id={{ $supplier->id }}"
                                        class="text-blue-600 text-sm hover:text-blue-800">
                                        عرض جميع المنتجات ({{ $supplier->products_count }})
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex justify-between items-center mb-4">
                            <h5 class="font-medium text-gray-800">الفئات</h5>
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                {{ $supplier->categories_count }} فئة
                            </span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($supplier->categories as $category)
                                <span class="bg-white border border-gray-300 rounded-full px-3 py-1 text-sm text-gray-700">
                                    {{ $category->name }}
                                    @if ($category->parent)
                                        <span class="text-gray-500">({{ $category->parent->name }})</span>
                                    @endif
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if ($supplier->notes)
                <div class="mt-6">
                    <h4 class="text-md font-medium text-gray-800 mb-2">ملاحظات</h4>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-700">{{ $supplier->notes }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@extends('layouts.admin')

@section('title', $product->name)

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="flex justify-between items-center px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">{{ $product->name }}</h3>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.products.edit', $product->id) }}"
                    class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition">
                    <i class="fas fa-edit mr-2"></i> تعديل المنتج
                </a>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Images --}}
                <div class="lg:col-span-1">
                    <h4 class="text-md font-medium text-gray-800 mb-4">صور المنتج</h4>

                    <div class="grid grid-cols-2 gap-4">
                        @foreach ($product->images as $image)
                            <div class="relative border rounded-lg overflow-hidden">
                                <img src="{{ $image->url }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">

                                {{-- Top-right: فقط شارة "رئيسية" --}}
                                <div class="absolute top-2 right-2">
                                    @if ($image->is_main)
                                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                            رئيسية
                                        </span>
                                    @endif
                                </div>

                                {{-- Top-left: الأزرار (تعيين رئيسية إن لم تكن + حذف) --}}
                                <div class="absolute top-2 left-2 flex items-center gap-1">
                                    @unless ($image->is_main)
                                        <form action="{{ route('admin.product_images.set-main', $image->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full hover:bg-blue-200">
                                                تعيين رئيسية
                                            </button>
                                        </form>
                                    @endunless

                                    <form action="{{ route('admin.product_images.destroy', $image->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full hover:bg-red-200"
                                            onclick="return confirm('هل تريد حذف هذه الصورة؟')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                {{-- Footer: اللون فقط (لا سعر هنا) --}}
                                <div class="p-2 bg-white">
                                    <div class="flex items-center">
                                        <div class="h-6 w-6 rounded-full border border-gray-300"
                                            style="background-color: {{ $image->color->hex_code }}"></div>
                                        <span class="mr-2 text-sm">{{ $image->color->name }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Details --}}
                <div class="lg:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h4 class="text-md font-medium text-gray-800 mb-2">المعلومات الأساسية</h4>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm text-gray-600">العلامة التجارية:</span>
                                    <span class="text-sm font-medium">{{ $product->brand->name }}</span>
                                </div>

                                <div>
                                    <span class="text-sm text-gray-600">المورد:</span>
                                    <span class="text-sm font-medium">{{ $product->supplier->name }}</span>
                                </div>

                                <div>
                                    <span class="text-sm text-gray-600">الفئات:</span>
                                    <span class="text-sm font-medium">
                                        @foreach ($product->categories as $cat)
                                            <span
                                                class="inline-flex items-center rounded-full bg-gray-100 text-gray-800 px-2 py-0.5 text-xs mr-1 mb-1">
                                                {{ $cat->name }}
                                            </span>
                                        @endforeach
                                    </span>
                                </div>

                                <div>
                                    <span class="text-sm text-gray-600">سعر التكلفة:</span>
                                    <span class="text-sm font-medium">{{ number_format($product->cost_price, 2) }}
                                        ر.س</span>
                                </div>

                                <div>
                                    <span class="text-sm text-gray-600">سعر البيع:</span>
                                    <span class="text-sm font-medium text-blue-600">
                                        {{ number_format($product->selling_price, 2) }} ر.س
                                    </span>
                                </div>

                                {{-- NEW: سعر الصورة الرئيسية (إن وُجد) بعد سعر البيع --}}
                                @if ($product->mainImage && !is_null($product->mainImage->main_price))
                                    <div>
                                        <span class="text-sm text-gray-600">سعر الصورة الرئيسية:</span>
                                        <span class="text-sm font-medium text-indigo-700">
                                            {{ number_format($product->mainImage->main_price, 2) }} ر.س
                                        </span>
                                    </div>
                                @endif

                                @php
                                    $fabricMap = [
                                        'cotton' => 'قطن',
                                        'polyester' => 'بوليستر',
                                        'silk' => 'حرير',
                                        'wool' => 'صوف',
                                        'denim' => 'دينيم',
                                    ];
                                    $careMap = [
                                        'machine_wash' => 'غسيل آلي',
                                        'hand_wash' => 'غسيل يدوي',
                                        'dry_clean' => 'تنظيف جاف',
                                    ];
                                @endphp

                                <div>
                                    <span class="text-sm text-gray-600">نوع القماش:</span>
                                    <span class="text-sm font-medium">
                                        {{ $product->fabric_type ? $fabricMap[$product->fabric_type] ?? $product->fabric_type : '—' }}
                                    </span>
                                </div>

                                <div>
                                    <span class="text-sm text-gray-600">تعليمات العناية:</span>
                                    <span class="text-sm font-medium">
                                        {{ $product->care_instructions ? $careMap[$product->care_instructions] ?? $product->care_instructions : '—' }}
                                    </span>
                                </div>

                                <div>
                                    <span class="text-sm text-gray-600">الحالة:</span>
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $product->is_active ? 'نشط' : 'غير نشط' }}
                                    </span>
                                </div>

                                <div>
                                    <span class="text-sm text-gray-600">إجمالي المخزون:</span>
                                    @php
                                        $limitedSum = $product->variants->where('is_unlimited', false)->sum('quantity');
                                        $hasUnlimited = $product->variants->where('is_unlimited', true)->isNotEmpty();
                                    @endphp
                                    <span class="text-sm font-medium">
                                        {{ number_format($limitedSum) }}
                                        @if ($hasUnlimited)
                                            <span class="text-xs text-blue-600">(يوجد متغيرات غير محدودة)</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-md font-medium text-gray-800 mb-2">الوصف</h4>
                            <p class="text-sm text-gray-700">{{ $product->description ?: '—' }}</p>
                        </div>
                    </div>

                    {{-- Variants --}}
                    <div>
                        <h4 class="text-md font-medium text-gray-800 mb-4">المتغيرات والكميات</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            اللون</th>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            المقاس</th>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            الكمية</th>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            SKU</th>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($product->variants as $variant)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="h-6 w-6 rounded-full border border-gray-300"
                                                        style="background-color: {{ $variant->color->hex_code }}"></div>
                                                    <span class="mr-2 text-sm">{{ $variant->color->name }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $variant->size->name }} ({{ $variant->size->type }})
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if ($variant->is_unlimited)
                                                    <span
                                                        class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">غير
                                                        محدود</span>
                                                @else
                                                    <span class="text-sm">{{ $variant->quantity }}</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $variant->sku }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                                    class="text-yellow-600 hover:text-yellow-900 mr-3">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.product_variants.destroy', $variant->id) }}"
                                                    method="POST" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                                        onclick="return confirm('هل تريد حذف هذا المتغير؟')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>{{-- /col-span-2 --}}
            </div>
        </div>
    </div>
@endsection

{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('title', 'الرئيسية - متجرنا')

@section('content')
    {{-- Hero / Search --}}
    <section class="relative mb-10">
        <div class="bg-gradient-to-l from-indigo-600 to-indigo-500 text-white rounded-2xl p-8 md:p-12 overflow-hidden">
            <div class="max-w-3xl">
                <h1 class="text-3xl md:text-4xl font-extrabold mb-3">مرحباً بك في متجرنا</h1>
                <p class="text-indigo-100 mb-6">اكتشف أحدث المنتجات من أفضل الماركات، واشحن إلى باب بيتك بسرعة.</p>

                <form action="#" method="GET" class="bg-white rounded-xl p-2 flex gap-2 max-w-xl">
                    <input
                        name="q"
                        type="search"
                        placeholder="ابحث عن منتج، ماركة أو فئة…"
                        class="flex-1 outline-none rounded-lg px-4 py-2 text-gray-700"
                    />
                    <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition">
                        بحث
                    </button>
                </form>
            </div>

            {{-- subtle decoration circle --}}
            <div class="hidden md:block absolute -bottom-12 -left-12 w-72 h-72 bg-white/10 rounded-full blur-2xl"></div>
        </div>
    </section>

    {{-- Featured Products --}}
    <section class="mb-14">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold">منتجات مقترحة</h2>
            <a href="#" class="text-indigo-600 hover:text-indigo-700">عرض الكل</a>
        </div>

        @if($featuredProducts->isEmpty())
            <div class="bg-white rounded-xl shadow p-8 text-center text-gray-500">
                لا توجد منتجات لعرضها حالياً.
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach($featuredProducts as $product)
                    @php
                        $img = optional($product->mainImage)->path
                            ? Storage::url($product->mainImage->path)
                            : asset('images/placeholder-product.png');
                        $price = number_format($product->selling_price, 2);
                        $inStock = (int) ($product->total_stock ?? 0);
                    @endphp

                    <div class="group bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden flex flex-col">
                        <a href="#" class="block aspect-square bg-gray-50 overflow-hidden">
                            <img
                                src="{{ $img }}"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition"
                                loading="lazy"
                            >
                        </a>

                        <div class="p-4 flex-1 flex flex-col">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-500 truncate">
                                    {{ optional($product->brand)->name ?? 'بدون ماركة' }}
                                </span>

                                @if($inStock > 0)
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">
                                        متوفر: {{ $inStock }}
                                    </span>
                                @else
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-rose-100 text-rose-700">
                                        غير متوفر
                                    </span>
                                @endif
                            </div>

                            <a href="#"
                               class="font-semibold line-clamp-2 mb-2 hover:text-indigo-600">
                                {{ $product->name }}
                            </a>

                            @if($product->categories?->count())
                                <div class="flex flex-wrap gap-1 mb-3">
                                    @foreach($product->categories->take(2) as $cat)
                                        <span class="text-xs bg-gray-100 text-gray-700 px-2 py-0.5 rounded-md">
                                            {{ $cat->name }}
                                        </span>
                                    @endforeach
                                    @if($product->categories->count() > 2)
                                        <span class="text-xs text-gray-500">+{{ $product->categories->count() - 2 }}</span>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-auto flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">${{ $price }}</span>
                                </div>
                                <div class="flex gap-2">
                                    <a href="#"
                                       class="px-3 py-2 text-sm rounded-lg border border-gray-200 hover:bg-gray-50">
                                        عرض
                                    </a>
                                    <form action="#" method="POST">
                                        @csrf
                                        <button
                                            @disabled($inStock === 0)
                                            class="px-3 py-2 text-sm rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 disabled:opacity-50">
                                            أضف للسلة
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Categories (parents) --}}
    <section class="mb-14">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold">تصفح حسب التصنيف</h2>
            <a href="#" class="text-indigo-600 hover:text-indigo-700">كل التصنيفات</a>
        </div>

        @if($categories->isEmpty())
            <div class="bg-white rounded-xl shadow p-6 text-gray-500 text-center">
                لا توجد تصنيفات متاحة.
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($categories as $category)
                    <a href="#"
                       class="bg-white rounded-xl shadow hover:shadow-md transition p-4 block">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="font-semibold mb-1">{{ $category->name }}</div>
                                @if($category->children?->count())
                                    <div class="text-xs text-gray-600 line-clamp-2">
                                        {{ $category->children->pluck('name')->take(3)->implode('، ') }}
                                        @if($category->children->count() > 3)
                                            <span class="text-gray-400">وغيرها</span>
                                        @endif
                                    </div>
                                @else
                                    <div class="text-xs text-gray-500">بدون أقسام فرعية</div>
                                @endif
                            </div>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">
                                {{ $category->children?->count() ?? 0 }} فرعي
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Brands --}}
    <section class="mb-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold">ماركات مختارة</h2>
            <a href="#" class="text-indigo-600 hover:text-indigo-700">كل الماركات</a>
        </div>

        @if($brands->isEmpty())
            <div class="bg-white rounded-xl shadow p-6 text-gray-500 text-center">
                لا توجد ماركات متاحة حالياً.
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($brands as $brand)
                    <a href="#"
                       class="bg-white rounded-xl shadow hover:shadow-md transition p-5 flex items-center justify-center">
                        <span class="font-semibold text-gray-800">{{ $brand->name }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection

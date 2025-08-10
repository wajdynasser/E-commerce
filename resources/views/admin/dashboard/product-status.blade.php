@extends('layouts.admin')

@section('title', 'حالة المنتجات')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Active Products -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-full mr-4">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">منتجات نشطة</p>
                <p class="text-2xl font-bold">{{ $activeProducts }}</p>
            </div>
        </div>
    </div>
    
    <!-- Inactive Products -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-red-100 rounded-full mr-4">
                <i class="fas fa-ban text-red-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">منتجات غير نشطة</p>
                <p class="text-2xl font-bold">{{ $inactiveProducts }}</p>
            </div>
        </div>
    </div>
    
    <!-- Products Without Images -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-full mr-4">
                <i class="fas fa-image text-yellow-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">منتجات بدون صور</p>
                <p class="text-2xl font-bold">{{ $productsWithoutImages }}</p>
            </div>
        </div>
    </div>
    
    <!-- Products Without Variants -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-full mr-4">
                <i class="fas fa-exclamation-triangle text-purple-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">منتجات بدون متغيرات</p>
                <p class="text-2xl font-bold">{{ $productsWithoutVariants }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <!-- Total Products Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-full mr-4">
                <i class="fas fa-tshirt text-blue-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">إجمالي المنتجات</p>
                <p class="text-2xl font-bold">{{ $metrics['total_products'] }}</p>
            </div>
        </div>
    </div>
    
    <!-- Active Products Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-full mr-4">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">منتجات نشطة</p>
                <p class="text-2xl font-bold">{{ $metrics['active_products'] }}</p>
            </div>
        </div>
    </div>
    
    <!-- Low Stock Items Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-full mr-4">
                <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">أصناف منخفضة المخزون</p>
                <p class="text-2xl font-bold">{{ $metrics['low_stock_items'] }}</p>
            </div>
        </div>
    </div>
    
    <!-- Suppliers Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-full mr-4">
                <i class="fas fa-truck text-purple-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">الموردين</p>
                <p class="text-2xl font-bold">{{ $metrics['total_suppliers'] }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Recent Products -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">آخر المنتجات المضافة</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">المنتج</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">العلامة</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الحالة</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($recentProducts as $product)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($product->mainImage)
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img class="h-10 w-10 rounded-full object-cover" src="{{ $product->mainImage->url }}" alt="{{ $product->name }}">
                                </div>
                                @endif
                                <div class="mr-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ \Illuminate\Support\Str::limit($product->name, 20) }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $product->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $product->brand->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $product->is_active ? 'نشط' : 'غير نشط' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Category Distribution -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">توزيع الفئات</h3>
        </div>
        <div class="p-6">
            <canvas id="categoryChart" height="250"></canvas>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow mb-6">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">المنتجات الأكثر مبيعاً</h3>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach($topSelling as $product)
            <div class="border rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                @if($product->mainImage)
                <img src="{{ $product->mainImage->url }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                @else
                <div class="bg-gray-200 border-2 border-dashed rounded-xl w-full h-48 flex items-center justify-center">
                    <i class="fas fa-image text-gray-400 text-3xl"></i>
                </div>
                @endif
                <div class="p-4">
                    <h4 class="font-medium text-gray-800">{{ \Illuminate\Support\Str::limit($product->name, 20) }}</h4>
                    <p class="text-sm text-gray-600 mt-1">{{ $product->brand->name }}</p>
                    <div class="mt-3 flex justify-between items-center">
                        <span class="text-blue-600 font-bold">{{ number_format($product->selling_price, 2) }} ر.س</span>
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                            {{ $product->variants_count }} متغير
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Category Distribution Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryChart = new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: [
                @foreach($categoryDistribution as $type => $count)
                    '{{ trans("categories.types.$type") }}',
                @endforeach
            ],
            datasets: [{
                data: [
                    @foreach($categoryDistribution as $count)
                        {{ $count }},
                    @endforeach
                ],
                backgroundColor: [
                    '#4e73df', // Primary
                    '#e74a3b', // Danger
                    '#36b9cc', // Info
                    '#f6c23e'  // Warning
                ],
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    rtl: true,
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
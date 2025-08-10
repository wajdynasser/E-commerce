<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Supplier;
use App\Models\ProductVariant;
use App\Models\Color;
use App\Models\Size;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
    public function index()
    {
        // Clothing Shop Expertise: Key metrics
        $metrics = [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'total_categories' => Category::count(),
            'total_brands' => Brand::count(),
            'total_suppliers' => Supplier::count(),
            'low_stock_items' => $this->getLowStockCount(),
        ];

        // Recent Products (Clothing Shop Focus)
        $recentProducts = Product::with(['brand', 'mainImage'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Top Selling Products (Based on stock movement)
        $topSelling = $this->getTopSellingProducts();

        // Category Distribution (Clothing Categories)
        $categoryDistribution = Category::select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->type => $item->total];
            })
            ->toArray();

        // Brand Distribution
        $brandDistribution = Brand::withCount('products')
            ->orderBy('products_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'metrics',
            'recentProducts',
            'topSelling',
            'categoryDistribution',
            'brandDistribution'
        ));
    }

    /**
     * Clothing Shop Expertise: Get low stock count
     * (Items with stock < 10 and not unlimited)
     */
    private function getLowStockCount()
    {
        return ProductVariant::where('is_unlimited', false)
            ->where('quantity', '<', 10)
            ->count();
    }

    /**
     * Clothing Shop Expertise: Get top selling products
     * (Based on stock reduction - simulated since we don't have orders)
     */
    private function getTopSellingProducts()
    {
        // In a real system, this would come from order data
        // For now, we'll simulate based on products with most variants
        return Product::with(['brand', 'mainImage'])
            ->withCount('variants')
            ->orderBy('variants_count', 'desc')
            ->take(5)
            ->get();
    }

    /**
     * Clothing Shop Expertise: Stock overview
     */
    public function stockOverview()
    {
        // Stock status by category
        $stockByCategory = Category::with(['products.variants'])
            ->get()
            ->map(function ($category) {
                $totalStock = 0;
                $lowStock = 0;

                foreach ($category->products as $product) {
                    foreach ($product->variants as $variant) {
                        if (!$variant->is_unlimited) {
                            $totalStock += $variant->quantity;
                            if ($variant->quantity < 10) {
                                $lowStock++;
                            }
                        }
                    }
                }

                return [
                    'category' => $category->name,
                    'type' => $category->type,
                    'total_stock' => $totalStock,
                    'low_stock_items' => $lowStock
                ];
            });

        // Size availability
        $sizeAvailability = Size::withCount(['variants as total_stock' => function ($query) {
            $query->select(DB::raw('sum(quantity)'))
                ->where('is_unlimited', false);
        }])
            ->get();

        // Color popularity
        $colorPopularity = Color::withCount('variants')
            ->orderBy('variants_count', 'desc')
            ->get();

        return view('admin.dashboard.stock', compact(
            'stockByCategory',
            'sizeAvailability',
            'colorPopularity'
        ));
    }

    /**
     * Clothing Shop Expertise: Supplier performance
     */
    public function supplierPerformance()
    {
        $suppliers = Supplier::withCount('products')
            ->with(['products' => function ($query) {
                $query->select('supplier_id', DB::raw('count(*) as product_count'))
                    ->groupBy('supplier_id');
            }])
            ->orderBy('products_count', 'desc')
            ->get();

        // Supplier product distribution
        $supplierDistribution = $suppliers->mapWithKeys(function ($supplier) {
            return [$supplier->name => $supplier->products_count];
        })->toArray();

        return view('admin.dashboard.suppliers', compact(
            'suppliers',
            'supplierDistribution'
        ));
    }

    /**
     * Clothing Shop Expertise: Product status report
     */
    public function productStatus()
    {
        $activeProducts = Product::active()->count();
        $inactiveProducts = Product::where('is_active', false)->count();
        $productsWithoutImages = Product::doesntHave('images')->count();
        $productsWithoutVariants = Product::doesntHave('variants')->count();

        return view('admin.dashboard.product-status', compact(
            'activeProducts',
            'inactiveProducts',
            'productsWithoutImages',
            'productsWithoutVariants'
        ));
    }
}

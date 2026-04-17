<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    //
    public function index()
    {
        // Basic counts
        $totalProducts = Product::count();
        $totalSales = Sale::count();
        $totalPurchases = PurchaseItem::count();

        // Stock calculations
        $totalStockIn = PurchaseItem::sum('quantity');
        $totalStockOut = SaleItem::sum('quantity');

        // Revenue (sales total)
        $totalRevenue = Sale::sum('total_amount');

        // Cost estimation (from purchases)
        $totalCost = PurchaseItem::sum(DB::raw('quantity * price'));

        // Profit
        $profit = $totalRevenue - $totalCost;

        // Low stock products
        $lowStockProducts = Product::all()->filter(function ($product) {
            return $product->stock <= 5;
        });

        return view('dashboard', compact(
            'totalProducts',
            'totalSales',
            'totalPurchases',
            'totalStockIn',
            'totalStockOut',
            'totalRevenue',
            'profit',
            'lowStockProducts'
        ));
    }
}

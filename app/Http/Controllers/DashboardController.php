<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // CUSTOMER DASHBOARD
        if ($user->role !== 'vendor') {

            // Available Products
            $availableProducts = Product::where('quantity', '>', 0)
                ->count();

            // Customer's Total Orders
            $myTotalOrders = Order::where('user_id', $user->id)
                ->count();

            // Customer's Fulfilled Orders
            $myFulfilledOrders = Order::where('user_id', $user->id)
                ->where('status', 'fulfilled')
                ->count();

            // Customer's Recent Orders
            $recentOrders = Order::where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard', compact(
                'availableProducts',
                'myTotalOrders',
                'myFulfilledOrders',
                'recentOrders'
            ));
        }

        // VENDOR DASHBOARD

        // Inventory Summary
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $lowStockProducts = Product::where('quantity', '>', 0)
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->count();

        $outOfStockProducts = Product::where('quantity', '<=', 0)
            ->count();

        $inStockProducts = Product::whereColumn(
            'quantity',
            '>',
            'minimum_stock'
        )->count();

        // Today's Sales
        $todaySales = Order::where('status', 'fulfilled')
            ->whereDate('created_at', today())
            ->sum('total_amount');

        // Sales for the Last 7 Days
        $startDate = Carbon::today()->subDays(6);

        $salesRecords = Order::where('status', 'fulfilled')
            ->whereBetween('created_at', [
                $startDate->copy()->startOfDay(),
                Carbon::today()->endOfDay()
            ])
            ->selectRaw(
                'DATE(created_at) as sales_date,
                SUM(total_amount) as total_sales'
            )
            ->groupBy('sales_date')
            ->get()
            ->keyBy('sales_date');

        $salesByDay = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);
            $dateKey = $date->format('Y-m-d');

            $salesByDay[] = [
                'label' => $date->format('M d'),
                'amount' => (float) (
                    $salesRecords[$dateKey]->total_sales ?? 0
                ),
            ];
        }

        // Products That Need Restocking
        $lowStockList = Product::whereColumn(
            'quantity',
            '<=',
            'minimum_stock'
        )
            ->orderBy('quantity')
            ->take(5)
            ->get();

        // Recent Stock Movements
        $recentMovements = StockMovement::with('product')
            ->latest()
            ->take(5)
            ->get();

        // Recent Orders
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'lowStockProducts',
            'outOfStockProducts',
            'inStockProducts',
            'todaySales',
            'salesByDay',
            'lowStockList',
            'recentMovements',
            'recentOrders'
        ));
    }
}

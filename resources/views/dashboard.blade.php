<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Dashboard Overview
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Welcome to your Sari-sari Store Inventory System
            </p>
        </div>
    </x-slot>

    <div class="space-y-8">

        @if (Auth::user()->role !== 'vendor')

            {{-- CUSTOMER DASHBOARD --}}

            <div>
                <h3 class="text-xl font-bold text-slate-800">
                    Welcome, {{ Auth::user()->name }}!
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    Browse available products and keep track of your purchases.
                </p>
            </div>

            {{-- Customer Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Available Products</p>
                    <h3 class="text-3xl font-bold text-blue-600 mt-3">
                        {{ $availableProducts }}
                    </h3>
                    <p class="text-xs text-blue-600 mt-3">
                        Products available for purchase
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">My Total Orders</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-3">
                        {{ $myTotalOrders }}
                    </h3>
                    <p class="text-xs text-blue-600 mt-3">
                        Your recorded purchases
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Fulfiled Orders</p>
                    <h3 class="text-3xl font-bold text-emerald-600 mt-3">
                        {{ $myFulfilledOrders }}
                    </h3>
                    <p class="text-xs text-emerald-600 mt-3">
                        Successfully fulfilled purchases
                    </p>
                </div>

            </div>

            {{-- Customer Recent Orders --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200">

                <div class="p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            My Recent Orders
                        </h3>
                        <p class="text-sm text-slate-500">
                            Your latest purchase transactions
                        </p>
                    </div>

                    <a href="{{ route('orders.index') }}"
                       class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                        View My Orders &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto p-6">
                    <table class="w-full text-left">
                        <thead class="text-xs uppercase text-slate-500">
                            <tr>
                                <th class="py-3">Order ID</th>
                                <th class="py-3">Amount</th>
                                <th class="py-3">Status</th>
                                <th class="py-3">Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($recentOrders as $order)
                                <tr class="border-t border-slate-100">
                                    <td class="py-3 text-sm font-medium text-slate-800">
                                        #{{ $order->id }}
                                    </td>

                                    <td class="py-3 text-sm text-slate-600">
                                        &#8369;{{ number_format($order->total_amount, 2) }}
                                    </td>

                                    <td class="py-3 text-sm">
                                        @if ($order->status === 'fulfilled')
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Fulfilled
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3 text-sm text-slate-600">
                                        {{ $order->created_at->format('M d, Y h:i A') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-500">
                                        You haven't placed any orders yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

            {{-- Browse Products --}}
            <div class="bg-blue-50 rounded-2xl p-8 border border-blue-100">
                <h3 class="text-xl font-bold text-slate-800">
                    Ready to Shop?
                </h3>
                <p class="text-sm text-slate-600 mt-2">
                    Explore our available products and place your order.
                </p>

                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center mt-5 px-5 py-3 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 transition">
                    Browse Products &rarr;
                </a>
            </div>

        @else

            {{-- VENDOR DASHBOARD --}}

            <div>
                <h3 class="text-xl font-bold text-slate-800">
                    Welcome, {{ Auth::user()->name }}!
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    Here's your store's inventory and sales overview.
                </p>
            </div>

            {{-- Vendor Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Total Products</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-3">
                        {{ $totalProducts }}
                    </h3>
                    <p class="text-xs text-blue-600 mt-3">Registered products</p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Total Categories</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-3">
                        {{ $totalCategories }}
                    </h3>
                    <p class="text-xs text-blue-600 mt-3">Product classifications</p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Low Stock Products</p>
                    <h3 class="text-3xl font-bold text-amber-600 mt-3">
                        {{ $lowStockProducts }}
                    </h3>
                    <p class="text-xs text-amber-600 mt-3">Products needing attention</p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Today's Sales</p>
                    <h3 class="text-3xl font-bold text-emerald-600 mt-3">
                        &#8369;{{ number_format($todaySales, 2) }}
                    </h3>
                    <p class="text-xs text-emerald-600 mt-3">Fulfiled Orders today</p>
                </div>

            </div>

            {{-- Sales Analytics and Inventory Overview --}}
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                {{-- Sales Chart --}}
                <div class="xl:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-slate-200">

                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">
                                Sales Analytics
                            </h3>
                            <p class="text-sm text-slate-500">
                                Sales performance over the last 7 days
                            </p>
                        </div>

                        <span class="text-xs bg-blue-50 text-blue-700 px-3 py-2 rounded-full">
                            Last 7 Days
                        </span>
                    </div>

                    @php
                        $maximumSales = max(1, collect($salesByDay)->max('amount'));
                    @endphp

                    <div class="flex items-end justify-between gap-3 h-56 border-b border-slate-200 pb-2">

                        @foreach ($salesByDay as $day)
                            @php
                                $barHeight = ($day['amount'] / $maximumSales) * 100;
                            @endphp

                            <div class="flex-1 flex flex-col items-center justify-end h-full gap-2">

                                <span class="text-xs text-slate-500">
                                    &#8369;{{ number_format($day['amount'], 0) }}
                                </span>

                                <div class="w-full max-w-12 bg-blue-600 rounded-t-lg hover:bg-blue-700 transition"
                                     style="height: {{ max(3, $barHeight) }}%">
                                </div>

                                <span class="text-xs text-slate-500">
                                    {{ $day['label'] }}
                                </span>

                            </div>
                        @endforeach

                    </div>

                </div>

                {{-- Inventory Overview --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">

                    <h3 class="text-lg font-bold text-slate-800">
                        Inventory Overview
                    </h3>

                    <p class="text-sm text-slate-500 mb-6">
                        Current product stock status
                    </p>

                    <div class="space-y-6">

                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-slate-600">In Stock</span>
                                <span class="font-semibold text-emerald-600">
                                    {{ $inStockProducts }}
                                </span>
                            </div>

                            <div class="w-full bg-slate-100 rounded-full h-3">
                                <div class="bg-emerald-500 h-3 rounded-full"
                                     style="width: {{ $totalProducts > 0 ? ($inStockProducts / $totalProducts) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-slate-600">Low Stock</span>
                                <span class="font-semibold text-amber-600">
                                    {{ $lowStockProducts }}
                                </span>
                            </div>

                            <div class="w-full bg-slate-100 rounded-full h-3">
                                <div class="bg-amber-500 h-3 rounded-full"
                                     style="width: {{ $totalProducts > 0 ? ($lowStockProducts / $totalProducts) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-slate-600">Out of Stock</span>
                                <span class="font-semibold text-red-600">
                                    {{ $outOfStockProducts }}
                                </span>
                            </div>

                            <div class="w-full bg-slate-100 rounded-full h-3">
                                <div class="bg-red-500 h-3 rounded-full"
                                     style="width: {{ $totalProducts > 0 ? ($outOfStockProducts / $totalProducts) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Low Stock Alerts --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200">

                <div class="p-6 border-b border-slate-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Low Stock Alerts
                        </h3>
                        <p class="text-sm text-slate-500">
                            Products that need restocking
                        </p>
                    </div>

                    <a href="{{ route('products.index') }}"
                       class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                        View Products &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                            <tr>
                                <th class="px-6 py-4">Product</th>
                                <th class="px-6 py-4">Current Stock</th>
                                <th class="px-6 py-4">Minimum Stock</th>
                                <th class="px-6 py-4">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($lowStockList as $product)
                                <tr class="border-t border-slate-100">
                                    <td class="px-6 py-4 font-medium text-slate-800">
                                        {{ $product->name }}
                                    </td>

                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $product->quantity }}
                                    </td>

                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $product->minimum_stock }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($product->quantity <= 0)
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Out of Stock
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                                Low Stock
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                                        All products have sufficient stock.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

            {{-- Recent Stock Movements and Orders --}}
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

                {{-- Recent Stock Movements --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200">

                    <div class="p-6 border-b border-slate-200">
                        <h3 class="text-lg font-bold text-slate-800">
                            Recent Stock Movements
                        </h3>
                        <p class="text-sm text-slate-500">
                            Latest inventory changes
                        </p>
                    </div>

                    <div class="overflow-x-auto p-6">
                        <table class="w-full text-left">
                            <thead class="text-xs uppercase text-slate-500">
                                <tr>
                                    <th class="py-3">Product</th>
                                    <th class="py-3">Type</th>
                                    <th class="py-3">Quantity</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($recentMovements as $movement)
                                    <tr class="border-t border-slate-100">
                                        <td class="py-3 text-sm font-medium text-slate-800">
                                            {{ $movement->product->name ?? 'Deleted Product' }}
                                        </td>

                                        <td class="py-3 text-sm">
                                            {{ ucfirst($movement->type) }}
                                        </td>

                                        <td class="py-3 text-sm text-slate-600">
                                            {{ $movement->quantity }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-6 text-center text-slate-500">
                                            No stock movements found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

                {{-- Recent Orders --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200">

                    <div class="p-6 border-b border-slate-200">
                        <h3 class="text-lg font-bold text-slate-800">
                            Recent Orders
                        </h3>
                        <p class="text-sm text-slate-500">
                            Latest store transactions
                        </p>
                    </div>

                    <div class="overflow-x-auto p-6">
                        <table class="w-full text-left">
                            <thead class="text-xs uppercase text-slate-500">
                                <tr>
                                    <th class="py-3">Order ID</th>
                                    <th class="py-3">Amount</th>
                                    <th class="py-3">Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($recentOrders as $order)
                                    <tr class="border-t border-slate-100">
                                        <td class="py-3 text-sm font-medium text-slate-800">
                                            #{{ $order->id }}
                                        </td>

                                        <td class="py-3 text-sm text-slate-600">
                                            &#8369;{{ number_format($order->total_amount, 2) }}
                                        </td>

                                        <td class="py-3 text-sm">
                                            {{ ucfirst($order->status) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-6 text-center text-slate-500">
                                            No orders found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <a href="{{ route('orders.index') }}"
                           class="text-sm font-semibold text-blue-600 mt-4 inline-block">
                            View All Orders &rarr;
                        </a>
                    </div>

                </div>

            </div>

        @endif

    </div>
</x-app-layout>

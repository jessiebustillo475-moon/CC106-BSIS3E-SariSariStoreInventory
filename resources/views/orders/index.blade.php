<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-100">
                    {{ Auth::user()->role === 'vendor' ? 'Order Management' : 'My Orders' }}
                </h2>
                <p class="text-sm text-slate-400 mt-1">
                    {{ Auth::user()->role === 'vendor'
                        ? 'View and manage store transactions.'
                        : 'View your purchase history.' }}
                </p>
            </div>

            <a href="{{ route('orders.create') }}"
               class="inline-flex items-center justify-center px-5 py-3 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 transition">
                + Create New Order
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-900 border border-green-700 text-green-200 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">

                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Total Orders</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $orders->count() }}
                    </h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Fulfilled Orders</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-2">
                        {{ $orders->where('status', 'fulfilled')->count() }}
                    </h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">
                        {{ Auth::user()->role === 'vendor' ? 'Total Sales' : 'Total Spent' }}
                    </p>
                    <h3 class="text-3xl font-bold text-blue-600 mt-2">
                        &#8369;{{ number_format($orders->sum('total_amount'), 2) }}
                    </h3>
                </div>

            </div>

            {{-- Order Table --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="p-6 border-b border-slate-200">
                    <h3 class="text-lg font-bold text-slate-800">
                        Order Records
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        List of recorded store transactions.
                    </p>
                </div>

                @if ($orders->isEmpty())

                    <div class="p-10 text-center">
                        <h3 class="text-lg font-semibold text-slate-700">
                            No orders found
                        </h3>
                        <p class="text-sm text-slate-500 mt-2">
                            You have no recorded orders yet.
                        </p>

                        <a href="{{ route('products.index') }}"
                           class="inline-block mt-5 px-5 py-3 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 transition">
                            Browse Products
                        </a>
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">

                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">
                                        Order ID
                                    </th>

                                    @if (Auth::user()->role === 'vendor')
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">
                                            Customer / User
                                        </th>
                                    @endif

                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">
                                        Total Amount
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">
                                        Status
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">
                                        Date
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">
                                        Action
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-slate-100">

                                @foreach ($orders as $order)
                                    <tr class="hover:bg-slate-50 transition">

                                        <td class="px-6 py-4 text-sm font-semibold text-slate-800">
                                            #{{ $order->id }}
                                        </td>

                                        @if (Auth::user()->role === 'vendor')
                                            <td class="px-6 py-4 text-sm text-slate-700">
                                                {{ $order->user->name ?? 'Walk-in Customer' }}
                                            </td>
                                        @endif

                                        <td class="px-6 py-4 text-sm font-semibold text-slate-800">
                                            &#8369;{{ number_format($order->total_amount, 2) }}
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($order->status === 'placed')
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                                    Placed
                                                </span>
                                            @elseif ($order->status === 'confirmed')
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">
                                                    Confirmed
                                                </span>
                                            @elseif ($order->status === 'fulfilled')
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                                    Fulfilled
                                                </span>
                                            @elseif ($order->status === 'cancelled')
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                                    Cancelled
                                                </span>
                                            @else
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-700">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 text-sm text-slate-600">
                                            {{ $order->created_at->format('M d, Y h:i A') }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <a href="{{ route('orders.show', $order) }}"
                                               class="text-blue-600 font-semibold text-sm hover:text-blue-800">
                                                View Details &rarr;
                                            </a>
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                @endif
            </div>

            {{-- Vendor Navigation Links --}}
            @if (Auth::user()->role === 'vendor')
                <div class="flex flex-wrap gap-4 mt-6 text-sm">

                    <a href="{{ route('products.index') }}"
                       class="text-blue-600 hover:text-blue-800 font-medium">
                        Manage Products
                    </a>

                    <a href="{{ route('stock-movements.index') }}"
                       class="text-blue-600 hover:text-blue-800 font-medium">
                        Stock Movements
                    </a>

                </div>
            @endif

        </div>
    </div>
</x-app-layout>

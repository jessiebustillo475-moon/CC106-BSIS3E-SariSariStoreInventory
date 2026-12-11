<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Order Details
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Review transaction information and purchased products.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Navigation --}}
            <div class="flex flex-wrap gap-4 mb-6 text-sm">
                <a href="{{ route('orders.index') }}"
                   class="text-blue-600 font-medium hover:text-blue-800">
                    &larr; Back to Orders
                </a>

                <a href="{{ route('orders.create') }}"
                   class="text-blue-600 font-medium hover:text-blue-800">
                    Create Another Order
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-900 border border-green-700 text-green-200 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Order Information --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-8">

                <div class="p-6 border-b border-slate-200">
                    <h3 class="text-lg font-bold text-slate-800">
                        Order Information
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Transaction reference and customer information.
                    </p>
                </div>

                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                    <div>
                        <p class="text-sm text-slate-500">Order ID</p>
                        <p class="text-lg font-bold text-slate-800 mt-1">
                            #{{ $order->id }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Customer</p>
                        <p class="text-lg font-semibold text-slate-800 mt-1">
                            {{ $order->user->name ?? 'Walk-in Customer' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Status</p>

                        <div class="mt-2">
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
                        </div>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Date and Time</p>
                        <p class="text-sm font-semibold text-slate-800 mt-2">
                            {{ $order->created_at->format('M d, Y') }}
                        </p>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $order->created_at->format('h:i A') }}
                        </p>
                    </div>

                </div>

                {{-- Vendor Status Controls --}}
                @if (Auth::user()->role === 'vendor' && in_array($order->status, ['placed', 'confirmed']))
                    <div class="p-6 border-t border-slate-200 bg-slate-50">
                        <h3 class="text-lg font-bold text-slate-800 mb-2">
                            Manage Order Status
                        </h3>

                        <p class="text-sm text-slate-500 mb-4">
                            Choose the next valid status for this order.
                        </p>

                        @if ($errors->has('status'))
                            <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded-lg text-sm">
                                {{ $errors->first('status') }}
                            </div>
                        @endif

                        <div class="flex flex-wrap gap-3">

                            @if ($order->status === 'placed')
                                <form method="POST" action="{{ route('orders.update-status', $order) }}">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="confirmed">

                                    <button type="submit"
                                            class="px-5 py-3 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 transition">
                                        Confirm Order
                                    </button>
                                </form>
                            @endif

                            @if ($order->status === 'confirmed')
                                <form method="POST" action="{{ route('orders.update-status', $order) }}">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="fulfilled">

                                    <button type="submit"
                                            class="px-5 py-3 bg-green-600 text-white text-sm font-semibold rounded-xl hover:bg-green-700 transition">
                                        Fulfill Order
                                    </button>
                                </form>
                            @endif

                            <form method="POST"
                                  action="{{ route('orders.update-status', $order) }}"
                                  onsubmit="return confirm('Are you sure you want to cancel this order? Reserved stock will be restored.');">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="cancelled">

                                <button type="submit"
                                        class="px-5 py-3 bg-red-600 text-white text-sm font-semibold rounded-xl hover:bg-red-700 transition">
                                    Cancel Order
                                </button>
                            </form>

                        </div>
                    </div>
                @elseif (in_array($order->status, ['fulfilled', 'cancelled']))
                    <div class="p-6 border-t border-slate-200 bg-slate-50">
                        <p class="text-sm font-medium text-slate-600">
                            This order has reached its final status. No further status changes are allowed.
                        </p>
                    </div>
                @endif

            </div>

            {{-- Purchased Products --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="p-6 border-b border-slate-200">
                    <h3 class="text-lg font-bold text-slate-800">
                        Purchased Products
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Products included in this transaction.
                    </p>
                </div>

                @if ($order->items->isEmpty())

                    <div class="p-10 text-center">
                        <p class="text-slate-500">
                            No items found in this order.
                        </p>
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">

                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">
                                        Product
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">
                                        Quantity
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">
                                        Unit Price
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase">
                                        Subtotal
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-slate-100">

                                @foreach ($order->items as $item)
                                    <tr class="hover:bg-slate-50 transition">

                                        <td class="px-6 py-4 text-sm font-semibold text-slate-800">
                                            {{ $item->product->name ?? 'Product no longer available' }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-slate-700">
                                            {{ $item->quantity }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-slate-700">
                                            &#8369;{{ number_format($item->price, 2) }}
                                        </td>

                                        <td class="px-6 py-4 text-sm font-semibold text-slate-800">
                                            &#8369;{{ number_format($item->subtotal, 2) }}
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                @endif

                {{-- Total Amount --}}
                <div class="p-6 bg-slate-50 border-t border-slate-200">
                    <div class="flex justify-between items-center">
                        <span class="text-base font-semibold text-slate-700">
                            Total Amount
                        </span>

                        <span class="text-2xl font-bold text-blue-600">
                            &#8369;{{ number_format($order->total_amount, 2) }}
                        </span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>

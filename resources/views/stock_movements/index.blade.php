<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Stock Movement
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Monitor and manage stock in and stock out transactions.
                </p>
            </div>

            <a href="{{ route('stock-movements.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition font-semibold shadow-sm">
                <span class="text-lg">+</span>
                Record Stock Movement
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">

        @if (session('success'))
            <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        <!-- Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Total Movements</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-2">
                    {{ $movements->count() }}
                </h3>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Stock In Transactions</p>
                <h3 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $movements->where('type', 'stock_in')->count() }}
                </h3>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Stock Out Transactions</p>
                <h3 class="text-3xl font-bold text-red-600 mt-2">
                    {{ $movements->where('type', 'stock_out')->count() }}
                </h3>
            </div>

        </div>

        <!-- Movement Table -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

            <div class="p-5 border-b border-slate-200">
                <h3 class="font-bold text-lg text-slate-800">
                    Stock Movement History
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    View all recorded inventory transactions.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Product</th>
                            <th class="px-6 py-4">Movement Type</th>
                            <th class="px-6 py-4">Quantity</th>
                            <th class="px-6 py-4">Performed By</th>
                            <th class="px-6 py-4">Remarks</th>
                            <th class="px-6 py-4">Date</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($movements as $movement)

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $movement->product->name ?? 'Deleted Product' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($movement->type === 'stock_in')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Stock In
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Stock Out
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $movement->quantity }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $movement->user->name ?? 'System / Unknown' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $movement->remarks ?? 'N/A' }}
                                </td>

                                <td class="px-6 py-4 text-slate-500 whitespace-nowrap">
                                    {{ $movement->created_at->format('M d, Y h:i A') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <p class="text-slate-500 font-medium">
                                        No stock movements recorded yet.
                                    </p>
                                    <p class="text-sm text-slate-400 mt-1">
                                        Record your first stock movement to get started.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>

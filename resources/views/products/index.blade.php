<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    {{ Auth::user()->role === 'vendor' ? 'Product Management' : 'Browse Products' }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    {{ Auth::user()->role === 'vendor'
                        ? 'Manage your store products and inventory.'
                        : 'Browse available products and place your order.' }}
                </p>
            </div>

            @if (Auth::user()->role === 'vendor')
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition font-semibold shadow-sm">
                    <span class="text-lg">+</span>
                    Add New Product
                </a>
            @else
              <a href="{{ route('orders.create') }}"
   style="display: inline-block !important; background: #2563eb !important; color: #ffffff !important; padding: 10px 18px !important; border-radius: 8px; font-weight: bold; text-decoration: none; visibility: visible; opacity: 1;">
    Order Now
</a>
            @endif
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
                <p class="text-sm text-slate-500">Total Products Found</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-2">
                    {{ $products->total() }}
                </h3>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Products on This Page</p>
                <h3 class="text-3xl font-bold text-blue-600 mt-2">
                    {{ $products->count() }}
                </h3>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Available Categories</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-2">
                    {{ $categories->count() }}
                </h3>
            </div>

        </div>

        <!-- Search and Filter -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">

            <form action="{{ route('products.index') }}" method="GET"
                  class="grid grid-cols-1 md:grid-cols-3 gap-3">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Search Product
                    </label>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Product name or barcode..."
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Filter by Category
                    </label>

                    <select name="category_id"
                            class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                        <option value="">All Categories</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="flex-1 px-4 py-2.5 bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition font-medium">
                        Search
                    </button>

                    <a href="{{ route('products.index') }}"
                       class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition font-medium text-center">
                        Reset
                    </a>
                </div>

            </form>

        </div>

        <!-- Product Table -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

            <div class="p-5 border-b border-slate-200">
                <h3 class="font-bold text-lg text-slate-800">
                    {{ Auth::user()->role === 'vendor' ? 'Product List' : 'Available Products' }}
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    {{ Auth::user()->role === 'vendor'
                        ? 'View and manage your registered products.'
                        : 'Choose a product and proceed to checkout.' }}
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Product</th>
                            <th class="px-6 py-4">Category</th>

                            @if (Auth::user()->role === 'vendor')
                                <th class="px-6 py-4">Barcode</th>
                            @endif

                            <th class="px-6 py-4">Price</th>
                            <th class="px-6 py-4">Available Stock</th>
                            <th class="px-6 py-4">Stock Status</th>
                            <th class="px-6 py-4 text-center">
                                {{ Auth::user()->role === 'vendor' ? 'Actions' : 'Order' }}
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($products as $product)

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $product->name }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </td>

                                @if (Auth::user()->role === 'vendor')
                                    <td class="px-6 py-4 text-slate-500">
                                        {{ $product->barcode ?? 'N/A' }}
                                    </td>
                                @endif

                                <td class="px-6 py-4 font-medium text-slate-800">
                                    &#8369;{{ number_format($product->price, 2) }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $product->quantity }}
                                </td>

                                <td class="px-6 py-4">

                                    @if ($product->quantity <= 0)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Out of Stock
                                        </span>

                                    @elseif ($product->quantity <= $product->minimum_stock)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                            Low Stock
                                        </span>

                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            In Stock
                                        </span>
                                    @endif

                                </td>

                                <td class="px-6 py-4">

                                    @if (Auth::user()->role === 'vendor')

                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('products.edit', $product) }}"
                                               class="px-3 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition font-medium">
                                                Edit
                                            </a>

                                            <form action="{{ route('products.destroy', $product) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this product?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition font-medium">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    @else

                                        @if ($product->quantity > 0)
                                            <a href="{{ route('orders.create') }}"
                                               class="inline-block px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                                                Order Now
                                            </a>
                                        @else
                                            <span class="text-sm text-red-500 font-medium">
                                                Unavailable
                                            </span>
                                        @endif

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="{{ Auth::user()->role === 'vendor' ? 7 : 6 }}"
                                    class="px-6 py-12 text-center">
                                    <p class="text-slate-500 font-medium">
                                        No products found.
                                    </p>
                                    <p class="text-sm text-slate-400 mt-1">
                                        Try changing your search or category filter.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if ($products->hasPages())
                <div class="p-5 border-t border-slate-200">
                    {{ $products->links() }}
                </div>
            @endif

        </div>

    </div>

</x-app-layout>

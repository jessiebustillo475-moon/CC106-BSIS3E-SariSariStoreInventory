<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Add New Product
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Add a new item to your store inventory.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <a href="{{ route('products.index') }}"
                   class="text-blue-600 font-medium hover:text-blue-800">
                    &larr; Back to Products
                </a>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                    <p class="font-semibold mb-2">Please correct the following:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="p-6 border-b border-slate-200">
                    <h3 class="text-lg font-bold text-slate-800">
                        Product Information
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Complete the details below to register a product.
                    </p>
                </div>

                <form action="{{ route('products.store') }}" method="POST" class="p-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Product Name
                            </label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Enter product name"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Category
                            </label>
                            <select name="category_id"
                                    class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                                    required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Barcode <span class="text-slate-400 font-normal">(Optional)</span>
                            </label>
                            <input type="text"
                                   name="barcode"
                                   value="{{ old('barcode') }}"
                                   placeholder="Enter barcode"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Price (&#8369;)
                            </label>
                            <input type="number"
                                   name="price"
                                   step="0.01"
                                   min="0"
                                   value="{{ old('price') }}"
                                   placeholder="0.00"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Initial Quantity
                            </label>
                            <input type="number"
                                   name="quantity"
                                   min="0"
                                   value="{{ old('quantity', 0) }}"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                                   required>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Minimum Stock Level
                            </label>
                            <input type="number"
                                   name="minimum_stock"
                                   min="0"
                                   value="{{ old('minimum_stock', 5) }}"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                                   required>
                            <p class="text-xs text-slate-500 mt-2">
                                The system uses this value to identify products with low stock.
                            </p>
                        </div>

                    </div>

                    <div class="flex flex-col sm:flex-row justify-end gap-3 mt-8 pt-6 border-t border-slate-200">

                        <a href="{{ route('products.index') }}"
                           class="px-5 py-3 text-center bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 font-medium">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold shadow-sm">
                            Save Product
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>

</x-app-layout>

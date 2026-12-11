<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Edit Product
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Update product information and inventory details.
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

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="p-6 border-b border-slate-200">
                    <h3 class="text-lg font-bold text-slate-800">
                        {{ $product->name }}
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Editing Product ID: #{{ $product->id }}
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mx-6 mt-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700">
                        <p class="font-semibold mb-2">
                            Please correct the following errors:
                        </p>
                        <ul class="list-disc pl-5 text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('products.update', $product) }}"
                      method="POST"
                      class="p-6">

                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Product Name
                            </label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $product->name) }}"
                                   required
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Category
                            </label>
                            <select name="category_id"
                                    required
                                    class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                                   value="{{ old('barcode', $product->barcode) }}"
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
                                   value="{{ old('price', $product->price) }}"
                                   required
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Quantity
                            </label>
                            <input type="number"
                                   name="quantity"
                                   min="0"
                                   value="{{ old('quantity', $product->quantity) }}"
                                   required
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Minimum Stock Level
                            </label>
                            <input type="number"
                                   name="minimum_stock"
                                   min="0"
                                   value="{{ old('minimum_stock', $product->minimum_stock) }}"
                                   required
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            <p class="text-xs text-slate-500 mt-2">
                                This determines when the product is marked as low stock.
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
                            Update Product
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>

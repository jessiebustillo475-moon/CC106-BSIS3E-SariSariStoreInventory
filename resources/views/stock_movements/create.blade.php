<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Record Stock Movement
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Record stock additions and deductions in your inventory.
            </p>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-5 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                    <p class="font-semibold mb-2">
                        Please correct the following errors:
                    </p>

                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('stock-movements.store') }}" method="POST">
                @csrf

                <!-- Product -->
                <div class="mb-5">
                    <label for="product_id" class="block text-sm font-semibold text-slate-700 mb-2">
                        Select Product <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="product_id"
                        name="product_id"
                        required
                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">Choose a product</option>

                        @foreach ($products as $product)
                            <option
                                value="{{ $product->id }}"
                                {{ old('product_id') == $product->id ? 'selected' : '' }}
                            >
                                {{ $product->name }} (Available: {{ $product->quantity }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Movement Type -->
                <div class="mb-5">
                    <label for="type" class="block text-sm font-semibold text-slate-700 mb-2">
                        Movement Type <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="type"
                        name="type"
                        required
                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">Select Movement Type</option>

                        <option value="stock_in" {{ old('type') == 'stock_in' ? 'selected' : '' }}>
                            Stock In - Add Inventory
                        </option>

                        <option value="stock_out" {{ old('type') == 'stock_out' ? 'selected' : '' }}>
                            Stock Out - Remove Inventory
                        </option>
                    </select>
                </div>

                <!-- Quantity -->
                <div class="mb-5">
                    <label for="quantity" class="block text-sm font-semibold text-slate-700 mb-2">
                        Quantity <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="1"
                        value="{{ old('quantity') }}"
                        placeholder="Enter quantity"
                        required
                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    >
                </div>

                <!-- Remarks -->
                <div class="mb-6">
                    <label for="remarks" class="block text-sm font-semibold text-slate-700 mb-2">
                        Remarks (Optional)
                    </label>

                    <textarea
                        id="remarks"
                        name="remarks"
                        rows="4"
                        placeholder="Enter reason or additional information..."
                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    >{{ old('remarks') }}</textarea>
                </div>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-3">

                    <button
                        type="submit"
                        class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold transition"
                    >
                        Record Movement
                    </button>

                    <a
                        href="{{ route('stock-movements.index') }}"
                        class="px-5 py-2.5 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 font-semibold text-center transition"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>

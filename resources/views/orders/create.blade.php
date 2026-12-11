<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Place Your Order
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Select products and enter the quantities you want to purchase.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <a href="{{ route('products.index') }}"
                   class="text-blue-600 font-medium hover:text-blue-800">
                    &larr; Back to Products
                </a>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-red-700">
                    <p class="font-semibold mb-2">Please check your order:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-xl p-6">

                <form method="POST" action="{{ route('orders.store') }}" id="order-form">
                    @csrf

                    <div id="order-items" class="space-y-4">

                        <div class="order-item grid grid-cols-1 md:grid-cols-12 gap-4 items-end border-b pb-4">

                            <div class="md:col-span-6">
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Product
                                </label>

                                <select name="products[0][product_id]"
                                        class="product-select w-full rounded-lg border-slate-300"
                                        required>

                                    <option value="">Select a product</option>

                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}"
                                                data-price="{{ $product->price }}"
                                                data-stock="{{ $product->quantity }}"
                                                @if ($product->quantity <= 0) disabled @endif>

                                            {{ $product->name }}
                                            — ₱{{ number_format($product->price, 2) }}
                                            (Stock: {{ $product->quantity }})

                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Quantity
                                </label>

                                <input type="number"
                                       name="products[0][quantity]"
                                       class="quantity-input w-full rounded-lg border-slate-300"
                                       min="1"
                                       value="1"
                                       required>
                            </div>

                            <div class="md:col-span-2">
                                <p class="text-sm text-slate-500 mb-2">Subtotal</p>
                                <p class="line-total font-semibold text-slate-800">
                                    ₱0.00
                                </p>
                            </div>

                            <div class="md:col-span-2">
                                <button type="button"
                                        class="remove-item hidden w-full rounded-lg bg-red-100 px-3 py-2 text-red-700 hover:bg-red-200">
                                    Remove
                                </button>
                            </div>

                        </div>
                    </div>

                    <div class="mt-5">
                        <button type="button"
                                id="add-item"
                                class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200">
                            + Add Another Product
                        </button>
                    </div>

                    <!-- Order Total -->
                    <div class="mt-8 border-t pt-5">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-slate-700">
                                Grand Total
                            </span>

                            <span id="grand-total"
                                  class="text-2xl font-bold text-indigo-600">
                                ₱0.00
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                        <p class="text-sm text-slate-500">
                            Stock and total amount will be verified during checkout.
                        </p>

                        <button type="submit"
                                class="rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700">
                            Place Order
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        let itemIndex = 1;

        const container = document.getElementById('order-items');
        const addButton = document.getElementById('add-item');
        const orderForm = document.getElementById('order-form');

        const pesoFormatter = new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP'
        });

        function updateOrder() {
            const rows = container.querySelectorAll('.order-item');
            let grandTotal = 0;

            const selectedProducts = Array.from(rows)
                .map(row => row.querySelector('.product-select').value)
                .filter(value => value !== '');

            rows.forEach(row => {
                const select = row.querySelector('.product-select');
                const quantityInput = row.querySelector('.quantity-input');
                const lineTotal = row.querySelector('.line-total');

                const selectedOption = select.options[select.selectedIndex];

                let price = 0;
                let stock = 0;
                let quantity = Number(quantityInput.value);

                if (select.value !== '') {
                    price = Number(selectedOption.dataset.price);
                    stock = Number(selectedOption.dataset.stock);

                    quantityInput.max = stock;

                    if (quantity > stock) {
                        quantityInput.value = stock;
                        quantity = stock;
                    }
                } else {
                    quantityInput.removeAttribute('max');
                }

                const validQuantity =
                    Number.isInteger(quantity) &&
                    quantity >= 1 &&
                    quantity <= stock;

                const subtotal = select.value !== '' && validQuantity
                    ? price * quantity
                    : 0;

                lineTotal.textContent = pesoFormatter.format(subtotal);

                grandTotal += subtotal;

                quantityInput.setCustomValidity(
                    select.value !== '' && !validQuantity
                        ? 'Enter a quantity within the available stock.'
                        : ''
                );

                // Prevent duplicate product selections.
                Array.from(select.options).forEach(option => {
                    if (option.value === '') return;

                    const usedByAnotherRow = rows.length > 1 &&
                        Array.from(rows).some(otherRow => {
                            return otherRow !== row &&
                                otherRow.querySelector('.product-select').value === option.value;
                        });

                    const outOfStock = Number(option.dataset.stock) <= 0;

                    option.disabled = usedByAnotherRow || outOfStock;
                });
            });

            document.getElementById('grand-total').textContent =
                pesoFormatter.format(grandTotal);

            // Disable Add button when no unused products remain.
            const availableProducts = Array.from(
                rows[0].querySelectorAll('.product-select option')
            ).filter(option => {
                return option.value !== '' &&
                    Number(option.dataset.stock) > 0 &&
                    !selectedProducts.includes(option.value);
            });

            addButton.disabled = availableProducts.length === 0;
            addButton.classList.toggle('opacity-50', addButton.disabled);
            addButton.classList.toggle('cursor-not-allowed', addButton.disabled);
        }

        addButton.addEventListener('click', function () {
            const firstItem = container.querySelector('.order-item');
            const newItem = firstItem.cloneNode(true);

            const select = newItem.querySelector('.product-select');
            const quantityInput = newItem.querySelector('.quantity-input');

            select.name = `products[${itemIndex}][product_id]`;
            select.value = '';

            quantityInput.name = `products[${itemIndex}][quantity]`;
            quantityInput.value = 1;
            quantityInput.removeAttribute('max');
            quantityInput.setCustomValidity('');

            newItem.querySelector('.line-total').textContent = '₱0.00';

            newItem.querySelector('.remove-item').classList.remove('hidden');

            container.appendChild(newItem);

            itemIndex++;

            updateOrder();
        });

        container.addEventListener('click', function (event) {
            if (event.target.classList.contains('remove-item')) {
                event.target.closest('.order-item').remove();
                updateOrder();
            }
        });

        container.addEventListener('change', function (event) {
            if (event.target.classList.contains('product-select')) {
                updateOrder();
            }
        });

        container.addEventListener('input', function (event) {
            if (event.target.classList.contains('quantity-input')) {
                updateOrder();
            }
        });

        orderForm.addEventListener('submit', function (event) {
            updateOrder();

            if (!orderForm.checkValidity()) {
                event.preventDefault();
                orderForm.reportValidity();
            }
        });

        updateOrder();
    </script>

</x-app-layout>

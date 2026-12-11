<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = Order::with(['user', 'items.product'])
            ->latest();

        if ($user->role === 'consumer') {
            $query->where('user_id', $user->id);
        }

        $orders = $query->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $products = Product::where('quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return view('orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id|distinct',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        $order = DB::transaction(function () use ($validated) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_amount' => 0,
                'status' => 'placed',
            ]);

            $orderItems = [];
            $totalAmount = 0;

            foreach ($validated['products'] as $item) {
                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = (int) $item['quantity'];

                if ($product->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'products' => "Not enough stock for {$product->name}. Available quantity: {$product->quantity}.",
                    ]);
                }

                $price = $product->price;
                $subtotal = $price * $quantity;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];

                $totalAmount += $subtotal;

                // Reserve stock when the consumer places the order.
                $product->decrement('quantity', $quantity);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'type' => 'stock_out',
                    'quantity' => $quantity,
                    'remarks' => "Stock reserved for order #{$order->id}.",
                ]);
            }

            $order->items()->createMany($orderItems);

            $order->update([
                'total_amount' => $totalAmount,
            ]);

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order placed successfully.');
    }

    public function show(Order $order)
    {
        $user = Auth::user();

        if (
            $user->role !== 'vendor' &&
            $order->user_id !== $user->id
        ) {
            abort(403, 'You do not have permission to view this order.');
        }

        $order->load(['user', 'items.product']);

        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:confirmed,fulfilled,cancelled',
        ]);

        $newStatus = $validated['status'];

        DB::transaction(function () use ($order, $newStatus) {

            // Lock the order to prevent duplicate status changes.
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $allowedTransitions = [
                'placed' => ['confirmed', 'cancelled'],
                'confirmed' => ['fulfilled', 'cancelled'],
            ];

            $currentStatus = $lockedOrder->status;

            if (
                !isset($allowedTransitions[$currentStatus]) ||
                !in_array($newStatus, $allowedTransitions[$currentStatus], true)
            ) {
                throw ValidationException::withMessages([
                    'status' => 'This order cannot be changed from '
                        . $currentStatus . ' to ' . $newStatus . '.',
                ]);
            }

            // Restore reserved stock if the vendor cancels the order.
            if ($newStatus === 'cancelled') {

                $items = $lockedOrder->items()
                    ->orderBy('product_id')
                    ->get();

                foreach ($items as $item) {
                    $product = Product::whereKey($item->product_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $product->increment('quantity', $item->quantity);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => Auth::id(),
                        'type' => 'stock_in',
                        'quantity' => $item->quantity,
                        'remarks' => "Stock restored because order #{$lockedOrder->id} was cancelled.",
                    ]);
                }
            }

            $lockedOrder->status = $newStatus;
            $lockedOrder->save();
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Order status updated to ' . ucfirst($newStatus) . '.');
    }
}

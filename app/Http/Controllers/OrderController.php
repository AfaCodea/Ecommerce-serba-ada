<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items.product.primaryImage');

        return view('orders.show', compact('order'));
    }

    public function checkout()
    {
        $cartItems = CartItem::with('product.primaryImage')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $shippingCost = 15000; // Fixed shipping cost
        $total = $subtotal + $shippingCost;

        return view('orders.checkout', compact('cartItems', 'subtotal', 'shippingCost', 'total'));
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:500',
            'payment_method' => 'required|string|in:bank_transfer,credit_card,cod',
            'notes' => 'nullable|string|max:500'
        ]);

        $cartItems = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        DB::beginTransaction();
        try {
            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'shipping_address' => $request->shipping_address,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
                'total_amount' => 0
            ]);

            $totalAmount = 0;
            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;
                $itemTotal = $product->price * $cartItem->quantity;
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $cartItem->quantity,
                    'price' => $product->price,
                    'total' => $itemTotal
                ]);
                
                $totalAmount += $itemTotal;
            }

            // Add shipping cost
            $totalAmount += 15000;
            $order->update(['total_amount' => $totalAmount]);

            // Clear cart
            CartItem::where('user_id', auth()->id())->delete();
            
            DB::commit();
            
            return redirect()->route('orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat dengan nomor: ' . $order->order_number);
            
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
        }
    }
}

<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Products;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

trait ManagesCart
{
    /**
     * Route name tujuan redirect setelah aksi cart.
     * Didefinisikan oleh controller pemakai trait.
     */
    abstract protected function cartRedirectRoute(): string;

    public function post_orders(Request $request, $id)
    {
        $product = Products::findOrFail($id);
        $cart = session('cart', []);

        // Checking if product already exist in cart
        if (isset($cart[$id])) {
            if ($cart[$id]['quantity'] < $product->product_quantity) {
                $cart[$id]['quantity']++;
            }
        } else {
            $cart[$id] = [
                'product_name' => $product->product_name,
                'price' => $product->product_price,
                'quantity' => 1,
            ];
        }

        session(['cart' => $cart]);

        return redirect()->route($this->cartRedirectRoute());
    }

    public function update_cart_quantity(Request $request, $id)
    {
        $product = Products::findOrFail($id);
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $quantity = max(1, (int) $request->quantity);

            if ($quantity > $product->product_quantity) {
                $quantity = $product->product_quantity;
            }

            $cart[$id]['quantity'] = $quantity;
            session(['cart' => $cart]);
        }

        return redirect()->route($this->cartRedirectRoute());
    }

    public function remove_cart(Request $request, $id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);

        return redirect()->route($this->cartRedirectRoute());
    }

    public function place_order(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route($this->cartRedirectRoute());
        }

        $validated = $request->validate([
            'customer_name' => 'required',
            'phone' => 'nullable',
            'email' => 'nullable|email',
            'address' => 'nullable',
        ]);

        $order = null;

        DB::transaction(function () use ($cart, $validated, &$order) {
            $grand_total = 0;
            foreach ($cart as $item) {
                $grand_total += $item['quantity'] * $item['price'];
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'] ?? null,
                'payment_method' => 'transfer',
                'payment_status' => 'belum_bayar',
                'status' => 'pending',
                'order_date' => now()->toDateString(),
                'total' => $grand_total,
            ]);

            foreach ($cart as $product_id => $item) {
                $product = Products::findOrFail($product_id);

                if ($product->product_quantity < $item['quantity']) {
                    throw new \Exception('Insufficient stock for ' . $product->product_name);
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['quantity'] * $item['price'],
                ]);

                // Decrease the product quantity in the product table
                $product->product_quantity -= $item['quantity'];
                $product->save();
            }
        });

        session()->forget('cart');

        return $this->afterOrderPlaced($order)
            ->with('order_message', 'Order placed successfully');
    }

    /**
     * Redirect setelah order berhasil dibuat.
     * Default: kembali ke halaman utama controller.
     * Bisa dioverride controller pemakai trait.
     */
    protected function afterOrderPlaced($order)
    {
        return redirect()->route($this->cartRedirectRoute());
    }
}

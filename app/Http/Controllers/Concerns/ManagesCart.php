<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Products;
use App\Models\ProductSize;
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

    /**
     * Cart valid: hanya entry format baru (punya product_id + size_id
     * dan varian size-nya masih ada di database).
     * Entry format lama (pra-varian ukuran) / varian terhapus
     * otomatis dibuang dari session — mencegah error "Undefined array key".
     */
    protected function validCart(): array
    {
        $cart = session('cart', []);

        $valid = array_filter($cart, function ($item) {
            return isset($item['product_id'], $item['size_id'], $item['size_name']);
        });

        if ($valid !== []) {
            $existing = ProductSize::whereIn('id', array_column($valid, 'size_id'))->pluck('id');
            $valid = array_filter($valid, fn ($item) => $existing->contains($item['size_id']));
        }

        if (count($valid) !== count($cart)) {
            session(['cart' => $valid]);
        }

        return $valid;
    }

    public function post_orders(Request $request, $id, $sizeId)
    {
        $product = Products::findOrFail($id);
        $size = ProductSize::where('product_id', $product->id)->findOrFail($sizeId);

        $cart = $this->validCart();
        $key = $product->id . ':' . $size->id;

        // Checking if size variant already exist in cart
        if (isset($cart[$key])) {
            if ($cart[$key]['quantity'] < $size->quantity) {
                $cart[$key]['quantity']++;
            }
        } else {
            $cart[$key] = [
                'product_id' => $product->id,
                'size_id' => $size->id,
                'product_name' => $product->product_name,
                'size_name' => $size->size,
                'price' => $product->product_price,
                'quantity' => 1,
            ];
        }

        session(['cart' => $cart]);

        return redirect()->route($this->cartRedirectRoute());
    }

    public function update_cart_quantity(Request $request, $sizeId)
    {
        $cart = $this->validCart();
        $key = collect($cart)->search(fn ($entry) => ($entry['size_id'] ?? null) == $sizeId);

        if ($key !== false) {
            $size = ProductSize::findOrFail($sizeId);
            $quantity = max(1, (int) $request->quantity);

            if ($quantity > $size->quantity) {
                $quantity = $size->quantity;
            }

            $cart[$key]['quantity'] = $quantity;
            session(['cart' => $cart]);
        }

        return redirect()->route($this->cartRedirectRoute());
    }

    public function remove_cart(Request $request, $sizeId)
    {
        $cart = $this->validCart();
        $key = collect($cart)->search(fn ($entry) => ($entry['size_id'] ?? null) == $sizeId);

        if ($key !== false) {
            unset($cart[$key]);
            session(['cart' => $cart]);
        }

        return redirect()->route($this->cartRedirectRoute());
    }

    public function place_order(Request $request)
    {
        $cart = $this->validCart();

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

            foreach ($cart as $item) {
                $size = ProductSize::findOrFail($item['size_id']);

                if ($size->quantity < $item['quantity']) {
                    throw new \Exception('Insufficient stock for ' . $item['product_name'] . ' (' . $item['size_name'] . ')');
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $size->product_id,
                    'product_size_id' => $size->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['quantity'] * $item['price'],
                ]);

                // Decrease the stock of this size variant
                $size->quantity -= $item['quantity'];
                $size->save();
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

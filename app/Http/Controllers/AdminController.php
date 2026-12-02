<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Products;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function add_category()
    {
        return view('admin.add_category');
    }

    public function post_add_category(Request $request)
    {
        $category = new Category();

        $category->category_name = $request->category_name;

        $category->save();

        return redirect()->back();
    }

    public function viewCategory()
    {
        $categories = Category::all();

        return view('admin.view_category', compact('categories'));
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return redirect()->back();
    }

    public function updateCategory($id)
    {
        $category = Category::find($id);

        return view('admin.update_category', compact('category'));
    }

    public function postUpdateCategory(Request $request, $id)
    {
        $category = Category::find($id);

        $category->category_name = $request->category_name;

        $category->save();

        return redirect('/view_category');
    }

    public function addSupplier()
    {
        return view('admin.add_supplier');
    }

    public function addSupplierPost(Request $request)
    {
        $supplier = new Supplier();

        $supplier->supplier_name = $request->supplier_name;
        $supplier->supplier_contact = $request->supplier_contact;

        $supplier->save();

        return redirect()->back();
    }

    public function viewSupplier()
    {
        $suppliers = Supplier::all();

        return view('admin.view_supplier', compact('suppliers'));
    }

    public function export_orders()
    {
        $orders = Order::with('items')->latest('id')->get();

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel Windows membaca UTF-8
            fputcsv($out, ['Order ID', 'Customer', 'Phone', 'Email', 'Status', 'Order Date', 'Total Items', 'Total (Rp)']);
            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->id,
                    $order->customer_name,
                    $order->phone,
                    $order->email,
                    $order->status,
                    $order->order_date->format('Y-m-d'),
                    $order->items->sum('quantity'),
                    $order->total,
                ]);
            }
            fclose($out);
        }, 'orders-' . now()->format('Y-m-d') . '.csv');
    }

    public function deleteSupplier($id)
    {
        $spl_supplier = Supplier::findOrFail($id);
        $spl_supplier->delete();
        return redirect()->back();
    }

    public function supplierUpdate($id)
    {
        $supplier = Supplier::find($id);

        return view('admin.update_supplier', compact('supplier'));
    }

    public function supplierUpdatePost(Request $request, $id)
    {
        $supplier = Supplier::find($id);

        $supplier->supplier_name = $request->supplier_name;
        $supplier->supplier_contact = $request->supplier_contact;

        $supplier->save();

        return redirect('/view_supplier');
    }

    public function addProduct()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('admin.add_product', compact('categories', 'suppliers'));
    }

    public function post_add_product(Request $request)
    {
        $image = $request->file('product_image');

        $product = new Products;
        $product->product_name = $request->product_name;
        $product->product_description = $request->product_description;
        $product->product_quantity = $request->product_quantity;
        $product->product_price = $request->product_price;
        $product->category_name = $request->category_name;
        $product->supplier_name = $request->supplier_name;

        if ($image) {
            $new_image_name = time() . '.' . $image->getClientOriginalExtension();
            $product->product_image = $new_image_name;
        }

        $saved = $product->save();

        if ($image && $saved) {
            $image->move(public_path('db_image'), $new_image_name);
        }

        return redirect()->route('admin.add_product')->with('add_product_message', 'Product added successfully');
    }

    public function viewProduct()
    {
        $products = Products::all();

        return view('admin.view_product', compact('products'));
    }

    public function delete_product($id)
    {
        $product = Products::findOrFail($id);
        $product->delete();

        return redirect()->back();
    }

    public function update_product($id)
    {
        $product = Products::findOrFail($id);
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('admin.update_product', compact('product', 'categories', 'suppliers'));
    }

    public function post_update_product(Request $request, $id)
    {
        $product = Products::findOrFail($id);

        $product->product_name = $request->product_name;
        $product->product_description = $request->product_description;
        $product->product_quantity = $request->product_quantity;
        $product->product_price = $request->product_price;
        $product->category_name = $request->category_name;
        $product->supplier_name = $request->supplier_name;

        $image = $request->file('product_image');

        if ($image) {
            $new_image_name = time() . '.' . $image->getClientOriginalExtension();
            $product->product_image = $new_image_name;
        }

        $saved = $product->save();

        if ($image && $saved) {
            $image->move(public_path('db_image'), $new_image_name);
        }

        return redirect()->route('admin.update_product', ['id' => $product->id])->with('update_product_message', 'Product updated successfully');
    }

    public function viewOrders()
    {
        $products = Products::where('product_quantity', '>', 0)->get();
        $cart = session('cart', []);
        $orders = Order::all();

        return view('admin.orders', compact('products', 'cart', 'orders'));
    }

    public function post_orders($id)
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

        return redirect()->route('admin.view_orders');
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

        return redirect()->route('admin.view_orders');
    }

    public function remove_cart($id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);

        return redirect()->route('admin.view_orders');
    }

    public function place_order(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('admin.view_orders');
        }

        $validated = $request->validate([
            'customer_name' => 'required',
            'phone' => 'nullable',
            'email' => 'nullable|email',
        ]);

        DB::transaction(function () use ($cart, $validated) {
            $grand_total = 0;
            foreach ($cart as $item) {
                $grand_total += $item['quantity'] * $item['price'];
            }

            $order = Order::create([
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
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

        return redirect()->route('admin.view_orders')->with('order_message', 'Order placed successfully');
    }

    public function view_order($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        return view('admin.view_order', compact('order'));
    }

    public function update_quantity(Request $request, $id)
    {
        $item = OrderItem::findOrFail($id);

        DB::transaction(function () use ($item, $request) {
            $product = Products::findOrFail($item->product_id);

            $new_quantity = max(1, (int) $request->quantity);
            $old_quantity = $item->quantity;

            // Find the difference
            $difference = $new_quantity - $old_quantity;

            // added quantity must not exceed the available stock
            if ($difference > 0 && $difference > $product->product_quantity) {
                $new_quantity = $old_quantity + $product->product_quantity;
                $difference = $new_quantity - $old_quantity;
            }

            // Update the quantity in the order items table
            $item->quantity = $new_quantity;
            $item->subtotal = $item->quantity * $item->price;
            $item->save();

            if ($difference > 0) {
                // Decrease the product quantity in the product table
                $product->product_quantity -= $difference;
                $product->save();
            } elseif ($difference < 0) {
                // Increase the product quantity in the product table
                $product->product_quantity += abs($difference);
                $product->save();
            }

            $item->order->total = $item->order->items()->sum('subtotal');
            $item->order->save();
        });

        return redirect()->back();
    }

    public function removeOrder($id)
    {
        $item = OrderItem::findOrFail($id);

        DB::transaction(function () use ($item) {
            $product = Products::findOrFail($item->product_id);

            // return the ordered quantity back to the product stock
            $product->product_quantity += $item->quantity;
            $product->save();

            $order = $item->order;

            $item->delete();

            $order->total = $order->items()->sum('subtotal');
            $order->save();
        });

        return redirect()->back();
    }
}

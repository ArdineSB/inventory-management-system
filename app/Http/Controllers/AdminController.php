<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Products;
use App\Models\ProductSize;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Concerns\ManagesCart;

class AdminController extends Controller
{
    use ManagesCart;

    protected function cartRedirectRoute(): string
    {
        return 'admin.view_orders';
    }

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
        $product->product_price = $request->product_price;
        $product->category_name = $request->category_name;
        $product->supplier_name = $request->supplier_name;

        if ($image) {
            $new_image_name = time() . '.' . $image->getClientOriginalExtension();
            $product->product_image = $new_image_name;
        }

        DB::transaction(function () use ($product, $request, $image, &$saved) {
            $saved = $product->save();

            // varian ukuran pertama — stok selanjutnya dikelola per ukuran
            if ($saved && $request->filled('size')) {
                ProductSize::create([
                    'product_id' => $product->id,
                    'size' => $request->size,
                    'quantity' => (int) ($request->product_quantity ?? 0),
                ]);
            }
        });

        if ($image && $saved) {
            $image->move(public_path('db_image'), $new_image_name);
        }

        return redirect()->route('admin.add_product')->with('add_product_message', 'Product added successfully');
    }

    public function viewProduct()
    {
        $products = Products::with('sizes')->get();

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
        $products = Products::whereHas('sizes', function ($query) {
            $query->where('quantity', '>', 0);
        })->with('sizes')->get();
        $cart = session('cart', []);
        $orders = Order::all();

        return view('admin.orders', compact('products', 'cart', 'orders'));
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
            $size = ProductSize::findOrFail($item->product_size_id);

            $new_quantity = max(1, (int) $request->quantity);
            $old_quantity = $item->quantity;

            // Find the difference
            $difference = $new_quantity - $old_quantity;

            // added quantity must not exceed the available stock of this size
            if ($difference > 0 && $difference > $size->quantity) {
                $new_quantity = $old_quantity + $size->quantity;
                $difference = $new_quantity - $old_quantity;
            }

            // Update the quantity in the order items table
            $item->quantity = $new_quantity;
            $item->subtotal = $item->quantity * $item->price;
            $item->save();

            if ($difference > 0) {
                // Decrease the stock of this size variant
                $size->quantity -= $difference;
                $size->save();
            } elseif ($difference < 0) {
                // Increase the stock of this size variant
                $size->quantity += abs($difference);
                $size->save();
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
            $size = ProductSize::findOrFail($item->product_size_id);

            // return the ordered quantity back to this size variant stock
            $size->quantity += $item->quantity;
            $size->save();

            $order = $item->order;

            $item->delete();

            $order->total = $order->items()->sum('subtotal');
            $order->save();
        });

        return redirect()->back();
    }

    /**
     * Memproses pesanan: pending -> disiapkan -> dikirim -> selesai.
     * Hanya boleh maju satu langkah sesuai alur gudang.
     */
    public function update_status(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:disiapkan,dikirim,selesai',
        ]);

        $nextStep = [
            'pending' => 'disiapkan',
            'disiapkan' => 'dikirim',
            'dikirim' => 'selesai',
        ];

        if (($nextStep[$order->status] ?? null) !== $validated['status']) {
            return redirect()->back()->with('status_error', 'Status tidak bisa langsung lompat ke "' . $validated['status'] . '".');
        }

        $order->status = $validated['status'];
        $order->save();

        return redirect()->back()->with('status_message', 'Status order #' . $order->id . ' kini "' . $validated['status'] . '".');
    }

    /**
     * Menandai pesanan sudah dibayar (konfirmasi pembayaran manual oleh admin:
     * transfer dicek admin, COD dilunasi saat pesanan tiba).
     */
    public function mark_paid(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->status === 'dibatalkan') {
            return redirect()->back()->with('status_error', 'Order yang dibatalkan tidak bisa ditandai lunas.');
        }

        $order->payment_status = 'dibayar';
        $order->save();

        return redirect()->back()->with('status_message', 'Pembayaran order #' . $order->id . ' ditandai lunas.');
    }

    /**
     * Membatalkan pesanan dan mengembalikan seluruh stok item ke gudang
     * dalam satu transaksi database.
     */
    public function cancel_order($id)
    {
        $order = Order::with('items')->findOrFail($id);

        if (in_array($order->status, ['dibatalkan', 'selesai'])) {
            return redirect()->back()->with('status_error', 'Order yang sudah selesai atau dibatalkan tidak bisa diproses lagi.');
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $size = ProductSize::findOrFail($item->product_size_id);

                // kembalikan stok item yang dibatalkan ke varian ukurannya
                $size->quantity += $item->quantity;
                $size->save();
            }

            $order->status = 'dibatalkan';
            $order->save();
        });

        return redirect()->back()->with('status_message', 'Order #' . $order->id . ' dibatalkan. Stok item sudah dikembalikan ke gudang.');
    }

    /**
     * Halaman Restock: daftar semua varian ukuran + stoknya,
     * plus form tambah ukuran baru per produk.
     */
    public function viewStock()
    {
        $products = Products::with('sizes')->orderBy('product_name')->get();
        $sizes = ProductSize::with('product')->orderBy('product_id')->orderBy('size')->get();

        return view('admin.restock', compact('products', 'sizes'));
    }

    /**
     * Tambah stok untuk satu varian ukuran (restock dari supplier).
     */
    public function restock(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $size = ProductSize::findOrFail($id);

        DB::transaction(function () use ($size, $validated) {
            $size->quantity += $validated['quantity'];
            $size->save();
        });

        return redirect()->back()->with('status_message', 'Restock berhasil: +' . $validated['quantity'] . ' pcs untuk ' . $size->product->product_name . ' ukuran ' . $size->size . '.');
    }

    /**
     * Tambah ukuran baru pada sebuah produk beserta stok awalnya.
     */
    public function add_size(Request $request, $id)
    {
        $validated = $request->validate([
            'size' => 'required|string|max:20',
            'quantity' => 'required|integer|min:0',
        ]);

        $product = Products::findOrFail($id);

        $exists = ProductSize::where('product_id', $product->id)
            ->where('size', $validated['size'])
            ->exists();

        if ($exists) {
            return redirect()->back()->with('status_error', 'Ukuran "' . $validated['size'] . '" sudah ada di produk ini — gunakan form restock untuk menambah stoknya.');
        }

        DB::transaction(function () use ($product, $validated) {
            ProductSize::create([
                'product_id' => $product->id,
                'size' => $validated['size'],
                'quantity' => $validated['quantity'],
            ]);
        });

        return redirect()->back()->with('status_message', 'Ukuran "' . $validated['size'] . '" ditambahkan ke ' . $product->product_name . ' dengan stok ' . $validated['quantity'] . ' pcs.');
    }
}

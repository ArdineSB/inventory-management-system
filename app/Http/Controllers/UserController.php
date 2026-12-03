<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Products;
use App\Models\Order;
use App\Http\Controllers\Concerns\ManagesCart;

class UserController extends Controller
{
    use ManagesCart;

    protected function cartRedirectRoute(): string
    {
        return 'user.catalog';
    }

    /**
     * Setelah checkout, langsung arahkan user ke detail pesanan
     * supaya instruksi pembayaran transfer langsung terlihat.
     */
    protected function afterOrderPlaced($order)
    {
        return redirect()->route('user.view_order', $order->id);
    }

    public function Dashboard(){
        if(Auth::check() && Auth::user()->type=="user"){
            $availableProducts = Products::where('product_quantity', '>', 0)->count();
            $myOrdersCount = Order::where('user_id', Auth::id())->count();
            $myOrders = Order::with('items')->where('user_id', Auth::id())->latest('id')->limit(5)->get();

            return view('user.dashboard', compact('availableProducts', 'myOrdersCount', 'myOrders'));
        } else if(Auth::check() && Auth::user()->type=="admin"){
            $totalProducts = Products::count();
            $stockSafe = Products::where('product_quantity', '>=', 6)->count();
            $ordersCount = Order::count();
            $ordersToday = Order::whereDate('order_date', now()->toDateString())->count();
            $lowStock = Products::whereBetween('product_quantity', [1, 5])->count();
            $outStock = Products::whereNull('product_quantity')->orWhere('product_quantity', 0)->count();

            $latestOrder = Order::with('items.product')->latest('id')->first();
            $orders = Order::latest('id')->limit(5)->get();
            $allOrders = Order::latest('id')->limit(8)->get();
            $maxTotal = $allOrders->max('total') ?: 1;

            $alertProducts = Products::whereNull('product_quantity')
                ->orWhere('product_quantity', '<=', 5)
                ->orderBy('product_quantity', 'asc')
                ->limit(5)
                ->get();

            $dailySales = [];
            for ($i = 6; $i >= 0; $i--) {
                $dailySales[now()->subDays($i)->toDateString()] = 0;
            }
            Order::whereBetween('order_date', [now()->subDays(6)->toDateString(), now()->toDateString()])
                ->selectRaw('order_date, SUM(total) as total')
                ->groupBy('order_date')
                ->pluck('total', 'order_date')
                ->each(function ($total, $date) use (&$dailySales) {
                    $dailySales[$date] = (float) $total;
                });
            $maxDaily = max($dailySales) ?: 1;

            return view('admin.dashboard', compact(
                'totalProducts', 'stockSafe', 'ordersCount', 'ordersToday',
                'lowStock', 'outStock', 'latestOrder', 'orders', 'allOrders',
                'maxTotal', 'alertProducts', 'dailySales', 'maxDaily'
            ));
        } else {
            return redirect('/');
        }

    }

    public function catalog()
    {
        $products = Products::where('product_quantity', '>', 0)->get();
        $cart = session('cart', []);

        return view('user.catalog', compact('products', 'cart'));
    }

    public function my_orders()
    {
        $orders = Order::with('items')->where('user_id', Auth::id())->latest('id')->get();

        return view('user.orders', compact('orders'));
    }

    public function view_my_order($id)
    {
        $order = Order::with('items.product')->where('user_id', Auth::id())->findOrFail($id);

        return view('user.view_order', compact('order'));
    }

    /**
     * Invoice siap cetak milik user yang login
     * (hanya order milik sendiri yang bisa diakses).
     */
    public function invoice($id)
    {
        $order = Order::with('items.product')->where('user_id', Auth::id())->findOrFail($id);

        return view('user.invoice', compact('order'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Products;
use App\Models\Order;

class UserController extends Controller
{
    public function Dashboard(){
        if(Auth::check() && Auth::user()->type=="user"){
            return view('dashboard');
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

            return view('admin.dashboard', compact(
                'totalProducts', 'stockSafe', 'ordersCount', 'ordersToday',
                'lowStock', 'outStock', 'latestOrder', 'orders', 'allOrders',
                'maxTotal', 'alertProducts'
            ));
        } else {
            return redirect('/');
        }

    }
}

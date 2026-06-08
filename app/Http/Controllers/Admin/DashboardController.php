<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSales     = Order::where('payment_status', 'verified')->sum('total_price');
        $newOrders      = Order::where('order_status', 'pending')->count();
        $totalProducts  = Product::count();
        $totalCustomers = User::where('role', 'user')->count();
        $newCustomOrders = CustomOrder::where('status', 'pending')->count();
        $recentOrders   = Order::with(['user', 'items'])->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalSales', 'newOrders', 'totalProducts',
            'totalCustomers', 'newCustomOrders', 'recentOrders'
        ));
    }
}
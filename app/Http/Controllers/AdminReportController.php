<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class AdminReportController extends Controller
{
    public function index()
    {
        // You can add real stats here later
        $totalOrders   = Order::count();
        $totalRevenue  = Order::sum('total');
        $totalProducts = Product::count();
        $totalUsers    = User::count();

        return view('admin.reports', compact(
            'totalOrders',
            'totalRevenue',
            'totalProducts',
            'totalUsers'
        ));
    }
}
<?php
// app/Http/Controllers/User/DashboardController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the user dashboard
     */
    public function index()
    {
        $user = auth()->user();

        // Gather user statistics
        $stats = [
            'total_orders' => $user->orders()->count(),
            'pending_orders' => $user->orders()->where('status', 'pending')->count(),
            'completed_orders' => $user->orders()->where('status', 'delivered')->count(),
            'wishlist_items' => $user->wishlists()->count(),
            'cart_items' => $user->carts()->count(),
            'total_spent' => $user->orders()->where('status', 'delivered')->sum('total'),
        ];

        // Recent orders
        $recentOrders = $user->orders()
            ->with('items.product')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentOrders'));
    }
}

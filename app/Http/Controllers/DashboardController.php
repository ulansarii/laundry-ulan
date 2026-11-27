<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = Order::dashboardStats();
        $recentOrders = Order::latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            ...$stats,
            'recentOrders' => $recentOrders,
        ]);
    }
}

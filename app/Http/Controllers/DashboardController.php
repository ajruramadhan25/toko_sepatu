<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shoe;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'shoes' => Shoe::count(),
            'brands' => Shoe::distinct('brand')->count('brand'),
            'types' => Shoe::distinct('type')->count('type'),
            'orders' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'customers' => User::where('role', 'customer')->count(),
        ];

        return view('dashboard', compact('user', 'stats'));
    }
}

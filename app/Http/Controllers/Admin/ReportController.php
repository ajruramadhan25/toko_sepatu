<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shoe;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        \Log::info('ReportController called', $request->all());
        
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        // If no date filter provided, show all orders
        if (empty($startDate) || empty($endDate)) {
            $orders = Order::with(['user', 'items.shoe'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            \Log::info('Orders loaded (no filter)', ['count' => $orders->count()]);
            
            // Set date range to cover all orders
            if ($orders->isNotEmpty()) {
                $startDate = $orders->min('created_at')->toDateString();
                $endDate = $orders->max('created_at')->toDateString();
            } else {
                $startDate = Carbon::now()->startOfYear()->toDateString();
                $endDate = Carbon::now()->toDateString();
            }
        } else {
            $orders = Order::with(['user', 'items.shoe'])
                ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            \Log::info('Orders loaded (with filter)', ['count' => $orders->count(), 'start' => $startDate, 'end' => $endDate]);
        }
        
        $stats = [
            'totalOrders' => $orders->count(),
            'totalRevenue' => $orders->sum('total'),
            'pendingOrders' => $orders->where('status', 'pending')->count(),
            'processingOrders' => $orders->where('status', 'processing')->count(),
            'completedOrders' => $orders->where('status', 'completed')->count(),
            'cancelledOrders' => $orders->where('status', 'cancelled')->count(),
        ];
        
        // Top selling shoes (all time)
        $topShoes = OrderItem::with('shoe')
            ->select('shoe_id')
            ->selectRaw('SUM(quantity) as total_sold')
            ->selectRaw('SUM(price * quantity) as total_revenue')
            ->groupBy('shoe_id')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();
        
        return view('admin.reports.index', compact('orders', 'stats', 'topShoes', 'startDate', 'endDate'));
    }
}
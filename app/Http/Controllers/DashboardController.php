<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Sample data - hardcoded for display
        $data = [
            'totalProducts' => 27,
            'totalOrders' => 52,
            'totalRevenue' => 124567.00,
            'totalCustomers' => 8,
            'todaySales' => 3450.00,
            'todayOrders' => 5,
            'pendingOrders' => 12,
            'recentOrders' => collect([
                (object)['order_number' => 'ORD-001', 'user' => (object)['name' => 'John Doe'], 'total' => 1250.00, 'status' => 'completed'],
                (object)['order_number' => 'ORD-002', 'user' => (object)['name' => 'Jane Smith'], 'total' => 890.00, 'status' => 'pending'],
                (object)['order_number' => 'ORD-003', 'user' => (object)['name' => 'Mike Brown'], 'total' => 2340.00, 'status' => 'completed'],
                (object)['order_number' => 'ORD-004', 'user' => (object)['name' => 'Sarah Wilson'], 'total' => 550.00, 'status' => 'processing'],
                (object)['order_number' => 'ORD-005', 'user' => (object)['name' => 'David Lee'], 'total' => 1675.00, 'status' => 'completed'],
            ])
        ];
        
        return view('dashboard', $data);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Mail\ReportMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function salesReport(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
            'email' => 'nullable|email'
        ]);

        $from = Carbon::parse($request->date_from)->startOfDay();
        $to = Carbon::parse($request->date_to)->endOfDay();

        $orders = Order::with('user', 'items.product')
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $totalSales = $orders->sum('total');
        $totalOrders = $orders->count();
        $averageOrder = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

        $data = [
            'orders' => $orders,
            'from' => $from->format('F d, Y'),
            'to' => $to->format('F d, Y'),
            'total_sales' => $totalSales,
            'total_orders' => $totalOrders,
            'average_order' => $averageOrder,
            'generated_at' => now()->format('F d, Y h:i A'),
            'generated_by' => auth()->user()->name,
        ];

        $pdf = Pdf::loadView('reports.sales-pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        
        // Check if action is to email
        if ($request->action == 'email' && $request->filled('email')) {
            // Create temp directory if not exists
            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0777, true);
            }
            
            // Save PDF temporarily
            $pdfPath = storage_path('app/temp/sales-report-' . now()->format('YmdHis') . '.pdf');
            $pdf->save($pdfPath);
            
            // Send email with attachment
            Mail::to($request->email)->queue(new ReportMail($data, $pdfPath, 'sales'));
            
            return redirect()->back()->with('success', 'Sales report sent to ' . $request->email);
        }
        
        // Download PDF
        return $pdf->download('sales-report-' . now()->format('YmdHis') . '.pdf');
    }

    public function inventoryReport(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email'
        ]);

        $products = Product::with('category')->get();
        
        $data = [
            'products' => $products,
            'total_products' => $products->count(),
            'total_value' => $products->sum(function($p) {
                return $p->stock_quantity * $p->price;
            }),
            'low_stock_count' => $products->filter(function($p) {
                return $p->stock_quantity <= 5;
            })->count(),
            'generated_at' => now()->format('F d, Y h:i A'),
            'generated_by' => auth()->user()->name,
        ];

        $pdf = Pdf::loadView('reports.inventory-pdf', $data);
        
        // Check if action is to email
        if ($request->action == 'email' && $request->filled('email')) {
            // Create temp directory if not exists
            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0777, true);
            }
            
            $pdfPath = storage_path('app/temp/inventory-report-' . now()->format('YmdHis') . '.pdf');
            $pdf->save($pdfPath);
            
            Mail::to($request->email)->queue(new ReportMail($data, $pdfPath, 'inventory'));
            
            return redirect()->back()->with('success', 'Inventory report sent to ' . $request->email);
        }
        
        return $pdf->download('inventory-report-' . now()->format('YmdHis') . '.pdf');
    }
}
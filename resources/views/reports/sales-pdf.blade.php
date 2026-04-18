<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #DB2777;
            margin: 0;
            font-size: 24px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 18px;
            color: #555;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #DB2777;
            color: white;
            text-align: left;
            padding: 10px;
            font-weight: bold;
        }
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #ddd;
        }
        .text-right {
            text-align: right;
        }
        .summary {
            margin-top: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .summary-item {
            display: inline-block;
            margin-right: 40px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Artisan Sweets</h1>
        <h2>Sales Report</h2>
        <p>Period: {{ $from }} to {{ $to }}</p>
        <p>Generated: {{ $generated_at }} by {{ $generated_by }}</p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <strong>Total Sales:</strong> ₱{{ number_format($total_sales, 2) }}
        </div>
        <div class="summary-item">
            <strong>Total Orders:</strong> {{ $total_orders }}
        </div>
        <div class="summary-item">
            <strong>Average Order:</strong> ₱{{ number_format($average_order, 2) }}
        </div>
    </div>

    @if(count($orders) > 0)
    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Date</th>
                <th>Customer</th>
                <th class="text-right">Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->created_at->format('M d, Y') }}</td>
                <td>{{ $order->user->name }}</td>
                <td class="text-right">₱{{ number_format($order->total, 2) }}</td>
                <td>{{ ucfirst($order->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="text-align: center; margin-top: 50px;">No orders found for this period.</p>
    @endif

    <div class="footer">
        <p>This is a system-generated report. Valid without signature.</p>
        <p>Artisan Sweets - Dessert E-commerce System</p>
    </div>
</body>
</html>
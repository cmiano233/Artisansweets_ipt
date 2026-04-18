<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inventory Report</title>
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
        .low-stock {
            color: #e67e22;
            font-weight: bold;
        }
        .out-of-stock {
            color: #e74c3c;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Artisan Sweets</h1>
        <h2>Inventory Report</h2>
        <p>Generated: {{ $generated_at }} by {{ $generated_by }}</p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <strong>Total Products:</strong> {{ $total_products }}
        </div>
        <div class="summary-item">
            <strong>Total Inventory Value:</strong> ₱{{ number_format($total_value, 2) }}
        </div>
        <div class="summary-item">
            <strong>Low Stock Items:</strong> {{ $low_stock_count }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Category</th>
                <th class="text-right">Price</th>
                <th class="text-right">Stock</th>
                <th class="text-right">Value</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name ?? 'N/A' }}</td>
                <td class="text-right">₱{{ number_format($product->price, 2) }}</td>
                <td class="text-right">
                    @if($product->stock_quantity <= 0)
                        <span class="out-of-stock">{{ $product->stock_quantity }}</span>
                    @elseif($product->stock_quantity <= 5)
                        <span class="low-stock">{{ $product->stock_quantity }}</span>
                    @else
                        {{ $product->stock_quantity }}
                    @endif
                </td>
                <td class="text-right">₱{{ number_format($product->stock_quantity * $product->price, 2) }}</td>
                <td>
                    @if($product->stock_quantity <= 0)
                        <span class="out-of-stock">Out of Stock</span>
                    @elseif($product->stock_quantity <= 5)
                        <span class="low-stock">Low Stock</span>
                    @else
                        In Stock
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>This is a system-generated report. Valid without signature.</p>
        <p>Artisan Sweets - Dessert E-commerce System</p>
    </div>
</body>
</html>
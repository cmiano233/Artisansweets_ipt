@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Reports</h1>

        <!-- Sales Report Card -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4">Sales Report</h2>
            <form action="{{ route('reports.sales') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Date From</label>
                        <input type="date" name="date_from" required class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Date To</label>
                        <input type="date" name="date_to" required class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Send to Email (Optional)</label>
                        <input type="email" name="email" placeholder="admin@example.com" class="w-full border rounded-lg px-3 py-2">
                        <p class="text-xs text-gray-500 mt-1">Leave blank to download only</p>
                    </div>
                </div>
                <div class="flex space-x-3">
                    <button type="submit" name="action" value="download" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">
                        Download PDF
                    </button>
                    <button type="submit" name="action" value="email" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">
                        Send to Email
                    </button>
                </div>
            </form>
        </div>

        <!-- Inventory Report Card -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-xl font-semibold mb-4">Inventory Report</h2>
            <form action="{{ route('reports.inventory') }}" method="GET">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Send to Email (Optional)</label>
                    <input type="email" name="email" placeholder="admin@example.com" class="w-full max-w-md border rounded-lg px-3 py-2">
                    <p class="text-xs text-gray-500 mt-1">Leave blank to download only</p>
                </div>
                <div class="flex space-x-3">
                    <button type="submit" name="action" value="download" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">
                        Download PDF
                    </button>
                    <button type="submit" name="action" value="email" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">
                        Send to Email
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
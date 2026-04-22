<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POS System')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .header { background: #2c3e50; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 20px; }
        .nav { background: #34495e; padding: 10px 20px; }
        .nav a { color: white; text-decoration: none; margin-right: 15px; padding: 8px 12px; border-radius: 4px; }
        .nav a:hover { background: #2c3e50; }
        .container { max-width: 1400px; margin: 20px auto; padding: 0 20px; }
        .card { background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px; }
        .card-header { font-size: 18px; font-weight: bold; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: bold; }
        tr:hover { background: #f8f9fa; }
        .btn { display: inline-block; padding: 8px 16px; border-radius: 4px; text-decoration: none; border: none; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #3498db; color: white; }
        .btn-success { background: #27ae60; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .form-row { display: flex; gap: 15px; }
        .form-row .form-group { flex: 1; }
        .alert { padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-paid { background: #d4edda; color: #155724; }
        .badge-partial { background: #cce5ff; color: #004085; }
        .status-cleared { background: #d4edda; }
        .status-bounced { background: #f8d7da; }
        .status-pending { background: #fff3cd; }
        .status-cancelled { background: #e2e3e5; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row { font-weight: bold; background: #f8f9fa; }
        .pagination { margin-top: 20px; }
        .pagination a { padding: 8px 12px; border: 1px solid #ddd; margin: 0 2px; text-decoration: none; color: #333; }
        .pagination a.active { background: #3498db; color: white; }
        .actions { display: flex; gap: 5px; }
        @media print {
            .no-print { display: none; }
            body { background: white; }
            .card { box-shadow: none; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="header">
        <h1>POS + Inventory System</h1>
        <div>{{ date('d-m-Y') }}</div>
    </div>
    <div class="nav no-print">
        <a href="/dashboard">Dashboard</a>
        <a href="{{ route('billing.index') }}">Billing</a>
        <a href="{{ route('grn.index') }}">GRN</a>
        <a href="{{ route('payments.index') }}">Customer Payments</a>
        <a href="{{ route('supplier-payments.index') }}">Supplier Payments</a>
        <a href="{{ route('cheques.index') }}">Cheques</a>
        <a href="{{ route('expenses.index') }}">Expenses</a>
        <a href="{{ route('reports.sales') }}">Reports</a>
        <a href="{{ route('master.items') }}">Master</a>
    </div>
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
    @yield('scripts')
</body>
</html>

@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="card">
    <div class="card-header">Dashboard</div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        <div style="background: #3498db; color: white; padding: 20px; border-radius: 8px;">
            <h3>Today's Sales</h3>
            <p style="font-size: 24px; font-weight: bold;">{{ number_format(\App\Models\Sale::whereDate('date', today())->sum('total_amount'), 2) }}</p>
        </div>
        <div style="background: #27ae60; color: white; padding: 20px; border-radius: 8px;">
            <h3>Total Receivables</h3>
            <p style="font-size: 24px; font-weight: bold;">{{ number_format(\App\Models\Sale::whereIn('payment_status', ['pending', 'partial'])->sum('balance_amount'), 2) }}</p>
        </div>
        <div style="background: #e74c3c; color: white; padding: 20px; border-radius: 8px;">
            <h3>Total Payables</h3>
            <p style="font-size: 24px; font-weight: bold;">{{ number_format(\App\Models\Grn::whereIn('payment_status', ['pending', 'partial'])->sum('balance_amount'), 2) }}</p>
        </div>
        <div style="background: #f39c12; color: white; padding: 20px; border-radius: 8px;">
            <h3>Total Items</h3>
            <p style="font-size: 24px; font-weight: bold;">{{ \App\Models\Item::count() }}</p>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <div class="card">
        <div class="card-header">Quick Actions</div>
        <div style="display: flex; flex-direction: column; gap: 10px;">
            <a href="{{ route('billing.create') }}" class="btn btn-primary">New Invoice</a>
            <a href="{{ route('grn.create') }}" class="btn btn-success">New GRN</a>
            <a href="{{ route('payments.create') }}" class="btn btn-warning">Customer Payment</a>
            <a href="{{ route('supplier-payments.create') }}" class="btn btn-danger">Supplier Payment</a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">Recent Sales</div>
        <table>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\Sale::with('customer')->latest()->limit(5)->get() as $sale)
                <tr>
                    <td>{{ $sale->invoice_number }}</td>
                    <td>{{ $sale->customer ? $sale->customer->name : 'Walk-in' }}</td>
                    <td>{{ number_format($sale->total_amount, 2) }}</td>
                    <td><span class="badge badge-{{ $sale->payment_status }}">{{ ucfirst($sale->payment_status) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

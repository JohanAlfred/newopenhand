@extends('layouts.app')
@section('title', 'Sales Report')
@section('content')
<div class="card">
    <div class="card-header">Sales Report</div>
    <form method="get" style="margin-bottom: 20px;">
        <div class="form-row">
            <input type="date" name="start_date" value="{{ request('start_date') }}">
            <input type="date" name="end_date" value="{{ request('end_date') }}">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px;">
        <div style="background: #3498db; color: white; padding: 15px; border-radius: 8px;">
            <h4>Total Sales</h4>
            <p style="font-size: 20px; font-weight: bold;">{{ number_format($totalSales, 2) }}</p>
        </div>
        <div style="background: #27ae60; color: white; padding: 15px; border-radius: 8px;">
            <h4>Total Paid</h4>
            <p style="font-size: 20px; font-weight: bold;">{{ number_format($totalPaid, 2) }}</p>
        </div>
        <div style="background: #e74c3c; color: white; padding: 15px; border-radius: 8px;">
            <h4>Total Balance</h4>
            <p style="font-size: 20px; font-weight: bold;">{{ number_format($totalBalance, 2) }}</p>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Date</th>
                <th>Customer</th>
                <th class="text-right">Total</th>
                <th class="text-right">Paid</th>
                <th class="text-right">Balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
            <tr>
                <td>{{ $sale->invoice_number }}</td>
                <td>{{ $sale->date->format('d-m-Y') }}</td>
                <td>{{ $sale->customer ? $sale->customer->name : 'Walk-in' }}</td>
                <td class="text-right">{{ number_format($sale->total_amount, 2) }}</td>
                <td class="text-right">{{ number_format($sale->paid_amount, 2) }}</td>
                <td class="text-right">{{ number_format($sale->balance_amount, 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No sales found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

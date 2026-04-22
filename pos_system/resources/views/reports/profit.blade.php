@extends('layouts.app')
@section('title', 'Profit Report')
@section('content')
<div class="card">
    <div class="card-header">Profit Report ({{ $startDate }} to {{ $endDate }})</div>
    <form method="get" style="margin-bottom: 20px;">
        <div class="form-row">
            <input type="date" name="start_date" value="{{ $startDate }}">
            <input type="date" name="end_date" value="{{ $endDate }}">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
        <div style="background: #3498db; color: white; padding: 20px; border-radius: 8px;">
            <h4>Total Sales</h4>
            <p style="font-size: 24px; font-weight: bold;">{{ number_format($totalSales, 2) }}</p>
        </div>
        <div style="background: #e74c3c; color: white; padding: 20px; border-radius: 8px;">
            <h4>Cost of Goods</h4>
            <p style="font-size: 24px; font-weight: bold;">{{ number_format($totalCost, 2) }}</p>
        </div>
        <div style="background: #27ae60; color: white; padding: 20px; border-radius: 8px;">
            <h4>Gross Profit</h4>
            <p style="font-size: 24px; font-weight: bold;">{{ number_format($grossProfit, 2) }}</p>
        </div>
        <div style="background: #f39c12; color: white; padding: 20px; border-radius: 8px;">
            <h4>Net Profit</h4>
            <p style="font-size: 24px; font-weight: bold;">{{ number_format($netProfit, 2) }}</p>
        </div>
    </div>
    <div style="margin-top: 20px;">
        <p>Total Expenses: {{ number_format($totalExpenses, 2) }}</p>
    </div>
</div>
@endsection

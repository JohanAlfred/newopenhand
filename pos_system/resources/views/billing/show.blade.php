@extends('layouts.app')
@section('title', 'Invoice')
@section('content')
<div class="card no-print">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Invoice Details</span>
        <div>
            <a href="{{ route('billing.index') }}" class="btn btn-primary">Back</a>
            <a href="{{ route('billing.edit', $sale->id) }}" class="btn btn-warning">Edit</a>
            <button onclick="window.print()" class="btn btn-success">Print</button>
        </div>
    </div>
</div>

<div class="card" id="invoicePrint">
    <div style="text-align: center; margin-bottom: 30px;">
        <h2>INVOICE</h2>
        <p>{{ $sale->invoice_number }}</p>
        <p>Date: {{ $sale->date->format('d-m-Y') }}</p>
    </div>
    
    <div style="margin-bottom: 20px;">
        <strong>Customer:</strong> {{ $sale->customer ? $sale->customer->name : 'Walk-in Customer' }}
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Price</th>
                <th class="text-right">Discount</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->saleItems as $item)
            <tr>
                <td>{{ $item->item->name }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
                <td class="text-right">{{ number_format($item->discount_amount + ($item->total * $item->discount_percent / 100), 2) }}</td>
                <td class="text-right">{{ number_format($item->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 20px; text-align: right;">
        <p>Sub Total: {{ number_format($sale->sub_total, 2) }}</p>
        <p>Discount: {{ number_format($sale->discount_amount, 2) }}</p>
        <p><strong>Total: {{ number_format($sale->total_amount, 2) }}</strong></p>
        <p>Paid: {{ number_format($sale->paid_amount, 2) }}</p>
        <p><strong>Balance: {{ number_format($sale->balance_amount, 2) }}</strong></p>
    </div>
    
    <div style="margin-top: 20px;">
        <strong>Payment Method:</strong> {{ ucfirst($sale->payment_method) }} |
        <strong>Status:</strong> {{ ucfirst($sale->payment_status) }}
    </div>
</div>

@if($sale->editedSalesLogs->count() > 0)
<div class="card" style="margin-top: 20px;">
    <div class="card-header">Edit History</div>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Old Total</th>
                <th>New Total</th>
                <th>Changes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->editedSalesLogs as $log)
            <tr>
                <td>{{ $log->created_at->format('d-m-Y H:i') }}</td>
                <td>{{ number_format($log->old_total, 2) }}</td>
                <td>{{ number_format($log->new_total, 2) }}</td>
                <td>{{ $log->changes_made }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<style>
@media print {
    .thermal { width: 80mm; font-size: 12px; }
}
</style>
@endsection

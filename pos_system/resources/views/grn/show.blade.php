@extends('layouts.app')
@section('title', 'GRN Details')
@section('content')
<div class="card no-print">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <span>GRN Details</span>
        <a href="{{ route('grn.index') }}" class="btn btn-primary">Back</a>
    </div>
</div>

<div class="card">
    <div style="text-align: center; margin-bottom: 30px;">
        <h2>PURCHASE ORDER</h2>
        <p>{{ $grn->grn_number }}</p>
        <p>Date: {{ $grn->date->format('d-m-Y') }}</p>
    </div>
    
    <div style="margin-bottom: 20px;">
        <strong>Supplier:</strong> {{ $grn->supplier->name }}
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Unit Cost</th>
                <th class="text-right">Total</th>
                <th class="text-right">Remaining</th>
            </tr>
        </thead>
        <tbody>
            @foreach($grn->grnItems as $item)
            <tr>
                <td>{{ $item->item->name }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">{{ number_format($item->unit_cost, 2) }}</td>
                <td class="text-right">{{ number_format($item->total_cost, 2) }}</td>
                <td class="text-right">{{ $item->remaining_qty }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 20px; text-align: right;">
        <p><strong>Total: {{ number_format($grn->total_amount, 2) }}</strong></p>
        <p>Paid: {{ number_format($grn->paid_amount, 2) }}</p>
        <p><strong>Balance: {{ number_format($grn->balance_amount, 2) }}</strong></p>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Purchase Report')
@section('content')
<div class="card">
    <div class="card-header">Purchase Report</div>
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px;">
        <div style="background: #3498db; color: white; padding: 15px; border-radius: 8px;">
            <h4>Total Purchase</h4>
            <p style="font-size: 20px; font-weight: bold;">{{ number_format($totalPurchase, 2) }}</p>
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
                <th>GRN #</th>
                <th>Date</th>
                <th>Supplier</th>
                <th class="text-right">Total</th>
                <th class="text-right">Paid</th>
                <th class="text-right">Balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse($grns as $grn)
            <tr>
                <td>{{ $grn->grn_number }}</td>
                <td>{{ $grn->date->format('d-m-Y') }}</td>
                <td>{{ $grn->supplier->name }}</td>
                <td class="text-right">{{ number_format($grn->total_amount, 2) }}</td>
                <td class="text-right">{{ number_format($grn->paid_amount, 2) }}</td>
                <td class="text-right">{{ number_format($grn->balance_amount, 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No purchases found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

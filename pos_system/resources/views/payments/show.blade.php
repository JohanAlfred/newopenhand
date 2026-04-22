@extends('layouts.app')
@section('title', 'Payment Details')
@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('payments.index') }}" class="btn btn-primary">Back</a>
    </div>
    <h2>Payment: {{ $payment->payment_number }}</h2>
    <p>Date: {{ $payment->date->format('d-m-Y') }}</p>
    <p>Customer: {{ $payment->customer->name }}</p>
    <p>Amount: {{ number_format($payment->amount, 2) }}</p>
    <p>Method: {{ ucfirst($payment->payment_method) }}</p>
    
    <h3>Allocations</h3>
    <table>
        <thead>
            <tr>
                <th>Invoice</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payment->paymentAllocations as $allocation)
            <tr>
                <td>{{ $allocation->sale->invoice_number }}</td>
                <td class="text-right">{{ number_format($allocation->amount, 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="2">No allocations</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

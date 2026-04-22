@extends('layouts.app')
@section('title', 'Supplier Payments')
@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Supplier Payments</span>
        <a href="{{ route('supplier-payments.create') }}" class="btn btn-primary">New Payment</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Payment #</th>
                <th>Date</th>
                <th>Supplier</th>
                <th class="text-right">Amount</th>
                <th>Method</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
            <tr>
                <td>{{ $payment->payment_number }}</td>
                <td>{{ $payment->date->format('d-m-Y') }}</td>
                <td>{{ $payment->supplier->name }}</td>
                <td class="text-right">{{ number_format($payment->amount, 2) }}</td>
                <td>{{ ucfirst($payment->payment_method) }}</td>
                <td><a href="{{ route('supplier-payments.show', $payment->id) }}" class="btn btn-sm btn-primary">View</a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No payments found</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $payments->links() }}</div>
</div>
@endsection

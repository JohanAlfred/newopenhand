@extends('layouts.app')
@section('title', 'Invoices')
@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Invoices</span>
        <a href="{{ route('billing.create') }}" class="btn btn-primary">New Invoice</a>
    </div>
    <form action="{{ route('billing.search') }}" method="get" class="no-print" style="margin-bottom: 15px;">
        <div class="form-row">
            <input type="text" name="q" placeholder="Search by invoice number, customer, date..." value="{{ $query ?? '' }}">
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>
    <table>
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Date</th>
                <th>Customer</th>
                <th class="text-right">Total</th>
                <th class="text-right">Paid</th>
                <th class="text-right">Balance</th>
                <th>Status</th>
                <th>Actions</th>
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
                <td><span class="badge badge-{{ $sale->payment_status }}">{{ ucfirst($sale->payment_status) }}</span></td>
                <td class="actions">
                    <a href="{{ route('billing.show', $sale->id) }}" class="btn btn-sm btn-primary">View</a>
                    <a href="{{ route('billing.edit', $sale->id) }}" class="btn btn-sm btn-warning">Edit</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center">No invoices found</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $sales->links() }}</div>
</div>
@endsection

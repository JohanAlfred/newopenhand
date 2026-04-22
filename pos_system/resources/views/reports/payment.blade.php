@extends('layouts.app')
@section('title', 'Payment Report')
@section('content')
<div class="card">
    <div class="card-header">Payment Report</div>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div>
            <h3>Customer Payments</h3>
            <p>Total: {{ number_format($totalCustomerPayments, 2) }}</p>
            <table>
                <thead><tr><th>Date</th><th>Customer</th><th class="text-right">Amount</th></tr></thead>
                <tbody>
                    @foreach($customerPayments as $p)
                    <tr>
                        <td>{{ $p->date->format('d-m-Y') }}</td>
                        <td>{{ $p->customer->name }}</td>
                        <td class="text-right">{{ number_format($p->amount, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>
            <h3>Supplier Payments</h3>
            <p>Total: {{ number_format($totalSupplierPayments, 2) }}</p>
            <table>
                <thead><tr><th>Date</th><th>Supplier</th><th class="text-right">Amount</th></tr></thead>
                <tbody>
                    @foreach($supplierPayments as $p)
                    <tr>
                        <td>{{ $p->date->format('d-m-Y') }}</td>
                        <td>{{ $p->supplier->name }}</td>
                        <td class="text-right">{{ number_format($p->amount, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

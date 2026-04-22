@extends('layouts.app')
@section('title', 'Supplier Payment Details')
@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('supplier-payments.index') }}" class="btn btn-primary">Back</a>
    </div>
    <h2>Payment: {{ $supplierPayment->payment_number }}</h2>
    <p>Date: {{ $supplierPayment->date->format('d-m-Y') }}</p>
    <p>Supplier: {{ $supplierPayment->supplier->name }}</p>
    <p>Amount: {{ number_format($supplierPayment->amount, 2) }}</p>
    <p>Method: {{ ucfirst($supplierPayment->payment_method) }}</p>
</div>
@endsection

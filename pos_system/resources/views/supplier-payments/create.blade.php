@extends('layouts.app')
@section('title', 'New Supplier Payment')
@section('content')
<div class="card">
    <div class="card-header">New Supplier Payment</div>
    <form action="{{ route('supplier-payments.store') }}" method="post">
        @csrf
        <div class="form-group">
            <label>Supplier</label>
            <select name="supplier_id" id="supplierSelect" required>
                <option value="">Select Supplier</option>
                @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Amount</label>
            <input type="number" name="amount" min="0.01" step="0.01" required>
        </div>
        <div class="form-group">
            <label>Payment Method</label>
            <select name="payment_method" required>
                <option value="cash">Cash</option>
                <option value="bank">Bank</option>
                <option value="cheque">Cheque</option>
                <option value="mixed">Mixed</option>
            </select>
        </div>
        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" rows="2"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Record Payment</button>
        <a href="{{ route('supplier-payments.index') }}" class="btn btn-danger">Cancel</a>
    </form>
</div>
@endsection

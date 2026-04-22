@extends('layouts.app')
@section('title', 'New Expense')
@section('content')
<div class="card">
    <div class="card-header">New Expense</div>
    <form action="{{ route('expenses.store') }}" method="post">
        @csrf
        <div class="form-group">
            <label>Category</label>
            <select name="expense_category_id" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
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
            </select>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="2"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Record Expense</button>
        <a href="{{ route('expenses.index') }}" class="btn btn-danger">Cancel</a>
    </form>
</div>
@endsection

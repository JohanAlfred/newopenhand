@extends('layouts.app')
@section('title', 'Expense Details')
@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('expenses.index') }}" class="btn btn-primary">Back</a>
    </div>
    <h2>Expense Details</h2>
    <p>Date: {{ $expense->date->format('d-m-Y') }}</p>
    <p>Category: {{ $expense->expenseCategory->name }}</p>
    <p>Amount: {{ number_format($expense->amount, 2) }}</p>
    <p>Method: {{ ucfirst($expense->payment_method) }}</p>
    <p>Description: {{ $expense->description }}</p>
</div>
@endsection

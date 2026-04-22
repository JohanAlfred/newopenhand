@extends('layouts.app')
@section('title', 'Expenses')
@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Expenses</span>
        <a href="{{ route('expenses.create') }}" class="btn btn-primary">New Expense</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Category</th>
                <th class="text-right">Amount</th>
                <th>Method</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $expense)
            <tr>
                <td>{{ $expense->date->format('d-m-Y') }}</td>
                <td>{{ $expense->expenseCategory->name }}</td>
                <td class="text-right">{{ number_format($expense->amount, 2) }}</td>
                <td>{{ ucfirst($expense->payment_method) }}</td>
                <td><a href="{{ route('expenses.show', $expense->id) }}" class="btn btn-sm btn-primary">View</a></td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center">No expenses found</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $expenses->links() }}</div>
</div>
@endsection

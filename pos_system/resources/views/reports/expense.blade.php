@extends('layouts.app')
@section('title', 'Expense Report')
@section('content')
<div class="card">
    <div class="card-header">Expense Report</div>
    <h3>Total: {{ number_format($totalExpenses, 2) }}</h3>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Category</th>
                <th class="text-right">Amount</th>
                <th>Method</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $expense)
            <tr>
                <td>{{ $expense->date->format('d-m-Y') }}</td>
                <td>{{ $expense->expenseCategory->name }}</td>
                <td class="text-right">{{ number_format($expense->amount, 2) }}</td>
                <td>{{ ucfirst($expense->payment_method) }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center">No expenses</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

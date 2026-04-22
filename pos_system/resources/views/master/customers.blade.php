@extends('layouts.app')
@section('title', 'Customers')
@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Customers</span>
        <form action="{{ route('master.customers.store') }}" method="post" style="display:flex;gap:10px;">
            @csrf
            <input type="text" name="name" placeholder="Customer Name" required>
            <input type="text" name="phone" placeholder="Phone">
            <input type="email" name="email" placeholder="Email">
            <button type="submit" class="btn btn-success btn-sm">Add</button>
        </form>
    </div>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th class="text-right">Receivable</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
            <tr>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->phone }}</td>
                <td>{{ $customer->email }}</td>
                <td class="text-right">{{ number_format($customer->getReceivable(), 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center">No customers found</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $customers->links() }}</div>
</div>
@endsection

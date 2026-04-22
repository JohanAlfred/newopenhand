@extends('layouts.app')
@section('title', 'Suppliers')
@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Suppliers</span>
        <form action="{{ route('master.suppliers.store') }}" method="post" style="display:flex;gap:10px;">
            @csrf
            <input type="text" name="name" placeholder="Supplier Name" required>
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
                <th class="text-right">Payable</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
            <tr>
                <td>{{ $supplier->name }}</td>
                <td>{{ $supplier->phone }}</td>
                <td>{{ $supplier->email }}</td>
                <td class="text-right">{{ number_format($supplier->getPayable(), 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center">No suppliers found</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $suppliers->links() }}</div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'GRN List')
@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Purchase Orders (GRN)</span>
        <a href="{{ route('grn.create') }}" class="btn btn-primary">New GRN</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>GRN #</th>
                <th>Date</th>
                <th>Supplier</th>
                <th class="text-right">Total</th>
                <th class="text-right">Paid</th>
                <th class="text-right">Balance</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($grns as $grn)
            <tr>
                <td>{{ $grn->grn_number }}</td>
                <td>{{ $grn->date->format('d-m-Y') }}</td>
                <td>{{ $grn->supplier->name }}</td>
                <td class="text-right">{{ number_format($grn->total_amount, 2) }}</td>
                <td class="text-right">{{ number_format($grn->paid_amount, 2) }}</td>
                <td class="text-right">{{ number_format($grn->balance_amount, 2) }}</td>
                <td><span class="badge badge-{{ $grn->payment_status }}">{{ ucfirst($grn->payment_status) }}</span></td>
                <td class="actions">
                    <a href="{{ route('grn.show', $grn->id) }}" class="btn btn-sm btn-primary">View</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center">No GRNs found</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $grns->links() }}</div>
</div>
@endsection

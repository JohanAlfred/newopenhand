@extends('layouts.app')
@section('title', 'Cheques')
@section('content')
<div class="card">
    <div class="card-header">All Cheques</div>
    <table>
        <thead>
            <tr>
                <th>Cheque #</th>
                <th>Type</th>
                <th>Bank</th>
                <th class="text-right">Amount</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cheques as $cheque)
            <tr>
                <td>{{ $cheque->cheque_number }}</td>
                <td>{{ ucfirst($cheque->type) }}</td>
                <td>{{ $cheque->bank_name }}</td>
                <td class="text-right">{{ number_format($cheque->amount, 2) }}</td>
                <td>{{ $cheque->cheque_date->format('d-m-Y') }}</td>
                <td>
                    <form action="{{ route('cheques.update-status', $cheque->id) }}" method="post" style="display:inline;">
                        @csrf
                        @method('patch')
                        <select name="status" onchange="this.form.submit()" style="padding: 5px;">
                            <option value="pending" {{ $cheque->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="cleared" {{ $cheque->status == 'cleared' ? 'selected' : '' }}>Cleared</option>
                            <option value="bounced" {{ $cheque->status == 'bounced' ? 'selected' : '' }}>Bounced</option>
                            <option value="cancelled" {{ $cheque->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </form>
                </td>
                <td>
                    @if($cheque->payment)
                    <a href="{{ route('payments.show', $cheque->payment->id) }}">View Payment</a>
                    @elseif($cheque->supplierPayment)
                    <a href="{{ route('supplier-payments.show', $cheque->supplierPayment->id) }}">View Payment</a>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center">No cheques found</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $cheques->links() }}</div>
</div>
@endsection

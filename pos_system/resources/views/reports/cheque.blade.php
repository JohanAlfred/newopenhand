@extends('layouts.app')
@section('title', 'Cheque Report')
@section('content')
<div class="card">
    <div class="card-header">Cheque Report</div>
    <table>
        <thead>
            <tr>
                <th>Cheque #</th>
                <th>Type</th>
                <th>Bank</th>
                <th class="text-right">Amount</th>
                <th>Date</th>
                <th>Status</th>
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
                <td><span class="badge badge-{{ $cheque->status }}">{{ ucfirst($cheque->status) }}</span></td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No cheques</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

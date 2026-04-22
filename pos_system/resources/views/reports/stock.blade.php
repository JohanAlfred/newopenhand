@extends('layouts.app')
@section('title', 'Stock Report')
@section('content')
<div class="card">
    <div class="card-header">Stock Report</div>
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>SKU</th>
                <th class="text-right">Stock</th>
                <th class="text-right">Value</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->sku }}</td>
                <td class="text-right">{{ $item->total_stock }}</td>
                <td class="text-right">{{ number_format($item->total_value, 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center">No stock data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

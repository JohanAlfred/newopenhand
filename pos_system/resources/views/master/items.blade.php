@extends('layouts.app')
@section('title', 'Items')
@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Items</span>
        <form action="{{ route('master.items.store') }}" method="post" style="display:flex;gap:10px;">
            @csrf
            <input type="text" name="name" placeholder="Item Name" required>
            <input type="text" name="sku" placeholder="SKU" required>
            <input type="number" name="cost_price" placeholder="Cost" step="0.01" required>
            <input type="number" name="selling_price" placeholder="Selling Price" step="0.01" required>
            <button type="submit" class="btn btn-success btn-sm">Add</button>
        </form>
    </div>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>SKU</th>
                <th class="text-right">Cost Price</th>
                <th class="text-right">Selling Price</th>
                <th class="text-right">Stock</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->sku }}</td>
                <td class="text-right">{{ number_format($item->cost_price, 2) }}</td>
                <td class="text-right">{{ number_format($item->selling_price, 2) }}</td>
                <td class="text-right">{{ $item->getTotalStock() }}</td>
                <td>{{ $item->is_active ? 'Active' : 'Inactive' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No items found</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $items->links() }}</div>
</div>
@endsection

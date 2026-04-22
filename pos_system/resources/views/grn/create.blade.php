@extends('layouts.app')
@section('title', 'New GRN')
@section('content')
<div class="card">
    <div class="card-header">New Purchase Order (GRN)</div>
    <form action="{{ route('grn.store') }}" method="post">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>GRN Number</label>
                <input type="text" value="{{ $grnNumber }}" readonly>
            </div>
            <div class="form-group">
                <label>Supplier</label>
                <select name="supplier_id" required>
                    <option value="">Select Supplier</option>
                    @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="card" style="margin: 20px 0;">
            <div class="card-header">Items</div>
            <div id="itemsContainer">
                <div class="item-row form-row" style="margin-bottom: 10px;">
                    <div class="form-group" style="flex: 2;">
                        <select class="item-select" name="items[0][item_id]" required>
                            <option value="">Select Item</option>
                            @foreach($items as $item)
                            <option value="{{ $item->id }}" data-cost="{{ $item->cost_price }}">{{ $item->name }} ({{ $item->sku }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group"><input type="number" name="items[0][quantity]" placeholder="Qty" min="0.01" step="0.01" required></div>
                    <div class="form-group"><input type="number" name="items[0][unit_cost]" placeholder="Cost" min="0" step="0.01" required></div>
                    <div class="form-group"><input type="date" name="items[0][expiry_date]"></div>
                    <div class="form-group"><span class="item-total">0.00</span></div>
                    <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.parentElement.remove()">X</button>
                </div>
            </div>
            <button type="button" class="btn btn-success" onclick="addItem()">+ Add Item</button>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Payment Method</label>
                <select name="payment_method" required>
                    <option value="cash">Cash</option>
                    <option value="bank">Bank</option>
                    <option value="cheque">Cheque</option>
                    <option value="mixed">Mixed</option>
                    <option value="credit">Credit</option>
                </select>
            </div>
            <div class="form-group">
                <label>Paid Amount</label>
                <input type="number" name="paid_amount" value="0" min="0" step="0.01">
            </div>
        </div>
        
        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" rows="2"></textarea>
        </div>
        
        <button type="submit" class="btn btn-success">Create GRN</button>
        <a href="{{ route('grn.index') }}" class="btn btn-danger">Cancel</a>
    </form>
</div>
<script>
let itemCount = 1;
function addItem() {
    const container = document.getElementById('itemsContainer');
    const html = `<div class="item-row form-row" style="margin-bottom: 10px;">
        <div class="form-group" style="flex: 2;">
            <select class="item-select" name="items[${itemCount}][item_id]" required>
                <option value="">Select Item</option>
                @foreach($items as $item)
                <option value="{{ $item->id }}" data-cost="{{ $item->cost_price }}">{{ $item->name }} ({{ $item->sku }})</option>
                @endforeach
            </select>
        </div>
        <div class="form-group"><input type="number" name="items[${itemCount}][quantity]" placeholder="Qty" min="0.01" step="0.01" required></div>
        <div class="form-group"><input type="number" name="items[${itemCount}][unit_cost]" placeholder="Cost" min="0" step="0.01" required></div>
        <div class="form-group"><input type="date" name="items[${itemCount}][expiry_date]"></div>
        <div class="form-group"><span class="item-total">0.00</span></div>
        <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.parentElement.remove()">X</button>
    </div>`;
    container.insertAdjacentHTML('beforeend', html);
    itemCount++;
}
</script>
@endsection

@extends('layouts.app')
@section('title', 'Edit Invoice')
@section('content')
<div class="card">
    <div class="card-header">Edit Invoice - {{ $sale->invoice_number }}</div>
    <form action="{{ route('billing.update', $sale->id) }}" method="post">
        @csrf
        @method('put')
        <div class="form-row">
            <div class="form-group">
                <label>Customer</label>
                <select name="customer_id">
                    <option value="">Walk-in Customer</option>
                    @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ $sale->customer_id == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="card" style="margin: 20px 0;">
            <div class="card-header">Items</div>
            <div id="itemsContainer">
                @foreach($sale->saleItems as $index => $item)
                <div class="item-row form-row" style="margin-bottom: 10px;">
                    <div class="form-group" style="flex: 2;">
                        <select name="items[{{ $index }}][item_id]" required>
                            @foreach($items as $i)
                            <option value="{{ $i->id }}" {{ $item->item_id == $i->id ? 'selected' : '' }}>{{ $i->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group"><input type="number" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" min="0.01" step="0.01" required></div>
                    <div class="form-group"><input type="number" name="items[{{ $index }}][unit_price]" value="{{ $item->unit_price }}" min="0" step="0.01" required></div>
                    <div class="form-group"><input type="number" name="items[{{ $index }}][discount_percent]" value="{{ $item->discount_percent }}" min="0" max="100" step="0.01"></div>
                    <div class="form-group"><input type="number" name="items[{{ $index }}][discount_amount]" value="{{ $item->discount_amount }}" min="0" step="0.01"></div>
                    <div class="form-group"><span class="item-total">{{ number_format($item->total, 2) }}</span></div>
                </div>
                @endforeach
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Discount Amount</label>
                <input type="number" name="discount_amount" value="{{ $sale->discount_amount }}" min="0" step="0.01">
            </div>
        </div>
        
        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" rows="2">{{ $sale->notes }}</textarea>
        </div>
        
        <button type="submit" class="btn btn-success">Update Invoice</button>
        <a href="{{ route('billing.show', $sale->id) }}" class="btn btn-danger">Cancel</a>
    </form>
</div>
@endsection

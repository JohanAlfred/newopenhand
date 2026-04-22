@extends('layouts.app')
@section('title', 'New Invoice')
@section('content')
<div class="card">
    <div class="card-header">New Invoice</div>
    <form action="{{ route('billing.store') }}" method="post" id="invoiceForm">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Invoice Number</label>
                <input type="text" value="{{ $invoiceNumber }}" readonly>
            </div>
            <div class="form-group">
                <label>Customer</label>
                <select name="customer_id">
                    <option value="">Walk-in Customer</option>
                    @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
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
                            <option value="{{ $item->id }}" data-price="{{ $item->selling_price }}" data-stock="{{ $item->getTotalStock() }}">{{ $item->name }} ({{ $item->sku }}) - Stock: {{ $item->getTotalStock() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <input type="number" name="items[0][quantity]" placeholder="Qty" class="qty-input" min="0.01" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <input type="number" name="items[0][unit_price]" placeholder="Price" class="price-input" min="0" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <input type="number" name="items[0][discount_percent]" placeholder="Disc %" min="0" max="100" step="0.01" value="0">
                    </div>
                    <div class="form-group">
                        <input type="number" name="items[0][discount_amount]" placeholder="Disc Amt" min="0" step="0.01" value="0">
                    </div>
                    <div class="form-group">
                        <span class="item-total">0.00</span>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this)">X</button>
                </div>
            </div>
            <button type="button" class="btn btn-success" onclick="addItem()">+ Add Item</button>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Payment Method</label>
                <select name="payment_method" id="paymentMethod" required>
                    <option value="cash">Cash</option>
                    <option value="bank">Bank</option>
                    <option value="cheque">Cheque</option>
                    <option value="mixed">Mixed</option>
                    <option value="credit">Credit</option>
                </select>
            </div>
            <div class="form-group">
                <label>Paid Amount</label>
                <input type="number" name="paid_amount" id="paidAmount" value="0" min="0" step="0.01">
            </div>
            <div class="form-group">
                <label>Discount Amount</label>
                <input type="number" name="discount_amount" id="discountAmount" value="0" min="0" step="0.01">
            </div>
            <div class="form-group">
                <label>Discount %</label>
                <input type="number" name="discount_percent" id="discountPercent" value="0" min="0" max="100" step="0.01">
            </div>
        </div>
        
        <div class="card" style="background: #f8f9fa;">
            <div class="form-row">
                <div class="form-group">
                    <label>Sub Total</label>
                    <input type="text" id="subTotal" value="0.00" readonly>
                </div>
                <div class="form-group">
                    <label>Total Discount</label>
                    <input type="text" id="totalDiscount" value="0.00" readonly>
                </div>
                <div class="form-group">
                    <label>Total Amount</label>
                    <input type="text" id="totalAmount" value="0.00" readonly>
                </div>
                <div class="form-group">
                    <label>Balance</label>
                    <input type="text" id="balance" value="0.00" readonly>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" rows="2"></textarea>
        </div>
        
        <button type="submit" class="btn btn-success">Create Invoice</button>
        <a href="{{ route('billing.index') }}" class="btn btn-danger">Cancel</a>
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
                <option value="{{ $item->id }}" data-price="{{ $item->selling_price }}" data-stock="{{ $item->getTotalStock() }}">{{ $item->name }} ({{ $item->sku }}) - Stock: {{ $item->getTotalStock() }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group"><input type="number" name="items[${itemCount}][quantity]" placeholder="Qty" class="qty-input" min="0.01" step="0.01" required></div>
        <div class="form-group"><input type="number" name="items[${itemCount}][unit_price]" placeholder="Price" class="price-input" min="0" step="0.01" required></div>
        <div class="form-group"><input type="number" name="items[${itemCount}][discount_percent]" placeholder="Disc %" min="0" max="100" step="0.01" value="0"></div>
        <div class="form-group"><input type="number" name="items[${itemCount}][discount_amount]" placeholder="Disc Amt" min="0" step="0.01" value="0"></div>
        <div class="form-group"><span class="item-total">0.00</span></div>
        <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this)">X</button>
    </div>`;
    container.insertAdjacentHTML('beforeend', html);
    itemCount++;
    attachListeners();
}

function removeItem(btn) {
    if(document.querySelectorAll('.item-row').length > 1) {
        btn.parentElement.remove();
        calculateTotals();
    }
}

function attachListeners() {
    document.querySelectorAll('.item-row').forEach(row => {
        const select = row.querySelector('.item-select');
        const qty = row.querySelector('.qty-input');
        const price = row.querySelector('.price-input');
        
        if(select) select.addEventListener('change', function() {
            if(this.value) {
                const option = this.options[this.selectedIndex];
                price.value = option.dataset.price || 0;
            }
            calculateTotals();
        });
        if(qty) qty.addEventListener('input', calculateTotals);
        if(price) price.addEventListener('input', calculateTotals);
        
        row.querySelectorAll('input').forEach(input => {
            input.addEventListener('input', calculateTotals);
        });
    });
}

function calculateTotals() {
    let subTotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const qty = parseFloat(row.querySelector('.qty-input')?.value) || 0;
        const price = parseFloat(row.querySelector('.price-input')?.value) || 0;
        const discPercent = parseFloat(row.querySelector('[name$="[discount_percent]"]')?.value) || 0;
        const discAmount = parseFloat(row.querySelector('[name$="[discount_amount]"]')?.value) || 0;
        
        let itemTotal = (qty * price);
        let discount = (itemTotal * discPercent / 100) + discAmount;
        itemTotal -= discount;
        subTotal += itemTotal;
        row.querySelector('.item-total').textContent = itemTotal.toFixed(2);
    });
    
    const billDiscAmount = parseFloat(document.getElementById('discountAmount').value) || 0;
    const billDiscPercent = parseFloat(document.getElementById('discountPercent').value) || 0;
    const totalDiscount = billDiscAmount + (subTotal * billDiscPercent / 100);
    const totalAmount = subTotal - totalDiscount;
    const paidAmount = parseFloat(document.getElementById('paidAmount').value) || 0;
    const balance = totalAmount - paidAmount;
    
    document.getElementById('subTotal').value = subTotal.toFixed(2);
    document.getElementById('totalDiscount').value = totalDiscount.toFixed(2);
    document.getElementById('totalAmount').value = totalAmount.toFixed(2);
    document.getElementById('balance').value = balance.toFixed(2);
}

document.getElementById('discountAmount').addEventListener('input', calculateTotals);
document.getElementById('discountPercent').addEventListener('input', calculateTotals);
document.getElementById('paidAmount').addEventListener('input', calculateTotals);
attachListeners();
</script>
@endsection

@extends('layouts.app')
@section('title', 'New Payment')
@section('content')
<div class="card">
    <div class="card-header">New Customer Payment</div>
    <form action="{{ route('payments.store') }}" method="post">
        @csrf
        <div class="form-group">
            <label>Customer</label>
            <select name="customer_id" id="customerSelect" required>
                <option value="">Select Customer</option>
                @foreach($customers as $customer)
                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label>Amount</label>
            <input type="number" name="amount" min="0.01" step="0.01" required>
        </div>
        
        <div class="form-group">
            <label>Payment Method</label>
            <select name="payment_method" id="paymentMethod" required>
                <option value="cash">Cash</option>
                <option value="bank">Bank</option>
                <option value="cheque">Cheque</option>
                <option value="mixed">Mixed</option>
            </select>
        </div>
        
        <div id="chequeFields" style="display:none;">
            <div class="form-row">
                <div class="form-group">
                    <label>Bank Name</label>
                    <input type="text" name="bank_name">
                </div>
                <div class="form-group">
                    <label>Cheque Number</label>
                    <input type="text" name="cheque_number">
                </div>
                <div class="form-group">
                    <label>Cheque Date</label>
                    <input type="date" name="cheque_date">
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" rows="2"></textarea>
        </div>
        
        <button type="submit" class="btn btn-success">Record Payment</button>
        <a href="{{ route('payments.index') }}" class="btn btn-danger">Cancel</a>
    </form>
</div>
<script>
document.getElementById('paymentMethod').addEventListener('change', function() {
    document.getElementById('chequeFields').style.display = (this.value === 'cheque') ? 'block' : 'none';
});
</script>
@endsection

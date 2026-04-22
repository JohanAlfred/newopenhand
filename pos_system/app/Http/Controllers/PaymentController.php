<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\Cheque;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('customer')->orderBy('id', 'desc')->paginate(20);
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $customers = Customer::where('is_active', true)->get();
        return view('payments.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank,cheque,mixed',
        ]);

        try {
            DB::beginTransaction();

            $payment = Payment::create([
                'payment_number' => Payment::generatePaymentNumber(),
                'customer_id' => $request->customer_id,
                'date' => now()->toDateString(),
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'cash_amount' => $request->cash_amount ?? 0,
                'bank_amount' => $request->bank_amount ?? 0,
                'bank_name' => $request->bank_name,
                'cheque_number' => $request->cheque_number,
                'notes' => $request->notes,
            ]);

            // Handle cheque if payment method is cheque
            if ($request->payment_method === 'cheque' && $request->cheque_number) {
                Cheque::create([
                    'cheque_number' => $request->cheque_number,
                    'payment_id' => $payment->id,
                    'type' => 'incoming',
                    'amount' => $request->amount,
                    'bank_name' => $request->bank_name,
                    'cheque_date' => $request->cheque_date ?? now()->toDateString(),
                    'receive_date' => now()->toDateString(),
                    'status' => 'pending',
                ]);
            }

            // Auto-allocate to oldest unpaid invoices (FIFO)
            $this->allocatePayment($payment, $request->customer_id);

            DB::commit();
            return redirect()->route('payments.show', $payment->id)->with('success', 'Payment recorded successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    protected function allocatePayment(Payment $payment, int $customerId)
    {
        $remainingAmount = $payment->amount;

        // Get oldest unpaid invoices
        $unpaidInvoices = Sale::where('customer_id', $customerId)
            ->whereIn('payment_status', ['pending', 'partial'])
            ->where('balance_amount', '>', 0)
            ->orderBy('date', 'asc')
            ->get();

        foreach ($unpaidInvoices as $invoice) {
            if ($remainingAmount <= 0) break;

            $allocationAmount = min($remainingAmount, $invoice->balance_amount);
            
            PaymentAllocation::create([
                'payment_id' => $payment->id,
                'sale_id' => $invoice->id,
                'amount' => $allocationAmount,
            ]);

            // Update sale paid amount and status
            $invoice->paid_amount += $allocationAmount;
            $invoice->balance_amount -= $allocationAmount;
            
            if ($invoice->balance_amount <= 0) {
                $invoice->payment_status = 'paid';
                $invoice->balance_amount = 0;
            } else {
                $invoice->payment_status = 'partial';
            }
            
            $invoice->save();
            $remainingAmount -= $allocationAmount;
        }
    }

    public function show(Payment $payment)
    {
        $payment->load(['customer', 'paymentAllocations.sale', 'cheques']);
        return view('payments.show', compact('payment'));
    }

    public function getCustomerInvoices(Request $request)
    {
        $customerId = $request->customer_id;
        
        $invoices = Sale::where('customer_id', $customerId)
            ->whereIn('payment_status', ['pending', 'partial'])
            ->where('balance_amount', '>', 0)
            ->orderBy('date', 'asc')
            ->get(['id', 'invoice_number', 'date', 'total_amount', 'paid_amount', 'balance_amount']);

        return response()->json($invoices);
    }
}

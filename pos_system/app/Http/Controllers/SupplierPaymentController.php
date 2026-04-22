<?php

namespace App\Http\Controllers;

use App\Models\SupplierPayment;
use App\Models\Grn;
use App\Models\Supplier;
use App\Models\Cheque;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierPaymentController extends Controller
{
    public function index()
    {
        $payments = SupplierPayment::with('supplier', 'grn')->orderBy('id', 'desc')->paginate(20);
        return view('supplier-payments.index', compact('payments'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)->get();
        return view('supplier-payments.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank,cheque,mixed',
        ]);

        try {
            DB::beginTransaction();

            $payment = SupplierPayment::create([
                'payment_number' => SupplierPayment::generatePaymentNumber(),
                'supplier_id' => $request->supplier_id,
                'grn_id' => $request->grn_id,
                'date' => now()->toDateString(),
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'cash_amount' => $request->cash_amount ?? 0,
                'bank_amount' => $request->bank_amount ?? 0,
                'bank_name' => $request->bank_name,
                'cheque_number' => $request->cheque_number,
                'notes' => $request->notes,
            ]);

            if ($request->payment_method === 'cheque' && $request->cheque_number) {
                Cheque::create([
                    'cheque_number' => $request->cheque_number,
                    'supplier_payment_id' => $payment->id,
                    'type' => 'outgoing',
                    'amount' => $request->amount,
                    'bank_name' => $request->bank_name,
                    'cheque_date' => $request->cheque_date ?? now()->toDateString(),
                    'receive_date' => now()->toDateString(),
                    'status' => 'pending',
                ]);
            }

            // Update GRN if specified
            if ($request->grn_id) {
                $grn = Grn::find($request->grn_id);
                $grn->paid_amount += $request->amount;
                $grn->balance_amount = max(0, $grn->total_amount - $grn->paid_amount);
                
                if ($grn->balance_amount <= 0) {
                    $grn->payment_status = 'paid';
                    $grn->balance_amount = 0;
                } else {
                    $grn->payment_status = 'partial';
                }
                $grn->save();
            }

            DB::commit();
            return redirect()->route('supplier-payments.show', $payment->id)->with('success', 'Payment recorded successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show(SupplierPayment $supplierPayment)
    {
        $supplierPayment->load(['supplier', 'grn', 'cheques']);
        return view('supplier-payments.show', compact('supplierPayment'));
    }

    public function getSupplierGrns(Request $request)
    {
        $supplierId = $request->supplier_id;
        
        $grns = Grn::where('supplier_id', $supplierId)
            ->whereIn('payment_status', ['pending', 'partial'])
            ->where('balance_amount', '>', 0)
            ->orderBy('date', 'asc')
            ->get(['id', 'grn_number', 'date', 'total_amount', 'paid_amount', 'balance_amount']);

        return response()->json($grns);
    }
}

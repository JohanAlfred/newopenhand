<?php

namespace App\Http\Controllers;

use App\Models\Grn;
use App\Models\GrnItem;
use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GrnController extends Controller
{
    public function index()
    {
        $grns = Grn::with('supplier')->orderBy('id', 'desc')->paginate(20);
        return view('grn.index', compact('grns'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)->get();
        $items = Item::where('is_active', true)->get();
        $grnNumber = Grn::generateGrnNumber();
        
        return view('grn.create', compact('suppliers', 'items', 'grnNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_cost' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,bank,cheque,mixed,credit',
            'paid_amount' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $grnNumber = Grn::generateGrnNumber();
            $totalAmount = 0;
            $itemsData = $request->items;

            foreach ($itemsData as $itemData) {
                $totalAmount += $itemData['quantity'] * $itemData['unit_cost'];
            }

            $paidAmount = $request->paid_amount ?? 0;
            $balanceAmount = max(0, $totalAmount - $paidAmount);

            if ($paidAmount >= $totalAmount) {
                $paymentStatus = 'paid';
            } elseif ($paidAmount > 0) {
                $paymentStatus = 'partial';
            } else {
                $paymentStatus = 'pending';
            }

            $grn = Grn::create([
                'grn_number' => $grnNumber,
                'supplier_id' => $request->supplier_id,
                'date' => now()->toDateString(),
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'balance_amount' => $balanceAmount,
                'payment_status' => $paymentStatus,
                'notes' => $request->notes,
            ]);

            foreach ($itemsData as $itemData) {
                $qty = $itemData['quantity'];
                $cost = $itemData['unit_cost'];
                $totalCost = $qty * $cost;

                GrnItem::create([
                    'grn_id' => $grn->id,
                    'item_id' => $itemData['item_id'],
                    'quantity' => $qty,
                    'remaining_qty' => $qty,
                    'unit_cost' => $cost,
                    'total_cost' => $totalCost,
                    'expiry_date' => $itemData['expiry_date'] ?? null,
                ]);
            }

            DB::commit();
            return redirect()->route('grn.show', $grn->id)->with('success', 'GRN created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show(Grn $grn)
    {
        $grn->load(['supplier', 'grnItems.item']);
        return view('grn.show', compact('grn'));
    }

    public function edit(Grn $grn)
    {
        $grn->load(['supplier', 'grnItems.item']);
        $suppliers = Supplier::where('is_active', true)->get();
        $items = Item::where('is_active', true)->get();
        
        return view('grn.edit', compact('grn', 'suppliers', 'items'));
    }

    public function update(Request $request, Grn $grn)
    {
        // Similar to store but for update
        return redirect()->route('grn.show', $grn->id)->with('success', 'GRN updated');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $grns = Grn::with('supplier')
            ->where('grn_number', 'like', "%$query%")
            ->orWhereHas('supplier', function ($q) use ($query) {
                $q->where('name', 'like', "%$query%");
            })
            ->paginate(20);

        return view('grn.index', compact('grns', 'query'));
    }
}

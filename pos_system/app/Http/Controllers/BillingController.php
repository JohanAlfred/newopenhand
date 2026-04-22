<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Item;
use App\Models\Customer;
use App\Models\EditedSalesLog;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index()
    {
        $sales = Sale::with('customer')->orderBy('id', 'desc')->paginate(20);
        return view('billing.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::where('is_active', true)->get();
        $items = Item::where('is_active', true)->get();
        $invoiceNumber = Sale::generateInvoiceNumber();
        
        return view('billing.create', compact('customers', 'items', 'invoiceNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,bank,cheque,mixed,credit',
            'paid_amount' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $invoiceNumber = Sale::generateInvoiceNumber();
            $subTotal = 0;
            $itemsData = $request->items;

            // Calculate subtotal
            foreach ($itemsData as $item) {
                $qty = $item['quantity'];
                $price = $item['unit_price'];
                $discountPercent = $item['discount_percent'] ?? 0;
                $discountAmount = $item['discount_amount'] ?? 0;
                
                $itemTotal = ($qty * $price);
                $discount = ($itemTotal * $discountPercent / 100) + $discountAmount;
                $subTotal += ($itemTotal - $discount);
            }

            // Apply bill discount
            $billDiscountAmount = $request->discount_amount ?? 0;
            $billDiscountPercent = $request->discount_percent ?? 0;
            $totalDiscount = $billDiscountAmount + ($subTotal * $billDiscountPercent / 100);
            $totalAmount = $subTotal - $totalDiscount;
            
            $paidAmount = $request->paid_amount ?? 0;
            $balanceAmount = max(0, $totalAmount - $paidAmount);

            // Determine payment status
            if ($paidAmount >= $totalAmount) {
                $paymentStatus = 'paid';
            } elseif ($paidAmount > 0) {
                $paymentStatus = 'partial';
            } else {
                $paymentStatus = $request->payment_method === 'credit' ? 'pending' : 'pending';
            }

            // Create sale
            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'customer_id' => $request->customer_id,
                'date' => now()->toDateString(),
                'sub_total' => $subTotal,
                'discount_amount' => $totalDiscount,
                'discount_percent' => $billDiscountPercent,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'balance_amount' => $balanceAmount,
                'payment_status' => $paymentStatus,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
            ]);

            // Create sale items and deduct stock
            foreach ($itemsData as $itemData) {
                $item = Item::find($itemData['item_id']);
                $qty = $itemData['quantity'];
                $price = $itemData['unit_price'];
                $discountPercent = $itemData['discount_percent'] ?? 0;
                $discountAmount = $itemData['discount_amount'] ?? 0;
                
                $itemTotal = ($qty * $price);
                $itemDiscount = ($itemTotal * $discountPercent / 100) + $discountAmount;
                $itemFinalTotal = $itemTotal - $itemDiscount;

                $saleItem = SaleItem::create([
                    'sale_id' => $sale->id,
                    'item_id' => $itemData['item_id'],
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'discount_percent' => $discountPercent,
                    'discount_amount' => $discountAmount,
                    'total' => $itemFinalTotal,
                ]);

                // Deduct stock using FIFO
                $this->inventoryService->deductStock($saleItem, $qty);
            }

            DB::commit();
            return redirect()->route('billing.show', $sale->id)->with('success', 'Invoice created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'saleItems.item', 'saleItems.grnReferences.grnItem']);
        return view('billing.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $sale->load(['customer', 'saleItems.item', 'saleItems.grnReferences.grnItem']);
        $customers = Customer::where('is_active', true)->get();
        $items = Item::where('is_active', true)->get();
        
        return view('billing.edit', compact('sale', 'customers', 'items'));
    }

    public function update(Request $request, Sale $sale)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
        ]);

        try {
            DB::beginTransaction();

            $oldTotal = $sale->total_amount;

            // Return stock from all existing items
            foreach ($sale->saleItems as $saleItem) {
                $this->inventoryService->returnStock($saleItem);
            }

            // Delete old sale items
            $sale->saleItems()->delete();

            // Recalculate
            $subTotal = 0;
            $itemsData = $request->items;

            foreach ($itemsData as $itemData) {
                $item = Item::find($itemData['item_id']);
                $qty = $itemData['quantity'];
                $price = $itemData['unit_price'];
                $discountPercent = $itemData['discount_percent'] ?? 0;
                $discountAmount = $itemData['discount_amount'] ?? 0;
                
                $itemTotal = ($qty * $price);
                $itemDiscount = ($itemTotal * $discountPercent / 100) + $discountAmount;
                $itemFinalTotal = $itemTotal - $itemDiscount;
                $subTotal += $itemFinalTotal;

                $saleItem = SaleItem::create([
                    'sale_id' => $sale->id,
                    'item_id' => $itemData['item_id'],
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'discount_percent' => $discountPercent,
                    'discount_amount' => $discountAmount,
                    'total' => $itemFinalTotal,
                ]);

                // Deduct new stock
                $this->inventoryService->deductStock($saleItem, $qty);
            }

            $billDiscountAmount = $request->discount_amount ?? 0;
            $billDiscountPercent = $request->discount_percent ?? 0;
            $totalDiscount = $billDiscountAmount + ($subTotal * $billDiscountPercent / 100);
            $totalAmount = $subTotal - $totalDiscount;

            // Update sale
            $sale->update([
                'customer_id' => $request->customer_id,
                'sub_total' => $subTotal,
                'discount_amount' => $totalDiscount,
                'discount_percent' => $billDiscountPercent,
                'total_amount' => $totalAmount,
                'notes' => $request->notes,
            ]);

            // Log the edit
            EditedSalesLog::create([
                'sale_id' => $sale->id,
                'old_total' => $oldTotal,
                'new_total' => $totalAmount,
                'changes_made' => 'Invoice edited',
                'user_id' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->route('billing.show', $sale->id)->with('success', 'Invoice updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $sales = Sale::with('customer')
            ->where('invoice_number', 'like', "%$query%")
            ->orWhereHas('customer', function ($q) use ($query) {
                $q->where('name', 'like', "%$query%");
            })
            ->orWhere('date', 'like', "%$query%")
            ->paginate(20);

        return view('billing.index', compact('sales', 'query'));
    }

    public function getItemStock(Request $request)
    {
        $itemId = $request->item_id;
        $stock = $this->inventoryService->getAvailableStock($itemId);
        $breakdown = $this->inventoryService->getStockBreakdown($itemId);
        
        return response()->json([
            'stock' => $stock,
            'breakdown' => $breakdown
        ]);
    }
}

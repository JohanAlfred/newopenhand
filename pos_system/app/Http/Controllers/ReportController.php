<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Grn;
use App\Models\GrnItem;
use App\Models\Payment;
use App\Models\SupplierPayment;
use App\Models\Expense;
use App\Models\SaleItem;
use App\Models\SaleItemGrnReference;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function salesReport(Request $request)
    {
        $query = Sale::with('customer');
        
        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }
        if ($request->start_date) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('date', '<=', $request->end_date);
        }
        
        $sales = $query->orderBy('date', 'desc')->get();
        
        $totalSales = $sales->sum('total_amount');
        $totalPaid = $sales->sum('paid_amount');
        $totalBalance = $sales->sum('balance_amount');
        
        return view('reports.sales', compact('sales', 'totalSales', 'totalPaid', 'totalBalance'));
    }

    public function purchaseReport(Request $request)
    {
        $query = Grn::with('supplier');
        
        if ($request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }
        if ($request->start_date) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('date', '<=', $request->end_date);
        }
        
        $grns = $query->orderBy('date', 'desc')->get();
        
        $totalPurchase = $grns->sum('total_amount');
        $totalPaid = $grns->sum('paid_amount');
        $totalBalance = $grns->sum('balance_amount');
        
        return view('reports.purchase', compact('grns', 'totalPurchase', 'totalPaid', 'totalBalance'));
    }

    public function stockReport()
    {
        $items = Item::with(['grnItems' => function($q) {
            $q->where('remaining_qty', '>', 0);
        }])->get()->map(function($item) {
            $item->total_stock = $item->grnItems->sum('remaining_qty');
            $item->total_value = $item->grnItems->sum(function($gi) {
                return $gi->remaining_qty * $gi->unit_cost;
            });
            return $item;
        });
        
        return view('reports.stock', compact('items'));
    }

    public function profitReport(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');
        
        $sales = Sale::whereBetween('date', [$startDate, $endDate])->get();
        
        $totalSales = $sales->sum('total_amount');
        $totalCost = 0;
        
        foreach ($sales as $sale) {
            foreach ($sale->saleItems as $item) {
                foreach ($item->grnReferences as $ref) {
                    $totalCost += $ref->total_cost;
                }
            }
        }
        
        $totalExpenses = Expense::whereBetween('date', [$startDate, $endDate])->sum('amount');
        $grossProfit = $totalSales - $totalCost;
        $netProfit = $grossProfit - $totalExpenses;
        
        return view('reports.profit', compact('totalSales', 'totalCost', 'totalExpenses', 'grossProfit', 'netProfit', 'startDate', 'endDate'));
    }

    public function expenseReport(Request $request)
    {
        $query = Expense::with('expenseCategory');
        
        if ($request->category_id) {
            $query->where('expense_category_id', $request->category_id);
        }
        if ($request->month) {
            $query->whereMonth('date', date('m', strtotime($request->month)))
                  ->whereYear('date', date('Y', strtotime($request->month)));
        }
        
        $expenses = $query->orderBy('date', 'desc')->get();
        $totalExpenses = $expenses->sum('amount');
        
        $byCategory = $expenses->groupBy('expense_category_id')->map(function($group) {
            return $group->sum('amount');
        });
        
        return view('reports.expense', compact('expenses', 'totalExpenses', 'byCategory'));
    }

    public function paymentReport(Request $request)
    {
        $customerPayments = Payment::with('customer');
        $supplierPayments = SupplierPayment::with('supplier');
        
        if ($request->start_date) {
            $customerPayments->whereDate('date', '>=', $request->start_date);
            $supplierPayments->whereDate('date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $customerPayments->whereDate('date', '<=', $request->end_date);
            $supplierPayments->whereDate('date', '<=', $request->end_date);
        }
        
        $customerPayments = $customerPayments->get();
        $supplierPayments = $supplierPayments->get();
        
        $totalCustomerPayments = $customerPayments->sum('amount');
        $totalSupplierPayments = $supplierPayments->sum('amount');
        
        return view('reports.payment', compact('customerPayments', 'supplierPayments', 'totalCustomerPayments', 'totalSupplierPayments'));
    }

    public function chequeReport(Request $request)
    {
        $query = \App\Models\Cheque::with(['payment.customer', 'supplierPayment.supplier']);
        
        if ($request->type) {
            $query->where('type', $request->type);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $cheques = $query->orderBy('id', 'desc')->get();
        
        return view('reports.cheque', compact('cheques'));
    }
}

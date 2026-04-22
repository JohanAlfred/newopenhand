<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    // Items
    public function itemsIndex()
    {
        $items = Item::orderBy('name')->paginate(20);
        return view('master.items', compact('items'));
    }

    public function itemsStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'sku' => 'required|string|unique:items,sku',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
        ]);

        Item::create($request->all());
        return back()->with('success', 'Item created successfully');
    }

    public function itemsUpdate(Request $request, Item $item)
    {
        $item->update($request->all());
        return back()->with('success', 'Item updated successfully');
    }

    // Customers
    public function customersIndex()
    {
        $customers = Customer::orderBy('name')->paginate(20);
        return view('master.customers', compact('customers'));
    }

    public function customersStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
        ]);

        Customer::create($request->all());
        return back()->with('success', 'Customer created successfully');
    }

    public function customersUpdate(Request $request, Customer $customer)
    {
        $customer->update($request->all());
        return back()->with('success', 'Customer updated successfully');
    }

    // Suppliers
    public function suppliersIndex()
    {
        $suppliers = Supplier::orderBy('name')->paginate(20);
        return view('master.suppliers', compact('suppliers'));
    }

    public function suppliersStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
        ]);

        Supplier::create($request->all());
        return back()->with('success', 'Supplier created successfully');
    }

    public function suppliersUpdate(Request $request, Supplier $supplier)
    {
        $supplier->update($request->all());
        return back()->with('success', 'Supplier updated successfully');
    }

    // Expense Categories
    public function expenseCategoriesIndex()
    {
        $categories = ExpenseCategory::orderBy('name')->paginate(20);
        return view('master.expense-categories', compact('categories'));
    }

    public function expenseCategoriesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
        ]);

        ExpenseCategory::create($request->all());
        return back()->with('success', 'Category created successfully');
    }

    public function expenseCategoriesUpdate(Request $request, ExpenseCategory $category)
    {
        $category->update($request->all());
        return back()->with('success', 'Category updated successfully');
    }
}

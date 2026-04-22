<?php

namespace App\Http\Controllers;

use App\Models\Cheque;
use Illuminate\Http\Request;

class ChequeController extends Controller
{
    public function index(Request $request)
    {
        $query = Cheque::with(['payment.customer', 'supplierPayment.supplier']);
        
        if ($request->type) {
            $query->where('type', $request->type);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $cheques = $query->orderBy('id', 'desc')->paginate(20);
        return view('cheques.index', compact('cheques'));
    }

    public function updateStatus(Request $request, Cheque $cheque)
    {
        $request->validate([
            'status' => 'required|in:pending,cleared,bounced,cancelled',
        ]);

        $cheque->update(['status' => $request->status]);
        
        return back()->with('success', 'Cheque status updated');
    }

    public function incoming()
    {
        $cheques = Cheque::with('payment.customer')
            ->where('type', 'incoming')
            ->orderBy('id', 'desc')
            ->paginate(20);
        return view('cheques.incoming', compact('cheques'));
    }

    public function outgoing()
    {
        $cheques = Cheque::with('supplierPayment.supplier')
            ->where('type', 'outgoing')
            ->orderBy('id', 'desc')
            ->paginate(20);
        return view('cheques.outgoing', compact('cheques'));
    }
}

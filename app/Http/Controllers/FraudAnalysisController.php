<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class FraudAnalysisController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['submitter', 'fraudCase.assignedUser'])->whereNotNull('status')->latest();

        if ($request->status === 'cases') {
            $query->has('fraudCase');
        } elseif ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('id', 'like', "%{$q}%")
                    ->orWhere('location', 'like', "%{$q}%")
                    ->orWhere('transaction_type', 'like', "%{$q}%")
                    ->orWhereHas('submitter', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            });
        }

        $transactions = $query->paginate(15)->withQueryString();

        return view('fraud_analysis', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['traceLogs', 'submitter', 'fraudCase']);
        return view('fraud_analysis_detail', compact('transaction'));
    }
}

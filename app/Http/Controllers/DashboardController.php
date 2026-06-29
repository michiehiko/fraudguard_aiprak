<?php

namespace App\Http\Controllers;

use App\Models\FraudCase;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'      => Transaction::whereNotNull('status')->count(),
            'fraud'      => Transaction::where('status', 'fraud')->count(),
            'suspicious' => Transaction::where('status', 'suspicious')->count(),
            'normal'     => Transaction::where('status', 'normal')->count(),
        ];

        $recentCases = FraudCase::with('transaction')
            ->latest()
            ->take(5)
            ->get();

        $recentTransactions = Transaction::with('submitter')
            ->whereNotNull('status')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentCases', 'recentTransactions'));
    }
}

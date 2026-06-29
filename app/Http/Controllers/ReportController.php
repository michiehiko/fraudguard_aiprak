<?php

namespace App\Http\Controllers;

use App\Models\FraudCase;
use App\Models\Transaction;
use App\Services\AuditLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransactionsExport;

class ReportController extends Controller
{
    public function index()
    {
        $stats = [
            'total'      => Transaction::whereNotNull('status')->count(),
            'fraud'      => Transaction::where('status', 'fraud')->count(),
            'suspicious' => Transaction::where('status', 'suspicious')->count(),
            'normal'     => Transaction::where('status', 'normal')->count(),
            'open_cases' => FraudCase::whereIn('status', ['new_alert', 'under_review'])->count(),
        ];

        return view('reports', compact('stats'));
    }

    public function export(Request $request)
    {
        $request->validate([
            'format'     => ['required', 'in:pdf,excel'],
            'date_from'  => ['nullable', 'date'],
            'date_to'    => ['nullable', 'date'],
            'status'     => ['nullable', 'in:fraud,suspicious,normal'],
        ]);

        $query = Transaction::with('submitter')
            ->whereNotNull('status')
            ->when($request->date_from, fn($q) => $q->whereDate('analyzed_at', '>=', $request->date_from))
            ->when($request->date_to,   fn($q) => $q->whereDate('analyzed_at', '<=', $request->date_to))
            ->when($request->status,    fn($q) => $q->where('status', $request->status))
            ->latest('analyzed_at');

        AuditLogger::record('report.exported', "Report exported as {$request->format}.");

        if ($request->format === 'pdf') {
            $transactions = $query->get();
            $pdf = Pdf::loadView('exports.transactions_pdf', compact('transactions'));
            return $pdf->download('fraudguard-report-' . now()->format('Y-m-d') . '.pdf');
        }

        return Excel::download(new TransactionsExport($query), 'fraudguard-report-' . now()->format('Y-m-d') . '.xlsx');
    }
}

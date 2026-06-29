<?php

namespace App\Http\Controllers;

use App\Models\FraudCase;
use App\Models\Transaction;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class FraudCaseController extends Controller
{
    public function index(Request $request)
    {
        $query = FraudCase::with(['transaction', 'assignedUser'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('case_number', 'like', "%{$q}%")
                    ->orWhereHas('transaction', fn ($tx) =>
                        $tx->where('location', 'like', "%{$q}%")
                           ->orWhere('transaction_type', 'like', "%{$q}%")
                    )
                    ->orWhereHas('assignedUser', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            });
        }

        $cases = $query->paginate(15)->withQueryString();

        $availableTransactions = collect();
        $analysts              = collect();

        if (auth()->user()->isAdmin()) {
            $availableTransactions = Transaction::doesntHave('fraudCase')
                ->latest()
                ->get(['id', 'amount', 'transaction_type', 'status', 'location']);

            $analysts = User::whereIn('role', ['admin', 'analyst'])
                ->orderBy('name')
                ->get(['id', 'name', 'role']);
        }

        return view('fraud_cases', compact('cases', 'availableTransactions', 'analysts'));
    }

    public function show(FraudCase $case)
    {
        $case->load(['transaction.traceLogs', 'assignedUser']);

        $analysts = collect();
        if (auth()->user()->isAdmin()) {
            $analysts = User::whereIn('role', ['admin', 'analyst'])
                ->orderBy('name')
                ->get(['id', 'name', 'role']);
        }

        return view('fraud_case_detail', compact('case', 'analysts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transaction_id' => ['required', 'exists:transactions,id', 'unique:fraud_cases,transaction_id'],
            'status'         => ['required', 'in:new_alert,under_review,verified_fraud,false_positive,resolved'],
            'assigned_to'    => ['nullable', 'exists:users,id'],
            'analyst_notes'  => ['nullable', 'string', 'max:2000'],
        ]);

        $case = FraudCase::create([
            'case_number'    => FraudCase::generateCaseNumber(),
            'transaction_id' => $data['transaction_id'],
            'status'         => $data['status'],
            'assigned_to'    => $data['assigned_to'] ?? null,
            'analyst_notes'  => $data['analyst_notes'] ?? null,
        ]);

        AuditLogger::record(
            'case.created_manually',
            "Case {$case->case_number} opened manually by admin for transaction #{$case->transaction_id}.",
            'FraudCase',
            $case->id,
        );

        return redirect()->route('fraud-cases.show', $case)
            ->with('success', "Case {$case->case_number} created successfully.");
    }

    public function updateStatus(Request $request, FraudCase $case)
    {
        $data = $request->validate([
            'status'        => ['required', 'in:new_alert,under_review,verified_fraud,false_positive,resolved'],
            'analyst_notes' => ['nullable', 'string', 'max:2000'],
            'assigned_to'   => ['nullable', 'exists:users,id'],
        ]);

        $oldStatus = $case->status;
        $case->update($data);

        AuditLogger::record(
            'case.status_changed',
            "Case {$case->case_number} status changed from {$oldStatus} to {$case->status}.",
            'FraudCase',
            $case->id,
        );

        return back()->with('success', 'Case updated successfully.');
    }

    public function update(Request $request, FraudCase $case)
    {
        $data = $request->validate([
            'status'        => ['required', 'in:new_alert,under_review,verified_fraud,false_positive,resolved'],
            'assigned_to'   => ['nullable', 'exists:users,id'],
            'analyst_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $oldStatus   = $case->status;
        $oldAssignee = $case->assigned_to;
        $case->update($data);

        $changes = [];
        if ($oldStatus !== $case->status) {
            $changes[] = "status: {$oldStatus} → {$case->status}";
        }
        if ($oldAssignee !== $case->assigned_to) {
            $assigneeName = $case->assignedUser?->name ?? 'unassigned';
            $changes[] = "assigned to: {$assigneeName}";
        }

        AuditLogger::record(
            'case.updated',
            "Case {$case->case_number} updated by admin. " . implode(', ', $changes ?: ['notes saved']),
            'FraudCase',
            $case->id,
        );

        return back()->with('success', 'Case updated successfully.');
    }

    public function destroyBulk(Request $request)
    {
        $ids = $request->validate([
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:fraud_cases,id'],
        ])['ids'];

        $cases          = FraudCase::with('transaction')->whereIn('id', $ids)->get();
        $count          = $cases->count();
        $numbers        = $cases->pluck('case_number')->join(', ');
        $transactionIds = $cases->pluck('transaction_id')->filter()->toArray();

        Transaction::whereIn('id', $transactionIds)->delete();

        AuditLogger::record(
            'case.bulk_deleted',
            "Bulk deleted {$count} case(s) and their transactions: {$numbers}.",
            'FraudCase',
            null,
        );

        return redirect()->route('fraud-cases.index')
            ->with('success', "{$count} case" . ($count > 1 ? 's' : '') . " and their transactions deleted.");
    }

    public function destroy(FraudCase $case)
    {
        $caseNumber    = $case->case_number;
        $transactionId = $case->transaction_id;

        $case->transaction->delete();

        AuditLogger::record(
            'case.deleted',
            "Case {$caseNumber} and transaction #{$transactionId} permanently deleted.",
            'FraudCase',
            null,
        );

        return redirect()->route('fraud-cases.index')
            ->with('success', "Case {$caseNumber} and its transaction analysis have been deleted.");
    }
}

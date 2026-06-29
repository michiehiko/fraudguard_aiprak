<?php

namespace App\Http\Controllers;

use App\Models\FraudCase;
use App\Models\TraceLog;
use App\Models\Transaction;
use App\Services\AuditLogger;
use App\Services\BackwardChainingEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function create()
    {
        return view('transaction_simulation');
    }

    public function store(Request $request, BackwardChainingEngine $engine)
    {
        if ($request->boolean('bulk_mode')) {
            return $this->storeBulk($request, $engine);
        }

        $data = $request->validate([
            'amount'               => ['required', 'numeric', 'min:0'],
            'location'             => ['required', 'string', 'max:200'],
            'device_id'            => ['required', 'string', 'max:100'],
            'time_of_transaction'  => ['required', 'date_format:H:i'],
            'account_history'      => ['required', 'in:normal,suspicious,new'],
            'transaction_type'     => ['required', 'in:transfer,withdrawal,payment'],
        ]);

        $transaction = $this->processTransaction($data, $engine);

        return redirect()->route('fraud-analysis.show', $transaction->id);
    }

    private function storeBulk(Request $request, BackwardChainingEngine $engine)
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $rows = array_map('str_getcsv', file($path));
        $header = array_map('trim', array_shift($rows));

        $processed = 0;
        $lastTransaction = null;

        foreach ($rows as $row) {
            if (count($row) !== count($header)) continue;
            $data = array_combine($header, array_map('trim', $row));

            $valid = isset($data['amount'], $data['location'], $data['device_id'],
                          $data['time_of_transaction'], $data['account_history'], $data['transaction_type'])
                  && is_numeric($data['amount'])
                  && in_array($data['account_history'], ['normal','suspicious','new'])
                  && in_array($data['transaction_type'], ['transfer','withdrawal','payment']);

            if (!$valid) continue;

            $lastTransaction = $this->processTransaction($data, $engine);
            $processed++;
        }

        AuditLogger::record('transaction.bulk_upload', "Bulk upload: {$processed} transactions processed.");

        if ($lastTransaction) {
            return redirect()->route('fraud-analysis.index')
                ->with('success', "{$processed} transactions processed from CSV.");
        }

        return back()->withErrors(['csv_file' => 'No valid rows found in the CSV file.']);
    }

    private function processTransaction(array $data, BackwardChainingEngine $engine): Transaction
    {
        $transaction = Transaction::create([
            'amount'              => $data['amount'],
            'location'            => $data['location'],
            'device_id'           => $data['device_id'],
            'time_of_transaction' => $data['time_of_transaction'],
            'account_history'     => $data['account_history'],
            'transaction_type'    => $data['transaction_type'],
            'submitted_by'        => Auth::id(),
        ]);

        $result = $engine->analyze([
            'amount'              => $transaction->amount,
            'location'            => $transaction->location,
            'device_id'           => $transaction->device_id,
            'time_of_transaction' => $transaction->time_of_transaction,
            'account_history'     => $transaction->account_history,
            'transaction_type'    => $transaction->transaction_type,
        ]);

        $transaction->update([
            'status'           => $result['status'],
            'confidence_score' => $result['confidence_score'],
            'analyzed_at'      => now(),
        ]);

        foreach ($result['trace'] as $entry) {
            TraceLog::create([
                'transaction_id'       => $transaction->id,
                'hypothesis_tested'    => $entry['hypothesis'],
                'rule_id'              => $entry['rule_id'],
                'rule_name'            => $entry['rule_name'],
                'conditions_evaluated' => $entry['conditions_evaluated'],
                'rule_matched'         => $entry['rule_matched'],
                'order_checked'        => $entry['order_checked'],
            ]);
        }

        if (in_array($result['status'], ['fraud', 'suspicious'])) {
            $case = FraudCase::create([
                'case_number'    => FraudCase::generateCaseNumber(),
                'transaction_id' => $transaction->id,
                'status'         => 'new_alert',
            ]);
            AuditLogger::record('case.created', "Case {$case->case_number} auto-created for transaction #{$transaction->id}.", 'FraudCase', $case->id);
        }

        AuditLogger::record('transaction.analyzed', "Transaction #{$transaction->id} analyzed: {$result['status']} ({$result['confidence_score']}% confidence).", 'Transaction', $transaction->id);

        return $transaction;
    }
}

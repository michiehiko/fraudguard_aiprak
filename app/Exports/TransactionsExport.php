<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(private Builder $query) {}

    public function query(): Builder
    {
        return $this->query;
    }

    public function headings(): array
    {
        return ['ID', 'Amount', 'Location', 'Device ID', 'Time', 'Account History', 'Type', 'Status', 'Confidence %', 'Analyzed At', 'Submitted By'];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->amount,
            $row->location,
            $row->device_id,
            $row->time_of_transaction,
            $row->account_history,
            $row->transaction_type,
            $row->status,
            $row->confidence_score,
            $row->analyzed_at?->format('Y-m-d H:i:s'),
            $row->submitter?->name,
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'submitted_by', 'amount', 'location', 'device_id',
        'time_of_transaction', 'account_history', 'transaction_type',
        'status', 'confidence_score', 'analyzed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount'           => 'float',
            'confidence_score' => 'float',
            'analyzed_at'      => 'datetime',
        ];
    }

    public function submitter()  { return $this->belongsTo(User::class, 'submitted_by'); }
    public function traceLogs()  { return $this->hasMany(TraceLog::class); }
    public function fraudCase()  { return $this->hasOne(FraudCase::class); }
}

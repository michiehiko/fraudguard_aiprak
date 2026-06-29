<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FraudCase extends Model
{
    protected $fillable = [
        'case_number', 'transaction_id', 'status', 'assigned_to', 'analyst_notes',
    ];

    public function transaction()  { return $this->belongsTo(Transaction::class); }
    public function assignedUser() { return $this->belongsTo(User::class, 'assigned_to'); }

    public static function generateCaseNumber(): string
    {
        $year  = now()->year;
        $count = self::whereYear('created_at', $year)->count() + 1;
        return sprintf('CASE-%d-%04d', $year, $count);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'new_alert'      => 'New Alert',
            'under_review'   => 'Under Review',
            'verified_fraud' => 'Verified Fraud',
            'false_positive' => 'False Positive',
            'resolved'       => 'Resolved',
            default          => $this->status,
        };
    }
}

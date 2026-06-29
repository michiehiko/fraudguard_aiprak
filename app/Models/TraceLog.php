<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TraceLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'transaction_id', 'hypothesis_tested', 'rule_id', 'rule_name',
        'conditions_evaluated', 'rule_matched', 'order_checked',
    ];

    protected function casts(): array
    {
        return [
            'conditions_evaluated' => 'array',
            'rule_matched'         => 'boolean',
        ];
    }

    public function transaction() { return $this->belongsTo(Transaction::class); }
    public function rule()        { return $this->belongsTo(InferenceRule::class, 'rule_id'); }
}

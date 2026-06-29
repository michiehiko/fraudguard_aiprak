<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InferenceRule extends Model
{
    protected $fillable = [
        'name', 'hypothesis', 'conditions', 'confidence_weight', 'is_active', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'conditions'        => 'array',
            'confidence_weight' => 'float',
            'is_active'         => 'boolean',
        ];
    }

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function traceLogs() { return $this->hasMany(TraceLog::class, 'rule_id'); }

    public function scopeActive($query)  { return $query->where('is_active', true); }
    public function scopeForHypothesis($query, string $h) { return $query->where('hypothesis', $h); }
}

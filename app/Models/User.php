<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_active', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password'      => 'hashed',
            'is_active'     => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isAnalyst(): bool  { return $this->role === 'analyst'; }
    public function isExpert(): bool   { return $this->role === 'expert'; }

    public function transactions()  { return $this->hasMany(Transaction::class, 'submitted_by'); }
    public function fraudCases()    { return $this->hasMany(FraudCase::class, 'assigned_to'); }
    public function auditLogs()     { return $this->hasMany(AuditLog::class); }
    public function inferenceRules(){ return $this->hasMany(InferenceRule::class, 'created_by'); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetLoan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_number',
        'asset_id',
        'user_id',
        'department_id',
        'loan_date',
        'expected_return_date',
        'actual_return_date',
        'purpose',
        'status',
        'approved_by',
        'approved_at',
        'handover_by',
        'return_verified_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'loan_date' => 'date',
            'expected_return_date' => 'date',
            'actual_return_date' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function borrower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function handoverBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handover_by');
    }

    public function returnVerifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'return_verified_by');
    }

    public function isOverdue(): bool
    {
        return $this->status === 'Dipinjam' && $this->expected_return_date->isPast();
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Diajukan' => 'badge-warning',
            'Disetujui' => 'badge-info',
            'Ditolak' => 'badge-danger',
            'Dipinjam' => 'badge-primary',
            'Dikembalikan' => 'badge-success',
            default => 'badge-secondary',
        };
    }
}

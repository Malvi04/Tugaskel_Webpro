<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class DisposalProposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'proposal_number',
        'asset_id',
        'proposed_by',
        'disposal_method',
        'estimated_residual_value',
        'repair_cost_estimate',
        'asset_value',
        'reason',
        'technician_recommendation',
        'status',
        'approved_by',
        'approved_at',
        'rejection_notes',
        'executed_at',
    ];

    protected function casts(): array
    {
        return [
            'estimated_residual_value' => 'decimal:2',
            'repair_cost_estimate' => 'decimal:2',
            'asset_value' => 'decimal:2',
            'approved_at' => 'datetime',
            'executed_at' => 'datetime',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function proposedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposed_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function approvals(): MorphMany
    {
        return $this->morphMany(Approval::class, 'approvable');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Diajukan' => 'badge-warning',
            'Disetujui' => 'badge-success',
            'Ditolak' => 'badge-danger',
            default => 'badge-secondary',
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MaintenanceTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'damage_report_id',
        'asset_id',
        'technician_id',
        'diagnosis',
        'action_taken',
        'status',
        'start_date',
        'end_date',
        'total_cost',
        'disposal_recommended',
        'disposal_reason',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'total_cost' => 'decimal:2',
            'disposal_recommended' => 'boolean',
        ];
    }

    public function damageReport(): BelongsTo
    {
        return $this->belongsTo(DamageReport::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function parts(): HasMany
    {
        return $this->hasMany(MaintenancePart::class);
    }

    public function outbound(): HasOne
    {
        return $this->hasOne(Outbound::class);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Dilaporkan' => 'badge-danger',
            'Diagnosa' => 'badge-info',
            'Dalam Perbaikan' => 'badge-warning',
            'Selesai' => 'badge-success',
            'Tidak Dapat Diperbaiki' => 'badge-dark',
            default => 'badge-secondary',
        };
    }

    public function getCostAttribute()
    {
        return $this->total_cost;
    }
}

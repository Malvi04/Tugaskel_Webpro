<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DamageReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_number',
        'asset_id',
        'reported_by',
        'report_date',
        'urgency',
        'description',
        'photo_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function reportedBy(): BelongsTo
    {
        return $this->reporter();
    }

    public function maintenanceTicket(): HasOne
    {
        return $this->hasOne(MaintenanceTicket::class);
    }

    public function getUrgencyBadgeClassAttribute(): string
    {
        return match ($this->urgency) {
            'Tinggi' => 'badge-danger',
            'Sedang' => 'badge-warning',
            'Rendah' => 'badge-info',
            default => 'badge-secondary',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Dilaporkan' => 'badge-danger',
            'Diproses' => 'badge-warning',
            'Selesai' => 'badge-success',
            default => 'badge-secondary',
        };
    }
}

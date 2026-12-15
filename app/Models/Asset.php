<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'asset_code',
        'name',
        'category_id',
        'brand_model',
        'serial_number',
        'acquisition_date',
        'acquisition_value',
        'location_id',
        'department_id',
        'user_id',
        'condition',
        'status',
        'photo_path',
        'qr_path',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'acquisition_date' => 'date',
            'acquisition_value' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function pic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(AssetLoan::class)->latest();
    }

    public function activeLoan()
    {
        return $this->hasOne(AssetLoan::class)->where('status', 'Dipinjam')->latestOfMany();
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(AssetTransfer::class)->latest();
    }

    public function damageReports(): HasMany
    {
        return $this->hasMany(DamageReport::class)->latest();
    }

    public function maintenanceTickets(): HasMany
    {
        return $this->hasMany(MaintenanceTicket::class)->latest();
    }

    public function disposalProposals(): HasMany
    {
        return $this->hasMany(DisposalProposal::class)->latest();
    }

    public function isAvailable(): bool
    {
        return $this->status === 'Tersedia';
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Tersedia' => 'badge-success',
            'Dipinjam' => 'badge-info',
            'Rusak', 'Rusak Berat' => 'badge-danger',
            'Dalam Perbaikan' => 'badge-warning',
            'Menunggu Disposal' => 'badge-secondary',
            'Disposed', 'Dihapuskan' => 'badge-dark',
            default => 'badge-light',
        };
    }

    public function getPurchasePriceAttribute()
    {
        return $this->acquisition_value;
    }

    public function getPurchaseDateAttribute()
    {
        return $this->acquisition_date;
    }

    public function getCurrentValueAttribute()
    {
        return $this->acquisition_value;
    }
}

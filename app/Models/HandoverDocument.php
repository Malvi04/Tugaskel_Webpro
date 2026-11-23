<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HandoverDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_number',
        'document_type',
        'reference_id',
        'handed_by',
        'received_by',
        'date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function handedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handed_by');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->document_type) {
            'loan' => 'Peminjaman Aset',
            'return' => 'Pengembalian Aset',
            'transfer' => 'Mutasi Aset',
            default => $this->document_type,
        };
    }
}

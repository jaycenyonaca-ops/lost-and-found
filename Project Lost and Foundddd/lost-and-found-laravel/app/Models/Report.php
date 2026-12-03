<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    public const STATUS_OPENED = 'OPENED';
    public const STATUS_RESOLVED = 'RESOLVED';

    public const TYPE_LOST = 'LOST';
    public const TYPE_FOUND = 'FOUND';

    protected $fillable = [
        'type', 'reporter_name', 'npm', 'whatsapp', 'photo_path',
        'description', 'location', 'occurred_at', 'status',
        'resolved_at', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'occurred_at' => 'date',
            'resolved_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ReportHistory::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === self::TYPE_LOST ? 'Barang Hilang' : 'Barang Ditemukan';
    }
}

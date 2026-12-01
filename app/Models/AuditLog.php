<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    // Append-only: the app can never edit or delete a log entry
    protected static function booted(): void
    {
        static::updating(fn () => false);
        static::deleting(fn () => false);
    }

    // [['field' => ..., 'old' => ..., 'new' => ...], ...] for display
    public function changes(): array
    {
        $old = $this->old_values ?? [];
        $new = $this->new_values ?? [];

        $fmt = fn ($v) => match (true) {
            $v === [] => '(none)',
            is_array($v) => implode(', ', $v),
            is_null($v) => '—',
            default => (string) $v,
        };

        return collect(array_unique(array_merge(array_keys($old), array_keys($new))))
            ->map(fn ($k) => [
                'field' => $k,
                'old'   => array_key_exists($k, $old) ? $fmt($old[$k]) : null,
                'new'   => array_key_exists($k, $new) ? $fmt($new[$k]) : null,
            ])->all();
    }
}
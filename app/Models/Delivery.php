<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = [
        'order_id', 'rider_id', 'scanned_payload', 'scanned_at',
        'signature_path', 'signed_at', 'status',
    ];

    protected $casts = [
        'scanned_payload' => 'array',
        'scanned_at'      => 'datetime',
        'signed_at'       => 'datetime',
    ];

    public function order() { return $this->belongsTo(Order::class); }
    public function rider() { return $this->belongsTo(User::class, 'rider_id'); }

    public function auditLabel(): string
    {
        return 'Delivery #' . $this->id . ' (' . ($this->order?->tracking_no ?? 'order ' . $this->order_id) . ')';
    }
}

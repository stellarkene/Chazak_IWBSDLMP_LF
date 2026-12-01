<?php

namespace App\Models;

use App\Models\Concerns\Auditable;


use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use Auditable;

    protected $fillable = [
        'tracking_no', 'product_name', 'product_code', 'receiver_name',
        'receiver_city', 'receiver_municipality', 'rider_id', 'created_by', 'status',
    ];

    public function auditLabel(): string
    {
        return $this->tracking_no;
    }

    public function rider()    { return $this->belongsTo(User::class, 'rider_id'); }
    public function delivery() { return $this->hasOne(Delivery::class); }

    // Content of the QR — city/municipality only, never the exact address
    public function qrPayload(): array
    {
        return [
            'ref'          => $this->tracking_no,
            'product_name' => $this->product_name,
            'product_code' => $this->product_code,
            'city'         => $this->receiver_city,
            'municipality' => $this->receiver_municipality,
        ];
    }
}

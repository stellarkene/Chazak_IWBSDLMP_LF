<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Order, Delivery};
use Illuminate\Http\Request;
use App\Support\Audit;


class RiderController extends Controller
{
    // Orders assigned to this rider only
    public function orders(Request $r)
    {
        return Order::where('rider_id', $r->user()->id)
            ->whereIn('status', ['assigned', 'in_transit'])
            ->get();
    }

    // Step 1: app sends the QR content + scan time
    public function scan(Request $r)
    {
        $d = $r->validate([
            'ref'          => 'required|string',
            'product_name' => 'required|string',
            'product_code' => 'required|string',
            'city'         => 'required|string',
            'municipality' => 'required|string',
            'scanned_at'   => 'required|date',
        ]);

        $order = Order::where('tracking_no', $d['ref'])->firstOrFail();

        abort_unless($order->rider_id === $r->user()->id, 403, 'Order is not assigned to you.');
        abort_unless($order->product_code === $d['product_code'], 422, 'QR does not match order.');

        $delivery = Delivery::firstOrCreate(
            ['order_id' => $order->id],
            [
                'rider_id'        => $r->user()->id,
                'scanned_payload' => $d,
                'scanned_at'      => $d['scanned_at'],
            ]
        );

        abort_if($delivery->status === 'signed', 409, 'Already delivered.');

        $order->update(['status' => 'in_transit']);

        Audit::log('scanned', $delivery, description: "Scanned {$order->tracking_no}", by: $r->user());

        return response()->json(['delivery_id' => $delivery->id], 201);
    }

    // Step 2: receiver signs on rider's phone → PNG upload
    public function sign(Request $r, Delivery $delivery)
    {
        abort_unless($delivery->rider_id === $r->user()->id, 403);
        abort_if($delivery->status === 'signed', 409, 'Already signed.');

        $r->validate(['signature' => 'required|file|mimes:png|max:1024']);

        $path = $r->file('signature')->store("signatures/{$delivery->id}", 'local');

        $delivery->update([
            'signature_path' => $path,
            'signed_at'      => now(),
            'status'         => 'signed',
        ]);
        $delivery->order->update(['status' => 'delivered']);
        Audit::log('signed', $delivery, description: 'Receiver signed for ' . $delivery->order->tracking_no, by: $r->user());

        return response()->json(['message' => 'Delivery completed.']);
    }

    public function logout(Request $r)
    {
        $r->user()->currentAccessToken()->delete();   // revoke only this phone's token

        return response()->json(['message' => 'Signed out.']);
    }
}

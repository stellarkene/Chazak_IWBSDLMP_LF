<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\{Order, User};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class OrderController extends Controller
{
    private function rules(): array
    {
        return [
            'product_name'          => 'required|string|max:150',
            'product_code'          => 'required|string|max:50',
            'receiver_name'         => 'required|string|max:150',
            'receiver_city'         => 'required|string|max:100',
            'receiver_municipality' => 'required|string|max:100',
        ];
    }

    public function index()
    {
        return view('manager.orders.index', [
            'orders' => Order::with('rider')->latest()->paginate(20),
            'riders' => User::role('rider')->get(),
        ]);
    }

    public function store(Request $r)
    {
        Order::create($r->validate($this->rules()) + [
            'tracking_no' => 'SHP-' . strtoupper(Str::random(8)),
            'created_by'  => $r->user()->id,
        ]);

        return back()->with('success', 'Order created.');
    }

    public function edit(Order $order)
    {
        abort_if($order->status === 'delivered', 403, 'Delivered orders cannot be edited.');

        return view('manager.orders.edit', compact('order'));
    }

    public function update(Request $r, Order $order)
    {
        abort_if($order->status === 'delivered', 403, 'Delivered orders cannot be edited.');

        $order->update($r->validate($this->rules()));

        return redirect()->route('manager.orders.index')
            ->with('success', 'Order updated. Reprint its QR if you changed the product or area.');
    }

    public function destroy(Order $order)
    {
        if ($order->delivery()->exists()) {
            return back()->withErrors('This order already has a delivery record and cannot be deleted.');
        }

        $order->delete();

        return back()->with('success', 'Order deleted.');
    }

    public function qr(Order $order)
    {
        $svg = QrCode::format('svg')
            ->size(300)
            ->errorCorrection('M')
            ->generate(json_encode($order->qrPayload()));

        return response($svg, 200, ['Content-Type' => 'image/svg+xml']);
    }

    public function assign(Request $r, Order $order)
    {
        $r->validate(['rider_id' => 'required|exists:users,id']);
        abort_unless(User::find($r->rider_id)->hasRole('rider'), 422, 'User is not a rider.');

        $order->update(['rider_id' => $r->rider_id, 'status' => 'assigned']);

        return back()->with('success', 'Rider assigned.');
    }
}
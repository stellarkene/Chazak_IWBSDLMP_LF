<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Support\Facades\Storage;

class DeliveryController extends Controller
{
    public function index()
    {
        return view('manager.deliveries.index', [
            'deliveries' => Delivery::with(['order', 'rider'])->latest()->paginate(20),
        ]);
    }

    // Signatures live on the private disk — only served through this permission-checked route
    public function signature(Delivery $delivery)
    {
        abort_unless($delivery->signature_path, 404);
        return Storage::disk('local')->response($delivery->signature_path);
    }
}

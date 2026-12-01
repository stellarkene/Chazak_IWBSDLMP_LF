<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\{Delivery, Order};
use App\Support\Audit;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    private function range(Request $r): array
    {
        $r->validate(['from' => 'nullable|date', 'to' => 'nullable|date|after_or_equal:from']);

        $from = Carbon::parse($r->input('from', now()->subDays(29)->toDateString()))->startOfDay();
        $to   = Carbon::parse($r->input('to', now()->toDateString()))->endOfDay();

        return [$from, $to];
    }

    public function index(Request $r)
    {
        [$from, $to] = $this->range($r);
        $orders = fn () => Order::whereBetween('created_at', [$from, $to]);

        $total    = $orders()->count();
        $byStatus = $orders()->selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');

        $statuses     = ['pending', 'assigned', 'in_transit', 'delivered'];
        $statusCounts = collect($statuses)->mapWithKeys(fn ($s) => [$s => (int) ($byStatus[$s] ?? 0)])->all();
        $statusLabels = array_map(fn ($s) => ucfirst(str_replace('_', ' ', $s)), $statuses);

        $perDay = $orders()->selectRaw('DATE(created_at) as d, COUNT(*) as c')->groupBy('d')->pluck('c', 'd');
        $days   = collect(CarbonPeriod::create($from->copy()->startOfDay(), $to->copy()->startOfDay()))
            ->mapWithKeys(fn ($d) => [$d->toDateString() => (int) ($perDay[$d->toDateString()] ?? 0)]);

        $areas = $orders()
            ->selectRaw('receiver_municipality, receiver_city, COUNT(*) as c')
            ->groupBy('receiver_municipality', 'receiver_city')
            ->orderByDesc('c')->limit(10)->get();

        $riders = Delivery::join('users', 'users.id', '=', 'deliveries.rider_id')
            ->whereBetween('deliveries.created_at', [$from, $to])
            ->selectRaw("users.name, COUNT(*) as scanned, SUM(deliveries.status = 'signed') as signed,
                         AVG(TIMESTAMPDIFF(MINUTE, deliveries.scanned_at, deliveries.signed_at)) as avg_minutes")
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('signed')->get();

        $avgLead = Delivery::join('orders', 'orders.id', '=', 'deliveries.order_id')
            ->whereNotNull('deliveries.signed_at')
            ->whereBetween('orders.created_at', [$from, $to])
            ->avg(DB::raw('TIMESTAMPDIFF(MINUTE, orders.created_at, deliveries.signed_at)'));

        $overdue = Order::whereIn('status', ['assigned', 'in_transit'])
            ->where('created_at', '<', now()->subDays(3))->count();

        return view('manager.reports.index', [
            'from' => $from, 'to' => $to, 'total' => $total,
            'delivered' => $statusCounts['delivered'],
            'inProgress' => $statusCounts['assigned'] + $statusCounts['in_transit'],
            'statusCounts' => $statusCounts, 'statusLabels' => $statusLabels,
            'days' => $days, 'areas' => $areas, 'riders' => $riders,
            'avgLead' => $avgLead, 'overdue' => $overdue,
        ]);
    }

    public function export(Request $r, string $type)
    {
        abort_unless(in_array($type, ['orders', 'deliveries']), 404);
        [$from, $to] = $this->range($r);

        Audit::log('exported', description: ucfirst($type) . ' CSV, ' . $from->toDateString() . ' to ' . $to->toDateString());

        $filename = "{$type}_{$from->toDateString()}_{$to->toDateString()}.csv";

        return response()->streamDownload(function () use ($type, $from, $to) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");   // UTF-8 BOM so Excel reads accents correctly
            $put = fn (array $row) => fputcsv($out, array_map([$this, 'csvSafe'], $row), ',', '"', '');

            if ($type === 'orders') {
                $put(['Tracking no', 'Product', 'Product code', 'Receiver', 'City', 'Municipality', 'Status', 'Rider', 'Created at']);

                Order::with('rider')->whereBetween('created_at', [$from, $to])
                    ->chunkById(500, function ($rows) use ($put) {
                        foreach ($rows as $o) {
                            $put([$o->tracking_no, $o->product_name, $o->product_code, $o->receiver_name,
                                  $o->receiver_city, $o->receiver_municipality, $o->status,
                                  $o->rider?->name, $o->created_at->format('Y-m-d H:i')]);
                        }
                    });
            } else {
                $put(['Tracking no', 'Product', 'Rider', 'Scanned at', 'Signed at', 'Status', 'Minutes scan to signature']);

                Delivery::with(['order', 'rider'])->whereBetween('created_at', [$from, $to])
                    ->chunkById(500, function ($rows) use ($put) {
                        foreach ($rows as $d) {
                            $put([$d->order->tracking_no, $d->order->product_name, $d->rider->name,
                                  $d->scanned_at->format('Y-m-d H:i'), $d->signed_at?->format('Y-m-d H:i'),
                                  $d->status, $d->signed_at ? $d->scanned_at->diffInMinutes($d->signed_at) : null]);
                        }
                    });
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    // Stops spreadsheet formula injection (cells starting with = + - @)
    private function csvSafe($v)
    {
        return is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
    }
}
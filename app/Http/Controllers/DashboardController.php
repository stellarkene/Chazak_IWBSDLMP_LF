<?php

namespace App\Http\Controllers;

use App\Models\{Delivery, Order};
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class DashboardController extends Controller
{
    // Where accounts without dashboard access land after login (first page they may open)
    private const LANDING = [
        'orders.view'     => 'manager.orders.index',
        'deliveries.view' => 'manager.deliveries.index',
        'reports.view'    => 'manager.reports.index',
        'users.manage'    => 'admin.users.index',
        'roles.manage'    => 'admin.roles.index',
        'audit.view'      => 'admin.audit.index',
    ];

    public function __invoke(Request $r)
    {
        $u = $r->user();

        if (! $u->can('dashboard.view')) {
            foreach (self::LANDING as $permission => $route) {
                if ($u->can($permission) && Route::has($route)) {
                    return redirect()->route($route);
                }
            }

            abort(403, 'No access has been assigned to this account.');
        }

        $weekStart  = now()->subDays(6)->startOfDay();
        $monthStart = now()->subDays(29)->startOfDay();

        // Orders per day, last 7 days
        $perDay = Order::where('created_at', '>=', $weekStart)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')->groupBy('d')->pluck('c', 'd');

        $week = collect(CarbonPeriod::create($weekStart, now()->startOfDay()))
            ->mapWithKeys(fn ($d) => [$d->format('D j') => (int) ($perDay[$d->toDateString()] ?? 0)]);

        // Orders by status, last 30 days
        $byStatus     = Order::where('created_at', '>=', $monthStart)
            ->selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');
        $statuses     = ['pending', 'assigned', 'in_transit', 'delivered'];
        $statusCounts = array_map(fn ($s) => (int) ($byStatus[$s] ?? 0), $statuses);
        $statusLabels = array_map(fn ($s) => ucfirst(str_replace('_', ' ', $s)), $statuses);

        // Top riders by completed deliveries, last 30 days
        $topRiders = Delivery::join('users', 'users.id', '=', 'deliveries.rider_id')
            ->where('deliveries.status', 'signed')
            ->where('deliveries.signed_at', '>=', $monthStart)
            ->selectRaw('users.name, COUNT(*) as c')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('c')->limit(5)->get();

        return view('dashboard', [
            'ordersToday'    => Order::whereDate('created_at', today())->count(),
            'waiting'        => Order::where('status', 'pending')->count(),
            'onTheRoad'      => Order::whereIn('status', ['assigned', 'in_transit'])->count(),
            'deliveredToday' => Delivery::whereDate('signed_at', today())->count(),
            'overdue'        => Order::whereIn('status', ['assigned', 'in_transit'])
                                    ->where('created_at', '<', now()->subDays(3))->count(),
            'week'           => $week,
            'statusCounts'   => $statusCounts,
            'statusLabels'   => $statusLabels,
            'statusTotal'    => array_sum($statusCounts),
            'topRiders'      => $topRiders,
            'recent'         => Order::with('rider')->latest()->limit(5)->get(),
        ]);
    }
}
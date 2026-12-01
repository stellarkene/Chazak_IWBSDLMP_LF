<?php

namespace Database\Seeders;

use App\Models\{Delivery, Order, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::role('manager')->first();
        $riders  = User::role('rider')->get();

        if (! $manager || $riders->isEmpty()) {
            $this->command->error('Create a manager and a rider account first.');
            return;
        }

        $areas = [
            ['Taguig', 'Fort Bonifacio'], ['Taguig', 'Western Bicutan'], ['Pasig', 'Kapitolyo'],
            ['Makati', 'Poblacion'], ['Quezon City', 'Diliman'], ['Manila', 'Sampaloc'],
        ];
        $products = [
            ['Wireless Mouse', 'WM-100'], ['USB-C Hub', 'UH-220'], ['Desk Lamp', 'DL-310'],
            ['Phone Case', 'PC-450'], ['Keyboard', 'KB-520'],
        ];
        $statuses = ['pending', 'assigned', 'in_transit', 'delivered', 'delivered', 'delivered'];

        // withoutEvents: don't fill the audit log with 60 fake "created" entries
        Order::withoutEvents(function () use ($manager, $riders, $areas, $products, $statuses) {
            foreach (range(1, 60) as $i) {
                $created = now()->subDays(random_int(1, 29))->setTime(random_int(8, 17), random_int(0, 59));
                [$city, $muni]   = $areas[array_rand($areas)];
                [$pname, $pcode] = $products[array_rand($products)];
                $status = $statuses[array_rand($statuses)];
                $rider  = $status === 'pending' ? null : $riders->random();

                $order = Order::forceCreate([
                    'tracking_no'           => 'SHP-' . strtoupper(Str::random(8)),
                    'product_name'          => $pname,
                    'product_code'          => $pcode,
                    'receiver_name'         => fake()->name(),
                    'receiver_city'         => $city,
                    'receiver_municipality' => $muni,
                    'rider_id'              => $rider?->id,
                    'created_by'            => $manager->id,
                    'status'                => $status,
                    'created_at'            => $created,
                    'updated_at'            => $created,
                ]);

                if (in_array($status, ['in_transit', 'delivered'])) {
                    $scanned = $created->copy()->addHours(random_int(2, 8));
                    $signed  = $status === 'delivered' ? $scanned->copy()->addMinutes(random_int(10, 120)) : null;

                    Delivery::forceCreate([
                        'order_id'        => $order->id,
                        'rider_id'        => $rider->id,
                        'scanned_payload' => ['ref' => $order->tracking_no],
                        'scanned_at'      => $scanned,
                        'signed_at'       => $signed,
                        'status'          => $signed ? 'signed' : 'scanned',
                        'created_at'      => $scanned,
                        'updated_at'      => $signed ?? $scanned,
                    ]);
                }
            }
        });
    }
}
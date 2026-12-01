<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call(RolePermissionSeeder::class);

        User::factory()->create(['name' => 'Admin',   'email' => 'admin@test.com',   'password' => bcrypt('password')])->assignRole('admin');
        User::factory()->create(['name' => 'Manager', 'email' => 'manager@test.com', 'password' => bcrypt('password')])->assignRole('manager');
        User::factory()->create(['name' => 'Rider 1', 'email' => 'rider@test.com',   'password' => bcrypt('password')])->assignRole('rider');
    }
}

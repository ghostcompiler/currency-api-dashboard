<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'ghostcompiler.s@gmail.com',
            'password' => Hash::make('password'),
        ]);

        // Run the currency sync command to seed all rates and flag metadata
        $this->command->call('app:sync-currencies');
    }
}

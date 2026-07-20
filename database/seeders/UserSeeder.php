<?php

namespace Database\Seeders;

use App\Models\Geocache;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => env('DEMO_EMAIL')],
            [
                'name' => env('DEMO_NAME'),
                'password' => Hash::make(env('DEMO_PASSWORD')),
                ]
        );

        $user->geocaches()->updateOrCreate(
            ['name' => 'Demo cache'],
            [
                'gc_number' => "GC12345",
                'latitude' => 50.3,
                'longitude' => 4.3,
                'radius_meters' => 0,
                'max_attempts' => 3,
                'cooldown_minutes' => 5,
            ]
        );
    }
}

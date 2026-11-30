<?php

namespace Database\Seeders;

use App\Models\Chirp;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ChirpSeeder extends Seeder
{
    public function run(): void
    {
        $chirps = [
            'Just setting up my Chirper account!',
            'Learning Laravel is actually fun.',
            'Building something new today!',
            'Excited to share my thoughts here.',
            'Hello, Chirper!',
        ];

        if (User::count() < 3) {
            User::create([
                'name' => 'Jane Doe',
                'email' => 'jane@example.com',
                'password' => Hash::make('password'),
            ]);

            User::create([
                'name' => 'John Smith',
                'email' => 'john@example.com',
                'password' => Hash::make('password'),
            ]);

            User::create([
                'name' => 'Alice Johnson',
                'email' => 'alice@example.com',
                'password' => Hash::make('password'),
            ]);
        }

        foreach ($chirps as $message) {
            Chirp::create([
                'user_id' => User::inRandomOrder()->first()->id,
                'message' => $message,
            ]);
        }
    }
}
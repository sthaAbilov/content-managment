<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Single-user mode: seed the owner account from .env credentials.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => env('OWNER_EMAIL', 'owner@example.com')],
            [
                'name' => 'Owner',
                'password' => Hash::make(env('OWNER_PASSWORD', 'password')),
                'email_verified_at' => now(),
            ],
        );
    }
}

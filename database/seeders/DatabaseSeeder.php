<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserQuota;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin WhatsPrime',
            'email' => 'admin@whatsprime.local',
        ]);

        UserQuota::factory()->create([
            'user_id' => $admin->id,
        ]);

        $client = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        UserQuota::factory()->create([
            'user_id' => $client->id,
        ]);
    }
}

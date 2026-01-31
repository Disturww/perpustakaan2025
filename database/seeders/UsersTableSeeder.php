<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // contoh seeding
        \App\Models\User::factory()->count(10)->create();
    }
}

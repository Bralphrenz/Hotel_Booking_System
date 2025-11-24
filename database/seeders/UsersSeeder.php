<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Create a few customers for testing
        User::factory()->count(8)->create([
            'role' => User::ROLE_CUSTOMER,
        ]);
    }
}

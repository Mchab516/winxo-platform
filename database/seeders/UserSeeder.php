<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'mchab@winxo.com'],
            [
                'name' => 'Mohammed Chab',
                'password' => bcrypt('123456'),
                'email_verified_at' => now(),
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateDummyUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Putu Saka',
                'email' => 'putusaka@gmail.com',
                'password' => Hash::make('password')
            ],
            [
                'name' => 'Budi Santooso',
                'email' => 'budisantoso@gmail.com',
                'password' => Hash::make('password')
            ],
        ];

        User::query()->insert($users);
        $this->command->info('Dummy users created successfully.');

    }
}

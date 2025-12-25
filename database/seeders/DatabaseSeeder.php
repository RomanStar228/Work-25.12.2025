<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Исправлено: created -> firstOrCreate (или create, если хотите перезаписывать)
        Status::firstOrCreate(['title' => 'новая']);
        Status::firstOrCreate(['title' => 'в процессе']);
        Status::firstOrCreate(['title' => 'завершена']);
        Status::firstOrCreate(['title' => 'отменена']);

        User::firstOrCreate(
            [
                'email' => 'admin@example.com',
            ],
            [
                'firstname' => 'Admin',
                'middlename' => 'Admin',
                'lastname' => 'Admin',
                'login' => 'administrator',
                'password' => Hash::make('administrator'),
                'tel' => '+79999999999',
                'role' => 'admin',
            ]);
    }
}
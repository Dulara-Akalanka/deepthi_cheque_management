<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BankDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create demo user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create sample banks
        BankDetail::create([
            'bank_name' => 'State Bank of India',
            'status' => 'active',
        ]);

        BankDetail::create([
            'bank_name' => 'ICICI Bank',
            'status' => 'active',
        ]);

        BankDetail::create([
            'bank_name' => 'HDFC Bank',
            'status' => 'active',
        ]);
    }
}


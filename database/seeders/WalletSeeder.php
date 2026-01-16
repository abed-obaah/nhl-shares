<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;

class WalletSeeder extends Seeder
{
    public function run(): void
    {
        // Create wallets for all existing users
        $users = User::all();
        
        foreach ($users as $user) {
            Wallet::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'balance' => rand(1000, 100000) / 100, // Random balance between $10 and $1000
                    'available_balance' => rand(800, 80000) / 100,
                    'escrow_balance' => rand(200, 20000) / 100,
                    'currency' => 'USD',
                    'status' => 'active'
                ]
            );
        }
    }
}
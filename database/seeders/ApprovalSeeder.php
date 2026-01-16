<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Approval;
use App\Models\User;

class ApprovalSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::limit(10)->get();
        
        foreach ($users as $user) {
            // Create user verification requests
            if (rand(0, 1)) {
                Approval::create([
                    'user_id' => $user->id,
                    'type' => 'user_verification',
                    'status' => 'pending',
                    'details' => [
                        'documents' => ['id_card', 'proof_of_address'],
                        'submitted_at' => now()->subHours(rand(1, 48))
                    ]
                ]);
            }
            
            // Create share transfer requests
            if (rand(0, 1)) {
                Approval::create([
                    'user_id' => $user->id,
                    'type' => 'share_transfer',
                    'status' => 'pending',
                    'details' => [
                        'share_id' => 'SH-' . rand(1000, 9999),
                        'share_value' => rand(1000, 10000),
                        'to_user_id' => User::where('id', '!=', $user->id)->inRandomOrder()->first()->id,
                        'transfer_date' => now()->subDays(rand(1, 7))
                    ]
                ]);
            }
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Share;
use App\Models\Transaction;
use App\Models\Report;
use App\Models\Team;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FixedReportsSeeder extends Seeder
{
    public function run()
    {
        // Create admin user with role
        $adminData = [
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ];

        // Check if role column exists and add it
        $admin = User::firstOrNew(['email' => 'admin@example.com']);
        $admin->fill($adminData);
        
        // Try to set role if column exists
        try {
            $admin->role = 'admin';
        } catch (\Exception $e) {
            // Column doesn't exist or can't be set
        }
        
        $admin->save();

        // Create regular users
        for ($i = 1; $i <= 10; $i++) {
            $userData = [
                'name' => "User {$i}",
                'email' => "user{$i}@example.com",
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ];

            $user = User::firstOrNew(['email' => "user{$i}@example.com"]);
            $user->fill($userData);
            
            // Try to set role if column exists
            try {
                $user->role = 'user';
            } catch (\Exception $e) {
                // Column doesn't exist
            }
            
            $user->save();
        }

        // Create teams
        $teams = [
            ['code' => 'TOR', 'name' => 'Toronto Maple Leafs', 'city' => 'Toronto'],
            ['code' => 'MTL', 'name' => 'Montreal Canadiens', 'city' => 'Montreal'],
            ['code' => 'VAN', 'name' => 'Vancouver Canucks', 'city' => 'Vancouver'],
            ['code' => 'CGY', 'name' => 'Calgary Flames', 'city' => 'Calgary'],
            ['code' => 'EDM', 'name' => 'Edmonton Oilers', 'city' => 'Edmonton'],
            ['code' => 'OTT', 'name' => 'Ottawa Senators', 'city' => 'Ottawa'],
            ['code' => 'WPG', 'name' => 'Winnipeg Jets', 'city' => 'Winnipeg'],
        ];

        foreach ($teams as $teamData) {
            Team::firstOrCreate(
                ['code' => $teamData['code']],
                [
                    'name' => $teamData['name'],
                    'city' => $teamData['city'],
                    'current_value' => rand(1000000, 5000000),
                    'total_shares' => rand(100, 1000),
                ]
            );
        }

        // Create shares
        $users = User::where('email', '!=', 'admin@example.com')->get();
        $teams = Team::all();
        
        if ($users->count() > 0 && $teams->count() > 0) {
            $shareCounter = 1;
            foreach ($teams as $team) {
                for ($i = 0; $i < 12; $i++) {
                    $user = $users->random();
                    
                    $shareId = 'SH-' . date('Y') . '-' . str_pad($shareCounter++, 4, '0', STR_PAD_LEFT);
                    
                    Share::firstOrCreate(
                        ['share_id' => $shareId],
                        [
                            'team_code' => $team->code,
                            'team_name' => $team->name,
                            'user_id' => $user->id,
                            'value' => rand(1000, 5000),
                            'status' => 'active',
                            'purchase_date' => now()->subDays(rand(1, 365)),
                            'expiration_date' => now()->addYears(rand(1, 5)),
                        ]
                    );
                }
            }
        }

        // Create transactions if table exists
        if (\Schema::hasTable('transactions')) {
            $users = User::all();
            
            foreach ($users as $user) {
                for ($i = 0; $i < 6; $i++) {
                    $types = ['deposit', 'withdrawal', 'fee', 'dividend'];
                    $type = $types[array_rand($types)];
                    
                    Transaction::create([
                        'user_id' => $user->id,
                        'type' => $type,
                        'amount' => rand(500, 5000),
                        'description' => ucfirst($type) . ' for ' . $user->name,
                        'status' => 'completed',
                        'details' => ['reference' => 'TX-' . Str::random(8)],
                        'processed_at' => now()->subDays(rand(1, 60)),
                    ]);
                }
            }
        }

        // Create demo reports
        $reports = [
            [
                'name' => 'Monthly Financial Summary',
                'type' => 'financial',
                'format' => 'pdf',
                'status' => 'completed',
            ],
            [
                'name' => 'User Growth Analysis',
                'type' => 'user_activity',
                'format' => 'excel',
                'status' => 'completed',
            ],
            [
                'name' => 'Share Distribution Report',
                'type' => 'shares',
                'format' => 'csv',
                'status' => 'completed',
            ],
            [
                'name' => 'Transaction Volume Report',
                'type' => 'transactions',
                'format' => 'pdf',
                'status' => 'processing',
            ],
            [
                'name' => 'Team Performance Overview',
                'type' => 'team_performance',
                'format' => 'excel',
                'status' => 'completed',
            ],
        ];

        foreach ($reports as $index => $reportData) {
            Report::create([
                'name' => $reportData['name'],
                'type' => $reportData['type'],
                'format' => $reportData['format'],
                'parameters' => [
                    'start_date' => now()->subDays(30 + $index)->format('Y-m-d'),
                    'end_date' => now()->subDays($index)->format('Y-m-d'),
                ],
                'status' => $reportData['status'],
                'file_path' => 'reports/' . Str::slug($reportData['name']) . '.' . $reportData['format'],
                'user_id' => $admin->id,
                'generated_at' => $reportData['status'] === 'completed' ? now()->subDays($index) : null,
            ]);
        }

        $this->command->info('✅ Reports demo data seeded successfully!');
        $this->command->info('👤 Admin login: admin@example.com');
        $this->command->info('🔑 Password: password');
    }
}
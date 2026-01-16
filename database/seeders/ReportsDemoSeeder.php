<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Share;
use App\Models\Transaction;
use App\Models\Report;
use App\Models\Team;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ReportsDemoSeeder extends Seeder
{
    public function run()
    {
        // Create or get admin user
        // Check if 'role' column exists instead of 'is_admin'
        $adminData = [
            'email' => 'admin@example.com',
            'name' => 'Admin User',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'updated_at' => now(),
            'created_at' => now(),
        ];

        // Add role if the column exists
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            $adminData
        );

        // If the user was just created, check if we need to set admin permissions
        if ($admin->wasRecentlyCreated) {
            // Try to set as admin using available method
            if (Schema::hasColumn('users', 'role')) {
                $admin->role = 'admin';
                $admin->save();
            } elseif (Schema::hasColumn('users', 'is_admin')) {
                $admin->is_admin = true;
                $admin->save();
            }
        }

        // Create regular users if they don't exist
        for ($i = 1; $i <= 10; $i++) {
            $user = User::firstOrCreate(
                ['email' => "user{$i}@example.com"],
                [
                    'name' => "User {$i}",
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            
            // Set regular user role if column exists
            if ($user->wasRecentlyCreated && Schema::hasColumn('users', 'role')) {
                $user->role = 'user';
                $user->save();
            }
        }

        // Create teams if the teams table exists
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

        // Create shares according to your Share model structure
        $users = User::where('email', '!=', 'admin@example.com')->get();
        $teams = Team::all();
        
        if ($users->count() > 0 && $teams->count() > 0) {
            foreach ($teams as $team) {
                for ($i = 0; $i < 10; $i++) { // Reduced number for faster seeding
                    $user = $users->random();
                    
                    // Generate share ID
                    $year = date('Y');
                    $shareId = "SH-{$year}-" . str_pad($team->id * 100 + $i + 1, 4, '0', STR_PAD_LEFT);
                    
                    Share::create([
                        'share_id' => $shareId,
                        'team_code' => $team->code,
                        'team_name' => $team->name,
                        'user_id' => $user->id,
                        'value' => rand(1000, 5000),
                        'status' => 'active',
                        'purchase_date' => now()->subDays(rand(1, 365)),
                        'expiration_date' => now()->addYears(rand(1, 5)),
                        'metadata' => [
                            'team_id' => $team->id,
                            'original_purchase_price' => rand(800, 1200),
                            'dividend_rate' => rand(2, 8) . '%',
                        ],
                    ]);
                }
            }
        }

        // Create demo transactions if Transaction model exists
        if (class_exists('App\Models\Transaction')) {
            $users = User::all();
            $transactionTypes = ['deposit', 'withdrawal', 'purchase', 'fee', 'dividend'];
            
            foreach ($users as $user) {
                for ($i = 0; $i < 5; $i++) {
                    Transaction::create([
                        'user_id' => $user->id,
                        'type' => $transactionTypes[array_rand($transactionTypes)],
                        'amount' => rand(100, 10000),
                        'description' => 'Transaction ' . ($i + 1) . ' for ' . $user->name,
                        'status' => 'completed',
                        'details' => [
                            'reference' => 'REF-' . strtoupper(Str::random(8)),
                            'method' => ['bank_transfer', 'credit_card', 'crypto'][rand(0, 2)],
                        ],
                        'processed_at' => now()->subDays(rand(1, 30)),
                    ]);
                }
            }
        }

        // Create demo reports
        $reportTypes = ['user_activity', 'transactions', 'shares', 'financial', 'team_performance'];
        $formats = ['pdf', 'excel', 'csv'];
        
        for ($i = 1; $i <= 5; $i++) {
            $type = $reportTypes[array_rand($reportTypes)];
            $format = $formats[array_rand($formats)];
            
            Report::create([
                'name' => ucfirst(str_replace('_', ' ', $type)) . ' Report - ' . now()->subDays($i)->format('M d, Y'),
                'type' => $type,
                'format' => $format,
                'parameters' => [
                    'start_date' => now()->subDays(30 + $i)->format('Y-m-d'),
                    'end_date' => now()->subDays($i)->format('Y-m-d'),
                    'sections' => ['summary', 'charts', 'tables'],
                ],
                'status' => 'completed',
                'file_path' => 'reports/demo-report-' . $i . '.' . $format,
                'user_id' => $admin->id,
                'generated_at' => now()->subDays($i),
            ]);
        }

        $this->command->info('Reports demo data seeded successfully!');
        $this->command->info('Admin login: admin@example.com / password');
        $this->command->info('Regular user login: user1@example.com / password');
    }
}
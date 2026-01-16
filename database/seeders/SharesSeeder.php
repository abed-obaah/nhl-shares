<?php

namespace Database\Seeders;

use App\Models\Share;
use App\Models\User;
use Illuminate\Database\Seeder;

class SharesSeeder extends Seeder
{
    public function run(): void
    {
        $teams = [
            ['TOR', 'Toronto Maple Leafs'],
            ['MTL', 'Montreal Canadiens'],
            ['VAN', 'Vancouver Canucks'],
            ['CGY', 'Calgary Flames'],
            ['EDM', 'Edmonton Oilers'],
            ['OTT', 'Ottawa Senators'],
            ['WPG', 'Winnipeg Jets'],
        ];
        
        $users = User::limit(5)->get();
        $statuses = ['active', 'pending', 'frozen'];
        
        for ($i = 1; $i <= 100; $i++) {
            $team = $teams[array_rand($teams)];
            $user = $users->random();
            $status = $statuses[array_rand($statuses)];
            $value = rand(1000, 5000);
            
            Share::create([
                'share_id' => "SH-" . date('Y') . "-" . str_pad($i, 4, '0', STR_PAD_LEFT),
                'team_code' => $team[0],
                'team_name' => $team[1],
                'user_id' => $user->id,
                'value' => $value,
                'status' => $status,
                'purchase_date' => now()->subDays(rand(1, 365)),
                'notes' => rand(0, 1) ? 'Sample share #' . $i : null,
            ]);
        }
    }
}
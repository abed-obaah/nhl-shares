<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;
use App\Models\Share;
use App\Models\User;

class TeamsSeeder extends Seeder
{
    public function run()
    {
        // Create teams
        $teams = [
            ['name' => 'Toronto Maple Leafs', 'code' => 'TOR', 'city' => 'Toronto'],
            ['name' => 'Montreal Canadiens', 'code' => 'MTL', 'city' => 'Montreal'],
            ['name' => 'Vancouver Canucks', 'code' => 'VAN', 'city' => 'Vancouver'],
            ['name' => 'Calgary Flames', 'code' => 'CGY', 'city' => 'Calgary'],
            ['name' => 'Edmonton Oilers', 'code' => 'EDM', 'city' => 'Edmonton'],
            ['name' => 'Ottawa Senators', 'code' => 'OTT', 'city' => 'Ottawa'],
            ['name' => 'Winnipeg Jets', 'code' => 'WPG', 'city' => 'Winnipeg'],
            ['name' => 'Boston Bruins', 'code' => 'BOS', 'city' => 'Boston'],
            ['name' => 'New York Rangers', 'code' => 'NYR', 'city' => 'New York'],
            ['name' => 'Chicago Blackhawks', 'code' => 'CHI', 'city' => 'Chicago'],
        ];

        foreach ($teams as $team) {
            Team::create([
                'name' => $team['name'],
                'code' => $team['code'],
                'city' => $team['city'],
                'current_value' => rand(1000000, 5000000),
                'total_shares' => rand(100, 1000),
            ]);
        }

        // Create some shares for each team
        $teams = Team::all();
        $users = User::all();

        if ($users->count() > 0) {
            foreach ($teams as $team) {
                for ($i = 0; $i < 50; $i++) {
                    $user = $users->random();
                    Share::create([
                        'team_id' => $team->id,
                        'user_id' => $user->id,
                        'share_number' => 'SHARE-' . $team->code . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                        'purchase_price' => rand(1000, 5000),
                        'current_value' => rand(1200, 6000),
                        'status' => 'active',
                        'purchased_at' => now()->subDays(rand(1, 365)),
                    ]);
                }
            }
        }
    }
}
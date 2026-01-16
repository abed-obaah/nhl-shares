<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ValueTrackerController extends Controller
{
    /**
     * Display the value tracker page.
     */
    public function index()
    {
        // 1. Fetch all teams
        $teams = \App\Models\Team::all();

        // 2. Calculate Market Overview
        $totalMarketCap = $teams->sum('current_value');
        $activeAssets = $teams->count();
        $totalVolume24h = 214140000; // Mocked for now or sum of transactions
        
        // 3. Rankings
        $topPerformers = $teams->sortByDesc('growth_30d')->take(5);
        $worstPerformers = $teams->sortBy('growth_30d')->take(5);
        
        // 4. Calculate Market Sentiment (simple logic based on growth)
        $growingAssets = $teams->where('growth_30d', '>', 0)->count();
        $sentimentDetails = [
            'percentage' => $activeAssets > 0 ? ($growingAssets / $activeAssets) * 100 : 0,
            'status' => ($growingAssets / ($activeAssets ?: 1) > 0.5) ? 'Bullish' : 'Bearish'
        ];

        // 5. User's Portfolio Teams with Shares
        $userPortfolio = collect([]);
        if (auth()->check()) {
            $userPortfolio = auth()->user()->shares()
                ->whereIn('status', ['active', 'pending_sale'])
                ->with('team')
                ->get()
                ->groupBy('team_code')
                ->map(function ($shares) {
                    $team = $shares->first()->team;
                    return (object) [
                        'team' => $team,
                        'shares' => $shares,
                        'total_shares' => $shares->count(),
                        'current_value' => $team->current_value ?? 0,
                        'avg_share_value' => $team->avg_share_value ?? 0,
                        'growth_30d' => $team->growth_30d ?? 0,
                    ];
                })
                ->values();
        }

        return view('value-tracker.index', compact(
            'totalMarketCap',
            'activeAssets',
            'teams',
            'topPerformers',
            'sentimentDetails',
            'userPortfolio'
        ));
    }
}
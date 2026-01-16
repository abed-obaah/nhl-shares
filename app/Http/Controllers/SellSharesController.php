<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SellSharesController extends Controller
{
    /**
     * Display the sell shares page.
     */
    public function index()
    {
        $user = auth()->user();
        $shares = \App\Models\Share::where('user_id', $user->id)->get();
        
        // Group shares for display
        $groupedShares = $shares->groupBy('team_code')->map(function ($group) {
            return [
                'id' => $group->first()->id, // Use ID of first share as reference
                'team_code' => $group->first()->team_code,
                'team_name' => $group->first()->team_name,
                'current_price' => $group->first()->value, // Simplified: using purchased value as current value for now
                'avg_price' => $group->avg('value'),
                'quantity' => $group->count(),
                'total_value' => $group->sum('value'),
                'shares_ids' => $group->pluck('id')->toArray(),
            ];
        });

        // Portfolio Stats
        $portfolioValue = $shares->sum('value');
        $totalInvested = $shares->sum('value'); // Simplified P/L calculation
        $portfolioChange = 0; // Placeholder for live price diff
        
        // Recent Sales Activity
        $recentSales = \App\Models\Activity::where('user_id', $user->id)
            ->where('type', 'sell')
            ->latest()
            ->take(5)
            ->get();

        return view('sell-shares.index', compact('groupedShares', 'portfolioValue', 'recentSales'));
    }

    public function sell(Request $request)
    {
        $request->validate([
            'team_code' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

        $user = auth()->user();
        
        // Find shares eligible for sale
        $sharesToSell = \App\Models\Share::where('user_id', $user->id)
            ->where('team_code', $request->team_code)
            ->where('status', 'active')
            ->take($request->quantity)
            ->get();

        if ($sharesToSell->count() < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient shares available to sell.',
            ], 400);
        }

        $totalValue = $sharesToSell->sum('value');
        $teamName = $sharesToSell->first()->team_name;

        try {
            \DB::beginTransaction();

            // 1. Mark shares as pending sale (frozen)
            foreach ($sharesToSell as $share) {
                $share->update(['status' => 'pending_sale']);
            }

            // 2. Create Approval Request (Share Sale)
            \App\Models\Approval::create([
                'user_id' => $user->id,
                'type' => 'share_sale',
                'details' => [
                    'team_code' => $sharesToSell->first()->team_code,
                    'team_name' => $teamName,
                    'quantity' => $request->quantity,
                    'total_value' => $totalValue,
                    'share_ids' => $sharesToSell->pluck('id')->toArray(),
                    'fee' => $totalValue * 0.02,
                    'net_amount' => $totalValue * 0.98,
                ],
                'status' => 'pending',
            ]);

            // 3. Log Activity
            \App\Models\Activity::create([
                'user_id' => $user->id,
                'type' => 'sell',
                'action' => 'Sold Share Request',
                'description' => "Requested to sell {$request->quantity} shares of {$teamName}",
                'icon' => 'log-out',
                'color' => 'red',
                'amount_display' => '+' . number_format($totalValue * 0.98, 2),
            ]);
            
            // 4. Send Notification
            $user->notify(new \App\Notifications\DatabaseNotification(
                'Sale Request Submitted',
                "Your request to sell {$request->quantity} {$teamName} shares has been submitted for approval.",
                'log-out',
                '/sell-shares'
            ));

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sale request submitted successfully.',
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Sale failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}
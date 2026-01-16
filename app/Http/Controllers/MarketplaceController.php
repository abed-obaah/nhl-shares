<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    /**
     * Display the marketplace page.
     */
    public function index()
    {
        $minTrade = (float) setting('commission_min_trade', 1.00);
        
        // Fetch available shares (user_id is NULL)
        // Including 'active' and 'pending' to show more inventory as requested
        $shares = \App\Models\Share::whereNull('user_id')
            ->whereIn('status', ['active', 'pending'])
            ->orderBy('status', 'asc') // Active first (a) before Pending (p)
            ->orderBy('id', 'asc')
            ->paginate(12);

        // Calculate Market Cap (sum of all share values)
        $marketCap = \App\Models\Share::sum('value');

        return view('marketplace.index', compact('minTrade', 'shares', 'marketCap'));
    }

    public function buy(Request $request)
    {
        $request->validate([
            'share_id' => 'required|exists:shares,id',
        ]);

        $user = auth()->user();
        $share = \App\Models\Share::find($request->share_id);

        if ($share->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'This share has already been sold.',
            ], 400);
        }

        if ($user->wallet->balance < $share->value) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient funds.',
            ], 400);
        }

        try {
            \DB::beginTransaction();

            // Debit user wallet
            $user->wallet->decrement('balance', $share->value);
            // $user->wallet->decrement('available_balance', $share->value); // User requested to use balance

            // Create Transaction Record
            // Create Transaction Record
            \App\Models\Transaction::create([
                'user_id' => $user->id,
                'type' => 'purchase', 
                'amount' => $share->value,
                'fee' => 0,
                'net_amount' => $share->value,
                'description' => "Purchase of Share {$share->share_id} ({$share->team_name})",
                'status' => 'completed',
                'currency' => 'USD',
                'metadata' => [
                    'assetType' => 'Share',
                    'teamName' => $share->team_name,
                    'shareId' => $share->share_id,
                    'pricePerShare' => $share->value,
                    'totalShares' => 1,
                    'category' => 'Standard Share' 
                ]
            ]);

            // Assign Share to User
            $share->update([
                'user_id' => $user->id,
                'purchase_date' => now(),
                'status' => 'active', // It remains active but now belongs to a user
            ]);

            // Log Activity
            \App\Models\Activity::create([
                'user_id' => $user->id,
                'type' => 'purchase',
                'action' => 'Purchased Share',
                'description' => "Purchased Share {$share->share_id} - {$share->team_name}",
                'icon' => 'shopping-cart',
                'color' => 'green',
                'amount_display' => '-' . number_format($share->value, 2),
            ]);

            // Send Notification
            $user->notify(new \App\Notifications\DatabaseNotification(
                'Share Purchased',
                "You successfully purchased {$share->team_name} share ({$share->share_id}).",
                'shopping-cart',
                '/portfolio'
            ));

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Share purchased successfully!',
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Purchase failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}
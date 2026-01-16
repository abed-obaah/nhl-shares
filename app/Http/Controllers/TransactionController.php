<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display the transaction history page.
     */
    public function index(Request $request)
    {
        $query = auth()->user()->transactions();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('amount', 'like', "%{$search}%");
            });
        }

        // Type Filter
        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Date Filter
        if ($request->filled('date') && $request->date !== 'all') {
            switch ($request->date) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'week':
                    $query->where('created_at', '>=', now()->subWeek());
                    break;
                case 'month':
                    $query->where('created_at', '>=', now()->subMonth());
                    break;
                case 'year':
                    $query->where('created_at', '>=', now()->subYear());
                    break;
            }
        }

        $transactions = $query->latest()->get(); // Get all for client-side pagination/filtering if preferred, or paginate here. 
        // The user's view has client-side pagination logic, so getting all might be okay for now, 
        // but typically server-side pagination is better. 
        // Given the request "make this work", passing all (or a reasonable limit) allows the existing JS to function.
        // Let's pass all for now as the JS expects full array for client-side ops.

        // Calculate Stats
        $allTransactions = auth()->user()->transactions(); // Base query
        
        $stats = [
            'total_count' => $allTransactions->count(),
            'volume_30d' => (clone $allTransactions)->where('created_at', '>=', now()->subDays(30))->sum('amount'),
            // Basic volume growth calculation (current 30d vs previous 30d)
            'volume_growth' => 0, 
            'deposits_count' => (clone $allTransactions)->where('type', 'deposit')->count(),
            'deposits_total' => (clone $allTransactions)->where('type', 'deposit')->sum('amount'),
            'withdrawals_count' => (clone $allTransactions)->where('type', 'withdrawal')->count(),
            'withdrawals_total' => (clone $allTransactions)->where('type', 'withdrawal')->sum('amount'),
        ];
        
        // Calculate Growth %
        $prev30dVolume = (clone $allTransactions)
            ->whereBetween('created_at', [now()->subDays(60), now()->subDays(30)])
            ->sum('amount');
            
        if ($prev30dVolume > 0) {
            $stats['volume_growth'] = (($stats['volume_30d'] - $prev30dVolume) / $prev30dVolume) * 100;
        } else {
            $stats['volume_growth'] = $stats['volume_30d'] > 0 ? 100 : 0;
        }

        return view('transactions.index', compact('transactions', 'stats'));
    }
}
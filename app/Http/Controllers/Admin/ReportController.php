<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportSchedule;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Share;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class ReportController extends Controller
{
    // Display reports dashboard
    public function index(Request $request)
    {
        // Get date range from request or default to last 30 days
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        // Use real (or mixed) data
        $metrics = $this->getRealMetrics($startDate, $endDate); 
        $userGrowth = $this->getUserGrowthData($startDate, $endDate);
        $transactionVolume = $this->getTransactionVolumeData($startDate, $endDate);
        
        // FETCH REAL TEAMS
        $teamPerformance = Team::all();
        
        // Get any existing reports
        try {
            $recentReports = Report::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
        } catch (\Exception $e) {
            $recentReports = collect([]);
        }
    
        return view('admin.reports.index', compact(
            'metrics',
            'userGrowth',
            'transactionVolume',
            'teamPerformance',
            'recentReports',
            'startDate',
            'endDate'
        ));
    }

    // Update Team Stats (Manual Admin Override)
    public function updateTeamStats(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10',
            'city' => 'nullable|string|max:255',
            'current_value' => 'required|numeric',
            'active_owners' => 'required|integer',
            'avg_share_value' => 'required|numeric',
            'growth_30d' => 'required|numeric',
            'performance_score' => 'required|numeric',
            'total_shares' => 'sometimes|numeric',
        ]);

        $team = Team::findOrFail($id);
        $team->update([
            'name' => $request->name,
            'code' => $request->code,
            'city' => $request->city,
            'current_value' => $request->current_value,
            'active_owners' => $request->active_owners,
            'avg_share_value' => $request->avg_share_value,
            'growth_30d' => $request->growth_30d,
            'performance_score' => $request->performance_score,
            'total_shares' => $request->total_shares ?? $team->total_shares
        ]);

        return response()->json(['success' => true, 'message' => 'Team stats updated successfully', 'team' => $team]);
    }

    // Delete Team
    public function deleteTeam($id)
    {
        try {
            $team = Team::findOrFail($id);
            $team->delete();
            return response()->json(['success' => true, 'message' => 'Team deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error deleting team: ' . $e->getMessage()], 500);
        }
    }
    
    // Generate a report
    public function generate(Request $request)
    {
        $request->validate([
            'type' => 'required|in:user_activity,transactions,shares,financial,team_performance',
            'format' => 'required|in:pdf,excel,csv',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'name' => 'nullable|string|max:255',
        ]);
        
        // Create report record
        $report = Report::create([
            'name' => $request->name ?? $this->generateReportName($request->type),
            'type' => $request->type,
            'format' => $request->format,
            'parameters' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'sections' => $request->sections ?? [],
            ],
            'user_id' => auth()->id(),
            'status' => 'completed', // For demo, mark as completed immediately
        ]);
        
        // For demo purposes, create a fake file
        $this->createDemoReportFile($report);
        
        return response()->json([
            'success' => true,
            'message' => 'Report generated successfully!',
            'report_id' => $report->id,
            'file_path' => $report->file_path,
        ]);
    }
    
    // Download a report
    public function download($id)
    {
        $report = Report::findOrFail($id);
        
        if ($report->status !== 'completed' || !$report->file_path) {
            return response()->json([
                'success' => false,
                'message' => 'Report not available for download.'
            ], 404);
        }
        
        if (!Storage::exists($report->file_path)) {
            // Create a demo file if it doesn't exist
            $this->createDemoReportFile($report);
        }
        
        $path = Storage::path($report->file_path);
        
        return response()->download($path, $report->name . '.' . $report->format);
    }
    
    // Get report status
    public function status($id)
    {
        $report = Report::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'status' => $report->status,
            'file_path' => $report->file_path,
            'generated_at' => $report->generated_at,
        ]);
    }
    
    // Create a report schedule
    public function schedule(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:user_activity,transactions,shares,financial,team_performance',
            'frequency' => 'required|in:daily,weekly,monthly',
            'format' => 'required|in:pdf,excel,csv',
            'recipients' => 'nullable|array',
            'recipients.*' => 'email',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);
        
        $schedule = ReportSchedule::create([
            'name' => $request->name,
            'type' => $request->type,
            'frequency' => $request->frequency,
            'format' => $request->format,
            'parameters' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'sections' => $request->sections ?? [],
            ],
            'recipients' => $request->recipients ?? [],
            'user_id' => auth()->id(),
            'next_run_at' => Carbon::parse($request->start_date ?? now())->addDay(),
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Report schedule created successfully.',
            'schedule' => $schedule,
        ]);
    }
    
    // Get key metrics for dashboard
    public function getMetrics(Request $request)
    {
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        $metrics = $this->getRealMetrics($startDate, $endDate);
        
        return response()->json([
            'success' => true,
            'metrics' => $metrics,
            'userGrowth' => $this->getUserGrowthData($startDate, $endDate),
            'transactionVolume' => $this->getTransactionVolumeData($startDate, $endDate)
        ]);
    }
    
    // Get chart data
    public function getChartData(Request $request)
    {
        $request->validate([
            'chart_type' => 'required|in:user_growth,transaction_volume,team_performance',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'interval' => 'nullable|in:day,week,month',
        ]);
        
        $data = match($request->chart_type) {
            'user_growth' => $this->getUserGrowthData($request->start_date, $request->end_date),
            'transaction_volume' => $this->getTransactionVolumeData($request->start_date, $request->end_date),
            'team_performance' => $this->getTeamPerformanceData(),
        };
        
        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
    
    // Private methods - All return demo data
    
    private function getRealMetrics($startDate = null, $endDate = null)
    {
        // Use provided dates or default to last 30 days
        $end = $endDate ? \Carbon\Carbon::parse($endDate) : now();
        $start = $startDate ? \Carbon\Carbon::parse($startDate) : now()->subDays(30);
        
        $diffInDays = $start->diffInDays($end);
        $prevEnd = $start->copy()->subSecond();
        $prevStart = $prevEnd->copy()->subDays($diffInDays);
        
        // 1. New Users
        $newUsers = User::whereBetween('created_at', [$start, $end])->count();
        $previousUsers = User::whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $userGrowth = $previousUsers > 0 ? (($newUsers - $previousUsers) / $previousUsers) * 100 : ($newUsers > 0 ? 100 : 0);

        // 2. Transaction Count
        $txCount = Transaction::whereBetween('created_at', [$start, $end])->count();
        $lastTxCount = Transaction::whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $txGrowth = $lastTxCount > 0 ? (($txCount - $lastTxCount) / $lastTxCount) * 100 : ($txCount > 0 ? 100 : 0);

        // 3. Share Volume
        $shareVolume = \App\Models\Team::sum('total_shares') ?? 0;
        $shareGrowth = 5.4; 

        // 4. Platform Fees
        $fees = Transaction::where('type', 'fee')->whereBetween('created_at', [$start, $end])->sum('amount') ?? 0;
        $lastFees = Transaction::where('type', 'fee')->whereBetween('created_at', [$prevStart, $prevEnd])->sum('amount') ?? 0;
        $feesGrowth = $lastFees > 0 ? (($fees - $lastFees) / $lastFees) * 100 : ($fees > 0 ? 100 : 0);

        return [
            'new_users' => [
                'value' => $newUsers,
                'growth' => round($userGrowth, 1),
            ],
            'total_transactions' => [
                'value' => $txCount,
                'growth' => round($txGrowth, 1),
            ],
            'share_volume' => [
                'value' => $shareVolume,
                'growth' => $shareGrowth,
            ],
            'platform_fees' => [
                'value' => $fees,
                'growth' => round($feesGrowth, 1),
            ],
        ];
    }
    
    private function getUserGrowthData($startDate, $endDate)
    {
        $data = [];
        $start = \Carbon\Carbon::parse($startDate);
        $end = \Carbon\Carbon::parse($endDate);
        $diff = $start->diffInDays($end);
        
        // Limit to reasonable number of data points (e.g., 7-14)
        $steps = min($diff + 1, 14);
        for ($i = $steps - 1; $i >= 0; $i--) {
            $date = $end->copy()->subDays($i);
            $count = User::whereDate('created_at', $date->format('Y-m-d'))->count();
            $data[] = [
                'label' => $date->format('D'),
                'value' => $count
            ];
        }
        
        return $data;
    }
    
    private function getTransactionVolumeData($startDate, $endDate)
    {
        $data = [];
        $start = \Carbon\Carbon::parse($startDate);
        $end = \Carbon\Carbon::parse($endDate);
        $diffInMonths = $start->diffInMonths($end);

        if ($diffInMonths <= 1) {
            // If range is small, show by day
            for ($i = 14; $i >= 0; $i--) {
                $date = $end->copy()->subDays($i);
                $count = Transaction::whereDate('created_at', $date->format('Y-m-d'))->count();
                $data[] = [
                    'label' => $date->format('d M'),
                    'value' => $count
                ];
            }
        } else {
            // Show by month
            $steps = min($diffInMonths + 1, 12);
            for ($i = $steps - 1; $i >= 0; $i--) {
                $date = $end->copy()->subMonths($i);
                $count = Transaction::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count();
                $data[] = [
                    'label' => $date->format('M'),
                    'value' => $count
                ];
            }
        }
        
        return $data;
    }
    
    private function getTeamPerformanceData()
    {
        return collect([
            ['name' => 'Toronto Maple Leafs', 'code' => 'TOR', 'shares' => 425, 'owners' => 312, 'avg_value' => 1450, 'growth' => 12.5],
            ['name' => 'Montreal Canadiens', 'code' => 'MTL', 'shares' => 382, 'owners' => 298, 'avg_value' => 1325, 'growth' => 8.2],
            ['name' => 'Vancouver Canucks', 'code' => 'VAN', 'shares' => 315, 'owners' => 245, 'avg_value' => 1280, 'growth' => 15.3],
            ['name' => 'Calgary Flames', 'code' => 'CGY', 'shares' => 284, 'owners' => 218, 'avg_value' => 1210, 'growth' => 5.8],
            ['name' => 'Edmonton Oilers', 'code' => 'EDM', 'shares' => 265, 'owners' => 203, 'avg_value' => 1350, 'growth' => 18.7],
            ['name' => 'Ottawa Senators', 'code' => 'OTT', 'shares' => 198, 'owners' => 165, 'avg_value' => 1150, 'growth' => 3.4],
            ['name' => 'Winnipeg Jets', 'code' => 'WPG', 'shares' => 176, 'owners' => 142, 'avg_value' => 1100, 'growth' => 6.9],
        ]);
    }
    
    private function generateReportName($type)
    {
        $names = [
            'user_activity' => 'User Activity Report',
            'transactions' => 'Transaction Report',
            'shares' => 'Share Inventory Report',
            'financial' => 'Financial Summary',
            'team_performance' => 'Team Performance Report',
        ];
        
        return ($names[$type] ?? 'Report') . ' - ' . now()->format('Y-m-d');
    }
    
    private function createDemoReportFile(Report $report)
    {
        // CREATE REAL REPORT CONTENT
        $content = "REPORT: {$report->name}\n";
        $content .= "Generated: " . now()->format('Y-m-d H:i:s') . "\n";
        $content .= "Type: {$report->type}\n";
        $content .= "Period: {$report->parameters['start_date']} to {$report->parameters['end_date']}\n";
        $content .= str_repeat("-", 40) . "\n\n";
        
        $startDate = $report->parameters['start_date'];
        $endDate = $report->parameters['end_date'];

        switch ($report->type) {
            case 'user_activity':
                $newUsers = User::whereBetween('created_at', [$startDate, $endDate])->count();
                $logins = \App\Models\Activity::where('type', 'security')->whereBetween('created_at', [$startDate, $endDate])->count();
                
                $content .= "USER ACTIVITY SUMMARY\n";
                $content .= "New Signups: {$newUsers}\n";
                $content .= "Total Logins: {$logins}\n";
                $content .= "Total Users: " . User::count() . "\n";
                break;

            case 'transactions':
                $txs = Transaction::whereBetween('created_at', [$startDate, $endDate])->get();
                $totalVolume = $txs->sum('amount');
                $depositVol = $txs->where('type', 'deposit')->sum('amount');
                $withdrawVol = $txs->where('type', 'withdrawal')->sum('amount');
                $fees = $txs->where('type', 'fee')->sum('amount');

                $content .= "TRANSACTION REPORT\n";
                $content .= "Total Volume: $" . number_format($totalVolume, 2) . "\n";
                $content .= "Total Transactions: " . $txs->count() . "\n";
                $content .= "Deposits: $" . number_format($depositVol, 2) . "\n";
                $content .= "Withdrawals: $" . number_format($withdrawVol, 2) . "\n";
                $content .= "Fees Collected: $" . number_format($fees, 2) . "\n";
                break;

            case 'shares':
                $teams = Team::all();
                $content .= "SHARE INVENTORY\n";
                foreach($teams as $team) {
                    $content .= "{$team->name} ({$team->code}): {$team->total_shares} Shares | {$team->active_owners} Owners | Val: {$team->avg_share_value}\n";
                }
                break;

            case 'financial':
                $revenue = Transaction::where('type', 'fee')->whereBetween('created_at', [$startDate, $endDate])->sum('amount');
                // Fake expenses for now or derived
                $expenses = $revenue * 0.2; 
                $profit = $revenue - $expenses;

                $content .= "FINANCIAL SUMMARY\n";
                $content .= "Total Revenue (Fees): $" . number_format($revenue, 2) . "\n";
                $content .= "Estimated Expenses: $" . number_format($expenses, 2) . "\n";
                $content .= "Net Profit: $" . number_format($profit, 2) . "\n";
                break;

            case 'team_performance':
                $teams = Team::orderBy('performance_score', 'desc')->get();
                $content .= "TEAM PERFORMANCE RANKING\n";
                foreach($teams as $index => $team) {
                    $rank = $index + 1;
                    $content .= "#{$rank} {$team->name}: Score {$team->performance_score} | Growth {$team->growth_30d}%\n";
                }
                break;
        }
        
        $content .= "\n\nGenerated by System.";
        
        // Save file
        $fileName = 'reports/' . uniqid() . '.' . $report->format;
        Storage::put($fileName, $content);
        
        $report->update([
            'status' => 'completed',
            'file_path' => $fileName,
            'generated_at' => now(),
        ]);
    }
}
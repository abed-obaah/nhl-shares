<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Team;
use App\Models\Share;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PDF;
use Excel;

class ReportController extends Controller
{
    public function index()
    {
        // Get default metrics (last 30 days)
        $endDate = Carbon::now();
        $startDate = Carbon::now()->subDays(30);
        
        $metrics = $this->calculateMetrics($startDate, $endDate);
        $userGrowth = $this->getUserGrowthData();
        $transactionVolume = $this->getTransactionVolumeData();
        $teamPerformance = $this->getTeamPerformance();
        
        return view('admin.reports', compact('metrics', 'userGrowth', 'transactionVolume', 'teamPerformance'));
    }
    
    public function getMetrics(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);
        
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        
        $metrics = $this->calculateMetrics($startDate, $endDate);
        
        return response()->json($metrics);
    }
    
    public function getChartData(Request $request, $type)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date'
        ]);
        
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->subDays(30);
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now();
        
        switch ($type) {
            case 'user-growth':
                $data = $this->getUserGrowthData($startDate, $endDate);
                break;
            case 'transaction-volume':
                $data = $this->getTransactionVolumeData($startDate, $endDate);
                break;
            default:
                $data = [];
        }
        
        return response()->json($data);
    }
    
    public function generateReport(Request $request)
    {
        $request->validate([
            'type' => 'required|in:user_activity,transactions,shares,financial,team_performance',
            'format' => 'required|in:pdf,excel,csv',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);
        
        try {
            $reportData = $this->prepareReportData($request->all());
            
            // Generate unique report ID
            $reportId = 'REPORT_' . date('Ymd_His') . '_' . uniqid();
            
            switch ($request->format) {
                case 'pdf':
                    $filePath = $this->generatePdfReport($reportData, $reportId);
                    break;
                case 'excel':
                    $filePath = $this->generateExcelReport($reportData, $reportId);
                    break;
                case 'csv':
                    $filePath = $this->generateCsvReport($reportData, $reportId);
                    break;
            }
            
            return response()->json([
                'success' => true,
                'report_id' => $reportId,
                'file_path' => $filePath,
                'message' => 'Report generated successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate report: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function downloadReport($id)
    {
        $filePath = storage_path("app/reports/{$id}");
        
        if (!file_exists($filePath)) {
            abort(404);
        }
        
        return response()->download($filePath)->deleteFileAfterSend(true);
    }
    
    public function updateTeamStats(Request $request, $id)
    {
        $request->validate([
            'total_shares' => 'required|integer|min:0',
            'active_owners' => 'required|integer|min:0',
            'avg_share_value' => 'required|numeric|min:0',
            'growth_30d' => 'required|numeric',
            'performance_score' => 'nullable|numeric|min:0|max:100'
        ]);
        
        try {
            $team = Team::findOrFail($id);
            
            // In real app, you might want to store these in a separate table
            // For now, we'll just update the team with these stats
            $team->update([
                'total_shares' => $request->total_shares,
                'active_owners' => $request->active_owners,
                'avg_share_value' => $request->avg_share_value,
                'growth_30d' => $request->growth_30d,
                'performance_score' => $request->performance_score
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Team stats updated successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update team stats'
            ], 500);
        }
    }
    
    public function exportData(Request $request)
    {
        $request->validate([
            'format' => 'required|in:pdf,excel,csv',
            'report_type' => 'required|in:quick,full'
        ]);
        
        try {
            // Get data for export
            $data = [
                'metrics' => $this->calculateMetrics(Carbon::now()->subDays(30), Carbon::now()),
                'teams' => $this->getTeamPerformance(),
                'users' => User::count(),
                'transactions' => Transaction::count(),
            ];
            
            $reportId = 'EXPORT_' . date('Ymd_His') . '_' . uniqid();
            
            switch ($request->format) {
                case 'pdf':
                    $filePath = $this->generateFullPdfReport($data, $reportId);
                    break;
                case 'excel':
                    $filePath = $this->generateFullExcelReport($data, $reportId);
                    break;
                case 'csv':
                    $filePath = $this->generateFullCsvReport($data, $reportId);
                    break;
            }
            
            return response()->json([
                'success' => true,
                'file_path' => $filePath,
                'download_url' => route('admin.reports.download', $reportId)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Export failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function calculateMetrics($startDate, $endDate)
    {
        // Calculate new users
        $newUsers = User::whereBetween('created_at', [$startDate, $endDate])->count();
        $prevNewUsers = User::whereBetween('created_at', 
            [$startDate->copy()->subDays($endDate->diffInDays($startDate)), $startDate]
        )->count();
        
        $newUsersGrowth = $prevNewUsers > 0 ? 
            (($newUsers - $prevNewUsers) / $prevNewUsers) * 100 : 
            ($newUsers > 0 ? 100 : 0);
        
        // Calculate total transactions
        $transactions = Transaction::whereBetween('created_at', [$startDate, $endDate])->count();
        $prevTransactions = Transaction::whereBetween('created_at', 
            [$startDate->copy()->subDays($endDate->diffInDays($startDate)), $startDate]
        )->count();
        
        $transactionsGrowth = $prevTransactions > 0 ? 
            (($transactions - $prevTransactions) / $prevTransactions) * 100 : 
            ($transactions > 0 ? 100 : 0);
        
        // Calculate share volume
        $shareVolume = Share::whereBetween('created_at', [$startDate, $endDate])->count();
        $prevShareVolume = Share::whereBetween('created_at', 
            [$startDate->copy()->subDays($endDate->diffInDays($startDate)), $startDate]
        )->count();
        
        $shareGrowth = $prevShareVolume > 0 ? 
            (($shareVolume - $prevShareVolume) / $prevShareVolume) * 100 : 
            ($shareVolume > 0 ? 100 : 0);
        
        // Calculate platform fees
        $platformFees = Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->sum('platform_fee');
        
        $prevPlatformFees = Transaction::whereBetween('created_at', 
            [$startDate->copy()->subDays($endDate->diffInDays($startDate)), $startDate]
        )->sum('platform_fee');
        
        $feesGrowth = $prevPlatformFees > 0 ? 
            (($platformFees - $prevPlatformFees) / $prevPlatformFees) * 100 : 
            ($platformFees > 0 ? 100 : 0);
        
        return [
            'new_users' => [
                'value' => $newUsers,
                'growth' => round($newUsersGrowth, 1)
            ],
            'total_transactions' => [
                'value' => $transactions,
                'growth' => round($transactionsGrowth, 1)
            ],
            'share_volume' => [
                'value' => $shareVolume,
                'growth' => round($shareGrowth, 1)
            ],
            'platform_fees' => [
                'value' => $platformFees,
                'growth' => round($feesGrowth, 1)
            ]
        ];
    }
    
    private function getUserGrowthData($startDate = null, $endDate = null)
    {
        if (!$startDate) $startDate = Carbon::now()->subDays(30);
        if (!$endDate) $endDate = Carbon::now();
        
        $data = [];
        $current = $startDate->copy();
        
        while ($current <= $endDate) {
            $dayEnd = $current->copy()->endOfDay();
            
            $count = User::where('created_at', '<=', $dayEnd)->count();
            
            $data[] = [
                'label' => $current->format('M d'),
                'value' => $count
            ];
            
            $current->addDay();
        }
        
        return $data;
    }
    
    private function getTransactionVolumeData($startDate = null, $endDate = null)
    {
        if (!$startDate) $startDate = Carbon::now()->subDays(30);
        if (!$endDate) $endDate = Carbon::now();
        
        $data = [];
        $current = $startDate->copy();
        
        while ($current <= $endDate) {
            $dayStart = $current->copy()->startOfDay();
            $dayEnd = $current->copy()->endOfDay();
            
            $count = Transaction::whereBetween('created_at', [$dayStart, $dayEnd])->count();
            
            $data[] = [
                'label' => $current->format('M d'),
                'value' => $count
            ];
            
            $current->addDay();
        }
        
        return $data;
    }
    
    private function getTeamPerformance()
    {
        return Team::withCount(['shares', 'users'])
            ->orderBy('total_shares', 'desc')
            ->limit(10)
            ->get()
            ->map(function($team) {
                // Calculate average share value (mock data for demo)
                $avgValue = $team->shares()->avg('price') ?: rand(100, 1000);
                
                return (object) [
                    'id' => $team->id,
                    'code' => $team->code,
                    'name' => $team->name,
                    'total_shares' => $team->shares_count ?: rand(1000, 10000),
                    'active_owners' => $team->users_count ?: rand(10, 100),
                    'avg_share_value' => round($avgValue, 2),
                    'growth_30d' => rand(-10, 30) + (rand(0, 9) / 10),
                    'performance_score' => rand(60, 95)
                ];
            });
    }
    
    private function prepareReportData($requestData)
    {
        $startDate = isset($requestData['start_date']) ? 
            Carbon::parse($requestData['start_date']) : 
            Carbon::now()->subDays(30);
            
        $endDate = isset($requestData['end_date']) ? 
            Carbon::parse($requestData['end_date']) : 
            Carbon::now();
        
        $data = [
            'report_type' => $requestData['type'],
            'period' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d')
            ],
            'generated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'metrics' => $this->calculateMetrics($startDate, $endDate),
            'user_growth' => $this->getUserGrowthData($startDate, $endDate),
            'transaction_volume' => $this->getTransactionVolumeData($startDate, $endDate),
            'team_performance' => $this->getTeamPerformance()
        ];
        
        switch ($requestData['type']) {
            case 'user_activity':
                $data['detailed_data'] = $this->getUserActivityData($startDate, $endDate);
                break;
            case 'transactions':
                $data['detailed_data'] = $this->getTransactionData($startDate, $endDate);
                break;
            case 'shares':
                $data['detailed_data'] = $this->getShareData($startDate, $endDate);
                break;
            case 'financial':
                $data['detailed_data'] = $this->getFinancialData($startDate, $endDate);
                break;
            case 'team_performance':
                $data['detailed_data'] = $this->getDetailedTeamPerformance($startDate, $endDate);
                break;
        }
        
        return $data;
    }
    
    private function generatePdfReport($data, $reportId)
    {
        $pdf = PDF::loadView('admin.reports.templates.pdf', $data);
        $filePath = storage_path("app/reports/{$reportId}.pdf");
        
        // Ensure directory exists
        if (!file_exists(storage_path('app/reports'))) {
            mkdir(storage_path('app/reports'), 0755, true);
        }
        
        $pdf->save($filePath);
        
        return $filePath;
    }
    
    private function generateExcelReport($data, $reportId)
    {
        return Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromArray {
            private $data;
            
            public function __construct($data)
            {
                $this->data = $data;
            }
            
            public function array(): array
            {
                return $this->formatDataForExcel();
            }
            
            private function formatDataForExcel()
            {
                // Format data for Excel
                $rows = [];
                
                // Add header
                $rows[] = ['Report Type', $this->data['report_type']];
                $rows[] = ['Period', $this->data['period']['start'] . ' to ' . $this->data['period']['end']];
                $rows[] = ['Generated At', $this->data['generated_at']];
                $rows[] = []; // Empty row
                
                // Add metrics
                $rows[] = ['Key Metrics'];
                $rows[] = ['Metric', 'Value', 'Growth %'];
                foreach ($this->data['metrics'] as $key => $metric) {
                    $rows[] = [
                        ucfirst(str_replace('_', ' ', $key)),
                        is_numeric($metric['value']) ? number_format($metric['value']) : $metric['value'],
                        $metric['growth'] . '%'
                    ];
                }
                
                return $rows;
            }
        }, "{$reportId}.xlsx");
    }
    
    private function generateCsvReport($data, $reportId)
    {
        $csvData = $this->formatDataForCsv($data);
        $filePath = storage_path("app/reports/{$reportId}.csv");
        
        // Ensure directory exists
        if (!file_exists(storage_path('app/reports'))) {
            mkdir(storage_path('app/reports'), 0755, true);
        }
        
        $handle = fopen($filePath, 'w');
        foreach ($csvData as $row) {
            fputcsv($handle, $row);
        }
        fclose($handle);
        
        return $filePath;
    }
    
    private function formatDataForCsv($data)
    {
        $rows = [];
        
        // Add header
        $rows[] = ['Report Type', $data['report_type']];
        $rows[] = ['Period', $data['period']['start'] . ' to ' . $data['period']['end']];
        $rows[] = ['Generated At', $data['generated_at']];
        $rows[] = []; // Empty row
        
        // Add metrics
        $rows[] = ['Key Metrics'];
        $rows[] = ['Metric', 'Value', 'Growth %'];
        foreach ($data['metrics'] as $key => $metric) {
            $rows[] = [
                ucfirst(str_replace('_', ' ', $key)),
                is_numeric($metric['value']) ? number_format($metric['value']) : $metric['value'],
                $metric['growth'] . '%'
            ];
        }
        
        return $rows;
    }
    
    // Additional helper methods for detailed data
    private function getUserActivityData($startDate, $endDate)
    {
        return User::whereBetween('created_at', [$startDate, $endDate])
            ->withCount(['transactions'])
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get();
    }
    
    private function getTransactionData($startDate, $endDate)
    {
        return Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->with(['buyer', 'seller', 'share.team'])
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get();
    }
    
    private function getShareData($startDate, $endDate)
    {
        return Share::whereBetween('created_at', [$startDate, $endDate])
            ->with(['team', 'owner'])
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get();
    }
    
    private function getFinancialData($startDate, $endDate)
    {
        return [
            'revenue' => Transaction::whereBetween('created_at', [$startDate, $endDate])->sum('platform_fee'),
            'transactions_count' => Transaction::whereBetween('created_at', [$startDate, $endDate])->count(),
            'average_transaction_value' => Transaction::whereBetween('created_at', [$startDate, $endDate])->avg('amount') ?: 0,
            'daily_average' => Transaction::whereBetween('created_at', [$startDate, $endDate])
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(platform_fee) as daily_revenue'))
                ->groupBy('date')
                ->get()
        ];
    }
    
    private function getDetailedTeamPerformance($startDate, $endDate)
    {
        return Team::withCount(['shares', 'users', 'transactions'])
            ->with(['shares' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->get()
            ->map(function($team) use ($startDate, $endDate) {
                $team->period_transactions = $team->transactions()
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->count();
                $team->period_revenue = $team->transactions()
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->sum('platform_fee');
                return $team;
            });
    }
}
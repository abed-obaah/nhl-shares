@extends('layouts.admin')

@section('content')
<div class="py-4 md:py-6">
    <div class="max-w-7xl mx-auto px-3 sm:px-4 md:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6 md:mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-white">System Reports</h1>
                    <p class="mt-1 sm:mt-2 text-xs sm:text-sm md:text-base text-gray-400">Platform analytics and insights</p>
                </div>
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <button onclick="openReportModal()" class="px-3 sm:px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-medium rounded-lg transition-colors duration-200 flex items-center justify-center sm:justify-start">
                        <i class="fas fa-download text-xs sm:text-sm mr-1 sm:mr-2"></i>
                        <span class="hidden xs:inline">Export</span>
                        <span class="hidden sm:inline xs:hidden">Export Report</span>
                    </button>
                    <button onclick="location.reload()" class="px-3 sm:px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-xs sm:text-sm font-medium rounded-lg transition-colors duration-200 flex items-center justify-center sm:justify-start">
                        <i class="fas fa-sync-alt text-xs sm:text-sm mr-1 sm:mr-2"></i>
                        <span class="hidden xs:inline">Refresh</span>
                        <span class="hidden sm:inline xs:hidden">Refresh Data</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Date Range Selector -->
        <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 sm:p-4 md:p-6 mb-6 md:mb-8">
            <div class="flex flex-col lg:flex-row gap-4">
                <div class="flex-1">
                    <h3 class="text-base sm:text-lg font-semibold text-white mb-3">Report Period</h3>
                    <div class="flex flex-wrap gap-2 sm:gap-3">
                        <button data-period="7days" class="date-range-btn px-3 sm:px-4 py-1.5 sm:py-2 bg-blue-600 text-white text-xs sm:text-sm font-medium rounded-lg whitespace-nowrap">
                            Last 7 Days
                        </button>
                        <button data-period="30days" class="date-range-btn px-3 sm:px-4 py-1.5 sm:py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 text-xs sm:text-sm font-medium rounded-lg transition-colors duration-200 whitespace-nowrap">
                            Last 30 Days
                        </button>
                        <button data-period="quarter" class="date-range-btn px-3 sm:px-4 py-1.5 sm:py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 text-xs sm:text-sm font-medium rounded-lg transition-colors duration-200 whitespace-nowrap">
                            Last Quarter
                        </button>
                        <button data-period="ytd" class="date-range-btn px-3 sm:px-4 py-1.5 sm:py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 text-xs sm:text-sm font-medium rounded-lg transition-colors duration-200 whitespace-nowrap">
                            YTD
                        </button>
                        <button data-period="custom" class="date-range-btn px-3 sm:px-4 py-1.5 sm:py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 text-xs sm:text-sm font-medium rounded-lg transition-colors duration-200 whitespace-nowrap">
                            Custom
                        </button>
                    </div>
                </div>
                <div class="lg:w-64">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs sm:text-sm text-gray-400 mb-1">From</label>
                            <input type="date" name="start_date" class="w-full px-2 sm:px-3 py-1.5 sm:py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-xs sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm text-gray-400 mb-1">To</label>
                            <input type="date" name="end_date" class="w-full px-2 sm:px-3 py-1.5 sm:py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-xs sm:text-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Key Metrics -->
       <!-- Key Metrics -->
<div class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6 mb-6 md:mb-8">
    <!-- New Users -->
    <div class="bg-gray-900 rounded-xl p-3 sm:p-4 md:p-6 border border-gray-700">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-400">New Users</p>
                <p id="newUsersCount" class="text-lg sm:text-xl md:text-2xl font-semibold text-white mt-1">{{ $metrics['new_users']['value'] ?? 142 }}</p>
            </div>
            <div class="p-2 sm:p-3 rounded-lg bg-green-500/10">
                <i class="fas fa-user-plus text-green-400 text-base sm:text-lg"></i>
            </div>
        </div>
        <!-- <div id="newUsersGrowth" class="mt-2 sm:mt-3 text-xs {{ ($metrics['new_users']['growth'] ?? 24) >= 0 ? 'text-green-400' : 'text-red-400' }}">
            <i class="fas fa-arrow-{{ ($metrics['new_users']['growth'] ?? 24) >= 0 ? 'up' : 'down' }} mr-1"></i>
            {{ abs($metrics['new_users']['growth'] ?? 24) }}%
        </div> -->
    </div>

    <!-- Total Transactions -->
    <div class="bg-gray-900 rounded-xl p-3 sm:p-4 md:p-6 border border-gray-700">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-400">Total Transactions</p>
                <p id="totalTransactions" class="text-lg sm:text-xl md:text-2xl font-semibold text-white mt-1">{{ number_format($metrics['total_transactions']['value'] ?? 0) }}</p>
            </div>
            <div class="p-2 sm:p-3 rounded-lg bg-blue-500/10">
                <i class="fas fa-exchange-alt text-blue-400 text-base sm:text-lg"></i>
            </div>
        </div>
        <!-- <div id="transactionsGrowth" class="mt-2 sm:mt-3 text-xs {{ ($metrics['total_transactions']['growth'] ?? 18) >= 0 ? 'text-green-400' : 'text-red-400' }}">
            <i class="fas fa-arrow-{{ ($metrics['total_transactions']['growth'] ?? 18) >= 0 ? 'up' : 'down' }} mr-1"></i>
            {{ abs($metrics['total_transactions']['growth'] ?? 18) }}%
        </div> -->
    </div>

    <!-- Share Volume -->
    <div class="bg-gray-900 rounded-xl p-3 sm:p-4 md:p-6 border border-gray-700">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-400">Share Volume</p>
                <p id="shareVolume" class="text-lg sm:text-xl md:text-2xl font-semibold text-white mt-1">{{ $metrics['share_volume']['value'] ?? 415 }}</p>
            </div>
            <div class="p-2 sm:p-3 rounded-lg bg-purple-500/10">
                <i class="fas fa-chart-line text-purple-400 text-base sm:text-lg"></i>
            </div>
        </div>
        <!-- <div id="shareGrowth" class="mt-2 sm:mt-3 text-xs {{ ($metrics['share_volume']['growth'] ?? 32) >= 0 ? 'text-green-400' : 'text-red-400' }}">
            <i class="fas fa-arrow-{{ ($metrics['share_volume']['growth'] ?? 32) >= 0 ? 'up' : 'down' }} mr-1"></i>
            {{ abs($metrics['share_volume']['growth'] ?? 32) }}%
        </div> -->
    </div>

    <!-- Platform Fees -->
    <div class="bg-gray-900 rounded-xl p-3 sm:p-4 md:p-6 border border-gray-700">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-400">Platform Fees</p>
                <p id="platformFees" class="text-lg sm:text-xl md:text-2xl font-semibold text-white mt-1">${{ isset($metrics['platform_fees']['value']) ? number_format($metrics['platform_fees']['value']) : '12,450' }}</p>
            </div>
            <div class="p-2 sm:p-3 rounded-lg bg-yellow-500/10">
                <i class="fas fa-percentage text-yellow-400 text-base sm:text-lg"></i>
            </div>
        </div>
        <!-- <div id="feesGrowth" class="mt-2 sm:mt-3 text-xs {{ ($metrics['platform_fees']['growth'] ?? 15) >= 0 ? 'text-green-400' : 'text-red-400' }}">
            <i class="fas fa-arrow-{{ ($metrics['platform_fees']['growth'] ?? 15) >= 0 ? 'up' : 'down' }} mr-1"></i>
            {{ abs($metrics['platform_fees']['growth'] ?? 15) }}%
        </div> -->
    </div>
</div>

        <!-- Charts Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 mb-6 md:mb-8">
            <!-- User Growth Chart -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 sm:p-4 md:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 gap-2 sm:gap-0">
                    <h3 class="text-base sm:text-lg font-semibold text-white">User Growth</h3>
                    <select class="px-2 sm:px-3 py-1.5 bg-gray-800 border border-gray-700 rounded-lg text-white text-xs sm:text-sm w-full sm:w-auto">
                        <option>Last 7 Days</option>
                        <option>Last 30 Days</option>
                        <option>Last Quarter</option>
                    </select>
                </div>
                <div class="h-48 sm:h-56 md:h-64 flex items-end pt-8 overflow-x-auto">
                    @php
                        $maxValue = count($userGrowth) > 0 ? max(array_column($userGrowth, 'value')) : 1;
                        $maxValue = $maxValue ?: 1;
                    @endphp
                    <div id="userGrowthChart" class="flex-1 flex items-end justify-between min-w-max h-full">
                        @foreach($userGrowth as $data)
                        <div class="flex flex-col items-center mx-1 sm:mx-2 h-full justify-end">
                            <div 
                                class="w-6 sm:w-8 bg-gradient-to-t from-blue-500 to-blue-600 rounded-t-lg transition-all hover:opacity-80 cursor-pointer"
                                style="height: {{ ($data['value'] / $maxValue) * 85 }}%"
                                title="{{ $data['value'] }} users"
                            ></div>
                            <div class="text-[10px] sm:text-xs text-gray-400 mt-2">{{ $data['label'] }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Transaction Volume -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 sm:p-4 md:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 gap-2 sm:gap-0">
                    <h3 class="text-base sm:text-lg font-semibold text-white">Transaction Volume</h3>
                    <select class="px-2 sm:px-3 py-1.5 bg-gray-800 border border-gray-700 rounded-lg text-white text-xs sm:text-sm w-full sm:w-auto">
                        <option>By Month</option>
                    </select>
                </div>
                <div class="h-48 sm:h-56 md:h-64 flex items-end pt-8 overflow-x-auto">
                    @php
                        $maxTxValue = count($transactionVolume) > 0 ? max(array_column($transactionVolume, 'value')) : 1;
                        $maxTxValue = $maxTxValue ?: 1;
                    @endphp
                    <div id="transactionVolumeChart" class="flex-1 flex items-end justify-between min-w-max h-full">
                        @foreach($transactionVolume as $data)
                        <div class="flex flex-col items-center mx-1 sm:mx-2 h-full justify-end">
                            <div 
                                class="w-4 sm:w-6 md:w-8 bg-gradient-to-t from-green-500 to-green-600 rounded-t-lg transition-all hover:opacity-80 cursor-pointer"
                                style="height: {{ ($data['value'] / $maxTxValue) * 85 }}%"
                                title="{{ $data['value'] }} transactions"
                            ></div>
                            <div class="text-[10px] sm:text-xs text-gray-400 mt-2">{{ $data['label'] }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Team Performance -->
        <!-- Team Performance -->
<div class="bg-gray-900 rounded-xl border border-gray-700 overflow-hidden mb-6 md:mb-8">
    <div class="px-3 sm:px-4 md:px-6 py-3 border-b border-gray-700">
        <h3 class="text-base sm:text-lg font-semibold text-white">Team Performance</h3>
    </div>
    <div class="overflow-x-auto">
        <div class="min-w-full">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-800">
                    <tr>
                        <th scope="col" class="px-3 py-2 sm:px-4 sm:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Team</th>
                        <th scope="col" class="px-3 py-2 sm:px-4 sm:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Total Shares</th>
                        <th scope="col" class="hidden sm:table-cell px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Active Owners</th>
                        <th scope="col" class="px-3 py-2 sm:px-4 sm:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Avg Value</th>
                        <th scope="col" class="hidden lg:table-cell px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">30d Growth</th>
                        <th scope="col" class="px-3 py-2 sm:px-4 sm:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Performance</th>
                        <th scope="col" class="px-3 py-2 sm:px-4 sm:py-3 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($teamPerformance as $team)
                    <tr id="team-row-{{ $team->id }}" class="hover:bg-gray-800/50 transition-colors duration-150">
                        <td class="px-3 py-2 sm:px-4 sm:py-3 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-6 w-6 sm:h-8 sm:w-8 rounded-lg bg-red-500 flex items-center justify-center text-white font-bold text-xs sm:text-sm">
                                    {{ substr($team->code, 0, 1) }}
                                </div>
                                <div class="ml-2 sm:ml-3 md:ml-4">
                                    <div class="team-name text-xs sm:text-sm font-medium text-white">{{ $team->code }}</div>
                                    <div class="team-full-name text-xs text-gray-400 hidden sm:block truncate max-w-[120px] lg:max-w-none">{{ $team->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-2 sm:px-4 sm:py-3 whitespace-nowrap">
                            <div class="team-total-shares text-xs sm:text-sm font-medium text-white">{{ number_format($team->total_shares) }}</div>
                        </td>
                        <td class="hidden sm:table-cell px-4 py-3 whitespace-nowrap">
                            <div class="team-active-owners text-xs sm:text-sm text-gray-300">{{ number_format($team->active_owners) }}</div>
                        </td>
                        <td class="px-3 py-2 sm:px-4 sm:py-3 whitespace-nowrap">
                            <div class="team-avg-value text-xs sm:text-sm font-medium text-white">${{ number_format($team->avg_share_value, 2) }}</div>
                        </td>
                        <td class="hidden lg:table-cell px-4 py-3 whitespace-nowrap">
                            <div class="team-growth-container text-xs sm:text-sm {{ $team->growth_30d >= 0 ? 'text-green-400' : 'text-red-400' }}">
                                <i class="team-growth-icon fas {{ $team->growth_30d >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} mr-1 text-xs"></i>
                                <span class="team-growth-value">{{ abs($team->growth_30d) }}</span>%
                            </div>
                        </td>
                        <td class="px-3 py-2 sm:px-4 sm:py-3 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-16 sm:w-20 md:w-24 h-1.5 sm:h-2 bg-gray-700 rounded-full overflow-hidden">
                                    <div 
                                        class="team-performance-bar h-full {{ $team->growth_30d > 10 ? 'bg-green-500' : ($team->growth_30d > 5 ? 'bg-yellow-500' : 'bg-red-500') }}"
                                        style="width: {{ min(abs($team->growth_30d) * 5, 100) }}%"
                                    ></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-2 sm:px-4 sm:py-3 whitespace-nowrap text-right space-x-2">
                            <button class="edit-team-btn text-blue-400 hover:text-blue-300 transition-colors" 
                                    data-team="{{ json_encode($team) }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="confirmDeleteTeam({{ $team->id }}, '{{ $team->code }}')" class="text-red-500 hover:text-red-400 transition-colors">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                            No team performance data available
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

        <!-- Report Generation -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
            <!-- Quick Reports -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 sm:p-4 md:p-6 lg:col-span-2">
                <h3 class="text-base sm:text-lg font-semibold text-white mb-4">Generate Reports</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <button data-report-type="user_activity" class="quick-report-btn p-3 sm:p-4 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200 text-left">
                        <div class="flex items-center mb-2">
                            <div class="p-1.5 sm:p-2 rounded-lg bg-blue-500/10 mr-2 sm:mr-3">
                                <i class="fas fa-users text-blue-400 text-sm sm:text-base"></i>
                            </div>
                            <div class="text-white font-medium text-sm sm:text-base">User Activity Report</div>
                        </div>
                        <div class="text-xs sm:text-sm text-gray-400">Daily active users, signups, and engagement metrics</div>
                    </button>
                    <button data-report-type="transactions" class="quick-report-btn p-3 sm:p-4 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200 text-left">
                        <div class="flex items-center mb-2">
                            <div class="p-1.5 sm:p-2 rounded-lg bg-green-500/10 mr-2 sm:mr-3">
                                <i class="fas fa-exchange-alt text-green-400 text-sm sm:text-base"></i>
                            </div>
                            <div class="text-white font-medium text-sm sm:text-base">Transaction Report</div>
                        </div>
                        <div class="text-xs sm:text-sm text-gray-400">All transactions, fees, and revenue breakdown</div>
                    </button>
                    <button data-report-type="shares" class="quick-report-btn p-3 sm:p-4 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200 text-left">
                        <div class="flex items-center mb-2">
                            <div class="p-1.5 sm:p-2 rounded-lg bg-purple-500/10 mr-2 sm:mr-3">
                                <i class="fas fa-boxes text-purple-400 text-sm sm:text-base"></i>
                            </div>
                            <div class="text-white font-medium text-sm sm:text-base">Share Inventory Report</div>
                        </div>
                        <div class="text-xs sm:text-sm text-gray-400">Share ownership, transfers, and team distribution</div>
                    </button>
                    <button data-report-type="financial" class="quick-report-btn p-3 sm:p-4 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200 text-left">
                        <div class="flex items-center mb-2">
                            <div class="p-1.5 sm:p-2 rounded-lg bg-yellow-500/10 mr-2 sm:mr-3">
                                <i class="fas fa-chart-pie text-yellow-400 text-sm sm:text-base"></i>
                            </div>
                            <div class="text-white font-medium text-sm sm:text-base">Financial Summary</div>
                        </div>
                        <div class="text-xs sm:text-sm text-gray-400">Revenue, expenses, and profit analysis</div>
                    </button>
                </div>
            </div>

            <!-- Export Options -->
            <!-- <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 sm:p-4 md:p-6">
                <h3 class="text-base sm:text-lg font-semibold text-white mb-4">Export Options</h3>
                <div class="space-y-2 sm:space-y-3">
                    <button class="w-full flex items-center justify-between p-2 sm:p-3 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200">
                        <div class="flex items-center">
                            <div class="p-1.5 sm:p-2 rounded-lg bg-red-500/10 mr-2 sm:mr-3">
                                <i class="fas fa-file-pdf text-red-400 text-sm sm:text-base"></i>
                            </div>
                            <span class="text-gray-300 text-sm">PDF Format</span>
                        </div>
                        <i class="fas fa-download text-gray-400 text-sm"></i>
                    </button>
                    <button class="w-full flex items-center justify-between p-2 sm:p-3 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200">
                        <div class="flex items-center">
                            <div class="p-1.5 sm:p-2 rounded-lg bg-green-500/10 mr-2 sm:mr-3">
                                <i class="fas fa-file-excel text-green-400 text-sm sm:text-base"></i>
                            </div>
                            <span class="text-gray-300 text-sm">Excel Format</span>
                        </div>
                        <i class="fas fa-download text-gray-400 text-sm"></i>
                    </button>
                    <button class="w-full flex items-center justify-between p-2 sm:p-3 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200">
                        <div class="flex items-center">
                            <div class="p-1.5 sm:p-2 rounded-lg bg-blue-500/10 mr-2 sm:mr-3">
                                <i class="fas fa-file-csv text-blue-400 text-sm sm:text-base"></i>
                            </div>
                            <span class="text-gray-300 text-sm">CSV Format</span>
                        </div>
                        <i class="fas fa-download text-gray-400 text-sm"></i>
                    </button>
                </div>
                
                <div class="mt-4 sm:mt-6 pt-4 sm:pt-6 border-t border-gray-700">
                    <div class="text-xs sm:text-sm text-gray-400 mb-2 sm:mb-3">Schedule Report</div>
                    <select class="w-full px-2 sm:px-3 py-1.5 sm:py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-xs sm:text-sm mb-2 sm:mb-3">
                        <option value="">Select report...</option>
                        <option value="daily">Daily Summary</option>
                        <option value="weekly">Weekly Report</option>
                        <option value="monthly">Monthly Report</option>
                    </select>
                    <button class="w-full px-3 sm:px-4 py-1.5 sm:py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-medium rounded-lg transition-colors duration-200">
                        Schedule Delivery
                    </button>
                </div>
            </div> -->
        </div>
    </div>
</div>

<!-- Generate Report Modal -->
<div id="generateReportModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 pb-20 px-3 sm:px-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeReportModal()"></div>
        <div class="relative bg-gray-900 rounded-xl border border-gray-700 w-full max-w-lg mx-auto transform transition-all">
            <div class="p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4 sm:mb-6">
                    <h3 class="text-lg sm:text-xl font-semibold text-white">Generate Custom Report</h3>
                    <button type="button" onclick="closeReportModal()" class="text-gray-400 hover:text-white">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
                
                <form id="reportForm" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Report Type</label>
                        <select name="type" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select report type...</option>
                            <option value="user_activity">User Activity</option>
                            <option value="transactions">Transaction History</option>
                            <option value="shares">Share Inventory</option>
                            <option value="financial">Financial Summary</option>
                            <option value="team_performance">Team Performance</option>
                        </select>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Start Date</label>
                            <input type="date" name="start_date" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">End Date</label>
                            <input type="date" name="end_date" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Format</label>
                        <div class="flex flex-wrap gap-3">
                            <label class="flex items-center">
                                <input type="radio" name="format" value="pdf" class="mr-2">
                                <span class="text-gray-300 text-sm">PDF</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="format" value="excel" class="mr-2" checked>
                                <span class="text-gray-300 text-sm">Excel</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="format" value="csv" class="mr-2">
                                <span class="text-gray-300 text-sm">CSV</span>
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Include Sections</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" class="mr-2 rounded bg-gray-800 border-gray-700">
                                <span class="text-gray-300 text-sm">Summary Statistics</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="mr-2 rounded bg-gray-800 border-gray-700" checked>
                                <span class="text-gray-300 text-sm">Charts and Graphs</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="mr-2 rounded bg-gray-800 border-gray-700" checked>
                                <span class="text-gray-300 text-sm">Detailed Tables</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="mr-2 rounded bg-gray-800 border-gray-700">
                                <span class="text-gray-300 text-sm">Raw Data Export</span>
                            </label>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3 pt-4">
                        <button type="button" onclick="closeReportModal()" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg transition-colors duration-200 text-sm order-2 sm:order-1">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 text-sm order-1 sm:order-2">
                            <i class="fas fa-download mr-2"></i>
                            Generate Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Team Edit Modal -->
<div id="teamEditModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 pb-20 px-3 sm:px-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeTeamEditModal()"></div>
        <div class="relative bg-gray-900 rounded-xl border border-gray-700 w-full max-w-lg mx-auto transform transition-all">
            <div class="p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4 sm:mb-6">
                    <h3 class="text-lg sm:text-xl font-semibold text-white">Edit Team Stats</h3>
                    <button type="button" onclick="closeTeamEditModal()" class="text-gray-400 hover:text-white">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
                
                <form id="teamEditForm" class="space-y-4">
                    <input type="hidden" id="editTeamId">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Team Name</label>
                            <input type="text" id="editTeamName" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Team Code</label>
                            <input type="text" id="editTeamCode" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">City</label>
                            <input type="text" id="editTeamCity" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Current Value ($)</label>
                            <input type="number" id="editCurrentValue" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm" step="0.01">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Total Shares</label>
                            <input type="number" id="editTotalShares" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm" step="1">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Active Owners</label>
                            <input type="number" id="editActiveOwners" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm" step="1">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Avg Share Value ($)</label>
                            <input type="number" id="editAvgValue" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm" step="0.01">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">30d Growth (%)</label>
                            <input type="number" id="editGrowth" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm" step="0.01">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Performance Score</label>
                        <input type="number" id="editPerformance" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm" step="0.01">
                    </div>
                    
                    <div class="flex justify-end pt-6 space-x-3">
                        <button type="button" onclick="closeTeamEditModal()" class="px-4 py-2 bg-gray-800 text-gray-300 rounded-lg hover:bg-gray-700 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Demo data - these would come from AJAX calls in a real app
    let currentMetrics = {
        new_users: { value: 142, growth: 24 },
        total_transactions: { value: 284500, growth: 18 },
        share_volume: { value: 415, growth: 32 },
        platform_fees: { value: 12450, growth: 15 }
    };
    
    let currentStartDate = new Date(Date.now() - 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
    let currentEndDate = new Date().toISOString().split('T')[0];
    
    // Open report modal
    function openReportModal() {
        document.getElementById('generateReportModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        // Set default dates
        document.querySelector('#generateReportModal input[name="start_date"]').value = currentStartDate;
        document.querySelector('#generateReportModal input[name="end_date"]').value = currentEndDate;
    }
    
    // Close report modal
    function closeReportModal() {
        document.getElementById('generateReportModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
    // Update metrics with new date range
    async function updateDateRange(startDate, endDate) {
        currentStartDate = startDate;
        currentEndDate = endDate;
        
        // Show loading state
        showLoading();
        
        try {
            const response = await fetch(`/admin/reports/get-metrics?start_date=${startDate}&end_date=${endDate}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                currentMetrics = result.metrics;
                updateMetrics(currentMetrics);
                
                // Update charts with real data
                if (result.userGrowth) {
                    renderChart('userGrowthChart', result.userGrowth, 'blue', 'users');
                }
                if (result.transactionVolume) {
                    renderChart('transactionVolumeChart', result.transactionVolume, 'green', 'transactions');
                }
            }
        } catch (error) {
            console.error('Error fetching metrics:', error);
        } finally {
            hideLoading();
        }
    }

    // Helper to render chart bars dynamically
    function renderChart(containerId, data, color, unit) {
        const container = document.getElementById(containerId);
        if (!container) return;
        
        const maxValue = data.length > 0 ? Math.max(...data.map(d => d.value)) : 1;
        const safeMaxValue = maxValue || 1;
        
        container.innerHTML = data.map(d => `
            <div class="flex flex-col items-center mx-1 sm:mx-2 h-full justify-end">
                <div 
                    class="w-4 sm:w-6 md:w-8 bg-gradient-to-t from-${color}-500 to-${color}-600 rounded-t-lg transition-all hover:opacity-80 cursor-pointer"
                    style="height: ${(d.value / safeMaxValue) * 85}%"
                    title="${d.value} ${unit}"
                ></div>
                <div class="text-[10px] sm:text-xs text-gray-400 mt-2">${d.label}</div>
            </div>
        `).join('');
    }
    
    // Update metrics display
    function updateMetrics(metrics) {
        // New Users
        document.querySelector('#newUsersCount').textContent = metrics.new_users.value.toLocaleString();
        document.querySelector('#newUsersGrowth').innerHTML = `
            <i class="fas fa-arrow-${metrics.new_users.growth >= 0 ? 'up' : 'down'} mr-1"></i>
            ${Math.abs(metrics.new_users.growth).toFixed(1)}%
        `;
        document.querySelector('#newUsersGrowth').className = `mt-2 sm:mt-3 text-xs ${metrics.new_users.growth >= 0 ? 'text-green-400' : 'text-red-400'}`;
        
        // Total Transactions
        document.querySelector('#totalTransactions').textContent = metrics.total_transactions.value.toLocaleString();
        document.querySelector('#transactionsGrowth').innerHTML = `
            <i class="fas fa-arrow-${metrics.total_transactions.growth >= 0 ? 'up' : 'down'} mr-1"></i>
            ${Math.abs(metrics.total_transactions.growth).toFixed(1)}%
        `;
        document.querySelector('#transactionsGrowth').className = `mt-2 sm:mt-3 text-xs ${metrics.total_transactions.growth >= 0 ? 'text-green-400' : 'text-red-400'}`;
        
        // Share Volume
        document.querySelector('#shareVolume').textContent = metrics.share_volume.value.toLocaleString();
        document.querySelector('#shareGrowth').innerHTML = `
            <i class="fas fa-arrow-${metrics.share_volume.growth >= 0 ? 'up' : 'down'} mr-1"></i>
            ${Math.abs(metrics.share_volume.growth).toFixed(1)}%
        `;
        document.querySelector('#shareGrowth').className = `mt-2 sm:mt-3 text-xs ${metrics.share_volume.growth >= 0 ? 'text-green-400' : 'text-red-400'}`;
        
        // Platform Fees
        document.querySelector('#platformFees').textContent = `$${metrics.platform_fees.value.toLocaleString()}`;
        document.querySelector('#feesGrowth').innerHTML = `
            <i class="fas fa-arrow-${metrics.platform_fees.growth >= 0 ? 'up' : 'down'} mr-1"></i>
            ${Math.abs(metrics.platform_fees.growth).toFixed(1)}%
        `;
        document.querySelector('#feesGrowth').className = `mt-2 sm:mt-3 text-xs ${metrics.platform_fees.growth >= 0 ? 'text-green-400' : 'text-red-400'}`;
    }
    
    // Generate report
    document.getElementById('reportForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Show loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Generating...';
        submitBtn.disabled = true;
        
        const formData = new FormData(this);
        const data = {
            type: formData.get('type'),
            format: formData.get('format'),
            start_date: formData.get('start_date'),
            end_date: formData.get('end_date'),
            name: formData.get('report_name')
        };

        fetch('/admin/reports/generate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                // Trigger download
                window.location.href = `/admin/reports/${result.report_id}/download`;
                closeReportModal();
            } else {
                alert('Error generating report: ' + (result.message || 'Unknown error'));
            }
        })
        .catch(err => {
            console.error(err);
            alert('An error occurred while generating the report');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });
    
    // Quick report buttons - attach listeners directly since we have data-report-type attributes
    document.querySelectorAll('.quick-report-btn').forEach(button => {
        button.addEventListener('click', function() {
            const reportType = this.dataset.reportType || 'user_activity';
            
            // Show loading
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Generating...';
            this.disabled = true;
            
            // Get current date range
            const startDate = currentStartDate;
            const endDate = currentEndDate;
            
            // Call backend to generate report
            fetch('/admin/reports/generate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    type: reportType,
                    format: 'csv',
                    start_date: startDate,
                    end_date: endDate
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`${reportType.replace(/_/g, ' ').toUpperCase()} report generated successfully!`);
                    // Optionally trigger download
                    if (data.file_path) {
                        window.location.href = `/admin/reports/${data.report_id}/download`;
                    }
                } else {
                    alert('Error generating report: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(err => {
                console.error(err);
                alert('An error occurred while generating the report');
            })
            .finally(() => {
                this.innerHTML = originalText;
                this.disabled = false;
            });
        });
    });
    
    // Date range buttons
    document.querySelectorAll('.date-range-btn').forEach(button => {
        button.addEventListener('click', function() {
            const period = this.dataset.period;
            let startDate, endDate;
            
            endDate = new Date().toISOString().split('T')[0];
            
            switch(period) {
                case '7days':
                    startDate = new Date(Date.now() - 7 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
                    break;
                case '30days':
                    startDate = new Date(Date.now() - 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
                    break;
                case 'quarter':
                    startDate = new Date(Date.now() - 90 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
                    break;
                case 'ytd':
                    startDate = new Date(new Date().getFullYear(), 0, 1).toISOString().split('T')[0];
                    break;
                default:
                    startDate = new Date(Date.now() - 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
            }
            
            // Update UI
            document.querySelectorAll('.date-range-btn').forEach(btn => {
                btn.classList.remove('bg-blue-600', 'text-white');
                btn.classList.add('bg-gray-800', 'text-gray-300', 'hover:bg-gray-700');
            });
            this.classList.remove('bg-gray-800', 'text-gray-300', 'hover:bg-gray-700');
            this.classList.add('bg-blue-600', 'text-white');
            
            // Update date inputs
            document.querySelectorAll('input[name="start_date"]').forEach(input => {
                input.value = startDate;
            });
            document.querySelectorAll('input[name="end_date"]').forEach(input => {
                input.value = endDate;
            });
            
            // Update metrics
            updateDateRange(startDate, endDate);
        });
    });
    
    // Loading indicator functions
    function showLoading() {
        const loading = document.createElement('div');
        loading.id = 'loading-overlay';
        loading.className = 'fixed inset-0 bg-gray-900 bg-opacity-75 flex items-center justify-center z-50';
        loading.innerHTML = `
            <div class="text-center">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500 mx-auto"></div>
                <p class="mt-3 text-white">Loading data...</p>
            </div>
        `;
        document.body.appendChild(loading);
    }
    
    function hideLoading() {
        const loading = document.getElementById('loading-overlay');
        if (loading) {
            loading.remove();
        }
    }
    
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Set default date inputs
        document.querySelectorAll('input[name="start_date"]').forEach(input => {
            input.value = currentStartDate;
        });
        document.querySelectorAll('input[name="end_date"]').forEach(input => {
            input.value = currentEndDate;
        });
        
        // Close modal when clicking outside
        document.getElementById('generateReportModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeReportModal();
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeReportModal();
            }
        });
        
        // Add data attributes to date range buttons
        const dateButtons = document.querySelectorAll('.bg-gray-800.hover\\:bg-gray-700.text-gray-300.rounded-lg');
        const periods = ['7days', '30days', 'quarter', 'ytd', 'custom'];
        dateButtons.forEach((button, index) => {
            if (index < periods.length) {
                button.classList.add('date-range-btn');
                button.dataset.period = periods[index];
            }
        });
        // Initialize team edit buttons
        const editButtons = document.querySelectorAll('.edit-team-btn');
        console.log(`Found ${editButtons.length} team edit buttons`);
        
        editButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                try {
                    const teamData = this.getAttribute('data-team');
                    console.log('Clicked edit button, raw data:', teamData);
                    const team = JSON.parse(teamData);
                    openTeamEditModal(team);
                } catch (err) {
                    console.error('Error parsing team data:', err);
                    alert('Could not open edit modal: invalid team data');
                }
            });
        });
        
        // Mark first date button as active
        if (dateButtons.length > 0) {
            dateButtons[0].classList.remove('bg-gray-800', 'text-gray-300', 'hover:bg-gray-700');
            dateButtons[0].classList.add('bg-blue-600', 'text-white');
        }
    });
    function openTeamEditModal(team) {
        console.log('Opening modal for team:', team);
        document.getElementById('editTeamId').value = team.id;
        document.getElementById('editTeamName').value = team.name;
        document.getElementById('editTeamCode').value = team.code;
        document.getElementById('editTeamCity').value = team.city || '';
        document.getElementById('editCurrentValue').value = team.current_value;
        document.getElementById('editTotalShares').value = team.total_shares;
        document.getElementById('editActiveOwners').value = team.active_owners;
        document.getElementById('editAvgValue').value = team.avg_share_value;
        document.getElementById('editGrowth').value = team.growth_30d;
        document.getElementById('editPerformance').value = team.performance_score;
        
        const modal = document.getElementById('teamEditModal');
        modal.classList.remove('hidden');
        console.log('Modal element classes after removal:', modal.className);
    }

    function closeTeamEditModal() {
        document.getElementById('teamEditModal').classList.add('hidden');
    }

    function confirmDeleteTeam(id, code) {
        if (confirm(`Are you sure you want to delete team ${code}? This action cannot be undone.`)) {
            fetch(`/admin/reports/team/${id}/delete`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const row = document.getElementById(`team-row-${id}`);
                    if (row) {
                        row.style.transition = 'opacity 0.5s';
                        row.style.opacity = '0';
                        setTimeout(() => row.remove(), 500);
                    }
                    alert('Team deleted successfully');
                } else {
                    alert('Error deleting team: ' + result.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('An error occurred while deleting the team');
            });
        }
    }

    document.getElementById('teamEditForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const teamId = document.getElementById('editTeamId').value;
        const data = {
            name: document.getElementById('editTeamName').value,
            code: document.getElementById('editTeamCode').value,
            city: document.getElementById('editTeamCity').value,
            current_value: document.getElementById('editCurrentValue').value,
            total_shares: document.getElementById('editTotalShares').value,
            active_owners: document.getElementById('editActiveOwners').value,
            avg_share_value: document.getElementById('editAvgValue').value,
            growth_30d: document.getElementById('editGrowth').value,
            performance_score: document.getElementById('editPerformance').value
        };

        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Saving...';

        fetch(`/admin/reports/team/${teamId}/update`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if(result.success) {
                // Perform in-place DOM update
                const row = document.getElementById(`team-row-${teamId}`);
                if (row) {
                    // Update identifying values
                    row.querySelector('.team-name').textContent = data.code;
                    row.querySelector('.team-full-name').textContent = data.name;
                    
                    // Update numeric values
                    row.querySelector('.team-total-shares').textContent = Number(data.total_shares).toLocaleString();
                    row.querySelector('.team-active-owners').textContent = Number(data.active_owners).toLocaleString();
                    row.querySelector('.team-avg-value').textContent = '$' + Number(data.avg_share_value).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                    
                    // Update growth display
                    const growth = parseFloat(data.growth_30d);
                    const growthContainer = row.querySelector('.team-growth-container');
                    const growthIcon = row.querySelector('.team-growth-icon');
                    const growthValue = row.querySelector('.team-growth-value');
                    
                    growthValue.textContent = Math.abs(growth).toFixed(2);
                    
                    if (growth >= 0) {
                        growthContainer.classList.remove('text-red-400');
                        growthContainer.classList.add('text-green-400');
                        growthIcon.classList.remove('fa-arrow-down');
                        growthIcon.classList.add('fa-arrow-up');
                    } else {
                        growthContainer.classList.remove('text-green-400');
                        growthContainer.classList.add('text-red-400');
                        growthIcon.classList.remove('fa-arrow-up');
                        growthIcon.classList.add('fa-arrow-down');
                    }
                    
                    // Update performance bar
                    const bar = row.querySelector('.team-performance-bar');
                    const barWidth = Math.min(Math.abs(growth) * 5, 100);
                    bar.style.width = barWidth + '%';
                    
                    // Update bar color
                    bar.classList.remove('bg-green-500', 'bg-yellow-500', 'bg-red-500');
                    if (growth > 10) {
                        bar.classList.add('bg-green-500');
                    } else if (growth > 5) {
                        bar.classList.add('bg-yellow-500');
                    } else {
                        bar.classList.add('bg-red-500');
                    }

                    // Update the data-team attribute on the button so subsequent edits use the new data
                    const editBtn = row.querySelector('.edit-team-btn');
                    if (editBtn && result.team) {
                        editBtn.setAttribute('data-team', JSON.stringify(result.team));
                    }
                }
                
                closeTeamEditModal();
                alert('Team stats updated successfully');
            } else {
                alert('Error updating team stats');
            }
        })
        .catch(err => {
            console.error(err);
            alert('An error occurred');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Save Changes';
        });
    });
</script>
@endpush
@endsection
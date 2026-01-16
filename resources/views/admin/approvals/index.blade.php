@extends('layouts.admin')

@section('content')
<div class="py-3 md:py-4 lg:py-6">
    <div class="max-w-7xl mx-auto px-2 sm:px-3 md:px-4 lg:px-6 xl:px-8">
        <!-- Header -->
        <div class="mb-4 md:mb-6 lg:mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 md:gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-white">Approvals Center</h1>
                    <p class="mt-1 text-xs sm:text-sm md:text-base text-gray-400">Review and approve pending requests</p>
                </div>
                <div class="flex items-center space-x-2 md:space-x-3">
                    <div class="relative">
                        <div id="pendingCount" class="flex items-center px-3 py-1.5 md:px-4 md:py-2 bg-gray-800 border border-gray-700 rounded-lg">
                            <i class="fas fa-bell text-yellow-400 mr-1.5 md:mr-2 text-sm md:text-base"></i>
                            <span class="text-white font-medium text-sm md:text-base">0</span>
                            <span class="text-gray-400 ml-1.5 md:ml-2 text-xs md:text-sm">Pending</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 lg:gap-6 mb-4 md:mb-6 lg:mb-8">
            <!-- Pending Approvals -->
            <div class="bg-gray-900 rounded-xl p-3 md:p-4 lg:p-6 border border-yellow-500/30">
                <div class="flex items-center">
                    <div class="p-1.5 md:p-2 lg:p-3 rounded-lg bg-yellow-500/10 flex-shrink-0">
                        <i class="fas fa-clock text-yellow-400 text-base md:text-lg lg:text-xl"></i>
                    </div>
                    <div class="ml-2 md:ml-3 lg:ml-4 flex-1 min-w-0">
                        <p class="text-xs md:text-sm text-gray-400 truncate">Pending Approvals</p>
                        <p id="totalPending" class="text-lg md:text-xl lg:text-2xl font-semibold text-white truncate">{{ $pendingApprovals ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- User Verifications -->
            <div class="bg-gray-900 rounded-xl p-3 md:p-4 lg:p-6 border border-blue-500/30">
                <div class="flex items-center">
                    <div class="p-1.5 md:p-2 lg:p-3 rounded-lg bg-blue-500/10 flex-shrink-0">
                        <i class="fas fa-user-check text-blue-400 text-base md:text-lg lg:text-xl"></i>
                    </div>
                    <div class="ml-2 md:ml-3 lg:ml-4 flex-1 min-w-0">
                        <p class="text-xs md:text-sm text-gray-400 truncate">User Verifications</p>
                        <p id="userVerifications" class="text-lg md:text-xl lg:text-2xl font-semibold text-white truncate">{{ $pendingVerifications ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Share Transfers -->
            <div class="bg-gray-900 rounded-xl p-3 md:p-4 lg:p-6 border border-green-500/30">
                <div class="flex items-center">
                    <div class="p-1.5 md:p-2 lg:p-3 rounded-lg bg-green-500/10 flex-shrink-0">
                        <i class="fas fa-exchange-alt text-green-400 text-base md:text-lg lg:text-xl"></i>
                    </div>
                    <div class="ml-2 md:ml-3 lg:ml-4 flex-1 min-w-0">
                        <p class="text-xs md:text-sm text-gray-400 truncate">Share Transfers</p>
                        <p id="shareTransfers" class="text-lg md:text-xl lg:text-2xl font-semibold text-white truncate">{{ $pendingTransfers ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Share Sales (NEW) -->
            <div class="bg-gray-900 rounded-xl p-3 md:p-4 lg:p-6 border border-purple-500/30">
                <div class="flex items-center">
                    <div class="p-1.5 md:p-2 lg:p-3 rounded-lg bg-purple-500/10 flex-shrink-0">
                        <i class="fas fa-coins text-purple-400 text-base md:text-lg lg:text-xl"></i>
                    </div>
                    <div class="ml-2 md:ml-3 lg:ml-4 flex-1 min-w-0">
                        <p class="text-xs md:text-sm text-gray-400 truncate">Share Sales</p>
                        <p id="shareSales" class="text-lg md:text-xl lg:text-2xl font-semibold text-white truncate">{{ $shareSaleRequests->count() ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Withdrawal Requests -->
            <div class="bg-gray-900 rounded-xl p-3 md:p-4 lg:p-6 border border-red-500/30">
                <div class="flex items-center">
                    <div class="p-1.5 md:p-2 lg:p-3 rounded-lg bg-red-500/10 flex-shrink-0">
                        <i class="fas fa-wallet text-red-400 text-base md:text-lg lg:text-xl"></i>
                    </div>
                    <div class="ml-2 md:ml-3 lg:ml-4 flex-1 min-w-0">
                        <p class="text-xs md:text-sm text-gray-400 truncate">Withdrawal Requests</p>
                        <p id="withdrawalRequests" class="text-lg md:text-xl lg:text-2xl font-semibold text-white truncate">{{ $pendingWithdrawals ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <div class="mb-4 md:mb-6">
            <div class="border-b border-gray-700">
                <nav class="-mb-px flex space-x-2 md:space-x-4 lg:space-x-8 overflow-x-auto pb-1 md:pb-0">
                    <button onclick="loadApprovals('all')" class="whitespace-nowrap py-2 md:py-3 px-1 border-b-2 font-medium text-xs md:text-sm border-blue-500 text-white">
                        <i class="fas fa-list mr-1.5 md:mr-2 text-xs md:text-sm"></i>
                        <span class="hidden xs:inline">All Requests</span>
                        <span class="xs:hidden">All</span>
                    </button>
                    <!-- <button onclick="loadApprovals('user_verification')" class="whitespace-nowrap py-2 md:py-3 px-1 border-b-2 font-medium text-xs md:text-sm border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-600">
                        <i class="fas fa-user-check mr-1.5 md:mr-2 text-xs md:text-sm"></i>
                        <span class="hidden sm:inline">User Verifications</span>
                        <span class="sm:hidden">Users</span>
                    </button> -->
                    <!-- <button onclick="loadApprovals('share_transfer')" class="whitespace-nowrap py-2 md:py-3 px-1 border-b-2 font-medium text-xs md:text-sm border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-600">
                        <i class="fas fa-exchange-alt mr-1.5 md:mr-2 text-xs md:text-sm"></i>
                        <span class="hidden sm:inline">Share Transfers</span>
                        <span class="sm:hidden">Transfers</span>
                    </button> -->
                    <!-- <button onclick="loadApprovals('withdrawal')" class="whitespace-nowrap py-2 md:py-3 px-1 border-b-2 font-medium text-xs md:text-sm border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-600">
                        <i class="fas fa-wallet mr-1.5 md:mr-2 text-xs md:text-sm"></i>
                        <span class="hidden sm:inline">Withdrawals</span>
                        <span class="sm:hidden">Withdraw</span>
                    </button> -->
                </nav>
            </div>
        </div>

        <!-- Approvals Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 md:gap-4 lg:gap-6 mb-4 md:mb-6 lg:mb-8">
            <!-- User Verification Requests -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 md:p-4 lg:p-6">
                <div class="flex items-center justify-between mb-3 md:mb-4">
                    <h3 class="text-base md:text-lg font-semibold text-white">User Verification Requests</h3>
                    <span class="px-1.5 md:px-2 py-0.5 md:py-1 bg-yellow-500/20 text-yellow-300 text-xs font-medium rounded-full">{{ $pendingVerifications ?? 0 }} pending</span>
                </div>
                
                <div id="verificationRequests" class="space-y-3 md:space-y-4">
                    @forelse($verificationRequests ?? [] as $request)
                    <div class="bg-gray-800/50 rounded-lg p-3 md:p-4 hover:bg-gray-800 transition-colors duration-200">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center min-w-0">
                                <div class="flex-shrink-0">
                                    <div class="h-8 w-8 md:h-10 md:w-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                        <span class="text-white font-semibold text-xs md:text-sm">{{ substr($request->user->name, 0, 1) }}</span>
                                    </div>
                                </div>
                                <div class="ml-2 md:ml-3 min-w-0">
                                    <div class="text-xs md:text-sm font-medium text-white truncate">{{ $request->user->name }}</div>
                                    <div class="text-xs text-gray-400 mt-0.5">Submitted {{ $request->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-1 md:space-x-2 ml-2">
                                @if($request->status === 'pending')
                                    <button onclick="approveRequest({{ $request->id }}, 'user_verification')" class="text-green-400 hover:text-green-300 p-1 md:p-1.5 rounded-lg bg-green-500/10 hover:bg-green-500/20 transition-colors flex-shrink-0" title="Approve">
                                        <i class="fas fa-check text-xs md:text-sm"></i>
                                    </button>
                                    <button onclick="rejectRequest({{ $request->id }}, 'user_verification')" class="text-red-400 hover:text-red-300 p-1 md:p-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 transition-colors flex-shrink-0" title="Reject">
                                        <i class="fas fa-times text-xs md:text-sm"></i>
                                    </button>
                                @else
                                    <span class="px-2 py-1 rounded text-[10px] uppercase font-bold {{ $request->status === 'approved' ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-500' }}">
                                        {{ $request->status }}
                                    </span>
                                @endif
                                <button onclick="viewDetails({{ $request->id }})" class="text-blue-400 hover:text-blue-300 p-1 md:p-1.5 rounded-lg bg-blue-500/10 hover:bg-blue-500/20 transition-colors flex-shrink-0" title="View Details">
                                    <i class="fas fa-eye text-xs md:text-sm"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mt-2 md:mt-3 text-xs md:text-sm text-gray-300">
                            <div class="flex items-center justify-between">
                                <span>Email:</span>
                                <span class="text-gray-400 truncate ml-2 max-w-[120px] md:max-w-none">{{ $request->user->email }}</span>
                            </div>
                            <div class="flex items-center justify-between mt-1">
                                <span>ID:</span>
                                <span class="text-green-400 whitespace-nowrap">
                                    <i class="fas fa-check mr-0.5 md:mr-1"></i>
                                    <span class="hidden xs:inline">Submitted</span>
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="fas fa-info-circle text-gray-400 text-xl mb-2"></i>
                        <p class="text-gray-400 text-sm">No verification requests found</p>
                    </div>
                    @endforelse
                </div>
                
                <div class="mt-3 md:mt-4 pt-3 md:pt-4 border-t border-gray-700">
                    <a href="{{ route('admin.kyc.index') }}" class="text-blue-400 hover:text-blue-300 text-xs md:text-sm font-medium flex items-center justify-center">
                        <span>View all user verifications</span>
                        <i class="fas fa-arrow-right ml-1.5 md:mr-2 text-xs md:text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Share Transfer Requests -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 md:p-4 lg:p-6">
                <div class="flex items-center justify-between mb-3 md:mb-4">
                    <h3 class="text-base md:text-lg font-semibold text-white">Share Transfer Requests</h3>
                    <span class="px-1.5 md:px-2 py-0.5 md:py-1 bg-green-500/20 text-green-300 text-xs font-medium rounded-full">{{ $pendingTransfers ?? 0 }} pending</span>
                </div>
                
                <div id="transferRequests" class="space-y-3 md:space-y-4">
                    @forelse($transferRequests ?? [] as $request)
                    <div class="bg-gray-800/50 rounded-lg p-3 md:p-4 hover:bg-gray-800 transition-colors duration-200">
                        <div class="flex items-start justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="text-xs md:text-sm font-medium text-white truncate">Transfer #{{ $request->id }}</div>
                                <div class="text-xs text-gray-400 mt-0.5 truncate">From: {{ $request->user->name }}</div>
                            </div>
                            <div class="flex items-center space-x-1 md:space-x-2 ml-2 flex-shrink-0">
                                @if($request->status === 'pending')
                                    <button onclick="approveRequest({{ $request->id }}, 'share_transfer')" class="text-green-400 hover:text-green-300 p-1 md:p-1.5 rounded-lg bg-green-500/10 hover:bg-green-500/20 transition-colors">
                                        <i class="fas fa-check text-xs md:text-sm"></i>
                                    </button>
                                    <button onclick="rejectRequest({{ $request->id }}, 'share_transfer')" class="text-red-400 hover:text-red-300 p-1 md:p-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 transition-colors">
                                        <i class="fas fa-times text-xs md:text-sm"></i>
                                    </button>
                                @else
                                    <span class="px-2 py-1 rounded text-[10px] uppercase font-bold {{ $request->status === 'approved' ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-500' }}">
                                        {{ $request->status }}
                                    </span>
                                @endif
                                <button onclick="viewDetails({{ $request->id }})" class="text-blue-400 hover:text-blue-300 p-1 md:p-1.5 rounded-lg bg-blue-500/10 hover:bg-blue-500/20 transition-colors">
                                    <i class="fas fa-eye text-xs md:text-sm"></i>
                                </button>
                            </div>
                        </div>
                        @php
                            $details = $request->details ?? [];
                        @endphp
                        <div class="mt-2 md:mt-3">
                            <div class="grid grid-cols-3 gap-2 md:gap-4 text-xs md:text-sm">
                                <div class="min-w-0">
                                    <div class="text-gray-400 truncate">Share ID</div>
                                    <div class="text-white font-medium truncate">{{ $details['share_id'] ?? 'N/A' }}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-400 truncate">Value</div>
                                    <div class="text-white font-medium truncate">${{ number_format($details['share_value'] ?? 0, 2) }}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-400 truncate">To User</div>
                                    <div class="text-white font-medium truncate">User #{{ $details['to_user_id'] ?? 'N/A' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="fas fa-info-circle text-gray-400 text-xl mb-2"></i>
                        <p class="text-gray-400 text-sm">No transfer requests found</p>
                    </div>
                    @endforelse
                </div>
                
                </div>
            </div>

            <!-- Share Sale Requests -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 md:p-4 lg:p-6">
                <div class="flex items-center justify-between mb-3 md:mb-4">
                    <h3 class="text-base md:text-lg font-semibold text-white">Share Sale Requests</h3>
                    <span class="px-1.5 md:px-2 py-0.5 md:py-1 bg-purple-500/20 text-purple-300 text-xs font-medium rounded-full">{{ $shareSaleRequests->count() ?? 0 }} pending</span>
                </div>
                
                <div id="shareSaleRequests" class="space-y-3 md:space-y-4">
                    @forelse($shareSaleRequests ?? [] as $request)
                    <div class="bg-gray-800/50 rounded-lg p-3 md:p-4 hover:bg-gray-800 transition-colors duration-200">
                        <div class="flex items-start justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="text-xs md:text-sm font-medium text-white truncate">Sale Request #{{ $request->id }}</div>
                                <div class="text-xs text-gray-400 mt-0.5 truncate">From: {{ $request->user->name }}</div>
                            </div>
                            <div class="flex items-center space-x-1 md:space-x-2 ml-2 flex-shrink-0">
                                @if($request->status === 'pending')
                                    <button onclick="approveRequest({{ $request->id }}, 'share_sale')" class="text-green-400 hover:text-green-300 p-1 md:p-1.5 rounded-lg bg-green-500/10 hover:bg-green-500/20 transition-colors">
                                        <i class="fas fa-check text-xs md:text-sm"></i>
                                    </button>
                                    <button onclick="rejectRequest({{ $request->id }}, 'share_sale')" class="text-red-400 hover:text-red-300 p-1 md:p-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 transition-colors">
                                        <i class="fas fa-times text-xs md:text-sm"></i>
                                    </button>
                                @else
                                    <span class="px-2 py-1 rounded text-[10px] uppercase font-bold {{ $request->status === 'approved' ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-500' }}">
                                        {{ $request->status }}
                                    </span>
                                @endif
                                <button onclick="viewDetails({{ $request->id }})" class="text-blue-400 hover:text-blue-300 p-1 md:p-1.5 rounded-lg bg-blue-500/10 hover:bg-blue-500/20 transition-colors">
                                    <i class="fas fa-eye text-xs md:text-sm"></i>
                                </button>
                            </div>
                        </div>
                        @php
                            $details = $request->details ?? [];
                        @endphp
                        <div class="mt-2 md:mt-3">
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 md:gap-4 text-xs md:text-sm">
                                <div class="min-w-0">
                                    <div class="text-gray-400 truncate">Team</div>
                                    <div class="text-white font-medium truncate">{{ $details['team_name'] ?? 'N/A' }}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-400 truncate">Quantity</div>
                                    <div class="text-white font-medium truncate">{{ $details['quantity'] ?? 0 }}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-400 truncate">Value</div>
                                    <div class="text-white font-medium truncate">${{ number_format($details['total_value'] ?? 0, 2) }}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-400 truncate">Fee</div>
                                    <div class="text-white font-medium truncate">${{ number_format($details['fee'] ?? 0, 2) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="fas fa-info-circle text-gray-400 text-xl mb-2"></i>
                        <p class="text-gray-400 text-sm">No share sale requests found</p>
                    </div>
                    @endforelse
                </div>
                
                <div class="mt-3 md:mt-4 pt-3 md:pt-4 border-t border-gray-700">
                    <a href="#" onclick="loadMore('share_sale')" class="text-blue-400 hover:text-blue-300 text-xs md:text-sm font-medium flex items-center justify-center">
                        <span>View all sale requests</span>
                        <i class="fas fa-arrow-right ml-1.5 md:ml-2 text-xs md:text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Withdrawal Requests -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 md:p-4 lg:p-6 lg:col-span-2">
                <div class="flex items-center justify-between mb-3 md:mb-4">
                    <h3 class="text-base md:text-lg font-semibold text-white">Withdrawal Requests</h3>
                    <span class="px-1.5 md:px-2 py-0.5 md:py-1 bg-red-500/20 text-red-300 text-xs font-medium rounded-full">{{ $pendingWithdrawals ?? 0 }} pending</span>
                </div>
                
                <div class="overflow-x-auto -mx-3 md:mx-0">
                    <div class="inline-block min-w-full align-middle">
                        <table class="min-w-full divide-y divide-gray-700">
                            <thead class="bg-gray-800">
                                <tr>
                                    <th scope="col" class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Request ID</th>
                                    <th scope="col" class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">User</th>
                                    <th scope="col" class="hidden md:table-cell px-3 lg:px-4 xl:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Method</th>
                                    <th scope="col" class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Amount</th>
                                    <th scope="col" class="hidden lg:table-cell px-4 xl:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Date</th>
                                    <th scope="col" class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="withdrawalRequestsTable" class="divide-y divide-gray-700">
                                @forelse($withdrawalRequests ?? [] as $withdrawal)
                                <tr class="hover:bg-gray-800/50 transition-colors duration-150">
                                    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
                                        <div class="text-xs md:text-sm font-mono text-blue-300">W{{ $withdrawal->id }}</div>
                                    </td>
                                    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
                                        <div class="flex items-center min-w-0">
                                            <div class="flex-shrink-0 h-5 w-5 md:h-6 md:w-6 rounded-full bg-blue-500 flex items-center justify-center text-xs text-white">
                                                {{ substr($withdrawal->user->name, 0, 1) }}
                                            </div>
                                            <div class="ml-1.5 md:ml-2 min-w-0">
                                                <div class="text-xs md:text-sm text-gray-300 truncate max-w-[100px] md:max-w-none">{{ $withdrawal->user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="hidden md:table-cell px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="p-0.5 md:p-1 rounded bg-blue-500/10 mr-1.5 md:mr-2 flex-shrink-0">
                                                <i class="fas fa-university text-blue-400 text-xs"></i>
                                            </div>
                                            <span class="text-xs md:text-sm text-gray-300 whitespace-nowrap">Bank Transfer</span>
                                        </div>
                                    </td>
                                    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
                                        <div class="text-xs md:text-sm font-medium text-white">${{ number_format($withdrawal->amount, 2) }}</div>
                                    </td>
                                    <td class="hidden lg:table-cell px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm text-gray-300">
                                        {{ $withdrawal->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
                                        <div class="flex items-center space-x-1 md:space-x-2">
                                            <button onclick="approveWithdrawal({{ $withdrawal->id }})" class="text-green-400 hover:text-green-300 px-1.5 py-0.5 md:px-2 md:py-1 rounded text-xs bg-green-500/10 hover:bg-green-500/20 transition-colors whitespace-nowrap">
                                                <span class="hidden xs:inline">Approve</span>
                                                <span class="xs:hidden">✓</span>
                                            </button>
                                            <button onclick="rejectWithdrawal({{ $withdrawal->id }})" class="text-red-400 hover:text-red-300 px-1.5 py-0.5 md:px-2 md:py-1 rounded text-xs bg-red-500/10 hover:bg-red-500/20 transition-colors whitespace-nowrap">
                                                <span class="hidden xs:inline">Reject</span>
                                                <span class="xs:hidden">✕</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                                        <i class="fas fa-check-circle text-green-400 text-xl mb-2"></i>
                                        <p class="text-sm">No pending withdrawal requests</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bulk Actions -->
        <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 md:p-4 lg:p-6">
            <h3 class="text-base md:text-lg font-semibold text-white mb-3 md:mb-4">Bulk Approval Actions</h3>
            <form id="bulkActionForm">
                @csrf
                <div class="flex flex-col sm:flex-row gap-3 md:gap-4">
                    <div class="flex-1 min-w-0">
                        <select id="bulkActionSelect" name="action" class="w-full px-2 py-1.5 md:px-3 md:py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select action for selected items...</option>
                            <option value="approve_all">Approve All Selected</option>
                            <option value="reject_all">Reject All Selected</option>
                            <option value="hold_all">Put on Hold</option>
                            <option value="request_info">Request More Information</option>
                        </select>
                    </div>
                    <div class="flex items-center space-x-2 md:space-x-3 flex-shrink-0">
                        <button type="button" onclick="applyBulkAction()" class="px-2 py-1.5 md:px-3 md:py-2 bg-green-600 hover:bg-green-700 text-white text-xs md:text-sm font-medium rounded-lg transition-colors duration-200 whitespace-nowrap">
                            <i class="fas fa-check mr-1 md:mr-2 text-xs md:text-sm"></i>
                            Apply Action
                        </button>
                        <button type="button" onclick="clearSelection()" class="px-2 py-1.5 md:px-3 md:py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 text-xs md:text-sm font-medium rounded-lg transition-colors duration-200 whitespace-nowrap">
                            Clear Selection
                        </button>
                    </div>
                </div>
                <div class="mt-3">
                    <textarea id="bulkNotes" name="notes" placeholder="Optional notes..." class="w-full px-2 py-1.5 md:px-3 md:py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 placeholder-gray-500" rows="2"></textarea>
                </div>
                <div id="selectedItems" class="mt-3 space-y-2 hidden">
                    <div class="text-xs text-gray-400">Selected items:</div>
                    <div id="selectedList" class="flex flex-wrap gap-2"></div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Approval Detail Modal -->
<div id="approvalDetailModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 pb-20 px-2 sm:px-3 md:px-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeDetailModal()"></div>
        <div class="relative bg-gray-900 rounded-xl border border-gray-700 w-full max-w-2xl mx-auto transform transition-all">
            <div class="p-3 md:p-4 lg:p-6">
                <div class="flex items-center justify-between mb-4 md:mb-6">
                    <h3 class="text-lg md:text-xl font-semibold text-white">Approval Details</h3>
                    <button type="button" onclick="closeDetailModal()" class="text-gray-400 hover:text-white">
                        <i class="fas fa-times text-base md:text-lg"></i>
                    </button>
                </div>
                
                <div id="modalContent" class="space-y-4 md:space-y-6">
                    <!-- Content will be loaded via AJAX -->
                    <div class="text-center py-8">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mx-auto"></div>
                        <p class="mt-3 text-gray-400">Loading details...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let selectedApprovals = new Set();
    
    // Load approvals by type
    function loadApprovals(type) {
        fetch(`/admin/approvals/type/${type}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update UI with approvals
                    console.log('Loaded approvals:', data.approvals);
                }
            })
            .catch(error => console.error('Error loading approvals:', error));
    }
    
    // View approval details
    function viewDetails(approvalId) {
        const modal = document.getElementById('approvalDetailModal');
        const modalContent = document.getElementById('modalContent');
        
        // Show loading state
        modalContent.innerHTML = `
            <div class="text-center py-8">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mx-auto"></div>
                <p class="mt-3 text-gray-400">Loading details...</p>
            </div>
        `;
        
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        // Load approval details
        fetch(`/admin/approvals/${approvalId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const approval = data.approval;
                    modalContent.innerHTML = `
                        <!-- Request Info -->
                        <div class="bg-gray-800/50 rounded-lg p-3 md:p-4">
                            <h4 class="text-base md:text-lg font-medium text-white mb-2 md:mb-3">Request Information</h4>
                            <div class="grid grid-cols-1 xs:grid-cols-2 gap-2 md:gap-3">
                                <div class="min-w-0">
                                    <div class="text-xs md:text-sm text-gray-400 truncate">Request ID</div>
                                    <div class="text-white font-medium text-sm md:text-base truncate">APP-${approval.id}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs md:text-sm text-gray-400 truncate">Type</div>
                                    <div class="text-white font-medium text-sm md:text-base truncate">${approval.type.replace('_', ' ').toUpperCase()}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs md:text-sm text-gray-400 truncate">Submitted</div>
                                    <div class="text-white font-medium text-sm md:text-base truncate">${new Date(approval.created_at).toLocaleDateString()}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs md:text-sm text-gray-400 truncate">Status</div>
                                    <div class="text-yellow-300 font-medium text-sm md:text-base truncate">${approval.status.toUpperCase()}</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- User Info -->
                        <div class="bg-gray-800/50 rounded-lg p-3 md:p-4">
                            <h4 class="text-base md:text-lg font-medium text-white mb-2 md:mb-3">User Information</h4>
                            <div class="grid grid-cols-1 xs:grid-cols-2 gap-2 md:gap-3">
                                <div class="min-w-0">
                                    <div class="text-xs md:text-sm text-gray-400 truncate">Name</div>
                                    <div class="text-white font-medium text-sm md:text-base truncate">${approval.user.name}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs md:text-sm text-gray-400 truncate">Email</div>
                                    <div class="text-white font-medium text-sm md:text-base truncate">${approval.user.email}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs md:text-sm text-gray-400 truncate">User ID</div>
                                    <div class="text-white font-medium text-sm md:text-base truncate">${approval.user.id}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs md:text-sm text-gray-400 truncate">Verified</div>
                                    <div class="text-white font-medium text-sm md:text-base truncate">${approval.user.email_verified_at ? 'Yes' : 'No'}</div>
                                </div>
                            </div>
                        </div>
                        
                         <!-- Request Details -->
                         <div class="bg-gray-800/50 rounded-lg p-3 md:p-4">
                             <h4 class="text-base md:text-lg font-medium text-white mb-2 md:mb-3">Request Details</h4>
                             @if(true) {{-- Blade check is not possible here as it's JS, but we can use JS conditional --}}
                             <div id="documentContainer">
                                 ${approval.type === 'user_verification' && approval.details.document_path ? `
                                     <div class="mb-4">
                                         <p class="text-xs text-gray-400 mb-2">Uploaded Identity Document:</p>
                                         <div class="rounded-lg overflow-hidden border border-gray-700 bg-black">
                                             <img src="/storage/${approval.details.document_path}" class="w-full h-auto max-h-[400px] object-contain mx-auto" alt="KYC Document">
                                         </div>
                                         <div class="mt-2 text-center">
                                             <a href="/storage/${approval.details.document_path}" target="_blank" class="text-blue-400 hover:text-blue-300 text-xs font-medium">
                                                 <i class="fas fa-external-link-alt mr-1"></i> Open in new tab
                                             </a>
                                         </div>
                                     </div>
                                 ` : `
                                     <div class="bg-gray-900 rounded p-3">
                                         <pre class="text-xs text-gray-300 whitespace-pre-wrap">${JSON.stringify(approval.details || {}, null, 2)}</pre>
                                     </div>
                                 `}
                             </div>
                             @endif
                         </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex flex-col xs:flex-row justify-end space-y-2 xs:space-y-0 xs:space-x-2 md:space-x-3 pt-3 md:pt-4">
                            <button type="button" onclick="requestMoreInfo(${approval.id})" class="px-2 py-1.5 md:px-3 md:py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 text-xs md:text-sm rounded-lg transition-colors duration-200 whitespace-nowrap">
                                Request More Info
                            </button>
                            <button type="button" onclick="rejectRequest(${approval.id}, '${approval.type}')" class="px-2 py-1.5 md:px-3 md:py-2 bg-red-600 hover:bg-red-700 text-white text-xs md:text-sm rounded-lg transition-colors duration-200 whitespace-nowrap">
                                <i class="fas fa-times mr-1 md:mr-2 text-xs md:text-sm"></i>
                                Reject
                            </button>
                            <button type="button" onclick="approveRequest(${approval.id}, '${approval.type}')" class="px-2 py-1.5 md:px-3 md:py-2 bg-green-600 hover:bg-green-700 text-white text-xs md:text-sm rounded-lg transition-colors duration-200 whitespace-nowrap">
                                <i class="fas fa-check mr-1 md:mr-2 text-xs md:text-sm"></i>
                                Approve
                            </button>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error loading approval details:', error);
                modalContent.innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-exclamation-triangle text-red-400 text-2xl mb-3"></i>
                        <p class="text-red-300">Failed to load approval details</p>
                        <button onclick="closeDetailModal()" class="mt-4 px-4 py-2 bg-gray-700 text-gray-300 rounded-lg">
                            Close
                        </button>
                    </div>
                `;
            });
    }
    
    // Close detail modal
    function closeDetailModal() {
        document.getElementById('approvalDetailModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
    // Approve request
    function approveRequest(approvalId, type) {
        if (confirm('Are you sure you want to approve this request?')) {
            fetch(`/admin/approvals/${approvalId}/approve`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ type: type })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Request approved successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to approve request');
            });
        }
    }
    
    // Reject request
    function rejectRequest(approvalId, type) {
        if (confirm('Are you sure you want to reject this request?')) {
            fetch(`/admin/approvals/${approvalId}/reject`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ type: type })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Request rejected successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to reject request');
            });
        }
    }
    
    // Request more information
    function requestMoreInfo(approvalId) {
        const notes = prompt('Enter additional information needed from the user:');
        if (notes) {
            fetch(`/admin/approvals/${approvalId}/request-info`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ notes: notes })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Information request sent to user!');
                    closeDetailModal();
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to send information request');
            });
        }
    }
    
    // Approve withdrawal (specific for withdrawals)
    function approveWithdrawal(withdrawalId) {
        if (confirm('Are you sure you want to approve this withdrawal?')) {
            fetch(`/admin/wallet/withdrawal/${withdrawalId}/approve`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Withdrawal approved successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to approve withdrawal');
            });
        }
    }
    
    // Reject withdrawal
    function rejectWithdrawal(withdrawalId) {
        if (confirm('Are you sure you want to reject this withdrawal?')) {
            fetch(`/admin/wallet/withdrawal/${withdrawalId}/reject`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Withdrawal rejected successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to reject withdrawal');
            });
        }
    }
    
    // Bulk actions
    function applyBulkAction() {
        const action = document.getElementById('bulkActionSelect').value;
        const notes = document.getElementById('bulkNotes').value;
        
        if (!action) {
            alert('Please select an action');
            return;
        }
        
        if (selectedApprovals.size === 0) {
            alert('Please select at least one item');
            return;
        }
        
        if (confirm(`Are you sure you want to ${action.replace('_', ' ')} ${selectedApprovals.size} item(s)?`)) {
            fetch('/admin/approvals/bulk-action', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: action,
                    ids: Array.from(selectedApprovals),
                    notes: notes
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to apply bulk action');
            });
        }
    }
    
    function clearSelection() {
        selectedApprovals.clear();
        updateSelectedDisplay();
    }
    
    function updateSelectedDisplay() {
        const selectedList = document.getElementById('selectedList');
        const selectedItems = document.getElementById('selectedItems');
        
        if (selectedApprovals.size > 0) {
            selectedItems.classList.remove('hidden');
            selectedList.innerHTML = Array.from(selectedApprovals).map(id => 
                `<span class="px-2 py-1 bg-blue-500/20 text-blue-300 text-xs rounded-full">#${id}</span>`
            ).join('');
        } else {
            selectedItems.classList.add('hidden');
        }
    }
    
    // Add selection toggling for checkboxes (you'll need to add checkboxes to your HTML)
    function toggleSelection(approvalId, element) {
        if (selectedApprovals.has(approvalId)) {
            selectedApprovals.delete(approvalId);
            element.classList.remove('bg-blue-500/20');
        } else {
            selectedApprovals.add(approvalId);
            element.classList.add('bg-blue-500/20');
        }
        updateSelectedDisplay();
    }
    
    // Load stats on page load
    document.addEventListener('DOMContentLoaded', function() {
        fetch('/admin/approvals/stats')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const stats = data.stats;
                    document.getElementById('totalPending').textContent = stats.total_pending;
                    document.getElementById('userVerifications').textContent = stats.user_verifications;
                    document.getElementById('shareTransfers').textContent = stats.share_transfers;
                    document.getElementById('shareSales').textContent = stats.share_sales;
                    document.getElementById('withdrawalRequests').textContent = stats.withdrawals;
                    
                    // Update pending count
                    const pendingCount = document.querySelector('#pendingCount span');
                    pendingCount.textContent = stats.total_pending;
                }
            })
            .catch(error => console.error('Error loading stats:', error));
    });
    
    // Close modal when clicking outside
    document.getElementById('approvalDetailModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDetailModal();
        }
    });
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDetailModal();
        }
    });
</script>
@endpush
@endsection
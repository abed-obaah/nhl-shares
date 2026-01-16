@extends('layouts.admin')

@section('content')
<div class="py-3 md:py-4 lg:py-6">
    <div class="max-w-7xl mx-auto px-2 sm:px-3 md:px-4 lg:px-6 xl:px-8">
        <!-- Header -->
        <div class="mb-4 md:mb-6 lg:mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 md:gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-white">Wallet Operations</h1>
                    <p class="mt-1 text-xs sm:text-sm md:text-base text-gray-400">Manage platform wallets and transactions</p>
                </div>
                <div class="flex items-center space-x-2 md:space-x-3">
                    <button onclick="openTransactionModal()" class="px-3 py-1.5 md:px-4 md:py-2 bg-green-600 hover:bg-green-700 text-white text-xs md:text-sm font-medium rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-plus mr-1 md:mr-2 text-xs md:text-sm"></i>
                        <span class="hidden xs:inline">New Transaction</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Wallet Summary -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4 lg:gap-6 mb-4 md:mb-6 lg:mb-8">
            <!-- Platform Wallet -->
            <div class="bg-gray-900 rounded-xl p-3 md:p-4 lg:p-6 border border-gray-700 md:col-span-2 lg:col-span-2">
                <h3 class="text-base md:text-lg font-semibold text-white mb-3 md:mb-4">Platform Wallet</h3>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                    <div class="flex-1">
                        <div class="text-xl sm:text-2xl md:text-3xl font-bold text-white">${{ number_format($platformBalance, 2) }}</div>
                        <div class="text-xs md:text-sm text-gray-400 mt-0.5">Total Balance</div>
                    </div>
                    <div class="text-right">
                        <div class="text-green-400 text-xs md:text-sm font-medium">
                            <i class="fas fa-wallet mr-1"></i>
                            {{ $activeWalletsCount }} Active Wallets
                        </div>
                        <div class="text-gray-400 text-xs mt-0.5">Updated just now</div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 xs:grid-cols-2 gap-3 md:gap-4 mt-4 md:mt-6">
                    <div class="bg-gray-800/50 rounded-lg p-2 md:p-3">
                        <div class="text-xs md:text-sm text-gray-400">Available</div>
                        <div class="text-base md:text-lg font-semibold text-white">${{ number_format($platformAvailable, 2) }}</div>
                    </div>
                    <div class="bg-gray-800/50 rounded-lg p-2 md:p-3">
                        <div class="text-xs md:text-sm text-gray-400">In Escrow</div>
                        <div class="text-base md:text-lg font-semibold text-white">${{ number_format($platformEscrow, 2) }}</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gray-900 rounded-xl p-3 md:p-4 lg:p-6 border border-gray-700">
                <h3 class="text-base md:text-lg font-semibold text-white mb-3 md:mb-4">Quick Actions</h3>
                <div class="space-y-2 md:space-y-3">
                    <button onclick="openTransactionModal('deposit')" class="w-full flex items-center justify-between p-2 md:p-3 bg-blue-500/10 hover:bg-blue-500/20 rounded-lg transition-colors duration-200">
                        <div class="flex items-center">
                            <div class="p-1.5 md:p-2 rounded-lg bg-blue-500/20 mr-2 md:mr-3">
                                <i class="fas fa-plus text-blue-400 text-xs md:text-sm"></i>
                            </div>
                            <span class="text-gray-300 text-sm md:text-base">Add Funds</span>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400 text-xs md:text-sm"></i>
                    </button>
                    <button onclick="openTransactionModal('withdrawal')" class="w-full flex items-center justify-between p-2 md:p-3 bg-green-500/10 hover:bg-green-500/20 rounded-lg transition-colors duration-200">
                        <div class="flex items-center">
                            <div class="p-1.5 md:p-2 rounded-lg bg-green-500/20 mr-2 md:mr-3">
                                <i class="fas fa-download text-green-400 text-xs md:text-sm"></i>
                            </div>
                            <span class="text-gray-300 text-sm md:text-base">Withdraw</span>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400 text-xs md:text-sm"></i>
                    </button>
                    <button onclick="openTransactionModal('transfer')" class="w-full flex items-center justify-between p-2 md:p-3 bg-purple-500/10 hover:bg-purple-500/20 rounded-lg transition-colors duration-200">
                        <div class="flex items-center">
                            <div class="p-1.5 md:p-2 rounded-lg bg-purple-500/20 mr-2 md:mr-3">
                                <i class="fas fa-exchange-alt text-purple-400 text-xs md:text-sm"></i>
                            </div>
                            <span class="text-gray-300 text-sm md:text-base">Transfer</span>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400 text-xs md:text-sm"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-gray-900 rounded-xl border border-gray-700 overflow-hidden mb-4 md:mb-6 lg:mb-8">
            <div class="px-3 md:px-4 lg:px-6 py-2 md:py-3 lg:py-4 border-b border-gray-700">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 md:gap-3">
                    <h2 class="text-base md:text-lg font-semibold text-white">Recent Transactions</h2>
                    <div class="flex items-center space-x-2 md:space-x-3">
                        <select id="filterType" class="px-2 py-1.5 md:px-3 md:py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Types</option>
                            <option value="deposit" {{ request('type') == 'deposit' ? 'selected' : '' }}>Deposit</option>
                            <option value="withdrawal" {{ request('type') == 'withdrawal' ? 'selected' : '' }}>Withdrawal</option>
                            <option value="transfer" {{ request('type') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                            <option value="fee" {{ request('type') == 'fee' ? 'selected' : '' }}>Fee</option>
                        </select>
                        <button onclick="filterTransactions()" class="px-2 py-1.5 md:px-3 md:py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 text-xs md:text-sm font-medium rounded-lg transition-colors duration-200">
                            Filter
                        </button>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <div class="inline-block min-w-full align-middle">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-800">
                            <tr>
                                <th scope="col" class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Transaction ID</th>
                                <th scope="col" class="hidden sm:table-cell px-3 lg:px-4 xl:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">User</th>
                                <th scope="col" class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Type</th>
                                <th scope="col" class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Amount</th>
                                <th scope="col" class="hidden lg:table-cell px-4 xl:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Date</th>
                                <th scope="col" class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Status</th>
                                <th scope="col" class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700" id="transactionsTable">
                            @foreach($recentTransactions as $transaction)
                            <tr class="hover:bg-gray-800/50 transition-colors duration-150">
                                <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
                                    <div class="text-xs md:text-sm font-mono text-blue-300">{{ $transaction->transaction_id }}</div>
                                </td>
                                <td class="hidden sm:table-cell px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-5 w-5 md:h-6 md:w-6 rounded-full bg-blue-500 flex items-center justify-center text-xs text-white">
                                            {{ strtoupper(substr($transaction->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div class="ml-2">
                                            <div class="text-xs md:text-sm text-gray-300 truncate max-w-[120px] lg:max-w-none">{{ $transaction->user->email ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
                                    @php
                                        $icons = [
                                            'deposit' => ['fa-arrow-down', 'text-green-400', 'bg-green-500/10'],
                                            'withdrawal' => ['fa-arrow-up', 'text-red-400', 'bg-red-500/10'],
                                            'transfer' => ['fa-exchange-alt', 'text-blue-400', 'bg-blue-500/10'],
                                            'fee' => ['fa-percentage', 'text-yellow-400', 'bg-yellow-500/10'],
                                            'bonus' => ['fa-gift', 'text-pink-400', 'bg-pink-500/10'],
                                            'refund' => ['fa-redo', 'text-purple-400', 'bg-purple-500/10']
                                        ];
                                        $icon = $icons[$transaction->type] ?? $icons['transfer'];
                                    @endphp
                                    <div class="flex items-center">
                                        <div class="p-1 md:p-1.5 rounded-lg {{ $icon[2] }} mr-1 md:mr-2">
                                            <i class="fas {{ $icon[0] }} {{ $icon[1] }} text-xs"></i>
                                        </div>
                                        <span class="text-xs md:text-sm text-gray-300 capitalize hidden xs:inline">{{ $transaction->type }}</span>
                                        <span class="text-xs md:text-sm text-gray-300 capitalize xs:hidden">{{ substr($transaction->type, 0, 1) }}</span>
                                    </div>
                                </td>
                                <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
                                    <div class="text-xs md:text-sm font-medium {{ $transaction->type === 'deposit' ? 'text-green-400' : ($transaction->type === 'withdrawal' ? 'text-red-400' : 'text-white') }}">
                                        {{ $transaction->type === 'deposit' ? '+' : ($transaction->type === 'withdrawal' ? '-' : '') }}${{ number_format($transaction->amount, 2) }}
                                    </div>
                                </td>
                                <td class="hidden lg:table-cell px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm text-gray-300">
                                    {{ $transaction->created_at->format('M d, H:i') }}
                                </td>
                                <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
                                    @if($transaction->status === 'pending')
                                    <span class="px-1.5 md:px-2 py-0.5 inline-flex text-xs leading-4 md:leading-5 font-semibold rounded-full bg-yellow-500/20 text-yellow-300">
                                        <span class="hidden sm:inline">Pending</span>
                                        <span class="sm:hidden">Pend</span>
                                    </span>
                                    @elseif($transaction->status === 'failed' || $transaction->status === 'rejected')
                                    <span class="px-1.5 md:px-2 py-0.5 inline-flex text-xs leading-4 md:leading-5 font-semibold rounded-full bg-red-500/20 text-red-300">
                                        <span class="hidden sm:inline">{{ ucfirst($transaction->status) }}</span>
                                        <span class="sm:hidden">{{ substr(ucfirst($transaction->status), 0, 1) }}</span>
                                    </span>
                                    @else
                                    <span class="px-1.5 md:px-2 py-0.5 inline-flex text-xs leading-4 md:leading-5 font-semibold rounded-full bg-green-500/20 text-green-300">
                                        <span class="hidden sm:inline">{{ ucfirst($transaction->status) }}</span>
                                        <span class="sm:hidden">{{ substr(ucfirst($transaction->status), 0, 1) }}</span>
                                    </span>
                                    @endif
                                </td>
                                <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm font-medium">
                                    <div class="flex items-center space-x-1 md:space-x-2">
                                        <button onclick="viewTransaction({{ $transaction->id }})" class="text-blue-400 hover:text-blue-300 p-0.5 md:p-1" title="View details">
                                            <i class="fas fa-eye text-xs md:text-sm"></i>
                                        </button>
                                        @if($transaction->type === 'withdrawal' && $transaction->status === 'pending')
                                        <button onclick="approveWithdrawal({{ $transaction->id }})" class="text-green-400 hover:text-green-300 p-0.5 md:p-1" title="Approve">
                                            <i class="fas fa-check text-xs md:text-sm"></i>
                                        </button>
                                        <button onclick="rejectWithdrawal({{ $transaction->id }})" class="text-red-400 hover:text-red-300 p-0.5 md:p-1" title="Reject">
                                            <i class="fas fa-times text-xs md:text-sm"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            @if($recentTransactions->isEmpty())
                            <tr>
                                <td colspan="7" class="px-2 md:px-3 lg:px-4 xl:px-6 py-4 text-center text-gray-400 text-sm">
                                    No transactions found
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="px-3 md:px-4 lg:px-6 py-2 md:py-3 border-t border-gray-700">
                <a href="#" class="text-blue-400 hover:text-blue-300 text-xs md:text-sm font-medium flex items-center justify-between">
                    <span>View all transactions</span>
                    <i class="fas fa-arrow-right ml-1 md:ml-2 text-xs md:text-sm"></i>
                </a>
            </div>
        </div>

        <!-- Wallet Analytics -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4 lg:gap-6">
            <!-- Daily Volume -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 md:p-4 lg:p-6">
                <h3 class="text-base md:text-lg font-semibold text-white mb-3 md:mb-4">Daily Volume</h3>
                <div class="space-y-3 md:space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="text-gray-400 text-sm md:text-base">Deposits</div>
                        <div class="text-green-400 font-medium text-sm md:text-base">+${{ number_format($dailyDeposits, 2) }}</div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="text-gray-400 text-sm md:text-base">Withdrawals</div>
                        <div class="text-red-400 font-medium text-sm md:text-base">-${{ number_format($dailyWithdrawals, 2) }}</div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="text-gray-400 text-sm md:text-base">Fees Collected</div>
                        <div class="text-yellow-400 font-medium text-sm md:text-base">+${{ number_format($dailyFees, 2) }}</div>
                    </div>
                    <div class="pt-3 md:pt-4 border-t border-gray-700">
                        <div class="flex items-center justify-between">
                            <div class="text-gray-400 text-sm md:text-base">Net Flow</div>
                            <div class="text-white font-bold text-sm md:text-base">+${{ number_format($dailyDeposits - $dailyWithdrawals, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Actions -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 md:p-4 lg:p-6">
                <h3 class="text-base md:text-lg font-semibold text-white mb-3 md:mb-4">Pending Actions</h3>
                <div class="space-y-2 md:space-y-3">
                    @foreach($pendingWithdrawals as $withdrawal)
                    <div class="flex items-center justify-between p-2 md:p-3 bg-gray-800/50 rounded-lg">
                        <div class="flex items-center min-w-0">
                            <div class="p-1.5 md:p-2 rounded-lg bg-yellow-500/10 mr-2 md:mr-3 flex-shrink-0">
                                <i class="fas fa-clock text-yellow-400 text-xs md:text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs md:text-sm text-white truncate">{{ $withdrawal->transaction_id }}</div>
                                <div class="text-xs text-gray-400 mt-0.5">${{ number_format($withdrawal->amount, 2) }} • {{ $withdrawal->user->email ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-1 md:space-x-2 flex-shrink-0 ml-2">
                            <button onclick="approveWithdrawal({{ $withdrawal->id }})" class="text-green-400 hover:text-green-300 p-0.5 md:p-1">
                                <i class="fas fa-check text-xs md:text-sm"></i>
                            </button>
                            <button onclick="rejectWithdrawal({{ $withdrawal->id }})" class="text-red-400 hover:text-red-300 p-0.5 md:p-1">
                                <i class="fas fa-times text-xs md:text-sm"></i>
                            </button>
                        </div>
                    </div>
                    @endforeach
                    @if($pendingWithdrawals->isEmpty())
                    <div class="text-center py-4 text-gray-500 text-sm">
                        No pending withdrawals
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- New Transaction Modal -->
<div id="newTransactionModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 pb-20 px-2 sm:px-3 md:px-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeTransactionModal()"></div>
        <div class="relative bg-gray-900 rounded-xl border border-gray-700 w-full max-w-md mx-auto transform transition-all">
            <div class="p-3 md:p-4 lg:p-6">
                <div class="flex items-center justify-between mb-4 md:mb-6">
                    <h3 class="text-lg md:text-xl font-semibold text-white">New Transaction</h3>
                    <button type="button" onclick="closeTransactionModal()" class="text-gray-400 hover:text-white">
                        <i class="fas fa-times text-base md:text-lg"></i>
                    </button>
                </div>
                
                <form id="transactionForm" class="space-y-3 md:space-y-4" onsubmit="submitTransaction(event)">
                    @csrf
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Transaction Type</label>
                        <select id="transactionType" name="type" class="w-full px-2 py-1.5 md:px-3 md:py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">Select Type</option>
                            <option value="deposit">Deposit</option>
                            <option value="withdrawal">Withdrawal</option>
                            <option value="transfer">Transfer</option>
                            <option value="fee">Fee Adjustment</option>
                            <option value="bonus">Bonus</option>
                            <option value="refund">Refund</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Amount ($)</label>
                        <input type="number" step="0.01" min="0.01" name="amount" class="w-full px-2 py-1.5 md:px-3 md:py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="0.00" required>
                    </div>
                    
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">User Email</label>
                        <input type="email" id="userEmail" name="user_email" class="w-full px-2 py-1.5 md:px-3 md:py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="user@example.com" required>
                        <div id="userInfo" class="mt-2 hidden">
                            <div class="text-xs text-green-400" id="userInfoText"></div>
                        </div>
                    </div>
                    
                    <div id="relatedUserField" class="hidden">
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">To User Email</label>
                        <input type="email" id="relatedUserEmail" name="related_user_email" class="w-full px-2 py-1.5 md:px-3 md:py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="recipient@example.com">
                    </div>
                    
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Description</label>
                        <textarea rows="2" name="description" class="w-full px-2 py-1.5 md:px-3 md:py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-2 md:space-x-3 pt-3 md:pt-4">
                        <button type="button" onclick="closeTransactionModal()" class="px-2 py-1.5 md:px-4 md:py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 text-xs md:text-sm rounded-lg transition-colors duration-200">
                            Cancel
                        </button>
                        <button type="submit" id="submitBtn" class="px-2 py-1.5 md:px-4 md:py-2 bg-green-600 hover:bg-green-700 text-white text-xs md:text-sm rounded-lg transition-colors duration-200">
                            Create Transaction
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Modal functions
    function openTransactionModal(type = '') {
        document.getElementById('newTransactionModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        if (type) {
            document.getElementById('transactionType').value = type;
            toggleRelatedUserField();
        }
    }
    
    function closeTransactionModal() {
        document.getElementById('newTransactionModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
        document.getElementById('transactionForm').reset();
        document.getElementById('userInfo').classList.add('hidden');
        document.getElementById('relatedUserField').classList.add('hidden');
    }
    
    // Toggle related user field based on transaction type
    function toggleRelatedUserField() {
        const type = document.getElementById('transactionType').value;
        const relatedField = document.getElementById('relatedUserField');
        
        if (type === 'transfer') {
            relatedField.classList.remove('hidden');
            document.getElementById('relatedUserEmail').required = true;
        } else {
            relatedField.classList.add('hidden');
            document.getElementById('relatedUserEmail').required = false;
        }
    }
    
    // Check user existence on email input
    document.getElementById('userEmail').addEventListener('blur', function() {
        const email = this.value;
        if (email.includes('@')) {
            checkUser(email);
        }
    });
    
    function checkUser(email) {
        fetch('/admin/wallet/get-user', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email: email })
        })
        .then(response => response.json())
        .then(data => {
            const userInfo = document.getElementById('userInfo');
            const userInfoText = document.getElementById('userInfoText');
            
            if (data.success) {
                userInfo.classList.remove('hidden');
                userInfoText.innerHTML = `✓ ${data.user.name} - Balance: $${parseFloat(data.user.wallet.balance).toFixed(2)}`;
                userInfoText.className = 'text-xs text-green-400';
            } else {
                userInfo.classList.remove('hidden');
                userInfoText.innerHTML = `✗ User not found`;
                userInfoText.className = 'text-xs text-red-400';
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
    
    // Submit transaction form
    function submitTransaction(event) {
        event.preventDefault();
        
        const form = event.target;
        const formData = new FormData(form);
        const submitBtn = document.getElementById('submitBtn');
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
        
        fetch('/admin/wallet/transaction', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Transaction created successfully!');
                closeTransactionModal();
                location.reload();
            } else {
                alert('Error: ' + data.message);
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Create Transaction';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Create Transaction';
        });
    }
    
    // Withdrawal actions
    function approveWithdrawal(transactionId) {
        if (confirm('Are you sure you want to approve this withdrawal?')) {
            fetch(`/admin/wallet/withdrawal/${transactionId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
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
                alert('An error occurred. Please try again.');
            });
        }
    }
    
    function rejectWithdrawal(transactionId) {
        if (confirm('Are you sure you want to reject this withdrawal?')) {
            fetch(`/admin/wallet/withdrawal/${transactionId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Withdrawal rejected!');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
    }
    
    // View transaction details
    function viewTransaction(transactionId) {
        fetch(`/admin/wallet/transaction/${transactionId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const transaction = data.transaction;
                const details = `
                    Transaction ID: ${transaction.transaction_id}
                    Type: ${transaction.type}
                    Amount: $${parseFloat(transaction.amount).toFixed(2)}
                    Status: ${transaction.status}
                    User: ${transaction.user.email}
                    Date: ${new Date(transaction.created_at).toLocaleString()}
                    Description: ${transaction.description || 'N/A'}
                `;
                alert(details);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
    
    // Filter transactions
    function filterTransactions() {
        const type = document.getElementById('filterType').value;
        window.location.href = `?type=${type}`;
    }
    
    // Close modal when clicking outside
    document.getElementById('newTransactionModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeTransactionModal();
        }
    });
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeTransactionModal();
        }
    });
    
    // Listen for transaction type change
    document.getElementById('transactionType').addEventListener('change', toggleRelatedUserField);
</script>
@endpush
@endsection
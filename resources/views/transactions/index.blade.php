@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-4 sm:space-y-6 px-3 sm:px-4 md:px-6 py-4 sm:py-6">
   <!-- Header -->
   <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
      <div>
         <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">TRANSACTIONS</h1>
         <p class="text-gray-400 text-sm sm:text-base">View your complete transaction history</p>
      </div>
      <div class="flex items-center gap-3 sm:gap-4">
         <div class="hidden sm:flex items-center gap-2">
            <div class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></div>
            <span class="text-green-400 text-xs sm:text-sm">Live</span>
         </div>
         <div class="flex gap-2">
            <button onclick="exportTransactions()" class="inline-flex items-center justify-center whitespace-nowrap rounded-lg text-xs sm:text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border bg-background hover:text-accent-foreground h-9 sm:h-10 px-3 sm:px-4 py-2 border-white/10 text-white hover:bg-white/5">
               <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download w-3 h-3 sm:w-4 sm:h-4 mr-1.5 sm:mr-2">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                  <polyline points="7 10 12 15 17 10"></polyline>
                  <line x1="12" x2="12" y1="15" y2="3"></line>
               </svg>
               Export CSV
            </button>
            <button onclick="window.location.href='{{ url('/wallet') }}'" class="inline-flex items-center justify-center whitespace-nowrap rounded-lg text-xs sm:text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border bg-background hover:text-accent-foreground h-9 sm:h-10 px-3 sm:px-4 py-2 border-white/10 text-white hover:bg-white/5">
               <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wallet w-3 h-3 sm:w-4 sm:h-4 mr-1.5 sm:mr-2">
                  <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"></path>
                  <path d="M3 5v14a2 2 0 0 0 2 2h16v-5"></path>
                  <path d="M18 12a2 2 0 0 0 0 4h4v-4Z"></path>
               </svg>
               Wallet
            </button>
         </div>
      </div>
   </div>

   <!-- Summary Cards -->
   <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
      <!-- Total Transactions -->
      <div class="rounded-xl sm:rounded-2xl bg-gradient-to-br from-blue-900/20 to-blue-900/10 border border-blue-500/20 p-3 sm:p-4 md:p-6">
         <div class="flex items-center justify-between mb-1 sm:mb-2">
            <span class="text-gray-400 text-xs sm:text-sm">Total</span>
            <div class="px-1.5 sm:px-2 py-0.5 sm:py-1 rounded-full bg-blue-500/20 border border-blue-500/30">
               <span class="text-blue-400 text-xs font-medium">{{ $stats['total_count'] }}</span>
            </div>
         </div>
         <p class="text-lg sm:text-xl md:text-2xl font-bold text-white">{{ $stats['total_count'] }}</p>
         <p class="text-gray-400 text-xs sm:text-sm mt-0.5 sm:mt-1">All-time</p>
      </div>

      <!-- Total Volume -->
      <div class="rounded-xl sm:rounded-2xl bg-gradient-to-br from-purple-900/20 to-purple-900/10 border border-purple-500/20 p-3 sm:p-4 md:p-6">
         <div class="flex items-center justify-between mb-1 sm:mb-2">
            <span class="text-gray-400 text-xs sm:text-sm">Volume</span>
            <div class="px-1.5 sm:px-2 py-0.5 sm:py-1 rounded-full {{ $stats['volume_growth'] >= 0 ? 'bg-green-500/20 border-green-500/30' : 'bg-red-500/20 border-red-500/30' }} border">
               <span class="{{ $stats['volume_growth'] >= 0 ? 'text-green-400' : 'text-red-400' }} text-xs font-medium">
                  {{ $stats['volume_growth'] >= 0 ? '+' : '' }}{{ number_format($stats['volume_growth'], 1) }}%
               </span>
            </div>
         </div>
         <p class="text-lg sm:text-xl md:text-2xl font-bold text-white">${{ number_format($stats['volume_30d'], 2) }}</p>
         <p class="text-gray-400 text-xs sm:text-sm mt-0.5 sm:mt-1">30-day</p>
      </div>

      <!-- Deposits -->
      <div class="rounded-xl sm:rounded-2xl bg-gradient-to-br from-green-900/20 to-green-900/10 border border-green-500/20 p-3 sm:p-4 md:p-6">
         <div class="flex items-center justify-between mb-1 sm:mb-2">
            <span class="text-gray-400 text-xs sm:text-sm">Deposits</span>
            <div class="px-1.5 sm:px-2 py-0.5 sm:py-1 rounded-full bg-green-500/20 border border-green-500/30">
               <span class="text-green-400 text-xs font-medium">{{ $stats['deposits_count'] }}</span>
            </div>
         </div>
         <p class="text-lg sm:text-xl md:text-2xl font-bold text-white">${{ number_format($stats['deposits_total'], 2) }}</p>
         <p class="text-gray-400 text-xs sm:text-sm mt-0.5 sm:mt-1">Total</p>
      </div>

      <!-- Withdrawals -->
      <div class="rounded-xl sm:rounded-2xl bg-gradient-to-br from-red-900/20 to-red-900/10 border border-red-500/20 p-3 sm:p-4 md:p-6">
         <div class="flex items-center justify-between mb-1 sm:mb-2">
            <span class="text-gray-400 text-xs sm:text-sm">Withdrawals</span>
            <div class="px-1.5 sm:px-2 py-0.5 sm:py-1 rounded-full bg-red-500/20 border border-red-500/30">
               <span class="text-red-400 text-xs font-medium">{{ $stats['withdrawals_count'] }}</span>
            </div>
         </div>
         <p class="text-lg sm:text-xl md:text-2xl font-bold text-white">${{ number_format($stats['withdrawals_total'], 2) }}</p>
         <p class="text-gray-400 text-xs sm:text-sm mt-0.5 sm:mt-1">Total</p>
      </div>
   </div>

   <!-- Filters and Search -->
   <div class="rounded-xl sm:rounded-2xl bg-[#0A0A0A] border border-white/5 p-4 sm:p-6">
      <div class="space-y-4">
         <div>
            <h3 class="text-lg sm:text-xl font-bold text-white">Transaction History</h3>
            <p class="text-gray-400 text-xs sm:text-sm">Filter and search through all transactions</p>
         </div>
         
         <div class="flex flex-col sm:flex-row gap-3">
            <!-- Search -->
            <div class="relative flex-1">
               <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search absolute left-3 top-1/2 -translate-y-1/2 w-3 h-3 sm:w-4 sm:h-4 text-gray-500">
                  <path d="m21 21-4.34-4.34"></path>
                  <circle cx="11" cy="11" r="8"></circle>
               </svg>
               <input id="searchTransactions" class="h-10 w-full pl-8 sm:pl-10 pr-4 bg-white/5 border border-white/10 text-white rounded-lg focus:ring-2 focus:ring-purple-500/50 focus:outline-none text-sm sm:text-base" placeholder="Search transactions...">
            </div>
            
            <div class="grid grid-cols-2 sm:flex gap-3">
               <!-- Type Filter -->
               <select id="typeFilter" class="h-10 px-3 sm:px-4 bg-white/5 border border-white/10 text-white rounded-lg focus:ring-2 focus:ring-purple-500/50 focus:outline-none text-sm">
                  <option value="all">All Types</option>
                  <option value="deposit">Deposit</option>
                  <option value="withdrawal">Withdrawal</option>
                  <option value="purchase">Purchase</option>
                  <option value="sale">Sale</option>
                  <option value="dividend">Dividend</option>
               </select>
               
               <!-- Date Filter -->
               <select id="dateFilter" class="h-10 px-3 sm:px-4 bg-white/5 border border-white/10 text-white rounded-lg focus:ring-2 focus:ring-purple-500/50 focus:outline-none text-sm">
                  <option value="all">All Time</option>
                  <option value="today">Today</option>
                  <option value="week">Week</option>
                  <option value="month">Month</option>
                  <option value="year">Year</option>
               </select>
            </div>
         </div>
      </div>
   </div>

   <!-- Transactions Container -->
   <div class="rounded-xl sm:rounded-2xl bg-[#0A0A0A] border border-white/5 overflow-hidden">
      <!-- Desktop Table View (hidden on mobile) -->
      <div class="hidden md:block overflow-x-auto">
         <table class="w-full">
            <thead>
               <tr class="border-b border-white/10">
                  <th class="text-left py-3 px-4 sm:py-4 sm:px-6 text-gray-400 font-medium text-xs sm:text-sm">Type</th>
                  <th class="text-left py-3 px-4 sm:py-4 sm:px-6 text-gray-400 font-medium text-xs sm:text-sm">Asset</th>
                  <th class="text-left py-3 px-4 sm:py-4 sm:px-6 text-gray-400 font-medium text-xs sm:text-sm">Amount</th>
                  <th class="text-left py-3 px-4 sm:py-4 sm:px-6 text-gray-400 font-medium text-xs sm:text-sm">Value</th>
                  <th class="text-left py-3 px-4 sm:py-4 sm:px-6 text-gray-400 font-medium text-xs sm:text-sm">Status</th>
                  <th class="text-left py-3 px-4 sm:py-4 sm:px-6 text-gray-400 font-medium text-xs sm:text-sm">Date</th>
                  <th class="text-left py-3 px-4 sm:py-4 sm:px-6 text-gray-400 font-medium text-xs sm:text-sm">Transaction ID</th>
                  <th class="text-left py-3 px-4 sm:py-4 sm:px-6 text-gray-400 font-medium text-xs sm:text-sm">Actions</th>
               </tr>
            </thead>
            <tbody id="desktopTransactions">
               <!-- Desktop transactions will be populated here -->
            </tbody>
         </table>
      </div>
      
      <!-- Mobile Card View (shown on mobile) -->
      <div class="md:hidden" id="mobileTransactions">
         <!-- Mobile cards will be populated here -->
      </div>
      
      <!-- Loading State -->
      <div id="loadingTransactions" class="py-8 sm:py-12 text-center">
         <div class="inline-block animate-spin rounded-full h-6 w-6 sm:h-8 sm:w-8 border-2 border-purple-500 border-r-transparent mb-2 sm:mb-3"></div>
         <p class="text-gray-400 text-sm sm:text-base">Loading transactions...</p>
      </div>
      
      <!-- Empty State -->
      <div id="emptyTransactions" class="hidden py-8 sm:py-12 text-center">
         <div class="text-gray-400 mb-2 sm:mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-8 h-8 sm:w-10 sm:h-10 mx-auto">
               <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
               <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
               <path d="M10 9H8"></path>
               <path d="M16 13H8"></path>
               <path d="M16 17H8"></path>
            </svg>
         </div>
         <p class="text-gray-400 text-sm sm:text-base">No transactions found</p>
         <p class="text-gray-500 text-xs sm:text-sm mt-0.5 sm:mt-1">Try adjusting your filters</p>
      </div>
   </div>

   <!-- Pagination -->
   <div class="flex flex-col sm:flex-row items-center justify-between gap-3 sm:gap-0">
      <div class="text-gray-400 text-xs sm:text-sm order-2 sm:order-1">
         Showing <span id="showingFrom">1</span>-<span id="showingTo">10</span> of <span id="totalTransactions">156</span> transactions
      </div>
      <div class="flex gap-2 order-1 sm:order-2">
         <button onclick="previousPage()" id="prevPageBtn" class="h-9 sm:h-10 px-3 sm:px-4 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-white disabled:opacity-50 disabled:cursor-not-allowed text-sm min-w-[80px]">
            Previous
         </button>
         <button onclick="nextPage()" id="nextPageBtn" class="h-9 sm:h-10 px-3 sm:px-4 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-white disabled:opacity-50 disabled:cursor-not-allowed text-sm min-w-[80px]">
            Next
         </button>
      </div>
   </div>

   <!-- Analytics Section -->
  
</div>

<!-- Transaction Details Modal -->
<div id="transactionModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50 backdrop-blur-sm">
   <div class="relative w-full max-w-lg mx-3 max-h-[90vh] overflow-y-auto rounded-xl sm:rounded-2xl bg-[#0A0A0A] border border-white/10 p-4 sm:p-6 animate-in fade-in duration-300">
      <button onclick="closeTransactionModal()" class="absolute top-3 right-3 sm:top-4 sm:right-4 p-1.5 sm:p-2 rounded-lg hover:bg-white/5">
         <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x w-4 h-4 sm:w-5 sm:h-5 text-gray-400">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
         </svg>
      </button>
      
      <div class="mb-4 sm:mb-6">
         <div id="transactionIcon" class="w-10 h-10 sm:w-12 sm:h-12 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4">
            <!-- Icon will be dynamically added -->
         </div>
         <h3 id="transactionTitle" class="text-lg sm:text-xl font-bold text-white text-center mb-1 sm:mb-2"></h3>
         <p id="transactionSubtitle" class="text-gray-400 text-xs sm:text-sm text-center"></p>
      </div>
      
      <div class="space-y-4 sm:space-y-6">
         <!-- Transaction Details -->
         <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
            <div class="p-3 sm:p-4 rounded-lg sm:rounded-xl bg-white/5 border border-white/10">
               <p class="text-gray-400 text-xs sm:text-sm mb-1">Amount</p>
               <p id="detailAmount" class="text-white font-bold text-base sm:text-lg"></p>
            </div>
            <div class="p-3 sm:p-4 rounded-lg sm:rounded-xl bg-white/5 border border-white/10">
               <p class="text-gray-400 text-xs sm:text-sm mb-1">Value</p>
               <p id="detailValue" class="text-white font-bold text-base sm:text-lg"></p>
            </div>
            <div class="p-3 sm:p-4 rounded-lg sm:rounded-xl bg-white/5 border border-white/10">
               <p class="text-gray-400 text-xs sm:text-sm mb-1">Status</p>
               <p id="detailStatus" class="font-bold text-sm sm:text-base"></p>
            </div>
            <div class="p-3 sm:p-4 rounded-lg sm:rounded-xl bg-white/5 border border-white/10">
               <p class="text-gray-400 text-xs sm:text-sm mb-1">Date & Time</p>
               <p id="detailDateTime" class="text-white font-medium text-sm sm:text-base"></p>
            </div>
         </div>
         
         <!-- Additional Details -->
         <div class="p-3 sm:p-4 rounded-lg sm:rounded-xl bg-white/5 border border-white/10">
            <h4 class="text-white font-medium text-sm sm:text-base mb-2 sm:mb-3">Transaction Details</h4>
            <div class="space-y-2 sm:space-y-3" id="transactionDetails">
               <!-- Details will be populated dynamically -->
            </div>
         </div>
         
         <!-- Transaction ID -->
         <div class="p-3 sm:p-4 rounded-lg sm:rounded-xl bg-white/5 border border-white/10">
            <p class="text-gray-400 text-xs sm:text-sm mb-1.5 sm:mb-2">Transaction ID</p>
            <div class="flex items-center gap-2">
               <code id="detailTransactionId" class="text-white font-mono text-xs sm:text-sm flex-1 overflow-x-auto py-1"></code>
               <button onclick="copyTransactionId()" class="p-1.5 sm:p-2 rounded-lg hover:bg-white/10 transition-colors flex-shrink-0">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-copy text-gray-400 w-3 h-3 sm:w-4 sm:h-4">
                     <rect width="14" height="14" x="8" y="8" rx="2" ry="2"></rect>
                     <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"></path>
                  </svg>
               </button>
            </div>
         </div>
         
         <div class="pt-3 sm:pt-4 border-t border-white/10">
            <button onclick="closeTransactionModal()" class="w-full inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-2.5 sm:py-3 border border-white/10 text-white hover:bg-white/5 rounded-lg sm:rounded-xl">
               Close Details
            </button>
         </div>
      </div>
   </div>
</div>

<style>
/* Responsive improvements */
@media (max-width: 767px) {
   .mobile-card {
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding: 1rem;
   }
   
   .mobile-card:last-child {
      border-bottom: none;
   }
   
   .mobile-card:hover {
      background-color: rgba(255, 255, 255, 0.05);
   }
   
   /* Touch-friendly buttons */
   button, select, input {
      min-height: 44px;
   }
   
   /* Better spacing for mobile */
   .space-y-4 > * + * {
      margin-top: 1rem;
   }
}

/* Tablet optimizations */
@media (min-width: 768px) and (max-width: 1023px) {
   .table-container {
      font-size: 0.875rem;
   }
   
   th, td {
      padding: 0.75rem 0.5rem;
   }
   
   /* Adjust card sizes for tablet */
   .summary-card p {
      font-size: 1.25rem;
   }
}

/* Hide/show based on screen size */
.desktop-only {
   display: none;
}

.mobile-only {
   display: block;
}

@media (min-width: 768px) {
   .desktop-only {
      display: block;
   }
   
   .mobile-only {
      display: none;
   }
}

/* Animation for modal */
@keyframes fadeIn {
   from { opacity: 0; transform: translateY(-10px); }
   to { opacity: 1; transform: translateY(0); }
}

.animate-in {
   animation: fadeIn 0.2s ease-out;
}

/* Scrollbar styling */
::-webkit-scrollbar {
   width: 6px;
   height: 6px;
}

::-webkit-scrollbar-track {
   background: rgba(255, 255, 255, 0.05);
   border-radius: 3px;
}

::-webkit-scrollbar-thumb {
   background: rgba(255, 255, 255, 0.2);
   border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
   background: rgba(255, 255, 255, 0.3);
}

/* Better text truncation */
.truncate {
   overflow: hidden;
   text-overflow: ellipsis;
   white-space: nowrap;
}

/* Responsive table */
@media (max-width: 767px) {
   table {
      display: none;
   }
   
   #mobileTransactions {
      display: block;
   }
}

@media (min-width: 768px) {
   table {
      display: table;
   }
   
   #mobileTransactions {
      display: none;
   }
}
</style>

<script>
// Real transaction data from backend
const transactions = @json($transactions ?? []);

// Global variables
let filteredTransactions = [...transactions];
let currentPage = 1;
const itemsPerPage = 10;
let currentTransactionId = null;

// Map backend fields if necessary (The model fields align well, but let's ensure consistency)
// Backend: type, amount, status, created_at, transaction_id, description, currency
// Frontend expects: type, asset (maybe currency?), amount, value (same?), status, date, transactionId, details

// Helper to normalize data structure for the existing functions
function normalizeTransaction(t) {
    return {
        id: t.id,
        type: t.type, // deposit, withdrawal, purchase, sale
        asset: t.currency || 'USD', // Default to USD or extract from description
        amount: parseFloat(t.amount),
        value: parseFloat(t.net_amount || t.amount), // Assuming net_amount is relevant value
        status: t.status,
        date: t.created_at,
        transactionId: t.transaction_id,
        details: t.metadata || { description: t.description } // Use metadata or description
    };
}

// Pre-process transactions to match expected format
transactions.forEach((t, i) => {
    // Modify in place or create new array if needed. 
    // Since we spread into filteredTransactions, modifying originals is fine or we map first.
    Object.assign(t, normalizeTransaction(t));
});

// Get type icon and color
function getTransactionTypeInfo(type) {
   switch(type) {
      case 'deposit':
         return {
            icon: 'arrow-down-left',
            color: 'green',
            bgColor: 'from-green-500/20 to-green-600/20',
            textColor: 'text-green-400',
            label: 'Deposit'
         };
      case 'withdrawal':
         return {
            icon: 'arrow-up-right',
            color: 'red',
            bgColor: 'from-red-500/20 to-red-600/20',
            textColor: 'text-red-400',
            label: 'Withdrawal'
         };
      case 'purchase':
         return {
            icon: 'shopping-cart',
            color: 'blue',
            bgColor: 'from-blue-500/20 to-blue-600/20',
            textColor: 'text-blue-400',
            label: 'Purchase'
         };
      case 'sale':
         return {
            icon: 'log-out',
            color: 'amber',
            bgColor: 'from-amber-500/20 to-orange-500/20',
            textColor: 'text-amber-400',
            label: 'Sale'
         };
      case 'dividend':
         return {
            icon: 'coins',
            color: 'purple',
            bgColor: 'from-purple-500/20 to-purple-600/20',
            textColor: 'text-purple-400',
            label: 'Dividend'
         };
      default:
         return {
            icon: 'file-text',
            color: 'gray',
            bgColor: 'from-gray-500/20 to-gray-600/20',
            textColor: 'text-gray-400',
            label: 'Transaction'
         };
   }
}

// Get status badge
function getStatusBadge(status, isMobile = false) {
   const sizeClass = isMobile ? 'px-1.5 py-0.5 text-xs' : 'px-2 py-1 text-xs sm:text-sm';
   switch(status) {
      case 'completed':
         return `<span class="${sizeClass} rounded-full bg-green-500/20 text-green-400 font-medium">Completed</span>`;
      case 'pending':
         return `<span class="${sizeClass} rounded-full bg-yellow-500/20 text-yellow-400 font-medium">Pending</span>`;
      case 'processing':
         return `<span class="${sizeClass} rounded-full bg-blue-500/20 text-blue-400 font-medium">Processing</span>`;
      case 'failed':
         return `<span class="${sizeClass} rounded-full bg-red-500/20 text-red-400 font-medium">Failed</span>`;
      default:
         return `<span class="${sizeClass} rounded-full bg-gray-500/20 text-gray-400 font-medium">Unknown</span>`;
   }
}

// Format date for mobile/desktop
function formatDate(dateString, isMobile = false) {
   const date = new Date(dateString);
   const now = new Date();
   const diffMs = now - date;
   const diffMins = Math.floor(diffMs / 60000);
   const diffHours = Math.floor(diffMs / 3600000);
   const diffDays = Math.floor(diffMs / 86400000);
   
   if (isMobile) {
      if (diffMins < 60) {
         return `${diffMins}m ago`;
      } else if (diffHours < 24) {
         return `${diffHours}h ago`;
      } else if (diffDays === 1) {
         return 'Yesterday';
      } else if (diffDays < 7) {
         return `${diffDays}d ago`;
      } else {
         return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
      }
   } else {
      if (diffMins < 60) {
         return `${diffMins} minutes ago`;
      } else if (diffHours < 24) {
         return `${diffHours} hours ago`;
      } else if (diffDays === 1) {
         return 'Yesterday';
      } else if (diffDays < 7) {
         return `${diffDays} days ago`;
      } else {
         return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
      }
   }
}

// Format currency
function formatCurrency(amount, isMobile = false) {
   if (isMobile && amount >= 1000) {
      const value = amount / 1000;
      return `$${value.toFixed(value >= 10 ? 0 : 1)}k`;
   }
   
   return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
   }).format(amount);
}

// Render desktop table view
function renderDesktopTransactions() {
   const table = document.getElementById('desktopTransactions');
   const loading = document.getElementById('loadingTransactions');
   const empty = document.getElementById('emptyTransactions');
   
   if (filteredTransactions.length === 0) {
      loading.classList.add('hidden');
      empty.classList.remove('hidden');
      return;
   }
   
   // Calculate pagination
   const startIndex = (currentPage - 1) * itemsPerPage;
   const endIndex = startIndex + itemsPerPage;
   const paginatedTransactions = filteredTransactions.slice(startIndex, endIndex);
   
   // Update showing counts
   document.getElementById('showingFrom').textContent = startIndex + 1;
   document.getElementById('showingTo').textContent = Math.min(endIndex, filteredTransactions.length);
   document.getElementById('totalTransactions').textContent = filteredTransactions.length;
   
   // Update pagination buttons
   document.getElementById('prevPageBtn').disabled = currentPage === 1;
   document.getElementById('nextPageBtn').disabled = endIndex >= filteredTransactions.length;
   
   // Render table rows
   let tableHTML = '';
   
   paginatedTransactions.forEach(transaction => {
      const typeInfo = getTransactionTypeInfo(transaction.type);
      const statusBadge = getStatusBadge(transaction.status);
      const formattedDate = formatDate(transaction.date);
      const formattedValue = formatCurrency(transaction.value);
      
      tableHTML += `
         <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
            <td class="py-3 px-4 sm:py-4 sm:px-6">
               <div class="flex items-center gap-3">
                  <div class="h-8 w-8 rounded-full bg-gradient-to-br ${typeInfo.bgColor} flex items-center justify-center">
                     <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-${typeInfo.icon} ${typeInfo.textColor}">
                        <!-- Icon will be shown -->
                     </svg>
                  </div>
                  <span class="text-white font-medium text-sm">${typeInfo.label}</span>
               </div>
            </td>
            <td class="py-3 px-4 sm:py-4 sm:px-6">
               <span class="text-white font-medium text-sm">${transaction.asset}</span>
            </td>
            <td class="py-3 px-4 sm:py-4 sm:px-6">
               <div>
                  <span class="${transaction.type === 'deposit' || transaction.type === 'dividend' ? 'text-green-400' : 'text-red-400'} font-bold text-sm">
                     ${transaction.type === 'deposit' || transaction.type === 'dividend' ? '+' : '-'}${transaction.amount} ${transaction.asset === 'XRP' ? '' : ''}
                  </span>
               </div>
            </td>
            <td class="py-3 px-4 sm:py-4 sm:px-6">
               <span class="text-white font-medium text-sm">${formattedValue}</span>
            </td>
            <td class="py-3 px-4 sm:py-4 sm:px-6">
               ${statusBadge}
            </td>
            <td class="py-3 px-4 sm:py-4 sm:px-6">
               <span class="text-gray-400 text-sm">${formattedDate}</span>
            </td>
            <td class="py-3 px-4 sm:py-4 sm:px-6">
               <code class="text-gray-400 font-mono text-xs">${transaction.transactionId.substring(0, 12)}...</code>
            </td>
            <td class="py-3 px-4 sm:py-4 sm:px-6">
               <button onclick="viewTransactionDetails('${transaction.id}')" class="px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-white text-xs sm:text-sm transition-colors">
                  View
               </button>
            </td>
         </tr>
      `;
   });
   
   table.innerHTML = tableHTML;
   loading.classList.add('hidden');
   empty.classList.add('hidden');
}

// Render mobile card view
function renderMobileTransactions() {
   const container = document.getElementById('mobileTransactions');
   const loading = document.getElementById('loadingTransactions');
   const empty = document.getElementById('emptyTransactions');
   
   if (filteredTransactions.length === 0) {
      loading.classList.add('hidden');
      empty.classList.remove('hidden');
      return;
   }
   
   // Calculate pagination
   const startIndex = (currentPage - 1) * itemsPerPage;
   const endIndex = startIndex + itemsPerPage;
   const paginatedTransactions = filteredTransactions.slice(startIndex, endIndex);
   
   // Update showing counts
   document.getElementById('showingFrom').textContent = startIndex + 1;
   document.getElementById('showingTo').textContent = Math.min(endIndex, filteredTransactions.length);
   document.getElementById('totalTransactions').textContent = filteredTransactions.length;
   
   // Update pagination buttons
   document.getElementById('prevPageBtn').disabled = currentPage === 1;
   document.getElementById('nextPageBtn').disabled = endIndex >= filteredTransactions.length;
   
   // Render mobile cards
   let cardsHTML = '';
   
   paginatedTransactions.forEach(transaction => {
      const typeInfo = getTransactionTypeInfo(transaction.type);
      const statusBadge = getStatusBadge(transaction.status, true);
      const formattedDate = formatDate(transaction.date, true);
      const formattedValue = formatCurrency(transaction.value, true);
      
      cardsHTML += `
         <div class="mobile-card">
            <div class="flex items-center justify-between mb-3">
               <div class="flex items-center gap-3">
                  <div class="h-10 w-10 rounded-full bg-gradient-to-br ${typeInfo.bgColor} flex items-center justify-center">
                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-${typeInfo.icon} ${typeInfo.textColor}">
                        <!-- Icon will be shown -->
                     </svg>
                  </div>
                  <div>
                     <p class="text-white font-medium text-sm">${typeInfo.label}</p>
                     <p class="text-gray-400 text-xs">${transaction.asset}</p>
                  </div>
               </div>
               <div class="text-right">
                  <p class="${transaction.type === 'deposit' || transaction.type === 'dividend' ? 'text-green-400' : 'text-red-400'} font-bold text-sm">
                     ${transaction.type === 'deposit' || transaction.type === 'dividend' ? '+' : '-'}${transaction.amount}
                  </p>
                  <p class="text-white text-sm font-medium">${formattedValue}</p>
               </div>
            </div>
            
            <div class="flex items-center justify-between">
               <div>
                  ${statusBadge}
               </div>
               <div class="flex items-center gap-3">
                  <span class="text-gray-400 text-xs">${formattedDate}</span>
                  <button onclick="viewTransactionDetails('${transaction.id}')" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-white text-xs transition-colors">
                     View
                  </button>
               </div>
            </div>
         </div>
      `;
   });
   
   container.innerHTML = cardsHTML;
   loading.classList.add('hidden');
   empty.classList.add('hidden');
}

// Render transactions based on screen size
function renderTransactions() {
   const isMobile = window.innerWidth < 768;
   
   if (isMobile) {
      renderMobileTransactions();
   } else {
      renderDesktopTransactions();
   }
}

// Filter transactions
function filterTransactions() {
   const typeFilter = document.getElementById('typeFilter').value;
   const dateFilter = document.getElementById('dateFilter').value;
   const searchQuery = document.getElementById('searchTransactions').value.toLowerCase();
   
   filteredTransactions = transactions.filter(transaction => {
      // Type filter
      if (typeFilter !== 'all' && transaction.type !== typeFilter) {
         return false;
      }
      
      // Date filter
      if (dateFilter !== 'all') {
         const transactionDate = new Date(transaction.date);
         const now = new Date();
         let startDate = new Date();
         
         switch(dateFilter) {
            case 'today':
               startDate.setHours(0, 0, 0, 0);
               break;
            case 'week':
               startDate.setDate(now.getDate() - 7);
               break;
            case 'month':
               startDate.setMonth(now.getMonth() - 1);
               break;
            case 'year':
               startDate.setFullYear(now.getFullYear() - 1);
               break;
         }
         
         if (transactionDate < startDate) {
            return false;
         }
      }
      
      // Search filter
      if (searchQuery) {
         const searchableFields = [
            transaction.type,
            transaction.asset,
            transaction.transactionId,
            transaction.status
         ].join(' ').toLowerCase();
         
         if (!searchableFields.includes(searchQuery)) {
            return false;
         }
      }
      
      return true;
   });
   
   // Sort by date (newest first)
   filteredTransactions.sort((a, b) => new Date(b.date) - new Date(a.date));
   
   // Reset to first page
   currentPage = 1;
   
   // Render filtered transactions
   renderTransactions();
}

// View transaction details
function viewTransactionDetails(transactionId) {
   const transaction = transactions.find(t => t.id === parseInt(transactionId));
   if (!transaction) return;
   
   currentTransactionId = transactionId;
   const typeInfo = getTransactionTypeInfo(transaction.type);
   const isMobile = window.innerWidth < 768;
   
   // Set modal content
   document.getElementById('transactionIcon').innerHTML = `
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-${typeInfo.icon} ${typeInfo.textColor}">
         <!-- Icon will be shown -->
      </svg>
   `;
   document.getElementById('transactionIcon').className = `w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-gradient-to-br ${typeInfo.bgColor} flex items-center justify-center mx-auto mb-3 sm:mb-4`;
   
   document.getElementById('transactionTitle').textContent = `${typeInfo.label} - ${transaction.asset}`;
   document.getElementById('transactionSubtitle').textContent = `Transaction ID: ${transaction.transactionId}`;
   
   document.getElementById('detailAmount').textContent = `${transaction.type === 'deposit' || transaction.type === 'dividend' ? '+' : '-'}${transaction.amount} ${transaction.asset}`;
   document.getElementById('detailValue').textContent = formatCurrency(transaction.value);
   
   const statusElement = document.getElementById('detailStatus');
   statusElement.innerHTML = getStatusBadge(transaction.status, isMobile);
   
   const date = new Date(transaction.date);
   document.getElementById('detailDateTime').textContent = date.toLocaleString('en-US', {
      year: 'numeric',
      month: isMobile ? 'short' : 'long',
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
      second: isMobile ? undefined : '2-digit'
   });
   
   // Build details HTML based on transaction type
   let detailsHTML = '';
   if (transaction.type === 'deposit' || transaction.type === 'withdrawal') {
      const fromRaw = transaction.details.fromAddress || (transaction.type === 'withdrawal' ? 'Your Wallet' : 'External Source');
      const toRaw = transaction.details.toAddress || (transaction.type === 'deposit' ? 'Your Wallet' : 'External Wallet');
      const networkFeeRaw = transaction.details.networkFee || '0.00 XRP';
      const confirmationsRaw = transaction.details.confirmations || 'Completed';

      const fromAddress = isMobile && fromRaw.length > 20 ? 
         `${fromRaw.substring(0, 8)}...${fromRaw.substring(fromRaw.length - 4)}` :
         fromRaw;
      const toAddress = isMobile && toRaw.length > 20 ? 
         `${toRaw.substring(0, 8)}...${toRaw.substring(toRaw.length - 4)}` :
         toRaw;
      
      detailsHTML = `
         <div class="flex justify-between items-center">
            <span class="text-gray-400 text-xs sm:text-sm">From</span>
            <span class="text-white font-mono text-xs truncate ml-2 text-right" title="${fromRaw}">${fromAddress}</span>
         </div>
         <div class="flex justify-between items-center">
            <span class="text-gray-400 text-xs sm:text-sm">To</span>
            <span class="text-white font-mono text-xs truncate ml-2 text-right" title="${toRaw}">${toAddress}</span>
         </div>
         <div class="flex justify-between items-center">
            <span class="text-gray-400 text-xs sm:text-sm">Network Fee</span>
            <span class="text-white text-xs sm:text-sm">${networkFeeRaw}</span>
         </div>
         <div class="flex justify-between items-center">
            <span class="text-gray-400 text-xs sm:text-sm">Confirmations</span>
            <span class="text-white text-xs sm:text-sm">${confirmationsRaw}</span>
         </div>
         <div class="flex justify-between items-center mt-2 pt-2 border-t border-white/5">
             <span class="text-gray-400 text-xs sm:text-sm">Description</span>
             <span class="text-white text-xs sm:text-sm text-right">${transaction.details.description || transaction.description || 'N/A'}</span>
         </div>
      `;
   } else if (transaction.type === 'purchase' || transaction.type === 'sale') {
      const assetType = transaction.details.assetType || transaction.asset || 'Share';
      const pricePerShare = transaction.details.pricePerShare ? formatCurrency(transaction.details.pricePerShare) : 'N/A';
      const totalShares = transaction.details.totalShares || '1';
      const category = transaction.details.category || 'Standard';

      detailsHTML = `
         <div class="flex justify-between items-center">
            <span class="text-gray-400 text-xs sm:text-sm">Asset Type</span>
            <span class="text-white text-xs sm:text-sm">${assetType}</span>
         </div>
         <div class="flex justify-between items-center">
            <span class="text-gray-400 text-xs sm:text-sm">Price per Share</span>
            <span class="text-white text-xs sm:text-sm">${pricePerShare}</span>
         </div>
         <div class="flex justify-between items-center">
            <span class="text-gray-400 text-xs sm:text-sm">Total Shares</span>
            <span class="text-white text-xs sm:text-sm">${totalShares}</span>
         </div>
         <div class="flex justify-between items-center">
            <span class="text-gray-400 text-xs sm:text-sm">Category</span>
            <span class="text-white text-xs sm:text-sm">${category}</span>
         </div>
         <div class="flex justify-between items-center mt-2 pt-2 border-t border-white/5">
            <span class="text-gray-400 text-xs sm:text-sm">Description</span>
            <span class="text-white text-xs sm:text-sm text-right">${transaction.details.description || transaction.description || 'N/A'}</span>
         </div>
      `;
   } else if (transaction.type === 'dividend') {
      detailsHTML = `
         <div class="flex justify-between items-center">
            <span class="text-gray-400 text-xs sm:text-sm">Source</span>
            <span class="text-white text-xs sm:text-sm">${transaction.details.source || 'N/A'}</span>
         </div>
         <div class="flex justify-between items-center">
            <span class="text-gray-400 text-xs sm:text-sm">Period</span>
            <span class="text-white text-xs sm:text-sm">${transaction.details.period || 'N/A'}</span>
         </div>
         <div class="flex justify-between items-center">
            <span class="text-gray-400 text-xs sm:text-sm">Total Distribution</span>
            <span class="text-white text-xs sm:text-sm">${transaction.details.totalDistribution || '0'} XRP</span>
         </div>
         <div class="flex justify-between items-center mt-2 pt-2 border-t border-white/5">
            <span class="text-gray-400 text-xs sm:text-sm">Description</span>
            <span class="text-white text-xs sm:text-sm text-right">${transaction.details.description || transaction.description || 'N/A'}</span>
         </div>
      `;
   }
   
   // Check if details is just description, show a generic details view if strict types didn't match
   if (!detailsHTML) {
       detailsHTML = `
         <div class="flex justify-between items-center">
             <span class="text-gray-400 text-xs sm:text-sm">Description</span>
             <span class="text-white text-xs sm:text-sm text-right">${transaction.details.description || transaction.description || 'No additional details'}</span>
         </div>
       `;
   }
   
   document.getElementById('transactionDetails').innerHTML = detailsHTML;
   
   const txId = isMobile ? 
      `${transaction.transactionId.substring(0, 8)}...${transaction.transactionId.substring(transaction.transactionId.length - 4)}` :
      transaction.transactionId;
   document.getElementById('detailTransactionId').textContent = txId;
   
   // Show modal
   document.getElementById('transactionModal').classList.remove('hidden');
}

// Copy transaction ID
function copyTransactionId() {
   const transactionId = document.getElementById('detailTransactionId').textContent;
   const fullTransactionId = transactions.find(t => t.id === parseInt(currentTransactionId))?.transactionId || transactionId;
   
   navigator.clipboard.writeText(fullTransactionId).then(() => {
      const button = event.target.closest('button');
      const originalHTML = button.innerHTML;
      button.innerHTML = `
         <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check text-green-400 w-3 h-3 sm:w-4 sm:h-4">
            <path d="M20 6 9 17l-5-5"></path>
         </svg>
      `;
      setTimeout(() => {
         button.innerHTML = originalHTML;
      }, 2000);
   });
}

// Close transaction modal
function closeTransactionModal() {
   document.getElementById('transactionModal').classList.add('hidden');
   currentTransactionId = null;
}

// Pagination functions
function previousPage() {
   if (currentPage > 1) {
      currentPage--;
      renderTransactions();
   }
}

function nextPage() {
   if (currentPage * itemsPerPage < filteredTransactions.length) {
      currentPage++;
      renderTransactions();
   }
}

// Export transactions
function exportTransactions() {
   // Create CSV content
   let csvContent = "Type,Asset,Amount,Value,Status,Date,Transaction ID\n";
   
   filteredTransactions.forEach(transaction => {
      const typeInfo = getTransactionTypeInfo(transaction.type);
      const row = [
         typeInfo.label,
         transaction.asset,
         transaction.amount,
         transaction.value,
         transaction.status,
         transaction.date,
         transaction.transactionId
      ];
      csvContent += row.join(",") + "\n";
   });
   
   // Create download link
   const blob = new Blob([csvContent], { type: 'text/csv' });
   const url = window.URL.createObjectURL(blob);
   const a = document.createElement('a');
   a.href = url;
   a.download = `transactions_${new Date().toISOString().split('T')[0]}.csv`;
   document.body.appendChild(a);
   a.click();
   document.body.removeChild(a);
   window.URL.revokeObjectURL(url);
   
   // Show success message
   alert(`Exported ${filteredTransactions.length} transactions to CSV`);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
   // Initial render
   renderTransactions();
   
   // Add event listeners for filters
   document.getElementById('typeFilter').addEventListener('change', filterTransactions);
   document.getElementById('dateFilter').addEventListener('change', filterTransactions);
   document.getElementById('searchTransactions').addEventListener('input', filterTransactions);
   
   // Listen for window resize to re-render
   window.addEventListener('resize', renderTransactions);
});
</script>
@endsection
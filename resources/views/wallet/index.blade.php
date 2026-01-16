@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 px-4 py-6">
   <!-- Header -->
   <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
         <h1 class="text-3xl font-bold text-white tracking-tight">WALLET</h1>
         <p class="text-gray-400">Manage your XRP balance and transactions</p>
      </div>
      <div class="flex items-center gap-4">
         <div class="flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
            <span class="text-green-400 text-sm">Live</span>
         </div>
         <div class="flex gap-2">
            <button onclick="window.location.href='{{ url('/value-tracker') }}'" class="inline-flex items-center justify-center whitespace-nowrap rounded-lg text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border bg-background hover:text-accent-foreground h-10 px-4 py-2 border-white/10 text-white hover:bg-white/5">
               <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up w-4 h-4 mr-2">
                  <path d="M16 7h6v6"></path>
                  <path d="m22 7-8.5 8.5-5-5L2 17"></path>
               </svg>
               Value Tracker
            </button>
         </div>
      </div>
   </div>

   <!-- Live XRP Price Banner -->
   <div class="rounded-2xl bg-gradient-to-r from-blue-900/30 to-purple-900/30 border border-white/10 p-4">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
         <div class="flex items-center gap-3">
            <div class="h-12 w-12 rounded-full bg-gradient-to-br from-blue-500/20 to-blue-600/20 flex items-center justify-center">
               <span class="text-blue-400 text-lg font-bold">XRP</span>
            </div>
            <div>
               <p class="text-white font-medium">XRP/USDT</p>
               <div class="flex items-center gap-2">
                  <p class="text-2xl font-bold text-white">$<span id="liveXrpPrice">2.1463</span></p>
                  <span id="xrpChange" class="text-red-400 text-sm">-1.51%</span>
               </div>
            </div>
         </div>
         <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="text-center sm:text-right">
               <p class="text-gray-400 text-sm">24h High</p>
               <p class="text-white font-medium">$<span id="xrpHigh">2.2146</span></p>
            </div>
            <div class="text-center sm:text-right">
               <p class="text-gray-400 text-sm">24h Low</p>
               <p class="text-white font-medium">$<span id="xrpLow">2.1385</span></p>
            </div>
            <div class="text-center sm:text-right">
               <p class="text-gray-400 text-sm">24h Volume</p>
               <p class="text-white font-medium">$<span id="xrpVolume">214.14M</span></p>
            </div>
            <div class="text-center sm:text-right">
               <p class="text-gray-400 text-sm">Market Cap</p>
               <p class="text-white font-medium">$<span id="xrpMarketCap">42.9B</span></p>
            </div>
         </div>
      </div>
   </div>

   <!-- Balance Overview -->
   <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- Available Balance -->
      <div class="rounded-2xl bg-gradient-to-br from-green-900/20 to-green-900/10 border border-green-500/20 p-6">
         <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-3">
               <div class="h-10 w-10 rounded-full bg-green-500/20 flex items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wallet text-green-400">
                     <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"></path>
                     <path d="M3 5v14a2 2 0 0 0 2 2h16v-5"></path>
                     <path d="M18 12a2 2 0 0 0 0 4h4v-4Z"></path>
                  </svg>
               </div>
               <div>
                  <p class="text-gray-400 text-sm">Available</p>
                  <p class="text-white font-bold text-xl">$12,450.25</p>
               </div>
            </div>
         </div>
         <div class="flex items-center justify-between text-sm">
            <span class="text-gray-400">XRP Balance</span>
            <span class="text-white font-medium">5,800.50 XRP</span>
         </div>
         <div class="mt-4 pt-4 border-t border-white/10">
            <button onclick="openDepositModal()" class="w-full py-2 rounded-lg bg-green-500/20 hover:bg-green-500/30 border border-green-500/30 text-green-400 font-medium transition-colors">
               Deposit XRP
            </button>
         </div>
      </div>

      <!-- Invested -->
      <div class="rounded-2xl bg-gradient-to-br from-blue-900/20 to-blue-900/10 border border-blue-500/20 p-6">
         <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-3">
               <div class="h-10 w-10 rounded-full bg-blue-500/20 flex items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up text-blue-400">
                     <path d="M16 7h6v6"></path>
                     <path d="m22 7-8.5 8.5-5-5L2 17"></path>
                  </svg>
               </div>
               <div>
                  <p class="text-gray-400 text-sm">Invested</p>
                  <p class="text-white font-bold text-xl">$22,400.00</p>
               </div>
            </div>
            <div class="px-2 py-1 rounded-full bg-green-500/20 border border-green-500/30">
               <span class="text-green-400 text-xs font-medium">+8.2%</span>
            </div>
         </div>
         <div class="flex items-center justify-between text-sm">
            <span class="text-gray-400">Total Returns</span>
            <span class="text-green-400 font-medium">+$1,700.50</span>
         </div>
         <div class="mt-4 pt-4 border-t border-white/10">
            <button onclick="window.location.href='{{ url('/sell-shares') }}'" class="w-full py-2 rounded-lg bg-blue-500/20 hover:bg-blue-500/30 border border-blue-500/30 text-blue-400 font-medium transition-colors">
               View Investments
            </button>
         </div>
      </div>

      <!-- Total Balance -->
      <div class="rounded-2xl bg-gradient-to-br from-purple-900/20 to-purple-900/10 border border-purple-500/20 p-6">
         <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-3">
               <div class="h-10 w-10 rounded-full bg-purple-500/20 flex items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-pie-chart text-purple-400">
                     <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
                     <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
                  </svg>
               </div>
               <div>
                  <p class="text-gray-400 text-sm">Total Balance</p>
                  <p class="text-white font-bold text-xl">$34,850.25</p>
               </div>
            </div>
         </div>
         <div class="flex items-center justify-between text-sm">
            <span class="text-gray-400">Today's Change</span>
            <span class="text-green-400 font-medium">+$215.30</span>
         </div>
         <div class="mt-4 pt-4 border-t border-white/10">
            <button onclick="openWithdrawModal()" class="w-full py-2 rounded-lg bg-purple-500/20 hover:bg-purple-500/30 border border-purple-500/30 text-purple-400 font-medium transition-colors">
               Withdraw XRP
            </button>
         </div>
      </div>
   </div>

   <!-- Main Content -->
   <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Left Column - Quick Actions -->
      <div class="lg:col-span-2 space-y-6">
         <!-- Quick Actions -->
         <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
            <h3 class="text-xl font-bold text-white mb-6">Quick Actions</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
               <!-- Deposit Card -->
               <div class="p-4 rounded-xl bg-gradient-to-r from-green-900/20 to-green-900/10 border border-green-500/20">
                  <div class="flex items-center gap-3 mb-3">
                     <div class="h-10 w-10 rounded-full bg-green-500/20 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download text-green-400">
                           <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                           <polyline points="7 10 12 15 17 10"></polyline>
                           <line x1="12" x2="12" y1="15" y2="3"></line>
                        </svg>
                     </div>
                     <div>
                        <p class="text-white font-medium">Deposit XRP</p>
                        <p class="text-gray-400 text-sm">Add funds to your wallet</p>
                     </div>
                  </div>
                  <button onclick="openDepositModal()" class="w-full py-2 rounded-lg bg-green-500/20 hover:bg-green-500/30 border border-green-500/30 text-green-400 font-medium transition-colors">
                     Deposit Now
                  </button>
               </div>

               <!-- Withdraw Card -->
               <div class="p-4 rounded-xl bg-gradient-to-r from-red-900/20 to-red-900/10 border border-red-500/20">
                  <div class="flex items-center gap-3 mb-3">
                     <div class="h-10 w-10 rounded-full bg-red-500/20 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-upload text-red-400">
                           <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                           <polyline points="17 8 12 3 7 8"></polyline>
                           <line x1="12" x2="12" y1="3" y2="15"></line>
                        </svg>
                     </div>
                     <div>
                        <p class="text-white font-medium">Withdraw XRP</p>
                        <p class="text-gray-400 text-sm">Send funds to external wallet</p>
                     </div>
                  </div>
                  <button onclick="openWithdrawModal()" class="w-full py-2 rounded-lg bg-red-500/20 hover:bg-red-500/30 border border-red-500/30 text-red-400 font-medium transition-colors">
                     Withdraw Now
                  </button>
               </div>

               <!-- Buy Shares Card -->
               <div class="p-4 rounded-xl bg-gradient-to-r from-blue-900/20 to-blue-900/10 border border-blue-500/20">
                  <div class="flex items-center gap-3 mb-3">
                     <div class="h-10 w-10 rounded-full bg-blue-500/20 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart text-blue-400">
                           <circle cx="8" cy="21" r="1"></circle>
                           <circle cx="19" cy="21" r="1"></circle>
                           <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                        </svg>
                     </div>
                     <div>
                        <p class="text-white font-medium">Buy Shares</p>
                        <p class="text-gray-400 text-sm">Invest in digital assets</p>
                     </div>
                  </div>
                  <button onclick="window.location.href='{{ url('/sell-shares') }}'" class="w-full py-2 rounded-lg bg-blue-500/20 hover:bg-blue-500/30 border border-blue-500/30 text-blue-400 font-medium transition-colors">
                     Browse Assets
                  </button>
               </div>

               <!-- Exchange Card -->
               <div class="p-4 rounded-xl bg-gradient-to-r from-purple-900/20 to-purple-900/10 border border-purple-500/20">
                  <div class="flex items-center gap-3 mb-3">
                     <div class="h-10 w-10 rounded-full bg-purple-500/20 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-swap text-purple-400">
                           <path d="M12 2v20"></path>
                           <path d="M2 12h20"></path>
                           <path d="m2 8 4 4-4 4"></path>
                           <path d="m22 8-4 4 4 4"></path>
                        </svg>
                     </div>
                     <div>
                        <p class="text-white font-medium">Exchange</p>
                        <p class="text-gray-400 text-sm">Swap between assets</p>
                     </div>
                  </div>
                  <button onclick="openExchangeModal()" class="w-full py-2 rounded-lg bg-purple-500/20 hover:bg-purple-500/30 border border-purple-500/30 text-purple-400 font-medium transition-colors">
                     Exchange Now
                  </button>
               </div>
            </div>
         </div>

         <!-- Transaction History -->
       
      </div>

      <!-- Right Column - Wallet Details -->
      <div class="space-y-6">
         <!-- XRP Wallet Address -->
         <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
            <h3 class="text-xl font-bold text-white mb-4">XRP Wallet</h3>
            <div class="space-y-4">
               <div>
                  <p class="text-gray-400 text-sm mb-2">Your XRP Address</p>
                  <div class="flex items-center gap-2 p-3 rounded-xl bg-white/5 border border-white/10">
                     <code class="text-white font-mono text-sm flex-1 overflow-x-auto">{{ setting('payment_xrp_address', 'rPFLkxQk6xUGdGYEykqe7PR25Gr7LHDxVj') }}</code>
                     <button onclick="copyAddress()" class="p-2 rounded-lg hover:bg-white/10 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-copy text-gray-400">
                           <rect width="14" height="14" x="8" y="8" rx="2" ry="2"></rect>
                           <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"></path>
                        </svg>
                     </button>
                  </div>
               </div>
               
               <div class="p-4 rounded-xl bg-blue-500/10 border border-blue-500/20">
                  <div class="flex items-start gap-3">
                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info w-4 h-4 text-blue-400 mt-0.5">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 16v-4"></path>
                        <path d="M12 8h.01"></path>
                     </svg>
                     <div>
                        <p class="text-blue-200 text-sm font-medium">XRP Network Only</p>
                        <p class="text-blue-300/80 text-xs mt-1">Only send XRP to this address. Sending other assets may result in permanent loss.</p>
                     </div>
                  </div>
               </div>
               
               <div class="space-y-3">
                  <div class="flex justify-between">
                     <span class="text-gray-400">Network Fee</span>
                     <span class="text-white">0.00001 XRP</span>
                  </div>
                  <div class="flex justify-between">
                     <span class="text-gray-400">Minimum Deposit</span>
                     <span class="text-white">10 XRP</span>
                  </div>
                  <div class="flex justify-between">
                     <span class="text-gray-400">Confirmation Time</span>
                     <span class="text-white">3-5 seconds</span>
                  </div>
               </div>
            </div>
         </div>

         <!-- Portfolio Distribution -->
        

         <!-- Quick Stats -->
      
      </div>
   </div>
</div>

<!-- Deposit Modal -->
<div id="depositModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50 backdrop-blur-sm">
   <div class="relative w-full max-w-md max-h-[90vh] overflow-y-auto rounded-xl sm:rounded-2xl bg-[#0A0A0A] border border-white/10 p-4 sm:p-6 animate-in fade-in duration-300">
      <button onclick="closeDepositModal()" class="absolute top-3 right-3 sm:top-4 sm:right-4 p-2 rounded-lg hover:bg-white/5">
         <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x w-5 h-5 text-gray-400">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
         </svg>
      </button>
      
      <div class="mb-6">
         <div class="w-12 h-12 rounded-full bg-green-500/20 flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download w-6 h-6 text-green-400">
               <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
               <polyline points="7 10 12 15 17 10"></polyline>
               <line x1="12" x2="12" y1="15" y2="3"></line>
            </svg>
         </div>
         <h3 class="text-xl font-bold text-white text-center mb-2">Deposit XRP</h3>
         <p class="text-gray-400 text-sm text-center">Add XRP to your wallet</p>
      </div>
      
      <div class="space-y-4">
         <!-- Current XRP Price -->
         <div class="p-4 rounded-xl bg-white/5 border border-white/10">
            <div class="flex items-center justify-between mb-2">
               <span class="text-gray-400">Current XRP Price</span>
               <span id="depositXrpPrice" class="text-white font-bold">$2.1463</span>
            </div>
            <p class="text-gray-400 text-xs">Live price updates every 10 seconds</p>
         </div>
         
         <!-- Amount Input -->
         <div>
            <label class="text-sm font-medium text-gray-400 mb-2 block">Amount to Deposit</label>
            <div class="flex items-center gap-3">
               <div class="flex-1 relative">
                  <input type="number" id="depositAmount" min="10" step="0.1" value="100" class="w-full h-12 px-4 text-lg font-bold text-white bg-white/5 border border-white/10 rounded-xl focus:ring-2 focus:ring-green-500/50 focus:outline-none">
                  <div class="absolute right-3 top-1/2 -translate-y-1/2">
                     <span class="text-gray-400 font-medium">XRP</span>
                  </div>
               </div>
               <button onclick="setMaxDeposit()" class="px-3 py-2 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-gray-400 hover:text-white text-sm">
                  Max
               </button>
            </div>
         </div>
         
         <!-- Estimated Value -->
         <div class="p-4 rounded-xl bg-white/5 border border-white/10">
            <div class="flex justify-between mb-2">
               <span class="text-gray-400">Estimated Value</span>
               <span id="estimatedDepositValue" class="text-white font-bold text-lg">$214.63</span>
            </div>
            <div class="flex justify-between text-sm">
               <span class="text-gray-400">Network Fee</span>
               <span class="text-white">0.00001 XRP</span>
            </div>
         </div>
         
         <!-- Deposit Address -->
         <div>
            <label class="text-sm font-medium text-gray-400 mb-2 block">Your XRP Address</label>
            <div class="p-3 rounded-xl bg-white/5 border border-white/10 mb-4">
               <code class="text-white font-mono text-sm break-all" id="walletDepositAddress">{{ setting('payment_xrp_address', 'rLHzPsX6iXkzUNp9oX9WvCdhC4q0E9P6f') }}</code>
            </div>
            
            <div class="flex justify-center p-4 bg-white rounded-xl mb-4">
               <div id="walletQrCode"></div>
            </div>
            
            <p class="text-gray-400 text-xs text-center">Scan to copy or send XRP from your external wallet</p>
         </div>
         
         <div class="p-4 rounded-xl bg-yellow-500/10 border border-yellow-500/20">
            <div class="flex items-start gap-3">
               <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alert-circle w-4 h-4 text-yellow-400 mt-0.5">
                  <circle cx="12" cy="12" r="10"></circle>
                  <line x1="12" x2="12" y1="8" y2="12"></line>
                  <line x1="12" x2="12.01" y1="16" y2="16"></line>
               </svg>
               <div>
                  <p class="text-yellow-200 text-sm font-medium">Minimum Deposit: 10 XRP</p>
                  <p class="text-yellow-300/80 text-xs mt-1">Deposits below minimum will not be credited to your account.</p>
               </div>
            </div>
         </div>
         
         <div class="pt-4 border-t border-white/10 space-y-3">
            <button onclick="confirmDeposit()" class="w-full inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-3 bg-green-500 text-white hover:bg-green-600 rounded-xl font-bold">
               Confirm Deposit Details
            </button>
            <button onclick="closeDepositModal()" class="w-full inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-3 border border-white/10 text-white hover:bg-white/5 rounded-xl">
               Cancel
            </button>
         </div>
      </div>
   </div>
</div>

<!-- Withdraw Modal -->
<div id="withdrawModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50 backdrop-blur-sm">
   <div class="relative w-full max-w-md max-h-[90vh] overflow-y-auto rounded-xl sm:rounded-2xl bg-[#0A0A0A] border border-white/10 p-4 sm:p-6 animate-in fade-in duration-300">
      <button onclick="closeWithdrawModal()" class="absolute top-3 right-3 sm:top-4 sm:right-4 p-2 rounded-lg hover:bg-white/5">
         <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x w-5 h-5 text-gray-400">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
         </svg>
      </button>
      
      <div class="mb-6">
         <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-upload w-6 h-6 text-red-400">
               <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
               <polyline points="17 8 12 3 7 8"></polyline>
               <line x1="12" x2="12" y1="3" y2="15"></line>
            </svg>
         </div>
         <h3 class="text-xl font-bold text-white text-center mb-2">Withdraw XRP</h3>
         <p class="text-gray-400 text-sm text-center">Min withdrawal: ${{ number_format(setting('payment_min_withdrawal', 10.00), 2) }}</p>
      </div>
      
      <div class="space-y-4">
         <!-- Available Balance -->
         <div class="p-4 rounded-xl bg-white/5 border border-white/10">
            <div class="flex items-center justify-between mb-2">
               <span class="text-gray-400">Available Balance</span>
               <span class="text-white font-bold">5,800.50 XRP</span>
            </div>
            <div class="flex items-center justify-between">
               <span class="text-gray-400">Current Value</span>
               <span id="withdrawBalanceValue" class="text-white font-bold">$12,450.25</span>
            </div>
         </div>
         
         <!-- Recipient Address -->
         <div>
            <label class="text-sm font-medium text-gray-400 mb-2 block">Recipient XRP Address</label>
            <input type="text" id="withdrawAddress" class="w-full h-12 px-4 text-white bg-white/5 border border-white/10 rounded-xl focus:ring-2 focus:ring-red-500/50 focus:outline-none" placeholder="Enter XRP address">
         </div>
         
         <!-- Amount Input -->
         <div>
            <label class="text-sm font-medium text-gray-400 mb-2 block">Amount to Withdraw</label>
            <div class="flex items-center gap-3">
               <div class="flex-1 relative">
                  <input type="number" id="withdrawAmount" min="10" step="0.1" value="100" class="w-full h-12 px-4 text-lg font-bold text-white bg-white/5 border border-white/10 rounded-xl focus:ring-2 focus:ring-red-500/50 focus:outline-none">
                  <div class="absolute right-3 top-1/2 -translate-y-1/2">
                     <span class="text-gray-400 font-medium">XRP</span>
                  </div>
               </div>
               <button onclick="setMaxWithdraw()" class="px-3 py-2 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-gray-400 hover:text-white text-sm">
                  Max
               </button>
            </div>
         </div>
         
         <!-- Transaction Details -->
         <div class="p-4 rounded-xl bg-white/5 border border-white/10">
            <div class="space-y-2">
               <div class="flex justify-between">
                  <span class="text-gray-400">Amount</span>
                  <span id="withdrawXrpAmount" class="text-white">100 XRP</span>
               </div>
               <div class="flex justify-between">
                  <span class="text-gray-400">Network Fee</span>
                  <span class="text-white">0.00001 XRP</span>
               </div>
               <div class="flex justify-between">
                  <span class="text-gray-400">Total</span>
                  <span id="withdrawTotal" class="text-white font-bold">100.00001 XRP</span>
               </div>
               <div class="flex justify-between pt-2 border-t border-white/10">
                  <span class="text-gray-400">Estimated Value</span>
                  <span id="withdrawValue" class="text-white font-bold text-lg">$214.63</span>
               </div>
            </div>
         </div>
         
         <div class="p-4 rounded-xl bg-yellow-500/10 border border-yellow-500/20">
            <div class="flex items-start gap-3">
               <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alert-triangle w-4 h-4 text-yellow-400 mt-0.5">
                  <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                  <path d="M12 9v4"></path>
                  <path d="M12 17h.01"></path>
               </svg>
               <div>
                  <p class="text-yellow-200 text-sm font-medium">Important Notice</p>
                  <p class="text-yellow-300/80 text-xs mt-1">Withdrawals are irreversible. Please verify the recipient address before confirming.</p>
               </div>
            </div>
         </div>
         
         <div class="pt-4 border-t border-white/10 space-y-3">
            <button onclick="confirmWithdrawal()" class="w-full inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-3 bg-red-500 text-white hover:bg-red-600 rounded-xl font-bold">
               Confirm Withdrawal
            </button>
            <button onclick="closeWithdrawModal()" class="w-full inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-3 border border-white/10 text-white hover:bg-white/5 rounded-xl">
               Cancel
            </button>
         </div>
      </div>
   </div>
</div>

<!-- Success Modal (Reusable) -->
<div id="successModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50 backdrop-blur-sm">
   <div class="relative w-full max-w-md max-h-[90vh] overflow-y-auto rounded-xl sm:rounded-2xl bg-[#0A0A0A] border border-white/10 p-4 sm:p-6 text-center animate-in fade-in duration-300">
      <div class="mb-4">
         <div class="w-16 h-16 rounded-full bg-green-500/20 flex items-center justify-center mx-auto">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-circle w-8 h-8 text-green-400">
               <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
               <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
         </div>
      </div>
      
      <h3 id="successTitle" class="text-xl font-bold text-white mb-2">Success!</h3>
      <p id="successMessage" class="text-gray-400 text-sm mb-6"></p>
      
      <div id="successDetails" class="p-4 rounded-xl bg-white/5 border border-white/10 mb-6">
         <!-- Details will be populated dynamically -->
      </div>
      
      <div class="space-y-3">
         <button onclick="closeSuccessModal()" class="w-full inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-3 bg-white text-black hover:bg-gray-200 rounded-xl font-bold">
            View Transaction
         </button>
         <button onclick="closeSuccessModal()" class="w-full inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-3 border border-white/10 text-white hover:bg-white/5 rounded-xl">
            Close
         </button>
      </div>
   </div>
</div>

<style>
@keyframes pulse {
   0%, 100% { opacity: 1; }
   50% { opacity: 0.5; }
}
.animate-pulse {
   animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
.price-up { color: #10b981; transition: color 0.3s ease; }
.price-down { color: #ef4444; transition: color 0.3s ease; }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
// Global variables
let liveXrpPrice = 2.1463;
let availableXrpBalance = 5800.50;
let investedValue = 22400.00;

// Function to fetch live prices from Binance
async function fetchLivePrice() {
   try {
      const response = await fetch('https://api.binance.com/api/v3/ticker/24hr?symbol=XRPUSDT');
      const data = await response.json();
      
      return {
         currentPrice: parseFloat(data.lastPrice),
         priceChange: parseFloat(data.priceChange),
         priceChangePercent: parseFloat(data.priceChangePercent),
         highPrice: parseFloat(data.highPrice),
         lowPrice: parseFloat(data.lowPrice),
         volume: parseFloat(data.volume),
         weightedAvgPrice: parseFloat(data.weightedAvgPrice)
      };
   } catch (error) {
      console.error('Error fetching live price:', error);
      return null;
   }
}

// Update live prices display
async function updateLivePrices() {
   const priceData = await fetchLivePrice();
   
   if (priceData) {
      liveXrpPrice = priceData.currentPrice;
      
      // Update price displays
      document.getElementById('liveXrpPrice').textContent = priceData.currentPrice.toFixed(4);
      document.getElementById('depositXrpPrice').textContent = `$${priceData.currentPrice.toFixed(4)}`;
      
      // Update price change
      const priceChangePercent = priceData.priceChangePercent;
      const isPositive = priceChangePercent >= 0;
      
      const changeElement = document.getElementById('xrpChange');
      changeElement.textContent = `${isPositive ? '+' : ''}${priceChangePercent.toFixed(2)}%`;
      changeElement.className = `${isPositive ? 'text-green-400' : 'text-red-400'} text-sm`;
      
      // Update high, low, volume
      document.getElementById('xrpHigh').textContent = priceData.highPrice.toFixed(4);
      document.getElementById('xrpLow').textContent = priceData.lowPrice.toFixed(4);
      
      // Format volume
      let volume = priceData.volume;
      let volumeText;
      if (volume >= 1000000000) {
         volumeText = `${(volume / 1000000000).toFixed(2)}B`;
      } else if (volume >= 1000000) {
         volumeText = `${(volume / 1000000).toFixed(2)}M`;
      } else {
         volumeText = `${(volume / 1000).toFixed(2)}K`;
      }
      document.getElementById('xrpVolume').textContent = volumeText;
      
      // Update market cap (estimated)
      const marketCap = (priceData.currentPrice * 42600000000).toFixed(0);
      document.getElementById('xrpMarketCap').textContent = `${(marketCap / 1000000000).toFixed(1)}B`;
      
      // Update deposit/withdraw calculations
      updateDepositEstimate();
      updateWithdrawEstimate();
   }
}

// Copy address to clipboard
function copyAddress() {
   const address = '{{ setting('payment_xrp_address', 'rPFLkxQk6xUGdGYEykqe7PR25Gr7LHDxVj') }}';
   navigator.clipboard.writeText(address).then(() => {
      // Show temporary feedback
      const button = event.target.closest('button');
      const originalHTML = button.innerHTML;
      button.innerHTML = `
         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check text-green-400">
            <path d="M20 6 9 17l-5-5"></path>
         </svg>
      `;
      setTimeout(() => {
         button.innerHTML = originalHTML;
      }, 2000);
   });
}

// Deposit Modal Functions
function openDepositModal() {
   document.getElementById('depositModal').classList.remove('hidden');
   updateDepositEstimate();
}

function closeDepositModal() {
   document.getElementById('depositModal').classList.add('hidden');
}

function setMaxDeposit() {
   // For demo purposes, set to a reasonable amount
   document.getElementById('depositAmount').value = 1000;
   updateDepositEstimate();
}

function updateDepositEstimate() {
   const amount = parseFloat(document.getElementById('depositAmount').value) || 0;
   const value = amount * liveXrpPrice;
   document.getElementById('estimatedDepositValue').textContent = `$${value.toFixed(2)}`;
}

function confirmDeposit() {
   const amount = parseFloat(document.getElementById('depositAmount').value) || 0;
   
   if (amount < 10) {
      alert('Minimum deposit amount is 10 XRP');
      return;
   }
   
   const value = amount * liveXrpPrice;
   
   // Update success modal
   document.getElementById('successTitle').textContent = 'Deposit Initiated!';
   document.getElementById('successMessage').textContent = 'Your deposit has been initiated successfully.';
   document.getElementById('successDetails').innerHTML = `
      <div class="space-y-2">
         <div class="flex justify-between">
            <span class="text-gray-400">Amount</span>
            <span class="text-white font-medium">${amount.toFixed(2)} XRP</span>
         </div>
         <div class="flex justify-between">
            <span class="text-gray-400">Value</span>
            <span class="text-white font-medium">$${value.toFixed(2)}</span>
         </div>
         <div class="flex justify-between">
            <span class="text-gray-400">Status</span>
            <span class="text-yellow-400 font-medium">Pending Confirmation</span>
         </div>
      </div>
   `;
   
   closeDepositModal();
   document.getElementById('successModal').classList.remove('hidden');
}

// Withdraw Modal Functions
function openWithdrawModal() {
   document.getElementById('withdrawModal').classList.remove('hidden');
   updateWithdrawEstimate();
}

function closeWithdrawModal() {
   document.getElementById('withdrawModal').classList.add('hidden');
}

function setMaxWithdraw() {
   document.getElementById('withdrawAmount').value = availableXrpBalance.toFixed(2);
   updateWithdrawEstimate();
}

function updateWithdrawEstimate() {
   const amount = parseFloat(document.getElementById('withdrawAmount').value) || 0;
   const value = amount * liveXrpPrice;
   
   document.getElementById('withdrawXrpAmount').textContent = `${amount.toFixed(2)} XRP`;
   document.getElementById('withdrawTotal').textContent = `${(amount + 0.00001).toFixed(5)} XRP`;
   document.getElementById('withdrawValue').textContent = `$${value.toFixed(2)}`;
   
   // Update balance value
   const balanceValue = availableXrpBalance * liveXrpPrice;
   document.getElementById('withdrawBalanceValue').textContent = `$${balanceValue.toFixed(2)}`;
}

function confirmWithdrawal() {
   const amount = parseFloat(document.getElementById('withdrawAmount').value) || 0;
   const address = document.getElementById('withdrawAddress').value.trim();
   
   if (!address) {
      alert('Please enter a valid XRP address');
      return;
   }
   
   if (amount < 10) {
      alert('Minimum withdrawal amount is 10 XRP');
      return;
   }
   
   if (amount > availableXrpBalance) {
      alert('Insufficient balance');
      return;
   }
   
   const value = amount * liveXrpPrice;
   
   // Update success modal
   document.getElementById('successTitle').textContent = 'Withdrawal Submitted!';
   document.getElementById('successMessage').textContent = 'Your withdrawal request has been submitted.';
   document.getElementById('successDetails').innerHTML = `
      <div class="space-y-2">
         <div class="flex justify-between">
            <span class="text-gray-400">Amount</span>
            <span class="text-white font-medium">${amount.toFixed(2)} XRP</span>
         </div>
         <div class="flex justify-between">
            <span class="text-gray-400">Value</span>
            <span class="text-white font-medium">$${value.toFixed(2)}</span>
         </div>
         <div class="flex justify-between">
            <span class="text-gray-400">Recipient</span>
            <span class="text-white font-mono text-xs">${address.substring(0, 12)}...${address.substring(address.length - 6)}</span>
         </div>
         <div class="flex justify-between">
            <span class="text-gray-400">Status</span>
            <span class="text-yellow-400 font-medium">Processing</span>
         </div>
      </div>
   `;
   
   closeWithdrawModal();
   document.getElementById('successModal').classList.remove('hidden');
}

// Exchange Modal (placeholder)
function openExchangeModal() {
   alert('Exchange functionality coming soon!');
}

// View all transactions
function viewAllTransactions() {
   alert('Transaction history page coming soon!');
}

// Close success modal
function closeSuccessModal() {
   document.getElementById('successModal').classList.add('hidden');
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
   // Fetch initial live data
   updateLivePrices();
   
   // Update live data every 10 seconds
   setInterval(updateLivePrices, 10000);
   
   // Add event listeners for real-time calculations
   document.getElementById('depositAmount').addEventListener('input', updateDepositEstimate);
   document.getElementById('withdrawAmount').addEventListener('input', updateWithdrawEstimate);

   // Initialize QR Code
   const xrpAddress = "{{ setting('payment_xrp_address', 'rLHzPsX6iXkzUNp9oX9WvCdhC4q0E9P6f') }}";
   new QRCode(document.getElementById("walletQrCode"), {
      text: xrpAddress,
      width: 128,
      height: 128,
      colorDark : "#000000",
      colorLight : "#ffffff",
      correctLevel : QRCode.CorrectLevel.H
   });
});
</script>
@endsection
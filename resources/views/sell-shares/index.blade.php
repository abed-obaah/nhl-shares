@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-4 sm:space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-700 px-3 sm:px-4 md:px-6">
   <!-- Header -->
   <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
      <div>
         <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">SELL SHARES</h1>
         <p class="text-gray-400 text-sm sm:text-base">Sell your digital asset shares back to the marketplace</p>
      </div>
      <div class="flex gap-2">
         <button onclick="window.location.href='{{ route('portfolio.index') }}'" class="inline-flex items-center justify-center whitespace-nowrap rounded-lg text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent h-10 px-3 sm:px-4 py-2 text-gray-400 hover:text-white w-full sm:w-auto">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left w-3 h-3 sm:w-4 sm:h-4 mr-2">
               <path d="m12 19-7-7 7-7"></path>
               <path d="M19 12H5"></path>
            </svg>
            <span class="truncate">Back to Portfolio</span>
         </button>
      </div>
   </div>
   
   <!-- Two Column Layout -->
   <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
      <!-- Left Column - Your Shares -->
      <div class="lg:col-span-2 space-y-4 sm:space-y-6">
         <!-- Current Value Card with Live Prices -->
         <div class="rounded-2xl bg-gradient-to-br from-blue-900/20 to-purple-900/20 border border-white/10 p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
               <div>
                  <div class="flex items-center gap-2">
                     <p class="text-gray-400 text-sm">Total Portfolio Value</p>
                     <div id="livePriceIndicator" class="flex items-center gap-1 px-2 py-1 rounded-full bg-green-500/20 border border-green-500/30">
                        <div class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></div>
                        <span class="text-green-400 text-xs font-medium">Live</span>
                     </div>
                  </div>
                  <p class="text-2xl sm:text-3xl font-bold text-white">$<span id="portfolioValue">{{ number_format($portfolioValue, 2) }}</span></p>
                  <p class="text-sm text-gray-400 mt-1">
                     <span class="text-green-400">Total Holdings</span>
                  </p>
               </div>
               <div class="flex gap-3">
                  <div class="text-right">
                     <p class="text-gray-400 text-sm">XRP/USDT</p>
                     <p class="text-white font-bold text-lg">$<span id="xrpPrice">2.1463</span></p>
                     <p class="text-xs" id="xrpChange">
                        <span class="text-red-400">-1.51%</span>
                     </p>
                  </div>
                  <div class="text-right">
                     <p class="text-gray-400 text-sm">24h Volume</p>
                     <p class="text-white font-bold text-lg">$<span id="xrpVolume">214.14M</span></p>
                  </div>
               </div>
            </div>
         </div>
         
         <!-- Shares Selection -->
         <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-4 sm:p-6">
            <h3 class="text-lg sm:text-xl font-bold text-white mb-4">Select Shares to Sell</h3>
            
            <!-- Search and Filter -->
            <div class="flex flex-col sm:flex-row gap-3 mb-6">
               <div class="relative flex-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search absolute left-3 top-1/2 -translate-y-1/2 w-3 h-3 sm:w-4 sm:h-4 text-gray-500">
                     <path d="m21 21-4.34-4.34"></path>
                     <circle cx="11" cy="11" r="8"></circle>
                  </svg>
                  <input id="searchShares" class="flex h-10 w-full border px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 pl-8 sm:pl-9 bg-white/5 border-white/10 text-white rounded-lg sm:rounded-xl focus:ring-purple-500/50" placeholder="Search shares...">
               </div>
            </div>
            
            <!-- Shares List -->
            <div class="space-y-3" id="sharesList">
                @forelse($groupedShares as $share)
                <div class="share-item p-3 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition-colors cursor-pointer" 
                     data-id="{{ $share['team_code'] }}"
                     onclick='selectShare(@json($share))'>
                     <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                           <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                              <span class="font-bold text-white text-xs">{{ substr($share['team_code'], 0, 3) }}</span>
                           </div>
                           <div>
                              <p class="font-bold text-white">{{ $share['team_name'] }}</p>
                              <p class="text-xs text-gray-400">{{ $share['team_code'] }}</p>
                           </div>
                        </div>
                        <div class="text-right">
                           <p class="text-white font-bold">{{ $share['quantity'] }} shares</p>
                           <p class="text-xs text-green-400">
                              Active
                           </p>
                        </div>
                     </div>
                </div>
                @empty
                <div class="text-center py-8 text-gray-500">
                    You don't have any active shares to sell.
                </div>
                @endforelse
            </div>
         </div>
      </div>
      
      <!-- Right Column - Sell Details -->
      <div class="space-y-4 sm:space-y-6">
         <!-- Selected Share Details -->
         <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-4 sm:p-6">
            <h3 class="text-lg sm:text-xl font-bold text-white mb-4">Sell Details</h3>
            
            <div id="noSelection" class="text-center py-8">
               <div class="text-gray-400 mb-3">
                  <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package w-10 h-10 mx-auto">
                     <path d="M16.5 9.4 7.55 4.24"></path>
                     <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                     <polyline points="3.29 7 12 12 20.71 7"></polyline>
                     <line x1="12" y1="22" x2="12" y2="12"></line>
                  </svg>
               </div>
               <p class="text-gray-400 text-sm">Select shares from the list to begin selling</p>
            </div>
            
            <div id="sellDetails" class="hidden space-y-4">
               <!-- Share Info -->
               <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                  <div class="flex items-center gap-3 mb-3">
                     <div id="shareIcon" class="h-10 w-10 rounded-full flex items-center justify-center bg-gray-700">
                        <!-- Icon will be dynamically added via JS logic if needed, or simplifed -->
                        <span id="shareIconText" class="font-bold text-white text-xs"></span>
                     </div>
                     <div>
                        <p id="shareName" class="font-bold text-white text-lg"></p>
                        <p id="shareCategory" class="text-sm text-gray-400"></p>
                     </div>
                  </div>
                  
                  <div class="space-y-2">
                     <div class="flex justify-between">
                        <span class="text-gray-400 text-sm">Current Price</span>
                        <span id="currentPrice" class="text-white font-bold"></span>
                     </div>
                     <div class="flex justify-between">
                        <span class="text-gray-400 text-sm">Your Shares</span>
                        <span id="yourShares" class="text-white"></span>
                     </div>
                     <div class="flex justify-between">
                        <span class="text-gray-400 text-sm">Total Value</span>
                        <span id="avgPrice" class="text-white"></span>
                     </div>
                  </div>
               </div>
               
               <!-- Quantity Selection -->
               <div>
                  <div class="flex justify-between items-center mb-2">
                     <label class="text-sm font-medium text-gray-400">Quantity to Sell</label>
                     <button onclick="setMaxQuantity()" class="text-xs text-purple-400 hover:text-purple-300 font-medium">Sell All</button>
                  </div>
                  <div class="flex items-center gap-3">
                     <button onclick="decrementSellQuantity()" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-minus w-4 h-4 text-white">
                           <path d="M5 12h14"></path>
                        </svg>
                     </button>
                     <input type="number" id="sellQuantity" min="1" value="1" class="flex-1 h-12 text-center text-lg font-bold text-white bg-white/5 border border-white/10 rounded-xl focus:ring-2 focus:ring-purple-500/50 focus:outline-none">
                     <button onclick="incrementSellQuantity()" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus w-4 h-4 text-white">
                           <path d="M5 12h14"></path>
                           <path d="M12 5v14"></path>
                        </svg>
                     </button>
                  </div>
               </div>
               
               <!-- Estimated Proceeds -->
               <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                  <div class="flex justify-between mb-2">
                     <span class="text-gray-400">Estimated Proceeds</span>
                     <span id="estimatedProceeds" class="text-white font-bold text-lg"></span>
                  </div>
                  <div class="flex justify-between text-sm">
                     <span class="text-gray-400">After 2% Marketplace Fee</span>
                     <span id="netProceeds" class="text-white"></span>
                  </div>
               </div>
               
               <!-- Sell Button -->
               <button onclick="openSellConfirmation()" class="w-full inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-3 bg-red-500 text-white hover:bg-red-600 rounded-xl font-bold">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-out w-4 h-4 mr-2">
                     <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                     <polyline points="16 17 21 12 16 7"></polyline>
                     <line x1="21" x2="9" y1="12" y2="12"></line>
                  </svg>
                  Sell Shares
               </button>
            </div>
         </div>
         
         <!-- Recent Sales -->
         <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-4 sm:p-6">
            <h3 class="text-lg sm:text-xl font-bold text-white mb-4">Recent Activity</h3>
            <div class="space-y-3">
               @forelse($recentSales as $activity)
               <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                  <div>
                     <p class="text-white font-medium text-sm">{{ $activity->action }}</p>
                     <p class="text-gray-400 text-xs">{{ $activity->created_at->diffForHumans() }}</p>
                  </div>
                  <div class="text-right">
                     <p class="text-white font-bold">{{ $activity->amount_display }}</p>
                  </div>
               </div>
               @empty
                <div class="text-center text-gray-500 text-sm">No recent sales</div>
               @endforelse
            </div>
         </div>
      </div>
   </div>
</div>

<!-- Sell Confirmation Modal -->
<div id="sellModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
   <div class="relative w-full max-w-md rounded-2xl bg-[#0A0A0A] border border-white/10 p-6 animate-in fade-in duration-300">
      <button onclick="closeSellModal()" class="absolute top-4 right-4 p-2 rounded-lg hover:bg-white/5">
         <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x w-5 h-5 text-gray-400">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
         </svg>
      </button>
      
      <div class="mb-6">
         <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alert-triangle w-6 h-6 text-red-400">
               <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
               <path d="M12 9v4"></path>
               <path d="M12 17h.01"></path>
            </svg>
         </div>
         <h3 class="text-xl font-bold text-white text-center mb-2">Confirm Sale</h3>
         <p class="text-gray-400 text-sm text-center">Are you sure you want to sell these shares?</p>
      </div>
      
      <div class="space-y-4">
         <div class="p-4 rounded-xl bg-white/5 border border-white/10">
            <div class="flex items-center justify-between mb-2">
               <span class="text-gray-400">Share Type</span>
               <span id="confirmShareName" class="text-white font-medium"></span>
            </div>
            <div class="flex items-center justify-between mb-2">
               <span class="text-gray-400">Quantity</span>
               <span id="confirmQuantity" class="text-white font-medium"></span>
            </div>
            <div class="flex items-center justify-between mb-2">
               <span class="text-gray-400">Price per Share</span>
               <span id="confirmPrice" class="text-white font-medium"></span>
            </div>
            <div class="flex items-center justify-between">
               <span class="text-gray-400">Total Proceeds</span>
               <span id="confirmTotal" class="text-white font-bold text-lg"></span>
            </div>
         </div>
         
         <div class="p-4 rounded-xl bg-yellow-500/10 border border-yellow-500/20">
            <div class="flex items-start gap-3">
               <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info w-4 h-4 text-yellow-400 mt-0.5">
                  <circle cx="12" cy="12" r="10"></circle>
                  <path d="M12 16v-4"></path>
                  <path d="M12 8h.01"></path>
               </svg>
               <div>
                  <p class="text-yellow-200 text-sm font-medium">Admin Approval Required</p>
                  <p class="text-yellow-300/80 text-xs mt-1">This sale requires admin approval. Funds will be credited to your wallet within 24-48 hours after approval.</p>
               </div>
            </div>
         </div>
         
         <div class="pt-4 border-t border-white/10 space-y-3">
            <button id="confirmSaleBtn" onclick="confirmSale()" class="w-full inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-3 bg-red-500 text-white hover:bg-red-600 rounded-xl font-bold">
               Confirm Sale
            </button>
            <button onclick="closeSellModal()" class="w-full inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-3 border border-white/10 text-white hover:bg-white/5 rounded-xl">
               Cancel
            </button>
         </div>
      </div>
   </div>
</div>

<script>
let selectedShare = null;
let sellQuantity = 1;

function selectShare(share) {
   selectedShare = share;
   sellQuantity = 1;
   
   // Remove selection from all items
   document.querySelectorAll('.share-item').forEach(item => {
      item.classList.remove('border-purple-500/50', 'bg-purple-500/5');
   });
   
   // Add selection to clicked item
   document.querySelector(`[data-id="${share.team_code}"]`).classList.add('border-purple-500/50', 'bg-purple-500/5');
   
   // Update sell details
   document.getElementById('noSelection').classList.add('hidden');
   document.getElementById('sellDetails').classList.remove('hidden');
   
   document.getElementById('shareIconText').innerText = share.team_code.substring(0, 3);
   document.getElementById('shareName').innerText = share.team_name;
   document.getElementById('shareCategory').innerText = share.team_code;
   
   const currentPrice = parseFloat(share.current_price);
   
   document.getElementById('currentPrice').innerText = '$' + currentPrice.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
   document.getElementById('yourShares').innerText = share.quantity + ' shares';
   document.getElementById('avgPrice').innerText = '$' + parseFloat(share.total_value).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});

   // Update quantity input
   document.getElementById('sellQuantity').value = 1;
   document.getElementById('sellQuantity').max = share.quantity;
   
   updateEstimatedProceeds();
}

// Update estimated proceeds
function updateEstimatedProceeds() {
   if (!selectedShare) return;
   
   const quantity = parseInt(document.getElementById('sellQuantity').value) || 1;
   const currentPrice = parseFloat(selectedShare.current_price);
   const total = currentPrice * quantity;
   const fee = total * 0.02; // 2% marketplace fee
   const net = total - fee;
   
   document.getElementById('estimatedProceeds').innerText = '$' + total.toFixed(2);
   document.getElementById('netProceeds').innerText = '$' + net.toFixed(2);
}

// Set max quantity
function setMaxQuantity() {
   if (!selectedShare) return;
   document.getElementById('sellQuantity').value = selectedShare.quantity;
   sellQuantity = selectedShare.quantity;
   updateEstimatedProceeds();
}

// Increment sell quantity
function incrementSellQuantity() {
   if (!selectedShare) return;
   const input = document.getElementById('sellQuantity');
   let value = parseInt(input.value) || 1;
   
   if (value < selectedShare.quantity) {
      value++;
      input.value = value;
      sellQuantity = value;
      updateEstimatedProceeds();
   }
}

// Decrement sell quantity
function decrementSellQuantity() {
   const input = document.getElementById('sellQuantity');
   let value = parseInt(input.value) || 1;
   
   if (value > 1) {
      value--;
      input.value = value;
      sellQuantity = value;
      updateEstimatedProceeds();
   }
}

function openSellConfirmation() {
   if (!selectedShare) return;
   
   const quantity = parseInt(document.getElementById('sellQuantity').value) || 1;
   const currentPrice = parseFloat(selectedShare.current_price);
   const total = currentPrice * quantity;
   
   document.getElementById('confirmShareName').innerText = selectedShare.team_name;
   document.getElementById('confirmQuantity').innerText = quantity;
   document.getElementById('confirmPrice').innerText = '$' + currentPrice.toFixed(2);
   document.getElementById('confirmTotal').innerText = '$' + total.toFixed(2);
   
   document.getElementById('sellModal').classList.remove('hidden');
}

function closeSellModal() {
   document.getElementById('sellModal').classList.add('hidden');
}

async function confirmSale() {
    if (!selectedShare) return;
    
    const btn = document.getElementById('confirmSaleBtn');
    btn.disabled = true;
    btn.innerText = 'Processing...';

    const quantity = parseInt(document.getElementById('sellQuantity').value) || 1;

    try {
        const response = await fetch('{{ route('sell-shares.submit') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                team_code: selectedShare.team_code,
                quantity: quantity
            })
        });

        const data = await response.json();

        if (data.success) {
            alert('Sale submitted for approval!');
            window.location.reload();
        } else {
            alert('Error: ' + data.message);
            btn.disabled = false;
            btn.innerText = 'Confirm Sale';
        }
    } catch (error) {
        console.error('Sale error:', error);
        alert('An unexpected error occurred.');
        btn.disabled = false;
        btn.innerText = 'Confirm Sale';
    }
}

// Search functionality
document.getElementById('searchShares').addEventListener('input', function(e) {
   const searchTerm = e.target.value.toLowerCase();
   const shareItems = document.querySelectorAll('.share-item');
   
   shareItems.forEach(item => {
      const shareName = item.querySelector('p.font-bold').textContent.toLowerCase();
      const shareDesc = item.querySelector('p.text-xs').textContent.toLowerCase();
      
      if (shareName.includes(searchTerm) || shareDesc.includes(searchTerm)) {
         item.classList.remove('hidden');
      } else {
         item.classList.add('hidden');
      }
   });
});
</script>
@endsection
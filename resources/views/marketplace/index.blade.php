@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-4 sm:space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-700 px-3 sm:px-4 md:px-6">
   <!-- Header -->
   <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
      <div>
         <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">MARKETPLACE</h1>
         <p class="text-gray-400 text-sm sm:text-base">Purchase shares of stadium digital assets</p>
      </div>
      
      <!-- Wallet Balance Display (Optional/Helper) -->
      <div class="hidden sm:flex items-center gap-2 px-4 py-2 bg-white/5 rounded-lg border border-white/10">
          <span class="text-gray-400 text-sm">Wallet Balance:</span>
          <span class="text-white font-bold">${{ number_format(auth()->user()->wallet->available_balance ?? 0, 2) }}</span>
      </div>
   </div>
   
   <!-- Stats Bar -->
   <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
      <div class="p-3 sm:p-4 rounded-xl bg-white/[0.02] border border-white/5">
         <p class="text-xs sm:text-sm text-gray-400">Available Shares</p>
         <p class="text-xl sm:text-2xl font-bold text-white mt-1">{{ $shares->count() }}</p>
      </div>
      <div class="p-3 sm:p-4 rounded-xl bg-white/[0.02] border border-white/5">
         <p class="text-xs sm:text-sm text-gray-400">Total Market Cap</p>
         <p class="text-xl sm:text-2xl font-bold text-white mt-1">${{ number_format($marketCap, 2) }}</p>
      </div>
      <div class="p-3 sm:p-4 rounded-xl bg-white/[0.02] border border-white/5">
         <p class="text-xs sm:text-sm text-gray-400">Your Balance</p>
         <p class="text-xl sm:text-2xl font-bold text-white mt-1">${{ number_format(auth()->user()->wallet->available_balance ?? 0, 2) }}</p>
      </div>
   </div>
   
   <!-- Shares Grid -->
   <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
      @forelse($shares as $share)
      <div class="group rounded-2xl bg-gradient-to-br from-gray-900/40 to-black/40 border border-white/10 p-4 sm:p-6 relative overflow-hidden hover:border-purple-500/30 transition-all duration-300 hover:scale-[1.02]">
         <!-- Background Icon/Effect -->
         <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-ticket w-20 h-20 text-white">
                <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/> 
                <path d="M13 5v2"/> <path d="M13 17v2"/> <path d="M13 11v2"/>
            </svg>
         </div>
         
         <div class="relative z-10">
            <!-- Badge -->
            <div class="flex items-start justify-between mb-4">
               <div class="p-2.5 rounded-xl bg-purple-500/20">
                  <span class="font-bold text-purple-400 text-lg">{{ $share->team_code }}</span>
               </div>
               <div class="flex flex-col items-end gap-1">
                   <span class="px-2.5 py-1 rounded-full bg-white/5 text-gray-400 text-xs font-mono">{{ $share->share_id }}</span>
                   @if($share->status === 'pending')
                        <span class="px-2 py-0.5 rounded-full bg-yellow-500/10 text-yellow-400 text-[10px] font-bold uppercase tracking-wider">Coming Soon</span>
                   @else
                        <span class="px-2 py-0.5 rounded-full bg-green-500/10 text-green-400 text-[10px] font-bold uppercase tracking-wider">Active</span>
                   @endif
               </div>
            </div>
            
            <h3 class="text-lg sm:text-xl font-bold text-white mb-1">{{ $share->team_name }}</h3>
            <p class="text-gray-400 text-sm mb-4">Digital Asset Share</p>
            
            <div class="space-y-3">
               <div class="flex items-center justify-between">
                  <span class="text-gray-400 text-sm">Price</span>
                  <div class="flex items-center gap-1.5">
                     <span class="text-white font-bold text-lg">${{ number_format($share->value, 2) }}</span>
                  </div>
               </div>
               
               <div class="pt-3 border-t border-white/10">
                  @if($share->status === 'active')
                      <button onclick="openBuyModal({{ json_encode($share) }})" class="w-full inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-3 bg-white text-black hover:bg-gray-200 rounded-xl font-bold">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart w-4 h-4 mr-2">
                            <circle cx="8" cy="21" r="1"></circle>
                            <circle cx="19" cy="21" r="1"></circle>
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                         </svg>
                         Buy Share
                      </button>
                  @else
                      <button disabled class="w-full inline-flex items-center justify-center whitespace-nowrap text-sm font-medium px-4 py-3 bg-white/5 text-gray-400 rounded-xl font-bold cursor-not-allowed border border-white/5">
                         Unavailable
                      </button>
                  @endif
               </div>
            </div>
         </div>
      </div>
      @empty
      <div class="col-span-full py-12 text-center text-gray-500">
          <p class="text-lg">No shares currently available in the marketplace.</p>
      </div>
      @endforelse
   </div>
   
   <!-- Pagination -->
   <div class="mt-8">
       {{ $shares->links() }}
   </div>
   
</div>

<!-- Buy Modal -->
<div id="buyModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm transition-opacity duration-300">
   <div class="relative w-full max-w-md rounded-2xl bg-[#111] border border-white/10 p-6 shadow-2xl transform transition-transform duration-300 scale-95" id="buyModalContent">
      <button onclick="closeBuyModal()" class="absolute top-4 right-4 p-2 rounded-lg hover:bg-white/5 text-gray-400 hover:text-white transition-colors">
         <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x w-5 h-5">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
         </svg>
      </button>
      
      <div class="mb-6">
         <h3 class="text-xl font-bold text-white">Confirm Purchase</h3>
         <p class="text-gray-400 text-sm">Review transaction details</p>
      </div>
      
      <div class="space-y-4">
         <div class="p-4 rounded-xl bg-white/5 border border-white/10">
            <div class="flex items-center justify-between mb-2">
               <span class="text-gray-400 text-sm">Asset</span>
               <span class="text-white font-medium" id="modalShareName"></span>
            </div>
            <div class="flex items-center justify-between mb-2">
               <span class="text-gray-400 text-sm">ID</span>
               <span class="text-white font-mono text-sm" id="modalShareId"></span>
            </div>
            <div class="flex items-center justify-between">
               <span class="text-gray-400 text-sm">Price</span>
               <span class="text-white font-bold" id="modalPrice"></span>
            </div>
         </div>
         
         <div class="p-4 rounded-xl bg-white/5 border border-white/10">
             <div class="flex items-center justify-between">
                <span class="text-gray-400 text-sm">Your Balance</span>
                <span class="text-white text-sm font-medium" id="modalUserBalance">${{ number_format(auth()->user()->wallet->balance ?? 0, 2) }}</span>
             </div>
             <div id="insufficientFundsWarning" class="hidden mt-2 text-xs text-red-400">
                 ⚠️ Insufficient funds for this purchase.
             </div>
         </div>
         
         <div class="pt-4 border-t border-white/10">
            <button id="confirmBuyBtn" onclick="confirmPurchase()" class="w-full inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-3 bg-white text-black hover:bg-gray-200 rounded-xl font-bold">
               Confirm Purchase
            </button>
         </div>
      </div>
   </div>
</div>

<script>
let selectedShare = null;
const userBalance = {{ auth()->user()->wallet->balance ?? 0 }};

function openBuyModal(share) {
    selectedShare = share;
    
    document.getElementById('modalShareName').innerText = share.team_name;
    document.getElementById('modalShareId').innerText = share.share_id;
    document.getElementById('modalPrice').innerText = '$' + parseFloat(share.value).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    
    const btn = document.getElementById('confirmBuyBtn');
    const warning = document.getElementById('insufficientFundsWarning');
    
    if (userBalance < share.value) {
        btn.disabled = true;
        btn.classList.add('opacity-50', 'cursor-not-allowed');
        btn.innerText = 'Insufficient Funds';
        warning.classList.remove('hidden');
    } else {
        btn.disabled = false;
        btn.classList.remove('opacity-50', 'cursor-not-allowed');
        btn.innerText = 'Confirm Purchase';
        warning.classList.add('hidden');
    }
    
    const modal = document.getElementById('buyModal');
    const content = document.getElementById('buyModalContent');
    modal.classList.remove('hidden');
    setTimeout(() => {
        content.classList.remove('scale-95');
        content.classList.add('scale-100');
    }, 10);
}

function closeBuyModal() {
    const modal = document.getElementById('buyModal');
    const content = document.getElementById('buyModalContent');
    
    content.classList.remove('scale-100');
    content.classList.add('scale-95');
    
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 200); // Wait for transition
    selectedShare = null;
}

async function confirmPurchase() {
    if (!selectedShare) return;
    
    const btn = document.getElementById('confirmBuyBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="animate-spin mr-2">⟳</span> Processing...';
    
    try {
        const response = await fetch('{{ route('marketplace.buy') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                share_id: selectedShare.id
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Success
            toast.success(data.message || 'Purchase successful!');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            toast.error(data.message || 'Purchase failed');
            btn.disabled = false;
            btn.innerText = 'Confirm Purchase';
        }
    } catch (error) {
        console.error('Purchase error:', error);
        toast.error('An unexpected error occurred. Please try again.');
        btn.disabled = false;
        btn.innerText = 'Confirm Purchase';
    }
}
</script>
@endsection
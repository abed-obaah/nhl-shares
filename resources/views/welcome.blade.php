@extends('layouts.app')

@section('content')
  <div class="mx-auto max-w-7xl">
        <div class="lg:grid lg:grid-cols-12 lg:gap-8">
          <div class="px-6 sm:text-center md:mx-auto md:max-w-2xl lg:col-span-6 lg:flex lg:items-center lg:text-left">
            <div>
              <div class="hidden sm:mb-4 sm:flex sm:justify-center lg:justify-start">
                <a href="#" class="flex items-center rounded-full bg-gray-900 p-1 pr-2 text-white hover:text-gray-200 sm:text-base lg:text-sm xl:text-base">
                  <span class="rounded-full bg-gray-800 px-3 py-0.5 text-sm font-semibold text-white">Powered by </span>
                  <span class="ml-4 text-sm">Ripple (XRP)</span>
                  <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="ml-2 size-5 text-gray-500">
                    <path d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" fill-rule="evenodd" />
                  </svg>
                </a>
              </div>
              <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl md:text-6xl">Own a piece of the <span class='text-[#FCA311]'>NHL advertising </span> market.</h1>
              <p class="mt-3 text-base text-gray-300 sm:mt-5 sm:text-xl lg:text-lg xl:text-xl">Buy tokenized advertising shares early in the season, track real-time pricing on Ripple, and sell during peak demand — keep 80% of profit.</p>
            <!-- <p class="mt-8 text-base font-semibold text-white sm:mt-10">Used by</p> -->
            <div class="mt-4 flex flex-col sm:flex-row gap-4 sm:gap-6 items-center">
                <a href="{{ route('login') }}" class="text-base border-2 border-[#FCA311] text-[#FCA311] hover:bg-[#FCA311] hover:text-white px-8 py-3 rounded-full transition-colors duration-200 w-full sm:w-auto text-center">
                Buy Shares

                </a>
                <a href="{{ route('register') }}" class="text-base bg-[#FCA311] hover:bg-[#e59400] text-white px-8 py-3 rounded-full transition-colors duration-200 w-full sm:w-auto text-center">
                How It Works
                </a>
            </div>
              <div class="mt-5 w-full sm:mx-auto sm:max-w-lg lg:ml-0">
               <div class="flex flex-wrap items-start justify-between">
    <div class="grid grid-cols-2 gap-3 mt-4 md:grid-cols-3">
        <div class="p-3 glass rounded-xl card border border-gray-800">
            <p class="text-sm ice-text">Avg. ROI (proj)</p>
            <p class="text-lg font-bold text-gray-300">3–5x</p>
        </div>
        <div class="p-3 glass rounded-xl card border border-gray-800">
            <p class="text-sm ice-text">Live Listings</p>
            <p class="text-lg font-bold text-gray-300">5 Categories</p>
        </div>
        <div class="p-3 glass rounded-xl card border border-gray-800 col-span-2 md:col-span-1">
            <p class="text-sm ice-text">Payment</p>
            <p class="text-lg font-bold text-gray-300">XRP</p>
        </div>
    </div>
</div>
              </div>
            </div>
          </div>
          <<div class="mt-14 flex justify-end gap-8 sm:-mt-44 sm:justify-start sm:pl-20 lg:mt-0 lg:pl-0">
              <div class="ml-auto w-44 flex-none space-y-8 pt-32 sm:ml-0 sm:pt-80 lg:order-last lg:pt-36 xl:order-0 xl:pt-80">
                <div class="relative">
                  <img src="{{ asset('images/hockey-players(1).jpg') }}" alt="" class="aspect-2/3 h-[258px] w-full rounded-xl bg-gray-900/5 object-cover shadow-lg" />
                  <div class="pointer-events-none absolute inset-0 rounded-xl ring-1 ring-gray-900/10 ring-inset"></div>
                </div>
              </div>
              <div class="mr-auto w-44 flex-none space-y-8 sm:mr-0 sm:pt-52 lg:pt-36">
                <div class="relative">
                  <img src="{{ asset('images/hockey-players.jpg') }}" alt="" class="aspect-2/3 h-[228px] w-full rounded-xl bg-gray-900/5 object-cover shadow-lg" />
                  <div class="pointer-events-none absolute inset-0 rounded-xl ring-1 ring-gray-900/10 ring-inset"></div>
                </div>
                <div class="relative">
                  <img src="{{ asset('images/hockey-players4.jpg') }}" alt="" class="aspect-2/3 h-[228px] w-full rounded-xl bg-gray-900/5 object-cover shadow-lg" />
                  <div class="pointer-events-none absolute inset-0 rounded-xl ring-1 ring-gray-900/10 ring-inset"></div>
                </div>
              </div>
              <div class="w-44 flex-none space-y-8 pt-32 sm:pt-0">
                <div class="relative">
                  <img src="{{ asset('images/hockey-players2.jpg') }}" alt="" class="aspect-2/3 w-full h-[228px] rounded-xl bg-gray-900/5 object-cover shadow-lg" />
                  <div class="pointer-events-none absolute inset-0 rounded-xl ring-1 ring-gray-900/10 ring-inset"></div>
                </div>
                <div class="relative">
                  <img  src="{{ asset('images/hockey-players(2).jpg') }}"  alt="" class="aspect-2/3 h-[328px] w-full rounded-xl bg-gray-900/5 object-cover shadow-lg" />
                  <div class="pointer-events-none absolute inset-0 rounded-xl ring-1 ring-gray-900/10 ring-inset"></div>
                </div>
              </div>
            </div>
        </div>

        <!-- TradingView Widget BEGIN -->
<div class="tradingview-widget-container mt-5">
  <div class="tradingview-widget-container__widget"></div>

  <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
  {
  "symbols": [
    {
      "proName": "BINANCE:XRPUSDT",
      "title": ""
    },
    {
      "proName": "BITSTAMP:XRPUSD",
      "title": ""
    },
    {
      "proName": "COINBASE:XRPUSD",
      "title": ""
    },
    {
      "proName": "CRYPTO:XRPUSD",
      "title": ""
    }
  ],
  "colorTheme": "dark",
  "locale": "en",
  "largeChartUrl": "",
  "isTransparent": true,
  "showSymbolLogo": true,
  "displayMode": "adaptive"
}
  </script>
</div>
<!-- TradingView Widget END -->

 <section id="features" class="py-24 relative overflow-hidden">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-secondary/5 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="container-custom relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-left mx-auto mb-16">
                <h2 class="text-3xl md:text-5xl font-bold mb-4 text-white">Share <span class='text-[#FCA311]'>Categories</span></h2>
                <p class="text-[#94a3b8] text-white">Our architecture is designed from the ground up to provide the most <br/> secure, transparent, and scalable distributed ledger technology.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Virtual On-Ice Logos Card -->
                <div class="transition-all duration-700 ease-out transform opacity-100 translate-y-0" style="transition-delay:0ms">
                    <div class="p-6 rounded-2xl bg-white/5 border border-white/10 hover:border-primary/50 hover:bg-white/[0.07] hover:shadow-lg hover:shadow-primary/5 transition-all duration-300 group backdrop-blur-sm h-full flex flex-col">
                        <div class="h-12 w-12 rounded-lg bg-[#FCA311]/10 flex items-center justify-center mb-4 group-hover:bg-[#FCA311]/20 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield h-6 w-6 text-[#FCA311] group-hover:scale-110 transition-transform duration-300" aria-hidden="true">
                                <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-white group-hover:text-primary transition-colors">Virtual On-Ice Logos</h3>
                        <p class="text-[#94a3b8] group-hover:text-[#94a3b8]/80 transition-colors flex-grow mb-4">The Prime Real Estate Share</p>
                        
                        <!-- Share Information -->
                        <div class="mt-auto pt-4 border-t border-white/10">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-lg font-bold text-white">$12,000</span>
                                <div class="flex space-x-2">
                                    <button class="px-3 py-1 bg-white/10 hover:bg-white/20 text-white rounded-lg text-sm transition-colors">Preview</button>
                                    <button class="px-3 py-1 bg-[#FCA311] hover:bg-[#FCA311]/80 text-white rounded-lg text-sm transition-colors">Buy</button>
                                </div>
                            </div>
                            <div class="flex justify-between text-sm text-[#94a3b8]">
                                <div>
                                    <span class="font-medium">Shares:</span> 1,800
                                </div>
                                <div>
                                    <span class="font-medium">Resale Potential:</span> 3–5x
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Digitally Enhanced Dasherboards Card -->
                <div class="transition-all duration-700 ease-out transform opacity-100 translate-y-0" style="transition-delay:100ms">
                    <div class="p-6 rounded-2xl bg-white/5 border border-white/10 hover:border-primary/50 hover:bg-white/[0.07] hover:shadow-lg hover:shadow-primary/5 transition-all duration-300 group backdrop-blur-sm h-full flex flex-col">
                        <div class="h-12 w-12 rounded-lg bg-[#FCA311]/10 flex items-center justify-center mb-4 group-hover:bg-[#FCA311]/20 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-zap h-6 w-6 text-[#FCA311] group-hover:scale-110 transition-transform duration-300" aria-hidden="true">
                                <path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-white group-hover:text-primary transition-colors">Digitally Enhanced Dasherboards</h3>
                        <p class="text-[#94a3b8] group-hover:text-[#94a3b8]/80 transition-colors flex-grow mb-4">The Dynamic Share</p>
                        
                        <!-- Share Information -->
                        <div class="mt-auto pt-4 border-t border-white/10">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-lg font-bold text-white">$9,500</span>
                                <div class="flex space-x-2">
                                    <button class="px-3 py-1 bg-white/10 hover:bg-white/20 text-white rounded-lg text-sm transition-colors">Preview</button>
                                    <button class="px-3 py-1 bg-[#FCA311] hover:bg-[#FCA311]/80 text-white rounded-lg text-sm transition-colors">Buy</button>
                                </div>
                            </div>
                            <div class="flex justify-between text-sm text-[#94a3b8]">
                                <div>
                                    <span class="font-medium">Shares:</span> 2,500
                                </div>
                                <div>
                                    <span class="font-medium">Resale Potential:</span> 2–4x
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Transparent Validation Card -->
                <div class="transition-all duration-700 ease-out transform opacity-100 translate-y-0" style="transition-delay:200ms">
                    <div class="p-6 rounded-2xl bg-white/5 border border-white/10 hover:border-primary/50 hover:bg-white/[0.07] hover:shadow-lg hover:shadow-primary/5 transition-all duration-300 group backdrop-blur-sm h-full flex flex-col">
                        <div class="h-12 w-12 rounded-lg bg-[#FCA311]/10 flex items-center justify-center mb-4 group-hover:bg-[#FCA311]/20 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-globe h-6 w-6 text-[#FCA311] group-hover:scale-110 transition-transform duration-300" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                                <path d="M2 12h20"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-white group-hover:text-primary transition-colors">Transparent Validation</h3>
                        <p class="text-[#94a3b8] group-hover:text-[#94a3b8]/80 transition-colors flex-grow mb-4">Open and verifiable consensus mechanism allowing anyone to audit the ledger in real-time.</p>
                        
                        <!-- Share Information -->
                        <div class="mt-auto pt-4 border-t border-white/10">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-lg font-bold text-white">$7,200</span>
                                <div class="flex space-x-2">
                                    <button class="px-3 py-1 bg-white/10 hover:bg-white/20 text-white rounded-lg text-sm transition-colors">Preview</button>
                                    <button class="px-3 py-1 bg-[#FCA311] hover:bg-[#FCA311]/80 text-white rounded-lg text-sm transition-colors">Buy</button>
                                </div>
                            </div>
                            <div class="flex justify-between text-sm text-[#94a3b8]">
                                <div>
                                    <span class="font-medium">Shares:</span> 3,200
                                </div>
                                <div>
                                    <span class="font-medium">Resale Potential:</span> 1.5–3x
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<div class="text-left mx-auto mb-16">
         <h2 class="text-3xl md:text-5xl font-bold mb-4 text-white">Market<span class='text-[#FCA311]'>place</span></h2>
         <p class="text-[#94a3b8] text-white">Our architecture is designed from the ground up to provide the most <br/> secure, transparent, and scalable distributed ledger technology.</p>
      </div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
    @forelse($shares as $share)
    <!-- Dynamic Share Card -->
    <div class="bg-[#1A1A1C] rounded-3xl p-4 shadow-lg flex flex-col h-full">
      <div class="relative rounded-3xl overflow-hidden aspect-[4/3]">
        @if($share->images && count($share->images) > 0)
          <img src="{{ asset('storage/' . $share->images[0]) }}" class="w-full h-full object-cover" />
        @else
          <div class="w-full h-full bg-gray-800 flex items-center justify-center">
            <i class="fas fa-hockey-puck text-gray-600 text-4xl"></i>
          </div>
        @endif

        <span class="absolute top-3 right-3 bg-{{ $share->status_color }}-500 text-white text-xs font-semibold px-3 py-1 rounded-full">
          {{ ucfirst($share->status) }}
        </span>
      </div>

      <h3 class="text-white text-xl font-semibold mt-4">{{ $share->team_name }}</h3>

      <div class="flex items-center gap-2 mt-2">
        <span class="text-gray-400 text-sm">ID: {{ $share->share_id }}</span>
        <span class="text-gray-600">|</span>
        <span class="text-gray-400 text-sm">{{ $share->team_code }}</span>
      </div>

      <div class="bg-[#141416] mt-4 w-full rounded-xl p-4 flex justify-between">
        <div>
          <p class="text-gray-400 text-xs">Price</p>
          <p class="text-white font-semibold">${{ number_format($share->value, 2) }}</p>
        </div>
        <div>
          <p class="text-gray-400 text-xs">ROI (proj)</p>
          <p class="text-white font-semibold">3-5x</p>
        </div>
      </div>
      
       <!-- Buttons -->
      <div class="flex gap-3 mt-auto pt-4">
        @auth
            <button onclick="buyShare({{ $share->id }})" class="flex-1 bg-[#FCA311] hover:bg-[#e59400] text-white font-semibold py-3 rounded-xl transition-colors duration-200">
              Buy
            </button>
        @else
            <a href="{{ route('login') }}" class="flex-1 bg-[#FCA311] hover:bg-[#e59400] text-white font-semibold py-3 rounded-xl transition-colors duration-200 text-center">
              Buy
            </a>
        @endauth
        <button onclick="openPreviewModal({{ json_encode($share) }})" class="flex-1 border border-[#FCA311] text-[#FCA311] hover:bg-[#FCA311] hover:text-white font-semibold py-3 rounded-xl transition-colors duration-200">
          Preview
        </button>
      </div>
    </div>
    @empty
    <div class="col-span-full py-20 text-center">
        <p class="text-gray-500">No active shares available in the marketplace right now.</p>
    </div>
    @endforelse
</div>

<div class="mt-12 flex justify-center">
    {{ $shares->links() }}
</div>

<!-- Preview Modal -->
<div id="previewModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-90 transition-opacity" onclick="closePreviewModal()"></div>
        <div class="relative bg-[#1A1A1C] rounded-3xl border border-gray-800 w-full max-w-4xl mx-auto shadow-2xl overflow-hidden">
            <div class="flex flex-col md:flex-row">
                <!-- Image Section -->
                <div class="w-full md:w-1/2 p-4">
                    <div id="modalMainImage" class="aspect-square rounded-2xl overflow-hidden mb-4 bg-gray-800 flex items-center justify-center">
                        <!-- Main image populated via JS -->
                    </div>
                    <div id="modalThumbnails" class="flex gap-2 overflow-x-auto pb-2">
                        <!-- Thumbnails populated via JS -->
                    </div>
                </div>
                <!-- Details Section -->
                <div class="w-full md:w-1/2 p-6 md:p-8 flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h2 id="modalTitle" class="text-2xl md:text-3xl font-bold text-white mb-1">Team Name</h2>
                            <p id="modalId" class="text-[#FCA311] font-mono">SHARE-ID</p>
                        </div>
                        <button onclick="closePreviewModal()" class="text-gray-500 hover:text-white transition-colors">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    
                    <div class="space-y-6 flex-grow">
                        <div>
                            <p class="text-gray-400 text-sm mb-1 uppercase tracking-wider">Description</p>
                            <p id="modalNotes" class="text-gray-300 leading-relaxed">No description provided for this share.</p>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-[#141416] p-4 rounded-2xl">
                                <p class="text-gray-400 text-xs mb-1">Market Price</p>
                                <p id="modalPrice" class="text-white text-xl font-bold">$0.00</p>
                            </div>
                            <div class="bg-[#141416] p-4 rounded-2xl">
                                <p class="text-gray-400 text-xs mb-1">Asset Status</p>
                                <p id="modalStatus" class="text-green-400 font-bold">Active</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8">
                        @auth
                            <button onclick="buyShareFromModal()" id="modalBuyBtn" class="w-full bg-[#FCA311] hover:bg-[#e59400] text-white font-bold py-4 rounded-2xl transition-all transform hover:scale-[1.02]">
                                Buy Now
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="block w-full text-center bg-[#FCA311] hover:bg-[#e59400] text-white font-bold py-4 rounded-2xl transition-all transform hover:scale-[1.02]">
                                Login to Purchase
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentShareId = null;

async function buyShare(shareId) {
    try {
        const response = await fetch('{{ route('marketplace.buy') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ share_id: shareId })
        });
        
        const data = await response.json();
        
        if (data.success) {
            toast.success(data.message || 'Share purchased successfully!');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            toast.error(data.message || 'Purchase failed');
        }
    } catch (error) {
        console.error('Purchase error:', error);
        toast.error('An unexpected error occurred. Please try again.');
    }
}

async function buyShareFromModal() {
    if (!currentShareId) return;
    
    const btn = document.getElementById('modalBuyBtn');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="animate-spin mr-2">⟳</span> Processing...';
    
    try {
        const response = await fetch('{{ route('marketplace.buy') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ share_id: currentShareId })
        });
        
        const data = await response.json();
        
        if (data.success) {
            closePreviewModal();
            toast.success(data.message || 'Share purchased successfully!');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            toast.error(data.message || 'Purchase failed');
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    } catch (error) {
        console.error('Purchase error:', error);
        toast.error('An unexpected error occurred. Please try again.');
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}

function openPreviewModal(share) {
    currentShareId = share.id;
    const modal = document.getElementById('previewModal');
    document.getElementById('modalTitle').textContent = share.team_name;
    document.getElementById('modalId').textContent = share.share_id;
    document.getElementById('modalPrice').textContent = '$' + parseFloat(share.value).toLocaleString(undefined, {minimumFractionDigits: 2});
    document.getElementById('modalStatus').textContent = share.status.charAt(0).toUpperCase() + share.status.slice(1);
    document.getElementById('modalNotes').textContent = share.notes || 'This premium NHL advertising share offers prime visibility during peak season games.';

    const mainImage = document.getElementById('modalMainImage');
    const thumbnails = document.getElementById('modalThumbnails');
    
    thumbnails.innerHTML = '';
    if (share.images && share.images.length > 0) {
        mainImage.innerHTML = `<img src="/storage/${share.images[0]}" class="w-full h-full object-cover">`;
        share.images.forEach((img, idx) => {
            thumbnails.innerHTML += `
                <div onclick="updateModalMainImage('/storage/${img}')" class="h-16 w-16 flex-none rounded-xl overflow-hidden cursor-pointer border-2 border-transparent hover:border-[#FCA311] transition-all">
                    <img src="/storage/${img}" class="w-full h-full object-cover">
                </div>
            `;
        });
    } else {
        mainImage.innerHTML = `<i class="fas fa-hockey-puck text-gray-700 text-6xl"></i>`;
    }

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function updateModalMainImage(src) {
    document.getElementById('modalMainImage').innerHTML = `<img src="${src}" class="w-full h-full object-cover">`;
}

function closePreviewModal() {
    document.getElementById('previewModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    currentShareId = null;
}
</script>
      </div>
@endsection
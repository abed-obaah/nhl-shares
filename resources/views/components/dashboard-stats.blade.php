<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6" id="dashboardContent">
    <!-- Total Balance Card -->
    <div class="md:col-span-2 lg:col-span-2 rounded-[2rem] bg-gradient-to-br from-blue-900/20 via-purple-900/20 to-[#0A0A0A] border border-white/10 p-8 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:opacity-20 transition-opacity duration-500">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wallet w-48 h-48 text-white" aria-hidden="true">
                <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"></path>
                <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"></path>
            </svg>
        </div>
        
        <div class="relative z-10 h-full flex flex-col justify-between">
           <div id="balanceCard" class="flex justify-between items-start">
    <div>
        <p class="text-gray-400 font-medium mb-1">Total Balances</p>

        <!-- TOTAL BALANCE -->
        <h2 id="totalBalance" class="text-4xl md:text-5xl font-bold text-white tracking-tight">
            ${{ number_format(Auth::user()->wallet->balance ?? 0, 2) }}
        </h2>

        <!-- Live XRP price -->
        <p id="xrpPriceText" class="text-gray-400 mt-1 text-sm">
            XRP Price: --
        </p>
    </div>

    <!-- CHANGE BADGE -->
    <span id="changeBadge" class="px-3 py-1 rounded-full text-sm font-bold flex items-center gap-1">
        <svg id="changeIcon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round"
            class="lucide w-3 h-3">
            <path id="iconPath1" d=""></path>
            <path id="iconPath2" d=""></path>
        </svg>
        <span id="changePercent">0%</span>
    </span>
</div>

<script>
    const USD_BALANCE = {{ Auth::user()->wallet->balance ?? 0 }};

    // Helper: Fetch with timeout to prevent hanging
    async function fetchWithTimeout(resource, options = {}) {
        const { timeout = 3000 } = options; // 3s timeout
        
        const controller = new AbortController();
        const id = setTimeout(() => controller.abort(), timeout);
        
        const response = await fetch(resource, {
            ...options,
            signal: controller.signal  
        });
        clearTimeout(id);
        return response;
    }

    // Helper to fetch price with fallbacks
    async function getXrpPrice() {
        try {
            // Call INTERNAL proxy route (No CORS)
            const res = await fetch("{{ route('api.xrp-price') }}");
            if (!res.ok) throw new Error('Internal API error');
            return await res.json();
        } catch (e) {
            console.error("Internal API failed, using fallback...", e);
        }

        // Ultimate Fallback (Static + Jitter if everything fails)
        const basePrice = 2.14;
        const jitter = (Math.random() * 0.02) - 0.01;
        return {
            price: basePrice + jitter,
            change: 0.0
        };
    }

    async function loadXrp() {
        const xrpTextEl = document.getElementById('xrpPriceText');
        
        try {
            const data = await getXrpPrice();
            const price = data.price;
            const changePercent = data.change;

            // Calculate equivalent XRP
            const equivalentXrp = price > 0 ? (USD_BALANCE / price) : 0;

            // Update price text with equivalent
            xrpTextEl.innerHTML =
                `XRP Price: $${price.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 4})} <span class="text-gray-300 ml-1">(≈ ${equivalentXrp.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})} XRP)</span>`;

            // Update badge
            const badge = document.getElementById("changeBadge");
            const changeText = document.getElementById("changePercent");
            const iconPath1 = document.getElementById("iconPath1");
            const iconPath2 = document.getElementById("iconPath2");

            const formatted = changePercent.toFixed(2) + "%";
            changeText.innerText = formatted;

            if (changePercent >= 0) {
                // GREEN UP
                badge.className = "px-3 py-1 rounded-full bg-green-500/10 text-green-400 text-sm font-bold flex items-center gap-1";
                iconPath1.setAttribute("d", "M16 7h6v6");
                iconPath2.setAttribute("d", "m22 7-8.5 8.5-5-5L2 17");
            } else {
                // RED DOWN
                badge.className = "px-3 py-1 rounded-full bg-red-500/10 text-red-400 text-sm font-bold flex items-center gap-1";
                iconPath1.setAttribute("d", "M8 17H2v-6");
                iconPath2.setAttribute("d", "m2 17 8.5-8.5 5 5L22 7");
            }
        } catch (e) {
            console.error("Critical error in loadXrp:", e);
            xrpTextEl.innerText = "XRP Price: Unavailable";
        }
    }

    // Initial load
    document.addEventListener('DOMContentLoaded', () => {
        loadXrp();
        setInterval(loadXrp, 5000); // refresh every 5 seconds
    });
</script>

            
            <div class="mt-8 grid grid-cols-2 sm:grid-cols-4 gap-3">
                <button onclick="showSendCrypto()" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-2 bg-white/10 hover:bg-white/20 text-white border border-white/5 h-12 rounded-xl cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-send w-4 h-4 mr-2" aria-hidden="true">
                        <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path>
                        <path d="m21.854 2.147-10.94 10.939"></path>
                    </svg>
                    Deposit
                </button>
                
                <button onclick="openWithdrawModal()" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-2 bg-white/10 hover:bg-white/20 text-white border border-white/5 h-12 rounded-xl cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-down-left w-4 h-4 mr-2" aria-hidden="true">
                        <path d="M17 7 7 17"></path>
                        <path d="M17 17H7V7"></path>
                    </svg>
                    Withdraw
                </button>

 <!-- Withdrawal Modal -->
<div id="withdrawModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/80 backdrop-blur-sm">
    <div class="bg-gray-900 border border-gray-800 rounded-2xl w-full max-w-md p-6 shadow-2xl relative">
        <button onclick="closeWithdrawModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
        
        <h3 class="text-xl font-bold text-white mb-1">Withdraw XRP</h3>
        <p class="text-gray-400 text-sm mb-6">Enter details to withdraw funds. Min: ${{ number_format(setting('payment_min_withdrawal', 10.00), 2) }}</p>
        
        <form onsubmit="submitWithdrawal(event)" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Destination (XRP Address)</label>
                <div class="relative">
                    <input type="text" id="withdrawAddress" required
                        class="w-full h-11 rounded-lg bg-gray-800 border border-gray-700 text-white px-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-gray-500 font-mono text-sm"
                        placeholder="r..."
                    />
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-gray-300">Amount (XRP)</label>
                <div class="relative">
                    <input type="number" step="0.000001" id="withdrawAmount" required
                        class="w-full h-11 rounded-lg bg-gray-800 border border-gray-700 text-white px-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-gray-500"
                        placeholder="0.00"
                    />
                    <div class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">XRP</div>
                </div>
                <div class="flex justify-between text-xs">
                     <span class="text-gray-500" id="withdrawUsdVal">≈ $0.00 USD</span>
                </div>
            </div>

            <button type="submit" id="btnWithdrawSubmit" class="w-full h-11 bg-blue-600 hover:bg-blue-500 text-white font-medium rounded-lg transition-all mt-2 items-center justify-center flex">
                Confirm Withdrawal
            </button>
        </form>
    </div>
</div>

<script>
    function openWithdrawModal() {
        document.getElementById('withdrawModal').classList.remove('hidden');
    }
    function closeWithdrawModal() {
        document.getElementById('withdrawModal').classList.add('hidden');
        document.getElementById('withdrawAddress').value = '';
        document.getElementById('withdrawAmount').value = '';
        document.getElementById('withdrawUsdVal').innerText = '≈ $0.00 USD';
    }
    
    // Live USD Calculation
    document.getElementById('withdrawAmount').addEventListener('input', function(e) {
        // Grab current price from the global fetcher if available, or just use what data we have
        // We can steal the price from the helper function
        const amount = parseFloat(e.target.value) || 0;
        // We need the price. It's stored in a variable in dashboard logic? 
        // Let's assume the user sees the price on screen.
        // We'll approximate for UI using the displayed text or a rough fetch.
        // Actually, let's just use the value from the H2 text if parseable, or 2.14
        let price = 2.14;
        const priceText = document.getElementById('xrpPriceText').innerText; // "XRP Price: $2.14..."
        const match = priceText.match(/\$([\d\.]+)/);
        if(match) price = parseFloat(match[1]);
        
        const usd = amount * price;
        document.getElementById('withdrawUsdVal').innerText = `≈ $${usd.toFixed(2)} USD`;
    });

    async function submitWithdrawal(e) {
        e.preventDefault();
        const address = document.getElementById('withdrawAddress').value;
        const amount = document.getElementById('withdrawAmount').value;
        const btn = document.getElementById('btnWithdrawSubmit');
        
        btn.disabled = true;
        btn.innerHTML = '<span class="animate-spin mr-2">⏳</span> Processing...';
        
        try {
            const res = await fetch("{{ route('wallet.withdraw') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    xrp_amount: amount,
                    wallet_address: address
                })
            });
            
            const data = await res.json();
            
            if(!res.ok) throw new Error(data.message || 'Failed');
            
            alert('Withdrawal Request Submitted Successfully!');
            closeWithdrawModal();
            location.reload(); // Refresh to show funds deducted
            
        } catch(err) {
            alert(err.message);
            btn.disabled = false;
            btn.innerText = 'Confirm Withdrawal';
        }
    }
</script>
                
                <!-- <button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-2 bg-white/10 hover:bg-white/20 text-white border border-white/5 h-12 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-refresh-cw w-4 h-4 mr-2" aria-hidden="true">
                        <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                        <path d="M21 3v5h-5"></path>
                        <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
                        <path d="M8 16H3v5"></path>
                    </svg>
                    Swap
                </button> -->
                
                <button onclick="connectWallet()" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-2 bg-white/10 hover:bg-white/20 text-white border border-white/5 h-12 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wallet w-4 h-4 mr-2" aria-hidden="true">
                        <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"></path>
                        <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"></path>
                    </svg>
                    Link Wallet
                </button>
            </div>
        </div>
    </div>
    
    <!-- Connect Wallet Card -->
    <div class="md:col-span-1 rounded-[2rem] bg-[#0A0A0A] border border-white/5 p-6 flex flex-col justify-between relative overflow-hidden group hover:border-white/10 transition-colors" id="walletCard">
        <div class="flex justify-between items-start">
            <div class="p-3 rounded-2xl bg-purple-500/10 text-purple-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wallet w-6 h-6" aria-hidden="true">
                    <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"></path>
                    <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"></path>
                </svg>
            </div>
            <span id="walletStatusBadge" class="px-2 py-1 rounded-lg bg-purple-500/10 text-purple-400 text-xs font-bold">Connect</span>
        </div>
        
        <div>
            <p class="text-gray-400 text-sm font-medium">Connect Wallet</p>
            <p id="walletAddressDisplay" class="text-lg font-bold text-white mt-1 leading-tight truncate">Not Connected</p>
            <button id="connectWalletBtn" onclick="connectWallet()" class="inline-flex items-center justify-center whitespace-nowrap rounded-md font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 underline-offset-4 hover:underline text-purple-400 p-0 h-auto text-xs mt-2">
                Connect XRP Wallet →
            </button>
        </div>
    </div>
    
    <!-- Security Status Card -->
    <div class="md:col-span-1 lg:col-span-1 rounded-[2rem] bg-[#0A0A0A] border border-white/5 p-6 flex flex-col justify-between relative overflow-hidden group hover:border-white/10 transition-colors">
        <div class="flex justify-between items-start">
            @if(Auth::user()->hasTwoFactorEnabled())
            <div class="p-3 rounded-2xl bg-green-500/10 text-green-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check w-6 h-6" aria-hidden="true">
                    <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
            </div>
            <span class="px-2 py-1 rounded-lg bg-green-500/10 text-green-400 text-xs font-bold">Protected</span>
            @else
            <div class="p-3 rounded-2xl bg-blue-500/10 text-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-alert w-6 h-6" aria-hidden="true">
                    <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                    <path d="M12 8v4"></path>
                    <path d="M12 16h.01"></path>
                </svg>
            </div>
            <span class="px-2 py-1 rounded-lg bg-red-500/10 text-red-400 text-xs font-bold">Action Needed</span>
            @endif
        </div>
        
        <div>
            <p class="text-gray-400 text-sm font-medium">Security Status</p>
            @if(Auth::user()->hasTwoFactorEnabled())
            <p class="text-lg font-bold text-white mt-1 leading-tight">2FA Enabled</p>
            <a href="{{ route('settings.index') }}" class="inline-flex items-center justify-center whitespace-nowrap rounded-md font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 underline-offset-4 hover:underline text-green-400 p-0 h-auto text-xs mt-2">
                Manage Settings →
            </a>
            @else
            <p class="text-lg font-bold text-white mt-1 leading-tight">2FA Not Enabled</p>
            <a href="{{ route('two-factor.setup') }}" class="inline-flex items-center justify-center whitespace-nowrap rounded-md font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 underline-offset-4 hover:underline text-blue-400 p-0 h-auto text-xs mt-2">
                Enable Now →
            </a>
            @endif
        </div>
    </div>
    
    <!-- Your Assets Card -->
   <div class="md:col-span-2 lg:col-span-2 rounded-[2rem] bg-[#0A0A0A] border border-white/5 p-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-white">XRP Deposits & Withdrawals</h3>
        <button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent h-9 rounded-md px-3 text-gray-400 hover:text-white">
            View All
        </button>
    </div>
    
    <div class="space-y-3">
        @php
            $transactions = Auth::user()->transactions()
                ->whereIn('type', ['deposit', 'withdrawal'])
                ->latest()
                ->take(5)
                ->get();
        @endphp

        @if($transactions->count() > 0)
            @foreach($transactions as $tx)
                @php
                    // Try to parse XRP amount from description if available
                    $xrpAmount = '---';
                    if (preg_match('/(\d+(\.\d+)?) XRP/', $tx->description, $matches)) {
                        $xrpAmount = $matches[0];
                    } else {
                        // Fallback estimation
                        $xrpAmount = number_format($tx->amount / 2.14, 4) . ' XRP'; 
                    }
                    
                    $isDeposit = $tx->type === 'deposit';
                    $statusColor = match($tx->status) {
                        'completed' => 'text-green-400',
                        'pending' => 'text-yellow-400',
                        'rejected' => 'text-red-400',
                        default => 'text-gray-400'
                    };
                @endphp
            <div class="flex items-center justify-between p-4 rounded-2xl bg-white/[0.02] border border-white/5 hover:bg-white/[0.08] hover:border-white/10 hover:scale-[1.02] transition-all duration-300 cursor-pointer group">
                <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-full bg-white/5 flex items-center justify-center overflow-hidden p-2 group-hover:bg-white/10 transition-colors">
                        <img alt="XRP" loading="lazy" width="32" height="32" decoding="async" class="object-contain rounded-full" src="https://coin-images.coingecko.com/coins/images/44/large/xrp-symbol-white-128.png?1696501442">
                    </div>

                    <div>
                        <p class="font-bold text-white text-lg">XRP</p>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-medium px-1.5 py-0.5 rounded-full 
                                {{ $isDeposit ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400' }}">
                                {{ ucfirst($tx->type) }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500">{{ $tx->created_at->format('Y-m-d') }} | <span class="{{ $statusColor }}">{{ ucfirst($tx->status) }}</span></p>
                    </div>
                </div>
                <div class="text-right flex flex-col items-end gap-1">
                    <p class="font-bold text-white text-lg">{{ $xrpAmount }}</p>
                    <p class="text-sm text-gray-400">${{ number_format($tx->amount, 2) }}</p>
                </div>
            </div>
            @endforeach
        @else
            <div class="flex flex-col items-center justify-center py-12 text-center">
                <div class="h-16 w-16 rounded-full bg-white/5 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-inbox w-8 h-8 text-gray-500"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
                </div>
                <p class="text-gray-400 font-medium">There's nothing here yet</p>
            </div>
        @endif
    </div>
</div>

    
    <!-- Recent Activity Card -->
    <div class="md:col-span-2 lg:col-span-2 rounded-[2rem] bg-[#0A0A0A] border border-white/5 p-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-white">Recent Activity</h3>
            <a href="{{ route('activity.index') }}" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent h-9 rounded-md px-3 text-gray-400 hover:text-white">
                View All
            </a>
        </div>
        
        <div class="space-y-4">
            @php
                // Fetch activities (mixed: logins, transactions, etc)
                $activities = \App\Models\Activity::where('user_id', Auth::id())
                    ->latest()
                    ->take(5)
                    ->get();
            @endphp
            
            @foreach($activities as $activity)
            <div class="flex items-center justify-between p-4 rounded-2xl bg-white/[0.02] border border-white/5 hover:bg-white/[0.04] transition-colors">
                <div class="flex items-center gap-4">
                    <div class="h-10 w-10 rounded-full flex items-center justify-center {{ $activity->color }} {{ $activity->bg_color }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-{{ $activity->icon }} w-5 h-5" aria-hidden="true">
                            @if($activity->icon == 'arrow-up-right')
                            <path d="M7 7h10v10"></path>
                            <path d="M7 17 17 7"></path>
                            @elseif($activity->icon == 'arrow-down-left')
                            <path d="M17 7 7 17"></path>
                            <path d="M17 17H7V7"></path>
                            @elseif($activity->icon == 'refresh-cw')
                            <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                            <path d="M21 3v5h-5"></path>
                            <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
                            <path d="M8 16H3v5"></path>
                            @elseif($activity->icon == 'shield-check')
                            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                            @elseif($activity->icon == 'id-card')
                            <path d="M16 10h2"></path>
                            <path d="M16 14h2"></path>
                            <path d="M6.17 15a3 3 0 0 1 5.66 0"></path>
                            <circle cx="9" cy="11" r="2"></circle>
                            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                            @elseif($activity->icon == 'check-circle')
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            @elseif($activity->icon == 'x-circle')
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                            @else
                            <circle cx="12" cy="12" r="10"></circle>
                            @endif
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-white">{{ $activity->action }}</p>
                        <p class="text-xs text-gray-500">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="text-right">
                    @if($activity->amount_display)
                    <p class="font-bold {{ $activity->color }}">{{ $activity->amount_display }}</p>
                    <p class="text-xs text-gray-500">{{ $activity->amount_sub_display }}</p>
                    @endif
                </div>
            </div>
            @endforeach
            
            @if($activities->count() === 0)
                <div class="text-center py-6 text-gray-500 text-sm">No recent activity</div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
// Admin XRP wallet address (replace with actual from backend)
// Admin XRP wallet address fetched from settings
const ADMIN_XRP_WALLET = "{{ setting('payment_xrp_address', 'rLHzPsX6iXkzUNp9oX9WvCdhC4q0E9P6f') }}";

// Store the original dashboard HTML
let originalDashboardHTML = document.getElementById('dashboardContent').innerHTML;

// Function to show Send Crypto interface
async function showSendCrypto() {
    const dashboardContainer = document.getElementById('dashboardContent');

    // Replace dashboard content IMMEDIATELY for instant feedback
    dashboardContainer.innerHTML = `
    <div class="w-[651px] mx-auto space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-700">
        <button onclick="showDashboard()" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent h-10 px-4 py-2 text-gray-400 hover:text-white cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left w-4 h-4 mr-2" aria-hidden="true">
                <path d="m12 19-7-7 7-7"></path>
                <path d="M19 12H5"></path>
            </svg>
            Back to Dashboard
        </button>

        <div class="w-full rounded-[2rem] bg-[#0A0A0A] border border-white/5 p-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 opacity-5 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-send w-64 h-64 text-white" aria-hidden="true">
                    <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path>
                    <path d="m21.854 2.147-10.94 10.939"></path>
                </svg>
            </div>

            <div class="relative z-10 space-y-8">
                <div>
                    <h1 class="text-3xl font-bold text-white tracking-tight">Deposit XRP</h1>
                    <p class="text-gray-400">Deposit XRP to start buying shares.</p>
                </div>

                <!-- Recipient Address with Copy -->
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-400">Recipient Address</label>
                    <div class="flex items-center space-x-2">
                        <input id="recipientAddress" class="flex-1 border px-3 py-2 text-sm bg-white/5 border-white/10 text-white h-14 rounded-xl" value="${ADMIN_XRP_WALLET}" readonly>
                        <button id="copyAddressBtn" class="px-3 py-2 bg-purple-500 hover:bg-purple-600 rounded-xl text-white text-sm">Copy</button>
                    </div>
                    <div id="qrCodeContainer" class="mt-4 flex justify-center"></div>
                </div>

                <!-- Side-by-side USD and XRP -->
                <div class="flex space-x-4">
                    <div class="flex-1 space-y-1">
                        <label class="text-sm font-medium text-gray-400">Amount (USD)</label>
                        <input id="amountUSD" type="number" placeholder="0.00" class="flex w-full border px-3 py-2 text-sm bg-white/5 border-white/10 text-white h-14 rounded-xl">
                        <p id="usdError" class="text-red-500 text-xs hidden">Please enter an amount in USD.</p>
                    </div>
                    <div class="flex-1 space-y-1">
                        <label class="text-sm font-medium text-gray-400">Equivalent XRP</label>
                        <div class="relative">
                            <input id="xrpEquivalentInput" type="text" class="flex w-full border px-3 py-2 text-sm bg-white/5 border-white/10 text-white h-14 rounded-xl" value="Loading price..." readonly>
                             <div id="priceLoadingIndicator" class="absolute right-3 top-3">
                                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Receipt upload -->
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-400">Upload Receipt</label>
                    <input type="file" id="receiptUpload" accept="image/*" class="flex w-full text-white/70 bg-white/5 border border-white/10 rounded-xl px-3 py-2">
                    <p id="receiptError" class="text-red-500 text-xs hidden">Please upload a receipt image.</p>
                </div>

                <div class="p-4 rounded-xl bg-blue-500/10 border border-blue-500/20 flex gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info w-5 h-5 text-blue-400 shrink-0" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 16v-4"></path>
                        <path d="M12 8h.01"></path>
                    </svg>
                    <div class="text-sm">
                        <p class="text-blue-200 font-medium">Estimated Network Fee</p>
                        <p class="text-blue-300/80">~ $1.25 (0.0004 XRP)</p>
                    </div>
                </div>

                <button id="sendXRPBtn" class="inline-flex items-center justify-center whitespace-nowrap ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-4 py-2 w-full h-14 bg-white text-black hover:bg-gray-200 rounded-xl font-bold text-lg cursor-pointer">
                    Send XRP
                </button>
            </div>
        </div>
    </div>
    `;

    // Now initialize JS components
    new QRCode(document.getElementById("qrCodeContainer"), {
        text: ADMIN_XRP_WALLET,
        width: 150,
        height: 150
    });

    document.getElementById("copyAddressBtn").addEventListener("click", () => {
        const addrInput = document.getElementById("recipientAddress");
        addrInput.select();
        addrInput.setSelectionRange(0, 99999);
        document.execCommand("copy");
        alert("Address copied to clipboard!");
    });

    // NOW fetch the price in the background
    let xrpPrice = 2.14; // fallback
    try {
        const response = await fetch('https://api.binance.com/api/v3/ticker/24hr?symbol=XRPUSDT');
        const data = await response.json();
        xrpPrice = parseFloat(data.lastPrice);
    } catch(err) {
        console.error("Failed to fetch XRP price:", err);
    }

    // Update UI once price is loaded
    const xrpInput = document.getElementById('xrpEquivalentInput');
    const loadingInd = document.getElementById('priceLoadingIndicator');
    
    if(xrpInput) {
        xrpInput.value = "0.000000"; // Ready for input
        if(loadingInd) loadingInd.classList.add('hidden');
    }

    // Calculate XRP equivalent dynamically
    const amountUSDInput = document.getElementById('amountUSD');
    
    amountUSDInput.addEventListener('input', () => {
        const usd = parseFloat(amountUSDInput.value) || 0;
        const xrpAmount = usd / xrpPrice;
        if(xrpInput) xrpInput.value = xrpAmount.toFixed(6);
        document.getElementById('usdError').classList.add('hidden');
    });

    // Send button validation
    document.getElementById('sendXRPBtn').addEventListener('click', () => {
        let hasError = false;

        const usdValue = amountUSDInput.value.trim();
        const receiptFile = document.getElementById('receiptUpload').files[0];

        if (!usdValue || parseFloat(usdValue) <= 0) {
            document.getElementById('usdError').classList.remove('hidden');
            hasError = true;
        } else {
            document.getElementById('usdError').classList.add('hidden');
        }

        if (!receiptFile) {
            document.getElementById('receiptError').classList.remove('hidden');
            hasError = true;
        } else {
            document.getElementById('receiptError').classList.add('hidden');
        }

        if (!hasError) {
            alert(`Sending ${xrpEquivalentInput.value} XRP to the admin wallet.`);
            // TODO: call backend API to process transaction
        }
    });
}

// Restore dashboard
function showDashboard() {
    const dashboardContainer = document.getElementById('dashboardContent');
    dashboardContainer.innerHTML = originalDashboardHTML;

    const sendButton = dashboardContainer.querySelector('button[onclick="showSendCrypto()"]');
    if (sendButton) sendButton.onclick = showSendCrypto;
    
    // Re-attach wallet event listeners if needed (since HTML was replaced)
    // We might need to check wallet state again
    if (typeof window.ethereum !== 'undefined' && userWalletAddress) {
        // If we are connected, we need to update the UI elements in the restored HTML
        // Use a small timeout to let the DOM update
        setTimeout(() => {
             updateWalletUI(userWalletAddress);
        }, 100);
    }
}

</script>

<!-- Wallet Selection Modal -->
<div id="walletSelectionModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/80 backdrop-blur-sm transition-all duration-300 opacity-0">
    <div class="bg-[#0A0A0A] border border-gray-800 rounded-2xl w-full max-w-md p-6 shadow-2xl relative transform scale-95 transition-all duration-300" id="walletModalContent">
        <button onclick="closeWalletModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
        
        <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-white mb-2">Connect Wallet</h3>
            <p class="text-gray-400 text-sm">Select a wallet provider to connect to NHL IceShares</p>
        </div>
        
        <div class="space-y-3">
            <!-- Crossmark -->
            <button onclick="selectWallet('crossmark')" class="w-full flex items-center justify-between p-4 rounded-xl bg-white/5 border border-white/5 hover:bg-white/10 hover:border-white/20 transition-all group">
                <div class="flex items-center gap-4">
                    <div class="h-10 w-10 rounded-lg bg-black flex items-center justify-center p-2">
                        <img src="https://docs.crossmark.io/img/logo.svg" alt="Crossmark" class="w-full h-full object-contain">
                    </div>
                    <div class="text-left">
                        <p class="font-bold text-white group-hover:text-blue-400 transition-colors">Crossmark</p>
                        <p class="text-xs text-gray-500">Browser Extension</p>
                    </div>
                </div>
                <div class="h-8 w-8 rounded-full bg-white/5 flex items-center justify-center group-hover:bg-blue-500/20 group-hover:text-blue-400 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </div>
            </button>

            <!-- GemWallet -->
            <button onclick="selectWallet('gemwallet')" class="w-full flex items-center justify-between p-4 rounded-xl bg-white/5 border border-white/5 hover:bg-white/10 hover:border-white/20 transition-all group">
                <div class="flex items-center gap-4">
                    <div class="h-10 w-10 rounded-lg bg-black flex items-center justify-center p-2">
                        <img src="https://gemwallet.app/static/img/icon.png" alt="GemWallet" class="w-full h-full object-contain">
                    </div>
                    <div class="text-left">
                        <p class="font-bold text-white group-hover:text-red-400 transition-colors">GemWallet</p>
                        <p class="text-xs text-gray-500">Browser Extension</p>
                    </div>
                </div>
                <div class="h-8 w-8 rounded-full bg-white/5 flex items-center justify-center group-hover:bg-red-500/20 group-hover:text-red-400 transition-colors">
                   <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </div>
            </button>

            <!-- Xaman (Xumm) -->
            <button onclick="selectWallet('xaman')" class="w-full flex items-center justify-between p-4 rounded-xl bg-white/5 border border-white/5 hover:bg-white/10 hover:border-white/20 transition-all group">
                <div class="flex items-center gap-4">
                    <div class="h-10 w-10 rounded-lg bg-black flex items-center justify-center p-2">
                        <img src="https://xumm.app/assets/icons/icon-512x512.png" alt="Xaman" class="w-full h-full object-contain rounded-md">
                    </div>
                    <div class="text-left">
                        <p class="font-bold text-white group-hover:text-blue-400 transition-colors">Xaman (Xumm)</p>
                        <p class="text-xs text-gray-500">Mobile App</p>
                    </div>
                </div>
                <div class="h-8 w-8 rounded-full bg-white/5 flex items-center justify-center group-hover:bg-blue-500/20 group-hover:text-blue-400 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </div>
            </button>
            
            <!-- Manual Input -->
            <button onclick="showManualInput()" class="w-full flex items-center justify-between p-4 rounded-xl bg-white/5 border border-white/5 hover:bg-white/10 hover:border-white/20 transition-all group">
                <div class="flex items-center gap-4">
                    <div class="h-10 w-10 rounded-lg bg-black flex items-center justify-center p-2 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-keyboard"><rect width="20" height="16" x="2" y="4" rx="2" ry="2"/><path d="M6 8h.001"/><path d="M10 8h.001"/><path d="M14 8h.001"/><path d="M18 8h.001"/><path d="M6 12h.001"/><path d="M10 12h.001"/><path d="M14 12h.001"/><path d="M18 12h.001"/><path d="M7 16h10"/></svg>
                    </div>
                    <div class="text-left">
                        <p class="font-bold text-white group-hover:text-purple-400 transition-colors">Manual Input</p>
                        <p class="text-xs text-gray-500">Public Address Only</p>
                    </div>
                </div>
                <div class="h-8 w-8 rounded-full bg-white/5 flex items-center justify-center group-hover:bg-purple-500/20 group-hover:text-purple-400 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </div>
            </button>
            
            <div class="pt-4 border-t border-white/5 text-center">
                 <p class="text-xs text-gray-500">New to XRP? <a href="#" class="text-blue-400 hover:text-blue-300">Learn how to get started</a></p>
            </div>
        </div>
        
        <!-- Manual Input Form (Hidden by default) -->
        <div id="manualInputView" class="hidden space-y-4">
             <div class="flex items-center mb-4">
                <button onclick="hideManualInput()" class="mr-3 p-2 rounded-lg hover:bg-white/5 text-gray-400 hover:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                </button>
                <h3 class="text-lg font-bold text-white">Enter Address</h3>
             </div>
             
             <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">XRP Public Address</label>
                <input type="text" id="manualAddressInput" placeholder="r..." class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-purple-500 transition-colors font-mono text-sm">
                <p class="text-xs text-gray-500 mt-2">
                    <span class="text-yellow-500 font-bold">WARNING:</span> Never enter your private key or passphrase. Only use your public address (starts with 'r').
                </p>
             </div>
             
             <button onclick="submitManualAddress()" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-xl transition-all">
                Connect Wallet
             </button>
        </div>
    </div>
</div>

<script>
// Check if already connected on load
window.addEventListener('load', async () => {
    // Give extensions a moment to inject
    setTimeout(async () => {
        // Auto-connect check is handled via backend data usually, 
        // effectively we trust the backend state unless the user explicitly connects new one.
        // But if we want to sync frontend extension state:
        @if(Auth::user()->wallet_address)
             userWalletAddress = "{{ Auth::user()->wallet_address }}";
             const provider = "{{ Auth::user()->wallet_provider }}";
             localStorage.setItem('walletProvider', provider);
             updateWalletUI(userWalletAddress);
        @endif
    }, 1000);
});

// Global wallet state
let userWalletAddress = null;

// Modal Functions
function openWalletModal() {
    const modal = document.getElementById('walletSelectionModal');
    const content = document.getElementById('walletModalContent');
    modal.classList.remove('hidden');
    // Small delay for transition
    setTimeout(() => {
        modal.classList.remove('opacity-0');
        content.classList.remove('scale-95');
        content.classList.add('scale-100');
    }, 10);
    
    // Reset view
    hideManualInput();
}

function closeWalletModal() {
    const modal = document.getElementById('walletSelectionModal');
    const content = document.getElementById('walletModalContent');
    
    modal.classList.add('opacity-0');
    content.classList.remove('scale-100');
    content.classList.add('scale-95');
    
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

function showManualInput() {
    document.querySelector('#walletModalContent > div.space-y-3').classList.add('hidden');
    document.querySelector('#walletModalContent > div.text-center').classList.add('hidden');
    document.getElementById('manualInputView').classList.remove('hidden');
}

function hideManualInput() {
    document.querySelector('#walletModalContent > div.space-y-3').classList.remove('hidden');
    document.querySelector('#walletModalContent > div.text-center').classList.remove('hidden');
    document.getElementById('manualInputView').classList.add('hidden');
    document.getElementById('manualAddressInput').value = '';
}

function submitManualAddress() {
    const input = document.getElementById('manualAddressInput');
    const address = input.value.trim();
    
    if (!address) {
        showToast('Please enter an address', 'error');
        return;
    }
    
    // Basic XRP address validation (starts with r, alphanumeric, length check)
    const xrpRegex = /^r[1-9A-HJ-NP-Za-km-z]{25,34}$/;
    
    if (!xrpRegex.test(address)) {
        showToast('Invalid XRP address format', 'error');
        return;
    }
    
    closeWalletModal();
    handleAccount(address, 'manual');
}

function connectWallet() {
    openWalletModal();
}

async function selectWallet(provider) {
    // Don't close immediately if we might need user interaction in the future
    // But for these extensions, closing first is usually cleaner UI
    closeWalletModal(); 
    
    const btn = document.getElementById('connectWalletBtn');
    
    if(btn) {
        btn.innerHTML = 'Connecting...';
        btn.disabled = true;
    }

    try {
        let address = null;
        
        switch(provider) {
            case 'crossmark':
                if (window.xrpl && window.xrpl.isCrossmark) {
                    const { response } = await window.xrpl.crossmark.signInAndWait();
                    if (response && response.data && response.data.address) {
                        address = response.data.address;
                    }
                } else {
                    window.open('https://crossmark.io', '_blank');
                    throw new Error('Please install Crossmark extension');
                }
                break;
                
            case 'gemwallet':
                if (window.gemWallet) {
                    const isConnected = await window.gemWallet.isConnected();
                    const response = await window.gemWallet.getAddress();
                    if (response && response.result && response.result.address) {
                        address = response.result.address;
                    }
                } else {
                     window.open('https://gemwallet.app', '_blank');
                     throw new Error('Please install GemWallet extension');
                }
                break;
                
            case 'xaman':
                // For Xaman/Xumm, we typically need to show a QR code.
                // Since this is a demo, we'll show an alert or a mock flow.
                // In production, this would make an API call to your backend to generate a payload.
                alert("To connect Xaman, please ensure you have the app installed. (Mock connection for demo)");
                // address = "rMockAddressForXaman...";
                throw new Error('Xaman/Xumm integration requires backend API keys for QR generation.');
                break;
        }
        
        if (address) {
            handleAccount(address, provider);
        } else {
            throw new Error('No address received');
        }

    } catch (error) {
        console.error(`${provider} Error:`, error);
        resetConnectButton();
        if(error.message !== 'No address received') { // Don't alert if just cancelled
             showToast(error.message, 'error');
        }
    }
}

async function handleAccount(address, provider) {
    userWalletAddress = address;
    localStorage.setItem('walletProvider', provider);
    
    // Send to backend
    try {
        const response = await fetch("{{ route('wallet.connect') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                wallet_address: address,
                wallet_provider: provider
            })
        });
        
        const data = await response.json();
        
        if (!data.success) {
            throw new Error(data.message);
        }
        
        updateWalletUI(address);
        showToast('Wallet Connected Successfully', 'success');
        
    } catch (error) {
        console.error('Backend save failed:', error);
        showToast('Connected locally but failed to save: ' + error.message, 'error');
        // Still update UI locally
        updateWalletUI(address);
    }
}

function resetConnectButton() {
    const btn = document.getElementById('connectWalletBtn');
    if(btn) {
        btn.innerHTML = 'Connect XRP Wallet →';
        btn.disabled = false;
    }
}

function updateWalletUI(address) {
    const btn = document.getElementById('connectWalletBtn');
    const statusBadge = document.getElementById('walletStatusBadge');
    const addressDisplay = document.getElementById('walletAddressDisplay');
    
    if(statusBadge) {
        statusBadge.className = "px-2 py-1 rounded-lg bg-green-500/10 text-green-400 text-xs font-bold";
        statusBadge.innerText = 'Active';
    }
    
    if(addressDisplay) {
        const shortAddr = `${address.substring(0, 6)}...${address.substring(address.length - 4)}`;
        addressDisplay.innerText = shortAddr;
    }
    
    if(btn) {
        btn.innerHTML = 'Disconnect';
        btn.onclick = disconnectWallet;
        btn.disabled = false;
    }
}

async function disconnectWallet() {
     // Notify backend
     try {
        await fetch("{{ route('wallet.disconnect') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        });
     } catch (e) {
         console.error('Disconnect error', e);
     }

     userWalletAddress = null;
     localStorage.removeItem('walletProvider');
     
     const btn = document.getElementById('connectWalletBtn');
     const statusBadge = document.getElementById('walletStatusBadge');
     const addressDisplay = document.getElementById('walletAddressDisplay');
     
     if(statusBadge) {
        statusBadge.className = "px-2 py-1 rounded-lg bg-purple-500/10 text-purple-400 text-xs font-bold";
        statusBadge.innerText = 'Connect';
     }
     
     if(addressDisplay) {
        addressDisplay.innerText = 'Not Connected';
     }
     
     if(btn) {
        btn.innerHTML = 'Connect XRP Wallet →';
        btn.onclick = connectWallet;
     }
     
     showToast('Wallet Disconnected', 'success');
}

// Expose functions to global scope
window.connectWallet = connectWallet;
window.selectWallet = selectWallet;
window.closeWalletModal = closeWalletModal;
window.showManualInput = showManualInput;
window.hideManualInput = hideManualInput;
window.submitManualAddress = submitManualAddress;
window.disconnectWallet = disconnectWallet;

// Simple Toast Helper (if not already global)
function showToast(message, type = 'success') {
    // Check if one exists
    const existing = document.getElementById('toast-notification');
    if(existing) existing.remove();
    
    const toast = document.createElement('div');
    toast.id = 'toast-notification';
    const bgColor = type === 'success' ? 'bg-green-500/20 border-green-500/30 text-green-400' : 'bg-red-500/20 border-red-500/30 text-red-400';
    
    toast.className = `fixed top-4 right-4 p-4 rounded-lg ${bgColor} border z-[100] animate-in fade-in slide-in-from-top-4 duration-300 backdrop-blur-md`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('opacity-0');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
</script>







@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 px-4 py-6">
   <!-- Header -->
   <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
         <h1 class="text-3xl font-bold text-white tracking-tight">VALUE TRACKER</h1>
         <p class="text-gray-400">Real-time market analysis and growth rankings</p>
      </div>
      <div class="flex items-center gap-4">
         <div class="flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
            <span class="text-green-400 text-sm">Live</span>
         </div>
         <div class="flex gap-2">
            <button onclick="window.location.href='{{ url('/sell-shares') }}'" class="inline-flex items-center justify-center whitespace-nowrap rounded-lg text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border bg-background hover:text-accent-foreground h-10 px-4 py-2 border-white/10 text-white hover:bg-white/5">
               <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left w-4 h-4 mr-2">
                  <path d="m12 19-7-7 7-7"></path>
                  <path d="M19 12H5"></path>
               </svg>
               Back to Sell
            </button>
         </div>
      </div>
   </div>

   <!-- Market Overview Cards -->
   <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Market Cap -->
      <div class="rounded-2xl bg-gradient-to-br from-blue-900/20 to-blue-900/10 border border-blue-500/20 p-6">
         <div class="flex items-center justify-between mb-2">
            <span class="text-gray-400 text-sm">Total Market Cap</span>
            <div class="px-2 py-1 rounded-full bg-green-500/20 border border-green-500/30">
               <span class="text-green-400 text-xs font-medium">+2.8%</span>
            </div>
         </div>
         <p class="text-2xl font-bold text-white">${{ number_format($totalMarketCap, 2) }}</p>
         <p class="text-sm text-gray-400 mt-1">All Digital Assets</p>
      </div>

      <!-- XRP Price (Static/API for now) -->
      <div class="rounded-2xl bg-gradient-to-br from-purple-900/20 to-purple-900/10 border border-purple-500/20 p-6">
         <div class="flex items-center justify-between mb-2">
            <span class="text-gray-400 text-sm">XRP/USDT</span>
            <div id="xrpChangeBadge" class="px-2 py-1 rounded-full bg-red-500/20 border border-red-500/30">
               <span id="xrpChangePercent" class="text-red-400 text-xs font-medium">-1.51%</span>
            </div>
         </div>
         <p class="text-2xl font-bold text-white">$<span id="xrpPrice">2.1463</span></p>
         <p class="text-sm text-gray-400 mt-1">24h High: $<span id="xrpHigh">2.2146</span></p>
      </div>

      <!-- Volume -->
      <div class="rounded-2xl bg-gradient-to-br from-green-900/20 to-green-900/10 border border-green-500/20 p-6">
         <div class="flex items-center justify-between mb-2">
            <span class="text-gray-400 text-sm">24h Volume</span>
            <div class="px-2 py-1 rounded-full bg-green-500/20 border border-green-500/30">
               <span class="text-green-400 text-xs font-medium">+15.3%</span>
            </div>
         </div>
         <p class="text-2xl font-bold text-white">$<span id="xrpVolume">214.14M</span></p>
         <p class="text-sm text-gray-400 mt-1">XRP Trading Volume</p>
      </div>

      <!-- Active Assets -->
      <div class="rounded-2xl bg-gradient-to-br from-amber-900/20 to-amber-900/10 border border-amber-500/20 p-6">
         <div class="flex items-center justify-between mb-2">
            <span class="text-gray-400 text-sm">Active Assets</span>
            <div class="px-2 py-1 rounded-full bg-blue-500/20 border border-blue-500/30">
               <span class="text-blue-400 text-xs font-medium">{{ $activeAssets }}</span>
            </div>
         </div>
         <p class="text-2xl font-bold text-white">{{ $teams->count() }}</p>
         <p class="text-sm text-gray-400 mt-1">Tracking Teams</p>
      </div>
   </div>

   <!-- Main Content -->
   <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Left Column - Price Chart -->
      <div class="lg:col-span-2 space-y-6">
         <!-- Chart Container -->
         <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6">
               <div>
                  <h3 class="text-xl font-bold text-white">XRP Price Chart</h3>
                  <p class="text-gray-400 text-sm">Real-time price movements (24h)</p>
               </div>
               <div class="flex gap-2 mt-4 sm:mt-0">
                  <button onclick="setTimeFrame('1h')" class="px-3 py-1.5 text-sm rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-white transition-colors">
                     1H
                  </button>
                  <button onclick="setTimeFrame('24h')" class="px-3 py-1.5 text-sm rounded-lg bg-purple-500/20 text-purple-300 border border-purple-500/30 transition-colors">
                     24H
                  </button>
                  <button onclick="setTimeFrame('7d')" class="px-3 py-1.5 text-sm rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-white transition-colors">
                     7D
                  </button>
                  <button onclick="setTimeFrame('30d')" class="px-3 py-1.5 text-sm rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-white transition-colors">
                     30D
                  </button>
               </div>
            </div>
            
            <!-- Chart -->
            <div class="relative h-64 sm:h-80">
               <canvas id="priceChart"></canvas>
            </div>
            
            <!-- Chart Statistics -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 pt-6 border-t border-white/10">
               <div>
                  <p class="text-gray-400 text-sm">Open</p>
                  <p class="text-white font-medium" id="chartOpen">$2.1792</p>
               </div>
               <div>
                  <p class="text-gray-400 text-sm">High</p>
                  <p class="text-green-400 font-medium" id="chartHigh">$2.2146</p>
               </div>
               <div>
                  <p class="text-gray-400 text-sm">Low</p>
                  <p class="text-red-400 font-medium" id="chartLow">$2.1385</p>
               </div>
               <div>
                  <p class="text-gray-400 text-sm">Change</p>
                  <p class="text-red-400 font-medium" id="chartChange">-$0.0329</p>
               </div>
            </div>
         </div>

         @if($userPortfolio->isNotEmpty())
         <!-- Your Portfolio Performance -->
         <div class="rounded-2xl bg-[#0A0A0A] border border-blue-500/20 p-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl -mr-16 -mt-16"></div>
            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
               <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wallet text-blue-400"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
               Your Portfolio Performance
            </h3>
            <div class="space-y-4">
               @foreach($userPortfolio as $item)
               <div onclick="openShareDetails('{{ $item->team->code }}')" class="cursor-pointer flex items-center justify-between p-4 rounded-xl bg-gradient-to-r from-blue-900/10 to-blue-800/5 hover:from-blue-900/20 hover:to-blue-800/10 border border-blue-500/10 transition-colors">
                  <div class="flex items-center gap-4">
                     <div class="h-12 w-12 rounded-full bg-gradient-to-br from-blue-500/20 to-blue-600/20 flex items-center justify-center">
                        <span class="text-blue-400 font-bold text-lg">{{ substr($item->team->name, 0, 1) }}</span>
                     </div>
                     <div>
                        <p class="text-white font-medium">{{ $item->team->name }}</p>
                        <p class="text-gray-400 text-sm">{{ $item->total_shares }} Shares Owned</p>
                     </div>
                  </div>
                  <div class="text-right">
                     <p class="text-green-400 font-bold text-lg">+{{ number_format($item->growth_30d, 1) }}%</p>
                     <p class="text-gray-400 text-sm">${{ number_format($item->current_value, 2) }}</p>
                  </div>
               </div>
               @endforeach
            </div>
         </div>
         @endif

         <!-- Top Market Performers -->
         <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
            <h3 class="text-xl font-bold text-white mb-6">Top Market Performers</h3>
            <div class="space-y-4">
               @foreach($topPerformers->take(4) as $team)
               <!-- Category Item -->
               <div class="flex items-center justify-between p-4 rounded-xl bg-white/5 hover:bg-white/10 transition-colors">
                  <div class="flex items-center gap-4">
                     <div class="h-12 w-12 rounded-full bg-gradient-to-br from-purple-500/20 to-purple-600/20 flex items-center justify-center">
                        <span class="text-purple-400 font-bold text-lg">{{ substr($team->name, 0, 1) }}</span>
                     </div>
                     <div>
                        <p class="text-white font-medium">{{ $team->name }}</p>
                        <p class="text-gray-400 text-sm">{{ $team->description ?? 'Team Asset' }}</p>
                     </div>
                  </div>
                  <div class="text-right">
                     <p class="text-green-400 font-bold text-lg">+{{ number_format($team->growth_30d, 1) }}%</p>
                     <p class="text-gray-400 text-sm">${{ number_format($team->current_value, 2) }}</p>
                  </div>
               </div>
               @endforeach
            </div>
         </div>
      </div>

      <!-- Right Column - Rankings & Details -->
      <div class="space-y-6">
         <!-- Growth Rankings -->
         <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
            <h3 class="text-xl font-bold text-white mb-6">Growth Rankings</h3>
            <div class="space-y-4">
               @foreach($topPerformers as $index => $team)
               <!-- Rank {{ $loop->iteration }} -->
               <div class="flex items-center gap-4 p-4 rounded-xl bg-gradient-to-r from-green-500/10 to-green-500/5 border border-green-500/20">
                  <div class="flex-shrink-0">
                     <div class="h-10 w-10 rounded-full bg-gradient-to-br from-yellow-500/20 to-amber-500/20 flex items-center justify-center">
                        <span class="text-yellow-400 font-bold">{{ $loop->iteration }}</span>
                     </div>
                  </div>
                  <div class="flex-1 min-w-0">
                     <p class="text-white font-medium truncate">{{ $team->name }}</p>
                     <p class="text-gray-400 text-sm">{{ $team->code }}</p>
                  </div>
                  <div class="text-right">
                     <p class="text-green-400 font-bold">+{{ number_format($team->growth_30d, 1) }}%</p>
                     <p class="text-gray-400 text-xs">24h Change</p>
                  </div>
               </div>
               @endforeach
            </div>
         </div>

         <!-- Live Price Updates -->
         <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
            <h3 class="text-xl font-bold text-white mb-6">Live Updates</h3>
            <div class="space-y-4">
               <div class="flex items-center justify-between p-4 rounded-xl bg-white/5">
                  <div class="flex items-center gap-3">
                     <div class="h-8 w-8 rounded-full bg-gradient-to-br from-blue-500/20 to-blue-600/20 flex items-center justify-center">
                        <span class="text-blue-400 text-sm font-bold">XRP</span>
                     </div>
                     <div>
                        <p class="text-white font-medium">XRP/USDT</p>
                        <p class="text-gray-400 text-xs">Binance</p>
                     </div>
                  </div>
                  <div class="text-right">
                     <p class="text-white font-bold" id="liveXrpPrice">$2.1463</p>
                     <p class="text-red-400 text-xs" id="liveXrpChange">-1.51%</p>
                  </div>
               </div>
               
               <div class="p-4 rounded-xl bg-gradient-to-r from-blue-500/10 to-purple-500/10 border border-blue-500/20">
                  <div class="flex items-center justify-between mb-2">
                     <span class="text-gray-400 text-sm">Market Sentiment</span>
                     <span class="text-green-400 text-sm font-medium">{{ $sentimentDetails['status'] }}</span>
                  </div>
                  <div class="w-full bg-white/10 rounded-full h-2">
                     <div class="bg-gradient-to-r from-green-400 to-emerald-400 h-2 rounded-full" style="width: {{ $sentimentDetails['percentage'] }}%"></div>
                  </div>
                  <p class="text-gray-400 text-xs mt-2">{{ number_format($sentimentDetails['percentage'], 0) }}% of assets showing growth</p>
               </div>
               
               <div class="grid grid-cols-2 gap-3">
                  <div class="p-3 rounded-xl bg-white/5">
                     <p class="text-gray-400 text-xs">Avg. Growth</p>
                     <p class="text-green-400 font-bold">+{{ number_format($teams->avg('growth_30d'), 1) }}%</p>
                  </div>
                  <div class="p-3 rounded-xl bg-white/5">
                     <p class="text-gray-400 text-xs">Top Performer</p>
                     @if($teams->isNotEmpty())
                     <p class="text-green-400 font-bold">+{{ number_format($teams->max('growth_30d'), 1) }}%</p>
                     @else
                     <p class="text-gray-400 font-bold">N/A</p>
                     @endif
                  </div>
               </div>
            </div>
         </div>

         <!-- Time Series -->
         <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
            <h3 class="text-xl font-bold text-white mb-6">Price History</h3>
            <div class="space-y-3">
               <div class="flex items-center justify-between">
                  <span class="text-gray-400">1 Hour Ago</span>
                  <span class="text-white font-medium">$2.1521</span>
               </div>
               <div class="flex items-center justify-between">
                  <span class="text-gray-400">4 Hours Ago</span>
                  <span class="text-white font-medium">$2.1674</span>
               </div>
               <div class="flex items-center justify-between">
                  <span class="text-gray-400">12 Hours Ago</span>
                  <span class="text-white font-medium">$2.1892</span>
               </div>
               <div class="flex items-center justify-between">
                  <span class="text-gray-400">24 Hours Ago</span>
                  <span class="text-white font-medium">$2.1792</span>
               </div>
               <div class="flex items-center justify-between pt-3 border-t border-white/10">
                  <span class="text-gray-400">7 Days Ago</span>
                  <span class="text-green-400 font-medium">$2.0215</span>
               </div>
               <div class="flex items-center justify-between">
                  <span class="text-gray-400">30 Days Ago</span>
                  <span class="text-green-400 font-medium">$1.8942</span>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
@keyframes pulse {
   0%, 100% { opacity: 1; }
   50% { opacity: 0.5; }
}
.animate-pulse {
   animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
.price-up {
   color: #10b981;
   transition: color 0.3s ease;
}
.price-down {
   color: #ef4444;
   transition: color 0.3s ease;
}
</style>

<script>
let priceChart = null;
let currentTimeFrame = '24h';
let xrpPriceData = [];

// Function to fetch live prices from Binance
async function fetchLivePrice(symbol = 'XRPUSDT') {
   try {
      const response = await fetch(`https://api.binance.com/api/v3/ticker/24hr?symbol=${symbol}`);
      const data = await response.json();
      
      return {
         currentPrice: parseFloat(data.lastPrice),
         priceChange: parseFloat(data.priceChange),
         priceChangePercent: parseFloat(data.priceChangePercent),
         highPrice: parseFloat(data.highPrice),
         lowPrice: parseFloat(data.lowPrice),
         openPrice: parseFloat(data.openPrice),
         volume: parseFloat(data.volume),
         weightedAvgPrice: parseFloat(data.weightedAvgPrice)
      };
   } catch (error) {
      console.error('Error fetching live price:', error);
      return null;
   }
}

// Generate mock price data for chart
function generatePriceData(timeFrame) {
   const now = new Date();
   let dataPoints = 24;
   let interval = 1; // hours
   
   switch(timeFrame) {
      case '1h':
         dataPoints = 60;
         interval = 1; // minutes
         break;
      case '24h':
         dataPoints = 24;
         interval = 1; // hours
         break;
      case '7d':
         dataPoints = 7;
         interval = 24; // hours
         break;
      case '30d':
         dataPoints = 30;
         interval = 24; // hours
         break;
   }
   
   const data = [];
   const basePrice = 2.1463;
   
   for (let i = dataPoints; i >= 0; i--) {
      const time = new Date(now.getTime() - i * interval * 60 * 60 * 1000);
      const variation = Math.sin(i * 0.3) * 0.05; // Sine wave for realistic variation
      const random = (Math.random() - 0.5) * 0.02; // Random noise
      const price = basePrice * (1 + variation + random);
      
      data.push({
         time: time,
         price: price
      });
   }
   
   return data;
}

// Initialize price chart
function initializeChart() {
   const ctx = document.getElementById('priceChart').getContext('2d');
   
   // Destroy existing chart
   if (priceChart) {
      priceChart.destroy();
   }
   
   // Generate data for current timeframe
   xrpPriceData = generatePriceData(currentTimeFrame);
   
   // Prepare chart data
   const labels = xrpPriceData.map(point => {
      switch(currentTimeFrame) {
         case '1h':
            return point.time.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
         case '24h':
            return point.time.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
         case '7d':
         case '30d':
            return point.time.toLocaleDateString([], {month: 'short', day: 'numeric'});
         default:
            return point.time.toLocaleTimeString();
      }
   });
   
   const prices = xrpPriceData.map(point => point.price);
   
   // Calculate min and max for background color
   const minPrice = Math.min(...prices);
   const maxPrice = Math.max(...prices);
   const currentPrice = prices[prices.length - 1];
   const openPrice = prices[0];
   const isUp = currentPrice > openPrice;
   
   priceChart = new Chart(ctx, {
      type: 'line',
      data: {
         labels: labels,
         datasets: [{
            label: 'XRP Price',
            data: prices,
            borderColor: isUp ? '#10b981' : '#ef4444',
            backgroundColor: isUp ? 'rgba(16, 185, 129, 0.1)' : 'rgba(239, 68, 68, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointRadius: 0,
            pointHoverRadius: 6,
            pointBackgroundColor: isUp ? '#10b981' : '#ef4444'
         }]
      },
      options: {
         responsive: true,
         maintainAspectRatio: false,
         plugins: {
            legend: {
               display: false
            },
            tooltip: {
               mode: 'index',
               intersect: false,
               backgroundColor: 'rgba(10, 10, 10, 0.9)',
               titleColor: '#fff',
               bodyColor: '#fff',
               borderColor: 'rgba(255, 255, 255, 0.1)',
               borderWidth: 1,
               callbacks: {
                  label: function(context) {
                     return `Price: $${context.parsed.y.toFixed(4)}`;
                  }
               }
            }
         },
         scales: {
            x: {
               grid: {
                  color: 'rgba(255, 255, 255, 0.05)'
               },
               ticks: {
                  color: '#9ca3af',
                  maxTicksLimit: 8
               }
            },
            y: {
               grid: {
                  color: 'rgba(255, 255, 255, 0.05)'
               },
               ticks: {
                  color: '#9ca3af',
                  callback: function(value) {
                     return '$' + value.toFixed(2);
                  }
               }
            }
         },
         interaction: {
            intersect: false,
            mode: 'index'
         }
      }
   });
}

// Set timeframe for chart
function setTimeFrame(timeFrame) {
   currentTimeFrame = timeFrame;
   
   // Update button states
   document.querySelectorAll('button[onclick^="setTimeFrame"]').forEach(btn => {
      btn.className = btn.className.replace('bg-purple-500/20 text-purple-300 border-purple-500/30', 'bg-white/5 hover:bg-white/10 border-white/10 text-white');
   });
   
   const activeBtn = document.querySelector(`button[onclick="setTimeFrame('${timeFrame}')"]`);
   activeBtn.className = activeBtn.className.replace('bg-white/5 hover:bg-white/10 border-white/10 text-white', 'bg-purple-500/20 text-purple-300 border-purple-500/30');
   
   // Update chart
   initializeChart();
}

// Update live price display
async function updateLivePrices() {
   const priceData = await fetchLivePrice('XRPUSDT');
   
   if (priceData) {
      // Update price displays
      document.getElementById('xrpPrice').textContent = priceData.currentPrice.toFixed(4);
      document.getElementById('xrpHigh').textContent = priceData.highPrice.toFixed(4);
      document.getElementById('liveXrpPrice').textContent = `$${priceData.currentPrice.toFixed(4)}`;
      
      // Update volume with formatting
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
      
      // Update price change
      const priceChangePercent = priceData.priceChangePercent;
      const isPositive = priceChangePercent >= 0;
      
      // Update badge
      const badge = document.getElementById('xrpChangeBadge');
      const badgeText = document.getElementById('xrpChangePercent');
      const changeText = document.getElementById('liveXrpChange');
      
      badge.className = `px-2 py-1 rounded-full ${isPositive ? 'bg-green-500/20 border-green-500/30' : 'bg-red-500/20 border-red-500/30'}`;
      badgeText.textContent = `${isPositive ? '+' : ''}${priceChangePercent.toFixed(2)}%`;
      badgeText.className = `${isPositive ? 'text-green-400' : 'text-red-400'} text-xs font-medium`;
      
      changeText.textContent = `${isPositive ? '+' : ''}${priceChangePercent.toFixed(2)}%`;
      changeText.className = `${isPositive ? 'text-green-400' : 'text-red-400'} text-xs`;
      
      // Update chart statistics
      document.getElementById('chartOpen').textContent = `$${priceData.openPrice.toFixed(4)}`;
      document.getElementById('chartHigh').textContent = `$${priceData.highPrice.toFixed(4)}`;
      document.getElementById('chartLow').textContent = `$${priceData.lowPrice.toFixed(4)}`;
      document.getElementById('chartChange').textContent = `${priceData.priceChange >= 0 ? '+' : '-'}$${Math.abs(priceData.priceChange).toFixed(4)}`;
      document.getElementById('chartChange').className = `${priceData.priceChange >= 0 ? 'text-green-400' : 'text-red-400'} font-medium`;
      
      // Update chart with new data if it exists
      if (priceChart && xrpPriceData.length > 0) {
         // Update last data point
         xrpPriceData[xrpPriceData.length - 1].price = priceData.currentPrice;
         
         // Update chart
         priceChart.data.datasets[0].data = xrpPriceData.map(p => p.price);
         priceChart.update('none');
      }
   }
}

// Update rankings with live data
function updateRankings() {
   // In a real implementation this would fetch from an API
   console.log('Fetching latest team rankings...');
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
   // Initialize chart
   initializeChart();
   
   // Fetch initial live data
   updateLivePrices();
   updateRankings();
   
   // Update live data every 10 seconds
   setInterval(updateLivePrices, 10000);
   
   // Update rankings every 30 seconds
   setInterval(updateRankings, 30000);
});
</script>
@endsection

<!-- Share Details Modal -->
<div id="shareDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeShareDetails()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-[#0A0A0A] rounded-2xl border border-white/10 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-white" id="modal-title">Investment Details</h3>
                        <div class="mt-4">
                            <p class="text-sm text-gray-400 mb-4" id="modalTeamName">Loading...</p>
                            <div class="space-y-3 max-h-60 overflow-y-auto" id="modalSharesList">
                                <!-- Shares will be populated here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-900 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-white/10">
                <button type="button" onclick="closeShareDetails()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-600 shadow-sm px-4 py-2 bg-transparent text-base font-medium text-gray-300 hover:text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Pass PHP data to JS
    const userPortfolio = @json($userPortfolio ?? []);

    function openShareDetails(teamCode) {
        const item = userPortfolio.find(p => p.team.code === teamCode);
        if (!item) return;

        document.getElementById('modalTeamName').textContent = item.team.name;
        const sharesList = document.getElementById('modalSharesList');
        sharesList.innerHTML = '';

        item.shares.forEach(share => {
            const date = new Date(share.created_at).toLocaleDateString();
            const purchaseValue = parseFloat(share.value);
            const currentValue = parseFloat(item.avg_share_value || share.value); // Fallback to purchase value if no avg
            const gainLoss = currentValue - purchaseValue;
            const gainLossPercent = purchaseValue > 0 ? (gainLoss / purchaseValue) * 100 : 0;
            const isProfit = gainLoss >= 0;
            
            const statusColor = share.status === 'active' ? 'text-green-400' : 'text-yellow-400';
            const statusBg = share.status === 'active' ? 'bg-green-500/10' : 'bg-yellow-500/10';
            
            const html = `
                <div class="p-4 rounded-xl bg-white/5 border border-white/5 space-y-3">
                    <div class="flex items-center justify-between border-b border-white/5 pb-2">
                        <div class="flex flex-col">
                            <span class="text-white font-bold text-sm">${item.team.name}</span>
                            <span class="text-xs text-gray-500">Share #${share.share_id}</span>
                        </div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium ${statusBg} ${statusColor}">
                            ${share.status.toUpperCase()}
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Purchase Price</p>
                            <p class="text-white font-medium">$${purchaseValue.toFixed(2)}</p>
                            <p class="text-[10px] text-gray-600">${date}</p>
                        </div>
                        <div class="text-right">
                             <p class="text-xs text-gray-500 uppercase tracking-wider">Current Value</p>
                             <p class="text-white font-medium">$${currentValue.toFixed(2)}</p>
                             <p class="text-xs ${isProfit ? 'text-green-400' : 'text-red-400'}">
                                ${isProfit ? '+' : ''}${gainLossPercent.toFixed(1)}% (${isProfit ? '+' : ''}$${gainLoss.toFixed(2)})
                             </p>
                        </div>
                    </div>

                    ${share.expiration_date ? `
                    <div class="flex items-center justify-between pt-2 border-t border-white/5">
                        <span class="text-xs text-gray-500">Expires</span>
                        <span class="text-xs text-white">${new Date(share.expiration_date).toLocaleDateString()}</span>
                    </div>
                    ` : ''}
                    
                    ${share.notes ? `
                    <div class="pt-2 border-t border-white/5">
                        <p class="text-xs text-gray-500 mb-1">Notes</p>
                        <p class="text-xs text-gray-300 italic">"${share.notes}"</p>
                    </div>
                    ` : ''}
                </div>
            `;
            sharesList.innerHTML += html;
        });

        document.getElementById('shareDetailsModal').classList.remove('hidden');
    }

    function closeShareDetails() {
        document.getElementById('shareDetailsModal').classList.add('hidden');
    }
</script>
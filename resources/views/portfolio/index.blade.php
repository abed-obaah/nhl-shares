@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-4 sm:space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-700 px-3 sm:px-4 md:px-6">
   <!-- Header -->
   <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
      <button onclick="window.location.href='{{ route('dashboard') }}'" class="inline-flex items-center justify-center whitespace-nowrap rounded-lg text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent h-10 px-3 sm:px-4 py-2 text-gray-400 hover:text-white w-full sm:w-auto">
         <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left w-3 h-3 sm:w-4 sm:h-4 mr-2" aria-hidden="true">
            <path d="m12 19-7-7 7-7"></path>
            <path d="M19 12H5"></path>
         </svg>
         <span class="truncate">Back to Dashboard</span>
      </button>
   </div>
   
   <!-- Main Portfolio Container -->
   <div class="rounded-2xl sm:rounded-[1.5rem] md:rounded-[2rem] bg-[#0A0A0A] border border-white/5 p-4 sm:p-6 md:p-8">
      <!-- Title -->
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 sm:gap-6 mb-6 sm:mb-8">
         <div class="flex-1 min-w-0">
            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight truncate">PORTFOLIO</h1>
            <p class="text-gray-400 text-sm sm:text-base truncate">Overview of your digital asset shares.</p>
         </div>
      </div>
      
      @php
          $groupedShares = $shares->groupBy('team_code');
          $totalValue = $shares->sum('value');
          $totalInvested = $totalValue; // Assuming value = cost basis for now as we don't have separate purchase price
          $totalCount = $shares->count();
      @endphp

      <!-- Portfolio Summary Cards -->
      <div class="mb-6 sm:mb-8">
         <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 md:gap-6">
            <div class="p-3 sm:p-4 md:p-6 rounded-xl sm:rounded-2xl bg-white/[0.02] border border-white/5">
               <p class="text-xs sm:text-sm text-gray-400 truncate">Total Portfolio Value</p>
               <p class="text-xl sm:text-2xl md:text-3xl font-bold text-white mt-1 sm:mt-2 truncate">${{ number_format($totalValue, 2) }}</p>
            </div>
            <div class="p-3 sm:p-4 md:p-6 rounded-xl sm:rounded-2xl bg-white/[0.02] border border-white/5">
               <p class="text-xs sm:text-sm text-gray-400 truncate">Total Shares Owned</p>
               <p class="text-xl sm:text-2xl md:text-3xl font-bold text-white mt-1 sm:mt-2 truncate">{{ $totalCount }}</p>
            </div>
         </div>
      </div>
      
      <!-- Desktop Table View -->
      <div id="stockTable" class="hidden lg:block overflow-x-auto rounded-lg sm:rounded-xl border border-white/5">
         <div class="min-w-full">
            <table class="w-full">
               <thead>
                  <tr class="border-b border-white/10">
                     <th class="text-left py-3 px-3 sm:py-4 sm:px-4 text-xs sm:text-sm font-medium text-gray-400 whitespace-nowrap">Asset / Team</th>
                     <th class="text-left py-3 px-3 sm:py-4 sm:px-4 text-xs sm:text-sm font-medium text-gray-400 whitespace-nowrap">Quantity</th>
                     <th class="text-left py-3 px-3 sm:py-4 sm:px-4 text-xs sm:text-sm font-medium text-gray-400 whitespace-nowrap">Avg. Value</th>
                     <th class="text-left py-3 px-3 sm:py-4 sm:px-4 text-xs sm:text-sm font-medium text-gray-400 whitespace-nowrap">Total Value</th>
                     <th class="text-left py-3 px-3 sm:py-4 sm:px-4 text-xs sm:text-sm font-medium text-gray-400 whitespace-nowrap">Action</th>
                  </tr>
               </thead>
               <tbody class="divide-y divide-white/5">
                  @forelse($groupedShares as $teamCode => $teamShares)
                  @php
                      $quantity = $teamShares->count();
                      $groupToalValue = $teamShares->sum('value');
                      $avgValue = $groupToalValue / $quantity;
                      $firstShare = $teamShares->first();
                  @endphp
                  <tr class="hover:bg-white/[0.02] transition-colors">
                     <td class="py-3 px-3 sm:py-4 sm:px-4">
                        <div class="flex items-center gap-2 sm:gap-3">
                           <div class="h-8 w-8 sm:h-10 sm:w-10 rounded-full bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center flex-shrink-0">
                              <span class="font-bold text-white text-xs sm:text-sm">{{ substr($teamCode, 0, 3) }}</span>
                           </div>
                           <div class="min-w-0">
                              <p class="font-bold text-white text-sm sm:text-base truncate">{{ $firstShare->team_name }}</p>
                              <div class="flex items-center gap-1 sm:gap-2 mt-0.5">
                                 <span class="text-xs px-1.5 sm:px-2 py-0.5 sm:py-1 rounded-full bg-white/5 text-gray-400 flex-shrink-0">{{ $teamCode }}</span>
                              </div>
                           </div>
                        </div>
                     </td>
                     <td class="py-3 px-3 sm:py-4 sm:px-4">
                        <p class="font-bold text-white text-sm sm:text-base">{{ $quantity }} shares</p>
                     </td>
                     <td class="py-3 px-3 sm:py-4 sm:px-4">
                        <p class="font-bold text-white text-sm sm:text-base">${{ number_format($avgValue, 2) }}</p>
                     </td>
                     <td class="py-3 px-3 sm:py-4 sm:px-4">
                        <p class="font-bold text-white text-sm sm:text-base">${{ number_format($groupToalValue, 2) }}</p>
                     </td>
                     <td class="py-3 px-3 sm:py-4 sm:px-4">
                        <button class="inline-flex items-center justify-center whitespace-nowrap text-xs sm:text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 px-3 sm:px-4 py-1.5 sm:py-2 bg-white text-black hover:bg-gray-200 rounded-lg sm:rounded-xl">
                           View Details
                        </button>
                     </td>
                  </tr>
                  @empty
                  <tr>
                      <td colspan="5" class="py-8 text-center text-gray-500">
                          You don't own any shares yet. Visit the Marketplace to start investing.
                      </td>
                  </tr>
                  @endforelse
               </tbody>
            </table>
         </div>
      </div>
      
      <!-- Mobile/Tablet List View -->
      <div class="lg:hidden space-y-3 sm:space-y-4">
         @forelse($groupedShares as $teamCode => $teamShares)
            @php
                $quantity = $teamShares->count();
                $groupToalValue = $teamShares->sum('value');
                $avgValue = $groupToalValue / $quantity;
                $firstShare = $teamShares->first();
            @endphp
            <div class="p-3 sm:p-4 rounded-xl bg-white/[0.02] border border-white/5">
                <div class="flex items-start justify-between mb-3">
                   <div class="flex items-center gap-2">
                       <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                           <span class="font-bold text-white text-sm">{{ substr($teamCode, 0, 3) }}</span>
                       </div>
                       <div>
                           <p class="font-bold text-white">{{ $firstShare->team_name }}</p>
                           <p class="text-xs text-gray-400">{{ $teamCode }}</p>
                       </div>
                   </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mt-3">
                    <div>
                        <p class="text-xs text-gray-400">Quantity</p>
                        <p class="text-sm font-bold text-white">{{ $quantity }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Total Value</p>
                        <p class="text-sm font-bold text-white">${{ number_format($groupToalValue, 2) }}</p>
                    </div>
                </div>
            </div>
         @empty
            <div class="py-12 text-center text-gray-500">
                You don't own any shares yet.
            </div>
         @endforelse
      </div>
   </div>
</div>
@endsection
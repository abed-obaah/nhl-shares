<x-app-layout>
    <div class="p-6 lg:p-10 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white mb-2">Activity History</h1>
                <p class="text-gray-400">View all your account activities and transactions.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl text-white text-sm transition-colors">
                Back to Dashboard
            </a>
        </div>

        <div class="bg-[#0A0A0A] border border-white/5 rounded-[2rem] p-8">
            <div class="space-y-4">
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
                                @else
                                <circle cx="12" cy="12" r="10"></circle>
                                @endif
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-white">{{ $activity->action }}</p>
                            <p class="text-xs text-gray-500">{{ $activity->created_at->format('M j, Y, g:i A') }} ({{ $activity->created_at->diffForHumans() }})</p>
                            @if($activity->description)
                                <p class="text-xs text-gray-600 mt-0.5">{{ $activity->description }}</p>
                            @endif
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

                @if($activities->isEmpty())
                    <div class="text-center py-12 text-gray-500">
                        No transactions or activity found.
                    </div>
                @endif
            </div>

            <div class="mt-6">
                {{ $activities->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

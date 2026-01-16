<div class="bg-gray-800/50 rounded-lg p-3 md:p-4 hover:bg-gray-800 transition-colors duration-200">
    <div class="flex items-start justify-between">
        <div class="min-w-0 flex-1">
            <div class="text-xs md:text-sm font-medium text-white truncate">Transfer #{{ $request->id }}</div>
            <div class="text-xs text-gray-400 mt-0.5 truncate">From: {{ $request->user->name }}</div>
        </div>
        <div class="flex items-center space-x-1 md:space-x-2 ml-2 flex-shrink-0">
            <button onclick="approveRequest({{ $request->id }}, 'share_transfer')" class="text-green-400 hover:text-green-300 p-1 md:p-1.5 rounded-lg bg-green-500/10 hover:bg-green-500/20 transition-colors">
                <i class="fas fa-check text-xs md:text-sm"></i>
            </button>
            <button onclick="rejectRequest({{ $request->id }}, 'share_transfer')" class="text-red-400 hover:text-red-300 p-1 md:p-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 transition-colors">
                <i class="fas fa-times text-xs md:text-sm"></i>
            </button>
            <button onclick="viewDetails({{ $request->id }})" class="text-blue-400 hover:text-blue-300 p-1 md:p-1.5 rounded-lg bg-blue-500/10 hover:bg-blue-500/20 transition-colors">
                <i class="fas fa-eye text-xs md:text-sm"></i>
            </button>
        </div>
    </div>
    @php
        $details = $request->details ?? [];
    @endphp
    <div class="mt-2 md:mt-3">
        <div class="grid grid-cols-3 gap-2 md:gap-4 text-xs md:text-sm">
            <div class="min-w-0">
                <div class="text-gray-400 truncate">Share ID</div>
                <div class="text-white font-medium truncate">{{ $details['share_id'] ?? 'N/A' }}</div>
            </div>
            <div class="min-w-0">
                <div class="text-gray-400 truncate">Value</div>
                <div class="text-white font-medium truncate">${{ number_format($details['share_value'] ?? 0, 2) }}</div>
            </div>
            <div class="min-w-0">
                <div class="text-gray-400 truncate">To User</div>
                <div class="text-white font-medium truncate">User #{{ $details['to_user_id'] ?? 'N/A' }}</div>
            </div>
        </div>
    </div>
</div>
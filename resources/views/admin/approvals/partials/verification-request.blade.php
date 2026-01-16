<div class="bg-gray-800/50 rounded-lg p-3 md:p-4 hover:bg-gray-800 transition-colors duration-200">
    <div class="flex items-start justify-between">
        <div class="flex items-center min-w-0">
            <div class="flex-shrink-0">
                <div class="h-8 w-8 md:h-10 md:w-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                    <span class="text-white font-semibold text-xs md:text-sm">{{ substr($request->user->name, 0, 1) }}</span>
                </div>
            </div>
            <div class="ml-2 md:ml-3 min-w-0">
                <div class="text-xs md:text-sm font-medium text-white truncate">{{ $request->user->name }}</div>
                <div class="text-xs text-gray-400 mt-0.5">Submitted {{ $request->created_at->diffForHumans() }}</div>
            </div>
        </div>
        <div class="flex items-center space-x-1 md:space-x-2 ml-2">
            <button onclick="approveRequest({{ $request->id }}, 'user_verification')" class="text-green-400 hover:text-green-300 p-1 md:p-1.5 rounded-lg bg-green-500/10 hover:bg-green-500/20 transition-colors flex-shrink-0">
                <i class="fas fa-check text-xs md:text-sm"></i>
            </button>
            <button onclick="rejectRequest({{ $request->id }}, 'user_verification')" class="text-red-400 hover:text-red-300 p-1 md:p-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 transition-colors flex-shrink-0">
                <i class="fas fa-times text-xs md:text-sm"></i>
            </button>
            <button onclick="viewDetails({{ $request->id }})" class="text-blue-400 hover:text-blue-300 p-1 md:p-1.5 rounded-lg bg-blue-500/10 hover:bg-blue-500/20 transition-colors flex-shrink-0">
                <i class="fas fa-eye text-xs md:text-sm"></i>
            </button>
        </div>
    </div>
    <div class="mt-2 md:mt-3 text-xs md:text-sm text-gray-300">
        <div class="flex items-center justify-between">
            <span>Email:</span>
            <span class="text-gray-400 truncate ml-2 max-w-[120px] md:max-w-none">{{ $request->user->email }}</span>
        </div>
        <div class="flex items-center justify-between mt-1">
            <span>Status:</span>
            <span class="text-yellow-300 whitespace-nowrap">Pending</span>
        </div>
    </div>
</div>
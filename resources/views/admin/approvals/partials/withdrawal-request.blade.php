<tr class="hover:bg-gray-800/50 transition-colors duration-150">
    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
        <div class="text-xs md:text-sm font-mono text-blue-300">W{{ $withdrawal->id }}</div>
    </td>
    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
        <div class="flex items-center min-w-0">
            <div class="flex-shrink-0 h-5 w-5 md:h-6 md:w-6 rounded-full bg-blue-500 flex items-center justify-center text-xs text-white">
                {{ substr($withdrawal->user->name, 0, 1) }}
            </div>
            <div class="ml-1.5 md:ml-2 min-w-0">
                <div class="text-xs md:text-sm text-gray-300 truncate max-w-[100px] md:max-w-none">{{ $withdrawal->user->email }}</div>
            </div>
        </div>
    </td>
    <td class="hidden md:table-cell px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
        <div class="flex items-center">
            <div class="p-0.5 md:p-1 rounded bg-blue-500/10 mr-1.5 md:mr-2 flex-shrink-0">
                <i class="fas fa-university text-blue-400 text-xs"></i>
            </div>
            <span class="text-xs md:text-sm text-gray-300 whitespace-nowrap">Bank Transfer</span>
        </div>
    </td>
    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
        <div class="text-xs md:text-sm font-medium text-white">${{ number_format($withdrawal->amount, 2) }}</div>
    </td>
    <td class="hidden lg:table-cell px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm text-gray-300">
        {{ $withdrawal->created_at->format('M d, Y') }}
    </td>
    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 md:py-3 whitespace-nowrap">
        <div class="flex items-center space-x-1 md:space-x-2">
            <button onclick="approveWithdrawal({{ $withdrawal->id }})" class="text-green-400 hover:text-green-300 px-1.5 py-0.5 md:px-2 md:py-1 rounded text-xs bg-green-500/10 hover:bg-green-500/20 transition-colors whitespace-nowrap">
                <span class="hidden xs:inline">Approve</span>
                <span class="xs:hidden">✓</span>
            </button>
            <button onclick="rejectWithdrawal({{ $withdrawal->id }})" class="text-red-400 hover:text-red-300 px-1.5 py-0.5 md:px-2 md:py-1 rounded text-xs bg-red-500/10 hover:bg-red-500/20 transition-colors whitespace-nowrap">
                <span class="hidden xs:inline">Reject</span>
                <span class="xs:hidden">✕</span>
            </button>
        </div>
    </td>
</tr>
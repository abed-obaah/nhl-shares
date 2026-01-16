@extends('layouts.admin')

@section('content')
<div class="py-3 md:py-4 lg:py-6">
    <div class="max-w-7xl mx-auto px-2 sm:px-3 md:px-4 lg:px-6 xl:px-8">
        <!-- Header - Stack on mobile, row on desktop -->
        <div class="mb-4 md:mb-6 lg:mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="mb-3 sm:mb-0">
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-white">Broadcast Messaging</h1>
                    <p class="mt-1 text-xs sm:text-sm md:text-base text-gray-400">Send announcements to your users</p>
                </div>
                <div class="flex items-center justify-end sm:justify-normal">
                    <button onclick="openNewMessageModal()" class="w-full sm:w-auto px-3 py-2 md:px-4 md:py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-medium rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-plus mr-1 sm:mr-2 text-xs sm:text-sm"></i>
                        <span class="hidden xs:inline">New Message</span>
                        <span class="xs:hidden">New</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Cards - 1 column on mobile, 2 on tablet, 4 on desktop -->
        <div class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 lg:gap-6 mb-4 md:mb-6 lg:mb-8">
            <!-- Total Messages -->
            <div class="bg-gray-900 rounded-xl p-3 md:p-4 lg:p-6 border border-gray-700 hover:border-blue-500/30 transition-colors duration-200">
                <div class="flex items-center">
                    <div class="p-1.5 md:p-2 lg:p-3 rounded-lg bg-blue-500/10 flex-shrink-0">
                        <i class="fas fa-envelope text-blue-400 text-sm md:text-base lg:text-lg"></i>
                    </div>
                    <div class="ml-2 md:ml-3 lg:ml-4 flex-1 min-w-0">
                        <p class="text-xs md:text-sm text-gray-400 truncate">Total Messages</p>
                        <p class="text-lg md:text-xl lg:text-2xl font-semibold text-white truncate">{{ $stats['total'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Sent Today -->
            <div class="bg-gray-900 rounded-xl p-3 md:p-4 lg:p-6 border border-gray-700 hover:border-green-500/30 transition-colors duration-200">
                <div class="flex items-center">
                    <div class="p-1.5 md:p-2 lg:p-3 rounded-lg bg-green-500/10 flex-shrink-0">
                        <i class="fas fa-paper-plane text-green-400 text-sm md:text-base lg:text-lg"></i>
                    </div>
                    <div class="ml-2 md:ml-3 lg:ml-4 flex-1 min-w-0">
                        <p class="text-xs md:text-sm text-gray-400 truncate">Sent Today</p>
                        <p class="text-lg md:text-xl lg:text-2xl font-semibold text-white truncate">{{ $stats['sent_today'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Scheduled -->
            <div class="bg-gray-900 rounded-xl p-3 md:p-4 lg:p-6 border border-gray-700 hover:border-yellow-500/30 transition-colors duration-200">
                <div class="flex items-center">
                    <div class="p-1.5 md:p-2 lg:p-3 rounded-lg bg-yellow-500/10 flex-shrink-0">
                        <i class="fas fa-clock text-yellow-400 text-sm md:text-base lg:text-lg"></i>
                    </div>
                    <div class="ml-2 md:ml-3 lg:ml-4 flex-1 min-w-0">
                        <p class="text-xs md:text-sm text-gray-400 truncate">Scheduled</p>
                        <p class="text-lg md:text-xl lg:text-2xl font-semibold text-white truncate">{{ $stats['scheduled'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Open Rate -->
            <div class="bg-gray-900 rounded-xl p-3 md:p-4 lg:p-6 border border-gray-700 hover:border-purple-500/30 transition-colors duration-200">
                <div class="flex items-center">
                    <div class="p-1.5 md:p-2 lg:p-3 rounded-lg bg-purple-500/10 flex-shrink-0">
                        <i class="fas fa-chart-line text-purple-400 text-sm md:text-base lg:text-lg"></i>
                    </div>
                    <div class="ml-2 md:ml-3 lg:ml-4 flex-1 min-w-0">
                        <p class="text-xs md:text-sm text-gray-400 truncate">Avg Open Rate</p>
                        <p class="text-lg md:text-xl lg:text-2xl font-semibold text-white truncate">{{ round($stats['avg_open_rate'], 1) }}%</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Message Composer - Full width -->
        <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 md:p-4 lg:p-6 mb-4 md:mb-6 lg:mb-8">
            <h3 class="text-base md:text-lg lg:text-xl font-semibold text-white mb-3 md:mb-4">Compose New Message</h3>
            <form id="messageForm" class="space-y-3 md:space-y-4">
                <!-- Template Selection -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Template</label>
                        <div class="flex gap-2">
                            <select id="templateSelect" onchange="applyTemplate()" class="flex-1 px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-xs md:text-sm">
                                <option value="">Select a template...</option>
                            </select>
                            <button type="button" onclick="editTemplate()" id="editTemplateBtn" class="hidden px-3 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition-colors border border-gray-600">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Priority</label>
                        <select id="messagePriority" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-xs md:text-sm">
                            <option value="normal">Normal Priority</option>
                            <option value="high">High Priority</option>
                            <option value="urgent">Urgent / Critical</option>
                        </select>
                    </div>
                </div>

                <!-- Audience Selection -->
                <div>
                    <label class="block text-xs md:text-sm font-medium text-gray-300 mb-2">Audience</label>
                    <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-4 gap-3 mb-3">
                        <label class="relative flex items-center p-3 md:p-4 rounded-xl border border-gray-700 bg-gray-800/50 hover:bg-gray-800 cursor-pointer transition-all group overflow-hidden">
                            <input type="radio" name="recipients" value="all" class="peer hidden" checked>
                            <div class="peer-checked:border-blue-500 absolute inset-0 border-2 border-transparent rounded-xl transition-all"></div>
                            <div class="relative flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center group-hover:bg-blue-500/20 transition-colors">
                                    <i class="fas fa-users text-blue-400"></i>
                                </div>
                                <div>
                                    <p class="text-xs md:text-sm font-bold text-white">All Users</p>
                                    <p class="text-[10px] text-gray-500" id="count-all">Calculating...</p>
                                </div>
                            </div>
                        </label>

                        <label class="relative flex items-center p-3 md:p-4 rounded-xl border border-gray-700 bg-gray-800/50 hover:bg-gray-800 cursor-pointer transition-all group overflow-hidden">
                            <input type="radio" name="recipients" value="verified" class="peer hidden">
                            <div class="peer-checked:border-green-500 absolute inset-0 border-2 border-transparent rounded-xl transition-all"></div>
                            <div class="relative flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-green-500/10 flex items-center justify-center group-hover:bg-green-500/20 transition-colors">
                                    <i class="fas fa-check-circle text-green-400"></i>
                                </div>
                                <div>
                                    <p class="text-xs md:text-sm font-bold text-white">Verified Users</p>
                                    <p class="text-[10px] text-gray-500" id="count-verified">Calculating...</p>
                                </div>
                            </div>
                        </label>

                        <label class="relative flex items-center p-3 md:p-4 rounded-xl border border-gray-700 bg-gray-800/50 hover:bg-gray-800 cursor-pointer transition-all group overflow-hidden">
                            <input type="radio" name="recipients" value="unverified" class="peer hidden">
                            <div class="peer-checked:border-orange-500 absolute inset-0 border-2 border-transparent rounded-xl transition-all"></div>
                            <div class="relative flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-orange-500/10 flex items-center justify-center group-hover:bg-orange-500/20 transition-colors">
                                    <i class="fas fa-user-clock text-orange-400"></i>
                                </div>
                                <div>
                                    <p class="text-xs md:text-sm font-bold text-white">Unverified</p>
                                    <p class="text-[10px] text-gray-500" id="count-unverified">Calculating...</p>
                                </div>
                            </div>
                        </label>

                        <label class="relative flex items-center p-3 md:p-4 rounded-xl border border-gray-700 bg-gray-800/50 hover:bg-gray-800 cursor-pointer transition-all group overflow-hidden">
                            <input type="radio" name="recipients" value="admins" class="peer hidden">
                            <div class="peer-checked:border-purple-500 absolute inset-0 border-2 border-transparent rounded-xl transition-all"></div>
                            <div class="relative flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-purple-500/10 flex items-center justify-center group-hover:bg-purple-500/20 transition-colors">
                                    <i class="fas fa-user-shield text-purple-400"></i>
                                </div>
                                <div>
                                    <p class="text-xs md:text-sm font-bold text-white">Admins</p>
                                    <p class="text-[10px] text-gray-500" id="count-admins">Calculating...</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Subject -->
                <div>
                    <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Subject</label>
                    <input type="text" id="messageSubject" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 text-xs md:text-sm" placeholder="Enter message subject">
                </div>
                
                <!-- Message Editor - Responsive textarea -->
                <div>
                    <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Message</label>
                    <div class="border border-gray-700 rounded-lg overflow-hidden">
                        <div class="bg-gray-800 border-b border-gray-700 px-3 py-2">
                            <div class="flex items-center space-x-1 md:space-x-2">
                                <button type="button" onclick="formatText('bold')" class="text-gray-400 hover:text-white p-1 md:p-1.5" title="Bold">
                                    <i class="fas fa-bold text-xs md:text-sm"></i>
                                </button>
                                <button type="button" onclick="formatText('italic')" class="text-gray-400 hover:text-white p-1 md:p-1.5" title="Italic">
                                    <i class="fas fa-italic text-xs md:text-sm"></i>
                                </button>
                                <button type="button" onclick="formatText('list')" class="text-gray-400 hover:text-white p-1 md:p-1.5" title="List">
                                    <i class="fas fa-list-ul text-xs md:text-sm"></i>
                                </button>
                                <button type="button" onclick="insertLink()" class="text-gray-400 hover:text-white p-1 md:p-1.5" title="Insert Link">
                                    <i class="fas fa-link text-xs md:text-sm"></i>
                                </button>
                            </div>
                        </div>
                        <textarea id="messageContent" rows="4" class="w-full px-3 py-2 bg-gray-800 text-white placeholder-gray-500 focus:outline-none resize-none text-xs md:text-sm" placeholder="Type your message here..."></textarea>
                    </div>
                </div>
                
                <!-- Message Type & Schedule - Stack on mobile, side by side on desktop -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Message Type</label>
                        <select id="messageType" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-xs md:text-sm">
                            <option value="announcement">Announcement</option>
                            <option value="update">Platform Update</option>
                            <option value="promotion">Promotion</option>
                            <option value="alert">Important Alert</option>
                            <option value="newsletter">Newsletter</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Schedule Send</label>
                        <input type="datetime-local" id="scheduleTime" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-xs md:text-sm">
                    </div>
                </div>
                
                <!-- Action Buttons - Stack on mobile, row on desktop -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pt-3 md:pt-4 border-t border-gray-700 gap-3">
                    <div class="w-full sm:w-auto">
                        <label class="flex items-center">
                            <input type="checkbox" id="pushNotification" class="mr-2 rounded bg-gray-800 border-gray-700">
                            <span class="text-xs md:text-sm text-gray-300">Also send as push notification</span>
                        </label>
                    </div>
                    <div class="flex flex-col xs:flex-row w-full sm:w-auto gap-2">
                        <button type="button" onclick="saveAsTemplate()" class="w-full xs:w-auto px-3 py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 text-xs md:text-sm rounded-lg transition-colors duration-200">
                            Save as Template
                        </button>
                        <button type="button" onclick="sendMessage()" class="w-full xs:w-auto px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs md:text-sm rounded-lg transition-colors duration-200">
                            Send Message
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Message History -->
        <div class="bg-gray-900 rounded-xl border border-gray-700 overflow-hidden mb-4 md:mb-6 lg:mb-8">
            <!-- Table Header - Stack filter on mobile -->
            <div class="px-3 md:px-4 lg:px-6 py-3 border-b border-gray-700">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <h2 class="text-base md:text-lg lg:text-xl font-semibold text-white">Message History</h2>
                    <div class="flex flex-col xs:flex-row items-stretch xs:items-center gap-2">
                        <select id="filterType" class="w-full xs:w-auto px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Types</option>
                            <option value="announcement">Announcements</option>
                            <option value="update">Updates</option>
                            <option value="promotion">Promotions</option>
                        </select>
                        <button onclick="filterMessages()" class="w-full xs:w-auto px-3 py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 text-xs md:text-sm font-medium rounded-lg transition-colors duration-200">
                            Filter
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Responsive Table Container -->
            <div class="overflow-x-auto -mx-2 sm:mx-0">
                <div class="inline-block min-w-full align-middle px-2 sm:px-0">
                    <!-- Mobile Card View (for small screens) -->
                    <div class="sm:hidden space-y-3 p-2">
                        @foreach($broadcasts->take(5) as $broadcast)
                        <div class="bg-gray-800/50 rounded-lg p-3 border border-gray-700">
                            <div class="flex items-start justify-between mb-2">
                                <div class="flex items-center">
                                    <div class="p-1.5 rounded-lg bg-blue-500/10 mr-2">
                                        <i class="fas fa-envelope text-blue-400 text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-white truncate max-w-[180px]">
                                            {{ $broadcast->subject }}
                                        </div>
                                        <div class="text-xs text-gray-400">{{ $broadcast->created_at->format('M d, Y') }}</div>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full 
                                    @if($broadcast->status === 'sent') bg-green-500/20 text-green-300
                                    @elseif($broadcast->status === 'scheduled') bg-yellow-500/20 text-yellow-300
                                    @else bg-gray-700 text-gray-300 @endif">
                                    {{ ucfirst($broadcast->status) }}
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-2 text-xs mb-3">
                                <div>
                                    <div class="text-gray-400">Type</div>
                                    <div class="text-white">{{ ucfirst($broadcast->type) }}</div>
                                </div>
                                <div>
                                    <div class="text-gray-400">Recipients</div>
                                    <div class="text-white">{{ ucfirst($broadcast->recipients_type) }}</div>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between pt-2 border-t border-gray-700">
                                <div class="text-xs text-gray-400">
                                    ID: MSG-{{ str_pad($broadcast->id, 3, '0', STR_PAD_LEFT) }}
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button onclick="viewMessage({{ $broadcast->id }})" class="text-blue-400 hover:text-blue-300 p-1" title="View">
                                        <i class="fas fa-eye text-xs"></i>
                                    </button>
                                    <button onclick="deleteMessage({{ $broadcast->id }})" class="text-red-400 hover:text-red-300 p-1" title="Delete">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Desktop Table View (for larger screens) -->
                    <table class="min-w-full divide-y divide-gray-700 hidden sm:table">
                        <thead class="bg-gray-800">
                            <tr>
                                <th scope="col" class="px-3 md:px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Subject</th>
                                <th scope="col" class="hidden md:table-cell px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Type</th>
                                <th scope="col" class="px-3 md:px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Recipients</th>
                                <th scope="col" class="hidden lg:table-cell px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Date</th>
                                <th scope="col" class="px-3 md:px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-3 md:px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @foreach($broadcasts as $broadcast)
                            <tr class="hover:bg-gray-800/50 transition-colors duration-150">
                                <td class="px-3 md:px-4 lg:px-6 py-3">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-6 w-6 md:h-8 md:w-8 rounded-lg bg-blue-500/10 flex items-center justify-center">
                                            <i class="fas fa-envelope text-blue-400 text-xs md:text-sm"></i>
                                        </div>
                                        <div class="ml-2 md:ml-4">
                                            <div class="text-xs md:text-sm font-medium text-white truncate max-w-[120px] md:max-w-[180px] lg:max-w-none">
                                                {{ $broadcast->subject }}
                                            </div>
                                            <div class="text-xs text-gray-400 hidden md:block mt-0.5">
                                                @if($broadcast->status === 'scheduled')
                                                Scheduled for {{ $broadcast->scheduled_at->format('M d, H:i') }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden md:table-cell px-4 lg:px-6 py-3 whitespace-nowrap">
                                    @php
                                        $typeColors = [
                                            'announcement' => 'bg-blue-500/20 text-blue-300',
                                            'update' => 'bg-green-500/20 text-green-300',
                                            'alert' => 'bg-red-500/20 text-red-300',
                                            'promotion' => 'bg-yellow-500/20 text-yellow-300',
                                            'newsletter' => 'bg-purple-500/20 text-purple-300',
                                        ];
                                    @endphp
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $typeColors[$broadcast->type] ?? 'bg-gray-700 text-gray-300' }}">
                                        {{ ucfirst($broadcast->type) }}
                                    </span>
                                </td>
                                <td class="px-3 md:px-4 lg:px-6 py-3 whitespace-nowrap">
                                    <div class="text-xs md:text-sm text-gray-300">
                                        {{ ucfirst($broadcast->recipients_type) }}
                                    </div>
                                </td>
                                <td class="hidden lg:table-cell px-6 py-3 whitespace-nowrap text-xs md:text-sm text-gray-300">
                                    {{ $broadcast->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-3 md:px-4 lg:px-6 py-3 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($broadcast->status === 'sent') bg-green-500/20 text-green-300
                                        @elseif($broadcast->status === 'scheduled') bg-yellow-500/20 text-yellow-300
                                        @elseif($broadcast->status === 'failed') bg-red-500/20 text-red-300
                                        @else bg-gray-700 text-gray-300 @endif">
                                        {{ ucfirst($broadcast->status) }}
                                    </span>
                                </td>
                                <td class="px-3 md:px-4 lg:px-6 py-3 whitespace-nowrap text-xs md:text-sm font-medium">
                                    <div class="flex items-center space-x-1 md:space-x-2">
                                        <button onclick="viewMessage({{ $broadcast->id }})" class="text-blue-400 hover:text-blue-300 p-1" title="View details">
                                            <i class="fas fa-eye text-xs md:text-sm"></i>
                                        </button>
                                        @if($broadcast->status === 'sent' || $broadcast->status === 'failed')
                                        <button onclick="resendMessage({{ $broadcast->id }})" class="text-green-400 hover:text-green-300 p-1" title="Resend">
                                            <i class="fas fa-redo text-xs md:text-sm"></i>
                                        </button>
                                        @endif
                                        <button onclick="deleteMessage({{ $broadcast->id }})" class="text-red-400 hover:text-red-300 p-1" title="Delete">
                                            <i class="fas fa-trash text-xs md:text-sm"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Pagination - Responsive -->
            <div class="px-3 md:px-4 lg:px-6 py-3 border-t border-gray-700">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-xs md:text-sm text-gray-400">
                        Showing <span class="text-white font-medium">1-8</span> of <span class="text-white font-medium">248</span> messages
                    </div>
                    <div class="flex items-center justify-center sm:justify-normal">
                        <div class="flex items-center space-x-1">
                            <button onclick="prevPage()" class="p-1.5 md:p-2 bg-gray-800 hover:bg-gray-700 rounded text-gray-300 transition-colors duration-200">
                                <i class="fas fa-chevron-left text-xs md:text-sm"></i>
                            </button>
                            <button class="p-1.5 md:p-2 bg-blue-600 text-white rounded text-xs md:text-sm min-w-[32px]">1</button>
                            <button onclick="goToPage(2)" class="p-1.5 md:p-2 bg-gray-800 hover:bg-gray-700 rounded text-gray-300 text-xs md:text-sm min-w-[32px]">2</button>
                            <button onclick="goToPage(3)" class="p-1.5 md:p-2 bg-gray-800 hover:bg-gray-700 rounded text-gray-300 text-xs md:text-sm min-w-[32px]">3</button>
                            <span class="text-gray-500 px-1">...</span>
                            <button onclick="goToPage(31)" class="p-1.5 md:p-2 bg-gray-800 hover:bg-gray-700 rounded text-gray-300 text-xs md:text-sm min-w-[32px]">31</button>
                            <button onclick="nextPage()" class="p-1.5 md:p-2 bg-gray-800 hover:bg-gray-700 rounded text-gray-300 transition-colors duration-200">
                                <i class="fas fa-chevron-right text-xs md:text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics Section - Stack on mobile, side by side on desktop -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 md:gap-4 lg:gap-6">
            <!-- Performance Metrics -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 md:p-4 lg:p-6 lg:col-span-2">
                <h3 class="text-base md:text-lg lg:text-xl font-semibold text-white mb-3 md:mb-4">Message Performance</h3>
                <div class="space-y-3 md:space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <div class="text-xs md:text-sm text-gray-400">Open Rate</div>
                            <div class="text-xs md:text-sm font-medium text-green-400">68%</div>
                        </div>
                        <div class="w-full h-1.5 md:h-2 bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full bg-green-500" style="width: 68%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <div class="text-xs md:text-sm text-gray-400">Click Rate</div>
                            <div class="text-xs md:text-sm font-medium text-blue-400">42%</div>
                        </div>
                        <div class="w-full h-1.5 md:h-2 bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-500" style="width: 42%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <div class="text-xs md:text-sm text-gray-400">Conversion Rate</div>
                            <div class="text-xs md:text-sm font-medium text-purple-400">18%</div>
                        </div>
                        <div class="w-full h-1.5 md:h-2 bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full bg-purple-500" style="width: 18%"></div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 md:mt-6 grid grid-cols-2 gap-3 md:gap-4">
                    <div class="bg-gray-800/50 rounded-lg p-2 md:p-3">
                        <div class="text-xs md:text-sm text-gray-400">Total Recipients</div>
                        <div class="text-base md:text-lg lg:text-xl font-semibold text-white">2,415</div>
                    </div>
                    <div class="bg-gray-800/50 rounded-lg p-2 md:p-3">
                        <div class="text-xs md:text-sm text-gray-400">Unsubscribed</div>
                        <div class="text-base md:text-lg lg:text-xl font-semibold text-white">24</div>
                    </div>
                </div>
            </div>

            <!-- Quick Templates -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 md:p-4 lg:p-6">
                <h3 class="text-base md:text-lg lg:text-xl font-semibold text-white mb-3 md:mb-4">Quick Templates</h3>
                <div class="space-y-2 md:space-y-3">
                    <button onclick="loadTemplate('welcome')" class="w-full text-left p-2 md:p-3 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200">
                        <div class="flex items-center mb-1">
                            <div class="p-1.5 rounded-lg bg-blue-500/10 mr-2">
                                <i class="fas fa-hand-wave text-blue-400 text-xs md:text-sm"></i>
                            </div>
                            <div class="text-xs md:text-sm font-medium text-white">Welcome Message</div>
                        </div>
                        <div class="text-xs text-gray-400 ml-9">For new users joining</div>
                    </button>
                    <button onclick="loadTemplate('maintenance')" class="w-full text-left p-2 md:p-3 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200">
                        <div class="flex items-center mb-1">
                            <div class="p-1.5 rounded-lg bg-yellow-500/10 mr-2">
                                <i class="fas fa-tools text-yellow-400 text-xs md:text-sm"></i>
                            </div>
                            <div class="text-xs md:text-sm font-medium text-white">Maintenance Alert</div>
                        </div>
                        <div class="text-xs text-gray-400 ml-9">Scheduled downtime</div>
                    </button>
                    <button onclick="loadTemplate('feature')" class="w-full text-left p-2 md:p-3 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200">
                        <div class="flex items-center mb-1">
                            <div class="p-1.5 rounded-lg bg-green-500/10 mr-2">
                                <i class="fas fa-star text-green-400 text-xs md:text-sm"></i>
                            </div>
                            <div class="text-xs md:text-sm font-medium text-white">Feature Update</div>
                        </div>
                        <div class="text-xs text-gray-400 ml-9">New platform features</div>
                    </button>
                    <button onclick="loadTemplate('security')" class="w-full text-left p-2 md:p-3 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200">
                        <div class="flex items-center mb-1">
                            <div class="p-1.5 rounded-lg bg-red-500/10 mr-2">
                                <i class="fas fa-shield-alt text-red-400 text-xs md:text-sm"></i>
                            </div>
                            <div class="text-xs md:text-sm font-medium text-white">Security Notice</div>
                        </div>
                        <div class="text-xs text-gray-400 ml-9">Important updates</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals - Responsive -->
<div id="newMessageModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen p-2 md:p-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeNewMessageModal()"></div>
        <div class="relative bg-gray-900 rounded-xl border border-gray-700 w-full max-w-md md:max-w-lg mx-auto transform transition-all">
            <div class="p-3 md:p-4 lg:p-6">
                <div class="flex items-center justify-between mb-4 md:mb-6">
                    <h3 class="text-lg md:text-xl font-semibold text-white">New Broadcast</h3>
                    <button type="button" onclick="closeNewMessageModal()" class="text-gray-400 hover:text-white">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
                
                <form id="newMessageForm" class="space-y-3 md:space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Template</label>
                            <select id="templateSelect" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-xs md:text-sm">
                                <option value="">Select Template</option>
                                <option value="welcome">Welcome Message</option>
                                <option value="maintenance">Maintenance Alert</option>
                                <option value="update">Feature Update</option>
                                <option value="security">Security Notice</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Priority</label>
                            <select id="prioritySelect" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-xs md:text-sm">
                                <option value="normal">Normal</option>
                                <option value="high">High Priority</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Audience</label>
                        <div class="space-y-2">
                            <div class="grid grid-cols-1 xs:grid-cols-2 gap-2 md:gap-3">
                                <label class="flex items-center p-2 bg-gray-800/50 rounded-lg hover:bg-gray-800 cursor-pointer">
                                    <input type="checkbox" name="audience" value="all" class="mr-2 md:mr-3 rounded bg-gray-700 border-gray-600">
                                    <div>
                                        <div class="text-xs md:text-sm text-white">All Users</div>
                                        <div class="text-xs text-gray-400">2,415 recipients</div>
                                    </div>
                                </label>
                                <label class="flex items-center p-2 bg-gray-800/50 rounded-lg hover:bg-gray-800 cursor-pointer">
                                    <input type="checkbox" name="audience" value="verified" class="mr-2 md:mr-3 rounded bg-gray-700 border-gray-600">
                                    <div>
                                        <div class="text-xs md:text-sm text-white">Verified Users</div>
                                        <div class="text-xs text-gray-400">1,842 recipients</div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 md:gap-3 pt-3 md:pt-4">
                        <button type="button" onclick="closeNewMessageModal()" class="w-full sm:w-auto px-3 md:px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg transition-colors duration-200 text-xs md:text-sm">
                            Cancel
                        </button>
                        <button type="button" onclick="useTemplate()" class="w-full sm:w-auto px-3 md:px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 text-xs md:text-sm">
                            Continue
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- View Message Modal -->
<div id="viewMessageModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen p-2 md:p-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeViewModal()"></div>
        <div class="relative bg-gray-900 rounded-xl border border-gray-700 w-full max-w-lg md:max-w-2xl mx-auto transform transition-all">
            <div class="p-3 md:p-4 lg:p-6">
                <div class="flex items-center justify-between mb-4 md:mb-6">
                    <h3 class="text-lg md:text-xl font-semibold text-white">Message Details</h3>
                    <button type="button" onclick="closeViewModal()" class="text-gray-400 hover:text-white">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
                
                <div class="space-y-4 md:space-y-6">
                    <!-- Message Info -->
                    <div class="bg-gray-800/50 rounded-lg p-3 md:p-4">
                        <h4 class="text-base md:text-lg font-medium text-white mb-2 md:mb-3" id="viewSubject"></h4>
                        <div class="grid grid-cols-1 xs:grid-cols-2 gap-2 md:gap-3">
                            <div>
                                <div class="text-xs md:text-sm text-gray-400">Message ID</div>
                                <div class="text-white font-medium text-sm md:text-base" id="viewId"></div>
                            </div>
                            <div>
                                <div class="text-xs md:text-sm text-gray-400">Type</div>
                                <div class="text-white font-medium text-sm md:text-base" id="viewType"></div>
                            </div>
                            <div>
                                <div class="text-xs md:text-sm text-gray-400">Sent</div>
                                <div class="text-white font-medium text-sm md:text-base" id="viewDate"></div>
                            </div>
                            <div>
                                <div class="text-xs md:text-sm text-gray-400">Recipients</div>
                                <div class="text-white font-medium text-sm md:text-base" id="viewRecipients"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Message Content -->
                    <div class="bg-gray-800/50 rounded-lg p-3 md:p-4">
                        <h4 class="text-base md:text-lg font-medium text-white mb-2 md:mb-3">Message Content</h4>
                        <div class="prose prose-invert max-w-none">
                            <div id="viewContent" class="text-gray-300 text-sm md:text-base whitespace-pre-line"></div>
                        </div>
                    </div>
                    
                    <!-- Statistics -->
                    <div class="bg-gray-800/50 rounded-lg p-3 md:p-4">
                        <h4 class="text-base md:text-lg font-medium text-white mb-2 md:mb-3">Performance</h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
                            <div class="text-center">
                                <div class="text-lg md:text-xl lg:text-2xl font-bold text-white" id="viewDelivered">0</div>
                                <div class="text-xs md:text-sm text-gray-400">Delivered</div>
                            </div>
                            <div class="text-center">
                                <div class="text-lg md:text-xl lg:text-2xl font-bold text-green-400" id="viewOpened">0</div>
                                <div class="text-xs md:text-sm text-gray-400">Opened</div>
                            </div>
                            <div class="text-center">
                                <div class="text-lg md:text-xl lg:text-2xl font-bold text-blue-400" id="viewClicked">0</div>
                                <div class="text-xs md:text-sm text-gray-400">Clicked</div>
                            </div>
                            <div class="text-center">
                                <div class="text-lg md:text-xl lg:text-2xl font-bold text-red-400" id="viewBounced">0</div>
                                <div class="text-xs md:text-sm text-gray-400">Bounced</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row justify-end gap-2 md:gap-3 pt-3 md:pt-4">
                        <button type="button" onclick="closeViewModal()" class="w-full sm:w-auto px-3 md:px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg transition-colors duration-200 text-xs md:text-sm">
                            Close
                        </button>
                        <button type="button" onclick="resendSelectedMessage()" class="w-full sm:w-auto px-3 md:px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 text-xs md:text-sm">
                            <i class="fas fa-redo mr-1 md:mr-2"></i>
                            Resend
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // All the same JavaScript functions from the previous code...
    let currentMessageId = null;
    
    function openNewMessageModal() {
        document.getElementById('newMessageModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closeNewMessageModal() {
        document.getElementById('newMessageModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
    function closeViewModal() {
        document.getElementById('viewMessageModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
        currentMessageId = null;
    }
    
    // Text formatting functions
    function formatText(type) {
        const textarea = document.getElementById('messageContent');
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selectedText = textarea.value.substring(start, end);
        
        let formattedText = '';
        switch(type) {
            case 'bold':
                formattedText = `**${selectedText}**`;
                break;
            case 'italic':
                formattedText = `*${selectedText}*`;
                break;
            case 'list':
                formattedText = `• ${selectedText}`;
                break;
        }
        
        textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
        textarea.focus();
        textarea.setSelectionRange(start + formattedText.length, start + formattedText.length);
    }
    
    function insertLink() {
        const textarea = document.getElementById('messageContent');
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selectedText = textarea.value.substring(start, end);
        const url = prompt('Enter URL:', 'https://');
        
        if (url) {
            const linkText = selectedText || 'link';
            const formattedText = `[${linkText}](${url})`;
            textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
            textarea.focus();
            textarea.setSelectionRange(start + formattedText.length, start + formattedText.length);
        }
    }
    
    let templates = [];
    let isEditingTemplate = false;

    // Load initial data
    document.addEventListener('DOMContentLoaded', function() {
        fetchTemplates();
        fetchAudienceCounts();
    });

    async function fetchTemplates() {
        try {
            const response = await fetch('/admin/broadcast/templates');
            const data = await response.json();
            if (data.success) {
                templates = data.templates;
                const select = document.getElementById('templateSelect');
                select.innerHTML = '<option value="">Select a template...</option>';
                templates.forEach(t => {
                    const opt = document.createElement('option');
                    opt.value = t.id;
                    opt.textContent = t.name;
                    select.appendChild(opt);
                });
            }
        } catch (e) { console.error('Error fetching templates:', e); }
    }

    async function fetchAudienceCounts() {
        try {
            const response = await fetch('/admin/broadcast/audience-counts');
            const data = await response.json();
            document.getElementById('count-all').textContent = `${data.all.toLocaleString()} recipients`;
            document.getElementById('count-verified').textContent = `${data.verified.toLocaleString()} recipients`;
            document.getElementById('count-unverified').textContent = `${data.unverified.toLocaleString()} recipients`;
            document.getElementById('count-admins').textContent = `${data.admins.toLocaleString()} recipients`;
        } catch (e) { console.error('Error fetching audience counts:', e); }
    }

    function applyTemplate() {
        const id = document.getElementById('templateSelect').value;
        const editBtn = document.getElementById('editTemplateBtn');
        
        if (!id) {
            editBtn.classList.add('hidden');
            return;
        }

        const template = templates.find(t => t.id == id);
        if (template) {
            document.getElementById('messageSubject').value = template.subject;
            document.getElementById('messageContent').value = template.content;
            document.getElementById('messageType').value = template.type;
            editBtn.classList.remove('hidden');
        }
    }

    async function saveAsTemplate() {
        const name = prompt("Enter a name for this template:");
        if (!name) return;

        const payload = {
            name: name,
            subject: document.getElementById('messageSubject').value,
            content: document.getElementById('messageContent').value,
            type: document.getElementById('messageType').value,
        };

        try {
            const response = await fetch('/admin/broadcast/templates', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            });
            const data = await response.json();
            if (data.success) {
                alert('Template saved successfully!');
                await fetchTemplates();
                document.getElementById('templateSelect').value = data.template.id;
                applyTemplate();
            }
        } catch (e) { alert('Error saving template'); }
    }

    async function editTemplate() {
        const id = document.getElementById('templateSelect').value;
        const template = templates.find(t => t.id == id);
        if (!template) return;

        if (!confirm(`Save changes to template "${template.name}"?`)) return;

        const payload = {
            name: template.name,
            subject: document.getElementById('messageSubject').value,
            content: document.getElementById('messageContent').value,
            type: document.getElementById('messageType').value,
        };

        try {
            const response = await fetch(`/admin/broadcast/templates/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            });
            const data = await response.json();
            if (data.success) {
                alert('Template updated!');
                await fetchTemplates();
            }
        } catch (e) { alert('Error updating template'); }
    }

    // Message actions
    async function sendMessage() {
        const subject = document.getElementById('messageSubject').value;
        const content = document.getElementById('messageContent').value;
        const type = document.getElementById('messageType').value;
        const recipients = document.querySelector('input[name="recipients"]:checked').value;
        const scheduleTime = document.getElementById('scheduleTime').value;
        const pushNotification = document.getElementById('pushNotification').checked;
        
        if (!subject.trim()) {
            alert('Please enter a subject');
            return;
        }
        
        if (!content.trim()) {
            alert('Please enter message content');
            return;
        }
        
        const sendBtn = document.querySelector('#messageForm button[onclick="sendMessage()"]');
        const originalText = sendBtn.innerHTML;
        sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
        sendBtn.disabled = true;
        
        try {
            const response = await fetch('/admin/broadcast', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    subject,
                    content,
                    type,
                    recipients,
                    schedule_time: scheduleTime,
                    push_notification: pushNotification
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert(result.message);
                location.reload(); // Simple reload to update table and stats
            } else {
                alert('Error: ' + (result.message || 'Unknown error'));
            }
        } catch (error) {
            console.error('Error sending message:', error);
            alert('An error occurred while sending the message');
        } finally {
            sendBtn.innerHTML = originalText;
            sendBtn.disabled = false;
        }
    }
    
    function saveAsDraft() {
        alert('Save as draft functionality will be implemented soon.');
    }
    
    async function viewMessage(id) {
        currentMessageId = id;
        try {
            const response = await fetch(`/admin/broadcast/${id}`);
            const result = await response.json();
            
            if (result.success) {
                const broadcast = result.broadcast;
                document.getElementById('viewSubject').textContent = broadcast.subject;
                document.getElementById('viewId').textContent = 'MSG-' + String(broadcast.id).padStart(3, '0');
                document.getElementById('viewType').textContent = broadcast.type.charAt(0).toUpperCase() + broadcast.type.slice(1);
                document.getElementById('viewDate').textContent = new Date(broadcast.created_at).toLocaleDateString();
                document.getElementById('viewRecipients').textContent = broadcast.recipients_type.charAt(0).toUpperCase() + broadcast.recipients_type.slice(1);
                document.getElementById('viewContent').textContent = broadcast.content;
                document.getElementById('viewDelivered').textContent = (broadcast.delivered_count || 0).toLocaleString();
                document.getElementById('viewOpened').textContent = (broadcast.opened_count || 0).toLocaleString();
                document.getElementById('viewClicked').textContent = (broadcast.clicked_count || 0).toLocaleString();
                document.getElementById('viewBounced').textContent = (broadcast.bounced_count || 0).toLocaleString();
                
                document.getElementById('viewMessageModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        } catch (error) {
            console.error('Error fetching message:', error);
            alert('Error loading message details');
        }
    }
    
    async function resendMessage(id) {
        if (!confirm('Are you sure you want to resend this message?')) return;
        
        try {
            const response = await fetch(`/admin/broadcast/${id}/resend`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const result = await response.json();
            if (result.success) {
                alert(result.message);
                location.reload();
            }
        } catch (error) {
            console.error('Error resending message:', error);
            alert('Error resending message');
        }
    }
    
    async function deleteMessage(id) {
        if (!confirm('Are you sure you want to delete this message?')) return;
        
        try {
            const response = await fetch(`/admin/broadcast/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const result = await response.json();
            if (result.success) {
                location.reload();
            }
        } catch (error) {
            console.error('Error deleting message:', error);
            alert('Error deleting message');
        }
    }
    
    function resendSelectedMessage() {
        if (currentMessageId) {
            resendMessage(currentMessageId);
            closeViewModal();
        }
    }
    
    function filterMessages() {
        const filterType = document.getElementById('filterType').value;
        const currentUrl = new URL(window.location.href);
        if (filterType) {
            currentUrl.searchParams.set('type', filterType);
        } else {
            currentUrl.searchParams.delete('type');
        }
        window.location.href = currentUrl.toString();
    }
    
    function prevPage() {
        alert('Loading previous page...');
    }
    
    function nextPage() {
        alert('Loading next page...');
    }
    
    function goToPage(page) {
        alert(`Loading page ${page}...`);
    }
    
    // Close modals when clicking outside
    document.getElementById('newMessageModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeNewMessageModal();
        }
    });
    
    document.getElementById('viewMessageModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeViewModal();
        }
    });
    
    // Close modals with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeNewMessageModal();
            closeViewModal();
        }
    });
    
    // Recipient type selection
    document.querySelectorAll('input[name="recipients"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const teamSelect = document.getElementById('teamSelect');
            if (this.value === 'team') {
                teamSelect.classList.remove('hidden');
            } else {
                teamSelect.classList.add('hidden');
            }
        });
    });
    
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        tomorrow.setHours(9, 0, 0, 0);
        document.getElementById('scheduleTime').value = tomorrow.toISOString().slice(0, 16);
    });
</script>
@endpush

<!-- Responsive CSS -->
<style>
    /* Extra small devices (phones, less than 576px) */
    @media (max-width: 575.98px) {
        .xs\\:grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }
        .xs\\:flex-row {
            flex-direction: row !important;
        }
        .xs\\:w-auto {
            width: auto !important;
        }
        .xs\\:inline {
            display: inline !important;
        }
        .xs\\:hidden {
            display: none !important;
        }
    }
    
    /* Custom breakpoint for very small phones */
    @media (max-width: 400px) {
        .text-\\[10px\\] {
            font-size: 10px !important;
        }
        .p-1 {
            padding: 0.25rem !important;
        }
    }
    
    /* Touch-friendly elements */
    @media (hover: none) and (pointer: coarse) {
        button, 
        input[type="button"], 
        input[type="submit"], 
        select {
            min-height: 44px;
            min-width: 44px;
        }
        
        .touch\\:text-base {
            font-size: 16px !important;
        }
    }
    
    /* Prevent text zoom on mobile */
    @media (max-width: 768px) {
        input, 
        select, 
        textarea {
            font-size: 16px !important;
        }
    }
    
    /* Smooth scrolling for tables */
    .table-container {
        -webkit-overflow-scrolling: touch;
    }
    
    /* Better table display on mobile */
    @media (max-width: 640px) {
        .mobile-card {
            display: block;
        }
        .desktop-table {
            display: none;
        }
    }
    
    @media (min-width: 641px) {
        .mobile-card {
            display: none;
        }
        .desktop-table {
            display: table;
        }
    }
</style>
@endsection
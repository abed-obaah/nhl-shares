<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NHL IceShares</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('images/NHLIceSharesIcon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/NHLIceSharesIcon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/NHLIceSharesIcon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/NHLIceSharesIcon.png') }}">
    <link rel="manifest" href="/site.webmanifest">
     <meta name="csrf-token" content="{{ csrf_token() }}"> 
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root{
            --nhl-black:#0b0b0b;
            --ice:#A0A8B0;
            --ripple:#0A7CF5;
            --aqua:#4AC8E8;
        }
        .glass { background: rgba(255,255,255,0.04); backdrop-filter: blur(6px); }
        .card { box-shadow: 0 6px 30px rgba(2,6,23,0.5); }
        .ice-text { color: var(--ice); }
        
        /* Active state styles */
        .active-nav-item {
            background-color: #14213D;
            color: white !important;
        }
        .active-nav-icon {
            color: #FCA311 !important;
        }
        
        /* Admin specific */
        .admin-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        /* Notifications Dropdown */
        .notification-dropdown {
            background: rgba(15, 15, 15, 0.95);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            width: 320px;
            max-height: 480px;
            overflow-y: auto;
        }
        .notification-item {
            transition: all 0.2s ease;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .notification-item:hover {
            background: rgba(255, 255, 255, 0.05);
        }
    </style>
</head>

<body class="bg-[#000000]">
    <div class="min-h-screen flex">
        <!-- Static sidebar for desktop -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col">
            <div class="flex grow flex-col gap-y-5 overflow-y-auto border-r border-gray-600 bg-[#000000] px-6 py-4">
                <!-- Logo with Admin Badge -->
                <div class="flex h-16 shrink-0 items-center">
                    <div class="relative">
                        <img src="{{ asset('images/NHLIceSharesIcon.png') }}" alt="NHL IceShares" class="h-10 w-auto">
                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-purple-500 rounded-full border-2 border-black"></div>
                    </div>
                    <div class="ml-2">
                        <span class="text-xl font-bold text-white">NHL IceShares</span>
                        <div class="text-xs text-purple-400 font-medium mt-0.5">Admin Panel</div>
                    </div>
                </div>
                
                <!-- Admin Navigation -->
                <nav class="flex flex-1 flex-col">
                    <ul role="list" class="flex flex-1 flex-col gap-y-7">
                        <li>
                            <ul role="list" class="-mx-2 space-y-1">
                                <!-- Dashboard -->
                                <li>
                                    <a href="{{ route('admin.dashboard') }}" 
                                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                                              {{ request()->routeIs('admin.dashboard') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                                        <i class="fas fa-chart-line w-6 h-6 flex-shrink-0 {{ request()->routeIs('admin.dashboard') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                        Dashboard
                                    </a>
                                </li>
                                
                                <!-- Users -->
                                <li>
                                    <a href="{{ route('admin.users.index') }}" 
                                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                                              {{ request()->routeIs('admin.users.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                                        <i class="fas fa-users w-6 h-6 flex-shrink-0 {{ request()->routeIs('admin.users.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                        Users
                                    </a>
                                </li>
                                
                                <!-- Shares Inventory -->
                                <li>
                                    <a href="{{ route('admin.shares.index') }}" 
                                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                                              {{ request()->routeIs('admin.shares.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                                        <i class="fas fa-boxes w-6 h-6 flex-shrink-0 {{ request()->routeIs('admin.shares.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                        Shares Inventory
                                    </a>
                                </li>
                                
                                <!-- Team Management -->
                                <li>
                                    <a href="{{ route('admin.teams.index') }}" 
                                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                                              {{ request()->routeIs('admin.teams.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                                        <i class="fas fa-hockey-puck w-6 h-6 flex-shrink-0 {{ request()->routeIs('admin.teams.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                        Team Management
                                    </a>
                                </li>
                                
                                <!-- Wallet Operations -->
                                <li>
                                    <a href="{{ route('admin.wallet.index') }}" 
                                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                                              {{ request()->routeIs('admin.wallet.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                                        <i class="fas fa-wallet w-6 h-6 flex-shrink-0 {{ request()->routeIs('admin.wallet.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                        Wallet Operations
                                    </a>
                                </li>
                                
                                <!-- Approvals Center -->
                                <li>
                                    <a href="{{ route('admin.approvals.index') }}" 
                                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                                              {{ request()->routeIs('admin.approvals.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                                        <i class="fas fa-check-circle w-6 h-6 flex-shrink-0 {{ request()->routeIs('admin.approvals.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                        Approvals Center
                                    </a>
                                </li>
                                
                                <!-- System Reports -->
                                <li>
                                    <a href="{{ route('admin.reports.index') }}" 
                                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                                              {{ request()->routeIs('admin.reports.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                                        <i class="fas fa-chart-bar w-6 h-6 flex-shrink-0 {{ request()->routeIs('admin.reports.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                        System Reports
                                    </a>
                                </li>
                                
                                <!-- Broadcast Messaging -->
                                <li>
                                    <a href="{{ route('admin.broadcast.index') }}" 
                                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                                              {{ request()->routeIs('admin.broadcast.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                                        <i class="fas fa-bullhorn w-6 h-6 flex-shrink-0 {{ request()->routeIs('admin.broadcast.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                        Broadcast Messaging
                                    </a>
                                </li>
                                
                                <!-- Admin Settings -->
                                <li>
                                    <a href="{{ route('admin.settings.index') }}" 
                                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                                              {{ request()->routeIs('admin.settings.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                                        <i class="fas fa-cogs w-6 h-6 flex-shrink-0 {{ request()->routeIs('admin.settings.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                        Admin Settings
                                    </a>
                                </li>
                                
                                <!-- Back to User Dashboard -->
                               
                                
                                <!-- Back to Home -->
                                <li>
                                    <a href="{{ url('/') }}" 
                                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200 text-gray-400 hover:bg-[#14213D] hover:text-white">
                                        <i class="fas fa-home w-6 h-6 flex-shrink-0 text-gray-400 group-hover:text-white"></i>
                                        Back to Home
                                    </a>
                                </li>
                            </ul>
                        </li>
                        
                        <!-- Admin Profile & Logout -->
                        <li class="-mx-6 mt-auto">
                            <div class="flex items-center gap-x-4 px-6 py-3">
                                @if(Auth::user()->profile_photo_url)
                                    <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="size-8 rounded-full bg-gray-800">
                                @else
                                    <div class="size-8 rounded-full admin-badge flex items-center justify-center">
                                        <span class="text-white text-sm font-semibold">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-400 truncate">Administrator</p>
                                </div>
                            </div>
                            
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-x-4 px-6 py-3 text-sm/6 font-semibold text-gray-400 hover:text-[#FCA311] hover:bg-[#14213D] transition-colors duration-200">
                                    <i class="fas fa-sign-out-alt w-6 h-6 flex-shrink-0 text-gray-400 hover:text-red-600 transition-colors duration-200"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- Main content area -->
        <div class="flex flex-1 flex-col lg:pl-72">
            <!-- Top Header -->
            <header class="sticky top-0 z-40 bg-black shadow-xs border-b border-gray-700">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="relative flex justify-between items-center h-16">
                        <!-- Mobile menu button -->
                        <div class="flex items-center lg:hidden">
                            <button type="button" class="-m-2.5 p-2.5 text-white hover:text-gray-400" onclick="toggleMobileSidebar()">
                                <span class="sr-only">Open menu</span>
                                <i class="fas fa-bars text-xl"></i>
                            </button>
                            
                            <a href="{{ route('admin.dashboard') }}" class="ml-4">
                                <div class="flex items-center">
                                    <img src="{{ asset('images/NHLIceSharesIcon.png') }}" alt="NHL IceShares" class="h-8 w-auto" />
                                    <span class="ml-2 text-lg font-bold text-white">Admin Panel</span>
                                </div>
                            </a>
                        </div>
                        
                        <!-- Search and User Info for desktop -->
                        <div class="hidden lg:flex lg:items-center lg:justify-end lg:flex-1">
                            <!-- Search -->
                            <div class="relative w-64 mr-6">
                                <input type="text" 
                                       placeholder="Search admin panel..." 
                                       class="w-full px-4 py-2 pl-10 bg-gray-900 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>
                            </div>
                            
                            <!-- Quick Stats -->
                            <div class="flex items-center space-x-4 mr-6">
                                <div class="text-center">
                                    <div class="text-lg font-bold text-white">{{ App\Models\User::count() }}</div>
                                    <div class="text-xs text-gray-400">Users</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-lg font-bold text-white">24</div>
                                    <div class="text-xs text-gray-400">Pending</div>
                                </div>
                            </div>
                            
                            <!-- Notifications -->
                            <div class="relative">
                                <button type="button" id="notificationBtnDesktop" onclick="toggleNotifications('desktop')" class="relative p-2 text-gray-400 hover:text-white transition-colors duration-200">
                                    <i class="fas fa-bell text-xl"></i>
                                    @if($notificationCount > 0)
                                        <span id="badgeDesktop" class="absolute -top-1 -right-1 inline-flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white border-2 border-black">{{ $notificationCount }}</span>
                                    @endif
                                </button>
                                
                                <!-- Dropdown Desktop -->
                                <div id="notificationDropdownDesktop" class="hidden absolute right-0 mt-3 notification-dropdown rounded-xl z-50 origin-top-right">
                                    <div class="p-4 border-b border-white/10 flex justify-between items-center">
                                        <h3 class="text-white font-bold text-sm">Notifications</h3>
                                        <button onclick="markAllRead()" class="text-xs text-blue-400 hover:text-blue-300">Mark all read</button>
                                    </div>
                                    <div class="py-1" id="notificationListDesktop">
                                        @if(isset($recentBroadcasts) && $recentBroadcasts->count() > 0)
                                            @foreach($recentBroadcasts as $broadcast)
                                                <div class="notification-item p-4 flex gap-3">
                                                    <div class="w-10 h-10 rounded-full {{ $broadcast->type == 'alert' ? 'bg-red-500/20' : ($broadcast->type == 'update' ? 'bg-purple-500/20' : 'bg-blue-500/20') }} flex items-center justify-center shrink-0">
                                                        <i class="fas {{ $broadcast->type == 'alert' ? 'fa-exclamation-triangle text-red-400' : ($broadcast->type == 'update' ? 'fa-sync text-purple-400' : 'fa-bullhorn text-blue-400') }} text-sm"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-xs text-white leading-tight font-medium">
                                                            {{ $broadcast->subject }}: 
                                                            <span class="{{ $broadcast->type == 'alert' ? 'text-red-300' : ($broadcast->type == 'update' ? 'text-purple-300' : 'text-blue-300') }}">
                                                                {{ $broadcast->recipients_type == 'all' ? 'All Users' : 'Targeted: ' . ucfirst($broadcast->recipients_type) }}
                                                            </span>
                                                        </p>
                                                        <p class="text-[10px] text-gray-500 mt-1">{{ $broadcast->created_at->diffForHumans() }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="p-8 text-center">
                                                <i class="fas fa-bell-slash text-gray-600 mb-2 text-xl"></i>
                                                <p class="text-xs text-gray-500">No new notifications</p>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Quick Access for Push Notifications -->
                                    <div class="p-3 bg-white/5 border-t border-white/10">
                                        <a href="{{ route('admin.broadcast.index') }}" class="flex items-center justify-center gap-2 p-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition-all shadow-lg shadow-blue-900/20">
                                            <i class="fas fa-paper-plane"></i>
                                            Manage Push Notifications
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Mobile header right -->
                        <div class="flex items-center lg:hidden">
                            <div class="relative mr-2">
                                <button type="button" id="notificationBtnMobile" onclick="toggleNotifications('mobile')" class="relative p-2 text-white transition-colors duration-200">
                                    <i class="fas fa-bell text-xl"></i>
                                    @if($notificationCount > 0)
                                        <span id="badgeMobile" class="absolute -top-1 -right-1 inline-flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white border-2 border-black">{{ $notificationCount }}</span>
                                    @endif
                                </button>
                                
                                <!-- Dropdown Mobile -->
                                <div id="notificationDropdownMobile" class="hidden absolute right-0 mt-3 notification-dropdown rounded-xl z-50 origin-top-right -mr-2 shadow-2xl">
                                    <div class="p-4 border-b border-white/10 flex justify-between items-center">
                                        <h3 class="text-white font-bold text-sm">Notifications</h3>
                                        <button class="text-xs text-blue-400" onclick="markAllRead()"><i class="fas fa-check-double mr-1"></i>Read</button>
                                    </div>
                                    <div class="py-1" id="notificationListMobile">
                                        @if(isset($recentBroadcasts) && $recentBroadcasts->count() > 0)
                                            @foreach($recentBroadcasts as $broadcast)
                                                <div class="notification-item p-4 flex gap-3">
                                                    <div class="w-10 h-10 rounded-full {{ $broadcast->type == 'alert' ? 'bg-red-500/20' : ($broadcast->type == 'update' ? 'bg-purple-500/20' : 'bg-blue-500/20') }} flex items-center justify-center shrink-0">
                                                        <i class="fas {{ $broadcast->type == 'alert' ? 'fa-exclamation-triangle text-red-400' : ($broadcast->type == 'update' ? 'fa-sync text-purple-400' : 'fa-bullhorn text-blue-400') }} text-sm"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-xs text-white leading-tight font-medium">{{ $broadcast->subject }}</p>
                                                        <p class="text-[10px] text-gray-500 mt-1">{{ $broadcast->recipients_type == 'all' ? 'All Users' : ucfirst($broadcast->recipients_type) }} • {{ $broadcast->created_at->diffForHumans() }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="p-6 text-center text-gray-500 text-xs">No notifications</div>
                                        @endif
                                    </div>
                                    <div class="p-3 bg-white/5 border-t border-white/10">
                                        <a href="{{ route('admin.broadcast.index') }}" class="flex items-center justify-center gap-2 p-3 rounded-lg bg-blue-600 text-white text-xs font-bold">
                                            <i class="fas fa-mobile-alt"></i>
                                            Send Push Notification
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Mobile sidebar -->
            <div id="mobileSidebar" class="fixed inset-0 z-50 lg:hidden hidden">
                <div class="fixed inset-0 bg-gray-600 bg-opacity-75" onclick="toggleMobileSidebar()"></div>
                <div class="fixed inset-y-0 left-0 flex w-full max-w-xs">
                    <div class="relative flex w-full max-w-xs flex-1 flex-col bg-[#000000] pt-5 pb-4">
                        <div class="absolute top-0 right-0 -mr-12 pt-2">
                            <button type="button" class="ml-1 flex h-10 w-10 items-center justify-center rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white" onclick="toggleMobileSidebar()">
                                <span class="sr-only">Close sidebar</span>
                                <i class="fas fa-times text-white text-xl"></i>
                            </button>
                        </div>
                        
                        <!-- Mobile sidebar content -->
                        <div class="flex flex-shrink-0 items-center px-4">
                            <img src="{{ asset('images/NHLIceSharesIcon.png') }}" alt="NHL IceShares" class="h-8 w-auto">
                            <span class="ml-2 text-lg font-bold text-white">Admin Panel</span>
                        </div>
                        
                        <!-- Admin Profile for mobile -->
                        <div class="flex items-center gap-x-4 px-4 py-4 border-b border-gray-700 mt-4">
                            @if(Auth::user()->profile_photo_url)
                                <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="size-10 rounded-full bg-gray-800">
                            @else
                                <div class="size-10 rounded-full admin-badge flex items-center justify-center">
                                    <span class="text-white text-lg font-semibold">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                            <div>
                                <div class="text-base font-medium text-white">{{ Auth::user()->name }}</div>
                                <div class="text-sm font-medium text-purple-400">Administrator</div>
                            </div>
                        </div>
                        
                        <!-- Mobile navigation -->
                        <div class="mt-5 h-0 flex-1 overflow-y-auto">
                            <nav class="px-2 space-y-1">
                                <a href="{{ route('admin.dashboard') }}" 
                                   class="{{ request()->routeIs('admin.dashboard') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}
                                          group flex items-center rounded-md px-2 py-3 text-base font-medium transition-colors duration-200">
                                    <i class="fas fa-chart-line mr-3 {{ request()->routeIs('admin.dashboard') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                    Dashboard
                                </a>
                                
                                <a href="{{ route('admin.users.index') }}" 
                                   class="{{ request()->routeIs('admin.users.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}
                                          group flex items-center rounded-md px-2 py-3 text-base font-medium transition-colors duration-200">
                                    <i class="fas fa-users mr-3 {{ request()->routeIs('admin.users.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                    Users
                                </a>
                                
                                <a href="{{ route('admin.shares.index') }}" 
                                   class="{{ request()->routeIs('admin.shares.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}
                                          group flex items-center rounded-md px-2 py-3 text-base font-medium transition-colors duration-200">
                                    <i class="fas fa-boxes mr-3 {{ request()->routeIs('admin.shares.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                    Shares Inventory
                                </a>
                                
                                <a href="{{ route('admin.wallet.index') }}" 
                                   class="{{ request()->routeIs('admin.wallet.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}
                                          group flex items-center rounded-md px-2 py-3 text-base font-medium transition-colors duration-200">
                                    <i class="fas fa-wallet mr-3 {{ request()->routeIs('admin.wallet.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                    Wallet Operations
                                </a>
                                
                                <a href="{{ route('admin.approvals.index') }}" 
                                   class="{{ request()->routeIs('admin.approvals.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}
                                          group flex items-center rounded-md px-2 py-3 text-base font-medium transition-colors duration-200">
                                    <i class="fas fa-check-circle mr-3 {{ request()->routeIs('admin.approvals.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                    Approvals Center
                                </a>
                                
                                <a href="{{ route('admin.reports.index') }}" 
                                   class="{{ request()->routeIs('admin.reports.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}
                                          group flex items-center rounded-md px-2 py-3 text-base font-medium transition-colors duration-200">
                                    <i class="fas fa-chart-bar mr-3 {{ request()->routeIs('admin.reports.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                    System Reports
                                </a>
                                
                                <a href="{{ route('admin.broadcast.index') }}" 
                                   class="{{ request()->routeIs('admin.broadcast.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}
                                          group flex items-center rounded-md px-2 py-3 text-base font-medium transition-colors duration-200">
                                    <i class="fas fa-bullhorn mr-3 {{ request()->routeIs('admin.broadcast.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                    Broadcast Messaging
                                </a>
                                
                                <a href="{{ route('admin.settings.index') }}" 
                                   class="{{ request()->routeIs('admin.settings.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}
                                          group flex items-center rounded-md px-2 py-3 text-base font-medium transition-colors duration-200">
                                    <i class="fas fa-cogs mr-3 {{ request()->routeIs('admin.settings.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}"></i>
                                    Admin Settings
                                </a>
                                
                                <div class="pt-4 mt-4 border-t border-gray-700">
                                    <a href="{{ route('dashboard') }}" 
                                       class="group flex items-center rounded-md px-2 py-3 text-base font-medium text-gray-400 hover:bg-[#14213D] hover:text-white transition-colors duration-200">
                                        <i class="fas fa-arrow-left mr-3 text-gray-400 group-hover:text-white"></i>
                                        Back to User Dashboard
                                    </a>
                                    
                                    <a href="{{ url('/') }}" 
                                       class="group flex items-center rounded-md px-2 py-3 text-base font-medium text-gray-400 hover:bg-[#14213D] hover:text-white transition-colors duration-200">
                                        <i class="fas fa-home mr-3 text-gray-400 group-hover:text-white"></i>
                                        Back to Home
                                    </a>
                                </div>
                                
                                <form method="POST" action="{{ route('logout') }}" class="w-full pt-2">
                                    @csrf
                                    <button type="submit" class="text-gray-400 hover:bg-[#14213D] hover:text-white group flex items-center rounded-md px-2 py-3 text-base font-medium transition-colors duration-200 w-full">
                                        <i class="fas fa-sign-out-alt mr-3 text-gray-400 group-hover:text-red-600"></i>
                                        Logout
                                    </button>
                                </form>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <main class="flex-1 p-4 sm:p-6">
                <!-- Flash Messages -->
                @if(session('status'))
                <div class="mb-6 p-4 rounded-lg bg-green-900/30 border border-green-700 text-green-300">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                </div>
                @endif
                
                @if(session('error'))
                <div class="mb-6 p-4 rounded-lg bg-red-900/30 border border-red-700 text-red-300">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
                @endif
                
                <!-- Page Content -->
                @yield('content')
            </main>
        </div>
    </div>

    <script>
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('mobileSidebar');
        sidebar.classList.toggle('hidden');
        document.body.classList.toggle('overflow-hidden', !sidebar.classList.contains('hidden'));
    }

    function toggleNotifications(type) {
        const desktopMenu = document.getElementById('notificationDropdownDesktop');
        const mobileMenu = document.getElementById('notificationDropdownMobile');
        
        if (type === 'desktop') {
            desktopMenu.classList.toggle('hidden');
            if (mobileMenu) mobileMenu.classList.add('hidden');
        } else {
            mobileMenu.classList.toggle('hidden');
            if (desktopMenu) desktopMenu.classList.add('hidden');
        }
    }

    function markAllRead() {
        // UI Feedback - hide badges immediately
        const badges = document.querySelectorAll('.bg-red-500');
        badges.forEach(badge => badge.classList.add('hidden'));
        
        // Persist to backend
        fetch('/admin/broadcast/mark-all-read', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        }).catch(err => console.error('Failed to mark as read:', err));

        const listDesktop = document.getElementById('notificationListDesktop');
        const listMobile = document.getElementById('notificationListMobile');
        const emptyState = `
            <div class="p-8 text-center">
                <i class="fas fa-bell-slash text-gray-600 mb-2 text-xl"></i>
                <p class="text-xs text-gray-500">No new notifications</p>
            </div>
        `;
        
        if (listDesktop) listDesktop.innerHTML = emptyState;
        if (listMobile) listMobile.innerHTML = '<div class="p-6 text-center text-gray-500 text-xs">No notifications</div>';
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Close menus when clicking outside
        document.addEventListener('click', function(e) {
            const desktopMenu = document.getElementById('notificationDropdownDesktop');
            const desktopBtn = document.getElementById('notificationBtnDesktop');
            const mobileMenu = document.getElementById('notificationDropdownMobile');
            const mobileBtn = document.getElementById('notificationBtnMobile');

            if (desktopMenu && !desktopMenu.classList.contains('hidden') && 
                !desktopMenu.contains(e.target) && !desktopBtn.contains(e.target)) {
                desktopMenu.classList.add('hidden');
            }
            
            if (mobileMenu && !mobileMenu.classList.contains('hidden') && 
                !mobileMenu.contains(e.target) && !mobileBtn.contains(e.target)) {
                mobileMenu.classList.add('hidden');
            }
        });

        // Close mobile sidebar when clicking a link
        const navLinks = document.querySelectorAll('#mobileSidebar a, #mobileSidebar button');
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                if (e.target.tagName === 'BUTTON' && e.target.type === 'submit') {
                    return; // Don't close sidebar for form submissions
                }
                if (window.innerWidth < 1024) {
                    toggleMobileSidebar();
                }
            });
        });
        
        // Close with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const sidebar = document.getElementById('mobileSidebar');
                if (!sidebar.classList.contains('hidden')) {
                    toggleMobileSidebar();
                }
                document.getElementById('notificationDropdownDesktop').classList.add('hidden');
                document.getElementById('notificationDropdownMobile').classList.add('hidden');
            }
        });
    });
</script>
    @stack('scripts')
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - NHL IceShares</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('images/NHLIceSharesIcon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/NHLIceSharesIcon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/NHLIceSharesIcon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/NHLIceSharesIcon.png') }}">
    <link rel="manifest" href="/site.webmanifest">
    
    <!-- Tailwind Elements -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Add Lucide Icons CDN for the component -->
    <script src="https://unpkg.com/lucide@latest"></script>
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
    </style>
</head>

<body class="bg-[#000000]">
    <div class="min-h-screen flex">
        <!-- Static sidebar for desktop -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col">
            <div class="flex grow flex-col gap-y-5 overflow-y-auto border-r border-gray-600 bg-[#000000] px-6 py-4 ">
                <!-- Logo -->
                <div class="flex h-16 shrink-0 items-center">
                    <img src="{{ asset('images/NHLIceSharesIcon.png') }}" alt="NHL IceShares" class="h-10 w-auto">
                    <span class="ml-2 text-xl font-bold text-white">NHL IceShares</span>
                </div>
                
                <!-- Navigation -->
              <nav class="flex flex-1 flex-col">
    <ul role="list" class="flex flex-1 flex-col gap-y-7">
        <li>
            <ul role="list" class="-mx-2 space-y-1">
                <li>
                    <a href="{{ route('dashboard') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                              {{ request()->routeIs('dashboard') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                             class="size-6 shrink-0 transition-colors duration-200
                                    {{ request()->routeIs('dashboard') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}">
                            <path d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Dashboard
                    </a>
                </li>
                
                <!-- Portfolio -->
                <li>
                    <a href="{{ route('portfolio.index') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                              {{ request()->routeIs('portfolio.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                             class="size-6 shrink-0 transition-colors duration-200
                                    {{ request()->routeIs('portfolio.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}">
                            <path d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Portfolio
                    </a>
                </li>
                
                <!-- Marketplace (Buy Shares) -->
                <li>
                    <a href="{{ route('marketplace.index') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                              {{ request()->routeIs('marketplace.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                             class="size-6 shrink-0 transition-colors duration-200
                                    {{ request()->routeIs('marketplace.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}">
                            <path d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Marketplace (Buy Shares)
                    </a>
                </li>
                
                <!-- Sell Shares -->
                <li>
                    <a href="{{ route('sell-shares.index') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                              {{ request()->routeIs('sell-shares.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                             class="size-6 shrink-0 transition-colors duration-200
                                    {{ request()->routeIs('sell-shares.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}">
                            <path d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Sell Shares
                    </a>
                </li>
                
                <!-- Value Tracker -->
                <li>
                    <a href="{{ route('value-tracker.index') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                              {{ request()->routeIs('value-tracker.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                             class="size-6 shrink-0 transition-colors duration-200
                                    {{ request()->routeIs('value-tracker.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}">
                            <path d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Value Tracker
                    </a>
                </li>
                
                <!-- Wallet -->
                <li>
                    <a href="{{ route('wallet.index') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                              {{ request()->routeIs('wallet.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                             class="size-6 shrink-0 transition-colors duration-200
                                    {{ request()->routeIs('wallet.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}">
                            <path d="M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v3" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Wallet
                    </a>
                </li>
                
                <!-- Transaction History -->
                <li>
                    <a href="{{ route('transactions.index') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                              {{ request()->routeIs('transactions.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                             class="size-6 shrink-0 transition-colors duration-200
                                    {{ request()->routeIs('transactions.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}">
                            <path d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Transaction History
                    </a>
                </li>
                
                <!-- Notifications -->
                <li>
                    <a href="{{ route('notifications.index') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                              {{ request()->routeIs('notifications.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                             class="size-6 shrink-0 transition-colors duration-200
                                    {{ request()->routeIs('notifications.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}">
                            <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Notifications
                    </a>
                </li>
                
                <!-- Settings -->
                <li>
                    <a href="{{ route('settings.index') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                              {{ request()->routeIs('settings.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                             class="size-6 shrink-0 transition-colors duration-200
                                    {{ request()->routeIs('settings.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}">
                            <path d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 0 1 0 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 0 1 0-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281Z" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Settings
                    </a>
                </li>
                
                <!-- Original Profile Link -->
                <li>
                    <a href="{{ route('profile.edit') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                              {{ request()->routeIs('profile.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                             class="size-6 shrink-0 transition-colors duration-200
                                    {{ request()->routeIs('profile.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}">
                            <path d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Profile
                    </a>
                </li>
                
                <!-- Admin Link (if applicable) -->
                @if(Auth::check() && Auth::user()->is_admin)
                <li>
                    <a href="{{ route('admin.dashboard') }}" 
                       class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-colors duration-200
                              {{ request()->routeIs('admin.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                             class="size-6 shrink-0 transition-colors duration-200
                                    {{ request()->routeIs('admin.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                        Admin
                    </a>
                </li>
                @endif
            </ul>
        </li>
        
        <!-- Logout Form -->
        <li class="-mx-6 mt-auto">
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="flex w-full items-center gap-x-4 px-6 py-3 text-sm/6 font-semibold text-gray-400 hover:text-[#FCA311] hover:bg-[#14213D] transition-colors duration-200">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 shrink-0 text-gray-400 hover:text-red-600 transition-colors duration-200">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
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
            <!-- Top Header with Search and User Profile -->
            <header class="sticky top-0 z-40 bg-black shadow-xs lg:overflow-y-visible">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="relative flex justify-between lg:gap-8 xl:grid xl:grid-cols-12">
                        <div class="flex md:absolute md:inset-y-0 md:left-0 lg:static xl:col-span-2">
                            <div class="flex shrink-0 items-center">
                                <!-- Mobile menu button -->
                                <button type="button" class="-m-2.5 p-2.5 text-white hover:text-gray-400 lg:hidden mr-4" onclick="toggleMobileSidebar()">
                                    <span class="sr-only">Open menu</span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                                        <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                                
                                <a href="{{ route('dashboard') }}">
                                    <div class="flex items-center">
                                        <img src="{{ asset('images/NHLIceSharesIcon.png') }}" alt="NHL IceShares" class="h-8 w-auto" />
                                        <span class="ml-2 text-lg font-bold text-white hidden md:block">NHL IceShares</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="min-w-0 flex-1 md:px-8 lg:px-0 xl:col-span-6">
                            <div class="flex items-center px-6 py-3.5 md:mx-auto md:max-w-3xl lg:mx-0 lg:max-w-none xl:px-0">
                                <div class="grid w-full grid-cols-1">
                                    <input name="search" placeholder="Search..." class="col-start-1 row-start-1 block w-full rounded-md bg-gray-900 border border-gray-700 py-1.5 pr-3 pl-10 text-white outline-1 -outline-offset-1 outline-gray-600 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-[#FCA311] sm:text-sm/6" />
                                    <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="pointer-events-none col-start-1 row-start-1 ml-3 size-5 self-center text-gray-400">
                                        <path d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" fill-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="hidden lg:flex lg:items-center lg:justify-end xl:col-span-4">
                            <!-- Notifications -->
                            <button type="button" class="relative ml-5 shrink-0 rounded-full p-1 text-gray-400 hover:text-[#FCA311] focus:outline-2 focus:outline-offset-2 focus:outline-[#FCA311]">
                                <span class="absolute -inset-1.5"></span>
                                <span class="sr-only">View notifications</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                                    <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span id="notification-badge" class="hidden absolute -top-1 -right-1 h-5 w-5 items-center justify-center rounded-full bg-red-500 text-xs font-medium text-white"></span>
                            </button>

                            <!-- Profile dropdown -->
                            <el-dropdown class="relative ml-5 shrink-0">
                                <button class="relative flex rounded-full focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FCA311]">
                                    <span class="absolute -inset-1.5"></span>
                                    <span class="sr-only">Open user menu</span>
                                    @if(Auth::user()->profile_photo_url)
                                        <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="size-8 rounded-full bg-gray-800 outline -outline-offset-1 outline-black/5" />
                                    @else
                                        <div class="size-8 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                            <span class="text-white text-sm font-semibold">
                                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                            </span>
                                        </div>
                                    @endif
                                </button>

                                <el-menu anchor="bottom end" popover class="w-48 origin-top-right rounded-md bg-gray-900 border border-gray-700 py-1 shadow-lg outline-1 outline-black/5 transition transition-discrete [--anchor-gap:--spacing(2)] data-closed:scale-95 data-closed:transform data-closed:opacity-0 data-enter:duration-100 data-enter:ease-out data-leave:duration-75 data-leave:ease-in">
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-800 hover:text-white focus:bg-gray-800 focus:outline-hidden">Your profile</a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-800 hover:text-white focus:bg-gray-800 focus:outline-hidden">Settings</a>
                                    <hr class="my-1 border-gray-700">
                                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-gray-800 hover:text-red-300 focus:bg-gray-800 focus:outline-hidden">
                                            Sign out
                                        </button>
                                    </form>
                                </el-menu>
                            </el-dropdown>
                        </div>
                        
                        <!-- Mobile header right section -->
                        <div class="flex items-center md:absolute md:inset-y-0 md:right-0 lg:hidden">
                            <!-- Notifications for mobile -->
                            <button type="button" class="relative -mx-2 inline-flex items-center justify-center rounded-md p-2 text-white hover:text-gray-400 focus:outline-2 focus:-outline-offset-1 focus:outline-[#FCA311] mr-2">
                                <span class="absolute -inset-0.5"></span>
                                <span class="sr-only">View notifications</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                                    <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span id="mobile-notification-badge" class="hidden absolute -top-1 -right-1 h-4 w-4 items-center justify-center rounded-full bg-red-500 text-xs font-medium text-white"></span>
                            </button>
                            
                            <!-- User profile for mobile -->
                            <div class="relative flex items-center">
                                @if(Auth::user()->profile_photo_url)
                                    <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="size-8 rounded-full bg-gray-800" />
                                @else
                                    <div class="size-8 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                        <span class="text-white text-sm font-semibold">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Mobile menu popover -->
            <el-popover id="mobile-menu-popover" anchor="bottom" popover aria-label="Global" class="relative w-full overflow-visible [--anchor-gap:--spacing(2)] backdrop:bg-transparent open:block lg:hidden">
                <div class="relative mx-auto max-w-3xl space-y-1 px-2 pt-2 pb-3 sm:px-4 bg-gray-900 rounded-lg">
                    <a href="{{ route('dashboard') }}" aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}" class="{{ request()->routeIs('dashboard') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }} block rounded-md px-3 py-2 text-base font-medium">Dashboard</a>
                    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }} block rounded-md px-3 py-2 text-base font-medium">Profile</a>
                    @if(Auth::check() && Auth::user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }} block rounded-md px-3 py-2 text-base font-medium">Admin</a>
                    @endif
                </div>
                <div class="relative border-t border-gray-700 pt-4 pb-3 bg-gray-900 rounded-lg">
                    <div class="mx-auto flex max-w-3xl items-center px-4 sm:px-6">
                        <div class="shrink-0">
                            @if(Auth::user()->profile_photo_url)
                                <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="size-10 rounded-full bg-gray-800" />
                            @else
                                <div class="size-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                    <span class="text-white text-lg font-semibold">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="ml-3">
                            <div class="text-base font-medium text-white">{{ Auth::user()->name }}</div>
                            <div class="text-sm font-medium text-gray-400">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    <div class="mx-auto mt-3 max-w-3xl space-y-1 px-2 sm:px-4">
                        <a href="{{ route('profile.edit') }}" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-gray-800 hover:text-white">Your profile</a>
                        <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-gray-800 hover:text-white">Settings</a>
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit" class="block w-full text-left rounded-md px-3 py-2 text-base font-medium text-red-400 hover:bg-gray-800 hover:text-red-300">
                                Sign out
                            </button>
                        </form>
                    </div>
                </div>
            </el-popover>

            <!-- Dashboard Content -->
                      <!-- Dashboard Content -->
            <main class="flex-1 p-4 sm:p-6">
                <!-- Display the component here -->
                <x-dashboard-stats />
            </main>
        </div>
    </div>

    <!-- Mobile sidebar overlay (original sidebar for mobile) -->
    <div id="mobileSidebar" class="fixed inset-0 z-50 lg:hidden hidden">
        <div class="fixed inset-0 bg-gray-600 bg-opacity-75" onclick="toggleMobileSidebar()"></div>
        <div class="fixed inset-y-0 left-0 flex w-full max-w-xs">
            <div class="relative flex w-full max-w-xs flex-1 flex-col bg-[#000000] pt-5 pb-4">
                <div class="absolute top-0 right-0 -mr-12 pt-2">
                    <button type="button" class="ml-1 flex h-10 w-10 items-center justify-center rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white" onclick="toggleMobileSidebar()">
                        <span class="sr-only">Close sidebar</span>
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <!-- Mobile sidebar content -->
                <div class="flex flex-shrink-0 items-center px-4">
                    <img src="{{ asset('images/NHLIceSharesIcon.png') }}" alt="NHL IceShares" class="h-8 w-auto">
                    <span class="ml-2 text-lg font-bold text-white">NHL IceShares</span>
                </div>
                <div class="mt-5 h-0 flex-1 overflow-y-auto">
                    <nav class="px-2 space-y-1">
                        <!-- Mobile navigation items -->
                        <a href="{{ route('dashboard') }}" 
                           class="{{ request()->routeIs('dashboard') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}
                                  group flex items-center rounded-md px-2 py-2 text-base font-medium transition-colors duration-200">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                                 class="{{ request()->routeIs('dashboard') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}
                                        mr-4 h-6 w-6 flex-shrink-0 transition-colors duration-200">
                                <path d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Dashboard
                        </a>
                        
                        <a href="{{ route('profile.edit') }}" 
                           class="{{ request()->routeIs('profile.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}
                                  group flex items-center rounded-md px-2 py-2 text-base font-medium transition-colors duration-200">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                                 class="{{ request()->routeIs('profile.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}
                                        mr-4 h-6 w-6 flex-shrink-0 transition-colors duration-200">
                                <path d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Profile
                        </a>
                        
                        @if(Auth::check() && Auth::user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" 
                           class="{{ request()->routeIs('admin.*') ? 'active-nav-item text-white' : 'text-gray-400 hover:bg-[#14213D] hover:text-white' }}
                                  group flex items-center rounded-md px-2 py-2 text-base font-medium transition-colors duration-200">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" 
                                 class="{{ request()->routeIs('admin.*') ? 'active-nav-icon' : 'text-gray-400 group-hover:text-white' }}
                                        mr-4 h-6 w-6 flex-shrink-0 transition-colors duration-200">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                            Admin
                        </a>
                        @endif
                        
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit" class="text-gray-400 hover:bg-[#14213D] hover:text-white group flex items-center rounded-md px-2 py-2 text-base font-medium transition-colors duration-200 w-full">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="text-gray-400 group-hover:text-red-600 mr-4 h-6 w-6 flex-shrink-0 transition-colors duration-200">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                </svg>
                                Logout
                            </button>
                        </form>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <script>
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('mobileSidebar');
        sidebar.classList.toggle('hidden');
        // Prevent double scrollbars when mobile menu is open
        document.body.classList.toggle('overflow-hidden', !sidebar.classList.contains('hidden'));
    }

    // Add click tracking for active state
    document.addEventListener('DOMContentLoaded', function() {
        // Close mobile sidebar when clicking a link
        const navLinks = document.querySelectorAll('nav a, .el-menu a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 1024) {
                    toggleMobileSidebar();
                }
            });
        });
        
        // Initialize popover for mobile menu
        const popoverTrigger = document.querySelector('[popovertarget="mobile-menu-popover"]');
        if (popoverTrigger) {
            popoverTrigger.addEventListener('click', function() {
                document.body.classList.toggle('overflow-hidden', this.getAttribute('aria-expanded') === 'true');
            });
        }
        
        // Initialize Lucide icons for the component
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // Fetch unread notification count
        async function updateNotificationCount() {
            try {
                const response = await fetch('{{ route('notifications.unread-count') }}');
                const data = await response.json();
                
                const badge = document.getElementById('notification-badge');
                const mobileBadge = document.getElementById('mobile-notification-badge');
                
                if (data.count > 0) {
                    if (badge) {
                        badge.textContent = data.count > 9 ? '9+' : data.count;
                        badge.classList.remove('hidden');
                        badge.classList.add('inline-flex');
                    }
                    if (mobileBadge) {
                        mobileBadge.textContent = data.count > 9 ? '9+' : data.count;
                        mobileBadge.classList.remove('hidden');
                        mobileBadge.classList.add('inline-flex');
                    }
                } else {
                    if (badge) {
                        badge.classList.add('hidden');
                        badge.classList.remove('inline-flex');
                    }
                    if (mobileBadge) {
                        mobileBadge.classList.add('hidden');
                        mobileBadge.classList.remove('inline-flex');
                    }
                }
            } catch (error) {
                console.error('Failed to fetch notification count:', error);
            }
        }

        updateNotificationCount();
        setInterval(updateNotificationCount, 60000); // Update every minute
    });
    </script>
</body>
</html>
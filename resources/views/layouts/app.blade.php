<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NHL IceShares</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('images/NHLIceSharesIcon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/NHLIceSharesIcon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/NHLIceSharesIcon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/NHLIceSharesIcon.png') }}">
    <link rel="manifest" href="/site.webmanifest">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        /* Custom theme tokens */
        :root{
            --nhl-black:#0b0b0b;
            --ice:#A0A8B0;
            --ripple:#0A7CF5;
            --aqua:#4AC8E8;
        }
        .glass { background: rgba(255,255,255,0.04); backdrop-filter: blur(6px); }
        .card { box-shadow: 0 6px 30px rgba(2,6,23,0.5); }
        .ice-text { color: var(--ice); }
    </style>
</head>


 <!-- <header class="w-full border-b border-white/6">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="rounded-md p-2 bg-gradient-to-br from-[#071421] to-[#0b1c2b] card">
                    <a href="{{ url('/') }}">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/3/3a/NHL_shield.svg" alt="NHL" class="w-8 h-8"/>
                    </a>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight">NHL IceShares</h1>
                    <p class="text-[12px] ice-text">Powered by Ripple (XRP)</p>
                </div>
            </div>

            <nav class="hidden md:flex items-center gap-4">
                <a href="#how" class="text-sm hover:text-white/90">How it works</a>
                <a href="#categories" class="text-sm hover:text-white/90">Categories</a>
                <a href="#buy" class="text-sm hover:text-white/90">Marketplace</a>
                <div>
                    @auth
                        <span>Welcome, {{ Auth::user()->name }}</span>
                        <button onclick="logout()" class="ml-4 bg-red-500 hover:bg-red-700 px-4 py-2 rounded">Logout</button>
                    @else
                        <a href="{{ route('login') }}" class="bg-green-500 hover:bg-green-700 px-4 py-2 rounded">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-500 hover:bg-blue-700 px-4 py-2 rounded ml-2">Register</a>
                    @endauth
                </div>
            </nav>

            <div class="flex items-center gap-3">
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="p-2 rounded-md bg-white/5">☰</button>
                </div>
            </div>
        </div>
    </header> -->

<body class="bg-[#000000]">
    <header class="sticky top-0 z-50 bg-[#000000] shadow-sm">
        <nav aria-label="Global" class="flex items-center justify-between p-6 lg:px-8">
            <div class="flex lg:flex-1">
              
                 <a href="{{ url('/') }}" class="-m-1.5 p-1.5">
                       <img 
                        src="{{ asset('images/NHLIceSharesLogo.png') }}" 
                        alt="NHL IceShares" 
                        class="w-[16rem] h-16 mx-6"
                    />
                    </a>
            </div>
            <div class="flex lg:hidden">
                <button type="button" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-700" onclick="toggleMobileMenu()">
                    <span class="sr-only">Open main menu</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                        <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
           <div class="hidden lg:flex lg:gap-x-12 rounded-full border p-4 border-[#28292e] bg-[#28292e]">
    <a href="#" class="flex items-center gap-2 text-sm/6 font-semibold text-[#4a4a4d] hover:text-[#e0e0e0] active:text-[#ffffff] transition-colors duration-200 group">
        <svg class="w-4 h-4 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
        </svg>
        How it works
    </a>
    <a href="#" class="flex items-center gap-2 text-sm/6 font-semibold text-[#4a4a4d] hover:text-[#e0e0e0] active:text-[#ffffff] transition-colors duration-200 group">
        <svg class="w-4 h-4 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
        </svg>
        Categories
    </a>
    <a href="#" class="flex items-center gap-2 text-sm/6 font-semibold text-[#4a4a4d] hover:text-[#e0e0e0] active:text-[#ffffff] transition-colors duration-200 group">
        <svg class="w-4 h-4 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        Marketplace
    </a>
    <a href="#" class="flex items-center gap-2 text-sm/6 font-semibold text-[#4a4a4d] hover:text-[#e0e0e0] active:text-[#ffffff] transition-colors duration-200 group">
        <svg class="w-4 h-4 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
        </svg>
        Products
    </a>
</div>
            <div class="hidden lg:flex lg:flex-1 lg:justify-end">
                <!-- <a href="#" class="text-sm/6 font-semibold text-gray-900">Log in <span aria-hidden="true">&rarr;</span></a> -->
                <div>
    @auth
        <span class="text-white">Welcome, {{ Auth::user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" class="inline ml-4">
            @csrf
            <button type="submit" class="text-sm/6 bg-red-500 hover:bg-red-700 px-4 py-2 rounded text-white transition-colors duration-200">
                Logout
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="text-sm/6 border border-[#FCA311] text-[#FCA311] hover:bg-[#FCA311] hover:text-white px-6 py-2 rounded-full transition-colors duration-200">
            Login
        </a>
        <a href="{{ route('register') }}" class="text-sm/6 bg-[#FCA311] hover:bg-[#e59400] text-white px-6 py-2 rounded-full transition-colors duration-200 ml-2">
            Register
        </a>
    @endauth
</div>
            </div>
        </nav>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="lg:hidden hidden fixed inset-0 z-50">
            <div class="fixed inset-0 bg-black bg-opacity-25" onclick="toggleMobileMenu()"></div>
            <div class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-white p-6 sm:max-w-sm sm:ring-1 sm:ring-gray-900/10">
                <div class="flex items-center justify-between">
                    <a href="#" class="-m-1.5 p-1.5">
                        <span class="sr-only">Your Company</span>
                        <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=600" alt="" class="h-8 w-auto" />
                    </a>
                    <button type="button" class="-m-2.5 rounded-md p-2.5 text-gray-700" onclick="toggleMobileMenu()">
                        <span class="sr-only">Close menu</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <div class="mt-6 flow-root">
                    <div class="-my-6 divide-y divide-gray-500/10">
                        <div class="space-y-2 py-6">
                            <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-gray-900 hover:bg-gray-50">Product</a>
                            <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-gray-900 hover:bg-gray-50">Features</a>
                            <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-gray-900 hover:bg-gray-50">Marketplace</a>
                            <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-gray-900 hover:bg-gray-50">Company</a>
                        </div>
                        <div class="py-6">
                            <a href="#" class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-gray-900 hover:bg-gray-50">Log in</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

      <main class="container mx-auto p-4">
        @yield('content')
    </main>

    <script>
        async function logout() {
            try {
                const response = await fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + localStorage.getItem('token'),
                        'Content-Type': 'application/json',
                    }
                });

                if (response.ok) {
                    localStorage.removeItem('token');
                    window.location.href = '/';
                }
            } catch (error) {
                console.error('Logout failed:', error);
            }
        }
    </script>
    @include('components.toast')
    @include('components.footer')
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Mode - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #030712;
        }
        
        .glow-text {
            text-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4 overflow-hidden">
    <!-- Animated Background -->
    <div class="fixed inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-tr from-blue-900/20 via-transparent to-purple-900/20"></div>
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-purple-600/10 rounded-full blur-[120px] animate-pulse" style="animation-delay: 2s"></div>
    </div>

    <div class="relative z-10 max-w-2xl w-full text-center">
        <!-- Icon -->
        <div class="mb-8 inline-block">
            <div class="relative">
                <div class="absolute inset-0 bg-blue-500 rounded-full blur-2xl opacity-20 animate-pulse"></div>
                <div class="relative bg-gray-900 border border-blue-500/30 w-24 h-24 rounded-3xl flex items-center justify-center transform rotate-12 hover:rotate-0 transition-transform duration-500 shadow-2xl">
                    <i class="fas fa-tools text-blue-500 text-4xl transform -rotate-12 transition-transform duration-500"></i>
                </div>
            </div>
        </div>

        <h1 class="text-4xl md:text-6xl font-black text-white mb-6 tracking-tight glow-text" style="font-family: 'Orbitron', sans-serif;">
            UNDER <span class="text-blue-500">MAINTENANCE</span>
        </h1>

        <div class="bg-gray-900/50 backdrop-blur-xl border border-white/10 rounded-3xl p-6 md:p-10 shadow-2xl">
            <p class="text-lg md:text-xl text-gray-300 leading-relaxed mb-8">
                {{ $exception->getMessage() ?: 'We\'re currently performing some scheduled updates to improve your experience. We\'ll be back online shortly!' }}
            </p>

            <div class="flex flex-col md:flex-row items-center justify-center gap-6">
                <div class="flex items-center text-blue-400 font-medium">
                    <div class="w-2 h-2 bg-blue-500 rounded-full mr-2 animate-ping"></div>
                    Status: System Refreshing
                </div>
            </div>
        </div>

        <!-- Footer Info -->
        <p class="mt-12 text-gray-500 text-sm">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </p>
    </div>
</body>
</html>

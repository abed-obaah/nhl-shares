<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex p-4 rounded-2xl bg-blue-500/10 text-blue-500 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Two-Factor Authentication</h1>
            <p class="text-gray-400">Enter the code from your authenticator app</p>
        </div>

        <div class="rounded-2xl bg-gray-900 border border-gray-800 p-8">
            <form id="challengeForm" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Authentication Code</label>
                    <input 
                        type="text" 
                        id="code" 
                        name="code"
                        maxlength="8" 
                        autocomplete="one-time-code"
                        class="w-full h-14 text-center text-2xl font-mono rounded-lg bg-gray-800 border border-gray-700 text-white px-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        placeholder="000000"
                        autofocus
                    />
                    <p class="text-xs text-gray-500 mt-2">Enter your 6-digit code or 8-character recovery code</p>
                </div>

                <div id="error" class="hidden p-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 text-sm"></div>

                <button 
                    type="submit" 
                    id="submitBtn"
                    class="w-full h-12 bg-blue-600 hover:bg-blue-500 text-white font-medium rounded-lg transition-all flex items-center justify-center"
                >
                    Verify & Continue
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-gray-800">
                <a href="{{ route('login') }}" class="text-sm text-gray-400 hover:text-white transition-colors flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 19-7-7 7-7"></path>
                        <path d="M19 12H5"></path>
                    </svg>
                    Back to Login
                </a>
            </div>
        </div>

        <div class="mt-6 text-center">
            <p class="text-xs text-gray-500">
                Lost your device? Contact support for account recovery.
            </p>
        </div>
    </div>

    <script>
        const form = document.getElementById('challengeForm');
        const codeInput = document.getElementById('code');
        const submitBtn = document.getElementById('submitBtn');
        const errorDiv = document.getElementById('error');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const code = codeInput.value.trim();
            
            if (!code || (code.length !== 6 && code.length !== 8)) {
                showError('Please enter a valid 6-digit code or 8-character recovery code');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="animate-spin mr-2">⏳</span> Verifying...';
            errorDiv.classList.add('hidden');

            try {
                const response = await fetch('{{ route('two-factor.verify-challenge') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ code })
                });

                const data = await response.json();

                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    showError(data.message || 'Invalid code. Please try again.');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Verify & Continue';
                    codeInput.value = '';
                    codeInput.focus();
                }
            } catch (error) {
                showError('Verification failed. Please try again.');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Verify & Continue';
            }
        });

        function showError(message) {
            errorDiv.textContent = message;
            errorDiv.classList.remove('hidden');
        }

        // Auto-submit when 6 digits are entered
        codeInput.addEventListener('input', (e) => {
            const value = e.target.value.replace(/[^0-9A-Z]/gi, '').toUpperCase();
            e.target.value = value;
            
            if (value.length === 6) {
                form.dispatchEvent(new Event('submit'));
            }
        });
    </script>
</body>
</html>

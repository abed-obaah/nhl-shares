@extends('layouts.dashboard')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white">Two-Factor Authentication</h1>
        <p class="text-gray-400 mt-2">Add an extra layer of security to your account</p>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-400">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400">
        {{ session('error') }}
    </div>
    @endif

    <!-- Current Status -->
    <div class="rounded-[2rem] bg-[#0A0A0A] border border-white/5 p-8 mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                @if($hasTwoFactor)
                <div class="p-4 rounded-2xl bg-green-500/10 text-green-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                        <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">2FA is Enabled</h2>
                    <p class="text-gray-400 text-sm">Your account is protected with {{ ucfirst($twoFactorType) }}</p>
                </div>
                @else
                <div class="p-4 rounded-2xl bg-red-500/10 text-red-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                        <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                        <path d="M12 8v4"></path>
                        <path d="M12 16h.01"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">2FA is Not Enabled</h2>
                    <p class="text-gray-400 text-sm">Enable 2FA to secure your account</p>
                </div>
                @endif
            </div>

            @if($hasTwoFactor)
            <form method="POST" action="{{ route('two-factor.disable') }}" onsubmit="return confirm('Are you sure you want to disable 2FA? This will make your account less secure.')">
                @csrf
                <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-500 text-white font-medium rounded-xl transition-all">
                    Disable 2FA
                </button>
            </form>
            @endif
        </div>
    </div>

    @if(!$hasTwoFactor)
    <!-- 2FA Options -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- OTP / Authenticator App -->
        <div class="rounded-[2rem] bg-[#0A0A0A] border border-white/5 p-8 hover:border-white/10 transition-colors">
            <div class="p-4 rounded-2xl bg-blue-500/10 text-blue-500 w-fit mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                    <rect width="7" height="7" x="3" y="3" rx="1"></rect>
                    <rect width="7" height="7" x="14" y="3" rx="1"></rect>
                    <rect width="7" height="7" x="14" y="14" rx="1"></rect>
                    <rect width="7" height="7" x="3" y="14" rx="1"></rect>
                </svg>
            </div>
            
            <h3 class="text-xl font-bold text-white mb-2">Authenticator App</h3>
            <p class="text-gray-400 text-sm mb-6">Use Google Authenticator, Authy, or similar apps to generate time-based codes.</p>
            
            <button onclick="startOtpSetup()" class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white font-medium rounded-xl transition-all">
                Set Up Authenticator
            </button>
        </div>

        <!-- Passkeys / WebAuthn -->
        <div class="rounded-[2rem] bg-[#0A0A0A] border border-white/5 p-8 hover:border-white/10 transition-colors opacity-50">
            <div class="p-4 rounded-2xl bg-purple-500/10 text-purple-500 w-fit mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8">
                    <path d="M2.586 17.414A2 2 0 0 0 2 18.828V21a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h1a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h.172a2 2 0 0 0 1.414-.586l.814-.814a6.5 6.5 0 1 0-4-4z"></path>
                    <circle cx="16.5" cy="7.5" r=".5" fill="currentColor"></circle>
                </svg>
            </div>
            
            <h3 class="text-xl font-bold text-white mb-2">Passkeys <span class="text-xs text-gray-500">(Coming Soon)</span></h3>
            <p class="text-gray-400 text-sm mb-6">Use your device's biometrics (Face ID, Touch ID, Windows Hello) for passwordless authentication.</p>
            
            <button disabled class="w-full px-6 py-3 bg-gray-700 text-gray-500 font-medium rounded-xl cursor-not-allowed">
                Coming Soon
            </button>
        </div>
    </div>
    @endif

    <!-- Info Section -->
    <div class="mt-6 rounded-[2rem] bg-blue-500/5 border border-blue-500/10 p-6">
        <div class="flex gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M12 16v-4"></path>
                <path d="M12 8h.01"></path>
            </svg>
            <div class="text-sm text-gray-300">
                <p class="font-medium text-white mb-1">What is Two-Factor Authentication?</p>
                <p>2FA adds an extra layer of security by requiring a second form of verification in addition to your password. Even if someone knows your password, they won't be able to access your account without the second factor.</p>
            </div>
        </div>
    </div>
</div>

<!-- OTP Setup Modal -->
<div id="otpSetupModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 backdrop-blur-sm">
    <div class="bg-gray-900 border border-gray-800 rounded-2xl w-full max-w-md p-6 shadow-2xl relative">
        <button onclick="closeOtpModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
        
        <!-- Step 1: QR Code -->
        <div id="otpStep1" class="text-center">
            <h3 class="text-xl font-bold text-white mb-2">Scan QR Code</h3>
            <p class="text-gray-400 text-sm mb-6">Scan this QR code with your authenticator app</p>
            
            <div id="qrCodeContainer" class="bg-white p-4 rounded-xl inline-block mb-4">
                <!-- QR code will be inserted here -->
            </div>
            
            <div class="bg-gray-800 rounded-lg p-3 mb-6">
                <p class="text-xs text-gray-400 mb-1">Or enter this code manually:</p>
                <p id="secretKey" class="text-white font-mono text-sm select-all"></p>
            </div>
            
            <button onclick="showVerifyStep()" class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white font-medium rounded-xl transition-all">
                Next: Verify Code
            </button>
        </div>
        
        <!-- Step 2: Verify -->
        <div id="otpStep2" class="hidden">
            <h3 class="text-xl font-bold text-white mb-2">Verify Code</h3>
            <p class="text-gray-400 text-sm mb-6">Enter the 6-digit code from your authenticator app</p>
            
            <input type="text" id="verifyCode" maxlength="6" pattern="[0-9]{6}" 
                class="w-full h-14 text-center text-2xl font-mono rounded-lg bg-gray-800 border border-gray-700 text-white px-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all mb-4"
                placeholder="000000"
            />
            
            <div id="verifyError" class="hidden text-red-400 text-sm mb-4"></div>
            
            <button onclick="verifyOtpCode()" id="verifyBtn" class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white font-medium rounded-xl transition-all">
                Verify & Enable 2FA
            </button>
        </div>
        
        <!-- Step 3: Recovery Codes -->
        <div id="otpStep3" class="hidden">
            <h3 class="text-xl font-bold text-white mb-2">Save Recovery Codes</h3>
            <p class="text-gray-400 text-sm mb-6">Store these codes in a safe place. You can use them to access your account if you lose your device.</p>
            
            <div id="recoveryCodes" class="bg-gray-800 rounded-lg p-4 mb-6 grid grid-cols-2 gap-2 font-mono text-sm text-white">
                <!-- Recovery codes will be inserted here -->
            </div>
            
            <button onclick="finishSetup()" class="w-full px-6 py-3 bg-green-600 hover:bg-green-500 text-white font-medium rounded-xl transition-all">
                Done
            </button>
        </div>
    </div>
</div>

<script>
let otpSecret = '';

async function startOtpSetup() {
    try {
        const response = await fetch('{{ route('two-factor.enable-otp') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            otpSecret = data.secret;
            
            // Display QR code
            document.getElementById('qrCodeContainer').innerHTML = 
                `<img src="data:image/svg+xml;base64,${data.qrCode}" alt="QR Code" class="w-48 h-48" />`;
            
            // Display secret key
            document.getElementById('secretKey').textContent = data.secret;
            
            // Show modal
            document.getElementById('otpSetupModal').classList.remove('hidden');
            document.getElementById('otpSetupModal').classList.add('flex');
        }
    } catch (error) {
        alert('Failed to start OTP setup. Please try again.');
    }
}

function showVerifyStep() {
    document.getElementById('otpStep1').classList.add('hidden');
    document.getElementById('otpStep2').classList.remove('hidden');
    document.getElementById('verifyCode').focus();
}

async function verifyOtpCode() {
    const code = document.getElementById('verifyCode').value;
    const btn = document.getElementById('verifyBtn');
    const errorDiv = document.getElementById('verifyError');
    
    if (code.length !== 6) {
        errorDiv.textContent = 'Please enter a 6-digit code';
        errorDiv.classList.remove('hidden');
        return;
    }
    
    btn.disabled = true;
    btn.textContent = 'Verifying...';
    errorDiv.classList.add('hidden');
    
    try {
        const response = await fetch('{{ route('two-factor.verify-otp') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ code })
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Show recovery codes
            const codesHtml = data.recoveryCodes.map(code => 
                `<div class="bg-gray-700 px-3 py-2 rounded text-center">${code}</div>`
            ).join('');
            
            document.getElementById('recoveryCodes').innerHTML = codesHtml;
            document.getElementById('otpStep2').classList.add('hidden');
            document.getElementById('otpStep3').classList.remove('hidden');
        } else {
            errorDiv.textContent = data.message || 'Invalid code. Please try again.';
            errorDiv.classList.remove('hidden');
            btn.disabled = false;
            btn.textContent = 'Verify & Enable 2FA';
        }
    } catch (error) {
        errorDiv.textContent = 'Verification failed. Please try again.';
        errorDiv.classList.remove('hidden');
        btn.disabled = false;
        btn.textContent = 'Verify & Enable 2FA';
    }
}

function closeOtpModal() {
    document.getElementById('otpSetupModal').classList.add('hidden');
    document.getElementById('otpSetupModal').classList.remove('flex');
    document.getElementById('otpStep1').classList.remove('hidden');
    document.getElementById('otpStep2').classList.add('hidden');
    document.getElementById('otpStep3').classList.add('hidden');
    document.getElementById('verifyCode').value = '';
}

function finishSetup() {
    window.location.reload();
}
</script>
@endsection

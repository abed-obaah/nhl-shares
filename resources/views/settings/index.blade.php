@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 px-4 py-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white tracking-tight">Settings</h1>
            <p class="text-gray-400">Manage your account preferences and security</p>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-400">
        {{ session('success') }}
    </div>
    @endif

    <!-- Main Settings Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Security -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Two-Factor Authentication -->
            <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-white">Two-Factor Authentication</h3>
                        <p class="text-gray-400 text-sm">Add an extra layer of security</p>
                    </div>
                    @if($twoFactorEnabled)
                    <span class="px-3 py-1 rounded-full bg-green-500/20 text-green-400 text-xs font-medium">Enabled</span>
                    @else
                    <span class="px-3 py-1 rounded-full bg-red-500/20 text-red-400 text-xs font-medium">Disabled</span>
                    @endif
                </div>
                
                <div class="space-y-4">
                    @if($twoFactorEnabled)
                    <div class="p-4 rounded-xl bg-green-500/10 border border-green-500/20">
                        <div class="flex items-start gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-400 mt-0.5">
                                <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <div class="flex-1">
                                <p class="text-green-200 font-medium">2FA is Active</p>
                                <p class="text-green-300/80 text-sm mt-1">Your account is protected with {{ ucfirst($user->two_factor_type) }}</p>
                                <p class="text-green-300/80 text-xs mt-2">Recovery codes remaining: {{ $recoveryCodesCount }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex gap-3">
                        <button onclick="regenerateRecoveryCodes()" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium transition-colors">
                            Regenerate Recovery Codes
                        </button>
                        <form method="POST" action="{{ route('two-factor.disable') }}" onsubmit="return confirm('Are you sure you want to disable 2FA?')">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-500 text-white text-sm font-medium transition-colors">
                                Disable 2FA
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="p-4 rounded-xl bg-yellow-500/10 border border-yellow-500/20">
                        <div class="flex items-start gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-yellow-400 mt-0.5">
                                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                                <path d="M12 9v4"></path>
                                <path d="M12 17h.01"></path>
                            </svg>
                            <div>
                                <p class="text-yellow-200 font-medium">2FA is currently disabled</p>
                                <p class="text-yellow-300/80 text-sm mt-1">Enable two-factor authentication for enhanced account security.</p>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('two-factor.setup') }}" class="inline-block px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium transition-colors">
                        Enable 2FA
                    </a>
                    @endif
                </div>
            </div>

            <!-- KYC Status -->
            <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-white">Identity Verification</h3>
                        <p class="text-gray-400 text-sm">KYC compliance status</p>
                    </div>
                    @if($user->kyc_status === 'approved')
                    <span class="px-3 py-1 rounded-full bg-green-500/20 text-green-400 text-xs font-medium">Verified</span>
                    @elseif($user->kyc_status === 'pending')
                    <span class="px-3 py-1 rounded-full bg-yellow-500/20 text-yellow-400 text-xs font-medium">Pending</span>
                    @else
                    <span class="px-3 py-1 rounded-full bg-red-500/20 text-red-400 text-xs font-medium">Not Verified</span>
                    @endif
                </div>
                
                @if($user->kyc_status === 'approved')
                <div class="p-4 rounded-xl bg-green-500/10 border border-green-500/20 mb-4">
                    <p class="text-green-200 font-medium">Identity Verified</p>
                    <p class="text-green-300/80 text-sm mt-1">Verified on {{ $user->kyc_submitted_at?->format('M d, Y') }}</p>
                </div>
                
                @if($user->kyc_document_path)
                <a href="{{ route('settings.kyc-document') }}" target="_blank" class="inline-block px-4 py-2 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-white text-sm transition-colors">
                    View Document
                </a>
                @endif
                @else
                <a href="{{ route('kyc.index') }}" class="inline-block px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium transition-colors">
                    Complete Verification
                </a>
                @endif
            </div>
        </div>

        <!-- Right Column - Account & Preferences -->
        <div class="space-y-6">
            <!-- Account Settings -->
            <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
                <h3 class="text-xl font-bold text-white mb-6">Account Settings</h3>
                <div class="space-y-4">
                    <div>
                        <label class="text-gray-400 text-sm mb-2 block">Email Address</label>
                        <div class="flex gap-2">
                            <input type="email" id="emailInput" class="flex-1 h-10 px-4 bg-white/5 border border-white/10 text-white rounded-lg focus:ring-2 focus:ring-blue-500/50 focus:outline-none" value="{{ $user->email }}">
                            <button onclick="updateEmail()" class="px-4 py-2 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-white text-sm transition-colors">
                                Change
                            </button>
                        </div>
                    </div>
                    
                    <div>
                        <label class="text-gray-400 text-sm mb-2 block">Language</label>
                        <select id="languageSelect" class="w-full h-10 px-4 bg-white/5 border border-white/10 text-white rounded-lg focus:ring-2 focus:ring-blue-500/50 focus:outline-none">
                            <option value="en" {{ $settings->language === 'en' ? 'selected' : '' }}>English</option>
                            <option value="es" {{ $settings->language === 'es' ? 'selected' : '' }}>Spanish</option>
                            <option value="fr" {{ $settings->language === 'fr' ? 'selected' : '' }}>French</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="text-gray-400 text-sm mb-2 block">Timezone</label>
                        <select id="timezoneSelect" class="w-full h-10 px-4 bg-white/5 border border-white/10 text-white rounded-lg focus:ring-2 focus:ring-blue-500/50 focus:outline-none">
                            <option value="UTC" {{ $settings->timezone === 'UTC' ? 'selected' : '' }}>UTC</option>
                            <option value="America/New_York" {{ $settings->timezone === 'America/New_York' ? 'selected' : '' }}>Eastern Time</option>
                            <option value="America/Los_Angeles" {{ $settings->timezone === 'America/Los_Angeles' ? 'selected' : '' }}>Pacific Time</option>
                        </select>
                    </div>
                    
                    <button onclick="savePreferences()" class="w-full px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium transition-colors">
                        Save Changes
                    </button>
                </div>
            </div>

            <!-- Security Preferences -->
            <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
                <h3 class="text-xl font-bold text-white mb-6">Security Preferences</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white font-medium text-sm">Login Notifications</p>
                            <p class="text-gray-400 text-xs">Email alerts for new logins</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="loginNotifications" {{ $settings->login_notifications ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                        </label>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white font-medium text-sm">Withdrawal Confirmation</p>
                            <p class="text-gray-400 text-xs">Email confirmation required</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="withdrawalConfirmation" {{ $settings->withdrawal_email_confirmation ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                        </label>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white font-medium text-sm">API Access</p>
                            <p class="text-gray-400 text-xs">Enable trading API</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="apiAccess" {{ $settings->api_access_enabled ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                        </label>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white font-medium text-sm">Session Timeout</p>
                            <p class="text-gray-400 text-xs">Auto-logout after inactivity</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="sessionTimeout" {{ $settings->session_timeout_enabled ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Connected Devices -->
            <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-white">Active Sessions</h3>
                    <button onclick="loadSessions()" class="text-blue-400 hover:text-blue-300 text-sm">
                        Refresh
                    </button>
                </div>
                
                <div id="sessionsList" class="space-y-3">
                    @foreach($sessions->take(3) as $session)
                    <div class="flex items-center justify-between p-3 rounded-lg bg-white/5">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-full bg-blue-500/20 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-400">
                                    @if($session->device_type === 'mobile')
                                    <rect width="14" height="20" x="5" y="2" rx="2" ry="2"></rect>
                                    <path d="M12 18h.01"></path>
                                    @else
                                    <rect width="20" height="14" x="2" y="3" rx="2"></rect>
                                    <line x1="8" x2="16" y1="21" y2="21"></line>
                                    <line x1="12" x2="12" y1="17" y2="21"></line>
                                    @endif
                                </svg>
                            </div>
                            <div>
                                <p class="text-white text-sm">{{ $session->device_name ?? 'Unknown Device' }}</p>
                                <p class="text-gray-400 text-xs">{{ $session->last_activity->diffForHumans() }}</p>
                            </div>
                        </div>
                        @if($session->is_current)
                        <div class="h-2 w-2 rounded-full bg-green-400"></div>
                        @else
                        <button onclick="revokeSession({{ $session->id }})" class="text-red-400 hover:text-red-300 text-xs">
                            Revoke
                        </button>
                        @endif
                    </div>
                    @endforeach
                    
                    @if($sessions->count() === 0)
                    <p class="text-center text-gray-500 text-sm py-4">No active sessions</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recovery Codes Modal -->
<div id="recoveryCodesModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
    <div class="bg-gray-900 border border-gray-800 rounded-2xl w-full max-w-md p-6 shadow-2xl relative">
        <button onclick="closeRecoveryModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
        
        <h3 class="text-xl font-bold text-white mb-2">Recovery Codes</h3>
        <p class="text-gray-400 text-sm mb-6">Save these codes in a safe place. Each can be used once.</p>
        
        <div id="recoveryCodesList" class="grid grid-cols-2 gap-2 mb-6">
            <!-- Codes will be inserted here -->
        </div>
        
        <button onclick="closeRecoveryModal()" class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white font-medium rounded-xl transition-all">
            Done
        </button>
    </div>
</div>

<script>
const csrfToken = '{{ csrf_token() }}';

async function savePreferences() {
    const data = {
        login_notifications: document.getElementById('loginNotifications').checked,
        withdrawal_email_confirmation: document.getElementById('withdrawalConfirmation').checked,
        api_access_enabled: document.getElementById('apiAccess').checked,
        session_timeout_enabled: document.getElementById('sessionTimeout').checked,
        language: document.getElementById('languageSelect').value,
        timezone: document.getElementById('timezoneSelect').value,
    };
    
    try {
        const response = await fetch('{{ route('settings.update-preferences') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('Settings saved successfully', 'success');
        } else {
            showToast('Failed to save settings', 'error');
        }
    } catch (error) {
        showToast('An error occurred', 'error');
    }
}

async function updateEmail() {
    const email = document.getElementById('emailInput').value;
    
    if (!email || !email.includes('@')) {
        showToast('Please enter a valid email', 'error');
        return;
    }
    
    try {
        const response = await fetch('{{ route('settings.update-email') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ email })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast(result.message, 'success');
        } else {
            showToast(result.message || 'Failed to update email', 'error');
        }
    } catch (error) {
        showToast('An error occurred', 'error');
    }
}

async function regenerateRecoveryCodes() {
    if (!confirm('This will invalidate your old recovery codes. Continue?')) {
        return;
    }
    
    try {
        const response = await fetch('{{ route('settings.regenerate-recovery-codes') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showRecoveryCodes(result.recoveryCodes);
        } else {
            showToast(result.message || 'Failed to regenerate codes', 'error');
        }
    } catch (error) {
        showToast('An error occurred', 'error');
    }
}

function showRecoveryCodes(codes) {
    const html = codes.map(code => 
        `<div class="bg-gray-800 px-3 py-2 rounded text-center font-mono text-sm text-white">${code}</div>`
    ).join('');
    
    document.getElementById('recoveryCodesList').innerHTML = html;
    document.getElementById('recoveryCodesModal').classList.remove('hidden');
}

function closeRecoveryModal() {
    document.getElementById('recoveryCodesModal').classList.add('hidden');
}

async function revokeSession(sessionId) {
    if (!confirm('Revoke this session?')) {
        return;
    }
    
    try {
        const response = await fetch(`/settings/sessions/${sessionId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('Session revoked', 'success');
            loadSessions();
        } else {
            showToast(result.message || 'Failed to revoke session', 'error');
        }
    } catch (error) {
        showToast('An error occurred', 'error');
    }
}

async function loadSessions() {
    try {
        const response = await fetch('{{ route('settings.sessions') }}');
        const result = await response.json();
        
        if (result.success) {
            // Update sessions list
            showToast('Sessions refreshed', 'success');
        }
    } catch (error) {
        showToast('Failed to load sessions', 'error');
    }
}

function showToast(message, type = 'success') {
    const bgColor = type === 'success' ? 'bg-green-500/20 border-green-500/30 text-green-400' : 'bg-red-500/20 border-red-500/30 text-red-400';
    
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 p-4 rounded-lg ${bgColor} border z-50`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
</script>
@endsection
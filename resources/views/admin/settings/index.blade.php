@extends('layouts.admin')

@section('content')
<div class="py-4 md:py-6" x-data="{ activeTab: 'general' }">
    <div class="max-w-7xl mx-auto px-3 sm:px-4 md:px-6 lg:px-8">
        <form id="settingsForm" action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            <!-- Header -->
            <div class="mb-6 md:mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-white">Admin Settings</h1>
                        <p class="mt-1 sm:mt-2 text-sm sm:text-base text-gray-400">Configure platform settings and preferences</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                            <i class="fas fa-save mr-2"></i>
                            <span class="hidden sm:inline">Save Changes</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Settings Tabs -->
            <div class="mb-6">
                <div class="border-b border-gray-700">
                    <nav class="-mb-px flex space-x-8 overflow-x-auto">
                        <button type="button" onclick="switchTab('general')" id="tab-general" class="tab-btn whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm border-blue-500 text-white">
                            <i class="fas fa-cog mr-2"></i>
                            General Settings
                        </button>
                        <button type="button" onclick="switchTab('security')" id="tab-security" class="tab-btn whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-600">
                            <i class="fas fa-shield-alt mr-2"></i>
                            Security
                        </button>
                        <button type="button" onclick="switchTab('payment')" id="tab-payment" class="tab-btn whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-600">
                            <i class="fas fa-wallet mr-2"></i>
                            Payment Settings
                        </button>
                        <button type="button" onclick="switchTab('notifications')" id="tab-notifications" class="tab-btn whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-600">
                            <i class="fas fa-bell mr-2"></i>
                            Notifications
                        </button>
                        <button type="button" onclick="switchTab('user')" id="tab-user" class="tab-btn whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-600">
                            <i class="fas fa-users-cog mr-2"></i>
                            User Management
                        </button>
                        <button type="button" onclick="switchTab('api')" id="tab-api" class="tab-btn whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-600">
                            <i class="fas fa-plug mr-2"></i>
                            API & Integrations
                        </button>
                    </nav>
                </div>
            </div>

            <!-- General Settings Section -->
            <div id="section-general" class="settings-section">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6 mb-6 md:mb-8">
                    <!-- Platform Configuration -->
                    <div class="bg-gray-900 rounded-xl border border-gray-700 p-4 md:p-6 lg:col-span-2">
                        <h3 class="text-lg font-semibold text-white mb-4">Platform Configuration</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Platform Name</label>
                                <input type="text" name="platform_name" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $settings['platform_name'] ?? 'NHL IceShares' }}">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Platform URL</label>
                                <input type="text" name="platform_url" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $settings['platform_url'] ?? 'https://nhl-iceshares.com' }}">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Support Email</label>
                                <input type="email" name="platform_support_email" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $settings['platform_support_email'] ?? 'support@nhl-iceshares.com' }}">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Default Currency</label>
                                <select name="platform_currency" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="USD" {{ ($settings['platform_currency'] ?? 'USD') == 'USD' ? 'selected' : '' }}>US Dollar (USD)</option>
                                    <option value="CAD" {{ ($settings['platform_currency'] ?? '') == 'CAD' ? 'selected' : '' }}>Canadian Dollar (CAD)</option>
                                    <option value="EUR" {{ ($settings['platform_currency'] ?? '') == 'EUR' ? 'selected' : '' }}>Euro (EUR)</option>
                                    <option value="GBP" {{ ($settings['platform_currency'] ?? '') == 'GBP' ? 'selected' : '' }}>British Pound (GBP)</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Time Zone</label>
                                <select name="platform_timezone" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="America/Toronto" {{ ($settings['platform_timezone'] ?? 'America/Toronto') == 'America/Toronto' ? 'selected' : '' }}>Eastern Time (ET)</option>
                                    <option value="America/Vancouver" {{ ($settings['platform_timezone'] ?? '') == 'America/Vancouver' ? 'selected' : '' }}>Pacific Time (PT)</option>
                                    <option value="America/Chicago" {{ ($settings['platform_timezone'] ?? '') == 'America/Chicago' ? 'selected' : '' }}>Central Time (CT)</option>
                                    <option value="UTC" {{ ($settings['platform_timezone'] ?? '') == 'UTC' ? 'selected' : '' }}>UTC</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Maintenance Mode -->
                    <div class="bg-gray-900 rounded-xl border border-gray-700 p-4 md:p-6">
                        <h3 class="text-lg font-semibold text-white mb-4">Maintenance Mode</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-medium text-white">Maintenance Mode</div>
                                    <div class="text-xs text-gray-400 mt-0.5">Temporarily disable the platform</div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="maintenance_mode" value="1" class="sr-only peer" {{ ($settings['maintenance_mode'] ?? '0') == '1' ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            
                            <div class="bg-gray-800/50 rounded-lg p-3">
                                <div class="text-sm text-gray-400 mb-2">Maintenance Message</div>
                                <textarea name="maintenance_message" rows="3" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $settings['maintenance_message'] ?? 'The platform is currently undergoing maintenance. We\'ll be back shortly. Thank you for your patience.' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Section -->
            <div id="section-security" class="settings-section hidden">
                <div class="bg-gray-900 rounded-xl border border-gray-700 p-4 md:p-6 mb-6 md:mb-8">
                    <h3 class="text-lg font-semibold text-white mb-4">Advanced Security Settings</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Session Timeout (Minutes)</label>
                            <input type="number" name="advanced_session_timeout" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $settings['advanced_session_timeout'] ?? 30 }}">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">API Rate Limit (Requests/Minute)</label>
                            <input type="number" name="advanced_rate_limit" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $settings['advanced_rate_limit'] ?? 60 }}">
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-gray-700">
                            <div>
                                <div class="text-sm font-medium text-white">Debug Mode</div>
                                <div class="text-xs text-gray-400 mt-0.5">Enable detailed error logging (Not recommended for production)</div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="advanced_debug_mode" value="1" class="sr-only peer" {{ ($settings['advanced_debug_mode'] ?? '0') == '1' ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-yellow-600"></div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Settings Section -->
            <div id="section-payment" class="settings-section hidden">
                <div class="bg-gray-900 rounded-xl border border-gray-700 p-4 md:p-6 mb-6 md:mb-8">
                    <h3 class="text-lg font-semibold text-white mb-4">Trading & Commission Settings</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Buy Commission (%)</label>
                            <input type="number" name="commission_buy" step="0.01" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $settings['commission_buy'] ?? '2.5' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Sell Commission (%)</label>
                            <input type="number" name="commission_sell" step="0.01" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $settings['commission_sell'] ?? '3.0' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Transfer Fee (%)</label>
                            <input type="number" name="fee_transfer" step="0.01" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $settings['fee_transfer'] ?? '1.5' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Withdrawal Fee ($)</label>
                            <input type="number" name="fee_withdrawal" step="0.01" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $settings['fee_withdrawal'] ?? '25.00' }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Min. Withdrawal Amount ($)</label>
                            <input type="number" name="payment_min_withdrawal" step="0.01" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $settings['payment_min_withdrawal'] ?? '10.00' }}">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Platform XRP Wallet Address</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">
                                    <i class="fas fa-wallet"></i>
                                </span>
                                <input type="text" name="payment_xrp_address" class="w-full px-3 py-2 pl-10 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $settings['payment_xrp_address'] ?? '' }}" placeholder="Enter XRP Wallet Address">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications Section -->
            <div id="section-notifications" class="settings-section hidden">
                <div class="bg-gray-900 rounded-xl border border-gray-700 p-4 md:p-6 mb-6 md:mb-8">
                    <h3 class="text-lg font-semibold text-white mb-4">Notification Preferences</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm font-medium text-white">System Email Alerts</div>
                                <div class="text-xs text-gray-400 mt-0.5">Send critical system alerts to support email</div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="notification_system_emails" value="1" class="sr-only peer" {{ ($settings['notification_system_emails'] ?? '1') == '1' ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Management Section -->
            <div id="section-user" class="settings-section hidden">
                <div class="bg-gray-900 rounded-xl border border-gray-700 p-4 md:p-6 mb-6 md:mb-8">
                    <h3 class="text-lg font-semibold text-white mb-4">User Registration & Verification</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm font-medium text-white">Email Verification Required</div>
                                <div class="text-xs text-gray-400 mt-0.5">Users must verify email before trading</div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="auth_email_verification" value="1" class="sr-only peer" {{ ($settings['auth_email_verification'] ?? '1') == '1' ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                            </label>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm font-medium text-white">KYC Verification Required</div>
                                <div class="text-xs text-gray-400 mt-0.5">Identity verification for large trades</div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="auth_kyc_verification" value="1" class="sr-only peer" {{ ($settings['auth_kyc_verification'] ?? '1') == '1' ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                            </label>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Minimum Trade Amount ($)</label>
                            <input type="number" name="commission_min_trade" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $settings['commission_min_trade'] ?? '100' }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- API & Integrations Section -->
            <div id="section-api" class="settings-section hidden">
                <div class="bg-gray-900 rounded-xl border border-gray-700 p-4 md:p-6 mb-6 md:mb-8">
                    <h3 class="text-lg font-semibold text-white mb-4">API & Integrations</h3>
                    <p class="text-gray-400 text-sm">Configure external service integrations here.</p>
                </div>
            </div>
        </form>

        <!-- System Health (Always show below or separate?) User said tabs should change components under them -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6 mb-6 md:mb-8">
            <!-- System Status -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-4 md:p-6">
                <h3 class="text-lg font-semibold text-white mb-4">System Status</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="p-1.5 rounded bg-green-500/10 mr-3">
                                <i class="fas fa-database text-green-400 text-sm"></i>
                            </div>
                            <div>
                                <div class="text-sm text-white">Database</div>
                                <div class="text-xs text-gray-400">MySQL 8.0</div>
                            </div>
                        </div>
                        <span class="px-2 py-1 bg-green-500/20 text-green-300 text-xs font-medium rounded-full">
                            Healthy
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="p-1.5 rounded bg-green-500/10 mr-3">
                                <i class="fas fa-server text-green-400 text-sm"></i>
                            </div>
                            <div>
                                <div class="text-sm text-white">API Server</div>
                                <div class="text-xs text-gray-400">Laravel 12</div>
                            </div>
                        </div>
                        <span class="px-2 py-1 bg-green-500/20 text-green-300 text-xs font-medium rounded-full">
                            Online
                        </span>
                    </div>
                </div>
            </div>

            <!-- Backup Settings (Functional) -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-4 md:p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Backup Settings</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm text-white">Auto Backup</div>
                            <div class="text-xs text-gray-400">Daily database backup</div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" form="settingsForm" name="backup_auto" value="1" class="sr-only peer" {{ ($settings['backup_auto'] ?? '1') == '1' ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-4 md:p-6">
                <h3 class="text-lg font-semibold text-white mb-4 text-red-400">Danger Zone</h3>
                <button type="button" onclick="openDangerModal()" class="w-full px-4 py-2 bg-red-600/10 hover:bg-red-600 text-red-500 hover:text-white border border-red-500/30 text-sm font-medium rounded-lg transition-all duration-200">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Reset to Defaults
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Dangerous Actions Modal -->
<div id="dangerModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 pb-20 px-4">
        <div class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm transition-opacity" onclick="closeDangerModal()"></div>
        <div class="relative bg-gray-900 rounded-2xl border border-red-900/50 shadow-2xl w-full max-w-md mx-auto transform transition-all animate-in zoom-in duration-300">
            <div class="p-6 md:p-8 text-center">
                <div class="w-20 h-20 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-exclamation-triangle text-red-500 text-3xl"></i>
                </div>
                
                <h3 class="text-2xl font-bold text-white mb-2">Reset All Settings?</h3>
                <p class="text-gray-400 mb-8">
                    This action will restore all platform configurations to their default values. This cannot be undone.
                </p>
                
                <div class="flex flex-col gap-3">
                    <button type="button" onclick="resetSettings()" class="w-full py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-red-900/20">
                        Yes, Reset Everything
                    </button>
                    <button type="button" onclick="closeDangerModal()" class="w-full py-3 bg-white/5 hover:bg-white/10 text-white font-medium rounded-xl transition-colors">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function switchTab(tab) {
        // Hide all sections
        document.querySelectorAll('.settings-section').forEach(section => {
            section.classList.add('hidden');
        });
        
        // Show active section
        document.getElementById('section-' + tab).classList.remove('hidden');
        
        // Update tab styling
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('border-blue-500', 'text-white');
            btn.classList.add('border-transparent', 'text-gray-400');
        });
        
        const activeBtn = document.getElementById('tab-' + tab);
        activeBtn.classList.add('border-blue-500', 'text-white');
        activeBtn.classList.remove('border-transparent', 'text-gray-400');
    }

    function openDangerModal() {
        document.getElementById('dangerModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closeDangerModal() {
        document.getElementById('dangerModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
    function resetSettings() {
        fetch('{{ route("admin.settings.reset") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }

    // Handle Toggles automatically
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.classList.contains('peer')) { // it's a toggle
                const formData = new FormData();
                formData.append(this.name, this.checked ? '1' : '0');
                formData.append('_token', '{{ csrf_token() }}');

                fetch('{{ route("admin.settings.update") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        // Optional: Toast message
                        console.log('Setting updated');
                    }
                });
            }
        });
    });

    // Handle Form Submission with AJAX or Normal
    document.getElementById('settingsForm').addEventListener('submit', function(e) {
        // Optional: AJAX save for better UX
        // e.preventDefault();
        // ... same fetch logic as above but with whole form ...
    });
</script>

<style>
    .animate-in {
        animation: fadeIn 0.2s ease-out;
    }
    .zoom-in {
        animation: zoomIn 0.2s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes zoomIn {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
</style>
@endpush
@endsection
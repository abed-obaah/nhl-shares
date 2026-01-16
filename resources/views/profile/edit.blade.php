@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 px-4 py-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white tracking-tight">PROFILE SETTINGS</h1>
            <p class="text-gray-400">Manage your account information and security</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sidebar Navigation / Quick Stats? (Optional, skipping for now to focus on form) -->
        
        <!-- Main Content Area -->
        <div class="lg:col-span-3 space-y-6">
            
            <!-- Profile Information -->
            <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 overflow-hidden">
                <div class="p-6 border-b border-white/5">
                    <h3 class="text-xl font-bold text-white">Profile Information</h3>
                    <p class="text-gray-400 text-sm mt-1">Update your account's profile information and email address.</p>
                </div>
                
                <div class="p-6">
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Profile Photo -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-3">Profile Photo</label>
                            <div class="flex items-center gap-6">
                                <div class="relative group">
                                    <div class="h-20 w-20 rounded-full overflow-hidden bg-white/5 ring-2 ring-white/10 group-hover:ring-blue-500/50 transition-all">
                                        @if(Auth::user()->profile_photo_url)
                                            <img class="h-full w-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}">
                                        @else
                                            <div class="h-full w-full flex items-center justify-center bg-gradient-to-br from-blue-600 to-purple-600 text-white text-2xl font-bold">
                                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="flex-1">
                                    <input type="file" name="photo" id="photo" class="hidden">
                                    <label for="photo" class="inline-flex items-center px-4 py-2 bg-white/5 hover:bg-white/10 border border-white/10 rounded-lg text-sm font-medium text-white cursor-pointer transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-upload mr-2 text-gray-400">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                            <polyline points="17 8 12 3 7 8"></polyline>
                                            <line x1="12" x2="12" y1="3" y2="15"></line>
                                        </svg>
                                        Select New Photo
                                    </label>
                                    <p class="mt-2 text-xs text-gray-500">Allowed formats: JPG, PNG, GIF. Max size: 2MB.</p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div class="space-y-2">
                                <label for="name" class="block text-sm font-medium text-gray-300">Display Name</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user text-gray-500">
                                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                    </div>
                                    <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}" required
                                        class="block w-full pl-10 pr-3 py-2.5 bg-white/5 border border-white/10 rounded-lg focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 text-white placeholder-gray-500 sm:text-sm transition-all">
                                </div>
                                @error('name')
                                    <p class="text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="space-y-2">
                                <label for="email" class="block text-sm font-medium text-gray-300">Email Address</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail text-gray-500">
                                            <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                        </svg>
                                    </div>
                                    <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}" required
                                        class="block w-full pl-10 pr-3 py-2.5 bg-white/5 border border-white/10 rounded-lg focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 text-white placeholder-gray-500 sm:text-sm transition-all">
                                </div>
                                @error('email')
                                    <p class="text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Email Verification Alert -->
                        @if (!Auth::user()->hasVerifiedEmail())
                            <div class="p-4 rounded-xl bg-yellow-500/10 border border-yellow-500/20">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-yellow-400">Email Verification Required</h3>
                                        <div class="mt-2 text-sm text-yellow-200/80">
                                            <p>Your email address is not verified. Access to some features may be limited.</p>
                                        </div>
                                        <div class="mt-3">
                                            <form method="POST" action="{{ route('verification.send') }}">
                                                @csrf
                                                <button type="submit" class="text-sm font-medium text-yellow-400 hover:text-yellow-300 transition-colors">
                                                    Resend Verification Email &rarr;
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="flex justify-end pt-4 border-t border-white/5">
                            <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-medium rounded-lg transition-all shadow-lg shadow-blue-600/20 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-[#0A0A0A]">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Password Update -->
            <div class="rounded-2xl bg-[#0A0A0A] border border-white/5 overflow-hidden">
                <div class="p-6 border-b border-white/5">
                    <h3 class="text-xl font-bold text-white">Update Password</h3>
                    <p class="text-gray-400 text-sm mt-1">Ensure your account is using a long, random password to stay secure.</p>
                </div>
                
                <div class="p-6">
                    <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Current Password -->
                            <div class="space-y-2">
                                <label for="current_password" class="block text-sm font-medium text-gray-300">Current Password</label>
                                <input type="password" name="current_password" id="current_password" required
                                    class="block w-full px-3 py-2.5 bg-white/5 border border-white/10 rounded-lg focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 text-white placeholder-gray-500 sm:text-sm transition-all">
                                @error('current_password', 'updatePassword')
                                    <p class="text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- New Password -->
                            <div class="space-y-2">
                                <label for="password" class="block text-sm font-medium text-gray-300">New Password</label>
                                <input type="password" name="password" id="password" required
                                    class="block w-full px-3 py-2.5 bg-white/5 border border-white/10 rounded-lg focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 text-white placeholder-gray-500 sm:text-sm transition-all">
                                @error('password', 'updatePassword')
                                    <p class="text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="space-y-2">
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-300">Confirm Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" required
                                    class="block w-full px-3 py-2.5 bg-white/5 border border-white/10 rounded-lg focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 text-white placeholder-gray-500 sm:text-sm transition-all">
                                @error('password_confirmation', 'updatePassword')
                                    <p class="text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-white/5">
                            <button type="submit" class="px-6 py-2.5 bg-white/10 hover:bg-white/20 text-white font-medium rounded-lg transition-all border border-white/10 hover:border-white/20">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Delete Account -->
            <div class="rounded-2xl bg-red-500/5 border border-red-500/10 overflow-hidden">
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-red-400">Delete Account</h3>
                            <p class="text-gray-400 text-sm mt-1 max-w-xl">
                                Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.
                            </p>
                        </div>
                        <button type="button" onclick="openDeleteModal()"
                            class="px-4 py-2 bg-red-500/10 hover:bg-red-500/20 text-red-400 font-medium rounded-lg border border-red-500/20 transition-all">
                            Delete Account
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div id="deleteModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
    <div class="relative w-full max-w-lg rounded-2xl bg-[#0A0A0A] border border-white/10 p-6 shadow-2xl animate-in fade-in zoom-in-95 duration-200">
        <div class="mb-6">
            <div class="h-12 w-12 rounded-full bg-red-500/10 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alert-triangle text-red-500">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                    <line x1="12" x2="12" y1="9" y2="13"></line>
                    <line x1="12" x2="12.01" y1="17" y2="17"></line>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-white">Delete Account</h3>
            <p class="text-gray-400 mt-2">
                Are you sure you want to delete your account? This action cannot be undone. All values and notifications will be permanently removed.
            </p>
        </div>

        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf
            @method('DELETE')
            
            <div class="mb-6">
                <label for="delete_password" class="block text-sm font-medium text-gray-300 mb-2">
                    Enter your password to confirm
                </label>
                <input type="password" name="password" id="delete_password" required
                    class="block w-full px-3 py-2.5 bg-white/5 border border-white/10 rounded-lg focus:ring-2 focus:ring-red-500/50 focus:border-red-500/50 text-white placeholder-gray-500 sm:text-sm transition-all"
                    placeholder="Password">
                @error('password', 'userDeletion')
                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeDeleteModal()"
                    class="px-4 py-2 bg-white/5 hover:bg-white/10 text-white font-medium rounded-lg transition-colors border border-white/10">
                    Cancel
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white font-medium rounded-lg transition-colors shadow-lg shadow-red-600/20">
                    Delete Account
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Close modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !document.getElementById('deleteModal').classList.contains('hidden')) {
            closeDeleteModal();
        }
    });

    // Preview profile photo before upload
    document.getElementById('photo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.querySelector('img[src="{{ Auth::user()->profile_photo_url }}"]') || document.querySelector('.group img');
                if (img) {
                    img.src = e.target.result;
                } else {
                    // If user had initials, replace with image
                    const container = document.querySelector('.group > div');
                    container.innerHTML = `<img class="h-full w-full object-cover" src="${e.target.result}" alt="Preview">`;
                }
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
@endsection
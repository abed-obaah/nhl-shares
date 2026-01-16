@extends('layouts.admin')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Admin Dashboard Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white">Admin Dashboard</h1>
            <p class="mt-2 text-gray-400">Manage your NHL IceShares platform</p>
        </div>

        <!-- Admin Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Users -->
            <div class="bg-gray-900 rounded-xl p-6 border border-gray-700">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-blue-500/10">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 3.714a4 4 0 01-5.656 0m0 0a4 4 0 015.656 0" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-400">Total Users</p>
                        <p class="text-2xl font-semibold text-white">{{ App\Models\User::count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Active Users -->
            <div class="bg-gray-900 rounded-xl p-6 border border-gray-700">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-green-500/10">
                        <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-400">Verified Users</p>
                        <p class="text-2xl font-semibold text-white">{{ App\Models\User::whereNotNull('email_verified_at')->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Pending Verifications -->
            <div class="bg-gray-900 rounded-xl p-6 border border-gray-700">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-yellow-500/10">
                        <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-400">Pending Verification</p>
                        <p class="text-2xl font-semibold text-white">{{ App\Models\User::whereNull('email_verified_at')->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Admin Users -->
            <div class="bg-gray-900 rounded-xl p-6 border border-gray-700">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-purple-500/10">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-400">Admin Users</p>
                        <p class="text-2xl font-semibold text-white">{{ App\Models\User::where('role', 'admin')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Users Table -->
        <div class="bg-gray-900 rounded-xl border border-gray-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-700">
                <h2 class="text-lg font-semibold text-white">Recent Users</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-800">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">User</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Email</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Role</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Joined</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach(App\Models\User::latest()->take(10)->get() as $user)
                        <tr class="hover:bg-gray-800/50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    @if($user->profile_photo_url)
                                        <img class="h-8 w-8 rounded-full" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
                                    @else
                                        <div class="h-8 w-8 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                            <span class="text-white text-xs font-semibold">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </span>
                                        </div>
                                    @endif
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-white">{{ $user->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-300">{{ $user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $user->role === 'admin' ? 'bg-purple-500/20 text-purple-300' : 'bg-gray-700 text-gray-300' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($user->email_verified_at)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-500/20 text-green-300">
                                        Verified
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-500/20 text-yellow-300">
                                        Pending
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="editUser({{ $user->id }})" class="text-blue-400 hover:text-blue-300 mr-3">Edit</button>
                                <button onclick="deleteUser({{ $user->id }})" class="text-red-400 hover:text-red-300">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-700">
                <a href="#" class="text-blue-400 hover:text-blue-300 text-sm font-medium">
                    View all users →
                </a>
            </div>
        </div>

        <!-- Admin Tools Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
            <!-- Quick Actions -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <button class="w-full flex items-center justify-between p-3 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200">
                        <span class="text-gray-300">Send Verification Emails</span>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </button>
                    <button class="w-full flex items-center justify-between p-3 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200">
                        <span class="text-gray-300">Generate Reports</span>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </button>
                    <button class="w-full flex items-center justify-between p-3 bg-gray-800 hover:bg-gray-700 rounded-lg transition-colors duration-200">
                        <span class="text-gray-300">System Settings</span>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- System Status -->
            <div class="bg-gray-900 rounded-xl border border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-white mb-4">System Status</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Database</span>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-500/20 text-green-300">
                            Online
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">API Services</span>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-500/20 text-green-300">
                            Operational
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Storage</span>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-500/20 text-yellow-300">
                            75% Used
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Last Backup</span>
                        <span class="text-gray-300">Today, 02:00 AM</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- User Edit Modal -->
<div id="editUserModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
  <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

    <div class="inline-block align-bottom bg-gray-900 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-700">
      <form id="editUserForm" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="bg-gray-900 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
          <div class="sm:flex sm:items-start">
            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-500/10 sm:mx-0 sm:h-10 sm:w-10">
              <svg class="h-6 w-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
              </svg>
            </div>

            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
              <h3 class="text-lg leading-6 font-medium text-white" id="modal-title">
                Edit User
              </h3>

              <div class="mt-4 space-y-4">
                <!-- Name -->
                <div>
                  <label for="edit_name" class="block text-sm font-medium text-gray-300 mb-1">Name</label>
                  <input type="text" name="name" id="edit_name" required
                         class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Email -->
                <div>
                  <label for="edit_email" class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                  <input type="email" name="email" id="edit_email" required
                         class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Role -->
                <div>
                  <label for="edit_role" class="block text-sm font-medium text-gray-300 mb-1">Role</label>
                  <select name="role" id="edit_role"
                          class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                  </select>
                </div>

                <!-- Profile Photo -->
                <div>
                  <label class="block text-sm font-medium text-gray-300 mb-1">Profile Photo</label>
                  <img id="edit_profile_photo_preview" src="https://via.placeholder.com/80" alt="Profile Photo"
                       class="w-20 h-20 rounded-full mb-2 object-cover border border-gray-700">
                  <input type="file" name="profile_photo" id="edit_profile_photo" accept="image/*"
                         class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                         onchange="previewProfilePhoto(event)">
                </div>


                <!-- Password -->
<div>
    <label for="edit_password" class="block text-sm font-medium text-gray-300 mb-1">Password</label>
    <div class="relative">
        <input type="password" name="password" id="edit_password"
               placeholder="Enter new password (leave as is to keep current)"
               class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button type="button" onclick="togglePasswordVisibility()" 
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm text-gray-400 hover:text-gray-300">
            <svg id="showPasswordIcon" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            <svg id="hidePasswordIcon" class="h-4 w-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
            </svg>
        </button>
    </div>
    <p class="text-xs text-gray-400 mt-1">Leave blank or as asterisks to keep current password</p>
    <p id="plain_password_display" class="mt-1 text-xs text-red-400 font-mono"></p>
</div>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-gray-800 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
          <button type="submit"
                  class="w-full inline-flex justify-center items-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm transition-all duration-200">
            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Save Changes
          </button>
          <button type="button" onclick="closeEditModal()"
                  class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-700 shadow-sm px-4 py-2 bg-gray-900 text-base font-medium text-gray-300 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors duration-200">
            Cancel
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function previewProfilePhoto(event) {
    const reader = new FileReader();
    reader.onload = function() {
        document.getElementById('edit_profile_photo_preview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}

function openEditModal(user) {
    document.getElementById('editUserModal').classList.remove('hidden');
    document.getElementById('edit_name').value = user.name;
    document.getElementById('edit_email').value = user.email;
    document.getElementById('edit_role').value = user.role;
    document.getElementById('edit_password').value = user.password; // show hashed/plain text for admin
    document.getElementById('edit_profile_photo_preview').src = user.profile_photo_path ? `/storage/${user.profile_photo_path}` : 'https://via.placeholder.com/80';
}

function closeEditModal() {
    document.getElementById('editUserModal').classList.add('hidden');
    document.getElementById('editUserForm').reset();
    document.getElementById('edit_profile_photo_preview').src = 'https://via.placeholder.com/80';
}
</script>


@push('scripts')
<script>
    let currentUserId = null;

    function editUser(userId) {
        currentUserId = userId;
        // Fetch user data via AJAX
        fetch(`/admin/users/${userId}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('edit_name').value = data.name;
                document.getElementById('edit_email').value = data.email;
                document.getElementById('edit_role').value = data.role;
                
                // Show plain password if available, otherwise masked
                if (data.plain_password) {
                    document.getElementById('edit_password').value = data.plain_password;
                    document.getElementById('plain_password_display').innerText = 'Stored Plain Password: ' + data.plain_password;
                } else {
                    document.getElementById('edit_password').value = '********';
                    document.getElementById('plain_password_display').innerText = 'Plain password not available (old account)';
                }
                document.getElementById('edit_password').setAttribute('data-hashed', data.hashed_password);
                
                // Set profile photo preview
                if (data.profile_photo_url) {
                    document.getElementById('edit_profile_photo_preview').src = data.profile_photo_url;
                } else {
                    // Use placeholder or initials avatar
                    const name = data.name;
                    const initials = name.split(' ').map(n => n[0]).join('').toUpperCase();
                    document.getElementById('edit_profile_photo_preview').src = `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=7F9CF5&color=fff`;
                }
                
                document.getElementById('editUserModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to fetch user data');
            });
    }

    function closeEditModal() {
        document.getElementById('editUserModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
        currentUserId = null;
        // Reset form
        document.getElementById('editUserForm').reset();
        document.getElementById('plain_password_display').innerText = '';
    }

    // Handle edit form submission
    document.getElementById('editUserForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        // If password field contains only asterisks, don't send it
        const passwordInput = document.getElementById('edit_password');
        if (passwordInput.value === '********') {
            formData.delete('password');
        }
        
        // Add CSRF token manually for FormData
        formData.append('_token', document.querySelector('input[name="_token"]').value);
        formData.append('_method', 'PUT');
        
        fetch(`/admin/users/${currentUserId}`, {
            method: 'POST', // Using POST for FormData with _method override
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Failed to update user');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to update user');
        });
    });

    function deleteUser(userId) {
        if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
            fetch(`/admin/users/${userId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Failed to delete user');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to delete user');
            });
        }
    }

    // Preview profile photo when file is selected
    function previewProfilePhoto(event) {
        const reader = new FileReader();
        reader.onload = function() {
            document.getElementById('edit_profile_photo_preview').src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }

    // Close modal when clicking outside
    document.getElementById('editUserModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEditModal();
        }
    });

    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('edit_password');
        const showIcon = document.getElementById('showPasswordIcon');
        const hideIcon = document.getElementById('hidePasswordIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            showIcon.classList.add('hidden');
            hideIcon.classList.remove('hidden');
        } else {
            passwordInput.type = 'password';
            showIcon.classList.remove('hidden');
            hideIcon.classList.add('hidden');
        }
    }
</script>
@endpush
@endsection
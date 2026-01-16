@extends('layouts.admin')

@section('content')
<div class="py-3 md:py-4 lg:py-6">
    <div class="max-w-7xl mx-auto px-2 sm:px-3 md:px-4 lg:px-6 xl:px-8 2xl:px-10">
        <!-- Header -->
        <div class="mb-4 md:mb-6 lg:mb-8">
            <div class="flex flex-col xs:flex-row xs:items-center justify-between gap-3">
                <div class="mb-3 xs:mb-0">
                    <h1 class="text-xl sm:text-2xl lg:text-3xl xl:text-4xl font-bold text-white">Team Management</h1>
                    <p class="mt-1 text-xs sm:text-sm md:text-base lg:text-lg text-gray-400">Manage team values and market data</p>
                </div>
                <div class="flex flex-col xs:flex-row items-stretch xs:items-center gap-2 w-full xs:w-auto">
                    <button onclick="openAddModal()" class="w-full xs:w-auto px-3 py-2 md:px-4 md:py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-medium rounded-lg transition-colors duration-200 flex items-center justify-center gap-1 md:gap-2">
                        <i class="fas fa-plus text-xs sm:text-sm"></i>
                        <span class="truncate">Add Team</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-gray-900 rounded-xl p-4 border border-gray-700">
                <p class="text-sm text-gray-400">Total Teams</p>
                <p class="text-2xl font-bold text-white">{{ $stats['total_teams'] }}</p>
            </div>
            <div class="bg-gray-900 rounded-xl p-4 border border-gray-700">
                <p class="text-sm text-gray-400">Total Market Cap</p>
                <p class="text-2xl font-bold text-white">${{ number_format($stats['total_market_cap'] ?? 0, 2) }}</p>
            </div>
             <div class="bg-gray-900 rounded-xl p-4 border border-gray-700">
                <p class="text-sm text-gray-400">Avg Growth (30d)</p>
                <p class="text-2xl font-bold text-green-400">{{ number_format($stats['avg_growth'] ?? 0, 2) }}%</p>
            </div>
        </div>

        <!-- Table Section -->
        <div class="bg-gray-900 rounded-xl border border-gray-700 overflow-hidden mb-4">
            <div class="px-4 py-3 border-b border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-white">All Teams</h2>
                <div class="relative">
                    <input type="text" id="searchInput" placeholder="Search teams..." class="bg-gray-800 text-white text-sm rounded-lg px-3 py-1.5 border border-gray-700 focus:outline-none focus:ring-1 focus:ring-blue-500">
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Name/Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">City</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Market Value</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Share Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Growth (30d)</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700 bg-gray-900" id="teamsTableBody">
                        @foreach($teams as $team)
                        <tr class="hover:bg-gray-800/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400 font-bold text-xs">
                                        {{ substr($team->name, 0, 1) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-white">{{ $team->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $team->code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $team->city ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-white font-medium">${{ number_format($team->current_value, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-white">${{ number_format($team->avg_share_value, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $team->growth_30d >= 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $team->growth_30d >= 0 ? '+' : '' }}{{ number_format($team->growth_30d, 2) }}%
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button onclick="editTeam({{ $team->id }})" class="text-blue-400 hover:text-blue-300 mr-3">Edit</button>
                                <button onclick="deleteTeam({{ $team->id }})" class="text-red-400 hover:text-red-300">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="px-4 py-3 border-t border-gray-700">
                {{ $teams->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="teamModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeModal()"></div>
        <div class="relative bg-gray-900 rounded-xl border border-gray-700 w-full max-w-lg mx-auto transform transition-all">
            <div class="p-6">
                <h3 class="text-xl font-semibold text-white mb-4" id="modalTitle">Add Team</h3>
                <form id="teamForm" class="space-y-4">
                    @csrf
                    <input type="hidden" id="teamId" name="id">
                    <input type="hidden" id="_method" name="_method" value="POST">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Name</label>
                            <input type="text" id="name" name="name" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-1 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Code</label>
                            <input type="text" id="code" name="code" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-1 focus:ring-blue-500" required>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">City</label>
                        <input type="text" id="city" name="city" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-1 focus:ring-blue-500">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Market Value ($)</label>
                            <input type="number" step="0.01" id="current_value" name="current_value" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-1 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Share Price ($)</label>
                            <input type="number" step="0.01" id="avg_share_value" name="avg_share_value" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-1 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Growth 30d (%)</label>
                        <input type="number" step="0.01" id="growth_30d" name="growth_30d" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-1 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Description</label>
                        <textarea id="description" name="description" rows="3" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-1 focus:ring-blue-500"></textarea>
                    </div>
                    
                    <div class="flex justify-end gap-3 pt-4">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg text-sm">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm">Save Team</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function openAddModal() {
        document.getElementById('modalTitle').textContent = 'Add Team';
        document.getElementById('teamForm').reset();
        document.getElementById('teamId').value = '';
        document.getElementById('_method').value = 'POST';
        document.getElementById('teamModal').classList.remove('hidden');
    }
    
    function closeModal() {
        document.getElementById('teamModal').classList.add('hidden');
    }
    
    async function editTeam(id) {
        try {
            const response = await fetch(`/admin/teams/${id}`);
            const data = await response.json();
            
            if (data.success) {
                const team = data.team;
                document.getElementById('modalTitle').textContent = 'Edit Team';
                document.getElementById('teamId').value = team.id;
                document.getElementById('_method').value = 'PUT';
                
                document.getElementById('name').value = team.name;
                document.getElementById('code').value = team.code;
                document.getElementById('city').value = team.city || '';
                document.getElementById('current_value').value = team.current_value;
                document.getElementById('avg_share_value').value = team.avg_share_value || '';
                document.getElementById('growth_30d').value = team.growth_30d || '';
                document.getElementById('description').value = team.description || '';
                
                document.getElementById('teamModal').classList.remove('hidden');
            }
        } catch (error) {
            console.error('Error fetching team:', error);
            alert('Failed to load team details');
        }
    }
    
    async function deleteTeam(id) {
        if (!confirm('Are you sure you want to delete this team?')) return;
        
        try {
            const response = await fetch(`/admin/teams/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                window.location.reload();
            } else {
                alert('Failed to delete team: ' + data.message);
            }
        } catch (error) {
            console.error('Error deleting team:', error);
            alert('Failed to delete team');
        }
    }
    
    document.getElementById('teamForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const id = document.getElementById('teamId').value;
        const method = document.getElementById('_method').value;
        const url = id ? `/admin/teams/${id}` : '/admin/teams';
        
        const formData = new FormData(this);
        // Convert FormData to object for JSON
        const data = {};
        formData.forEach((value, key) => data[key] = value);
        
        try {
            const response = await fetch(url, {
                method: method === 'PUT' ? 'PUT' : 'POST', // Fetch API doesn't support _method field implicitly like Laravel form spoofing for non-POST
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            
            if (result.success) {
                window.location.reload();
            } else {
                alert('Error: ' + (result.message || 'Unknown error'));
            }
        } catch (error) {
            console.error('Error saving team:', error);
            alert('Failed to save team');
        }
    });

    // Search functionality
    let searchTimeout;
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            const search = this.value;
            window.location.search = search ? `?search=${search}` : '';
        }, 500);
    });
</script>
@endsection

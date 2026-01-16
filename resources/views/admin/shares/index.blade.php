@extends('layouts.admin')

@section('content')
<div class="py-3 md:py-4 lg:py-6">
    <div class="max-w-7xl mx-auto px-2 sm:px-3 md:px-4 lg:px-6 xl:px-8 2xl:px-10">
        <!-- Header -->
        <div class="mb-4 md:mb-6 lg:mb-8">
            <div class="flex flex-col xs:flex-row xs:items-center justify-between gap-3">
                <div class="mb-3 xs:mb-0">
                    <h1 class="text-xl sm:text-2xl lg:text-3xl xl:text-4xl font-bold text-white">Shares Inventory</h1>
                    <p class="mt-1 text-xs sm:text-sm md:text-base lg:text-lg text-gray-400">Manage all shares and ownership records</p>
                </div>
                <div class="flex flex-col xs:flex-row items-stretch xs:items-center gap-2 w-full xs:w-auto">
                    <button onclick="openAddModal()" class="w-full xs:w-auto px-3 py-2 md:px-4 md:py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-medium rounded-lg transition-colors duration-200 flex items-center justify-center gap-1 md:gap-2">
                        <i class="fas fa-plus text-xs sm:text-sm"></i>
                        <span class="truncate">Add Shares</span>
                    </button>
                    <button onclick="exportAllShares()" class="w-full xs:w-auto px-3 py-2 md:px-4 md:py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 text-xs sm:text-sm font-medium rounded-lg transition-colors duration-200 flex items-center justify-center gap-1 md:gap-2">
                        <i class="fas fa-download text-xs sm:text-sm"></i>
                        <span class="truncate">Export</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 lg:gap-6 mb-4 md:mb-6 lg:mb-8" id="statsContainer">
            <!-- Stats will be loaded via JavaScript -->
            <div class="col-span-full text-center py-4 text-gray-400">
                <i class="fas fa-spinner fa-spin mr-2"></i> Loading statistics...
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 md:p-4 lg:p-6 mb-4 md:mb-6">
            <form id="filterForm" class="space-y-4">
                <div class="flex flex-col lg:flex-row gap-3 md:gap-4">
                    <div class="flex-1">
                        <div class="relative">
                            <input type="text" 
                                   name="search" 
                                   id="searchInput"
                                   placeholder="Search shares, owners, or teams..." 
                                   class="w-full px-3 py-2 pl-9 md:pl-10 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm md:text-base">
                            <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-3 lg:flex lg:flex-nowrap gap-2 md:gap-3">
                        <select name="team" id="teamFilter" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none">
                            <option value="">All Teams</option>
                            <!-- Teams will be loaded via JavaScript -->
                        </select>
                        <select name="status" id="statusFilter" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="pending">Pending</option>
                            <option value="frozen">Frozen</option>
                        </select>
                        <button type="button" onclick="resetFilters()" class="w-full px-3 py-2 bg-gray-800 hover:bg-gray-700 border border-gray-700 rounded-lg text-gray-300 text-sm transition-colors duration-200 flex items-center justify-center gap-2">
                            <i class="fas fa-times"></i>
                            <span>Clear Filters</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Table Section -->
        <div class="bg-gray-900 rounded-xl border border-gray-700 overflow-hidden mb-4 md:mb-6 lg:mb-8">
            <!-- Table Header -->
            <div class="px-3 md:px-4 lg:px-6 py-3 border-b border-gray-700">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <h2 class="text-base md:text-lg lg:text-xl font-semibold text-white">All Shares</h2>
                        <span class="text-xs md:text-sm text-gray-400" id="totalSharesCount">Loading...</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="text-xs md:text-sm text-gray-400" id="paginationInfo">
                            Loading...
                        </div>
                        <select id="perPageSelect" class="px-2 py-1 bg-gray-800 border border-gray-700 rounded-lg text-white text-xs">
                            <option value="10">10 per page</option>
                            <option value="25">25 per page</option>
                            <option value="50">50 per page</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Loading State -->
            <div id="sharesLoading" class="p-8 text-center">
                <i class="fas fa-spinner fa-spin text-2xl text-blue-400 mb-2"></i>
                <p class="text-gray-400">Loading shares...</p>
            </div>
            
            <!-- Empty State -->
            <div id="sharesEmpty" class="hidden p-8 text-center">
                <i class="fas fa-inbox text-3xl text-gray-500 mb-3"></i>
                <h3 class="text-lg font-medium text-gray-300 mb-1">No shares found</h3>
                <p class="text-gray-400 mb-4">Get started by adding your first share</p>
                <button onclick="openAddModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                    <i class="fas fa-plus mr-2"></i> Add Shares
                </button>
            </div>
            
            <!-- Table Content -->
            <div id="sharesContainer" class="hidden">
                <div class="sm:hidden space-y-3 p-3" id="mobileSharesList">
                    <!-- Mobile cards will be inserted here -->
                </div>
                
                <div class="hidden sm:block overflow-x-auto" id="desktopSharesTable">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-800">
                            <tr>
                                <th scope="col" class="px-3 md:px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">
                                    <div class="flex items-center gap-1">
                                        <input type="checkbox" id="selectAll" class="rounded bg-gray-700 border-gray-600">
                                        Share ID
                                    </div>
                                </th>
                                <th scope="col" class="px-3 md:px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Team</th>
                                <th scope="col" class="hidden md:table-cell px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Owner</th>
                                <th scope="col" class="px-3 md:px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Value</th>
                                <th scope="col" class="hidden lg:table-cell px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Date</th>
                                <th scope="col" class="px-3 md:px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Status</th>
                                <th scope="col" class="px-3 md:px-4 lg:px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider whitespace-nowrap">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700" id="sharesTableBody">
                            <!-- Shares will be inserted here -->
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Pagination -->
            <div class="px-3 md:px-4 lg:px-6 py-3 border-t border-gray-700" id="paginationContainer">
                <!-- Pagination will be inserted here -->
            </div>
        </div>

        <!-- Bulk Actions -->
        <div class="bg-gray-900 rounded-xl border border-gray-700 p-3 md:p-4 lg:p-6" id="bulkActionsContainer" style="display: none;">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex-1">
                    <h3 class="text-base md:text-lg lg:text-xl font-semibold text-white mb-2">Bulk Operations</h3>
                    <p class="text-xs md:text-sm text-gray-400">
                        <span id="selectedCount">0</span> share(s) selected
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 md:gap-4">
                    <select id="bulkActionSelect" class="w-full sm:w-auto px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Select action...</option>
                        <option value="activate">Activate Selected</option>
                        <option value="freeze">Freeze Selected</option>
                        <option value="delete">Delete Selected</option>
                        <option value="export">Export Selected</option>
                    </select>
                    <div class="flex flex-col xs:flex-row gap-2 md:gap-3">
                        <button id="applyBulkAction" onclick="applyBulkAction()" class="w-full xs:w-auto px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            Apply to <span id="bulkCount">0</span> Selected
                        </button>
                        <button onclick="clearSelection()" class="w-full xs:w-auto px-3 py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 text-sm font-medium rounded-lg transition-colors duration-200">
                            Clear Selection
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Share Modal -->
<div id="addShareModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen p-2 sm:p-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeAddModal()"></div>
        <div class="relative bg-gray-900 rounded-xl border border-gray-700 w-full max-w-md md:max-w-lg lg:max-w-2xl mx-auto transform transition-all scale-95 sm:scale-100">
            <div class="p-3 sm:p-4 md:p-6">
                <div class="flex items-center justify-between mb-4 md:mb-6">
                    <div>
                        <h3 class="text-lg md:text-xl lg:text-2xl font-semibold text-white">Add New Shares</h3>
                        <p class="text-xs md:text-sm text-gray-400 mt-1">Add new shares to the inventory</p>
                    </div>
                    <button type="button" onclick="closeAddModal()" class="text-gray-400 hover:text-white p-1">
                        <i class="fas fa-times text-lg md:text-xl"></i>
                    </button>
                </div>
                
                <form id="addShareForm" class="space-y-3 md:space-y-4" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="teamName" name="team_name">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Team</label>
                            <div class="relative">
                                <select id="teamSelect" name="team_code" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm appearance-none pr-8" required>
                                    <option value="">Select Team</option>
                                    <!-- Teams will be loaded dynamically -->
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-400">
                                    <i class="fas fa-chevron-down text-sm"></i>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Number of Shares</label>
                            <div class="relative">
                                <input type="number" id="quantity" name="quantity" min="1" max="100" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" value="1" required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="text-gray-400 text-sm">shares</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Share Value ($)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-400 text-sm">$</span>
                                </div>
                                <input type="number" id="value" name="value" step="0.01" min="0" class="w-full px-3 py-2 pl-7 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" value="1250" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Owner Email (Optional)</label>
                            <div class="relative">
                                <input type="email" id="user_email" name="user_email" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" placeholder="owner@example.com" list="userSuggestions">
                                <datalist id="userSuggestions"></datalist>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Share Images</label>
                        <input type="file" name="images[]" multiple accept="image/*" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        <p class="text-xs text-gray-500 mt-1">You can upload multiple images.</p>
                    </div>

                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Notes (Optional)</label>
                        <textarea id="notes" name="notes" rows="2" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm resize-none"></textarea>
                    </div>
                    
                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 md:gap-3 pt-3 md:pt-4 border-t border-gray-700">
                        <button type="button" onclick="closeAddModal()" class="w-full sm:w-auto px-3 md:px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg transition-colors duration-200 text-sm">
                            Cancel
                        </button>
                        <button type="submit" class="w-full sm:w-auto px-3 md:px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 text-sm flex items-center justify-center gap-2">
                            <i class="fas fa-plus"></i>
                            Add Shares
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Share Modal -->
<div id="editShareModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen p-2 sm:p-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeEditModal()"></div>
        <div class="relative bg-gray-900 rounded-xl border border-gray-700 w-full max-w-md md:max-w-lg lg:max-w-2xl mx-auto transform transition-all scale-95 sm:scale-100">
            <div class="p-3 sm:p-4 md:p-6">
                <div class="flex items-center justify-between mb-4 md:mb-6">
                    <div>
                        <h3 class="text-lg md:text-xl lg:text-2xl font-semibold text-white">Edit Share</h3>
                        <p class="text-xs md:text-sm text-gray-400 mt-1">Update share information</p>
                    </div>
                    <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-white p-1">
                        <i class="fas fa-times text-lg md:text-xl"></i>
                    </button>
                </div>
                
                <form id="editShareForm" class="space-y-3 md:space-y-4" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="editShareId" name="share_id">
                    <input type="hidden" id="editTeamName" name="team_name">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Team</label>
                            <div class="relative">
                                <select id="editTeamSelect" name="team_code" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm appearance-none pr-8" required>
                                    <option value="">Select Team</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-400">
                                    <i class="fas fa-chevron-down text-sm"></i>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Share Value ($)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-400 text-sm">$</span>
                                </div>
                                <input type="number" id="editValue" name="value" step="0.01" min="0" class="w-full px-3 py-2 pl-7 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Owner Email (Optional)</label>
                            <div class="relative">
                                <input type="email" id="editUserEmail" name="user_email" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" placeholder="owner@example.com" list="editUserSuggestions">
                                <datalist id="editUserSuggestions"></datalist>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Status</label>
                            <select id="editStatus" name="status" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" required>
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                                <option value="frozen">Frozen</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Share Images</label>
                        <div id="editImagesPreview" class="flex flex-wrap gap-2 mb-2"></div>
                        <input type="file" name="images[]" multiple accept="image/*" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        <p class="text-xs text-gray-500 mt-1">Upload new images to add to the existing ones.</p>
                    </div>

                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-300 mb-1 md:mb-2">Notes (Optional)</label>
                        <textarea id="editNotes" name="notes" rows="2" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm resize-none"></textarea>
                    </div>
                    
                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 md:gap-3 pt-3 md:pt-4 border-t border-gray-700">
                        <button type="button" onclick="closeEditModal()" class="w-full sm:w-auto px-3 md:px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg transition-colors duration-200 text-sm">
                            Cancel
                        </button>
                        <button type="submit" class="w-full sm:w-auto px-3 md:px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 text-sm flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i>
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- View Share Modal -->
<div id="viewShareModal" class="fixed z-50 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen p-2 sm:p-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeViewModal()"></div>
        <div class="relative bg-gray-900 rounded-xl border border-gray-700 w-full max-w-md md:max-w-lg lg:max-w-2xl mx-auto transform transition-all scale-95 sm:scale-100">
            <div class="p-3 sm:p-4 md:p-6">
                <div class="flex items-center justify-between mb-4 md:mb-6">
                    <div>
                        <h3 class="text-lg md:text-xl lg:text-2xl font-semibold text-white">Share Details</h3>
                        <p class="text-xs md:text-sm text-gray-400 mt-1">View complete share information</p>
                    </div>
                    <button type="button" onclick="closeViewModal()" class="text-gray-400 hover:text-white p-1">
                        <i class="fas fa-times text-lg md:text-xl"></i>
                    </button>
                </div>
                
                <div class="space-y-4 md:space-y-6">
                    <!-- Share ID & Status -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3 md:p-4 bg-gray-800/50 rounded-lg border border-gray-700">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-blue-500/10 rounded-lg" id="viewImageThumbnail">
                                <i class="fas fa-hockey-puck text-blue-400 text-lg"></i>
                            </div>
                            <div>
                                <h4 class="text-sm md:text-base font-medium text-white" id="viewShareId">SHARE-001</h4>
                                <p class="text-xs text-gray-400">Share ID</p>
                            </div>
                        </div>
                        <div>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full" id="viewStatus">Active</span>
                        </div>
                    </div>
                    
                    <!-- Images Gallery -->
                    <div id="viewImagesGallery" class="grid grid-cols-2 sm:grid-cols-3 gap-2 hidden">
                        <!-- Images will be inserted here -->
                    </div>
                    
                    <!-- Main Details Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                        <!-- Team Information -->
                        <div class="bg-gray-800/30 rounded-lg p-3 md:p-4 border border-gray-700">
                            <h4 class="text-sm font-medium text-gray-300 mb-3 flex items-center gap-2">
                                <i class="fas fa-users text-blue-400"></i>
                                Team Information
                            </h4>
                            <div class="space-y-2">
                                <div>
                                    <p class="text-xs text-gray-400">Team Code</p>
                                    <p class="text-sm font-medium text-white" id="viewTeamCode">NYR</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Team Name</p>
                                    <p class="text-sm font-medium text-white" id="viewTeamName">New York Rangers</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Financial Information -->
                        <div class="bg-gray-800/30 rounded-lg p-3 md:p-4 border border-gray-700">
                            <h4 class="text-sm font-medium text-gray-300 mb-3 flex items-center gap-2">
                                <i class="fas fa-dollar-sign text-green-400"></i>
                                Financial Information
                            </h4>
                            <div class="space-y-2">
                                <div>
                                    <p class="text-xs text-gray-400">Share Value</p>
                                    <p class="text-lg font-bold text-white" id="viewValue">$1,250.00</p>
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-gray-700">
                                    <div>
                                        <p class="text-xs text-gray-400">Purchase Date</p>
                                        <p class="text-sm font-medium text-white" id="viewPurchaseDate">Jan 15, 2024</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Owner Information -->
                        <div class="bg-gray-800/30 rounded-lg p-3 md:p-4 border border-gray-700">
                            <h4 class="text-sm font-medium text-gray-300 mb-3 flex items-center gap-2">
                                <i class="fas fa-user text-purple-400"></i>
                                Owner Information
                            </h4>
                            <div class="space-y-2">
                                <div>
                                    <p class="text-xs text-gray-400">Owner Email</p>
                                    <p class="text-sm font-medium text-white" id="viewOwnerEmail">john@example.com</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Owner Name</p>
                                    <p class="text-sm font-medium text-white" id="viewOwnerName">John Doe</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dates -->
                        <div class="bg-gray-800/30 rounded-lg p-3 md:p-4 border border-gray-700">
                            <h4 class="text-sm font-medium text-gray-300 mb-3 flex items-center gap-2">
                                <i class="fas fa-calendar text-yellow-400"></i>
                                Dates
                            </h4>
                            <div class="space-y-2">
                                <div>
                                    <p class="text-xs text-gray-400">Created Date</p>
                                    <p class="text-sm font-medium text-white" id="viewCreatedAt">Jan 15, 2024 10:30 AM</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Last Updated</p>
                                    <p class="text-sm font-medium text-white" id="viewUpdatedAt">Jan 15, 2024 10:30 AM</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notes Section -->
                    <div class="bg-gray-800/30 rounded-lg p-3 md:p-4 border border-gray-700">
                        <h4 class="text-sm font-medium text-gray-300 mb-3 flex items-center gap-2">
                            <i class="fas fa-sticky-note text-gray-400"></i>
                            Notes
                        </h4>
                        <div class="min-h-[60px]">
                            <p class="text-sm text-gray-300" id="viewNotes">No notes available for this share.</p>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex flex-col sm:flex-row justify-end gap-2 md:gap-3 pt-4 border-t border-gray-700">
                        <button onclick="closeViewModal()" class="w-full sm:w-auto px-3 md:px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg transition-colors duration-200 text-sm">
                            Close
                        </button>
                        <button onclick="editCurrentShare()" class="w-full sm:w-auto px-3 md:px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 text-sm flex items-center justify-center gap-2">
                            <i class="fas fa-edit"></i>
                            Edit Share
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Global variables
let currentPage = 1;
let perPage = 10;
let totalShares = 0;
let selectedShares = new Set();
let currentFilters = {};
let currentViewShareId = null; // Store the currently viewed share ID

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadTeams();
    loadStats();
    loadShares();
    setupEventListeners();
});

// Setup event listeners
function setupEventListeners() {
    // Search input with debounce
    let searchTimeout;
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentFilters.search = this.value;
            currentPage = 1;
            loadShares();
        }, 500);
    });

    // Filter changes
    document.getElementById('teamFilter').addEventListener('change', function() {
        currentFilters.team = this.value;
        currentPage = 1;
        loadShares();
    });

    document.getElementById('statusFilter').addEventListener('change', function() {
        currentFilters.status = this.value;
        currentPage = 1;
        loadShares();
    });

    // Per page change
    document.getElementById('perPageSelect').addEventListener('change', function() {
        perPage = parseInt(this.value);
        currentPage = 1;
        loadShares();
    });

    // Select all checkbox
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.share-checkbox');
        checkboxes.forEach(cb => {
            cb.checked = this.checked;
            if (this.checked) {
                selectedShares.add(cb.value);
            } else {
                selectedShares.delete(cb.value);
            }
        });
        updateBulkActions();
    });

    // User email autocomplete
    document.getElementById('user_email').addEventListener('input', function() {
        if (this.value.length > 2) {
            searchUsers(this.value);
        }
    });

    document.getElementById('editUserEmail').addEventListener('input', function() {
        if (this.value.length > 2) {
            searchUsers(this.value, 'editUserSuggestions');
        }
    });

    // Update team name when team select changes
    document.getElementById('teamSelect').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const teamName = selectedOption ? selectedOption.dataset.teamName : '';
        document.getElementById('teamName').value = teamName;
    });

    document.getElementById('editTeamSelect').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const teamName = selectedOption ? selectedOption.dataset.teamName : '';
        document.getElementById('editTeamName').value = teamName;
    });
}

// Load shares data
async function loadShares() {
    try {
        showLoading();
        
        const params = new URLSearchParams({
            page: currentPage,
            per_page: perPage,
            ...currentFilters
        });

        const response = await fetch(`/admin/shares?${params}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const text = await response.text();
        console.log('Raw response text (first 200 chars):', text.substring(0, 200));
        
        // Try to parse as JSON
        const data = JSON.parse(text);
        
        if (data.shares.data.length > 0) {
            renderShares(data.shares);
            renderPagination(data.shares);
            hideEmptyState();
        } else {
            showEmptyState();
        }

        totalShares = data.shares.total;
        updateTotalCount();

    } catch (error) {
        console.error('Error loading shares:', error);
        
        if (error instanceof SyntaxError) {
            alert('Server returned invalid JSON. Please check if the endpoint exists and returns proper JSON.');
        } else {
            alert('Failed to load shares. Please try again.');
        }
    } finally {
        hideLoading();
    }
}

// Render shares in table
function renderShares(sharesData) {
    const shares = sharesData.data;
    const tbody = document.getElementById('sharesTableBody');
    const mobileList = document.getElementById('mobileSharesList');
    
    // Clear existing content
    tbody.innerHTML = '';
    mobileList.innerHTML = '';
    
    // Render each share
    shares.forEach(share => {
        // Desktop table row
        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-800/50 transition-colors duration-150 group';
        row.innerHTML = `
            <td class="px-3 md:px-4 lg:px-6 py-3 whitespace-nowrap">
                <div class="flex items-center gap-2">
                    <input type="checkbox" 
                           value="${share.id}" 
                           class="share-checkbox rounded bg-gray-700 border-gray-600 group-hover:border-gray-500"
                           onchange="toggleShareSelection(${share.id})">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10 md:h-12 md:w-12 rounded-lg bg-gray-700 overflow-hidden flex items-center justify-center">
                            ${share.images && share.images.length > 0 
                                ? `<img src="/storage/${share.images[0]}" alt="Share" class="h-full w-full object-cover">`
                                : `<i class="fas fa-hockey-puck text-blue-400 text-xs md:text-sm"></i>`
                            }
                        </div>
                        <div class="ml-2 md:ml-4">
                            <div class="text-xs md:text-sm font-medium text-white whitespace-nowrap">${share.share_id}</div>
                        </div>
                    </div>
                </div>
            </td>
            <td class="px-3 md:px-4 lg:px-6 py-3 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="flex-shrink-0 h-5 w-5 md:h-6 md:w-6 rounded-full bg-red-500 flex items-center justify-center text-xs font-bold text-white">
                        ${share.team_code.charAt(0)}
                    </div>
                    <div class="ml-2">
                        <div class="text-xs md:text-sm font-medium text-white">${share.team_code}</div>
                        <div class="text-xs text-gray-400 hidden md:block">${share.team_name}</div>
                    </div>
                </div>
            </td>
            <td class="hidden md:table-cell px-4 lg:px-6 py-3 whitespace-nowrap">
                <div class="text-xs md:text-sm text-gray-300 truncate max-w-[120px] lg:max-w-[180px] xl:max-w-none">
                    ${share.user ? share.user.email : 'Unassigned'}
                </div>
            </td>
            <td class="px-3 md:px-4 lg:px-6 py-3 whitespace-nowrap">
                <div class="text-xs md:text-sm font-medium text-white">$${parseFloat(share.value).toFixed(2)}</div>
            </td>
            <td class="hidden lg:table-cell px-6 py-3 whitespace-nowrap text-xs md:text-sm text-gray-300">
                ${new Date(share.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}
            </td>
            <td class="px-3 md:px-4 lg:px-6 py-3 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${share.status === 'active' ? 'green' : share.status === 'pending' ? 'yellow' : 'red'}-500/20 text-${share.status === 'active' ? 'green' : share.status === 'pending' ? 'yellow' : 'red'}-300">
                    ${share.status.charAt(0).toUpperCase() + share.status.slice(1)}
                </span>
            </td>
            <td class="px-3 md:px-4 lg:px-6 py-3 whitespace-nowrap text-xs md:text-sm font-medium">
                <div class="flex items-center gap-1 md:gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-150">
                    <button onclick="viewShare(${share.id})" class="text-blue-400 hover:text-blue-300 p-1.5 rounded-lg hover:bg-blue-500/10" title="View details">
                        <i class="fas fa-eye text-xs md:text-sm"></i>
                    </button>
                    <button onclick="editShare(${share.id})" class="text-green-400 hover:text-green-300 p-1.5 rounded-lg hover:bg-green-500/10" title="Edit share">
                        <i class="fas fa-edit text-xs md:text-sm"></i>
                    </button>
                    <button onclick="deleteShare(${share.id})" class="text-red-400 hover:text-red-300 p-1.5 rounded-lg hover:bg-red-500/10" title="Remove share">
                        <i class="fas fa-trash text-xs md:text-sm"></i>
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
        
        // Mobile card
        const card = document.createElement('div');
        card.className = 'bg-gray-800/50 rounded-lg p-3 border border-gray-700 hover:bg-gray-800 transition-colors duration-150';
        card.innerHTML = `
            <div class="flex items-start justify-between mb-2">
                <div class="flex items-center flex-1 min-w-0">
                    <div class="p-1.5 rounded-lg bg-blue-500/10 mr-2 flex-shrink-0">
                        <i class="fas fa-hockey-puck text-blue-400 text-sm"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-medium text-white truncate">${share.share_id}</div>
                        <div class="text-xs text-gray-400 truncate">$${parseFloat(share.value).toFixed(2)} • ${share.team_code}</div>
                    </div>
                </div>
                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-${share.status === 'active' ? 'green' : share.status === 'pending' ? 'yellow' : 'red'}-500/20 text-${share.status === 'active' ? 'green' : share.status === 'pending' ? 'yellow' : 'red'}-300 flex-shrink-0">
                    ${share.status.charAt(0).toUpperCase() + share.status.slice(1)}
                </span>
            </div>
            
            <div class="grid grid-cols-2 gap-2 text-xs mb-3">
                <div class="truncate">
                    <div class="text-gray-400 truncate">Owner</div>
                    <div class="text-white truncate">${share.user ? share.user.email : 'Unassigned'}</div>
                </div>
                <div>
                    <div class="text-gray-400">Date</div>
                    <div class="text-white">${new Date(share.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric' })}</div>
                </div>
            </div>
            
            <div class="flex items-center justify-between pt-2 border-t border-gray-700">
                <div class="text-xs text-gray-400 flex items-center">
                    <i class="fas fa-user mr-1"></i>
                    ${share.user ? share.user.name || 'Owner' : 'Unassigned'}
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="viewShare(${share.id})" class="text-blue-400 hover:text-blue-300 p-1.5 rounded-lg hover:bg-blue-500/10" title="View">
                        <i class="fas fa-eye text-xs"></i>
                    </button>
                    <button onclick="editShare(${share.id})" class="text-green-400 hover:text-green-300 p-1.5 rounded-lg hover:bg-green-500/10" title="Edit">
                        <i class="fas fa-edit text-xs"></i>
                    </button>
                    <button onclick="deleteShare(${share.id})" class="text-red-400 hover:text-red-300 p-1.5 rounded-lg hover:bg-red-500/10" title="Delete">
                        <i class="fas fa-trash text-xs"></i>
                    </button>
                </div>
            </div>
        `;
        mobileList.appendChild(card);
    });
    
    document.getElementById('sharesContainer').classList.remove('hidden');
}

// Render pagination
function renderPagination(sharesData) {
    const container = document.getElementById('paginationContainer');
    const { current_page, last_page, from, to, total } = sharesData;
    
    container.innerHTML = `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="text-xs md:text-sm text-gray-400">
                    Showing <span class="text-white font-medium">${from}-${to}</span> of <span class="text-white font-medium">${total}</span>
                </div>
            </div>
            <div class="flex items-center justify-center sm:justify-normal">
                <nav class="flex items-center gap-1" aria-label="Pagination">
                    <button onclick="changePage(${current_page - 1})" ${current_page === 1 ? 'disabled' : ''} 
                            class="p-1.5 md:p-2 bg-gray-800 hover:bg-gray-700 rounded-lg text-gray-300 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span class="sr-only">Previous</span>
                        <i class="fas fa-chevron-left text-xs md:text-sm"></i>
                    </button>
                    
                    <div class="hidden xs:flex items-center gap-1">
                        ${generatePaginationLinks(current_page, last_page)}
                    </div>
                    
                    <div class="xs:hidden flex items-center">
                        <span class="text-xs text-gray-400 px-2">Page ${current_page} of ${last_page}</span>
                    </div>
                    
                    <button onclick="changePage(${current_page + 1})" ${current_page === last_page ? 'disabled' : ''} 
                            class="p-1.5 md:p-2 bg-gray-800 hover:bg-gray-700 rounded-lg text-gray-300 transition-colors duration-200">
                        <span class="sr-only">Next</span>
                        <i class="fas fa-chevron-right text-xs md:text-sm"></i>
                    </button>
                </nav>
            </div>
        </div>
    `;
    
    document.getElementById('paginationInfo').textContent = `Page ${current_page} of ${last_page}`;
}

function generatePaginationLinks(current, last) {
    let links = '';
    const maxVisible = 5;
    
    if (last <= maxVisible) {
        // Show all pages
        for (let i = 1; i <= last; i++) {
            links += `<button onclick="changePage(${i})" class="p-1.5 md:p-2 ${i === current ? 'bg-blue-600 text-white' : 'bg-gray-800 hover:bg-gray-700 text-gray-300'} rounded-lg text-xs md:text-sm min-w-[32px]">${i}</button>`;
        }
    } else {
        // Show first, some middle, and last pages
        links += `<button onclick="changePage(1)" class="p-1.5 md:p-2 ${1 === current ? 'bg-blue-600 text-white' : 'bg-gray-800 hover:bg-gray-700 text-gray-300'} rounded-lg text-xs md:text-sm min-w-[32px]">1</button>`;
        
        if (current > 3) {
            links += '<span class="text-gray-500 px-1">...</span>';
        }
        
        const start = Math.max(2, current - 1);
        const end = Math.min(last - 1, current + 1);
        
        for (let i = start; i <= end; i++) {
            links += `<button onclick="changePage(${i})" class="p-1.5 md:p-2 ${i === current ? 'bg-blue-600 text-white' : 'bg-gray-800 hover:bg-gray-700 text-gray-300'} rounded-lg text-xs md:text-sm min-w-[32px]">${i}</button>`;
        }
        
        if (current < last - 2) {
            links += '<span class="text-gray-500 px-1">...</span>';
        }
        
        links += `<button onclick="changePage(${last})" class="p-1.5 md:p-2 ${last === current ? 'bg-blue-600 text-white' : 'bg-gray-800 hover:bg-gray-700 text-gray-300'} rounded-lg text-xs md:text-sm min-w-[32px]">${last}</button>`;
    }
    
    return links;
}

// Change page
function changePage(page) {
    currentPage = page;
    loadShares();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Load teams for dropdown
async function loadTeams() {
    try {
        const response = await fetch('/admin/shares/teams');
        const data = await response.json();
        
        if (data.success) {
            const teamSelect = document.getElementById('teamSelect');
            const teamFilter = document.getElementById('teamFilter');
            const editTeamSelect = document.getElementById('editTeamSelect');
            
            // Clear existing options (except first option)
            teamSelect.innerHTML = '<option value="">Select Team</option>';
            teamFilter.innerHTML = '<option value="">All Teams</option>';
            editTeamSelect.innerHTML = '<option value="">Select Team</option>';
            
            data.teams.forEach(team => {
                // Add to main team select
                const option = document.createElement('option');
                option.value = team.team_code;
                option.textContent = `${team.team_code} - ${team.team_name}`;
                option.dataset.teamName = team.team_name;
                teamSelect.appendChild(option);
                
                // Add to filter
                const filterOption = document.createElement('option');
                filterOption.value = team.team_code;
                filterOption.textContent = `${team.team_code} - ${team.team_name}`;
                filterOption.dataset.teamName = team.team_name;
                teamFilter.appendChild(filterOption);
                
                // Add to edit select
                const editOption = document.createElement('option');
                editOption.value = team.team_code;
                editOption.textContent = `${team.team_code} - ${team.team_name}`;
                editOption.dataset.teamName = team.team_name;
                editTeamSelect.appendChild(editOption);
            });
        }
    } catch (error) {
        console.error('Error loading teams:', error);
    }
}

// Load statistics
async function loadStats() {
    try {
        const response = await fetch('/admin/shares/stats');
        const data = await response.json();
        
        if (data.success) {
            const stats = data.stats;
            const container = document.getElementById('statsContainer');
            
            const statsConfig = [
                { icon: 'boxes', color: 'blue', label: 'Total Shares', value: stats.total_shares.toLocaleString() },
                { icon: 'check-circle', color: 'green', label: 'Active Shares', value: stats.active_shares.toLocaleString() },
                { icon: 'clock', color: 'yellow', label: 'Pending', value: stats.pending_shares.toLocaleString() },
                { icon: 'dollar-sign', color: 'purple', label: 'Total Value', value: `$${stats.total_value.toLocaleString()}` }
            ];
            
            container.innerHTML = statsConfig.map(stat => `
                <div class="bg-gray-900 rounded-xl p-3 md:p-4 lg:p-6 border border-gray-700 hover:border-${stat.color}-500/30 transition-all duration-200 hover:scale-[1.02]">
                    <div class="flex items-center">
                        <div class="p-1.5 md:p-2 lg:p-3 rounded-lg bg-${stat.color}-500/10 flex-shrink-0">
                            <i class="fas fa-${stat.icon} text-${stat.color}-400 text-sm md:text-base lg:text-lg xl:text-xl"></i>
                        </div>
                        <div class="ml-2 md:ml-3 lg:ml-4 flex-1 min-w-0">
                            <p class="text-xs md:text-sm lg:text-base text-gray-400 truncate">${stat.label}</p>
                            <p class="text-lg md:text-xl lg:text-2xl xl:text-3xl font-semibold text-white truncate">${stat.value}</p>
                        </div>
                    </div>
                </div>
            `).join('');
        }
    } catch (error) {
        console.error('Error loading stats:', error);
    }
}

// Search users for autocomplete
async function searchUsers(query, target = 'userSuggestions') {
    try {
        const response = await fetch(`/admin/shares/search-users?q=${encodeURIComponent(query)}`);
        const data = await response.json();
        
        if (data.success) {
            const datalist = document.getElementById(target);
            datalist.innerHTML = '';
            
            data.users.forEach(user => {
                const option = document.createElement('option');
                option.value = user.email;
                option.textContent = `${user.name} (${user.email})`;
                datalist.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Error searching users:', error);
    }
}

// View share details in modal
async function viewShare(shareId) {
    try {
        currentViewShareId = shareId;
        
        const response = await fetch(`/admin/shares/${shareId}`);
        const data = await response.json();
        
        if (data.success) {
            const share = data.share;
            
            // Format dates
            const createdDate = new Date(share.created_at);
            const updatedDate = new Date(share.updated_at);
            const purchaseDate = share.purchase_date ? new Date(share.purchase_date) : null;
            
            // Populate modal with data
            document.getElementById('viewShareId').textContent = share.share_id;
            document.getElementById('viewStatus').textContent = share.status.charAt(0).toUpperCase() + share.status.slice(1);
            document.getElementById('viewStatus').className = `px-3 py-1 text-xs font-semibold rounded-full ${getStatusClass(share.status)}`;
            
            // Handle image thumbnail
            const thumbnailContainer = document.getElementById('viewImageThumbnail');
            if (share.images && share.images.length > 0) {
                thumbnailContainer.innerHTML = `<img src="/storage/${share.images[0]}" class="h-10 w-10 object-cover rounded-lg">`;
            } else {
                thumbnailContainer.innerHTML = `<i class="fas fa-hockey-puck text-blue-400 text-lg"></i>`;
            }

            // Handle images gallery
            const gallery = document.getElementById('viewImagesGallery');
            gallery.innerHTML = '';
            if (share.images && share.images.length > 0) {
                gallery.classList.remove('hidden');
                share.images.forEach(img => {
                    gallery.innerHTML += `
                        <div class="aspect-square rounded-lg overflow-hidden border border-gray-700">
                            <img src="/storage/${img}" class="h-full w-full object-cover">
                        </div>
                    `;
                });
            } else {
                gallery.classList.add('hidden');
            }

            document.getElementById('viewTeamCode').textContent = share.team_code;
            document.getElementById('viewTeamName').textContent = share.team_name;
            document.getElementById('viewValue').textContent = `$${parseFloat(share.value).toFixed(2)}`;
            document.getElementById('viewPurchaseDate').textContent = purchaseDate ? purchaseDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : 'N/A';
            
            document.getElementById('viewOwnerEmail').textContent = share.user?.email || 'Unassigned';
            document.getElementById('viewOwnerName').textContent = share.user?.name || 'N/A';
            
            document.getElementById('viewCreatedAt').textContent = createdDate.toLocaleString('en-US', { 
                month: 'short', 
                day: 'numeric', 
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            
            document.getElementById('viewUpdatedAt').textContent = updatedDate.toLocaleString('en-US', { 
                month: 'short', 
                day: 'numeric', 
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            
            document.getElementById('viewNotes').textContent = share.notes || 'No notes available for this share.';
            
            openViewModal();
        }
    } catch (error) {
        console.error('Error loading share details:', error);
        alert('Failed to load share details.');
    }
}

// Helper function to get status CSS class
function getStatusClass(status) {
    switch(status) {
        case 'active':
            return 'bg-green-500/20 text-green-300';
        case 'pending':
            return 'bg-yellow-500/20 text-yellow-300';
        case 'frozen':
            return 'bg-red-500/20 text-red-300';
        default:
            return 'bg-gray-500/20 text-gray-300';
    }
}

// Edit current viewed share
function editCurrentShare() {
    if (currentViewShareId) {
        closeViewModal();
        setTimeout(() => {
            editShare(currentViewShareId);
        }, 300);
    }
}

// Add share
document.getElementById('addShareForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Adding...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch('/admin/shares', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(data.message);
            closeAddModal();
            resetForm(this);
            loadStats();
            loadShares();
        } else {
            let errorMessage = data.message || 'Failed to add shares';
            if (data.errors) {
                errorMessage += '\n' + Object.values(data.errors).flat().join('\n');
            }
            alert(errorMessage);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to add shares. Please try again.');
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});

// Edit share
async function editShare(shareId) {
    try {
        const response = await fetch(`/admin/shares/${shareId}`);
        const data = await response.json();
        
        if (data.success) {
            const share = data.share;
            
            document.getElementById('editShareId').value = share.id;
            document.getElementById('editTeamSelect').value = share.team_code;
            document.getElementById('editValue').value = share.value;
            document.getElementById('editUserEmail').value = share.user?.email || '';
            document.getElementById('editStatus').value = share.status;
            document.getElementById('editNotes').value = share.notes || '';
            document.getElementById('editTeamName').value = share.team_name;
            
            // Images preview in edit
            const preview = document.getElementById('editImagesPreview');
            preview.innerHTML = '';
            if (share.images && share.images.length > 0) {
                share.images.forEach(img => {
                    preview.innerHTML += `
                        <div class="relative h-16 w-16 rounded-lg overflow-hidden border border-gray-700 group">
                            <img src="/storage/${img}" class="h-full w-full object-cover">
                            <input type="hidden" name="existing_images[]" value="${img}">
                            <button type="button" onclick="this.parentElement.remove()" class="absolute inset-0 bg-red-500/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <i class="fas fa-trash text-white text-xs"></i>
                            </button>
                        </div>
                    `;
                });
            }
            
            // Update the team name data attribute
            const editTeamSelect = document.getElementById('editTeamSelect');
            const options = editTeamSelect.options;
            for (let i = 0; i < options.length; i++) {
                if (options[i].value === share.team_code) {
                    options[i].dataset.teamName = share.team_name;
                    break;
                }
            }
            
            openEditModal();
        }
    } catch (error) {
        console.error('Error loading share:', error);
        alert('Failed to load share details.');
    }
}

// Edit share form submission
document.getElementById('editShareForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const shareId = document.getElementById('editShareId').value;
    const formData = new FormData(this);
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch(`/admin/shares/${shareId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'X-HTTP-Method-Override': 'PUT',
                'Accept': 'application/json',
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(data.message);
            closeEditModal();
            loadStats();
            loadShares();
        } else {
            let errorMessage = data.message || 'Failed to update share';
            if (data.errors) {
                errorMessage += '\n' + Object.values(data.errors).flat().join('\n');
            }
            alert(errorMessage);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to update share. Please try again.');
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});

// Delete share
async function deleteShare(shareId) {
    if (!confirm('Are you sure you want to delete this share? This action cannot be undone.')) {
        return;
    }
    
    try {
        const response = await fetch(`/admin/shares/${shareId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(data.message);
            loadStats();
            loadShares();
            selectedShares.delete(shareId.toString());
            updateBulkActions();
        } else {
            alert(data.message || 'Failed to delete share');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to delete share. Please try again.');
    }
}

// Export all shares
async function exportAllShares() {
    try {
        const response = await fetch('/admin/shares/export-all', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
        });
        
        if (response.ok) {
            const blob = await response.blob();
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `shares_export_${new Date().toISOString().split('T')[0]}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        } else {
            const data = await response.json();
            alert(data.message || 'Failed to export shares');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to export shares. Please try again.');
    }
}

// Bulk actions
function toggleShareSelection(shareId) {
    const id = shareId.toString();
    const checkbox = document.querySelector(`.share-checkbox[value="${id}"]`);
    
    if (checkbox.checked) {
        selectedShares.add(id);
    } else {
        selectedShares.delete(id);
        document.getElementById('selectAll').checked = false;
    }
    
    updateBulkActions();
}

function updateBulkActions() {
    const count = selectedShares.size;
    const bulkContainer = document.getElementById('bulkActionsContainer');
    const selectedCount = document.getElementById('selectedCount');
    const bulkCount = document.getElementById('bulkCount');
    const applyBtn = document.getElementById('applyBulkAction');
    
    selectedCount.textContent = count;
    bulkCount.textContent = count;
    
    if (count > 0) {
        bulkContainer.style.display = 'block';
        applyBtn.disabled = false;
    } else {
        bulkContainer.style.display = 'none';
        applyBtn.disabled = true;
    }
}

function clearSelection() {
    selectedShares.clear();
    document.querySelectorAll('.share-checkbox').forEach(cb => cb.checked = false);
    document.getElementById('selectAll').checked = false;
    updateBulkActions();
}

async function applyBulkAction() {
    const action = document.getElementById('bulkActionSelect').value;
    
    if (!action) {
        alert('Please select an action.');
        return;
    }
    
    if (!confirm(`Are you sure you want to ${action} ${selectedShares.size} share(s)?`)) {
        return;
    }
    
    try {
        const response = await fetch('/admin/shares/bulk-action', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: action,
                share_ids: Array.from(selectedShares)
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(data.message);
            clearSelection();
            loadStats();
            loadShares();
        } else {
            alert(data.message || 'Failed to perform bulk action');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to perform bulk action. Please try again.');
    }
}

// Reset filters
function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('teamFilter').value = '';
    document.getElementById('statusFilter').value = '';
    currentFilters = {};
    currentPage = 1;
    loadShares();
}

// UI helper functions
function showLoading() {
    document.getElementById('sharesLoading').classList.remove('hidden');
    document.getElementById('sharesContainer').classList.add('hidden');
    document.getElementById('sharesEmpty').classList.add('hidden');
}

function hideLoading() {
    document.getElementById('sharesLoading').classList.add('hidden');
}

function showEmptyState() {
    document.getElementById('sharesEmpty').classList.remove('hidden');
    document.getElementById('sharesContainer').classList.add('hidden');
}

function hideEmptyState() {
    document.getElementById('sharesEmpty').classList.add('hidden');
}

function updateTotalCount() {
    document.getElementById('totalSharesCount').textContent = `${totalShares.toLocaleString()} total shares`;
}

function resetForm(form) {
    form.reset();
    document.getElementById('quantity').value = 1;
    document.getElementById('value').value = 1250;
    document.getElementById('teamName').value = '';
}

// Modal functions
function openAddModal() {
    document.getElementById('addShareModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    setTimeout(() => {
        document.querySelector('#addShareModal .transform').classList.remove('scale-95');
    }, 10);
}

function closeAddModal() {
    document.querySelector('#addShareModal .transform').classList.add('scale-95');
    setTimeout(() => {
        document.getElementById('addShareModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }, 150);
}

function openEditModal() {
    document.getElementById('editShareModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    setTimeout(() => {
        document.querySelector('#editShareModal .transform').classList.remove('scale-95');
    }, 10);
}

function closeEditModal() {
    document.querySelector('#editShareModal .transform').classList.add('scale-95');
    setTimeout(() => {
        document.getElementById('editShareModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }, 150);
}

function openViewModal() {
    document.getElementById('viewShareModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    setTimeout(() => {
        document.querySelector('#viewShareModal .transform').classList.remove('scale-95');
    }, 10);
}

function closeViewModal() {
    document.querySelector('#viewShareModal .transform').classList.add('scale-95');
    setTimeout(() => {
        document.getElementById('viewShareModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
        currentViewShareId = null;
    }, 150);
}

// Close modals when clicking outside
document.getElementById('addShareModal').addEventListener('click', function(e) {
    if (e.target === this) closeAddModal();
});

document.getElementById('editShareModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});

document.getElementById('viewShareModal').addEventListener('click', function(e) {
    if (e.target === this) closeViewModal();
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        if (!document.getElementById('addShareModal').classList.contains('hidden')) {
            closeAddModal();
        }
        if (!document.getElementById('editShareModal').classList.contains('hidden')) {
            closeEditModal();
        }
        if (!document.getElementById('viewShareModal').classList.contains('hidden')) {
            closeViewModal();
        }
    }
});
</script>
@endpush

@endsection
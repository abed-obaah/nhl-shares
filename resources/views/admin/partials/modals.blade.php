<!-- Edit User Modal -->
<div id="editUserModal" class="fixed inset-0 z-50 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
  <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="AdminModal.closeEditModal()"></div>
    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

    <div class="inline-block align-bottom bg-gray-900 rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-700">
      <div class="px-6 py-4 bg-gray-900">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-white" id="modal-title">Edit Users</h3>
          <button type="button" onclick="AdminModal.closeEditModal()" class="text-gray-400 hover:text-white">
            <i class="fas fa-times"></i>
          </button>
        </div>

        <form id="editUserForm" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="space-y-4">
            <!-- Name -->
            <div>
              <label for="edit_name" class="block text-sm font-medium text-gray-300 mb-2">Name</label>
              <input type="text" name="name" id="edit_name" required
                     class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- Email -->
            <div>
              <label for="edit_email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
              <input type="email" name="email" id="edit_email" required
                     class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- Role -->
            <div>
              <label for="edit_role" class="block text-sm font-medium text-gray-300 mb-2">Role</label>
              <select name="role" id="edit_role"
                      class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="user">User</option>
                <option value="admin">Admin</option>
              </select>
            </div>

            <!-- Profile Photo -->
            <div>
              <label class="block text-sm font-medium text-gray-300 mb-2">Profile Photo</label>
              <img id="edit_profile_photo_preview" src="" alt="Profile Photo"
                   class="w-20 h-20 rounded-full mb-2 object-cover border border-gray-700">
              <input type="file" name="profile_photo" id="edit_profile_photo"
                     accept="image/*"
                     class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                     onchange="AdminModal.previewProfilePhoto(event)">
            </div>

            <!-- Password -->
            <div>
              <label for="edit_password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
              <input type="text" name="password" id="edit_password"
                     placeholder="Enter new password"
                     class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

          </div>

          <!-- Buttons -->
          <div class="mt-6 flex justify-end space-x-3">
            <button type="button" onclick="AdminModal.closeEditModal()"
                    class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded-lg transition-colors duration-200">
              Cancel
            </button>
            <button type="submit"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200">
              Save Changes
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

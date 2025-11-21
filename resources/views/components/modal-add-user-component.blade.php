    <!-- Modal Statrt -->

    <div id="createUserModal" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40">
        <div class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6">
            
            <!-- Header -->
            <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-[18px] font-[700] text-[#1D384F]">Create New User</h3>
                <p class="text-sm text-gray-500">Add a new user to the system</p>
            </div>
            <button type="button" data-modal-hide="createUserModal" 
                    class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" 
                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            </div>

            <!-- Form -->
            <form class="space-y-4 my-3" id="submitForm">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                <input type="text" name="name" placeholder="Enter full name" class="w-full bg-[#F1F5F9] text-[#1D384F] border border-black/20 rounded-[8px] !p-2 focus:outline-none focus:ring-0">
                <small class="err name_err text-red-500"></small>

            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                <input type="email" placeholder="user@example.com" name="email"
                    class="w-full bg-[#F1F5F9] text-[#1D384F] border border-black/20 rounded-[8px] !p-2 focus:outline-none focus:ring-0">
                    <small class="err email_err text-red-500"></small>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
                <select name="role_id" class="w-full bg-[#F1F5F9] text-[#1D384F] border border-black/20 rounded-[8px] !p-2 focus:outline-none focus:ring-0 select2">
                <option value="">Select role</option>
                @foreach ($roles as $role)
                     <option value="{{ $role->name }}">{{ $role->name }}</option>
                @endforeach
                </select>
                <small class="err role_id_err text-red-500"></small>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department *</label>
                <input type="text" name="department" placeholder="e.g., IT Department"
                    class="w-full bg-[#F1F5F9] text-[#1D384F] border border-black/20 rounded-[8px] !p-2 focus:outline-none focus:ring-0">
                    <small class="err department_err text-red-500"></small>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Initial Password *</label>
                <input type="password" name="password" placeholder="Enter password"
                    class="w-full bg-[#F1F5F9] text-[#1D384F] border border-black/20 rounded-[8px] !p-2 focus:outline-none focus:ring-0">
                    <small class="err password_err text-red-500"></small>
            </div>

            <!-- Footer -->
            <div class="flex justify-end gap-3 pt-3">
                
                <button type="button" data-modal-hide="createUserModal" class="px-4 py-2 text-sm text-[#1D384F] bg-white border border-[#E2E8F0] rounded-[8px] cursor-pointer">
                Cancel
                </button>
                
                <button type="button" class="px-4 py-2 text-sm text-white bg-[#00B6DB] rounded-[8px] cursor-pointer submit-record">
                Create User
                </button>

            </div>

            </form>

        </div>
    </div>

    <!-- Modal End -->
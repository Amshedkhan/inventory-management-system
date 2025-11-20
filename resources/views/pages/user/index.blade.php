

@extends('layouts.app')
@section('content')
    <div class="p-6 sm:ml-64 mt-16">

        <div class="p-5 border border-[#E2E8F099] rounded-[14px]" style="box-shadow: 0px 4px 6px -4px rgba(0, 0, 0, 0.1); box-shadow: 0px 10px 15px -3px rgba(0, 0, 0, 0.1);">

            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 md:gap-0">

                <div class="flex flex-col gap-1">

                    <h2 class="text-[30px]">User Management</h2>
                    <p class="text-[16px] text-[#64748B]">Manage system users and their roles</p>
                    
                </div>

                    
                <button class="w-[140px] bg-gradient-to-r from-[#00A6F4] to-[#00B7DB] !py-2 text-white text-[14px] flex justify-center items-center gap-2 rounded-[8px] cursor-pointer add-new-user">
                    <img src="{{ asset('assets/add-user.svg') }}" alt="">
                    Add New User
                </button>

            </div>
            

            <div class="p-6 mt-5 border border-[#E2E8F0] rounded-[14px]">

                <div class="flex items-center gap-3">
                    <img src="../assets/filter.svg" alt="">
                    <p class="text-[16px]">Filters & Search</p>
                </div>


                <!-- Search bar fields -->

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">

                    <!-- Search field -->

                    <div class="relative">

                        <input type="search" placeholder="Search users..." class="!ps-8 w-full bg-[#F8FAFC] border border-black/20 rounded-[8px] !p-2.5">

                        <img src="../assets/search-icon.svg" class="absolute left-4 top-[50%] transform -translate-[50%]">
                        
                    </div>


                    <!-- Select Role -->

                    <select class="w-full bg-[#F8FAFC] text-[#1D384F] border border-black/20 rounded-[8px] !p-2.5">

                        <option>All Roles</option>
                        <option>Option</option>
                        <option>Option</option>
                        
                    </select>


                    <!-- All Status -->

                    <select class="w-full bg-[#F8FAFC] text-[#1D384F] border border-black/20 rounded-[8px] !p-2.5">

                        <option>All Status</option>
                        <option>Option</option>
                        <option>Option</option>
                        
                    </select>



                    <!-- Buttons -->

                    <button class="flex justify-center gap-3 items-center cursor-pointer border border-[#E2E8F0] text-[#1D384F] bg-white w-full rounded-[8px] !p-2.5">
                        <img src="../assets/cross-black.svg" alt="">
                        Clear Filters
                    </button>

                </div>
                    
                    
            </div>
                

            <div class="p-6 mt-5 border border-[#E2E8F0] rounded-[14px]">

                <div class="flex items-center gap-3">
                    <img src="../assets/control.svg" alt="">
                    <p class="text-[16px]">Role-Based Access Control</p>
                </div>


                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">

                    <!-- Card 1 -->
                    <div class="bg-[#EFF6FF] border border-[#BEDBFF] rounded-[10px] p-5">

                        <p class="text-[#193CB8] text-[16px]">Requester Role</p>

                        <ul class="list-disc list-inside text-[14px] text-[#64748B] mt-4">
                            <li>View personal dashboard</li>
                            <li>Create and manage requests</li>
                            <li>View request status</li>
                            <li>Manage profile</li>
                        </ul>
                        
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-[#FAF5FF] border border-[#E9D4FF] rounded-[10px] p-5">

                        <p class="text-[#6E11B0] text-[16px]">Issuer Role</p>

                        <ul class="list-disc list-inside text-[14px] text-[#64748B] mt-4">
                            <li>Approve/deny requisitions</li>
                            <li>Manage inventory</li>
                            <li>View stock alerts</li>
                            <li>Generate reports</li>
                        </ul>
                        
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-[#FFF7ED] border border-[#FFD6A7] rounded-[10px] p-5">

                        <p class="text-[#9F2D00] text-[16px]">Super Admin Role</p>

                        <ul class="list-disc list-inside text-[14px] text-[#64748B] mt-4">
                            <li>Full system access</li>
                            <li>User management</li>
                            <li>System configuration</li>
                            <li>Audit logs & reports</li>
                        </ul>
                        
                    </div>
                    
                </div>
                
            </div>


            <div class="p-6 mt-5 border border-[#E2E8F0] rounded-[14px]">


                <div>
                    <p class="text-[#1D384F] text-[16px]">System Users</p>
                    <p class="text-[#64748B] text-[16px]">Showing 5 of 5 users</p>
                </div>
            
            
                <div class="overflow-x-auto my-5 mt-6">

                    <table class="w-full text-[14px] text-[#1D384F] text-left border-collapse min-w-[900px]">

                        <thead>

                            <tr>
                                
                                <th class="p-3 whitespace-nowrap font-[400] ps-2">User</th>
                                
                                <th class="p-3 whitespace-nowrap font-[400]">Email</th>
                                
                                <th class="p-3 whitespace-nowrap font-[400]">Role</th>
                                
                                <th class="p-3 whitespace-nowrap font-[400]">Department</th>
                                
                                <th class="p-3 whitespace-nowrap font-[400]">Status</th>
                                
                                <th class="p-3 whitespace-nowrap font-[400]">Last Active</th>
                                
                                <th class="p-3 whitespace-nowrap font-[400]">Actions</th>
                                
                            </tr>
                        
                        </thead>


                        <tbody>
                            

                            <!-- Row 1 -->
                            <tr class="border-t-2 border-[#E2E8F0]">

                                <td class="p-3">
                                    <div class="flex gap-2 items-center">

                                        <img src="../assets/profile.svg" alt="">

                                        <div>
                                            <p class="whitespace-nowrap text-[#1D384F] text-[14px]">John Doe</p>
                                            <p class="text-[#64748B] text-[12px]">USR-001</p>
                                        </div>

                                    </div>
                                </td>

                                <td class="p-3">
                                    john.doe@example.com
                                </td>

                                <td class="p-3">
                                    <div class="py-1 px-4 w-fit bg-[#DBEAFE] text-[#193CB8] rounded-full">Requester</div>
                                </td>

                                <td class="p-3 text-[#1D384F]">IT Department</td>

                                <td class="p-3">
                                    <div class="py-1 px-4 w-fit border border-[#E2E8F0] bg-[#DCFCE7] text-[#016630] rounded-full">Active</div>
                                </td>
                               
                                <td class="p-3 text-[#1D384F]">
                                    2024-01-20
                                </td>

                                <td class="p-3 flex gap-2">

                                    <div data-modal-target="createUserModal" data-modal-toggle="createUserModal" class="p-2 border border-[#E2E8F0] rounded-[8px] w-fit cursor-pointer">
                                        <img src="../assets/edit-black.svg" class="w-4" alt="Edit">
                                    </div>
                                    
                                    <div class="p-2 border border-[#E2E8F0] rounded-[8px] w-fit cursor-pointer"><img src="../assets/lock.svg" class="w-4"></div>
                                    <div class="p-2 border border-[#E2E8F0] rounded-[8px] w-fit cursor-pointer"><img src="../assets/delete.svg" class="w-4"></div>
                                </td>
                                
                            </tr>


                            <!-- Row 2 -->
                            <tr class="border-t-2 border-[#E2E8F0]">

                                <td class="p-3">
                                    <div class="flex gap-2 items-center">

                                        <img src="../assets/profile.svg" alt="">

                                        <div>
                                            <p class="whitespace-nowrap text-[#1D384F] text-[14px]">John Doe</p>
                                            <p class="text-[#64748B] text-[12px]">USR-001</p>
                                        </div>

                                    </div>
                                </td>

                                <td class="p-3">
                                    john.doe@example.com
                                </td>

                                <td class="p-3">
                                    <div class="py-1 px-4 w-fit bg-[#F3E8FF] text-[#6E11B0] rounded-full">Issuer</div>
                                </td>

                                <td class="p-3 text-[#1D384F]">Inventory</td>

                                <td class="p-3">
                                    <div class="py-1 px-4 w-fit border border-[#E2E8F0] bg-[#DCFCE7] text-[#016630] rounded-full">Active</div>
                                </td>

                                <td class="p-3 text-[#1D384F]">
                                    2024-01-20
                                </td>

                                <td class="p-3 flex gap-2">

                                    <div data-modal-target="createUserModal" data-modal-toggle="createUserModal" class="p-2 border border-[#E2E8F0] rounded-[8px] w-fit cursor-pointer">
                                        <img src="../assets/edit-black.svg" class="w-4" alt="Edit">
                                    </div>
                                    
                                    <div class="p-2 border border-[#E2E8F0] rounded-[8px] w-fit cursor-pointer"><img src="../assets/lock.svg" class="w-4"></div>
                                    <div class="p-2 border border-[#E2E8F0] rounded-[8px] w-fit cursor-pointer"><img src="../assets/delete.svg" class="w-4"></div>
                                </td>
                                
                            </tr>


                            <!-- Row 3 -->
                            <tr class="border-t-2 border-[#E2E8F0]">

                                <td class="p-3">
                                    <div class="flex gap-2 items-center">

                                        <img src="../assets/profile.svg" alt="">

                                        <div>
                                            <p class="whitespace-nowrap text-[#1D384F] text-[14px]">John Doe</p>
                                            <p class="text-[#64748B] text-[12px]">USR-001</p>
                                        </div>

                                    </div>
                                </td>

                                <td class="p-3">
                                    john.doe@example.com
                                </td>

                                <td class="p-3">
                                    <div class="py-1 px-4 w-fit bg-[#FFEDD4] text-[#9F2D00] rounded-full">Super Admin</div>
                                </td>

                                <td class="p-3 text-[#1D384F]">Administration</td>

                                <td class="p-3">
                                    <div class="py-1 px-4 w-fit border border-[#E2E8F0] bg-[#DCFCE7] text-[#016630] rounded-full">Active</div>
                                </td>

                                <td class="p-3 text-[#1D384F]">
                                    2024-01-20
                                </td>

                                <td class="p-3 flex gap-2">

                                    <div data-modal-target="createUserModal" data-modal-toggle="createUserModal" class="p-2 border border-[#E2E8F0] rounded-[8px] w-fit cursor-pointer">
                                        <img src="../assets/edit-black.svg" class="w-4" alt="Edit">
                                    </div>
                                    
                                    <div class="p-2 border border-[#E2E8F0] rounded-[8px] w-fit cursor-pointer"><img src="../assets/lock.svg" class="w-4"></div>
                                    <div class="p-2 border border-[#E2E8F0] rounded-[8px] w-fit cursor-pointer"><img src="../assets/delete.svg" class="w-4"></div>
                                </td>
                                
                            </tr>


                            <!-- Row 4 -->

                            <tr class="border-t-2 border-[#E2E8F0]">

                                <td class="p-3">
                                    <div class="flex gap-2 items-center">

                                        <img src="../assets/profile.svg" alt="">

                                        <div>
                                            <p class="whitespace-nowrap text-[#1D384F] text-[14px]">John Doe</p>
                                            <p class="text-[#64748B] text-[12px]">USR-001</p>
                                        </div>

                                    </div>
                                </td>

                                <td class="p-3">
                                    john.doe@example.com
                                </td>

                                <td class="p-3">
                                    <div class="py-1 px-4 w-fit bg-[#F3E8FF] text-[#6E11B0] rounded-full">Issuer</div>
                                </td>

                                <td class="p-3 text-[#1D384F]">Inventory</td>

                                <td class="p-3">
                                    <div class="py-1 px-4 w-fit border border-[#E2E8F0] bg-[#FFE2E2] text-[#9F0712] rounded-full">Blocked</div>
                                </td>

                                <td class="p-3 text-[#1D384F]">
                                    2024-01-20
                                </td>

                                <td class="p-3 flex gap-2">
                                    
                                    <div data-modal-target="createUserModal" data-modal-toggle="createUserModal" class="p-2 border border-[#E2E8F0] rounded-[8px] w-fit cursor-pointer">
                                        <img src="../assets/edit-black.svg" class="w-4" alt="Edit">
                                    </div>
                                    
                                    <div class="p-2 border border-[#E2E8F0] rounded-[8px] w-fit cursor-pointer"><img src="../assets/unlock.svg" class="w-4"></div>
                                    <div class="p-2 border border-[#E2E8F0] rounded-[8px] w-fit cursor-pointer"><img src="../assets/delete.svg" class="w-4"></div>
                                </td>
                                
                            </tr>
                            
                            
                        </tbody>
                        
                    </table>
                
                </div>

                <x-modal-add-user-component/>                
                
            </div>
            
            
        </div>
            

        </div>
        
    </div>
@endsection

@push('extended-js')
    <script src="{{ asset('core/user/main.js') }}"></script>
@endpush


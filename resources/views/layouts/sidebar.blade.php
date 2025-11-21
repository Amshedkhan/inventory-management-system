@include('layouts.header')
<aside
  id="logo-sidebar"
  class="fixed top-0 left-0 z-50 w-64 h-screen pt-4 transition-transform -translate-x-full bg-[#1D384F] sm:translate-x-0"
  aria-label="Sidebar"
>
  <div style="scrollbar-width: none !important; " class="h-full pb-4 overflow-y-auto ">

    <div class="flex flex-col justify-between h-full">

      <div>

        <div class="w-full mb-6">
          <div class="flex justify-between items-center gap-2 font-bold px-3 py-4">

            <img src="{{ asset('assets/sidebar-logo.svg') }}" alt="">

            <p class="text-[14px] text-white font-[700]">Inventory Management System</p>
            
          </div>
          <hr class="mt-4 text-[#D9D9D980]" />
        </div>

        <ul class="font-normal text-[16px] px-3 mb-[100px]">

          <li>
            <a
              href="{{ route('dashboard') }}"
              class="flex items-center p-4 px-2 text-white hover:bg-[#00B6DB] rounded-[10px] {{ request()->routeIs('dashboard') ? 'bg-[#00B6DB]' : '' }}"
            >

              <img
                src="{{ asset('assets/dashboard.svg') }}"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">Dashboard</span>
            </a>
          </li>
          @role('Super Admin')
          <li>
            <a
              href="{{ route('user.index') }}"
              class="flex items-center p-4 px-2 text-white {{ request()->routeIs('user.*') ? 'bg-[#00B6DB]' : '' }} hover:bg-[#00B6DB]  rounded-[10px]"
            >

              <img
                src="{{ asset('assets/users-blue.svg') }}"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">User Managment</span>
            </a>
          </li>
          <li>
            <a
              href="#"
              class="flex items-center p-4 px-2 text-white {{ request()->routeIs('requisitions.*') ? 'bg-[#00B6DB]' : '' }} hover:bg-[#00B6DB]  rounded-[10px]"
            >

              <img
                src="{{ asset('assets/icons/requisitions.png') }}"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">Requisitions</span>
            </a>
          </li>
          <li>
            <a
              href="#"
              class="flex items-center p-4 px-2 text-white {{ request()->routeIs('requisitions.*') ? 'bg-[#00B6DB]' : '' }} hover:bg-[#00B6DB]  rounded-[10px]"
            >

              <img
                src="{{ asset('assets/icons/product_management.png') }}"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">Product Management</span>
            </a>
          </li>
          <li>
            <a
              href="#"
              class="flex items-center p-4 px-2 text-white {{ request()->routeIs('requisitions.*') ? 'bg-[#00B6DB]' : '' }} hover:bg-[#00B6DB]  rounded-[10px]"
            >

              <img
                src="{{ asset('assets/icons/settings.png') }}"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">System Settings</span>
            </a>
          </li>
          <li>
            <a
              href="#"
              class="flex items-center p-4 px-2 text-white {{ request()->routeIs('requisitions.*') ? 'bg-[#00B6DB]' : '' }} hover:bg-[#00B6DB]  rounded-[10px]"
            >

              <img
                src="{{ asset('assets/icons/audit_logs.png') }}"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">Audit Logs</span>
            </a>
          </li>
          <li>
            <a
              href="#"
              class="flex items-center p-4 px-2 text-white {{ request()->routeIs('requisitions.*') ? 'bg-[#00B6DB]' : '' }} hover:bg-[#00B6DB]  rounded-[10px]"
            >

              <img
                src="{{ asset('assets/icons/reports.png') }}"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">Reports</span>
            </a>
          </li>
          <li>
            <a
              href="#"
              class="flex items-center p-4 px-2 text-white {{ request()->routeIs('requisitions.*') ? 'bg-[#00B6DB]' : '' }} hover:bg-[#00B6DB]  rounded-[10px]"
            >

              <img
                src="{{ asset('assets/icons/profile.png') }}"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">Profile</span>
            </a>
          </li>
         
          @endrole


          <li>
            <a
              href="#"
              class="flex items-center p-4 px-2 text-white {{ request()->routeIs('requisitions.*') ? 'bg-[#00B6DB]' : '' }} hover:bg-[#00B6DB]  rounded-[10px]"
            >

              <img
                src="{{ asset('assets/icons/notifications.png') }}"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">Notifications</span>
            </a>
          </li>

        </ul>
      
      </div>

      <div class="fixed bottom-0 left-0 right-0 bg-[#1D384F]">

        <hr class="mb-4 text-[#D9D9D980]" />

        
        <div class="px-3 pb-3">
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="bg-white rounded-[10px] flex justify-center items-center gap-2 py-3 w-full text-[#1D384F] cursor-pointer">
              <img src="../assets/export-icon.svg" alt="">
              Logout
            </button>
          </form>
        </div>

      </div>

    </div>

  </div>
  
</aside>

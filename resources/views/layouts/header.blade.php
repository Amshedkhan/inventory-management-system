<nav
  class="fixed top-0 z-40 w-full bg-white border-b border-gray-200 "
>
  <div class="px-3 py-3 lg:px-5 lg:pl-3">
    <div class="flex items-center justify-between sm:ml-67">
      <div class="flex items-center justify-start rtl:justify-end">
        <button
          data-drawer-target="logo-sidebar"
          data-drawer-toggle="logo-sidebar"
          aria-controls="logo-sidebar"
          type="button"
          class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200"
        >
          <span class="sr-only">Open sidebar</span>
          <svg
            class="w-6 h-6"
            aria-hidden="true"
            fill="currentColor"
            viewBox="0 0 20 20"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              clip-rule="evenodd"
              fill-rule="evenodd"
              d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"
            ></path>
          </svg>
        </button>
        <!-- <a href="/" class="flex ms-2 md:me-24">
          <img src="../assets/logo.svg" class="h-8 me-3" alt="Logo" />
        </a> -->

        <p class="text-[#1D384F] text-[20px] font-semibold hidden sm:block">Dashboard</p>
        
      </div>
      
      <div class="flex items-center">
        <div class="flex items-center ms-3">
          <div class="flex gap-5 items-center">
            
            <div class="flex justify-center items-center gap-2 bg-[#DCFCE7] text-[#016630] px-4 py-1 rounded-full">

                <div class="w-[9px] h-[9px] bg-[#016630] rounded-full"></div>
                <p>Online</p>
                
            </div>
            
            <button
              type="button"
              class="flex gap-3 text-sm items-end"
              aria-expanded="false"
              data-dropdown-toggle="dropdown-user"
            >
              <span class="sr-only">Open user menu</span>

              <img
                class="w-10 h-10 rounded-lg"
                src="../assets/profile.svg"
                alt="user photo"
              />

              <div class="flex flex-col text-left">
                <p class="font-semibold text-[#64748B]">{{ auth()->user()->name }}</p>
                <p class="text-[#64748B]">{{ auth()->user()->getRoleNames()->first() }}
                </p>
              </div>

            </button>
            
          </div>
          <div
            class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded-sm shadow-sm"
            id="dropdown-user"
          >
            <div class="px-4 py-3" role="none">
              <p class="text-sm text-gray-900" role="none">{{ auth()->user()->name }}</p>
              <p class="text-sm font-medium text-gray-900 truncate" role="none">
                {{ auth()->user()->email }}
              </p>
            </div>
            <ul class="py-1" role="none">
              <li>
                <a
                  href="#"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  role="menuitem"
                  >Dashboard</a
                >
              </li>
              <li>
                <a
                  href="#"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  role="menuitem"
                  >Settings</a
                >
              </li>
              <li>
                <a
                  href="#"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  role="menuitem"
                  >Earnings</a
                >
              </li>
              <li>
                <form action="{{ route('logout') }}" method="POST">
                  @csrf
                  <button type="submit"
                  class="block w-full text-start px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  role="menuitem"
                  >Sign out</button>
                </form>
              
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</nav>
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
                <p class="font-semibold text-[#64748B]">User Name</p>
                <p class="text-[#64748B]">Requester</p>
              </div>

            </button>
            
          </div>
          <div
            class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded-sm shadow-sm"
            id="dropdown-user"
          >
            <div class="px-4 py-3" role="none">
              <p class="text-sm text-gray-900" role="none">Neil Sims</p>
              <p class="text-sm font-medium text-gray-900 truncate" role="none">
                neil.sims@flowbite.com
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
                <a
                  href="#"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  role="menuitem"
                  >Sign out</a
                >
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</nav>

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

            <img src="../assets/sidebar-logo.svg" alt="">

            <p class="text-[14px] text-white font-[700]">Inventory Management System</p>
            
          </div>
          <hr class="mt-4 text-[#D9D9D980]" />
        </div>

        <ul class="font-normal text-[16px] px-3 mb-[100px]">

          <li>
            <a
              href="../SuperAdmin/dashboard.php"
              class="flex items-center p-4 px-2 text-white hover:bg-[#00B6DB] rounded-[10px]"
            >

              <img
                src="../assets/dashboard.svg"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">Dashboard</span>
            </a>
          </li>

          <li>
            <a
              href="../Requestor/requestTable.php"
              class="flex items-center p-4 px-2 text-white hover:bg-[#00B6DB] rounded-[10px]"
            >

              <img
                src="../assets/request.svg"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">Requests</span>
            </a>
          </li>


          <li>
            <a
              href="../SuperAdmin/requisitions.php"
              class="flex items-center p-4 px-2 text-white hover:bg-[#00B6DB] rounded-[10px] group"
            >

              <img
                src="../assets/requisition-sidebar.svg"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <div class="flex justify-between items-center w-full">
                <p class="ms-3">Requisition Approval</p>
                <div class="w-[20px] h-[20px] rounded-[6px] bg-[#00B6DB] group-hover:bg-white text-white group-hover:text-[#00B6DB] flex justify-center items-center">
                  2
                </div>
              </div>

            </a>
          </li>

          <li>
            <a
              href="../Issuer/inventory2.php"
              class="flex items-center p-4 px-2 text-white hover:bg-[#00B6DB] rounded-[10px]"
            >

              <img
                src="../assets/inventory.svg"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">Inventory Management</span>
            </a>
          </li>

          <li>
            <a
              href="../Issuer/inventory5.php"
              class="flex items-center p-4 px-2 text-white hover:bg-[#00B6DB] rounded-[10px] group"
            >

              <img
                src="../assets/stock-alert.svg"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <div class="flex justify-between items-center w-full">
                <p class="ms-3">Stock Alerts</p>
                <div class="w-[20px] h-[20px] rounded-[6px] bg-[#00B6DB] group-hover:bg-white text-white group-hover:text-[#00B6DB] flex justify-center items-center">
                  5
                </div>
              </div>

            </a>
          </li>

          <li>
            <a
              href="../SuperAdmin/systemReports.php"
              class="flex items-center p-4 px-2 text-white hover:bg-[#00B6DB] rounded-[10px]"
            >

              <img
                src="../assets/report.svg"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">Reports</span>
            </a>
          </li>


          <li>
            <a
              href="../SuperAdmin/productManagment.php"
              class="flex items-center p-4 px-2 text-white hover:bg-[#00B6DB] rounded-[10px] group"
            >

              <img
                src="../assets/product-white.svg"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <div class="flex justify-between items-center w-full">
                <p class="ms-3">Product Management</p>
                <div class="w-[20px] h-[20px] rounded-[6px] bg-[#00B6DB] group-hover:bg-white text-white group-hover:text-[#00B6DB] flex justify-center items-center">
                  2
                </div>
              </div>

            </a>
          </li>

          <li>
            <a
              href="../SuperAdmin/systemSettings.php"
              class="flex items-center p-4 px-2 text-white hover:bg-[#00B6DB] rounded-[10px]"
            >

              <img
                src="../assets/settings.svg"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">System Settings</span>
            </a>
          </li>

          <li>
            <a
              href="../SuperAdmin/auditLogs.php"
              class="flex items-center p-4 px-2 text-white hover:bg-[#00B6DB] rounded-[10px]"
            >

              <img
                src="../assets/audit-sidebar.svg"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">Audit Logs</span>
            </a>
          </li>

                    
          <li>
            <a
              href="../SuperAdmin/profile.php"
              class="flex items-center p-4 px-2 text-white hover:bg-[#00B6DB] rounded-[10px]"
            >

              <img
                src="../assets/profile-white.svg"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <span class="ms-3">Profile</span>
            </a>
          </li>

          <li>
            <a
              href="../Requestor/notifications.php"
              class="flex items-center p-4 px-2 text-white hover:bg-[#00B6DB] rounded-[10px] group"
            >

              <img
                src="../assets/notification-white.svg"
                alt=""
                class="w-[20px] h-[20px] block "
              />

              <div class="flex justify-between items-center w-full">
                <p class="ms-3">Notifications</p>
                <div class="w-[20px] h-[20px] rounded-[6px] bg-[#00B6DB] group-hover:bg-white text-white group-hover:text-[#00B6DB] flex justify-center items-center">
                  2
                </div>
              </div>

            </a>
          </li>


        </ul>
      
      </div>

      <div class="fixed bottom-0 left-0 right-0 bg-[#1D384F]">

        <hr class="mb-4 text-[#D9D9D980]" />

        
        <div class="px-3 pb-3">
          <button class="bg-white rounded-[10px] flex justify-center items-center gap-2 py-3 w-full text-[#1D384F] cursor-pointer">
            <img src="../assets/export-icon.svg" alt="">
            Logout
          </button>
        </div>

      </div>

    </div>

  </div>
  
</aside>

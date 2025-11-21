 <div class="p-6 mt-5 border border-[#E2E8F0] rounded-[14px]">

     <div class="flex items-center gap-3">
         <img src="../assets/filter.svg" alt="">
         <p class="text-[16px]">Filters & Search</p>
     </div>


     <!-- Search bar fields -->

     <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 mt-6">

         <!-- Search field -->

         <div class="relative">

             <input type="search" id="searchInput" placeholder="Search requests..." class="!ps-8 w-full bg-[#F8FAFC] border border-black/20 rounded-[8px] !p-2.5">

             <img src="../assets/search-icon.svg" class="absolute left-4 top-[50%] transform -translate-[50%]">

         </div>


         <!-- Status Select -->

         <select id="statusFilter" class="w-full bg-[#F8FAFC] text-[#1D384F] border border-black/20 rounded-[8px] !p-2.5">

             <option value="all">All Status</option>
             @foreach($statuses as $status)
             <option value="{{ $status->name }}">{{ $status->name }}</option>
             @endforeach

         </select>


         <!-- Status Categories -->

         <select id="categoryFilter" class="w-full bg-[#F8FAFC] text-[#1D384F] border border-black/20 rounded-[8px] !p-2.5">

             <option value="all">All Categories</option>
             @foreach($categories as $cat)
             <option value="{{ $cat->id }}">{{ $cat->name }}</option>
             @endforeach

         </select>




         <!-- Status Per Page -->

         <select id="typeFilter" class="w-full bg-[#F8FAFC] border rounded-[8px] p-2.5">
             <option value="all">All Types</option>
             @foreach($types as $type)
             <option value="{{ $type->id }}">{{ $type->name }}</option>
             @endforeach
         </select>


         <!-- Buttons -->

         <div class="flex gap-4 flex-col sm:flex-row col-span-1 md:col-span-2 lg:col-span-1">

             <button type="button" id="applyFilter" class="flex justify-center gap-3 items-center cursor-pointer text-white bg-[#1D384F] w-full sm:w-[50%] rounded-[8px] !p-2.5">
                 <img src="../assets/filter-white.svg" alt="">
                 Filter
             </button>

             <button id="clearFilter" class="flex justify-center gap-3 items-center cursor-pointer bg-white border border-black/20 rounded-[8px] !p-2.5 w-full sm:w-[50%]">
                 <img src="../assets/cross-black.svg" alt="">
                 Clear
             </button>

         </div>


     </div>

 </div>
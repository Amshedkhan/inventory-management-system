

@extends('layouts.auth')

@section('title', 'Login')

@section('content')

 <div class="w-full lg:w-[50%]">
  <div class="relative  rounded-2xl shadow-2xl overflow-hidden flex flex-col justify-between p-8 text-white">
  <!-- Background Image + Overlay -->
  <div class="absolute inset-0 bg-[url('/assets/bg.png')] bg-cover bg-center"></div>

  <div class="absolute inset-0 bg-[#002c49]/10"></div>

  <!-- Content -->
  <div class="relative z-10">
<h1 class="text-[48px] font-bold leading-tight mt-8 text-white">
  Inventory<br>Management<br>System
</h1>

<div class="w-28 h-1 mt-4 rounded-full bg-gradient-to-r from-[#05B3D0] to-[#05B3D000]"></div>

  <p class="text-[21px] font-semibold mt-6 text-white leading-relaxed w-2/3">
  Transform your supply chain with intelligent tracking, predictive analytics, and real-time operational insights across all locations.
</p>



<ul class="space-y-4 text-[21px] font-semibold mt-4 text-white">
  <li class="flex items-center gap-3">
    <span class="h-[18px] w-[18px] rounded-full bg-gradient-to-r from-[#00D2F4] to-[#00BDFF] flex items-center justify-center">
      <span class="h-[6px] w-[6px] bg-white rounded-full"></span>
    </span>
    Real-Time Inventory Tracking
  </li>
  <li class="flex items-center gap-3">
    <span class="h-[18px] w-[18px] rounded-full bg-gradient-to-r from-[#00D2F4] to-[#00BDFF] flex items-center justify-center">
      <span class="h-[6px] w-[6px] bg-white rounded-full"></span>
    </span>
    Predictive Stock Analysis
  </li>
  <li class="flex items-center gap-3">
    <span class="h-[18px] w-[18px] rounded-full bg-gradient-to-r from-[#00D2F4] to-[#00BDFF] flex items-center justify-center">
      <span class="h-[6px] w-[6px] bg-white rounded-full"></span>
    </span>
    Multi-Warehouse Management
  </li>
</ul>

  </div>

  <div class="relative z-10 mt-6">
<div class="bg-[#0d1b2a]/80 rounded-lg p-4 text-sm flex items-center gap-3 md:w-max">
      <img src="./assets/nitb.png"
        alt="Your Logo" class="w-12 h-12">
      <div>
        <p class="text-gray-300 text-[14px]">Powered by</p>
        <p class="text-white font-semibold text-[14px]">National Information Technology Board</p>
      </div>
    </div>
  </div>
</div>
</div>

</div>
 </div>

 
 <div class="w-full lg:w-[50%] flex justify-center items-center">
  
  <!-- Right Card -->
<div class="max-w-md bg-gradient-to-br from-[#D9F4FA] to-[#D9F0FC] rounded-2xl shadow-2xl p-10 self-center ">
    <div class="text-center mb-6">
   <div class="flex items-center justify-center mb-6">
  <img src="{{ asset('assets/tr.png') }}" alt="App Logo" class="w-14 h-14 mr-3">
  <h2 class="text-[22px] mt-2 font-bold text-left">
  <span class="text-[#0084D0] ">Inventory Management</span>
  <span class="text-[#0092B9]"> System</span>
</h2>

</div>

<p class="font-bold text-[#0C4A6E] text-[22px] mb-4">Welcome Back</p>
<p class="font-semibold text-[#2E9BD2] text-[13px]">Sign in to access your intelligent inventory management portal</p>
    </div>

    <form class="space-y-4" action="{{ route('login.submit') }}" method="POST">
      @csrf
      <div>
<label class="font-semibold text-[#0C4A6E] text-[14px] block mt-1">Email Address</label>
      <input type="email" name="email" placeholder="example@email.com"
       class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg 
              focus:ring-2 focus:ring-cyan-500 focus:outline-none 
              placeholder-[#2E9BD2]" />

      <div>
        <label class="font-semibold text-[#0C4A6E] text-[14px] block mt-4">Password</label>
        <div class="relative">
          <input type="password" name="password" placeholder="************"
            class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg 
              focus:ring-2 focus:ring-cyan-500 focus:outline-none 
              placeholder-[#2E9BD2]" />
<span class="absolute right-3 top-2.5 cursor-pointer">
  <img src="/assets/ey.png" alt="Show password" class="w-4 h-4 mt-2" />
</span>
        </div>
      </div>

    <div class="flex items-center justify-between text-sm mt-4 text-[#2E9BD2]">
  <label class="flex items-center gap-2">
    <input type="checkbox" class="rounded border-gray-300 w-4 h-4" /> Remember me for 30 days
  </label>
  <a href="#" class="hover:underline">Forgot Password?</a>
</div>



      <button type="submit"
        class="w-full mt-6 bg-gradient-to-r from-cyan-500 to-blue-500 text-white py-2 rounded-lg font-semibold hover:opacity-90 transition">
        Sign In
      </button>
    </form>
 </div>





  </div>

  @endsection



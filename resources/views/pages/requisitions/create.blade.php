@extends('layouts.app')
@section('content')
<div class="p-6 sm:ml-64 mt-16">

    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 md:gap-0">

        <div class="flex flex-col sm:flex-row gap-5 sm:items-center">

            <a href="requestTable.php" class="w-[180px] bg-gradient-to-r from-[#00A6F4] to-[#00B7DB] !py-2 text-white text-[14px] flex justify-center items-center gap-4 rounded-[8px]">
                <img src="../assets/arrow-left.svg" alt="">
                Back to Requests
            </a>

            <p class="text-[16px] text-[#64748B]">Submit a new inventory request</p>


        </div>


        <div class="py-1 px-4 w-fit border border-[#BEDBFF] bg-[#EFF6FF] text-[#155DFC] rounded-full flex justify-center items-center gap-2">
            <img src="../assets/calender-blue.svg" alt="">
            10/6/2025
        </div>

    </div>
<form action="{{ route('requisitions.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="flex flex-col lg:flex-row gap-6 mt-8">

        <div class="w-full lg:w-[60%] space-y-4">


            <div class="border border-[#E2E8F0] p-6 rounded-[14px]">

                <div class="space-y-2">
                    <div class="flex gap-3">
                        <img src="../assets/request-info.svg" alt="">
                        <p class="text-[16px] text-[#1D384F]">Request Information</p>
                    </div>
                    <p class="text-[16px] text-[#64748B]">Select the type and category of your request</p>
                </div>


                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>

                        <p class="mb-3">Consumable / Non-Consumable <span class="text-red-800">*</span></p>

                        <div class="flex items-center gap-4 md:mt-5">
                            <div class="flex gap-2 items-center">
                                <input type="radio" name="item_type" value="consumable" class="text-[#00B6DB]">
                                <label class="text-[16px] text-[#1D384F]">Consumable</label>
                            </div>

                            <div class="flex gap-2 items-center">
                                <input type="radio" name="item_type" value="non_consumable" class="text-[#00B6DB]">
                                <label class="text-[16px] text-[#1D384F]">Non-Consumable</label>
                            </div>
                        </div>

                        <span class="text-red-500 text-sm">
                            @error('item_type')
                                {{ $message }}
                            @enderror
                        </span>

                    </div>


                    <div>

                        <label class="mb-3 block">Category <span class="text-red-800">*</span></label>
                        <select name="category_id" class="w-full select2 bg-[#F8FAFC] text-[#1D384F] border border-black/20 rounded-[8px] !p-2.5">

                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach

                        </select>
                        <span class="text-red-500 text-sm">
                            @error('category_id')
                                {{ $message }}
                            @enderror
                        </span>

                    </div>


                </div>



            </div>


            <div class="border border-[#E2E8F0] p-6 rounded-[14px]">

                <div class="space-y-2">
                    <div class="flex gap-3">
                        <img src="../assets/product-icon.svg" alt="">
                        <p class="text-[16px] text-[#1D384F]">Product Details</p>
                    </div>
                    <p class="text-[16px] text-[#64748B]">Provide detailed information about the requested item</p>
                </div>


                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">


                    <div>

                        <label class="mb-3 block">Product Name <span class="text-red-800">*</span></label>
                        <input type="text" name="product_name" placeholder="Enter product name" class="w-full bg-[#F8FAFC] text-[#1D384F] border border-black/20 rounded-[8px] !p-2.5">
                        <span class="text-red-500 text-sm">
                            @error('product_name')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>


                    <div>

                        <label class="mb-3 block">Brand</label>
                        <input type="text" name="product_brand" placeholder="Enter brand name" class="w-full bg-[#F8FAFC] text-[#1D384F] border border-black/20 rounded-[8px] !p-2.5">

                    </div>


                    <div>

                        <label class="mb-3 block">Model</label>
                        <input type="text" name="product_model" placeholder="Enter model name" class="w-full bg-[#F8FAFC] text-[#1D384F] border border-black/20 rounded-[8px] !p-2.5">

                    </div>


                    <div>

                        <label class="mb-3 block">Product Vendor</label>
                        <input type="text" name="product_vendor" placeholder="Enter vendor name" class="w-full bg-[#F8FAFC] text-[#1D384F] border border-black/20 rounded-[8px] !p-2.5">

                    </div>

                </div>



            </div>


            <div class="border border-[#E2E8F0] p-6 rounded-[14px]">

                <div class="space-y-2">
                    <div class="flex gap-3">
                        <img src="../assets/measurment.svg" alt="">
                        <p class="text-[16px] text-[#1D384F]">Quantity and Measurement</p>
                    </div>
                    <p class="text-[16px] text-[#64748B]">Specify quantity, unit of measurement, and condition</p>
                </div>


                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">


                    <div>

                        <label class="mb-3 block">Quantity <span class="text-red-800">*</span></label>
                        <input type="number" min="0" placeholder="Enter quantity" name="quantity" class="w-full bg-[#F8FAFC] text-[#1D384F] border border-black/20 rounded-[8px] !p-2.5">
                        <span class="text-red-500 text-sm">
                            @error('quantity')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>


                    <div>

                        <label class="mb-3 block">Unit of Measurement <span class="text-red-800">*</span></label>
                        <select name="unit_id" class="w-full select2 bg-[#F8FAFC] text-[#1D384F] border border-black/20 rounded-[8px] !p-2.5">

                            <option>Select Unit</option>
                            @foreach($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endforeach

                        </select>
                        <span class="text-red-500 text-sm">
                            @error('unit_id')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>


                    <div>

                        <label class="mb-3 block">Condition <span class="text-red-800">*</span></label>
                        <select name="condition_id" class="w-full select2 bg-[#F8FAFC] text-[#1D384F] border border-black/20 rounded-[8px] !p-2.5">

                            <option>Select Condition</option>
                            @foreach($conditions as $condition)
                            <option value="{{ $condition->id }}">{{ $condition->name }}</option>
                            @endforeach

                        </select>
                        <span class="text-red-500 text-sm">
                            @error('condition_id')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>


                    <div>

                        <label class="mb-3 block">Request Date <span class="text-red-800">*</span></label>

                        <div class="relative max-w-sm">
                            <div class="absolute inset-y-0 end-3 flex items-center ps-3.5 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                </svg>
                            </div>
                            <input datepicker name="request_date" id="default-datepicker" type="text" class="bg-[#F8FAFC] border border-black/20 text-[#1D384F] rounded-lg focus:ring-0 focus:border-0 block w-full p-2.5" placeholder="Select date">
                        </div>
                        <span class="text-red-500 text-sm">
                            @error('request_date')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>


                </div>



            </div>


            <div class="border border-[#E2E8F0] p-6 rounded-[14px] w-full">


                <div class="flex gap-3 w-full">

                    <img src="../assets/additional.svg" class="self-start mt-1">

                    <div class="space-y-3 w-full">

                        <div>
                            <p class="text-[16px] text-[#1D384F]">Additional Information</p>
                            <p class="text-[16px] text-[#64748B]">Provide justification and attach supporting documents</p>
                        </div>

                        <div class="space-y-2 w-full">

                            <p class="text-[#1D384F] text-[16px]">Justification/Purpose</p>
                            <textarea placeholder="Explain why this item is needed..." class="bg-[#F8FAFC] border border-black/20 rounded-[8px] w-full"></textarea>

                        </div>

                        <div class="space-y-2 w-full">

                            <p class="text-[#1D384F] text-[16px]">Requisition Form Attachment (Optional)</p>

                            <div class="flex items-center justify-center w-full">
                                <label for="dropzone-file" class="flex flex-col items-center justify-center w-full border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 hover:border-gray-500">
                                    <div id="dropzone-default" class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                                        </svg>
                                        <p id="dropzone-instructions" class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                        <p id="dropzone-hint" class="text-xs text-gray-500">PDF, DOC, DOCX up to 10MB</p>
                                    </div>

                                    <!-- filename preview (hidden by default) -->
                                    <div id="dropzone-preview" class="hidden flex-col items-center justify-center p-4">
                                        <p id="dropzone-filename" class="text-sm text-gray-700"></p>
                                        <button type="button" id="dropzone-clear" class="mt-2 text-xs text-blue-600">Remove</button>
                                    </div>

                                    <input id="dropzone-file" type="file" class="hidden" />
                                </label>
                            </div>


                        </div>

                    </div>

                </div>


            </div>



        </div>


        <div class="w-full lg:w-[40%] space-y-4">

            <div class="border border-[#E2E8F0] p-6 rounded-[14px]">

                <div class="flex gap-3">
                    <img src="../assets/request-info.svg" alt="">
                    <p class="text-[16px] text-[#1D384F]">Request Summary</p>
                </div>


                <div class="w-full space-y-3 mt-3">

                    <div class="flex justify-between items-center">
                        <p class="text-[14px] text-[#64748B]">Type:</p>
                        <p class="text-[14px] font-semibold request-type">-</p>
                    </div>

                    <div class="flex justify-between items-center">
                        <p class="text-[14px] text-[#64748B]">Category:</p>
                        <p class="text-[14px] font-semibold request-category">Not selected</p>
                    </div>

                    <div class="flex justify-between items-center">
                        <p class="text-[14px] text-[#64748B] ">Product:</p>
                        <p class="text-[14px] font-semibold product-name">Not entered</p>
                    </div>

                    <div class="flex justify-between items-center">
                        <p class="text-[14px] text-[#64748B]">Quantity:</p>
                        <p class="text-[14px] font-semibold quantity">Not entered</p>
                    </div>

                </div>

                <hr class="h-0.5 bg-[#E2E8F0] w-full border-0 my-4">

                <div class="flex justify-between items-center !w-full">
                    <p class="text-[14px] text-[#64748B]">Status</p>
                    <div class="text-[14px] font-semibold">
                        <div class="bg-[#FFA60033] text-[#FFA600] px-4 py-1 flex gap-3 items-center rounded-full">
                            <img src="../assets/incomplete.svg" alt="">
                            Incomplete
                        </div>
                    </div>
                </div>


            </div>


            <div class="border border-[#E2E8F0] p-6 rounded-[14px]">

                <div class="flex gap-3">
                    <img src="../assets/user.svg" alt="">
                    <p class="text-[16px] text-[#1D384F]">Requestor Information</p>
                </div>


                <div class="space-y-3 mt-4 w-full">

                    <div>
                        <p class="text-[14px] text-[#64748B]">Name:</p>
                        <p class="text-[16px] text-[#1D384F]">{{ auth()->user()->name }}</p>
                    </div>

                    <div>

                        <p class="text-[14px] text-[#64748B]">Designation:</p>

                        <div class="flex gap-3 items-center">
                            <img src="../assets/laptop-icon.svg" alt="">
                            <p class="text-[16px] text-[#1D384F]">{{ auth()->user()->designation }}</p>
                        </div>

                    </div>

                    <div>

                        <p class="text-[14px] text-[#64748B]">Section:</p>

                        <div class="flex gap-3 items-center">
                            <img src="../assets/phone.svg" alt="">
                            <p class="text-[16px] text-[#1D384F]">{{ auth()->user()->department }}</p>
                        </div>

                    </div>


                    <div>
                        <p class="text-[14px] text-[#64748B]">Request Date:</p>
                        <p class="text-[16px] text-[#1D384F] request-date">{{ \Carbon\Carbon::now()->format('F j, Y') }}
                        </p>
                    </div>

                </div>


            </div>


            <div class="border border-[#E2E8F0] p-6 rounded-[14px]">

                <div class="space-y-3">

                    <button type="submit" class="w-full !py-2.5 bg-[#1D384F] text-white rounded-[8px] flex justify-center gap-4 cursor-pointer">
                        <img src="../assets/send.svg" alt="">
                        Submit Request
                    </button>

                    <button class="w-full !py-2.5 bg-white text-[#1D384F] border border-[#E2E8F0] rounded-[8px] flex justify-center gap-4 cursor-pointer">
                        <img src="../assets/cross-black.svg" alt="">
                        Cancel
                    </button>

                </div>

                <div class="flex gap-2 justify-center items-center mt-4">
                    <img src="../assets/additional.svg" alt="">
                    <p class="text-[12px] text-[#00B6DB]">Please fill all required fields to submit</p>
                </div>

            </div>



        </div>

    </div>
</form>




</div>
@endsection

@push('extended-js')
<script src="{{ asset('core/request/main.js') }}"></script>
<script>
    window.categories = @json($categories);
</script>
@endpush
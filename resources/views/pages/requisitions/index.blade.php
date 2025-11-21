@extends('layouts.app')
@section('content')
<div class="p-6 sm:ml-64 mt-16">

    <div class="py-4 w-full flex justify-between items-center flex-col sm:flex-row">

        <p class="text-[16px] text-[#64748B]">Manage and track your inventory requests</p>

        <a href="{{ route('requisitions.create') }}"
            class="text-center bg-gradient-to-r from-[#00A6F4] to-[#00B7DB] text-white w-[200px] py-2.5 cursor-pointer rounded-[8px]">
            + Create New Request
        </a>

    </div>

    {{-- Filters Section --}}
    @include('pages.requisitions.partials.filters')





    <!-- Listing Start -->

    <div class="p-6 mt-5 border border-[#E2E8F0] rounded-[14px]">

        <p class="text-[16px]">Requests List</p>


        <div class="overflow-x-auto my-5 mt-6">

            <table class="w-full text-[14px] text-[#1D384F] text-left border-collapse" id="requisitionTable">

                <thead>

                    <tr>

                        <th class="p-3 whitespace-nowrap font-[400] ps-2">Request ID</th>

                        <th class="p-3 whitespace-nowrap font-[400]">Date</th>

                        <th class="p-3 whitespace-nowrap font-[400]">Product Name</th>

                        <th class="p-3 whitespace-nowrap font-[400]">Category</th>

                        <th class="p-3 whitespace-nowrap font-[400]">Type</th>

                        <th class="p-3 whitespace-nowrap font-[400]">Quantity</th>

                        <th class="p-3 whitespace-nowrap font-[400]">Status</th>

                        <th class="p-3 whitespace-nowrap font-[400]">Actions</th>

                    </tr>

                </thead>


                <tbody>



                </tbody>

            </table>

        </div>





    </div>



</div>
@endsection

@push('extended-js')

<script>

    $(document).ready(function() {
        var table = $('#requisitionTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('requisitions.data') }}",
                data: function(d) {
                    d.search = $('#searchInput').val();
                    d.status = $('#statusFilter').val();
                    d.category = $('#categoryFilter').val();
                    d.type = $('#typeFilter').val();
                }
            },

            columns: [{
                    data: 'request_code',
                    name: 'request_code'
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'product_name',
                    name: 'product.name'
                },
                {
                    data: 'category',
                    name: 'product.category.name'
                },
                {
                    data: 'type',
                    name: 'product.type.name'
                },
                {
                    data: 'quantity',
                    name: 'quantity'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false
                },
            ],

            order: [
                [1, 'desc']
            ], // sort by date
            responsive: true,
        });

        // Apply filters
        $('#applyFilter').click(function() {
            table.ajax.reload();
        });

        // Clear filters
        $('#clearFilter').click(function() {
            $('#searchInput').val('');
            $('#statusFilter').val('all');
            $('#categoryFilter').val('all');
            $('#typeFilter').val('all');

            table.ajax.reload();
        });

        // Real-time search (optional)
        $('#searchInput').keyup(function() {
            table.ajax.reload();
        });
    });


    
</script>
@endpush
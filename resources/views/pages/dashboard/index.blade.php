
@extends('layouts.app')
@section('content')
    <div class="p-6 sm:ml-64 mt-16">
        <div class="p-5 border border-[#E2E8F099] rounded-[14px]" style="box-shadow: 0px 4px 6px -4px rgba(0, 0, 0, 0.1); box-shadow: 0px 10px 15px -3px rgba(0, 0, 0, 0.1);">

            <div class="space-y-2">

                <h2 class="text-[30px]">Super Admin Dashboard</h2>
                <p class="text-[16px] text-[#64748B]">Complete system overview and analytics</p>
                
            </div>
            

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 mt-8">

                <!-- Total Users -->
                <div class="flex items-center justify-between p-5 bg-white rounded-xl border border-[#E2E8F0]">
                    <div>
                        <h4 class="text-[16px] text-[#64748B]">Total Users</h4>
                        <p class="text-2xl font-semibold text-gray-800 mt-1">247</p>
                        <p class="text-[16px] text-[#00A63E] mt-1">+12% from last month</p>
                    </div>
                    <div class="p-3 rounded-[10px] w-[48px] h-[48px] flex justify-center items-center bg-[#DBEAFE]">
                        <img src="../assets/users-blue.svg" alt="">
                    </div>
                </div>

                <!-- Total Inventory Items -->
                <div class="flex items-center justify-between p-5 bg-white rounded-xl border border-[#E2E8F0]">
                    <div>
                        <h4 class="text-[16px] text-[#64748B]">Total Inventory Items</h4>
                        <p class="text-2xl font-semibold text-gray-800 mt-1">1834</p>
                        <p class="text-[16px] text-[#00A63E] mt-1">+8% from last month</p>
                    </div>
                    <div class="p-3 rounded-[10px] w-[48px] h-[48px] flex justify-center items-center bg-[#DCFCE7]">
                        <img src="../assets/product-green.svg" alt="">
                    </div>
                </div>

                <!-- Total Requests -->
                <div class="flex items-center justify-between p-5 bg-white rounded-xl border border-[#E2E8F0]">
                    <div>
                        <h4 class="text-[16px] text-[#64748B]">Total Requests</h4>
                        <p class="text-2xl font-semibold text-gray-800 mt-1">3421</p>
                        <p class="text-[16px] text-[#00A63E] mt-1">+23% from last month</p>
                    </div>
                    <div class="p-3 rounded-[10px] w-[48px] h-[48px] flex justify-center items-center bg-[#F3E8FF]">
                        <img src="../assets/total-req.svg" alt="">
                    </div>
                </div>

                <!-- Pending Approvals -->
                <div class="flex items-center justify-between p-5 bg-white rounded-xl border border-[#E2E8F0]">
                    <div>
                        <h4 class="text-[16px] text-[#64748B]">Pending Approvals</h4>
                        <p class="text-2xl font-semibold text-gray-800 mt-1">47</p>
                        <p class="text-[16px] text-[#E7000B] mt-1">-5% from last month</p>
                    </div>
                    <div class="p-3 rounded-[10px] w-[48px] h-[48px] flex justify-center items-center bg-[#FFEDD4]">
                        <img src="../assets/pending-approval.svg" alt="">
                    </div>
                </div>

                <!-- Active Sessions -->
                <div class="flex items-center justify-between p-5 bg-white rounded-xl border border-[#E2E8F0]">
                    <div>
                        <h4 class="text-[16px] text-[#64748B]">Active Sessions</h4>
                        <p class="text-2xl font-semibold text-gray-800 mt-1">89</p>
                        <p class="text-[16px] text-[#00A63E] mt-1">+15% from last month</p>
                    </div>
                    <div class="p-3 rounded-[10px] w-[48px] h-[48px] flex justify-center items-center bg-[#CEFAFE]">
                        <img src="../assets/active-sessions.svg" alt="">
                    </div>
                </div>

                <!-- System Uptime -->
                <div class="flex items-center justify-between p-5 bg-white rounded-xl border border-[#E2E8F0]">
                    <div>
                        <h4 class="text-[16px] text-[#64748B]">System Uptime</h4>
                        <p class="text-2xl font-semibold text-gray-800 mt-1">99.9%</p>
                        <p class="text-[16px] text-[#00A63E] mt-1">+0.1% from last month</p>
                    </div>
                    <div class="p-3 rounded-[10px] w-[48px] h-[48px] flex justify-center items-center bg-[#D0FAE5]">
                        <img src="../assets/approved.svg" alt="">
                    </div>
                </div>

                <!-- Storage Used -->
                <div class="flex items-center justify-between p-5 bg-white rounded-xl border border-[#E2E8F0]">
                    <div>
                        <h4 class="text-[16px] text-[#64748B]">Storage Used</h4>
                        <p class="text-2xl font-semibold text-gray-800 mt-1">724GB</p>
                        <p class="text-[16px] text-[#00A63E] mt-1">+18% from last month</p>
                    </div>
                    <div class="p-3 rounded-[10px] w-[48px] h-[48px] flex justify-center items-center bg-[#E0E7FF]">
                        <img src="../assets/storage.svg" alt="">
                    </div>
                </div>

                <!-- Growth Rate -->
                <div class="flex items-center justify-between p-5 bg-white rounded-xl border border-[#E2E8F0]">
                    <div>
                        <h4 class="text-[16px] text-[#64748B]">Growth Rate</h4>
                        <p class="text-2xl font-semibold text-gray-800 mt-1">34%</p>
                        <p class="text-[16px] text-[#00A63E] mt-1">+7% from last month</p>
                    </div>
                    <div class="p-3 rounded-[10px] w-[48px] h-[48px] flex justify-center items-center bg-[#00B6DB1A]">
                        <img src="../assets/arrow-blue.svg" alt="">
                    </div>
                </div>
                
            </div>



            <div class="mt-6">
                
                <!-- Top Row - Two Charts -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    
                    <!-- User Activity Trends -->
                    <div class="bg-white rounded-[10px] border border-[#E2E8F0] p-6">
                        <h2 class="text-[16px] font-semibold text-[#1D384F] mb-1">User Activity Trends</h2>
                        <p class="text-[16px] text-[#64748B] mb-4">Active users by role over the last 6 months</p>
                        <div id="chartUserActivity"></div>
                    </div>

                    <!-- Request Status Trends -->
                    <div class="bg-white rounded-[10px] border border-[#E2E8F0] p-6">
                        <h2 class="text-[16px] font-semibold text-[#1D384F] mb-1">Request Status Trends</h2>
                        <p class="text-[16px] text-[#64748B] mb-4">Request outcomes over the last 6 months</p>
                        <div id="chartRequestStatus"></div>
                    </div>

                </div>

                <!-- Bottom Row - Two Charts -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- User Role Distribution -->
                    <div class="bg-white h-[450px] lg:h-auto rounded-[10px] border border-[#E2E8F0] p-6">
                        <h2 class="text-[16px] font-semibold text-[#1D384F] mb-1">User Role Distribution</h2>
                        <p class="text-[16px] text-[#64748B] mb-4">Breakdown of users by role</p>
                        <div id="chartUserRole"></div>
                    </div>

                    <!-- Department Performance -->
                    <div class="bg-white rounded-[10px] border border-[#E2E8F0] p-6">
                        <h2 class="text-[16px] font-semibold text-[#1D384F] mb-1">Department Performance</h2>
                        <p class="text-[16px] text-[#64748B] mb-4">Request fulfillment by department</p>
                        <div id="chartDepartmentPerf"></div>
                    </div>
                </div>
            </div>
                    
            


            <div class="border border-[#E2E8F099] p-5 rounded-[14px] mt-6">

                <div class="space-y-1">

                    <h2 class="text-[16px] text-[#1D384F]">System Health Status</h2>
                    <p class="text-[16px] text-[#64748B]">Real-time system monitoring</p>
                    
                </div>


                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                    <!-- Card 1 -->
                    <div class="bg-[#F0FDF4] border border-[#B9F8CF] rounded-[10px] p-4">
                        <div class="flex justify-between items-center">
                            <p class="text-[14px] text-[#1D384F]">Database Status</p>
                            <img src="../assets/approved.svg" alt="">
                        </div>

                        <p class="text-[#1D384F] text-[18px]">Operational</p>

                        <p class="text-[#64748B] text-[12px] mt-2">Last backup: 2 hours ago</p>
                        
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-[#F0FDF4] border border-[#B9F8CF] rounded-[10px] p-4">
                        <div class="flex justify-between items-center">
                            <p class="text-[14px] text-[#1D384F]">API Services</p>
                            <img src="../assets/approved.svg" alt="">
                        </div>

                        <p class="text-[#1D384F] text-[18px]">All Services Up</p>

                        <p class="text-[#64748B] text-[12px] mt-2">Response time: 142ms</p>
                        
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-[#F0FDF4] border border-[#B9F8CF] rounded-[10px] p-4">
                        <div class="flex justify-between items-center">
                            <p class="text-[14px] text-[#1D384F]">Server Status</p>
                            <img src="../assets/approved.svg" alt="">
                        </div>

                        <p class="text-[#1D384F] text-[18px]">Healthy</p>

                        <p class="text-[#64748B] text-[12px] mt-2">CPU: 34% | RAM: 62%</p>
                        
                    </div>



                </div>

            </div>
            
            
        </div>
        
    </div>




    <script>
        // User Activity Trends - Grouped Bar Chart
        const optionsUserActivity = {
            chart: {
                type: 'bar',
                fontFamily: 'inherit',
                height: 350,
                width: '100%',
                stacked: false,
                toolbar: {
                    show: false,
                },
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '65%',
                    borderRadius: 0,
                }
            },
            stroke: {
                show: true,
                width: 2,         // ✅ thickness of stroke between bars
                colors: ['#fff'], // ✅ color of stroke
            },
            dataLabels: {
                enabled: false, // 👈 disables numbers inside bars
            },
            series: [
                {
                    name: 'Requestors',
                    data: [50, 65, 72, 82, 88, 105]
                },
                {
                    name: 'Issuers',
                    data: [20, 25, 28, 32, 38, 45]
                },
                {
                    name: 'Admins',
                    data: [65, 75, 82, 90, 95, 110]
                }
            ],
            colors: ['#00B6DB', '#1D384F', '#8B5CF6'],
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                axisBorder: {
                    show: false,
                },
                axisTicks: {
                    show: false,
                }
            },
            yaxis: {
                min: 0,
                max: 125,
            },
            grid: {
                borderColor: '#e5e7eb',
                xaxis: {
                    lines: {
                        show: false
                    }
                }
            },
            legend: {
                position: 'bottom',
                fontFamily: 'inherit',
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val + ' users'
                    }
                }
            }
        }
        const chartUserActivity = new ApexCharts(document.querySelector("#chartUserActivity"), optionsUserActivity)
        chartUserActivity.render()

        // Request Status Trends - Line Chart
        const optionsRequestStatus = {
            chart: {
                type: 'line',
                fontFamily: 'inherit',
                height: 350,
                width: '100%',
                toolbar: {
                    show: false,
                },
                sparkline: {
                    enabled: false
                }
            },
            series: [
                {
                    name: 'Approved',
                    data: [200, 250, 320, 350, 400, 420]
                },
                {
                    name: 'Pending',
                    data: [80, 85, 88, 90, 92, 95]
                },
                {
                    name: 'Rejected',
                    data: [50, 55, 58, 60, 62, 65]
                }
            ],
            colors: ['#10B981', '#F59E0B', '#EF4444'],
            stroke: {
                curve: 'smooth',
                width: 3
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                axisBorder: {
                    show: false,
                },
                axisTicks: {
                    show: false,
                }
            },
            yaxis: {
                min: 0,
                max: 600,
            },
            grid: {
                borderColor: '#e5e7eb',
                xaxis: {
                    lines: {
                        show: false
                    }
                }
            },
            legend: {
                position: 'bottom',
                fontFamily: 'inherit',
            },
            markers: {
                size: 5,
                colors: ['#10B981', '#F59E0B', '#EF4444'],
                strokeWidth: 0
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val + ' requests'
                    }
                }
            }
        }
        const chartRequestStatus = new ApexCharts(document.querySelector("#chartRequestStatus"), optionsRequestStatus)
        chartRequestStatus.render()

        // User Role Distribution - Pie Chart
        const optionsUserRole = {
            chart: {
                type: 'pie',
                fontFamily: 'inherit',
                height: 350,
                width: '100%',
                toolbar: {
                    show: false,
                }
            },
            series: [65, 16, 15, 4],
            labels: ['Requesters', 'Issuers', 'Inactive Admins', 'Super Admins'],
            colors: ['#00B6DB', '#1D384F', '#94A3B8', '#8B5CF6'],
            legend: {
                position: 'bottom',
                fontFamily: 'inherit',
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '65%'
                    }
                }
            },
            dataLabels: {
                enabled: false, // 👈 disables numbers inside bars
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val + '%'
                    }
                }
            }
        }
        const chartUserRole = new ApexCharts(document.querySelector("#chartUserRole"), optionsUserRole)
        chartUserRole.render()

        // Department Performance - Grouped Bar Chart
        const optionsDepartmentPerf = {
            chart: {
                type: 'bar',
                fontFamily: 'inherit',
                stacked: false,
                height: 350,
                width: '100%',
                toolbar: {
                    show: false,
                },
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '65%',
                    borderRadius: 0,
                    stroke: '#fff',
                    strokeWidth: 20,
                }
            },
            stroke: {
                show: true,
                width: 2,         // ✅ thickness of stroke between bars
                colors: ['#fff'], // ✅ color of stroke
            },
            dataLabels: {
                enabled: false, // 👈 disables numbers inside bars
            },
            series: [
                {
                    name: 'Fulfilled',
                    data: [420, 350, 280, 320, 280]
                },
                {
                    name: 'Total Requests',
                    data: [380, 320, 270, 300, 260]
                }
            ],
            colors: ['#00B6DB', '#10B981'],
            xaxis: {
                categories: ['IT', 'HR', 'Finance', 'Operations', 'Marketing'],
                axisBorder: {
                    show: false,
                },
                axisTicks: {
                    show: false,
                }
            },
            yaxis: {
                min: 0,
                max: 500,
            },
            grid: {
                borderColor: '#e5e7eb',
                xaxis: {
                    lines: {
                        show: false
                    }
                }
            },
            legend: {
                position: 'bottom',
                fontFamily: 'inherit',
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val + ' requests'
                    }
                }
            }
        }
        const chartDepartmentPerf = new ApexCharts(document.querySelector("#chartDepartmentPerf"), optionsDepartmentPerf)
        chartDepartmentPerf.render()
    </script>
@endsection
    

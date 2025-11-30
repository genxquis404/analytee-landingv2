<div class="flex-1 overflow-y-auto p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Page Title -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Dashboard Overview</h1>
            <p class="text-slate-500">Welcome back! Here's what's happening with your project today.</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-users text-blue-600"></i>
                    </div>
                    <span class="text-xs font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">+12%</span>
                </div>
                <h3 class="text-2xl font-bold text-slate-800">8,282</h3>
                <p class="text-sm text-slate-500">Total Users</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-dollar-sign text-green-600"></i>
                    </div>
                    <span class="text-xs font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">+23%</span>
                </div>
                <h3 class="text-2xl font-bold text-slate-800">$48,574</h3>
                <p class="text-sm text-slate-500">Revenue</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-shopping-cart text-purple-600"></i>
                    </div>
                    <span class="text-xs font-medium text-red-600 bg-red-100 px-2 py-1 rounded-full">-5%</span>
                </div>
                <h3 class="text-2xl font-bold text-slate-800">1,284</h3>
                <p class="text-sm text-slate-500">Orders</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-chart-line text-orange-600"></i>
                    </div>
                    <span class="text-xs font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">+18%</span>
                </div>
                <h3 class="text-2xl font-bold text-slate-800">89.2%</h3>
                <p class="text-sm text-slate-500">Conversion Rate</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Revenue Overview</h3>
                <div id="revenueChart" class="h-64"></div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Traffic Sources</h3>
                <div id="trafficChart" class="h-64"></div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Recent Activity</h3>
            <div class="space-y-4">
                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-lg transition-colors">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-user-plus text-blue-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-slate-800">New user registered</p>
                        <p class="text-xs text-slate-500">john.doe@example.com</p>
                    </div>
                    <span class="text-xs text-slate-400">2 minutes ago</span>
                </div>

                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-lg transition-colors">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-check text-green-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-slate-800">Order completed</p>
                        <p class="text-xs text-slate-500">Order #12345 - $299.00</p>
                    </div>
                    <span class="text-xs text-slate-400">15 minutes ago</span>
                </div>

                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-lg transition-colors">
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-comment text-purple-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-slate-800">New support ticket</p>
                        <p class="text-xs text-slate-500">Issue with payment processing</p>
                    </div>
                    <span class="text-xs text-slate-400">1 hour ago</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const revenueData = {
        x: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        y: [12000, 19000, 15000, 25000, 22000, 30000],
        type: 'scatter',
        mode: 'lines+markers',
        name: 'Revenue',
        line: {
            color: '#2563eb',
            width: 3
        },
        marker: {
            color: '#2563eb',
            size: 6
        }
    };

    const revenueLayout = {
        paper_bgcolor: 'transparent',
        plot_bgcolor: 'transparent',
        margin: { t: 20, r: 20, b: 40, l: 60 },
        xaxis: {
            gridcolor: '#f1f5f9',
            zerolinecolor: '#f1f5f9'
        },
        yaxis: {
            gridcolor: '#f1f5f9',
            zerolinecolor: '#f1f5f9',
            tickprefix: '$'
        }
    };

    Plotly.newPlot('revenueChart', [revenueData], revenueLayout, {responsive: true});

    const trafficData = [{
        values: [35, 25, 20, 15, 5],
        labels: ['Direct', 'Social', 'Referral', 'Organic', 'Other'],
        type: 'pie',
        hole: 0.6,
        marker: {
            colors: ['#2563eb', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6']
        }
    }];

    const trafficLayout = {
        paper_bgcolor: 'transparent',
        plot_bgcolor: 'transparent',
        margin: { t: 20, r: 20, b: 20, l: 20 },
        showlegend: true,
        legend: {
            orientation: 'h',
            y: -0.1
        }
    };

    Plotly.newPlot('trafficChart', trafficData, trafficLayout, {responsive: true});
</script>
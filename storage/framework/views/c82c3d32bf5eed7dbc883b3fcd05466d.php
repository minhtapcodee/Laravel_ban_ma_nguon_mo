<?php
    // Use default values if controller doesn't pass them
    $currentMonth = $currentMonth ?? now()->month;
    $currentYear  = $currentYear  ?? now()->year;
    $topProducts  = $topProducts  ?? collect();
?>



<?php $__env->startSection('title', 'Welcome'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Sales Chart -->
            <div class="card bg-white dark:bg-navy-800 rounded-xl shadow-sm p-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6">
                    <h2 class="text-lg font-semibold text-slate-800 dark:text-navy-100">
                        Doanh số giao dịch
                    </h2>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-2 sm:space-y-0 sm:space-x-2 mt-4 sm:mt-0">
                        <select id="filter-month" class="form-select rounded-md border p-2 bg-white dark:bg-navy-700">
                            <?php for($m = 1; $m <= 12; $m++): ?>
                                <option value="<?php echo e($m); ?>" <?php echo e($m == now()->month ? 'selected' : ''); ?>>
                                    Tháng <?php echo e($m); ?>

                                </option>
                            <?php endfor; ?>
                        </select>
                        <select id="filter-year" class="form-select rounded-md border p-2 bg-white dark:bg-navy-700">
                            <?php for($y = now()->year; $y >= now()->year - 3; $y--): ?>
                                <option value="<?php echo e($y); ?>" <?php echo e($y == now()->year ? 'selected' : ''); ?>>
                                    <?php echo e($y); ?>

                                </option>
                            <?php endfor; ?>
                        </select>
                        <div x-data="{activeTab:'week'}" class="flex rounded-lg bg-slate-200 dark:bg-navy-700 p-1 space-x-1">
                            <button 
                                @click="activeTab = 'week'; loadChart('week')" 
                                :class="activeTab === 'week' ? 'bg-white dark:bg-navy-600 text-slate-800 dark:text-navy-100' : 'text-slate-600 dark:text-navy-200'"
                                class="btn px-4 py-1.5 text-sm font-medium rounded-md">
                                Theo tuần
                            </button>
                            <button 
                                @click="activeTab = 'month'; loadChart('month')" 
                                :class="activeTab === 'month' ? 'bg-white dark:bg-navy-600 text-slate-800 dark:text-navy-100' : 'text-slate-600 dark:text-navy-200'"
                                class="btn px-4 py-1.5 text-sm font-medium rounded-md">
                                Theo năm
                            </button>
                        </div>
                    </div>
                </div>
                <div class="ax-transparent-gridline h-80">
                    <div x-data x-ref="chart"></div>
                </div>
            </div>

            <!-- Top Products -->
           <!-- Top Products -->
<div class="card bg-white dark:bg-navy-800 rounded-xl shadow-sm p-6">
    <h2 class="text-lg font-semibold text-slate-800 dark:text-navy-100">
        Top sản phẩm bán chạy 
        <span class="text-sm text-slate-500">(10/2025)</span>
    </h2>

    <div class="mt-4 space-y-4">
        <!-- Sản phẩm 1 -->
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-navy-500 pb-3">
            <div>
                <p class="font-medium text-slate-700 dark:text-navy-100">
                    Source code AI Ứng Dụng Trí Tuệ Nhân Tạo Nhận Diện Hoa Quả Với Python
                </p>
                <p class="text-xs text-slate-500 dark:text-navy-200">Người đăng: UserID 2</p>
            </div>
            <span class="text-sm font-semibold text-emerald-600">6 lượt bán</span>
        </div>

        <!-- Sản phẩm 2 -->
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-navy-500 pb-3">
            <div>
                <p class="font-medium text-slate-700 dark:text-navy-100">
                    Thư viện
                </p>
                <p class="text-xs text-slate-500 dark:text-navy-200">Người đăng: UserID 3</p>
            </div>
            <span class="text-sm font-semibold text-emerald-600">3 lượt bán</span>
        </div>

        <!-- Sản phẩm 3 -->
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-navy-500 pb-3">
            <div>
                <p class="font-medium text-slate-700 dark:text-navy-100">
                    Share code website tour du lịch đặt phòng khách sạn Đặt phòng khách sạn đặt vé máy bay tour du lịch
                </p>
                <p class="text-xs text-slate-500 dark:text-navy-200">Người đăng: UserID 2</p>
            </div>
            <span class="text-sm font-semibold text-emerald-600">2 lượt bán</span>
        </div>
    </div>
</div>


            <!-- Product Type Stats -->
            <div class="card bg-white dark:bg-navy-800 rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-slate-800 dark:text-navy-100">Thống kê sản phẩm theo danh mục</h2>
                <div class="ax-transparent-gridline mt-4 h-80">
                    <div x-init="$nextTick(async () => {
                        try {
                            const response = await fetch('<?php echo e(route('admin.productTypeStats')); ?>');
                            const data = await response.json();
                            const seriesData = data.labels.map((label, index) => ({
                                x: label,
                                y: data.values[index]
                            }));
                            let options = {
                                series: [{ name: 'Số lượng sản phẩm', data: seriesData }],
                                chart: { type: 'bar', height: 350, toolbar: { show: false } },
                                plotOptions: { bar: { horizontal: true, borderRadius: 6, distributed: true } },
                                dataLabels: { enabled: true },
                                xaxis: { labels: { show: true }, title: { text: 'Số lượng sản phẩm' } },
                                yaxis: { labels: { show: false } },
                                colors: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#14b8a6', '#6366f1', '#84cc16'],
                                legend: {
                                    show: true,
                                    position: 'right',
                                    labels: { colors: '#cbd5e1' },
                                    formatter: function(_, opts) { return data.labels[opts.seriesIndex]; }
                                }
                            };
                            $el._x_chart = new ApexCharts($el, options);
                            $el._x_chart.render();
                        } catch (e) { console.error(e); }
                    });"></div>
                </div>
            </div>

            <!-- User Growth -->
            <div class="card bg-white dark:bg-navy-800 rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-slate-800 dark:text-navy-100">Tăng trưởng người dùng</h2>
                    <span class="text-sm text-slate-500 dark:text-navy-200">(Theo tháng trong năm nay)</span>
                </div>
                <div class="ax-transparent-gridline mt-4 h-80">
                    <div x-init="$nextTick(async () => {
                        try {
                            const response = await fetch('<?php echo e(route('admin.userGrowth')); ?>');
                            const data = await response.json();
                            let options = {
                                series: [{ name: 'Người dùng mới', data: data.values }],
                                chart: { type: 'line', height: 350, zoom: { enabled: false }, toolbar: { show: false } },
                                stroke: { curve: 'smooth', width: 3 },
                                dataLabels: { enabled: true },
                                xaxis: { categories: data.labels, title: { text: 'Tháng' } },
                                yaxis: { title: { text: 'Số lượng người dùng mới' } },
                                colors: ['#3b82f6'],
                                grid: { row: { colors: ['#f3f4f6', 'transparent'], opacity: 0.5 } }
                            };
                            $el._x_chart = new ApexCharts($el, options);
                            $el._x_chart.render();
                        } catch (e) { console.error(e); }
                    });"></div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="card bg-white dark:bg-navy-800 rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-slate-800 dark:text-navy-100">Giao dịch gần đây</h2>
                    <a href="#" class="text-sm font-medium text-primary hover:text-primary/80 dark:text-accent-light dark:hover:text-accent-light/80">
                        Xem tất cả
                    </a>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <table class="table w-full border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 dark:border-navy-500">
                                <th class="px-4 py-2 text-left text-sm font-semibold text-slate-700 dark:text-navy-100">ID</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-slate-700 dark:text-navy-100">Người dùng</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-slate-700 dark:text-navy-100">Số tiền</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-slate-700 dark:text-navy-100">Ngày</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-slate-700 dark:text-navy-100">Loại giao dịch</th>
                            </tr>
                        </thead>
                        <tbody id="transactionTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Quick Stats -->
            <div class="card bg-white dark:bg-navy-800 rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-slate-800 dark:text-navy-100 mb-4">Thống kê nhanh</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
                    <div class="rounded-lg bg-slate-100 dark:bg-navy-600 p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-center">
                            <p class="text-2xl font-bold text-slate-700 dark:text-navy-100"><?php echo e(\App\Models\User::count()); ?></p>
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="mt-2 text-sm text-slate-600 dark:text-navy-200">Người dùng</p>
                    </div>
                    <div class="rounded-lg bg-slate-100 dark:bg-navy-600 p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-center">
                            <p class="text-2xl font-bold text-slate-700 dark:text-navy-100"><?php echo e(\App\Models\Product::count()); ?></p>
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-6 text-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="mt-2 text-sm text-slate-600 dark:text-navy-200">Sản phẩm</p>
                    </div>
                    <div class="rounded-lg bg-slate-100 dark:bg-navy-600 p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-center">
                            <p class="text-2xl font-bold text-slate-700 dark:text-navy-100"><?php echo e(\App\Models\Bank::count()); ?></p>
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-6 text-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="mt-2 text-sm text-slate-600 dark:text-navy-200">Ngân hàng</p>
                    </div>
                    <div class="rounded-lg bg-slate-100 dark:bg-navy-600 p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-center">
                            <p class="text-2xl font-bold text-slate-700 dark:text-navy-100"><?php echo e(\App\Models\Post::count()); ?></p>
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-6 text-info" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                            </svg>
                        </div>
                        <p class="mt-2 text-sm text-slate-600 dark:text-navy-200">Tin tức</p>
                    </div>
                    <div class="rounded-lg bg-slate-100 dark:bg-navy-600 p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-center">
                            <p class="text-2xl font-bold text-slate-700 dark:text-navy-100"><?php echo e(\App\Models\Orders::count()); ?></p>
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-6 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                            </svg>
                        </div>
                        <p class="mt-2 text-sm text-slate-600 dark:text-navy-200">Giao dịch</p>
                    </div>
                    <?php
                        $pendingReports = \App\Models\Report::where('status', 'pending')->count();
                    ?>
                    <div class="rounded-lg bg-slate-100 dark:bg-navy-600 p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-center">
                            <p class="text-2xl font-bold text-slate-700 dark:text-navy-100"><?php echo e($pendingReports); ?></p>
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <p class="mt-2 text-sm text-slate-600 dark:text-navy-200">Báo cáo (<?php echo e($pendingReports); ?> đơn chưa xử lý)</p>
                    </div>
                    <?php
                        $pendingTickets = \App\Models\Ticket::where('status', 'pending')->count();
                    ?>
                    <div class="rounded-lg bg-slate-100 dark:bg-navy-600 p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-center">
                            <p class="text-2xl font-bold text-slate-700 dark:text-navy-100"><?php echo e($pendingTickets); ?></p>
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <p class="mt-2 text-sm text-slate-600 dark:text-navy-200">Yêu cầu hỗ trợ (<?php echo e($pendingTickets); ?> đơn chưa xử lý)</p>
                    </div>
                    <?php
                        $pendingWithdraws = \App\Models\Withdraw::where('status', 'pending')->count();
                    ?>
                    <div class="rounded-lg bg-slate-100 dark:bg-navy-600 p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-center">
                            <p class="text-2xl font-bold text-slate-700 dark:text-navy-100"><?php echo e($pendingWithdraws); ?></p>
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <p class="mt-2 text-sm text-slate-600 dark:text-navy-200">Yêu cầu rút tiền (<?php echo e($pendingWithdraws); ?> đơn chưa xử lý)</p>
                    </div>
                </div>
            </div>

            <!-- Deposit/Withdraw Pie Chart -->
            <div class="card bg-white dark:bg-navy-800 rounded-xl shadow-sm p-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-slate-800 dark:text-navy-100">Tỷ lệ Nạp / Rút</h2>
                    <div class="flex space-x-2 mt-2 sm:mt-0">
                        <select id="pie-month" class="form-select rounded-md border p-2 bg-white dark:bg-navy-700">
                            <?php for($m = 1; $m <= 12; $m++): ?>
                                <option value="<?php echo e($m); ?>" <?php echo e($m == now()->month ? 'selected' : ''); ?>>
                                    Tháng <?php echo e($m); ?>

                                </option>
                            <?php endfor; ?>
                        </select>
                        <select id="pie-year" class="form-select rounded-md border p-2 bg-white dark:bg-navy-700">
                            <?php for($y = now()->year; $y >= now()->year - 3; $y--): ?>
                                <option value="<?php echo e($y); ?>" <?php echo e($y == now()->year ? 'selected' : ''); ?>>
                                    <?php echo e($y); ?>

                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                <div class="ax-transparent-gridline h-80">
                    <div x-data x-ref="piechart"></div>
                </div>
            </div>

            <!-- Data Distribution Donut -->
            <div class="card bg-white dark:bg-navy-800 rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-slate-800 dark:text-navy-100 mb-4">Phân phối dữ liệu</h2>
                <div class="ax-transparent-gridline h-80">
                    <div x-init="$nextTick(() => {
                        let options = {
                            series: [<?php echo e(\App\Models\User::count()); ?>, <?php echo e(\App\Models\Product::count()); ?>, <?php echo e(\App\Models\Post::count()); ?>],
                            chart: { type: 'donut', height: 350 },
                            labels: ['Người dùng', 'Sản phẩm', 'Tin tức'],
                            colors: ['#22c55e', '#f59e0b', '#3b82f6'],
                            responsive: [{
                                breakpoint: 480,
                                options: { chart: { width: 200 }, legend: { position: 'bottom' } }
                            }]
                        };
                        $el._x_chart = new ApexCharts($el, options);
                        $el._x_chart.render();
                    });"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    function loadChart(type = 'week') {
        let el = document.querySelector('[x-ref=chart]');
        if (!el) return;

        let month = document.getElementById("filter-month").value;
        let year  = document.getElementById("filter-year").value;

        fetch(`/admin/dashboard/transactions?type=${type}&month=${month}&year=${year}`)
            .then(res => res.json())
            .then(data => {
                let categories = data.map(item => item.period);
                let deposits   = data.map(item => item.total_in);
                let withdraws  = data.map(item => item.total_out);

                let options = {
                    chart: { type: 'bar', height: 350, toolbar: { show: false } },
                    series: [
                        { name: 'Nạp', data: deposits },
                        { name: 'Rút', data: withdraws }
                    ],
                    xaxis: { categories: categories },
                    plotOptions: { bar: { horizontal: false, columnWidth: '40%' } },
                    dataLabels: { enabled: false },
                    stroke: { show: true, width: 2, colors: ['transparent'] },
                    yaxis: { title: { text: 'Số tiền (VNĐ)' } },
                    tooltip: { y: { formatter: val => val.toLocaleString() + ' đ' } }
                };

                if (el._x_chart) {
                    el._x_chart.updateOptions(options);
                } else {
                    el._x_chart = new ApexCharts(el, options);
                    el._x_chart.render();
                }
            });
    }

    function loadPieChart() {
        let el = document.querySelector('[x-ref=piechart]');
        if (!el) return;

        let month = document.getElementById("pie-month").value;
        let year  = document.getElementById("pie-year").value;

        fetch(`/admin/dashboard/transactions/pie?month=${month}&year=${year}`)
            .then(res => res.json())
            .then(data => {
                let total = (data.total_in || 0) + (data.total_out || 0);
                let inPercent = total > 0 ? (data.total_in / total * 100) : 0;
                let outPercent = total > 0 ? (data.total_out / total * 100) : 0;

                let options = {
                    series: [inPercent, outPercent],
                    chart: { type: 'pie', height: 350 },
                    labels: ['Nạp', 'Rút'],
                    colors: ['#1E90FF', '#FF6347'],
                    legend: { position: 'bottom' },
                    tooltip: {
                        y: {
                            formatter: (val, opts) => {
                                let index = opts.seriesIndex;
                                let rawVal = index === 0 ? data.total_in : data.total_out;
                                return rawVal.toLocaleString() + ' đ (' + val.toFixed(2) + '%)';
                            }
                        }
                    }
                };

                if (el._x_chart) {
                    el._x_chart.updateOptions(options);
                } else {
                    el._x_chart = new ApexCharts(el, options);
                    el._x_chart.render();
                }
            });
    }

    document.addEventListener("DOMContentLoaded", async function () {
        const tbody = document.getElementById("transactionTableBody");

        try {
            const res = await fetch("<?php echo e(route('admin.recent-transactions')); ?>");
            if (!res.ok) throw new Error("Request failed");

            const data = await res.json();
            tbody.innerHTML = "";

            if (!Array.isArray(data) || data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center py-4 text-slate-500 dark:text-navy-200">
                            Không có giao dịch nào gần đây
                        </td>
                    </tr>
                `;
                return;
            }

            data.forEach(t => {
                const date = t.transaction_date
                    ? new Date(t.transaction_date).toLocaleDateString('vi-VN')
                    : '—';

                const amount = (t.transfer_amount || 0).toLocaleString('vi-VN');

                let badgeClass = '';
                let badgeText = '';
                if (t.transfer_type === 'in') {
                    badgeClass = 'bg-success/20 text-success';
                    badgeText = 'Nạp tiền';
                } else if (t.transfer_type === 'out') {
                    badgeClass = 'bg-error/20 text-error';
                    badgeText = 'Rút tiền';
                } else {
                    badgeClass = 'bg-warning/20 text-warning';
                    badgeText = 'Khác';
                }

                tbody.insertAdjacentHTML('beforeend', `
                    <tr class="border-t border-slate-200 dark:border-navy-500 hover:bg-slate-50 dark:hover:bg-navy-700/50 transition-colors">
                        <td class="px-4 py-2">${t.id}</td>
                        <td class="px-4 py-2">${t.email ?? 'Không xác định'}</td>
                        <td class="px-4 py-2">${amount} ₫</td>
                        <td class="px-4 py-2">${date}</td>
                        <td class="px-4 py-2">
                            <span class="badge ${badgeClass} rounded-full px-2 py-1">${badgeText}</span>
                        </td>
                    </tr>
                `);
            });
        } catch (err) {
            console.error(err);
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center py-4 text-red-500">
                        Lỗi tải dữ liệu giao dịch
                    </td>
                </tr>
            `;
        }
    });

    // Event listeners for filter changes
    document.getElementById("pie-month").addEventListener("change", () => loadPieChart());
    document.getElementById("pie-year").addEventListener("change", () => loadPieChart());
    document.getElementById("filter-month").addEventListener("change", () => loadChart());
    document.getElementById("filter-year").addEventListener("change", () => loadChart());

    // Initial loads
    loadPieChart();
    loadChart('week');
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/dashboards/index.blade.php ENDPATH**/ ?>
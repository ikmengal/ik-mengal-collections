@extends('admin.layouts.master')
@section('title', 'Dashboard')
@section('page-title', 'eCommerce Dashboard')
@section('content')
    <div class="row">
        <!-- View sales -->
            <div class="col-xl-4 mb-4 col-lg-5 col-12">
                <div class="card">
                    <div class="d-flex align-items-end row">
                        <div class="col-7">
                            <div class="card-body text-nowrap">
                                <h5 class="card-title mb-0">Congratulations {{ auth()->user()->name ?? 'Admin' }}!</h5>
                                <p class="mb-2">Best seller of the month</p>
                                <h4 class="text-primary mb-1">PKR {{ number_format($monthRevenue) }}</h4>
                                <a href="javascript:;" class="btn btn-primary">View Sales</a>
                            </div>
                        </div>
                        <div class="col-5 text-center text-sm-left">
                            <div class="card-body pb-0 px-0 px-md-4">
                                <img src="{{ asset('admin/assets/img/illustrations/card-advance-sale.png') }}" height="140" alt="view sales" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <!-- View sales -->

        <!-- Statistics -->
            <div class="col-xl-8 mb-4 col-lg-7 col-12">
                <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between mb-3">
                    <h5 class="card-title mb-0">Statistics</h5>
                    <small class="text-muted">Updated 1 month ago</small>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row gy-3">
                    <div class="col-md-3 col-6">
                        <div class="d-flex align-items-center">
                        <div class="badge rounded-pill bg-label-primary me-3 p-2">
                            <i class="ti ti-chart-pie-2 ti-sm"></i>
                        </div>
                        <div class="card-info">
                            <h5 class="mb-0">{{ number_format($ordersCount) }}</h5>
                            <small>Sales</small>
                        </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="d-flex align-items-center">
                        <div class="badge rounded-pill bg-label-info me-3 p-2">
                            <i class="ti ti-users ti-sm"></i>
                        </div>
                        <div class="card-info">
                            <h5 class="mb-0">{{ number_format($customersCount) }}</h5>
                            <small>Customers</small>
                        </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="d-flex align-items-center">
                        <div class="badge rounded-pill bg-label-danger me-3 p-2">
                            <i class="ti ti-shopping-cart ti-sm"></i>
                        </div>
                        <div class="card-info">
                            <h5 class="mb-0">{{ number_format($productsCount) }}</h5>
                            <small>Products</small>
                        </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="d-flex align-items-center">
                        <div class="badge rounded-pill bg-label-success me-3 p-2">
                            <i class="ti ti-currency-dollar ti-sm"></i>
                        </div>
                        <div class="card-info">
                            <h5 class="mb-0">PKR {{ number_format($totalRevenue) }}</h5>
                            <small>Revenue</small>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>
        <!--/ Statistics -->

        @if(!empty($quickAlerts))
            <div class="col-12 mb-4">
                <div class="row g-4">
                    <div class="col-sm-6 col-xl-3">
                        <a href="{{ route('admin.reviews.index') }}" class="card h-100 text-decoration-none">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-muted small">Pending Reviews</div>
                                    <h4 class="mb-0">{{ number_format($quickAlerts['pending_reviews'] ?? 0) }}</h4>
                                </div>
                                <div class="badge rounded-pill bg-label-warning p-2"><i class="ti ti-stars ti-sm"></i></div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <a href="{{ route('admin.payments.index') }}" class="card h-100 text-decoration-none">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-muted small">Unpaid Orders</div>
                                    <h4 class="mb-0">{{ number_format($quickAlerts['unpaid_orders'] ?? 0) }}</h4>
                                </div>
                                <div class="badge rounded-pill bg-label-danger p-2"><i class="ti ti-credit-card-off ti-sm"></i></div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <a href="{{ route('admin.inventory.index') }}" class="card h-100 text-decoration-none">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-muted small">Low Stock Products</div>
                                    <h4 class="mb-0">{{ number_format($quickAlerts['low_stock'] ?? 0) }}</h4>
                                </div>
                                <div class="badge rounded-pill bg-label-info p-2"><i class="ti ti-package ti-sm"></i></div>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <a href="{{ route('admin.coupons.index') }}" class="card h-100 text-decoration-none">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-muted small">Active Coupons</div>
                                    <h4 class="mb-0">{{ number_format($quickAlerts['active_coupons'] ?? 0) }}</h4>
                                </div>
                                <div class="badge rounded-pill bg-label-success p-2"><i class="ti ti-ticket ti-sm"></i></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <div class="col-12 col-xxl-4 mb-4">
            <div class="row g-4">
            <!-- Orders Status -->
            <div class="col-12 col-sm-6 col-md-6 col-xxl-6">
                <div class="card h-100">
                <div class="card-header pb-0">
                    <h5 class="card-title mb-0" id="statOrdersCount">{{ number_format($ordersCount) }}</h5>
                    <small class="text-muted">Total Orders</small>
                </div>
                <div class="card-body">
                    <div id="expensesChart"></div>
                    <div class="d-flex justify-content-center gap-2 mt-2 small flex-wrap text-center">
                        <span><span class="badge badge-dot bg-warning me-1"></span>Pending <span id="statPendingOrders">{{ $pendingOrders }}</span></span>
                        <span><span class="badge badge-dot bg-success me-1"></span>Completed <span id="statCompletedOrders">{{ $completedOrders }}</span></span>
                        <span><span class="badge badge-dot bg-danger me-1"></span>Cancelled <span id="statCancelledOrders">{{ $cancelledOrders ?? 0 }}</span></span>
                    </div>
                </div>
                </div>
            </div>
            <!--/ Orders Status -->

            <!-- Profit last month -->
            <div class="col-12 col-sm-6 col-md-6 col-xxl-6">
                <div class="card h-100">
                <div class="card-header pb-0">
                    <h5 class="card-title mb-0">Revenue</h5>
                    <small class="text-muted">This Month</small>
                </div>
                <div class="card-body d-flex flex-column">
                    <div id="profitLastMonth"></div>
                    <div class="d-flex justify-content-between align-items-center mt-auto pt-3 gap-3">
                    <h4 class="mb-0">PKR {{ number_format($monthRevenue) }}</h4>
                    <small class="{{ $profitPercent >= 0 ? 'text-success' : 'text-danger' }} fw-semibold">{{ $profitPercent >= 0 ? '+' : '' }}{{ $profitPercent }}%</small>
                    </div>
                </div>
                </div>
            </div>
            <!--/ Profit last month -->

            <!-- Generated Leads -->
            <div class="col-12">
                <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap flex-sm-nowrap">
                    <div class="d-flex flex-column">
                        <div class="card-title mb-auto">
                        <h5 class="mb-1">New Customers</h5>
                        <small class="text-muted">This Month</small>
                        </div>
                        <div class="chart-statistics mt-3">
                        <h3 class="card-title mb-1">{{ number_format($newCustomersThisMonth) }}</h3>
                        <small class="text-muted fw-semibold">Total: {{ number_format($customersCount) }}</small>
                        </div>
                    </div>
                    <div id="generatedLeadsChart" style="min-width:180px;flex:1;"></div>
                    </div>
                </div>
                </div>
            </div>
            <!--/ Generated Leads -->
            </div>
        </div>

        <!-- Revenue Report -->
            <div class="col-12 col-xl-8 mb-4 col-lg-7">
                <div class="card">
                <div class="card-header pb-3">
                    <h5 class="m-0 me-2 card-title">Revenue Report</h5>
                </div>
                <div class="card-body">
                    <div class="row row-bordered g-0">
                    <div class="col-md-8">
                        <div id="totalRevenueChart"></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center mt-4">
                        <div class="dropdown">
                            <button
                            class="btn btn-sm btn-outline-primary dropdown-toggle"
                            type="button"
                            id="budgetId"
                            data-bs-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                            >
                            <script>
                                document.write(new Date().getFullYear());
                            </script>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="budgetId">
                            <a class="dropdown-item prev-year1" href="javascript:void(0);">
                                <script>
                                document.write(new Date().getFullYear() - 1);
                                </script>
                            </a>
                            <a class="dropdown-item prev-year2" href="javascript:void(0);">
                                <script>
                                document.write(new Date().getFullYear() - 2);
                                </script>
                            </a>
                            <a class="dropdown-item prev-year3" href="javascript:void(0);">
                                <script>
                                document.write(new Date().getFullYear() - 3);
                                </script>
                            </a>
                            </div>
                        </div>
                        </div>
                        <h3 class="text-center pt-4 mb-0">PKR {{ number_format($totalRevenue) }}</h3>
                        <p class="mb-4 text-center"><span class="fw-semibold">This Month: </span>PKR {{ number_format($monthRevenue) }}</p>
                        <div class="px-3">
                        <div id="budgetChart"></div>
                        </div>
                        <div class="text-center mt-4">
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-primary">View Orders</a>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>
        <!--/ Revenue Report -->

        <!-- Earning Reports -->
            <div class="col-xl-4 col-lg-5 col-md-6 mb-4">
                <div class="card h-100">
                <div class="card-header d-flex justify-content-between">
                    <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Earning Reports</h5>
                    <small class="text-muted">Weekly Earnings Overview</small>
                    </div>
                    <div class="dropdown">
                    <button
                        class="btn p-0"
                        type="button"
                        id="earningReports"
                        data-bs-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >
                        <i class="ti ti-dots-vertical ti-sm text-muted"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="earningReports">
                        <a class="dropdown-item" href="javascript:void(0);">Download</a>
                        <a class="dropdown-item" href="javascript:void(0);" id="dashboardRefreshBtn">Refresh</a>
                        <a class="dropdown-item" href="javascript:void(0);">Share</a>
                    </div>
                    </div>
                </div>
                <div class="card-body pb-0">
                    <ul class="p-0 m-0">
                    <li class="d-flex mb-3">
                        <div class="avatar flex-shrink-0 me-3">
                        <span class="avatar-initial rounded bg-label-primary"
                            ><i class="ti ti-chart-pie-2 ti-sm"></i
                        ></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                        <div class="me-2">
                            <h6 class="mb-0">Net Revenue</h6>
                            <small class="text-muted">All completed orders</small>
                        </div>
                        <div class="user-progress">
                            <small>PKR {{ number_format($totalRevenue) }}</small>
                        </div>
                        </div>
                    </li>
                    <li class="d-flex mb-3">
                        <div class="avatar flex-shrink-0 me-3">
                        <span class="avatar-initial rounded bg-label-success"
                            ><i class="ti ti-currency-dollar ti-sm"></i
                        ></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                        <div class="me-2">
                            <h6 class="mb-0">Paid Income</h6>
                            <small class="text-muted">Paid orders</small>
                        </div>
                        <div class="user-progress">
                            <small>PKR {{ number_format($totalIncome) }}</small>
                        </div>
                        </div>
                    </li>
                    <li class="d-flex mb-3">
                        <div class="avatar flex-shrink-0 me-3">
                        <span class="avatar-initial rounded bg-label-secondary"
                            ><i class="ti ti-credit-card ti-sm"></i
                        ></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                        <div class="me-2">
                            <h6 class="mb-0">Cancelled Amount</h6>
                            <small class="text-muted">Cancelled orders</small>
                        </div>
                        <div class="user-progress">
                            <small>PKR {{ number_format($totalExpenses) }}</small>
                        </div>
                        </div>
                    </li>
                    </ul>
                    <div id="reportBarChart"></div>
                </div>
                </div>
            </div>
        <!--/ Earning Reports -->

        <!-- Popular Product -->
            <div class="col-md-6 col-xl-4 mb-4">
                <div class="card h-100">
                <div class="card-header d-flex justify-content-between">
                    <div class="card-title m-0 me-2">
                    <h5 class="m-0 me-2">Popular Products</h5>
                    <small class="text-muted">Top selling products</small>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="p-0 m-0">
                    @forelse($topProducts as $p)
                    <li class="d-flex mb-4 pb-1">
                        <div class="me-3">
                        @if(!empty($p->image_path))
                            <img src="{{ $p->image_path }}" alt="{{ $p->product_name }}" class="rounded" width="46" height="46" style="object-fit:cover;" />
                        @else
                            <span class="avatar-initial rounded bg-label-primary p-2"><i class="ti ti-package"></i></span>
                        @endif
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                        <div class="me-2">
                            <h6 class="mb-0">{{ $p->product_name }}</h6>
                            <small class="text-muted d-block">Sold: {{ number_format((float)$p->qty_sold) }}</small>
                        </div>
                        <div class="user-progress d-flex align-items-center gap-1">
                            <p class="mb-0 fw-semibold">PKR {{ number_format((float)$p->revenue) }}</p>
                        </div>
                        </div>
                    </li>
                    @empty
                    <li class="text-muted">No sales data yet.</li>
                    @endforelse
                    </ul>
                </div>
                </div>
            </div>
        <!--/ Popular Product -->

        <!-- Recent Order Locations -->
            <div class="col-md-6 col-xl-4 col-xl-4 mb-4">
                <div class="card h-100">
                <div class="card-header d-flex justify-content-between pb-2 mb-1">
                    <div class="card-title mb-1">
                    <h5 class="m-0 me-2">Recent Deliveries</h5>
                    <small class="text-muted">Latest order locations</small>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="timeline timeline-advance mb-0 pb-1">
                        @forelse($recentOrders->take(4) as $order)
                        <li class="timeline-item ps-4 {{ $loop->last ? 'border-0' : 'border-left-dashed' }}">
                            <span class="timeline-indicator {{ $order->status === 'delivered' ? 'timeline-indicator-success' : 'timeline-indicator-primary' }}">
                                <i class="ti {{ $order->status === 'delivered' ? 'ti-circle-check' : 'ti-map-pin' }}"></i>
                            </span>
                            <div class="timeline-event ps-0 pb-0" style="min-width:0;">
                                <div class="timeline-header">
                                    <small class="text-{{ $order->status === 'delivered' ? 'success' : 'primary' }} text-uppercase fw-semibold">{{ $order->status_label ?? ucfirst($order->status) }}</small>
                                </div>
                                <h6 class="mb-1" style="white-space:normal;word-break:break-word;">{{ $order->customer_name }}</h6>
                                <p class="text-muted mb-0 text-wrap">{{ collect([$order->address ?? $order->address_line1 ?? null, $order->city, $order->country])->filter()->implode(', ') ?: 'â€”' }}</p>
                                <small class="text-muted d-block" style="white-space:normal;word-break:break-word;">{{ $order->order_number }} &bull; PKR {{ number_format((float)$order->total) }}</small>
                            </div>
                        </li>
                        @empty
                        <li class="text-muted">No orders yet.</li>
                        @endforelse
                    </ul>
                </div>
                </div>
            </div>
        <!--/ Recent Order Locations -->

        <!-- Transactions -->
            <div class="col-md-6 col-xl-4 mb-4">
                <div class="card h-100">
                <div class="card-header d-flex justify-content-between">
                    <div class="card-title m-0 me-2">
                    <h5 class="m-0 me-2">Recent Orders</h5>
                    <small class="text-muted">Latest store activity</small>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="p-0 m-0">
                    @forelse($recentTransactions as $order)
                    <li class="d-flex mb-3 pb-1 align-items-center">
                        <div class="badge bg-label-primary rounded me-3 p-2">
                        <i class="ti ti-shopping-cart ti-sm"></i>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                        <div class="me-2">
                            <h6 class="mb-0">{{ $order->order_number }}</h6>
                            <small class="text-muted d-block">{{ $order->customer_name }}</small>
                        </div>
                        <div class="user-progress d-flex align-items-center gap-1">
                            <h6 class="mb-0">PKR {{ number_format((float)$order->total) }}</h6>
                        </div>
                        </div>
                    </li>
                    @empty
                    <li class="text-muted">No orders yet.</li>
                    @endforelse
                    </ul>
                </div>
                </div>
            </div>
        <!--/ Transactions -->

        <!-- Recent Orders / Invoices -->
            <div class="col-lg-8 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-1">Recent Orders</h5>
                            <small class="text-muted">Latest orders with invoice download</small>
                        </div>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table border-top align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="text-end">Invoice</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                    @php $s=$order->status; $cls = match($s){'delivered'=>'bg-label-success','pending'=>'bg-label-warning','cancelled'=>'bg-label-danger','shipped','processing'=>'bg-label-info','confirmed'=>'bg-label-primary',default=>'bg-label-secondary'}; @endphp
                                    <tr>
                                        <td class="fw-medium"><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                        <td>{{ $order->customer_name }}</td>
                                        <td>PKR {{ number_format((float)$order->total) }}</td>
                                        <td>{{ $order->created_at?->format('d M Y') }}</td>
                                        <td><span class="badge {{ $cls }}">{{ $order->status_label ?? ucfirst($s) }}</span></td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.orders.invoice', $order) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="ti ti-file-download me-1"></i>PDF
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">No orders yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <!-- /Recent Orders / Invoices -->
    </div>
@endsection
@push('scripts')
    <script>
        window.dashboardData = {
            expensesPercent: {{ (int) ($expensesPercent ?? 0) }},
            pendingOrders: {{ (int) ($pendingOrders ?? 0) }},
            completedOrders: {{ (int) ($completedOrders ?? 0) }},
            cancelledOrders: {{ (int) ($cancelledOrders ?? 0) }},
            ordersCount: {{ (int) ($ordersCount ?? 0) }},
            newCustomersThisMonth: {{ (int) ($newCustomersThisMonth ?? 0) }},
            leadLabels: @json($leadLabels),
            leadSeries: @json($leadSeries),
            profitSeries: @json($monthlySales),
            earningSeries: @json($earningSeries),
            earningLabels: @json($earningLabels),
            monthlySales: @json($monthlySales),
            monthlyExpenses: @json($monthlyExpenses),
            monthlyOrders: @json($monthlyOrders),
            monthLabels: @json($monthLabels),
            totalRevenue: {{ (float) ($totalRevenue ?? 0) }},
            monthRevenue: {{ (float) ($monthRevenue ?? 0) }}
        };

        function renderDashboardCharts() {
            if (typeof ApexCharts === 'undefined') return;
            const d = window.dashboardData || {};

            const el = document.querySelector('#totalRevenueChart');
            if (el) {
                el.innerHTML = '';
                new ApexCharts(el, {
                    series: [
                        { name: 'Earning', data: d.monthlySales || [] },
                        { name: 'Cancelled Amount', data: d.monthlyExpenses || [] }
                    ],
                    chart: { height: 300, stacked: true, type: 'bar', toolbar: { show: false } },
                    plotOptions: { bar: { columnWidth: '30%', borderRadius: 6 } },
                    colors: ['#7367f0', '#ff9f43'],
                    dataLabels: { enabled: false },
                    xaxis: { categories: d.monthLabels || [] },
                    legend: { position: 'top' },
                    grid: { strokeDashArray: 4 }
                }).render();
            }

            const budgetEl = document.querySelector('#budgetChart');
            if (budgetEl) {
                budgetEl.innerHTML = '';
                new ApexCharts(budgetEl, {
                    series: [{ name: 'Sales', data: d.monthlySales || [] }],
                    chart: { height: 100, type: 'line', toolbar: { show: false }, zoom: { enabled: false } },
                    stroke: { curve: 'smooth', width: 2 },
                    colors: ['#7367f0'],
                    xaxis: { categories: d.monthLabels || [], labels: { show:false }, axisTicks:{show:false}, axisBorder:{show:false} },
                    yaxis: { show:false }, grid: { show:false, padding:{top:-30,bottom:-15,left:25} }, markers:{size:0}
                }).render();
            }

            const expensesEl = document.querySelector('#expensesChart');
            if (expensesEl) {
                expensesEl.innerHTML = '';
                const pending = Number(d.pendingOrders || 0);
                const completed = Number(d.completedOrders || 0);
                const cancelled = Number(d.cancelledOrders || 0);
                const others = Math.max(0, Number(d.ordersCount || 0) - pending - completed - cancelled);
                let series = [pending, completed, cancelled, others];
                let labels = ['Pending', 'Completed', 'Cancelled', 'Other'];
                let colors = ['#ff9f43', '#28c76f', '#ea5455', '#dfe3e8'];
                if ((pending + completed + cancelled + others) === 0) {
                    series = [1];
                    labels = ['No Orders'];
                    colors = ['#eceef1'];
                } else {
                    const fsArr = [], fl = [], fc = [];
                    series.forEach((v,i)=>{ if(v>0){ fsArr.push(v); fl.push(labels[i]); fc.push(colors[i]); } });
                    if (fsArr.length) { series = fsArr; labels = fl; colors = fc; }
                }
                new ApexCharts(expensesEl, {
                    chart: { height: 150, type: 'donut' },
                    series: series,
                    labels: labels,
                    colors: colors,
                    legend: { show: false },
                    dataLabels: { enabled: false },
                    stroke: { width: 1, colors: ['#fff'] },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '70%',
                                labels: {
                                    show: true,
                                    name: { show: true, fontSize: '13px', color: '#6f6b7d', offsetY: -4 },
                                    value: { show: true, fontSize: '22px', fontWeight: 700, offsetY: 2, formatter: function(v){ return v; } },
                                    total: {
                                        show: true,
                                        label: 'Total',
                                        fontSize: '12px',
                                        color: '#a5a3ae',
                                        formatter: function(){ return String(d.ordersCount || 0); }
                                    }
                                }
                            }
                        }
                    }
                }).render();
            }

            const profitEl = document.querySelector('#profitLastMonth');
            if (profitEl) {
                profitEl.innerHTML = '';
                new ApexCharts(profitEl, {
                    chart: { height: 150, type: 'area', toolbar: { show:false }, sparkline:{enabled:true} },
                    series: [{ name:'Revenue', data: d.monthlySales || [] }],
                    stroke: { curve:'smooth', width:2 },
                    fill: { opacity: 0.2 },
                    colors: ['#28c76f'],
                    tooltip: { x:{show:false} }
                }).render();
            }

            const leadsEl = document.querySelector('#generatedLeadsChart');
            if (leadsEl) {
                leadsEl.innerHTML = '';
                const lSeries = (Array.isArray(d.leadSeries) && d.leadSeries.length) ? d.leadSeries.map(v => Number(v)||0) : [];
                const lLabels = (Array.isArray(d.leadLabels) && d.leadLabels.length) ? d.leadLabels : [];
                const hasLeadData = lSeries.some(v => v > 0);
                const centerValue = Number(d.newCustomersThisMonth || 0);
                new ApexCharts(leadsEl, {
                    chart: { height: 170, type: 'donut' },
                    series: hasLeadData ? lSeries : [1],
                    labels: hasLeadData ? lLabels : ['No sales yet'],
                    colors: hasLeadData ? ['#7367f0','#28c76f','#ff9f43','#ea5455','#00cfe8'] : ['#e9ecef'],
                    legend: { show:false },
                    dataLabels: { enabled:false },
                    stroke: { width: 2, colors: ['#fff'] },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '72%',
                                labels: {
                                    show: true,
                                    name: { show: true, fontSize: '12px', color: '#6f6b7d', offsetY: 18 },
                                    value: {
                                        show: true,
                                        fontSize: '22px',
                                        fontWeight: 700,
                                        color: '#5d596c',
                                        offsetY: -10,
                                        formatter: function() { return String(centerValue); }
                                    },
                                    total: {
                                        show: true,
                                        showAlways: true,
                                        label: hasLeadData ? 'New' : 'No Sales',
                                        fontSize: '12px',
                                        color: '#a5a3ae',
                                        formatter: function() { return String(centerValue); }
                                    }
                                }
                            }
                        }
                    },
                    tooltip: { enabled: hasLeadData }
                }).render();
            }

            const reportEl = document.querySelector('#reportBarChart');
            if (reportEl) {
                reportEl.innerHTML = '';
                const earningData = (Array.isArray(d.earningSeries) && d.earningSeries.length) ? d.earningSeries.map(v => Number(v)||0) : [0,0,0,0,0,0,0];
                const earningCats = (Array.isArray(d.earningLabels) && d.earningLabels.length) ? d.earningLabels : ['Mo','Tu','We','Th','Fr','Sa','Su'];
                const jsDay = new Date().getDay(); // 0=Sun ... 6=Sat
                const todayIndex = jsDay === 0 ? 6 : jsDay - 1; // Mon=0 ... Sun=6
                const maxVal = Math.max(...earningData, 0);
                const displayData = earningData.map(v => (maxVal === 0 ? 1 : (v > 0 ? v : Math.max(maxVal * 0.08, 1))));
                const barColors = earningData.map((v, i) => {
                    if (i === todayIndex) return '#7367f0';
                    return v > 0 ? '#cfc9ff' : '#eceaf7';
                });

                new ApexCharts(reportEl, {
                    chart: { height: 160, type:'bar', toolbar:{show:false} },
                    series: [{ name:'Earning', data: displayData }],
                    plotOptions: { bar: { borderRadius: 5, columnWidth: '40%', distributed: true } },
                    colors: barColors,
                    dataLabels: { enabled:false },
                    legend: { show:false },
                    xaxis: {
                        categories: earningCats,
                        axisTicks:{show:false},
                        axisBorder:{show:false},
                        labels: { style: { colors: earningCats.map((_,i)=> i===todayIndex ? '#7367f0' : '#a8aaae'), fontWeight: 500 } }
                    },
                    yaxis: { show:false },
                    grid: { show:false, padding:{top:-10,bottom:-5} },
                    tooltip: {
                        y: {
                            formatter: function(val, opts) {
                                const real = earningData[opts.dataPointIndex] || 0;
                                return 'PKR ' + Number(real).toLocaleString();
                            }
                        }
                    }
                }).render();
            }
        }

        async function refreshDashboard() {
            try {
                const res = await fetch(@json(route('admin.dashboard')), { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
                const data = await res.json();
                if (data.charts) {
                    window.dashboardData = Object.assign({}, window.dashboardData, data.charts);
                    renderDashboardCharts();
                }
                if (data.stats) {
                    const s = data.stats;
                    const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
                    set('statOrdersCount', Number(s.ordersCount||0).toLocaleString());
                    set('statPendingOrders', Number(s.pendingOrders||0).toLocaleString());
                    set('statCompletedOrders', Number(s.completedOrders||0).toLocaleString());
                    set('statCancelledOrders', Number(s.cancelledOrders||0).toLocaleString());
                }
                if (window.toastr) toastr.success('Dashboard updated.');
            } catch (e) {
                if (window.toastr) toastr.error('Dashboard refresh failed.');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            renderDashboardCharts();
            document.getElementById('dashboardRefreshBtn')?.addEventListener('click', function(e){ e.preventDefault(); refreshDashboard(); });
        });
    </script>
@endpush

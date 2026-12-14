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
                            <h5 class="card-title mb-0">Congratulations {{ auth()->user()->name ?? 'Admin' }}! 🎉</h5>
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

        <div class="col-xl-4 col-12">
            <div class="row">
            <!-- Expenses -->
            <div class="col-xl-6 mb-4 col-md-3 col-6">
                <div class="card">
                <div class="card-header pb-0">
                    <h5 class="card-title mb-0">{{ number_format($ordersCount) }}</h5>
                    <small class="text-muted">Expenses</small>
                </div>
                <div class="card-body">
                    <div id="expensesChart"></div>
                    <div class="mt-md-2 text-center mt-lg-3 mt-3">
                    <small class="text-muted mt-3">Total orders in your store</small>
                    </div>
                </div>
                </div>
            </div>
            <!--/ Expenses -->

            <!-- Profit last month -->
            <div class="col-xl-6 mb-4 col-md-3 col-6">
                <div class="card">
                <div class="card-header pb-0">
                    <h5 class="card-title mb-0">Profit</h5>
                    <small class="text-muted">Last Month</small>
                </div>
                <div class="card-body">
                    <div id="profitLastMonth"></div>
                    <div class="d-flex justify-content-between align-items-center mt-3 gap-3">
                    <h4 class="mb-0">PKR {{ number_format($totalRevenue) }}</h4>
                    <small class="text-success">+8.24%</small>
                    </div>
                </div>
                </div>
            </div>
            <!--/ Profit last month -->

            <!-- Generated Leads -->
            <div class="col-xl-12 mb-4 col-md-6">
                <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                    <div class="d-flex flex-column">
                        <div class="card-title mb-auto">
                        <h5 class="mb-1 text-nowrap">Generated Leads</h5>
                        <small>Monthly Report</small>
                        </div>
                        <div class="chart-statistics">
                        <h3 class="card-title mb-1">{{ number_format($pendingOrders) }}</h3>
                        <small class="text-success text-nowrap fw-semibold"
                            ><i class="ti ti-chevron-up me-1"></i> 15.8%</small
                        >
                        </div>
                    </div>
                    <div id="generatedLeadsChart"></div>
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
                    <p class="mb-4 text-center"><span class="fw-semibold">Budget: </span>56,800</p>
                    <div class="px-3">
                    <div id="budgetChart"></div>
                    </div>
                    <div class="text-center mt-4">
                    <button type="button" class="btn btn-primary">Increase Button</button>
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
                    <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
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
                        <h6 class="mb-0">Net Profit</h6>
                        <small class="text-muted">12.4k Sales</small>
                    </div>
                    <div class="user-progress">
                        <small>$1,619</small><i class="ti ti-chevron-up text-success ms-3"></i>
                        <small class="text-muted">18.6%</small>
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
                        <h6 class="mb-0">Total Income</h6>
                        <small class="text-muted">Sales, Affiliation</small>
                    </div>
                    <div class="user-progress">
                        <small>$3,571</small><i class="ti ti-chevron-up text-success ms-3"></i>
                        <small class="text-muted">39.6%</small>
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
                        <h6 class="mb-0">Total Expenses</h6>
                        <small class="text-muted">ADVT, Marketing</small>
                    </div>
                    <div class="user-progress">
                        <small>$430</small><i class="ti ti-chevron-up text-success ms-3"></i>
                        <small class="text-muted">52.8%</small>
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

        <!-- Sales by Countries tabs-->
        <div class="col-md-6 col-xl-4 col-xl-4 mb-4">
            <div class="card h-100">
            <div class="card-header d-flex justify-content-between pb-2 mb-1">
                <div class="card-title mb-1">
                <h5 class="m-0 me-2">Sales by Countries</h5>
                <small class="text-muted">62 Deliveries in Progress</small>
                </div>
                <div class="dropdown">
                <button
                    class="btn p-0"
                    type="button"
                    id="salesByCountryTabs"
                    data-bs-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                >
                    <i class="ti ti-dots-vertical ti-sm text-muted"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="salesByCountryTabs">
                    <a class="dropdown-item" href="javascript:void(0);">Download</a>
                    <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                    <a class="dropdown-item" href="javascript:void(0);">Share</a>
                </div>
                </div>
            </div>
            <div class="card-body">
                <div class="nav-align-top">
                <ul class="nav nav-tabs nav-fill" role="tablist">
                    <li class="nav-item">
                    <button
                        type="button"
                        class="nav-link active"
                        role="tab"
                        data-bs-toggle="tab"
                        data-bs-target="#navs-justified-new"
                        aria-controls="navs-justified-new"
                        aria-selected="true"
                    >
                        New
                    </button>
                    </li>
                    <li class="nav-item">
                    <button
                        type="button"
                        class="nav-link"
                        role="tab"
                        data-bs-toggle="tab"
                        data-bs-target="#navs-justified-link-preparing"
                        aria-controls="navs-justified-link-preparing"
                        aria-selected="false"
                    >
                        Preparing
                    </button>
                    </li>
                    <li class="nav-item">
                    <button
                        type="button"
                        class="nav-link"
                        role="tab"
                        data-bs-toggle="tab"
                        data-bs-target="#navs-justified-link-shipping"
                        aria-controls="navs-justified-link-shipping"
                        aria-selected="false"
                    >
                        Shipping
                    </button>
                    </li>
                </ul>
                <div class="tab-content pb-0">
                    <div class="tab-pane fade show active" id="navs-justified-new" role="tabpanel">
                    <ul class="timeline timeline-advance timeline-advance mb-2 pb-1">
                        <li class="timeline-item ps-4 border-left-dashed">
                        <span class="timeline-indicator timeline-indicator-success">
                            <i class="ti ti-circle-check"></i>
                        </span>
                        <div class="timeline-event ps-0 pb-0">
                            <div class="timeline-header">
                            <small class="text-success text-uppercase fw-semibold">sender</small>
                            </div>
                            <h6 class="mb-0">Myrtle Ullrich</h6>
                            <p class="text-muted mb-0 text-nowrap">101 Boulder, California(CA), 95959</p>
                        </div>
                        </li>
                        <li class="timeline-item ps-4 border-0">
                        <span class="timeline-indicator timeline-indicator-primary">
                            <i class="ti ti-map-pin"></i>
                        </span>
                        <div class="timeline-event ps-0 pb-0">
                            <div class="timeline-header">
                            <small class="text-primary text-uppercase fw-semibold">Receiver</small>
                            </div>
                            <h6 class="mb-0">Barry Schowalter</h6>
                            <p class="text-muted mb-0 text-nowrap">939 Orange, California(CA),92118</p>
                        </div>
                        </li>
                    </ul>
                    <div class="border-bottom border-bottom-dashed mt-0 mb-4"></div>
                    <ul class="timeline timeline-advance mb-0">
                        <li class="timeline-item ps-4 border-left-dashed">
                        <span class="timeline-indicator timeline-indicator-success">
                            <i class="ti ti-circle-check"></i>
                        </span>
                        <div class="timeline-event ps-0 pb-0">
                            <div class="timeline-header">
                            <small class="text-success text-uppercase fw-semibold">sender</small>
                            </div>
                            <h6 class="mb-0">Veronica Herman</h6>
                            <p class="text-muted mb-0 text-nowrap">162 Windsor, California(CA), 95492</p>
                        </div>
                        </li>
                        <li class="timeline-item ps-4 border-0">
                        <span class="timeline-indicator timeline-indicator-primary">
                            <i class="ti ti-map-pin"></i>
                        </span>
                        <div class="timeline-event ps-0 pb-0">
                            <div class="timeline-header">
                            <small class="text-primary text-uppercase fw-semibold">Receiver</small>
                            </div>
                            <h6 class="mb-0">Helen Jacobs</h6>
                            <p class="text-muted mb-0 text-nowrap">487 Sunset, California(CA), 94043</p>
                        </div>
                        </li>
                    </ul>
                    </div>

                    <div class="tab-pane fade" id="navs-justified-link-preparing" role="tabpanel">
                    <ul class="timeline timeline-advance mb-2 pb-1">
                        <li class="timeline-item ps-4 border-left-dashed">
                        <span class="timeline-indicator timeline-indicator-success">
                            <i class="ti ti-circle-check"></i>
                        </span>
                        <div class="timeline-event ps-0 pb-0">
                            <div class="timeline-header">
                            <small class="text-success text-uppercase fw-semibold">sender</small>
                            </div>
                            <h6 class="mb-0">Barry Schowalter</h6>
                            <p class="text-muted mb-0 text-nowrap">939 Orange, California(CA),92118</p>
                        </div>
                        </li>
                        <li class="timeline-item ps-4 border-0 border-left-dashed">
                        <span class="timeline-indicator timeline-indicator-primary">
                            <i class="ti ti-map-pin"></i>
                        </span>
                        <div class="timeline-event ps-0 pb-0">
                            <div class="timeline-header">
                            <small class="text-primary text-uppercase fw-semibold">Receiver</small>
                            </div>
                            <h6 class="mb-0">Myrtle Ullrich</h6>
                            <p class="text-muted mb-0 text-nowrap">101 Boulder, California(CA), 95959</p>
                        </div>
                        </li>
                    </ul>
                    <div class="border-bottom border-bottom-dashed mt-0 mb-4"></div>
                    <ul class="timeline timeline-advance mb-0">
                        <li class="timeline-item ps-4 border-left-dashed">
                        <span class="timeline-indicator timeline-indicator-success">
                            <i class="ti ti-circle-check"></i>
                        </span>
                        <div class="timeline-event ps-0 pb-0">
                            <div class="timeline-header">
                            <small class="text-success text-uppercase fw-semibold">sender</small>
                            </div>
                            <h6 class="mb-0">Veronica Herman</h6>
                            <p class="text-muted mb-0 text-nowrap">162 Windsor, California(CA), 95492</p>
                        </div>
                        </li>
                        <li class="timeline-item ps-4 border-0">
                        <span class="timeline-indicator timeline-indicator-primary">
                            <i class="ti ti-map-pin"></i>
                        </span>
                        <div class="timeline-event ps-0 pb-0">
                            <div class="timeline-header">
                            <small class="text-primary text-uppercase fw-semibold">Receiver</small>
                            </div>
                            <h6 class="mb-0">Helen Jacobs</h6>
                            <p class="text-muted mb-0 text-nowrap">487 Sunset, California(CA), 94043</p>
                        </div>
                        </li>
                    </ul>
                    </div>
                    <div class="tab-pane fade" id="navs-justified-link-shipping" role="tabpanel">
                    <ul class="timeline timeline-advance mb-2 pb-1">
                        <li class="timeline-item ps-4 border-left-dashed">
                        <span class="timeline-indicator timeline-indicator-success">
                            <i class="ti ti-circle-check"></i>
                        </span>
                        <div class="timeline-event ps-0 pb-0">
                            <div class="timeline-header">
                            <small class="text-success text-uppercase fw-semibold">sender</small>
                            </div>
                            <h6 class="mb-0">Veronica Herman</h6>
                            <p class="text-muted mb-0 text-nowrap">101 Boulder, California(CA), 95959</p>
                        </div>
                        </li>
                        <li class="timeline-item ps-4 border-0">
                        <span class="timeline-indicator timeline-indicator-primary">
                            <i class="ti ti-map-pin"></i>
                        </span>
                        <div class="timeline-event ps-0 pb-0">
                            <div class="timeline-header">
                            <small class="text-primary text-uppercase fw-semibold">Receiver</small>
                            </div>
                            <h6 class="mb-0">Barry Schowalter</h6>
                            <p class="text-muted mb-0 text-nowrap">939 Orange, California(CA),92118</p>
                        </div>
                        </li>
                    </ul>
                    <div class="border-bottom border-bottom-dashed mt-0 mb-4"></div>
                    <ul class="timeline timeline-advance mb-0">
                        <li class="timeline-item ps-4 border-left-dashed">
                        <span class="timeline-indicator timeline-indicator-success">
                            <i class="ti ti-circle-check"></i>
                        </span>
                        <div class="timeline-event ps-0 pb-0">
                            <div class="timeline-header">
                            <small class="text-success text-uppercase fw-semibold">sender</small>
                            </div>
                            <h6 class="mb-0">Myrtle Ullrich</h6>
                            <p class="text-muted mb-0 text-nowrap">162 Windsor, California(CA), 95492</p>
                        </div>
                        </li>
                        <li class="timeline-item ps-4 border-0">
                        <span class="timeline-indicator timeline-indicator-primary">
                            <i class="ti ti-map-pin"></i>
                        </span>
                        <div class="timeline-event ps-0 pb-0">
                            <div class="timeline-header">
                            <small class="text-primary text-uppercase fw-semibold">Receiver</small>
                            </div>
                            <h6 class="mb-0">Helen Jacobs</h6>
                            <p class="text-muted mb-0 text-nowrap">487 Sunset, California(CA), 94043</p>
                        </div>
                        </li>
                    </ul>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>
        <!--/ Sales by Countries tabs -->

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
        monthRevenue: {{ (float) ($monthRevenue ?? 0) }},
        ordersCount: {{ (int) ($ordersCount ?? 0) }}
    };
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof ApexCharts === 'undefined') return;
        const el = document.querySelector('#totalRevenueChart');
        if (el && !el.__ikRendered) {
            el.innerHTML = '';
            new ApexCharts(el, {
            series: [
              { name: 'Earning', data: window.dashboardData.monthlySales },
              { name: 'Expense', data: window.dashboardData.monthlyExpenses }
            ],
            chart: { height: 300, stacked: true, type: 'bar', toolbar: { show: false } },
            plotOptions: { bar: { columnWidth: '30%', borderRadius: 6 } },
            colors: ['#7367f0', '#ff9f43'],
            dataLabels: { enabled: false },
            xaxis: { categories: window.dashboardData.monthLabels },
            legend: { position: 'top' },
            grid: { strokeDashArray: 4 }
            }).render();
            el.__ikRendered = true;
        }
        const budgetEl = document.querySelector('#budgetChart');
        if (budgetEl && !budgetEl.__ikRendered) {
            budgetEl.innerHTML = '';
            new ApexCharts(budgetEl, {
            series: [{ name: 'Sales', data: window.dashboardData.monthlySales }],
            chart: { height: 100, type: 'line', toolbar: { show: false }, zoom: { enabled: false } },
            stroke: { curve: 'smooth', width: 2 },
            colors: ['#7367f0'],
            xaxis: { categories: window.dashboardData.monthLabels, labels: { show:false }, axisTicks:{show:false}, axisBorder:{show:false} },
            yaxis: { show:false }, grid: { show:false, padding:{top:-30,bottom:-15,left:25} }, markers:{size:0}
            }).render();
            budgetEl.__ikRendered = true;
        }
    });
</script>
@endpush

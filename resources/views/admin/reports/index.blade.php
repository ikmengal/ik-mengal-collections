@extends('admin.layouts.master')
@section('title', 'Reports')

@section('content')
<div class="card mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h4 class="mb-1">Reports & Analytics</h4>
            <p class="mb-0 text-muted">Track sales, orders, product performance, and payment status.</p>
        </div>
        <div class="text-muted small">Showing: {{ \Carbon\Carbon::parse($from)->format('d M Y') }} - {{ \Carbon\Carbon::parse($to)->format('d M Y') }}</div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filters</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">From Date</label>
                <input type="date" name="from" value="{{ $from }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">To Date</label>
                <input type="date" name="to" value="{{ $to }}" class="form-control">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Apply</button>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-label-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-muted">Total Sales</p>
                    <h4 class="mb-0">PKR {{ number_format($stats['total_sales']) }}</h4>
                </div>
                <div class="badge rounded-pill bg-label-primary p-2"><i class="ti ti-currency-rupee ti-sm"></i></div>
            </div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-muted">Total Orders</p>
                    <h4 class="mb-0">{{ number_format($stats['total_orders']) }}</h4>
                </div>
                <div class="badge rounded-pill bg-label-info p-2"><i class="ti ti-shopping-cart ti-sm"></i></div>
            </div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-muted">Delivered Orders</p>
                    <h4 class="mb-0">{{ number_format($stats['delivered_orders']) }}</h4>
                </div>
                <div class="badge rounded-pill bg-label-success p-2"><i class="ti ti-check ti-sm"></i></div>
            </div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <p class="mb-1 text-muted">Average Order</p>
                    <h4 class="mb-0">PKR {{ number_format($stats['average_order']) }}</h4>
                </div>
                <div class="badge rounded-pill bg-label-warning p-2"><i class="ti ti-chart-bar ti-sm"></i></div>
            </div>
        </div></div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <p class="mb-1 text-muted">Pending Orders</p>
            <h5 class="mb-0">{{ number_format($stats['pending_orders']) }}</h5>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <p class="mb-1 text-muted">Cancelled Orders</p>
            <h5 class="mb-0">{{ number_format($stats['cancelled_orders']) }}</h5>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <p class="mb-1 text-muted">Paid Orders</p>
            <h5 class="mb-0 text-success">{{ number_format($stats['paid_orders']) }}</h5>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body">
            <p class="mb-1 text-muted">Unpaid Orders</p>
            <h5 class="mb-0 text-warning">{{ number_format($stats['unpaid_orders']) }}</h5>
        </div></div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-1">Sales Overview</h5>
                <p class="mb-0 text-muted small">Daily sales (excluding cancelled orders)</p>
            </div>
            <div class="card-body">
                <div id="reportsSalesChart"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-1">Order Status</h5>
                <p class="mb-0 text-muted small">Breakdown for selected period</p>
            </div>
            <div class="card-body">
                @php
                    $statusMap = [
                        'pending' => 'bg-label-warning',
                        'confirmed' => 'bg-label-info',
                        'processing' => 'bg-label-primary',
                        'shipped' => 'bg-label-info',
                        'delivered' => 'bg-label-success',
                        'cancelled' => 'bg-label-danger',
                    ];
                @endphp
                @forelse($statusBreakdown as $status => $count)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge {{ $statusMap[$status] ?? 'bg-label-secondary' }}">{{ ucfirst($status) }}</span>
                        <span class="fw-semibold">{{ $count }}</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">No orders in this period.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Top Products</h5>
                <span class="text-muted small">By quantity sold</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty Sold</th>
                            <th class="text-end">Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $p)
                            <tr>
                                <td class="fw-medium">{{ $p->product_name }}</td>
                                <td>{{ number_format($p->qty_sold) }}</td>
                                <td class="text-end">PKR {{ number_format($p->revenue) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">No sales data for this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Orders</h5>
                <a href="{{ route('admin.orders.index') }}" class="small">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $o)
                            @php
                                $badge = $statusMap[$o->status] ?? 'bg-label-secondary';
                            @endphp
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $o) }}" class="fw-semibold">{{ $o->order_number }}</a></td>
                                <td>{{ $o->customer_name }}</td>
                                <td><span class="badge {{ $badge }}">{{ ucfirst($o->status) }}</span></td>
                                <td class="text-end">PKR {{ number_format($o->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No orders for this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof ApexCharts === 'undefined') return;
    const labels = @json($dailySales->pluck('day')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M')));
    const series = @json($dailySales->pluck('total')->map(fn($v) => (float)$v));

    const el = document.querySelector('#reportsSalesChart');
    if (!el) return;
    const chart = new ApexCharts(el, {
        chart: { type: 'area', height: 320, toolbar: { show: false }, fontFamily: 'inherit' },
        series: [{ name: 'Sales', data: series }],
        xaxis: { categories: labels, labels: { style: { colors: '#a1acb8' } } },
        yaxis: { labels: { formatter: (v) => 'PKR ' + Math.round(v).toLocaleString() } },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 3 },
        fill: { type: 'gradient', gradient: { shadeIntensity: 0.4, opacityFrom: 0.35, opacityTo: 0.05 } },
        colors: ['#7367f0'],
        grid: { borderColor: '#eceef1', strokeDashArray: 4 },
        tooltip: { y: { formatter: (v) => 'PKR ' + Number(v || 0).toLocaleString() } },
        noData: { text: 'No sales data for this period' }
    });
    chart.render();
});
</script>
@endpush

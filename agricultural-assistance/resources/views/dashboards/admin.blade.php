@extends('layouts.app')

@section('title', 'Administrator Dashboard')

@push('styles')
    {{-- DataTables styling --}}
    <link rel="stylesheet"
          href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.min.css">

    <style>
        .dashboard-heading {
            font-weight: 700;
            color: #243b2b;
        }

        .dashboard-subtitle {
            color: #6c757d;
        }

        .analytics-card {
            border: 0;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            height: 100%;
            min-height: 112px;
        }

        .analytics-card .card-body {
            padding: 1.25rem;
        }

        .metric-label {
            color: #6c757d;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .metric-value {
            color: #243b2b;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0;
        }

        .metric-icon {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 1.35rem;
            background: #eaf5ed;
            color: #198754;
        }

        .analytics-section {
            color: #243b2b;
            font-weight: 700;
        }

        .chart-container {
            min-height: 300px;
            width: 100%;
        }

        .table thead th {
            white-space: nowrap;
        }

        .status-badge {
            text-transform: capitalize;
        }
    </style>
@endpush

@section('content')
<div class="container-fluid py-4">
    @php
        $assistanceRequestStatusClasses = [
            'pending' => 'bg-warning text-dark',
            'pending_stock' => 'bg-warning text-dark',
            'under_review' => 'bg-info text-dark',
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
            'partially_fulfilled' => 'bg-primary',
            'fulfilled' => 'bg-success',
            'cancelled' => 'bg-secondary',
        ];

        $serviceRequestStatusClasses = [
            'pending' => 'bg-warning text-dark',
            'under_review' => 'bg-info text-dark',
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
            'fulfilled' => 'bg-primary',
            'cancelled' => 'bg-secondary',
        ];
    @endphp

    {{-- Dashboard Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="dashboard-heading mb-1">Administrator Dashboard</h2>
            <p class="dashboard-subtitle mb-0">
                Welcome back, {{ Auth::user()->name }}.
                Here's an overview of the agricultural assistance system.
            </p>
        </div>

        <span class="badge bg-success px-3 py-2 mt-2">
            Administrator
        </span>
    </div>

    {{-- System Overview --}}
    <div class="mb-4">
        <h5 class="analytics-section mb-3">System Overview</h5>

        <div class="row g-3">

            {{-- Total Beneficiaries --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card analytics-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="metric-label">Total Beneficiaries</p>
                                <h3 class="metric-value">
                                    {{ number_format($analytics['farmers']['total']) }}
                                </h3>
                            </div>
                            <div class="metric-icon">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- User Accounts --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card analytics-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="metric-label">User Accounts</p>
                                <h3 class="metric-value">
                                    {{ number_format($analytics['users']['total']) }}
                                </h3>
                            </div>
                            <div class="metric-icon">
                                <i class="bi bi-person-badge"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Agricultural Programs --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card analytics-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="metric-label">Agricultural Programs</p>
                                <h3 class="metric-value">
                                    {{ number_format($analytics['programs']['total']) }}
                                </h3>
                            </div>
                            <div class="metric-icon">
                                <i class="bi bi-flower1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Assistance Requests --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card analytics-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="metric-label">Assistance Requests</p>
                                <h3 class="metric-value">
                                    {{ number_format($analytics['assistance_requests']['total']) }}
                                </h3>
                            </div>
                            <div class="metric-icon">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Service Requests --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card analytics-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="metric-label">Agricultural Service Requests</p>
                                <h3 class="metric-value">
                                    {{ number_format($analytics['service_requests']['total']) }}
                                </h3>
                            </div>
                            <div class="metric-icon">
                                <i class="bi bi-tools"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Distributions --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card analytics-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="metric-label">Released Distributions</p>
                                <h3 class="metric-value">
                                    {{ number_format($analytics['distributions']['total']) }}
                                </h3>
                            </div>
                            <div class="metric-icon">
                                <i class="bi bi-truck"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Inventory Items --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card analytics-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="metric-label">Inventory Items</p>
                                <h3 class="metric-value">
                                    {{ number_format($analytics['inventory']['total']) }}
                                </h3>
                            </div>
                            <div class="metric-icon">
                                <i class="bi bi-box-seam"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Low Stock --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card analytics-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="metric-label">Low-Stock Items</p>
                                <h3 class="metric-value">
                                    {{ number_format($analytics['inventory']['low_stock_count']) }}
                                </h3>
                            </div>
                            <div class="metric-icon">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Beneficiary Analytics --}}
    <div class="mb-4">
        <h5 class="analytics-section mb-3">Beneficiary Analytics</h5>

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card analytics-card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Beneficiary Registration</h6>
                        <div id="beneficiaryRegistrationChart" class="chart-container"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card analytics-card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Beneficiaries by Barangay</h6>
                        <div id="beneficiaryBarangayChart" class="chart-container"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Assistance Request Analytics --}}
    <div class="mb-4">
        <h5 class="analytics-section mb-3">Assistance Request Analytics</h5>

        <div class="row g-3">
            <div class="col-lg-5">
                <div class="card analytics-card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Requests by Status</h6>
                        <div id="assistanceStatusChart" class="chart-container"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card analytics-card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Monthly Assistance Requests</h6>
                        <div id="assistanceTrendChart" class="chart-container"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Agricultural Service Analytics --}}
    <div class="mb-4">
        <h5 class="analytics-section mb-3">Agricultural Service Analytics</h5>

        <div class="row g-3">
            <div class="col-lg-5">
                <div class="card analytics-card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Service Requests by Status</h6>
                        <div id="serviceStatusChart" class="chart-container"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card analytics-card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Monthly Agricultural Service Requests</h6>
                        <div id="serviceTrendChart" class="chart-container"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Inventory Monitoring --}}
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="analytics-section mb-0">Low-Stock Inventory Items</h5>
            <span class="badge bg-warning text-dark">
                {{ $analytics['inventory']['low_stock_count'] }} items
            </span>
        </div>

        <div class="card analytics-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="lowStockTable">
                        <thead class="table-light">
                            <tr>
                                <th>Item Code</th>
                                <th>Item Name</th>
                                <th>Category</th>
                                <th>Current Stock</th>
                                <th>Reorder Level</th>
                                <th>Unit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($analytics['inventory']['low_stock'] as $item)
                                <tr>
                                    <td>{{ $item->item_code }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->category->name ?? 'Uncategorized' }}</td>
                                    <td>
                                        <span class="text-danger fw-semibold">
                                            {{ number_format((float) $item->current_stock, 2) }}
                                            {{ $item->unit }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ number_format((float) $item->reorder_level, 2) }}
                                        {{ $item->unit }}
                                    </td>
                                    <td>{{ $item->unit }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No low-stock items found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Assistance Requests --}}
    <div class="mb-4">
        <h5 class="analytics-section mb-3">Recent Assistance Requests</h5>

        <div class="card analytics-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="recentAssistanceTable">
                        <thead class="table-light">
                            <tr>
                                <th>Request Code</th>
                                <th>Beneficiary</th>
                                <th>Program</th>
                                <th>Request Type</th>
                                <th>Request Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($analytics['assistance_requests']['recent'] as $request)
                                <tr>
                                    <td>{{ $request->request_code }}</td>
                                    <td>{{ $request->farmer->full_name ?? 'N/A' }}</td>
                                    <td>{{ $request->program->name ?? 'Not linked to a program' }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $request->request_type)) }}</td>
                                    <td>{{ $request->request_date?->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge {{ $assistanceRequestStatusClasses[$request->status] ?? 'bg-secondary' }} status-badge">
                                            {{ str_replace('_', ' ', $request->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No assistance requests recorded.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Agricultural Service Requests --}}
    <div class="mb-4">
        <h5 class="analytics-section mb-3">Recent Agricultural Service Requests</h5>

        <div class="card analytics-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="recentServiceTable">
                        <thead class="table-light">
                            <tr>
                                <th>Request Code</th>
                                <th>Beneficiary</th>
                                <th>Agricultural Service</th>
                                <th>Request Type</th>
                                <th>Date Submitted</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($analytics['service_requests']['recent'] as $request)
                                <tr>
                                    <td>{{ $request->request_code }}</td>
                                    <td>{{ $request->farmer->full_name ?? 'N/A' }}</td>
                                    <td>{{ $request->agriculturalService->name ?? 'N/A' }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $request->request_type)) }}</td>
                                    <td>{{ $request->created_at?->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge {{ $serviceRequestStatusClasses[$request->status] ?? 'bg-secondary' }} status-badge">
                                            {{ str_replace('_', ' ', $request->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No agricultural service requests recorded.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Recorded System Activities --}}
    <div class="mb-4">
        <h5 class="analytics-section mb-3">Recent Recorded System Activities</h5>

        <div class="card analytics-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="recentActivityTable">
                        <thead class="table-light">
                            <tr>
                                <th>User</th>
                                <th>Action</th>
                                <th>Module</th>
                                <th>Description</th>
                                <th>Date and Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($analytics['activities']['recent'] as $activity)
                                <tr>
                                    <td>{{ $activity->user->name ?? 'System / Unknown User' }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $activity->action)) }}</td>
                                    <td>{{ $activity->module ?? 'N/A' }}</td>
                                    <td>{{ $activity->description ?? 'No description available' }}</td>
                                    <td>{{ $activity->created_at?->format('M d, Y h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        No recorded system activities found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Program, Distribution, and Announcement Statistics --}}
    <div class="mb-4">
        <h5 class="analytics-section mb-3">Other System Statistics</h5>

        <div class="row g-3">

            <div class="col-lg-4">
                <div class="card analytics-card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Agricultural Programs by Status</h6>
                        <div id="programStatusChart" class="chart-container"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card analytics-card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">User Accounts by Role</h6>
                        <div id="userRoleChart" class="chart-container"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card analytics-card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Announcements by Status</h6>
                        <div id="announcementStatusChart" class="chart-container"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
    {{-- jQuery and DataTables --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>

    {{-- Google Charts --}}
    <script src="https://www.gstatic.com/charts/loader.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Initialize searchable and sortable tables.
            if (window.jQuery && $.fn.DataTable) {
                [
                    '#lowStockTable',
                    '#recentAssistanceTable',
                    '#recentServiceTable',
                    '#recentActivityTable'
                ].forEach(function (selector) {
                    const table = document.querySelector(selector);

                    if (table && table.querySelector('tbody tr td[colspan]') === null) {
                        $(selector).DataTable({
                            pageLength: 5,
                            lengthMenu: [5, 10, 25, 50],
                            order: [],
                            responsive: true,
                            language: {
                                search: 'Search:',
                                emptyTable: 'No records available'
                            }
                        });
                    }
                });
            }

            // Load Google Charts.
            google.charts.load('current', {
                packages: ['corechart']
            });

            google.charts.setOnLoadCallback(drawDashboardCharts);

            function drawDashboardCharts() {

                const farmers = @json($analytics['farmers']);
                const assistance = @json($analytics['assistance_requests']);
                const services = @json($analytics['service_requests']);
                const programs = @json($analytics['programs']);
                const users = @json($analytics['users']);
                const announcements = @json($analytics['announcements']);

                function drawPieChart(elementId, values, title) {
                    const element = document.getElementById(elementId);

                    if (!element) return;

                    const rows = [[title, 'Total']];

                    Object.entries(values || {}).forEach(function ([label, total]) {
                        rows.push([
                            label.replaceAll('_', ' '),
                            Number(total)
                        ]);
                    });

                    if (rows.length === 1) {
                        element.innerHTML = '<p class="text-muted text-center py-5">No data available.</p>';
                        return;
                    }

                    const data = google.visualization.arrayToDataTable(rows);

                    const chart = new google.visualization.PieChart(element);

                    chart.draw(data, {
                        height: 300,
                        pieHole: 0.4,
                        legend: {
                            position: 'bottom'
                        },
                        chartArea: {
                            width: '90%',
                            height: '75%'
                        }
                    });
                }

                function drawBarChart(elementId, records, title) {
                    const element = document.getElementById(elementId);

                    if (!element) return;

                    const rows = [[title, 'Beneficiaries']];

                    (records || []).forEach(function (record) {
                        rows.push([
                            record.label || 'Not specified',
                            Number(record.total)
                        ]);
                    });

                    if (rows.length === 1) {
                        element.innerHTML = '<p class="text-muted text-center py-5">No data available.</p>';
                        return;
                    }

                    const data = google.visualization.arrayToDataTable(rows);

                    const chart = new google.visualization.BarChart(element);

                    chart.draw(data, {
                        height: 300,
                        legend: {
                            position: 'none'
                        },
                        chartArea: {
                            width: '75%',
                            height: '80%'
                        },
                        hAxis: {
                            minValue: 0,
                            format: '0'
                        }
                    });
                }

                function drawTrendChart(elementId, trend, title) {
                    const element = document.getElementById(elementId);

                    if (!element) return;

                    const labels = trend?.labels || [];
                    const values = trend?.values || [];

                    if (labels.length === 0) {
                        element.innerHTML = '<p class="text-muted text-center py-5">No data available.</p>';
                        return;
                    }

                    const rows = [[
                        'Month',
                        title
                    ]];

                    labels.forEach(function (label, index) {
                        rows.push([
                            label,
                            Number(values[index] || 0)
                        ]);
                    });

                    const data = google.visualization.arrayToDataTable(rows);

                    const chart = new google.visualization.LineChart(element);

                    chart.draw(data, {
                        height: 300,
                        legend: {
                            position: 'none'
                        },
                        chartArea: {
                            width: '85%',
                            height: '75%'
                        },
                        vAxis: {
                            minValue: 0,
                            format: '0'
                        },
                        curveType: 'function',
                        pointSize: 5
                    });
                }

                drawPieChart('beneficiaryRegistrationChart', {
                    Registered: farmers.registered,
                    'Walk-in': farmers.walk_in
                }, 'Beneficiaries');

                drawBarChart(
                    'beneficiaryBarangayChart',
                    farmers.by_barangay,
                    'Beneficiaries'
                );

                drawPieChart(
                    'assistanceStatusChart',
                    assistance.by_status,
                    'Requests'
                );

                drawTrendChart(
                    'assistanceTrendChart',
                    assistance.monthly,
                    'Requests'
                );

                drawPieChart(
                    'serviceStatusChart',
                    services.by_status,
                    'Service Requests'
                );

                drawTrendChart(
                    'serviceTrendChart',
                    services.monthly,
                    'Service Requests'
                );

                drawPieChart(
                    'programStatusChart',
                    programs.by_status,
                    'Programs'
                );

                drawPieChart(
                    'userRoleChart',
                    users.by_role,
                    'User Accounts'
                );

                drawPieChart(
                    'announcementStatusChart',
                    announcements.by_status,
                    'Announcements'
                );
            }

            // Redraw charts when the browser window is resized.
            window.addEventListener('resize', function () {
                if (window.google && google.visualization) {
                    drawDashboardCharts();
                }
            });
        });
    </script>
@endpush

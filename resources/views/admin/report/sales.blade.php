@extends('admin.layout.master')
@section('page-title')
    <h1>Sales Report</h1>
@endsection
@section('content')
    <link rel="stylesheet" href="{{ asset('css/admin-sales-report.css') }}">

    <div class="sales-report-page">

        <div class="sales-filter-card">

            <form action="{{ route('admin#salesReport') }}" method="GET" id="salesFilterForm">

                <div class="filter-row">

                    <div class="filter-group">
                        <label for="period">Report Period</label>

                        <select name="period" id="period">
                            <option value="today" {{ $period == 'today' ? 'selected' : '' }}>
                                Today
                            </option>

                            <option value="week" {{ $period == 'week' ? 'selected' : '' }}>
                                This Week
                            </option>

                            <option value="month" {{ $period == 'month' ? 'selected' : '' }}>
                                This Month
                            </option>

                            <option value="year" {{ $period == 'year' ? 'selected' : '' }}>
                                This Year
                            </option>

                            <option value="custom" {{ $period == 'custom' ? 'selected' : '' }}>
                                Custom Date
                            </option>
                        </select>
                    </div>

                    <div class="custom-date-fields" id="customDateFields"
                        style="{{ $period == 'custom' ? 'display:flex;' : 'display:none;' }}">

                        <div class="filter-group">
                            <label for="start_date">Start Date</label>

                            <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}">
                        </div>

                        <div class="filter-group">
                            <label for="end_date">End Date</label>

                            <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}">
                        </div>

                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="filter-submit-btn">
                            <i class="fa-solid fa-filter"></i>
                            Apply Filter
                        </button>

                        <a href="{{ route('admin#salesReport') }}" class="filter-reset-btn">
                            Reset
                        </a>
                    </div>

                </div>

            </form>

            <div class="selected-date">
                <i class="fa-regular fa-calendar"></i>

                {{ $startDate->format('d M Y') }}
                -
                {{ $endDate->format('d M Y') }}

            </div>

        </div>

        <div class="row g-4 sales-summary-row">

            <div class="col-xl-3 col-md-6">
                <div class="sales-summary-card">
                    <div class="summary-icon">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </div>

                    <p>Total Sales</p>

                    <h3>{{ number_format($totalSales) }}</h3>

                    <span>MMK from completed orders</span>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="sales-summary-card">
                    <div class="summary-icon">
                        <i class="fa-solid fa-receipt"></i>
                    </div>

                    <p>Total Orders</p>

                    <h3>{{ number_format($totalOrders) }}</h3>

                    <span>Completed orders</span>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="sales-summary-card">
                    <div class="summary-icon">
                        <i class="fa-solid fa-calculator"></i>
                    </div>

                    <p>Average Order Value</p>

                    <h3>{{ number_format($averageOrderValue) }}</h3>

                    <span>MMK per completed order</span>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="sales-summary-card">
                    <div class="summary-icon">
                        <i class="fa-solid fa-trophy"></i>
                    </div>

                    <p>Best Sales Day</p>

                    <h3 class="best-day-value">
                        {{ $bestSalesDay['label'] ?? 'N/A' }}
                    </h3>

                    <span>
                        @if ($bestSalesDay)
                            {{ number_format($bestSalesDay['sales']) }} MMK
                        @else
                            No sales recorded
                        @endif
                    </span>
                </div>
            </div>

        </div>

        <div class="sales-chart-card">

            <div class="section-header">
                <div>
                    <h4>Sales Overview</h4>
                    <p>Revenue during the selected period</p>
                </div>

                <span class="chart-period-label">
                    {{ ucfirst($period) }}
                </span>
            </div>

            <div class="chart-container">

                @if ($totalOrders > 0)
                    <canvas id="salesChart"></canvas>
                @else
                    <div class="empty-chart">
                        <i class="fa-solid fa-chart-line"></i>
                        <h5>No sales data available</h5>
                        <p>There are no completed orders in this period.</p>
                    </div>
                @endif

            </div>

        </div>

        <div class="sales-table-card">

            <div class="section-header">
                <div>
                    <h4>Sales Details</h4>
                    <p>Sales breakdown for the selected period</p>
                </div>
            </div>

            <div class="table-responsive">

                <table class="table sales-report-table">

                    <thead>
                        <tr>
                            <th>
                                @if ($period == 'today')
                                    Hour
                                @elseif($period == 'year' || ($period == 'custom' && $startDate->diffInDays($endDate) + 1 > 31))
                                    Month
                                @else
                                    Date
                                @endif
                            </th>

                            <th>Number of Orders</th>
                            <th>Total Sales</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($reportRows as $row)
                            <tr>
                                <td>{{ $row['label'] }}</td>

                                <td>
                                    {{ number_format($row['orders']) }}
                                </td>

                                <td class="sales-amount">
                                    {{ number_format($row['sales']) }} MMK
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="empty-table">
                                    No completed sales found for this period.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                    @if ($totalOrders > 0)
                        <tfoot>
                            <tr>
                                <th>Total</th>

                                <th>{{ number_format($totalOrders) }}</th>

                                <th class="sales-amount">
                                    {{ number_format($totalSales) }} MMK
                                </th>
                            </tr>
                        </tfoot>
                    @endif

                </table>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const periodSelect = document.getElementById('period');
        const customDateFields = document.getElementById('customDateFields');

        periodSelect.addEventListener('change', function() {

            if (this.value === 'custom') {
                customDateFields.style.display = 'flex';
            } else {
                customDateFields.style.display = 'none';
            }

        });

        const chartCanvas = document.getElementById('salesChart');

        if (chartCanvas) {
            const labels = @json($chartLabels);
            const salesData = @json($chartSales);
            new Chart(chartCanvas, {

                type: 'line',

                data: {
                    labels: labels,

                    datasets: [{
                        label: 'Sales (MMK)',
                        data: salesData,

                        borderColor: '#ff6b00',
                        backgroundColor: 'rgba(255, 107, 0, 0.12)',

                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,

                        pointRadius: 4,
                        pointHoverRadius: 7,
                        pointBackgroundColor: '#ff6b00',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2
                    }]
                },
                options: {

                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },

                    plugins: {

                        legend: {
                            display: false
                        },

                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Sales: ' +
                                        Number(context.parsed.y).toLocaleString() +
                                        ' MMK';
                                }
                            }
                        }
                    },
                    scales: {

                        y: {
                            beginAtZero: true,

                            ticks: {
                                callback: function(value) {
                                    return Number(value).toLocaleString();
                                }
                            },

                            grid: {
                                color: '#f0f0f0'
                            }
                        },

                        x: {
                            grid: {
                                display: false
                            }
                        }

                    }

                }

            });

        }
    </script>
@endsection

@extends('layouts.app')

@section('content')

<h2 class="mb-4">📊 ERP Business Intelligence Dashboard</h2>

<!-- ===================== -->
<!-- KPI CARDS (BI STYLE) -->
<!-- ===================== -->
<div class="row g-3">

    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Products</h6>
                        <h3>{{ $totalProducts }}</h3>
                    </div>
                    <div style="font-size:30px;">📦</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Sales</h6>
                        <h3>{{ $totalSales }}</h3>
                    </div>
                    <div style="font-size:30px;">💰</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Stock IN</h6>
                        <h3>{{ $totalStockIn }}</h3>
                    </div>
                    <div style="font-size:30px;">📥</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Stock OUT</h6>
                        <h3>{{ $totalStockOut }}</h3>
                    </div>
                    <div style="font-size:30px;">📤</div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- ===================== -->
<!-- FINANCIAL ANALYTICS -->
<!-- ===================== -->
<div class="row mt-4 g-3">

    <!-- Revenue -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body">
                <h5>💵 Total Revenue</h5>
                <h2 class="text-success">
                    {{ number_format($totalRevenue, 2) }}
                </h2>
                <small class="text-muted">All sales income</small>
            </div>
        </div>
    </div>

    <!-- Profit -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body">
                <h5>📈 Profit Analysis</h5>

                <h2 class="{{ $profit >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ number_format($profit, 2) }}
                </h2>

                <small class="text-muted">
                    Revenue - Purchase Cost
                </small>
            </div>
        </div>
    </div>

</div>

<!-- ===================== -->
<!-- LOW STOCK (BI PANEL) -->
<!-- ===================== -->
<div class="row mt-4">

    <div class="col-md-12">
        <div class="card shadow-sm border-0">

            <div class="card-header bg-dark text-white">
                ⚠ Low Stock Intelligence Panel
            </div>

            <div class="card-body">

                @if($lowStockProducts->count() > 0)

                    <div class="row">

                        @foreach($lowStockProducts as $product)
                        <div class="col-md-3 mb-2">
                            <div class="card border-danger shadow-sm">
                                <div class="card-body text-center">
                                    <h6>{{ $product->name }}</h6>
                                    <span class="badge bg-danger">
                                        Stock: {{ $product->stock }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>

                @else
                    <p class="text-success">✔ All products are well stocked</p>
                @endif

            </div>

        </div>
    </div>

</div>

@endsection
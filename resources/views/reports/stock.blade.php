@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Stock Transaction Report</h2>
</div>

<!-- ===================== -->
<!-- SUMMARY CARDS -->
<!-- ===================== -->
<div class="row mb-4">

    <div class="col-md-6">
        <div class="card text-white bg-success shadow-sm">
            <div class="card-body">
                <h5>Total IN</h5>
                <h3>{{ $inTotal }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card text-white bg-danger shadow-sm">
            <div class="card-body">
                <h5>Total OUT</h5>
                <h3>{{ $outTotal }}</h3>
            </div>
        </div>
    </div>

</div>

<!-- ===================== -->
<!-- CHART -->
<!-- ===================== -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <h5>Stock by Product</h5>

        <canvas id="stockChart" height="60"></canvas>

    </div>
</div>

<!-- ===================== -->
<!-- TABLE -->
<!-- ===================== -->
<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Type</th>
                    <th>Quantity</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($row['date'])->format('Y-m-d') }}</td>
                    <td>{{ $row['product'] }}</td>
                    <td>
                        @if($row['type'] == 'IN')
                            <span class="badge bg-success">IN</span>
                        @else
                            <span class="badge bg-danger">OUT</span>
                        @endif
                    </td>
                    <td>{{ $row['quantity'] }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No transactions found</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

<!-- ===================== -->
<!-- CHART JS -->
<!-- ===================== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('stockChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($labels) !!},
        datasets: [{
            label: 'Current Stock',
            data: {!! json_encode($values) !!},
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

@endsection
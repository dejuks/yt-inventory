@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Sales List</h2>
    <a href="{{ route('sales.create') }}" class="btn btn-primary">+ New Sale</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Sale ID</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>User</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($sales as $index => $sale)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>#{{ $sale->id }}</td>
                    <td>{{ $sale->total_amount }}</td>
                    <td>{{ $sale->date }}</td>
                    <td>{{ $sale->user->name ?? '-' }}</td>
                    <td>
                        <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-info btn-sm">
                            View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">No sales found</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Purchased Products

    </h2>
<a href="{{ route('purchase.create') }}" class="btn btn-sm btn-primary float-end">+Add Purchase</a>

</div>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                    <th>Purchase ID</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->product->name ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->price }}</td>
                    <td>{{ $item->quantity * $item->price }}</td>
                    <td>{{ $item->purchase_id }}</td>
                    <td>{{ $item->created_at->format('Y-m-d') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">No purchase items found</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
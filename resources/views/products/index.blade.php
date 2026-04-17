@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Products</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Unit</th>
                    <th>Stock</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $index => $product)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->unit }}</td>
                    <td>
                        {{ $product->stock->quantity ?? 0 }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No products found</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
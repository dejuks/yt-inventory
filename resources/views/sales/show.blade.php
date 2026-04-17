@extends('layouts.app')

@section('content')

<h3>Sale #{{ $sale->id }}</h3>

<div class="card shadow-sm">
    <div class="card-body">

        <p><strong>Date:</strong> {{ $sale->date }}</p>
        <p><strong>Total:</strong> {{ $sale->total_amount }}</p>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->price }}</td>
                    <td>{{ $item->quantity * $item->price }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>

@endsection
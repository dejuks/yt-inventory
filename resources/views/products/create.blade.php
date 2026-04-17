@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Add Product</h2>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST" action="{{ route('products.store') }}">
            @csrf

            <!-- Product Name -->
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="Enter product name"
                       required>
            </div>

            <!-- Unit -->
            <div class="mb-3">
                <label class="form-label">Unit</label>
                <input type="text"
                       name="unit"
                       class="form-control"
                       placeholder="e.g. kg, pcs, liter"
                       required>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-success">
                Save Product
            </button>

        </form>

    </div>
</div>

@endsection
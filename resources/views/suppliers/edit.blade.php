@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Edit Supplier</h2>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST" action="{{ route('suppliers.update', $supplier->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="{{ $supplier->name }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" value="{{ $supplier->phone }}" class="form-control">
            </div>

            <button class="btn btn-primary">Update</button>
        </form>

    </div>
</div>

@endsection
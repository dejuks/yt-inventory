@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Add Supplier</h2>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST" action="{{ route('suppliers.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <button class="btn btn-success">Save</button>
        </form>

    </div>
</div>

@endsection
@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>New Purchase</h2>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST" action="{{ route('purchase.store') }}">
            @csrf

            <!-- Supplier -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-select" required>
                        <option value="">-- Select Supplier --</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Products Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="productTable">
                    <thead class="table-dark">
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <select name="items[0][product_id]" class="form-select">
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>

                            <td>
                                <input type="number" name="items[0][quantity]" class="form-control qty" required>
                            </td>

                            <td>
                                <input type="number" name="items[0][price]" class="form-control price" required>
                            </td>

                            <td>
                                <input type="text" class="form-control subtotal" readonly>
                            </td>

                            <td>
                                <button type="button" class="btn btn-danger btn-sm removeRow">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Add Row Button -->
            <button type="button" class="btn btn-secondary mb-3" id="addRow">
                + Add Product
            </button>

            <!-- Total -->
            <div class="row mb-3">
                <div class="col-md-4 ms-auto">
                    <label class="form-label fw-bold">Total Amount</label>
                    <input type="number" name="total_amount" id="total" class="form-control" readonly>
                </div>
            </div>

            <!-- Submit -->
            <div class="text-end">
                <button type="submit" class="btn btn-success">
                    Save Purchase
                </button>
            </div>

        </form>

    </div>
</div>

<!-- JS -->
<script>
let index = 1;

// Add Row
document.getElementById('addRow').onclick = function () {

    let row = `
    <tr>
        <td>
            <select name="items[${index}][product_id]" class="form-select">
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select>
        </td>

        <td>
            <input type="number" name="items[${index}][quantity]" class="form-control qty">
        </td>

        <td>
            <input type="number" name="items[${index}][price]" class="form-control price">
        </td>

        <td>
            <input type="text" class="form-control subtotal" readonly>
        </td>

        <td>
            <button type="button" class="btn btn-danger btn-sm removeRow">Delete</button>
        </td>
    </tr>
    `;

    document.querySelector('#productTable tbody').insertAdjacentHTML('beforeend', row);
    index++;
};

// Remove Row
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('removeRow')) {
        e.target.closest('tr').remove();
        calculateTotal();
    }
});

// Calculate subtotal + total
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('qty') || e.target.classList.contains('price')) {

        let row = e.target.closest('tr');

        let qty = row.querySelector('.qty').value || 0;
        let price = row.querySelector('.price').value || 0;

        let subtotal = qty * price;
        row.querySelector('.subtotal').value = subtotal;

        calculateTotal();
    }
});

function calculateTotal() {
    let total = 0;

    document.querySelectorAll('.subtotal').forEach(el => {
        total += parseFloat(el.value) || 0;
    });

    document.getElementById('total').value = total;
}
</script>

@endsection
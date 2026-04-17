@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>New Sale</h2>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('sale.store') }}">
            @csrf

            <!-- Products Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="saleTable">
                    <thead class="table-dark">
                        <tr>
                            <th>Product</th>
                            <th>Stock</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <select name="items[0][product_id]" class="form-select productSelect">
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" data-stock="{{ $product->stock }}">
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>

                            <td>
                                <input type="text" class="form-control stock" readonly>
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
                                <button type="button" class="btn btn-danger btn-sm removeRow">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Add Row -->
            <button type="button" class="btn btn-secondary mb-3" id="addRow">
                + Add Product
            </button>

            <!-- Total -->
            <div class="row mb-3">
                <div class="col-md-4 ms-auto">
                    <label class="form-label fw-bold">Total Amount</label>
                    <input type="text" name="total_amount" id="total" class="form-control" readonly>
                </div>
            </div>

            <!-- Submit -->
            <div class="text-end">
                <button type="submit" class="btn btn-success">
                    Complete Sale
                </button>
            </div>

        </form>

    </div>
</div>

<!-- JS -->
<script>
let index = 1;

// Set stock on load
document.querySelectorAll('.productSelect').forEach(select => {
    updateStock(select);
});

// Update stock on change
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('productSelect')) {
        updateStock(e.target);
    }
});

function updateStock(select) {
    let stock = select.selectedOptions[0].dataset.stock;
    let row = select.closest('tr');
    row.querySelector('.stock').value = stock;
}

// Add Row
document.getElementById('addRow').onclick = function () {

    let row = `
    <tr>
        <td>
            <select name="items[${index}][product_id]" class="form-select productSelect">
                @foreach($products as $product)
                    <option value="{{ $product->id }}" data-stock="{{ $product->stock }}">
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
        </td>

        <td>
            <input type="text" class="form-control stock" readonly>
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

    document.querySelector('#saleTable tbody').insertAdjacentHTML('beforeend', row);

    // update stock for new row
    let lastRow = document.querySelector('#saleTable tbody tr:last-child');
    updateStock(lastRow.querySelector('.productSelect'));

    index++;
};

// Remove Row
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('removeRow')) {
        e.target.closest('tr').remove();
        calculateTotal();
    }
});

// Calculate + Validate Stock
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('qty') || e.target.classList.contains('price')) {

        let row = e.target.closest('tr');

        let qty = parseFloat(row.querySelector('.qty').value) || 0;
        let price = parseFloat(row.querySelector('.price').value) || 0;
        let stock = parseFloat(row.querySelector('.stock').value) || 0;

        // ❗ Prevent overselling
        if (qty > stock) {
            alert('Not enough stock!');
            row.querySelector('.qty').value = '';
            return;
        }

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
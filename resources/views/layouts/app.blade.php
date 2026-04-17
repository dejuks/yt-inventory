<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>IMS ERP System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Your CSS -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />

    <style>
        body {
            background: #f4f6f9;
        }

        #sidebar-wrapper {
            width: 260px;
            min-height: 100vh;
        }

        #page-content-wrapper {
            width: 100%;
        }

        .list-group-item {
            border: none;
        }

        .list-group-item:hover {
            background: #1f2937 !important;
            color: #fff !important;
        }

        .erp-header {
            font-weight: bold;
            letter-spacing: 1px;
        }
    </style>
</head>

<body>

<div class="d-flex" id="wrapper">

    <!-- ================= SIDEBAR ================= -->
    <div class="border-end bg-dark text-white" id="sidebar-wrapper">

        <div class="sidebar-heading border-bottom bg-dark text-white text-center py-3">
            <div class="erp-header">IMS ERP</div>
            <small class="text-muted">Inventory System</small>
        </div>

        <div class="list-group list-group-flush">

            <a class="list-group-item list-group-item-action bg-dark text-white"
               href="{{ route('dashboard') }}">
                🏠 Dashboard
            </a>

            <a class="list-group-item list-group-item-action bg-dark text-white"
               href="{{ route('products.index') }}">
                📦 Products
            </a>

            <a class="list-group-item list-group-item-action bg-dark text-white"
               href="{{ route('suppliers.index') }}">
                🚚 Suppliers
            </a>

            <a class="list-group-item list-group-item-action bg-dark text-white"
               href="{{ route('purchase.create') }}">
                🛒 Purchase
            </a>

            <a class="list-group-item list-group-item-action bg-dark text-white"
               href="{{ route('sales.index') }}">
                💰 Sales
            </a>

            <a class="list-group-item list-group-item-action bg-dark text-white"
               href="{{ route('reports.stock') }}">
                📊 Stock Report
            </a>

            <a class="list-group-item list-group-item-action bg-dark text-white"
               href="{{ route('users.index') }}">
                👥 User Management
            </a>

            <hr class="text-white">

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-danger w-100 m-2">
                    🚪 Logout
                </button>
            </form>

        </div>
    </div>

    <!-- ================= PAGE CONTENT ================= -->
    <div id="page-content-wrapper">

        <!-- TOP NAVBAR -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">

            <div class="container-fluid">

                <!-- Sidebar Toggle -->
                <button class="btn btn-outline-primary" id="sidebarToggle">
                    ☰ Menu
                </button>

                <!-- Right Menu -->
                <div class="ms-auto d-flex align-items-center">

                    <span class="me-3">
                        👤 {{ auth()->user()->name ?? 'Guest' }}
                    </span>

                </div>

            </div>
        </nav>

        <!-- MAIN CONTENT -->
        <div class="container-fluid p-4">

            @yield('content')

        </div>

    </div>
</div>

<!-- ================= SCRIPTS ================= -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Sidebar toggle (simple ERP behavior)
    document.getElementById("sidebarToggle").addEventListener("click", function () {
        document.getElementById("wrapper").classList.toggle("toggled");
    });
</script>

</body>
</html>
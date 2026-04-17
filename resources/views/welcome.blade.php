<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            scroll-behavior: smooth;
        }

        .hero {
            height: 100vh;
            background: linear-gradient(120deg, #0d6efd, #0a58ca);
            color: white;
            display: flex;
            align-items: center;
            text-align: center;
        }

        .section {
            padding: 80px 0;
        }

        .navbar {
            background: rgba(0,0,0,0.7);
        }

        .nav-link {
            color: white !important;
        }

        .feature-card {
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>

<!-- 🔷 NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">

        <a class="navbar-brand text-white" href="#">IMS</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#features">Features</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link btn btn-warning text-dark ms-2" href="/login">
                        Login
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<!-- 🔷 HERO SECTION -->
<section id="home" class="hero">
    <div class="container">

        <h1 class="display-4 fw-bold">Inventory Management System</h1>
        <p class="lead">
            Manage Products, Sales, Purchases & Stock in one system
        </p>

        <a href="/login" class="btn btn-light btn-lg mt-3">
            Get Started
        </a>

    </div>
</section>

<!-- 🔷 FEATURES -->
<section id="features" class="section bg-light">
    <div class="container text-center">

        <h2 class="mb-5">Features</h2>

        <div class="row">

            <div class="col-md-4">
                <div class="card feature-card shadow-sm p-3">
                    <h5>📦 Product Management</h5>
                    <p>Manage all your products easily</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card shadow-sm p-3">
                    <h5>🛒 Purchase System</h5>
                    <p>Track all stock-in transactions</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card shadow-sm p-3">
                    <h5>💰 Sales System</h5>
                    <p>Manage sales and reduce stock automatically</p>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- 🔷 ABOUT -->
<section id="about" class="section">
    <div class="container text-center">

        <h2>About System</h2>
        <p class="mt-3">
            This Inventory Management System is built using Laravel.
            It helps businesses manage stock, sales, purchases, and users efficiently.
        </p>

    </div>
</section>

<!-- 🔷 FOOTER -->
<footer class="bg-dark text-white text-center p-3">
    <p class="mb-0">© {{ date('Y') }} Inventory Management System</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
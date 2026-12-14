<!DOCTYPE html>
<html lang="en">

<head>

    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Expense Tracker')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- dashbaord styles -->
    <link href="{{ asset("css/dashboard-style.css") }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">



































    

</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">
            <i class="bi bi-wallet2 me-2"></i> ExpenseFlow
        </div>

        <div class="nav-label">Main Menu</div>

        <nav class="nav flex-column">
            <a href="#" class="nav-link active">
                <i class="bi bi-grid"></i> Dashboard
            </a>

            <a href="#" class="nav-link">
                <i class="bi bi-arrow-left-right"></i> Transactions
            </a>

            <a href="{{route("categories.index")}}" class="nav-link">
                <i class="bi bi-tags"></i> Categories
            </a>

            <a href="#" class="nav-link">
                <i class="bi bi-wallet"></i> Budgets
            </a>

            <a href="#" class="nav-link">
                <i class="bi bi-bar-chart"></i> Reports
            </a>
        </nav>

        <div class="nav-label">Preferences</div>

        <nav class="nav flex-column">
            <a href="#" class="nav-link">
                <i class="bi bi-gear"></i> Settings
            </a>

            <a href="#" class="nav-link">
                <i class="bi bi-question-circle"></i> Help & Support
            </a>
        </nav>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Topbar -->
        <header class="topbar">

            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <h5>Dashboard</h5>
            </div>

            <div class="d-flex align-items-center gap-3">

                <button class="btn btn-light position-relative">
                    <i class="bi bi-bell fs-5"></i>
                </button>

                <div class="dropdown">
                    <button class="profile-btn dropdown-toggle" data-bs-toggle="dropdown">

                        <div class="avatar">A</div>

                        <div class="text-start d-none d-sm-block">
                            <div class="fw-semibold">Admin User</div>
                            <small class="text-muted">Administrator</small>
                        </div>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-person me-2"></i> Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-gear me-2"></i> Settings
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item text-danger" href="{{ route("auth.logout") }}">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </header>

        @yield("content")
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>

@extends('layouts.app')


@section('content')
    <!-- Page Content -->
    <main class="content">


        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Overview</h4>
                <p class="text-muted mb-0">Welcome back! Here's your financial summary.</p>
            </div>

            <button class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Transaction
            </button>
        </div>

        <!-- Statistics -->
        <div class="row g-3 mb-4">

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div class="text-muted mt-3">Total Balance</div>
                    <div class="stat-value">Rs. 125,000</div>
                    <small class="text-success">Available balance</small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div class="text-muted mt-3">Total Income</div>
                    <div class="stat-value">Rs. 180,000</div>
                    <small class="text-success">This month</small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon bg-danger-subtle text-danger">
                        <i class="bi bi-graph-down-arrow"></i>
                    </div>
                    <div class="text-muted mt-3">Total Expenses</div>
                    <div class="stat-value">Rs. 55,000</div>
                    <small class="text-danger">This month</small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-piggy-bank"></i>
                    </div>
                    <div class="text-muted mt-3">Total Savings</div>
                    <div class="stat-value">Rs. 125,000</div>
                    <small class="text-muted">This month</small>
                </div>
            </div>

        </div>

        <!-- Transactions -->
        <div class="custom-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Recent Transactions</h6>
                <a href="#" class="text-success text-decoration-none">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Type</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Monthly Salary</td>
                            <td>Income</td>
                            <td>09 Dec 2026</td>
                            <td class="text-success fw-semibold">+ Rs. 80,000</td>
                            <td><span class="badge bg-success-subtle text-success">Income</span></td>
                        </tr>

                        <tr>
                            <td>Electricity Bill</td>
                            <td>Utilities</td>
                            <td>08 Dec 2026</td>
                            <td class="text-danger fw-semibold">- Rs. 8,000</td>
                            <td><span class="badge bg-danger-subtle text-danger">Expense</span></td>
                        </tr>

                        <tr>
                            <td>Grocery Shopping</td>
                            <td>Shopping</td>
                            <td>07 Dec 2026</td>
                            <td class="text-danger fw-semibold">- Rs. 5,500</td>
                            <td><span class="badge bg-danger-subtle text-danger">Expense</span></td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>


    </main>
@endsection
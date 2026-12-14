@extends('layouts.app')


@section('content')
    <main class="content">
        <!-- Page Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

            <div>
                <h4 class="fw-bold mb-1">Categories</h4>
                <p class="text-muted mb-0">
                    Manage your income and expense categories.
                </p>
            </div>

            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Add Category
            </a>

        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Categories Table -->
        <div class="custom-card">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h6 class="fw-bold mb-0">All Categories</h6>

                <span class="text-muted small">
                    3 categories
                </span>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Category Name</th>
                            <th>Type</th>
                            <th>Created At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="text-muted">1</td>

                                <td>
                                    <div class="d-flex align-items-center gap-3">

                                        <div class="category-icon">
                                            <i class="bi bi-tag"></i>
                                        </div>

                                        <span class="fw-semibold">{{ $category->name }}</span>

                                    </div>
                                </td>

                                <td>
                                    @if ($category->type == 'income')
                                        <span class="badge bg-success-subtle text-success px-3 py-2">
                                            <i class="bi bi-arrow-down-left me-1"></i>
                                            {{ $category->type }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger px-3 py-2">
                                            <i class="bi bi-arrow-up-right me-1"></i>
                                            {{ $category->type }}
                                        </span>
                                    @endif

                                </td>

                                <td class="text-muted">
                                    {{ $category->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    <div class="d-flex justify-content-end gap-2">

                                        <a href="#" class="btn btn-sm btn-outline-secondary action-btn"
                                            title="Edit Category">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form method="post" action={{ route('categories.destroy', $category->id) }}>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger action-btn"
                                                title="Delete Category">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                        @endforelse
                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">

                <span class="text-muted small">
                    Showing 1 to 3 of 3 results
                </span>

                <nav aria-label="Category pagination">

                    <ul class="pagination pagination-sm mb-0">

                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="bi bi-chevron-left"></i>
                            </span>
                        </li>

                        <li class="page-item active">
                            <span class="page-link" aria-current="page">1</span>
                        </li>

                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="bi bi-chevron-right"></i>
                            </span>
                        </li>

                    </ul>

                </nav>

            </div>

        </div>
    </main>
@endsection
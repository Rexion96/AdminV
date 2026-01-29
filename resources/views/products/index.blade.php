@extends('layouts.app')

@section('title', 'Products')
@section('page-title', 'Products Management')

@section('breadcrumb')
    <li class="breadcrumb-item active">Products</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Products List</h3>
                    <div class="card-tools">
                        <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add New Product
                        </a>
                        <a href="{{ route('products.export', request()->query()) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form method="GET" action="{{ route('products.index') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="search">Search</label>
                                    <input type="text" name="search" id="search" class="form-control"
                                        value="{{ request('search') }}" placeholder="Product name...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="category">Category</label>
                                    <select name="category" id="category" class="form-control">
                                        <option value="">All Categories</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="enabled">Status</label>
                                    <select name="enabled" id="enabled" class="form-control">
                                        <option value="">All</option>
                                        <option value="1" {{ request('enabled') === '1' ? 'selected' : '' }}>Enabled
                                        </option>
                                        <option value="0" {{ request('enabled') === '0' ? 'selected' : '' }}>Disabled
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-info">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-redo"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Bulk Actions -->
                    <form id="bulkDeleteForm" method="POST" action="{{ route('products.bulk-delete') }}" class="mb-3">
                        @csrf

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <button type="button" class="btn btn-danger btn-sm" id="bulkDeleteBtn" disabled>
                                    <i class="fas fa-trash"></i> Delete Selected
                                </button>
                            </div>
                            <div>
                                <small class="text-muted">
                                    Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }}
                                    of {{ $products->total() }} products
                                </small>
                            </div>
                        </div>

                        <input type="hidden" name="ids[]" id="bulkDeleteIds">
                    </form>

                    <!-- Products Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th width="150">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="ids[]" value="{{ $product->id }}"
                                                class="product-checkbox">
                                        </td>
                                        <td>{{ $product->id }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->category->name ?? 'N/A' }}</td>
                                        <td>${{ number_format($product->price, 2) }}</td>
                                        <td>
                                            <span class="badge badge-{{ $product->stock > 0 ? 'success' : 'danger' }}">
                                                {{ $product->stock }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $product->enabled ? 'success' : 'secondary' }}">
                                                {{ $product->enabled ? 'Enabled' : 'Disabled' }}
                                            </span>
                                        </td>
                                        <td>{{ $product->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <a href="{{ route('products.show', $product) }}" class="btn btn-info btn-sm"
                                                title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form id="productDestroyForm"action="{{ route('products.destroy', $product) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No products found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-3">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Select all checkbox
            $('#selectAll').on('change', function() {
                $('.product-checkbox').prop('checked', this.checked);
                updateBulkDeleteButton();
            });

            // Individual checkbox change
            $('.product-checkbox').on('change', function() {
                updateBulkDeleteButton();
                updateSelectAllCheckbox();
            });

            function updateBulkDeleteButton() {
                const checked = $('.product-checkbox:checked').length;
                $('#bulkDeleteBtn').prop('disabled', checked === 0);
            }

            function updateSelectAllCheckbox() {
                const total = $('.product-checkbox').length;
                const checked = $('.product-checkbox:checked').length;
                $('#selectAll').prop('checked', total === checked && total > 0);
            }

            // Bulk delete
            $('#bulkDeleteBtn').on('click', function() {
                const selectedIds = $('.product-checkbox:checked').map(function() {
                    return $(this).val();
                }).get();

                if (selectedIds.length === 0) {
                    alert('Please select at least one product to delete.');
                    return;
                }

                if (confirm(`Are you sure you want to delete ${selectedIds.length} product(s)?`)) {
                    $('#bulkDeleteForm input[name="ids[]"]').remove();

                    selectedIds.forEach(function(id) {
                        $('#bulkDeleteForm').append(
                            $('<input>').attr('type', 'hidden').attr('name', 'ids[]').val(id)
                        );
                    });

                    $('#bulkDeleteForm').submit();
                }
            });
        });
    </script>
@endpush

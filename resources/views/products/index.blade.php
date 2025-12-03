@extends('layouts.app')

@section('title', 'Products List')

@section('content')
<div class="card">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="color: #f5576c;">Product List</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add New Product</a>
    </div>

    <div class="search-box">
        <input 
            type="text" 
            id="searchInput" 
            class="search-input" 
            placeholder="🔍 Search products by name, category, or description..."
        >
    </div>

    <div id="loadingState" class="loading" style="display: none;">
        Loading products...
    </div>

    <div id="productTable">
        <!-- Products will be loaded here via AJAX -->
    </div>

    <div id="paginationControls" class="pagination">
        <!-- Pagination will be loaded here via AJAX -->
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    let currentPage = 1;
    let searchQuery = '';
    let isLoading = false;

    // Load products function
    function loadProducts(page = 1, search = '') {
        if (isLoading) return;
        
        isLoading = true;
        document.getElementById('loadingState').style.display = 'block';
        document.getElementById('productTable').style.opacity = '0.5';

        const url = new URL('{{ route("products.index") }}');
        url.searchParams.append('page', page);
        if (search) {
            url.searchParams.append('search', search);
        }

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            renderProducts(data.products);
            renderPagination(data.pagination);
            currentPage = data.pagination.current_page;
            
            document.getElementById('loadingState').style.display = 'none';
            document.getElementById('productTable').style.opacity = '1';
            isLoading = false;
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('productTable').innerHTML = `
                <div class="empty-state">
                    <h3>Error loading products</h3>
                    <p>Please try again later.</p>
                </div>
            `;
            document.getElementById('loadingState').style.display = 'none';
            isLoading = false;
        });
    }

    // Render products table
    function renderProducts(products) {
        const tableContainer = document.getElementById('productTable');
        
        if (products.length === 0) {
            tableContainer.innerHTML = `
                <div class="empty-state">
                    <h3>No products found</h3>
                    <p>Try adjusting your search or add a new product.</p>
                </div>
            `;
            return;
        }

        let tableHTML = `
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
        `;

        products.forEach(product => {
            const description = product.description 
                ? (product.description.length > 50 
                    ? product.description.substring(0, 50) + '...' 
                    : product.description)
                : '-';

            tableHTML += `
                <tr>
                    <td>${product.id}</td>
                    <td><strong>${escapeHtml(product.name)}</strong></td>
                    <td>${escapeHtml(product.category || '-')}</td>
                    <td>Rp ${formatNumber(product.price)}</td>
                    <td>${product.stock}</td>
                    <td>${escapeHtml(description)}</td>
                    <td>
                        <div class="actions">
                            <a href="/products/${product.id}/edit" class="btn btn-warning">Edit</a>
                            <form action="/products/${product.id}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        });

        tableHTML += `
                </tbody>
            </table>
        `;

        tableContainer.innerHTML = tableHTML;
    }

    // Render pagination
    function renderPagination(pagination) {
        const paginationContainer = document.getElementById('paginationControls');
        
        if (pagination.last_page <= 1) {
            paginationContainer.innerHTML = '';
            return;
        }

        let paginationHTML = `
            <button onclick="goToPage(1)" ${pagination.current_page === 1 ? 'disabled' : ''}>
                First
            </button>
            <button onclick="goToPage(${pagination.current_page - 1})" ${pagination.current_page === 1 ? 'disabled' : ''}>
                Previous
            </button>
            <span class="page-info">
                Page ${pagination.current_page} of ${pagination.last_page}
                (${pagination.from || 0}-${pagination.to || 0} of ${pagination.total})
            </span>
            <button onclick="goToPage(${pagination.current_page + 1})" ${pagination.current_page === pagination.last_page ? 'disabled' : ''}>
                Next
            </button>
            <button onclick="goToPage(${pagination.last_page})" ${pagination.current_page === pagination.last_page ? 'disabled' : ''}>
                Last
            </button>
        `;

        paginationContainer.innerHTML = paginationHTML;
    }

    // Go to specific page
    function goToPage(page) {
        loadProducts(page, searchQuery);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Search with debounce
    let searchTimeout;
    document.getElementById('searchInput').addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        searchQuery = e.target.value;
        
        searchTimeout = setTimeout(() => {
            currentPage = 1;
            loadProducts(1, searchQuery);
        }, 500);
    });

    // Helper functions
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }

    function formatNumber(number) {
        return new Intl.NumberFormat('id-ID').format(number);
    }

    // Load products on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadProducts();
    });
</script>
@endsection
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Admin Dashboard</span>
        <div class="navbar-nav d-flex flex-row">
            <a class="nav-link" href="{{ route('dashboard') }}">dashboard</a>
            <a class="nav-link" href="{{ route('admin.add_category') }}">add category</a>
            <a class="nav-link" href="{{ route('admin.view_category') }}">View Category</a>
            <a class="nav-link" href="{{ route('admin.add_supplier') }}">Add Supplier</a>
            <a class="nav-link" href="{{ route('admin.view_supplier') }}">View Supplier</a>
            <a class="nav-link" href="{{ route('admin.view_orders') }}">Orders</a>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="productDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Product</a>
                <ul class="dropdown-menu" aria-labelledby="productDropdown">
                    <li><a class="dropdown-item" href="{{ route('admin.add_product') }}">Add Product</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.view_product') }}">View Product</a></li>
                </ul>
            </li>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </div>
</nav>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Admin Dashboard</span>
        <div class="navbar-nav d-flex flex-row">
            <a class="nav-link" href="{{ route('dashboard') }}">dashboard</a>
            <a class="nav-link" href="{{ route('admin.add_category') }}">add category</a>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </div>
</nav>

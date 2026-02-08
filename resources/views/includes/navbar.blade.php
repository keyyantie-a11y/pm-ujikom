<nav class="navbar navbar-expand-lg bg-body-tertiary mb-5">
    <div class="container-fluid">
        <a class="navbar-brand" href="/dashboard">Dashboard</a>

        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
                <a class="nav-link" href="/pelanggan">Pelanggan</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/produk">Produk</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/penjualan/create">Penjualan</a>
            </li>
        </ul>

        <form action="/logout" method="post" class="d-flex">
            @csrf
            <button class="btn btn-primary" type="submit">Logout</button>
        </form>
    </div>
</nav>
<nav class="navbar bg-light fixed-top shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">
            Admin Web TI
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasNavbar"
            aria-controls="offcanvasNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end" tabindex="-1"
            id="offcanvasNavbar"
            aria-labelledby="offcanvasNavbarLabel">

            <div class="offcanvas-header">
                <h5 class="offcanvas-title fw-bold" id="offcanvasNavbarLabel">
                    Dashboard Admin
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="offcanvas">
                </button>
            </div>

            <div class="offcanvas-body">
                <ul class="navbar-nav flex-grow-1 pe-3">

                    <li class="nav-item">
                        <a class="nav-link active" href="/">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/profile">
                            Profile
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/kontak">
                            Kontak
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/berita">
                            Berita
                        </a>
                    </li>

                    <hr>

                    <li class="nav-item">
                        <a class="nav-link" href="/datamahasiswa">
                            Data Mahasiswa
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/datadosen">
                            Data Dosen
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </div>
</nav>

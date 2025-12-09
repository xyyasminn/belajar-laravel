<nav class="navbar navbar-header navbar-expand navbar-light">
    <a class="burger-btn d-block">
        <i class="bi bi-justify fs-3"></i>
    </a>

    <div class="navbar-nav ms-auto">
        <div class="theme-toggle d-flex gap-2 align-items-center mt-2">
            <i class="bi bi-sun"></i>
            <div class="form-check form-switch fs-6">
                <input class="form-check-input me-0" type="checkbox" id="toggle-dark" />
                <label class="form-check-label"></label>
            </div>
            <i class="bi bi-moon"></i>
        </div>

        <div class="dropdown">
            <a href="#" class="nav-link dropdown-toggle nav-link-lg nav-link-user" data-bs-toggle="dropdown">
                <div class="avatar me-1">
                    <img src="/mazer/assets/static/images/faces/1.jpg" />
                </div>
                <div class="d-none d-md-block d-lg-inline-block">Hi, User</div>
            </a>

            <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item" href="#">Profil</a>
                <a class="dropdown-item" href="#">Pengaturan</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="#">Logout</a>
            </div>
        </div>
    </div>
</nav>

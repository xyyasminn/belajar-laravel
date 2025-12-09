<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <img src="/mazer/assets/static/images/logo/logo.png" alt="Logo" style="max-width: 140px;">
        </div>

        <div class="sidebar-menu">
            <ul class="menu">

                <li class="sidebar-title">Menu</li>

                <li class="sidebar-item {{ request()->is('/') ? 'active' : '' }}">
                    <a href="/" class="sidebar-link">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->is('alat-medis*') ? 'active' : '' }}">
                    <a href="{{ route('alat-medis.index') }}" class="sidebar-link">
                        <i class="bi bi-stethoscope"></i>
                        <span>Data Alat Medis</span>
                    </a>
                </li>

                <li class="sidebar-title">Components</li>

                <li class="sidebar-item has-sub">
                    <a href="#" class="sidebar-link">
                        <i class="bi bi-stack"></i>
                        <span>Components</span>
                    </a>

                    <ul class="submenu">
                        <li class="submenu-item"><a href="#">Accordion</a></li>
                        <li class="submenu-item"><a href="#">Alert</a></li>
                        <li class="submenu-item"><a href="#">Badge</a></li>
                        <li class="submenu-item"><a href="#">Button</a></li>
                    </ul>
                </li>

            </ul>
        </div>

        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>

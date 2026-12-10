<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!-- Sidebar Brand -->
  <div class="sidebar-brand">
    <a href="/dashboard" class="brand-link">
      <img
        src="{{ asset('adminlte/dist/assets/img/AdminLTELogo.png') }}"
        alt="AdminLTE Logo"
        class="brand-image opacity-75 shadow"
      />
      <span class="brand-text fw-light">Belajar Auth</span>
    </a>
  </div>
  <!-- /.sidebar-brand -->

  <!-- Sidebar Search -->
  <div class="sidebar-search" role="search">
    <label for="sidebar-search-input" class="visually-hidden">Filter menu</label>
    <input
      type="search"
      id="sidebar-search-input"
      class="form-control form-control-sm"
      placeholder="Filter menu…"
      autocomplete="off"
      data-lte-toggle="sidebar-search"
      data-lte-target="#navigation"
    />
    <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
      No matching pages.
    </p>
  </div>
  <!-- /.sidebar-search -->

  <!-- Sidebar Wrapper -->
  <div class="sidebar-wrapper">
    <!-- User Panel -->
    <div class="d-flex align-items-center gap-2 px-3 py-2 border-bottom border-secondary-subtle">
      <img
        src="{{ asset('adminlte/dist/assets/img/user2-160x160.jpg') }}"
        class="rounded-circle shadow"
        alt="User Image"
        width="34"
        height="34"
      />
      <a href="#" class="d-block text-decoration-none text-body text-truncate">
        {{ auth()->user()?->name ?? 'Guest' }}
      </a>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2" aria-label="Main navigation">
      <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        data-accordion="false"
        id="navigation"
      >
        <li class="nav-item">
          <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="/users" class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-person"></i>
            <p>Users</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="/logout" class="nav-link">
            <i class="nav-icon bi bi-power"></i>
            <p>Logout</p>
          </a>
        </li>
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar-wrapper -->
</aside>

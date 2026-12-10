<!doctype html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <title>@yield('title', 'AdminLTE v4 | Dashboard')</title>

  <!-- Fonts -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css"
    crossorigin="anonymous"
  />
  <!-- OverlayScrollbars -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css"
    crossorigin="anonymous"
  />
  <!-- Bootstrap Icons -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    crossorigin="anonymous"
  />
  <!-- AdminLTE v4 -->
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}" />
  @yield('css')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
  <!-- Header -->
  @include('layout._navbar')
  <!-- /.app-header -->

  <!-- Sidebar -->
  @include('layout._sidebar')
  <!-- /.app-sidebar -->

  <!-- App Main -->
  @yield('content')
  <!-- /.app-main -->

  <footer class="app-footer">
    <div class="float-end d-none d-sm-inline">
      <b>Version</b> 4.0
    </div>
    <strong>Copyright &copy; 2014-2026 <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.</strong>
    All rights reserved.
  </footer>
</div>
<!-- ./app-wrapper -->

<!-- OverlayScrollbars -->
<script
  src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"
  crossorigin="anonymous"
></script>
<!-- Popper.js for Bootstrap 5 -->
<script
  src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
  crossorigin="anonymous"
></script>
<!-- Bootstrap 5 -->
<script
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"
  crossorigin="anonymous"
></script>
<!-- AdminLTE v4 -->
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
<script>
  const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
  const Default = {
    scrollbarTheme: 'os-theme-light',
    scrollbarAutoHide: 'leave',
    scrollbarClickScroll: true,
  };
  document.addEventListener('DOMContentLoaded', function () {
    const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
    const isMobile = window.innerWidth <= 992;

    if (
      sidebarWrapper &&
      globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
      !isMobile
    ) {
      OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
        scrollbars: {
          theme: Default.scrollbarTheme,
          autoHide: Default.scrollbarAutoHide,
          clickScroll: Default.scrollbarClickScroll,
        },
      });
    }
  });
</script>
@yield('js')
</body>
</html>

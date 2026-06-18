
<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Athena Apps | Dashboard</title>

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="Athena Apps | Dashboard" />
    <meta name="author" content="Athena Apps" />
    <meta
      name="description"
      content="Athena Apps is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS. Fully accessible with WCAG 2.1 AA compliance."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, athena apps, athena apps dashboard, athena apps admin dashboard, accessible admin panel, WCAG compliant"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}" />
    <!--end::Required Plugin(AdminLTE)-->

    <style>
        /* 1. Perkecil ruang di seluruh aplikasi secara agresif */
        body {
            --bs-spacer: 0.5rem; /* Mengecilkan spasi default Bootstrap */
        }

        /* 2. Perkecil padding di elemen kartu (dashboard) */
        .card-body, .small-box .inner {
            padding: 0.5rem !important;
        }

        /* 3. Perkecil tinggi navbar */
        .app-header {
            min-height: 45px !important;
        }

        /* 4. Perkecil tinggi baris pada tabel */
        .table td, .table th {
            padding: 0.3rem !important;
            font-size: 0.85rem !important;
        }

        /* 5. Perkecil sidebar */
        .nav-sidebar .nav-link {
            padding: 0.4rem 0.8rem !important;
        }
    </style>


    <style>
        /* Mengurangi jarak antar kotak dashboard */
        .small-box {
            margin-bottom: 0.5rem !important;
        }
        .small-box .inner {
            padding: 10px !important;
        }

        /* Mengurangi padding umum konten agar lebih rapat */
        .content {
            padding: 0.5rem !important;
        }

        /* Mengurangi ukuran tabel (khusus jika Anda merasa data tabel terlalu lebar) */
        .table td, .table th {
            padding: 0.5rem !important;
        }
    </style>

    <!-- Custom CSS untuk tema merah -->
    <style>
        /* Sidebar Background Putih */
        .app-sidebar,
        .sidebar {
            background-color: #ffffff !important;
            border-right: 1px solid #dee2e6 !important;
        }

        /* Sidebar Wrapper Background Putih */
        .sidebar-wrapper,
        [data-overlayscrollbars-viewport] {
            background-color: #ffffff !important;
        }

        /* Sidebar Brand Background Merah */
        .sidebar-brand {
            background-color: #dc3545 !important;
        }

        /* Brand Link (Logo Area) - Merah */
        .brand-link {
            background-color: #dc3545 !important;
        }

        .brand-link .brand-text {
            color: #fff !important;
        }

        /* Sidebar Menu Items - Default Hitam dengan Specificity Tinggi */
        .sidebar-menu .nav-link,
        .app-sidebar .sidebar-menu .nav-link,
        .sidebar .sidebar-menu .nav-link {
            color: #212529 !important;
            background-color: transparent !important;
        }

        /* Sidebar Menu Items - Hover Merah dengan Tulisan Putih */
        .sidebar-menu .nav-link:hover,
        .app-sidebar .sidebar-menu .nav-link:hover,
        .sidebar .sidebar-menu .nav-link:hover {
            background-color: #dc3545 !important;
            color: #ffffff !important;
        }

        .sidebar-menu .nav-link:hover .nav-icon,
        .sidebar-menu .nav-link:hover i,
        .app-sidebar .sidebar-menu .nav-link:hover .nav-icon,
        .app-sidebar .sidebar-menu .nav-link:hover i {
            color: #ffffff !important;
        }

        .sidebar-menu .nav-link:hover p,
        .sidebar-menu .nav-link:hover > p,
        .app-sidebar .sidebar-menu .nav-link:hover p,
        .app-sidebar .sidebar-menu .nav-link:hover > p,
        .sidebar .sidebar-menu .nav-link:hover p {
            color: #ffffff !important;
        }

        /* Sidebar Menu Items - Active Merah dengan Tulisan Putih */
        .sidebar-menu .nav-link.active,
        .app-sidebar .sidebar-menu .nav-link.active,
        .sidebar .sidebar-menu .nav-link.active {
            background-color: #dc3545 !important;
            color: #ffffff !important;
        }

        .sidebar-menu .nav-link.active .nav-icon,
        .sidebar-menu .nav-link.active i,
        .app-sidebar .sidebar-menu .nav-link.active .nav-icon,
        .app-sidebar .sidebar-menu .nav-link.active i {
            color: #ffffff !important;
        }

        .sidebar-menu .nav-link.active p,
        .sidebar-menu .nav-link.active > p,
        .app-sidebar .sidebar-menu .nav-link.active p,
        .app-sidebar .sidebar-menu .nav-link.active > p {
            color: #ffffff !important;
        }

        /* Sidebar Icons - Default Hitam */
        .sidebar-menu .nav-icon,
        .sidebar-menu i,
        .app-sidebar .sidebar-menu .nav-icon,
        .app-sidebar .sidebar-menu i {
            color: #212529 !important;
        }

        /* Sidebar Text */
        .sidebar-menu .nav-link p,
        .app-sidebar .sidebar-menu .nav-link p {
            color: #212529 !important;
        }

        /* Override untuk menu yang active - pastikan text putih */
        .sidebar-menu > .nav-item > .nav-link.active > p,
        .app-sidebar .sidebar-menu > .nav-item > .nav-link.active > p {
            color: #ffffff !important;
            font-weight: bold !important;
        }

        /* Override untuk menu level pertama saat hover - pastikan text putih */
        .sidebar-menu > .nav-item > .nav-link:hover > p,
        .app-sidebar .sidebar-menu > .nav-item > .nav-link:hover > p {
            color: #ffffff !important;
        }

        /* Sidebar User Panel */
        .user-panel {
            border-bottom: 1px solid #dee2e6 !important;
        }

        .user-panel .info a {
            color: #212529 !important;
        }

        .user-panel .info a:hover {
            color: #dc3545 !important;
        }

        /* Header/Navbar Background Merah */
        .app-header {
            background-color: #dc3545 !important;
            border-bottom: 1px solid #c82333 !important;
        }

        .app-header .navbar-nav .nav-link {
            color: #fff !important;
        }

        .app-header .navbar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1) !important;
        }

        /* Search Form di Header */
        .app-header .form-control-navbar {
            background-color: #fff !important;
            border-color: rgba(255, 255, 255, 0.3) !important;
            color: #212529 !important;
        }

        .app-header .form-control-navbar::placeholder {
            color: #6c757d !important;
        }

        .app-header .form-control-navbar:focus {
            background-color: #fff !important;
            color: #212529 !important;
            border-color: rgba(255, 255, 255, 0.5) !important;
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25) !important;
        }

        .app-header .btn-navbar {
            color: #fff !important;
            box-shadow: none !important;
            border: none !important;
        }

        .app-header .btn-navbar:hover {
            background-color: rgba(255, 255, 255, 0.1) !important;
        }

        .app-header .btn-navbar i {
            color: #fff !important;
        }

        /* Dropdown di Header */
        .app-header .dropdown-menu {
            background-color: #fff;
            color: #212529;
        }

        /* User Header di Dropdown */
        .user-header.text-bg-primary {
            background-color: #dc3545 !important;
        }

        /* Footer Background Merah */
        .app-footer {
            background-color: #dc3545 !important;
            color: #fff !important;
            border-top: 1px solid #c82333 !important;
        }

        .app-footer a {
            color: #fff !important;
            text-decoration: underline;
        }

        .app-footer a:hover {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        /* Sidebar Toggle Button */
        .sidebar-toggle {
            color: #fff !important;
        }

        /* Breadcrumb di Header */
        .breadcrumb-item a {
            color: #fff !important;
        }

        .breadcrumb-item.active {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        /* Search Form di Sidebar */
        .sidebar-search-results .list-group-item {
            background-color: #f8f9fa;
            color: #212529;
            border-color: #dee2e6;
        }

        .sidebar-search-results .list-group-item:hover {
            background-color: #dc3545;
            color: #fff;
        }

        /* Submenu - Default Hitam */
        .nav-treeview > .nav-item > .nav-link {
            color: #495057 !important;
            background-color: #f8f9fa !important;
            padding-left: 2.5rem !important;
        }

        .nav-treeview > .nav-item > .nav-link i,
        .nav-treeview > .nav-item > .nav-link .nav-icon {
            color: #495057 !important;
        }

        .nav-treeview > .nav-item > .nav-link p {
            color: #495057 !important;
        }

        /* Submenu - Hover Merah dengan Tulisan Putih */
        .nav-treeview > .nav-item > .nav-link:hover {
            background-color: #dc3545 !important;
            color: #ffffff !important;
        }

        .nav-treeview > .nav-item > .nav-link:hover .nav-icon,
        .nav-treeview > .nav-item > .nav-link:hover i {
            color: #ffffff !important;
        }

        .nav-treeview > .nav-item > .nav-link:hover p {
            color: #ffffff !important;
        }

        /* Submenu - Active Merah dengan Tulisan Putih */
        .nav-treeview > .nav-item > .nav-link.active {
            background-color: #dc3545 !important;
            color: #ffffff !important;
        }

        .nav-treeview > .nav-item > .nav-link.active .nav-icon,
        .nav-treeview > .nav-item > .nav-link.active i {
            color: #ffffff !important;
        }

        .nav-treeview > .nav-item > .nav-link.active p {
            color: #ffffff !important;
        }

        /* Menu Header di Sidebar */
        .nav-header {
            color: #6c757d !important;
        }

        /* Sidebar Scrollbar */
        .sidebar-wrapper::-webkit-scrollbar-thumb {
            background-color: #dc3545 !important;
        }

        /* Arrow icons */
        .nav-arrow {
            color: inherit !important;
        }

        /* Badge */
        .nav-badge {
            color: inherit !important;
        }

        /* Badge default - background merah dan text putih */
        .nav-badge.badge.text-bg-secondary {
            background-color: #dc3545 !important;
            color: #ffffff !important;
        }

        /* Badge saat hover - background putih dan text hitam */
        .nav-link:hover .nav-badge.badge.text-bg-secondary {
            background-color: #ffffff !important;
            color: #212529 !important;
        }

        /* Theme Dropdown - Fixed Colors (tidak berubah di dark/light mode) */
        .theme-dropdown-fixed {
            background-color: #ffffff !important;
            border: 1px solid rgba(0, 0, 0, 0.15) !important;
        }

        .theme-item-fixed {
            color: #212529 !important;
            background-color: transparent !important;
        }

        .theme-item-fixed:hover {
            background-color: #f8f9fa !important;
            color: #212529 !important;
        }

        .theme-item-fixed.active {
            background-color: #dc3545 !important;
            color: #ffffff !important;
        }

        .theme-item-fixed.active:hover {
            background-color: #dc3545 !important;
            color: #ffffff !important;
        }

        .theme-item-fixed i {
            color: inherit !important;
        }

        /* Override dark mode untuk theme dropdown */
        [data-bs-theme="dark"] .theme-dropdown-fixed {
            background-color: #ffffff !important;
            border-color: rgba(0, 0, 0, 0.15) !important;
        }

        [data-bs-theme="dark"] .theme-item-fixed {
            color: #212529 !important;
            background-color: transparent !important;
        }

        [data-bs-theme="dark"] .theme-item-fixed:hover {
            background-color: #f8f9fa !important;
            color: #212529 !important;
        }

        [data-bs-theme="dark"] .theme-item-fixed.active {
            background-color: #dc3545 !important;
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .theme-item-fixed.active:hover {
            background-color: #dc3545 !important;
            color: #ffffff !important;
        }

        /* Autocomplete Dropdown */
        .search-autocomplete {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background-color: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.15);
            border-radius: 0.25rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            max-height: 300px;
            overflow-y: auto;
            z-index: 1050;
            margin-top: 0.25rem;
            display: none;
        }

        .search-autocomplete.show {
            display: block;
        }

        .search-autocomplete-item {
            padding: 0.5rem 1rem;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            transition: background-color 0.2s;
        }

        .search-autocomplete-item:last-child {
            border-bottom: none;
        }

        .search-autocomplete-item:hover,
        .search-autocomplete-item.active {
            background-color: #dc3545;
            color: #ffffff;
        }

        .search-autocomplete-item i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
        }

        .search-autocomplete-item:hover i,
        .search-autocomplete-item.active i {
            color: #ffffff;
        }

        .search-autocomplete-item .item-name {
            flex-grow: 1;
            font-weight: 500;
        }

        .search-autocomplete-item .item-parent {
            font-size: 0.75rem;
            color: #6c757d;
            margin-left: 0.5rem;
        }

        .search-autocomplete-item:hover .item-parent,
        .search-autocomplete-item.active .item-parent {
            color: rgba(255, 255, 255, 0.8);
        }

        .search-autocomplete-loading {
            padding: 0.75rem 1rem;
            text-align: center;
            color: #6c757d;
        }
    </style>

    <!-- apexcharts -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />

    <!-- jsvectormap -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
      integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4="
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>


  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary text-sm sidebar-collapse">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      @include('layouts.header')

      <!--begin::Sidebar-->
      @include('layouts.sidebar')

      <!--begin::App Main-->
      <main class="app-main">
        <div class="content-wrapper">
            <section class="content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </section>
        </div>
    </main>
      <!--end::App Main-->

      @include('layouts.footer')
    </div>
    <!--end::App Wrapper-->

    @stack('scripts')

    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
    src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
    crossorigin="anonymous"
  ></script>
  <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
  <script
    src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    crossorigin="anonymous"
  ></script>
  <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
    crossorigin="anonymous"
  ></script>
  <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
  <script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>
  <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
  <script>
    const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
    const Default = {
      scrollbarTheme: 'os-theme-light',
      scrollbarAutoHide: 'leave',
      scrollbarClickScroll: true,
    };
    document.addEventListener('DOMContentLoaded', function () {
      const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

      // Disable OverlayScrollbars on mobile devices to prevent touch interference
      const isMobile = window.innerWidth <= 992;

      if (
        sidebarWrapper &&
        OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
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
  <!--end::OverlayScrollbars Configure--><!--begin::Color Mode Toggle (#6010)-->
  <script>
    (() => {
      'use strict';

      const STORAGE_KEY = 'lte-theme';

      const getStoredTheme = () => localStorage.getItem(STORAGE_KEY);
      const setStoredTheme = (theme) => localStorage.setItem(STORAGE_KEY, theme);

      const prefersDark = () => globalThis.matchMedia('(prefers-color-scheme: dark)').matches;

      const getPreferredTheme = () => {
        const stored = getStoredTheme();
        if (stored) return stored;
        return prefersDark() ? 'dark' : 'light';
      };

      const setTheme = (theme) => {
        const resolved = theme === 'auto' ? (prefersDark() ? 'dark' : 'light') : theme;
        document.documentElement.setAttribute('data-bs-theme', resolved);
      };

      setTheme(getPreferredTheme());

      const showActiveTheme = (theme) => {
        // Highlight the active dropdown option
        document.querySelectorAll('[data-bs-theme-value]').forEach((el) => {
          el.classList.remove('active');
          el.setAttribute('aria-pressed', 'false');
          const check = el.querySelector('.bi-check-lg');
          if (check) check.classList.add('d-none');
        });
        const active = document.querySelector(`[data-bs-theme-value="${theme}"]`);
        if (active) {
          active.classList.add('active');
          active.setAttribute('aria-pressed', 'true');
          const check = active.querySelector('.bi-check-lg');
          if (check) check.classList.remove('d-none');
        }
        // Sync the topbar trigger icon
        document.querySelectorAll('[data-lte-theme-icon]').forEach((icon) => {
          icon.classList.toggle('d-none', icon.dataset.lteThemeIcon !== theme);
        });
      };

      globalThis.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        const stored = getStoredTheme();
        if (!stored || stored === 'auto') setTheme(getPreferredTheme());
      });

      document.addEventListener('DOMContentLoaded', () => {
        showActiveTheme(getPreferredTheme());
        document.querySelectorAll('[data-bs-theme-value]').forEach((toggle) => {
          toggle.addEventListener('click', () => {
            const theme = toggle.getAttribute('data-bs-theme-value');
            setStoredTheme(theme);
            setTheme(theme);
            showActiveTheme(theme);
          });
        });
      });
    })();
  </script>
  <!--end::Color Mode Toggle-->

  <!-- OPTIONAL SCRIPTS -->

  <!-- sortablejs -->
  <script
    src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"
    crossorigin="anonymous"
  ></script>

  <!-- sortablejs -->
  <script>
    new Sortable(document.querySelector('.connectedSortable'), {
      group: 'shared',
      handle: '.card-header',
    });

    const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
    cardHeaders.forEach((cardHeader) => {
      cardHeader.style.cursor = 'move';
    });
  </script>

  <!-- apexcharts -->
  <script
    src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
    integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
    crossorigin="anonymous"
  ></script>

  <!-- ChartJS -->
  <script>
    // NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
    // IT'S ALL JUST JUNK FOR DEMO
    // ++++++++++++++++++++++++++++++++++++++++++

    const sales_chart_options = {
      series: [
        {
          name: 'Digital Goods',
          data: [28, 48, 40, 19, 86, 27, 90],
        },
        {
          name: 'Electronics',
          data: [65, 59, 80, 81, 56, 55, 40],
        },
      ],
      chart: {
        height: 300,
        type: 'area',
        toolbar: {
          show: false,
        },
      },
      legend: {
        show: false,
      },
      colors: ['#0d6efd', '#20c997'],
      dataLabels: {
        enabled: false,
      },
      stroke: {
        curve: 'smooth',
      },
      xaxis: {
        type: 'datetime',
        categories: [
          '2023-01-01',
          '2023-02-01',
          '2023-03-01',
          '2023-04-01',
          '2023-05-01',
          '2023-06-01',
          '2023-07-01',
        ],
      },
      tooltip: {
        x: {
          format: 'MMMM yyyy',
        },
      },
    };

    const sales_chart = new ApexCharts(
      document.querySelector('#revenue-chart'),
      sales_chart_options,
    );
    sales_chart.render();
  </script>

  <!-- jsvectormap -->
  <script
    src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"
    integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y="
    crossorigin="anonymous"
  ></script>
  <script
    src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
    integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY="
    crossorigin="anonymous"
  ></script>

  <!-- jsvectormap -->
  <script>
    // World map by jsVectorMap
    new jsVectorMap({
      selector: '#world-map',
      map: 'world',
    });

    // Sparkline charts
    const option_sparkline1 = {
      series: [
        {
          data: [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021],
        },
      ],
      chart: {
        type: 'area',
        height: 50,
        sparkline: {
          enabled: true,
        },
      },
      stroke: {
        curve: 'straight',
      },
      fill: {
        opacity: 0.3,
      },
      yaxis: {
        min: 0,
      },
      colors: ['#DCE6EC'],
    };

    const sparkline1 = new ApexCharts(document.querySelector('#sparkline-1'), option_sparkline1);
    sparkline1.render();

    const option_sparkline2 = {
      series: [
        {
          data: [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921],
        },
      ],
      chart: {
        type: 'area',
        height: 50,
        sparkline: {
          enabled: true,
        },
      },
      stroke: {
        curve: 'straight',
      },
      fill: {
        opacity: 0.3,
      },
      yaxis: {
        min: 0,
      },
      colors: ['#DCE6EC'],
    };

    const sparkline2 = new ApexCharts(document.querySelector('#sparkline-2'), option_sparkline2);
    sparkline2.render();

    const option_sparkline3 = {
      series: [
        {
          data: [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21],
        },
      ],
      chart: {
        type: 'area',
        height: 50,
        sparkline: {
          enabled: true,
        },
      },
      stroke: {
        curve: 'straight',
      },
      fill: {
        opacity: 0.3,
      },
      yaxis: {
        min: 0,
      },
      colors: ['#DCE6EC'],
    };

    const sparkline3 = new ApexCharts(document.querySelector('#sparkline-3'), option_sparkline3);
    sparkline3.render();
  </script>

  <!-- Menu Search Functionality -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const searchForm = document.getElementById('menu-search-form');
      const searchInput = document.getElementById('menu-search-input');
      const autocompleteDiv = document.getElementById('search-autocomplete');
      let selectedIndex = -1;
      let suggestions = [];
      let searchTimeout;

      if (searchForm && searchInput && autocompleteDiv) {
        // Handle form submission (Enter key)
        searchForm.addEventListener('submit', function(e) {
          e.preventDefault();

          // If there's a selected suggestion, navigate to it
          if (selectedIndex >= 0 && suggestions[selectedIndex]) {
            window.location.href = suggestions[selectedIndex].url;
            return;
          }

          const searchTerm = searchInput.value.trim();

          if (searchTerm !== '') {
            // Redirect to search results page
            window.location.href = '{{ url("/search-menu") }}?q=' + encodeURIComponent(searchTerm);
          }
        });

        // Autocomplete on input
        searchInput.addEventListener('input', function() {
          clearTimeout(searchTimeout);
          const searchTerm = this.value.trim();

          if (searchTerm.length < 2) {
            hideAutocomplete();
            return;
          }

          // Show loading
          autocompleteDiv.innerHTML = '<div class="search-autocomplete-loading"><i class="bi bi-hourglass-split"></i> Searching...</div>';
          autocompleteDiv.classList.add('show');

          // Debounce search
          searchTimeout = setTimeout(() => {
            fetch('{{ url("/api/search-menu-suggestions") }}?q=' + encodeURIComponent(searchTerm))
              .then(response => response.json())
              .then(data => {
                suggestions = data;
                selectedIndex = -1;
                displaySuggestions(data);
              })
              .catch(error => {
                console.error('Error fetching suggestions:', error);
                hideAutocomplete();
              });
          }, 300);
        });

        // Keyboard navigation
        searchInput.addEventListener('keydown', function(e) {
          const items = autocompleteDiv.querySelectorAll('.search-autocomplete-item');

          if (e.key === 'ArrowDown') {
            e.preventDefault();
            selectedIndex = Math.min(selectedIndex + 1, items.length - 1);
            updateSelection(items);
          } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            selectedIndex = Math.max(selectedIndex - 1, -1);
            updateSelection(items);
          } else if (e.key === 'Escape') {
            hideAutocomplete();
            this.blur();
          }
        });

        // Click outside to close
        document.addEventListener('click', function(e) {
          if (!searchForm.contains(e.target)) {
            hideAutocomplete();
          }
        });

        function displaySuggestions(data) {
          if (data.length === 0) {
            autocompleteDiv.innerHTML = '<div class="search-autocomplete-loading">No suggestions found</div>';
            return;
          }

          let html = '';
          data.forEach((item, index) => {
            const parentText = item.parent ? `<span class="item-parent">${item.parent}</span>` : '';
            html += `
              <div class="search-autocomplete-item" data-index="${index}" data-url="${item.url}">
                <i class="bi ${item.icon}"></i>
                <span class="item-name">${item.name}</span>
                ${parentText}
              </div>
            `;
          });

          autocompleteDiv.innerHTML = html;
          autocompleteDiv.classList.add('show');

          // Add click handlers
          autocompleteDiv.querySelectorAll('.search-autocomplete-item').forEach(item => {
            item.addEventListener('click', function() {
              window.location.href = this.dataset.url;
            });
          });
        }

        function updateSelection(items) {
          items.forEach((item, index) => {
            if (index === selectedIndex) {
              item.classList.add('active');
              item.scrollIntoView({ block: 'nearest' });
            } else {
              item.classList.remove('active');
            }
          });
        }

        function hideAutocomplete() {
          autocompleteDiv.classList.remove('show');
          autocompleteDiv.innerHTML = '';
          selectedIndex = -1;
          suggestions = [];
        }
      }
    });
  </script>

  </body>
  <!--end::Body-->
</html>

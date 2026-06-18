// Perbaikan script: seluruh kode HTML <script> telah dipindahkan dan dipanggil secara dinamis di sini, dengan penyesuaian agar valid secara JavaScript dan fungsional secara asinkron.

// OverlayScrollbars, Popper dan Bootstrap loader
(function() {
  const scripts = [
    {
      src: "https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js",
      crossorigin: "anonymous"
    },
    {
      src: "https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js",
      crossorigin: "anonymous"
    },
    {
      src: "https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js",
      crossorigin: "anonymous"
    }
  ];
  scripts.forEach(config => {
    const script = document.createElement('script');
    script.src = config.src;
    if (config.crossorigin) script.crossOrigin = config.crossorigin;
    document.head.appendChild(script);
  });
  // Untuk asset lokal, tetap letakkan di blade atau static HTML
})();

// Inisialisasi OverlayScrollbars (kecuali di perangkat mobile)
document.addEventListener('DOMContentLoaded', function() {
  const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
  const Default = {
    scrollbarTheme: 'os-theme-light',
    scrollbarAutoHide: 'leave',
    scrollbarClickScroll: true
  };
  const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
  const isMobile = window.innerWidth <= 992;
  if (
    sidebarWrapper &&
    window.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
    !isMobile
  ) {
    window.OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
      scrollbars: {
        theme: Default.scrollbarTheme,
        autoHide: Default.scrollbarAutoHide,
        clickScroll: Default.scrollbarClickScroll
      }
    });
  }
});

// Toggle mode gelap/terang
(function () {
  'use strict';
  const STORAGE_KEY = 'lte-theme';

  const getStoredTheme = () => localStorage.getItem(STORAGE_KEY);
  const setStoredTheme = (theme) => localStorage.setItem(STORAGE_KEY, theme);

  const prefersDark = () => window.matchMedia('(prefers-color-scheme: dark)').matches;

  const getPreferredTheme = () => {
    const stored = getStoredTheme();
    if (stored) return stored;
    return prefersDark() ? 'dark' : 'light';
  };

  const setTheme = (theme) => {
    const resolved = (theme === 'auto') ? (prefersDark() ? 'dark' : 'light') : theme;
    document.documentElement.setAttribute('data-bs-theme', resolved);
  };

  setTheme(getPreferredTheme());

  const showActiveTheme = (theme) => {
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
    document.querySelectorAll('[data-lte-theme-icon]').forEach((icon) => {
      icon.classList.toggle('d-none', icon.dataset.lteThemeIcon !== theme);
    });
  };

  window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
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

// OPTIONAL SCRIPTS

// sortablejs otomatis dan drag handles
(function() {
  const scriptSortable = document.createElement('script');
  scriptSortable.src = "https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js";
  scriptSortable.crossOrigin = "anonymous";
  scriptSortable.onload = function() {
    if (typeof Sortable !== "undefined") {
      const sortableContainer = document.querySelector('.connectedSortable');
      if (sortableContainer) {
        new Sortable(sortableContainer, {
          group: 'shared',
          handle: '.card-header',
        });
        document.querySelectorAll('.connectedSortable .card-header').forEach((cardHeader) => {
          cardHeader.style.cursor = 'move';
        });
      }
    }
  };
  document.head.appendChild(scriptSortable);
})();

// apexcharts - load dan demo chart
(function() {
  const scriptApex = document.createElement('script');
  scriptApex.src = "https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js";
  scriptApex.integrity = "sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=";
  scriptApex.crossOrigin = "anonymous";
  scriptApex.onload = function() {
    if (typeof ApexCharts !== "undefined") {
      // Chart Demo (revenue)
      const sales_chart_options = {
        series: [
          { name: 'Digital Goods', data: [28, 48, 40, 19, 86, 27, 90] },
          { name: 'Electronics', data: [65, 59, 80, 81, 56, 55, 40] },
        ],
        chart: { height: 300, type: 'area', toolbar: { show: false } },
        legend: { show: false },
        colors: ['#0d6efd', '#20c997'],
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth' },
        xaxis: {
          type: 'datetime',
          categories: [
            '2023-01-01', '2023-02-01', '2023-03-01',
            '2023-04-01', '2023-05-01', '2023-06-01', '2023-07-01',
          ],
        },
        tooltip: { x: { format: 'MMMM yyyy' } },
      };
      const sales_chart_el = document.querySelector('#revenue-chart');
      if (sales_chart_el) {
        const sales_chart = new ApexCharts(sales_chart_el, sales_chart_options);
        sales_chart.render();
      }
    }
  };
  document.head.appendChild(scriptApex);
})();

// jsVectorMap & world, serta sparkline otomatis
(function() {
  const scriptJsVectorMap = document.createElement('script');
  scriptJsVectorMap.src = "https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js";
  scriptJsVectorMap.integrity = "sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y=";
  scriptJsVectorMap.crossOrigin = "anonymous";

  const scriptJsVectorMapMap = document.createElement('script');
  scriptJsVectorMapMap.src = "https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js";
  scriptJsVectorMapMap.integrity = "sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY=";
  scriptJsVectorMapMap.crossOrigin = "anonymous";

  scriptJsVectorMap.onload = function() {
    scriptJsVectorMapMap.onload = function() {
      if (typeof jsVectorMap !== "undefined") {
        const worldMap = document.querySelector('#world-map');
        if (worldMap) {
          new jsVectorMap({
            selector: '#world-map',
            map: 'world',
          });
        }
      }
      // Tunggu ApexCharts siap untuk sparklines
      function renderSparklines() {
        if (typeof ApexCharts !== "undefined") {
          const option_sparkline1 = {
            series: [{ data: [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021] }],
            chart: { type: 'area', height: 50, sparkline: { enabled: true }},
            stroke: { curve: 'straight' },
            fill: { opacity: 0.3 },
            yaxis: { min: 0 },
            colors: ['#DCE6EC'],
          };
          const option_sparkline2 = {
            series: [{ data: [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921] }],
            chart: { type: 'area', height: 50, sparkline: { enabled: true }},
            stroke: { curve: 'straight' },
            fill: { opacity: 0.3 },
            yaxis: { min: 0 },
            colors: ['#DCE6EC'],
          };
          const option_sparkline3 = {
            series: [{ data: [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21] }],
            chart: { type: 'area', height: 50, sparkline: { enabled: true }},
            stroke: { curve: 'straight' },
            fill: { opacity: 0.3 },
            yaxis: { min: 0 },
            colors: ['#DCE6EC'],
          };

          const el1 = document.querySelector('#sparkline-1');
          const el2 = document.querySelector('#sparkline-2');
          const el3 = document.querySelector('#sparkline-3');
          if (el1) {
            const sparkline1 = new ApexCharts(el1, option_sparkline1);
            sparkline1.render();
          }
          if (el2) {
            const sparkline2 = new ApexCharts(el2, option_sparkline2);
            sparkline2.render();
          }
          if (el3) {
            const sparkline3 = new ApexCharts(el3, option_sparkline3);
            sparkline3.render();
          }
        } else {
          setTimeout(renderSparklines, 100);
        }
      }
      renderSparklines();
    };
    document.head.appendChild(scriptJsVectorMapMap);
  };
  document.head.appendChild(scriptJsVectorMap);
})
();

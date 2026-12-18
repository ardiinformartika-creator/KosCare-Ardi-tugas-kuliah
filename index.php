
<?php
session_start();

if (isset($_POST['clogin'])) {
    $tuser = $_POST['tuser'];
    $tpass = md5($_POST['tpass']);
    require_once __DIR__ . '/config.php';
    $db = new Database();
    $ada = $db->countWhere("users", [
        'nama' => $tuser,
        'password' => $tpass
    ]);

    if ($ada > 0) {
    $d = $db->get("users", ['nama' => $tuser]);
    $role = $d['role'];

    $_SESSION[$role] = $d['id_user'];
    $_SESSION['nama_' . $role] = $d['nama'];

    header("location: ./$role");
    exit;
    } else {
        echo "<script>alert('Username atau Password Salah!');</script>";
    }
}
?>


<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>KosCare | Login Page</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        // Applications with their own theming opt out of AdminLTE's color mode
        // entirely, here as well as in the bundle.
        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
          // localStorage may be unavailable (private mode, sandboxed iframe).
        }
        // Mirror the precedence in color-mode.ts: the visitor's stored choice
        // wins, then a theme this page declared itself, then the OS preference.
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        // Flag values computed here, so the bundle does not mistake them for a
        // theme the page declared and stop following the OS preference.
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="Sistem Akademik | Login Page" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="../css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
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
    <link rel="stylesheet" href="./assets/css/adminlte.css"/>
    <!--end::Required Plugin(AdminLTE)-->
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="login-page" style="background: linear-gradient(160deg,rgba(13,148,136,.55), rgba(7, 7, 7, 0.75)),center/cover fixed;">
  
  <span class="badge rounded-pill bg-light bg-opacity-25 text-white position-fixed top-0 start-0 m-4 fs-6 px-3 py-2">KosCare</span>

<main class="container min-vh-100 d-flex align-items-center justify-content-center">
  <div class="card bg-body bg-opacity-90 border-0 rounded-5 shadow-lg w-100 overflow-hidden"
       style="max-width: 720px; backdrop-filter: blur(14px);">

    <div class="row g-0">

      <!-- KIRI: FOTO -->
      <div class="col-md-5 d-none d-md-block">
        <img src="./assets/img2/latar2.jpg" alt="KosCare"
             class="w-100 h-100" style="object-fit: cover; min-height: 380px;">
      </div>

      <!-- KANAN: FORM -->
      <div class="col-12 col-md-7 p-4">
        <h4 class="fw-bold text-center">Selamat datang di KosCare!</h4>
        <p class="text-muted text-center small mb-3">Masuk ke akun kamu</p>

        <form action="#" method="post">
          <label class="form-label small mb-1">UserName</label>
          <input type="text" name="tuser" class="form-control form-control-sm rounded-pill px-3 mb-2" placeholder="UserName">

          <label class="form-label small mb-1">Password</label>
          <div class="input-group input-group-sm mb-2">
            <input type="password" name="tpass" id="loginPassword"
                   class="form-control rounded-start-pill px-3" placeholder="Password">
            <button type="button" id="togglePw" class="btn btn-outline-secondary rounded-end-pill">
              <i class="bi bi-eye"></i>
            </button>
          </div>

          <div class="d-flex justify-content-between small mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="remember">
              <label class="form-check-label" for="remember">Ingat kan saya</label>
            </div>
            <a href="#" style="color:#0d9488">Lupa Password</a>
          </div>

          <button type="submit" class="btn btn-primary btn-sm rounded-pill w-100 py-2"
            style="--bs-btn-bg:#0d9488;--bs-btn-border-color:#0d9488;--bs-btn-hover-bg:#0f766e;--bs-btn-hover-border-color:#0f766e;--bs-btn-active-bg:#0f766e;--bs-btn-active-border-color:#0f766e;"
            name="clogin">
            Masuk
          </button>
        </form>

        <p class="text-center small mt-3 mb-0">
          Belum punya akun <a href="daftar.php" class="fw-semibold" style="color:#0d9488">Daftar</a>
        </p>
      </div>

    </div>
  </div>
</main>


    <!--/.login-box -->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script>
      document.getElementById('togglePw').addEventListener('click', function(){
        const pw=document.getElementById('loginPassword');
        const icon =this.querySelector('i');
        const snow =pw.type === 'password';
        pw.type =snow ? 'text' : 'password';
        icon.className = snow ? 'bi bi-eye-slash' : 'bi bi-eye';
      });
    </script>
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="../js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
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
    <!--end::OverlayScrollbars Configure-->

    <!--begin::Color Mode Toggle-->
    <!-- The light/dark/auto switcher ships in adminlte.js as the ColorMode
     module (since 4.1) — no page script needed. Only the no-flash snippet
     in <head> stays inline, because it must run before first paint. -->
    <!--end::Color Mode Toggle-->

    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>

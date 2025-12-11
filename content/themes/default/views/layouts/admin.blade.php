<!DOCTYPE html>
<html lang="{{ ($_SESSION['language'] ?? 'fa_IR') == 'fa_IR' ? 'fa' : 'en' }}" dir="{{ ($_SESSION['language'] ?? 'fa_IR') == 'fa_IR' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', trans('admin_panel_title'))</title>
    <link rel="stylesheet" href="/assets/css/vendor/boxicons/css/boxicons.min.css">
    <link rel="stylesheet" href="/assets/css/vendor/bootstrap/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="/assets/css/vendor/sweetalert2/sweetalert2.dark.css">
    <link rel="stylesheet" href="/assets/css/style.css">

    <script src="/assets/js/admin.js"></script>
    <script>
        var deleteDialog = {
            title: "@trans('are_you_sure')",
            text: "@trans('delete_confirmation_text')",
            confirmButtonText: "@trans('yes_delete_it')",
            cancelButtonText: "@trans('cancel')"
        };
    </script>
</head>
<body>
    <aside class="sidebar glass-effect">
        <h2 class="h4 mb-4 fw-bold"><i class='bx bxs-dashboard align-middle'></i> Taska</h2>
        <ul class="nav flex-column gap-2">
            <li class="nav-item">
                <a class="nav-link {{ is_active('/admin/dashboard') }}" href="/admin/dashboard"><i class='bx bxs-home'></i> @trans('dashboard')</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ is_active('/admin/projects') }}" href="/admin/projects"><i class='bx bxs-folder'></i> @trans('projects')</a>
            </li>

            <?php if(is_admin()): ?>
            <li class="nav-item">
                <a class="nav-link {{ is_active('/admin/users') }}" href="/admin/users"><i class='bx bxs-group'></i> @trans('users')</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ is_active('/admin/logs') }}" href="/admin/logs"><i class='bx bx-history'></i> @trans('activity_logs')</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ is_active('/admin/settings') }}" href="/admin/settings"><i class='bx bxs-cog'></i> @trans('settings')</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ is_active('/admin/language') }}" href="/admin/language"><i class='bx bxs-flag-alt'></i> @trans('language_customization')</a>
            </li>
            <?php endif; ?>

            <li class="nav-item mt-auto pt-2 border-top">
                <a class="nav-link text-danger" href="/logout"><i class='bx bx-log-out'></i> @trans('logout')</a>
            </li>
        </ul>
    </aside>
    <div class="content-wrapper">
        <header class="header d-flex justify-content-between align-items-center glass-effect">
            <div class="d-flex align-items-center gap-3">
                <div class="menu-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <h1 class="h5 mb-0 fw-bold">@yield('header-title', trans('welcome'))</h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" id="languageDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        @if (($_SESSION['language'] ?? 'fa_IR') == 'fa_IR')
                            <i class='bx bx-globe'></i> فارسی
                        @else
                            <i class='bx bx-globe'></i> English
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdown">
                        <li><a class="dropdown-item" href="/language/fa_IR">فارسی</a></li>
                        <li><a class="dropdown-item" href="/language/en_US">English</a></li>
                    </ul>
                </div>
                <div class="theme-switcher">
                    <button id="theme-toggle-btn" class="btn">
                        <i class='bx bxs-moon'></i><i class='bx bxs-sun'></i>
                    </button>
                </div>
            </div>
        </header>
        <main class="main-content">
            @yield('content')
        </main>
    </div>
    <div class="sidebar-overlay"></div>
    <script src="/assets/js/jquery-3.7.1.min.js"></script>
    <script src="/assets/js/popper.min.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
    <script src="/assets/js/apexcharts.min.js"></script>
    <script src="/assets/js/sweetalert2.js"></script>
    <script src="/assets/js/admin.defer.js"></script>
    @stack('scripts')
</body>
</html>
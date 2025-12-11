<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - تسکا</title>
    <link rel="stylesheet" href="/assets/css/vendor/boxicons/css/boxicons.min.css">
    <link rel="stylesheet" href="/assets/css/vendor/bootstrap/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="/assets/css/guest.css">
</head>
<body>
    <ul class="circles">
        <li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li>
    </ul>
    <div class="container">
        @yield('content')
    </div>
    <div class="copyright">
        Taska Project Management System &copy; {{ date('Y') }}
    </div>
    <script src="/assets/js/bootstrap.min.js"></script>
    <script src="/assets/js/guest.js"></script>
</body>
</html>
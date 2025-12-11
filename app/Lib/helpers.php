<?php
if (!function_exists('is_active')) {
    function is_active($path)
    {
        $currentPath = $_SERVER['REQUEST_URI'];
        if ($path === '/' || $path === '/admin/dashboard') {
            return $currentPath === $path ? 'active' : '';
        }
        if (str_starts_with($currentPath, $path)) {
            return 'active';
        }
        return '';
    }
}
if (!function_exists('auth_check')) {
    function auth_check()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        if ($currentPath === '/login' || $currentPath === '/register') {
            return;
        }
        if (isset($_SESSION['user_id'])) {
            return;
        }
        if (isset($_COOKIE['remember_me'])) {
            $userId = $_COOKIE['remember_me'];
            $user = \App\Models\User::find($userId);
            if ($user) {
                $_SESSION['user_id'] = $user->id;
                $_SESSION['username'] = $user->username;
                $_SESSION['user_role'] = $user->role;
                return;
            }
        }
        header('Location: /login');
        exit();
    }
}
if (!function_exists('admin_check')) {
    function admin_check()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        if ($currentPath === '/login' || $currentPath === '/logout') {
            return;
        }
        auth_check();
        if (($_SESSION['user_role'] ?? 'user') !== 'admin') {
            $_SESSION['flash_error'] = trans('no_access_permission');
            header('Location: /');
            exit();
        }
    }
}
if (!function_exists('is_admin')) {
    function is_admin() {
        return ($_SESSION['user_role'] ?? 'user') === 'admin';
    }
}
if (!function_exists('has_error')) {
    function has_error($field)
    {
        return isset($_SESSION['flash_errors'][$field]);
    }
}
if (!function_exists('get_error')) {
    function get_error($field)
    {
        return $_SESSION['flash_errors'][$field] ?? '';
    }
}
if (!function_exists('trans')) {
    function trans($key, $params = [])
    {
        return \App\Lib\Language::translate($key, $params);
    }
}
if (!function_exists('str_limit')) {
    function str_limit($value, $limit = 100, $end = '...')
    {
        if (mb_strlen($value, 'UTF-8') <= $limit) {
            return $value;
        }
        return rtrim(mb_substr($value, 0, $limit, 'UTF-8')) . $end;
    }
}
if (!function_exists('translate_log_description')) {
    function translate_log_description($description)
    {
        if (empty($description) || !is_string($description)) {
            return '';
        }
        if (strpos(trim($description), '{') !== 0) {
            return $description;
        }
        $data = json_decode($description, true);
        if (json_last_error() === JSON_ERROR_NONE && isset($data['key'])) {
            $text = trans($data['key']);
            if ($text === $data['key']) {
                $text = $data['key'];
            }
            if (isset($data['params']) && is_array($data['params'])) {
                foreach ($data['params'] as $param => $value) {
                    $text = str_replace(':' . $param, $value, $text);
                }
            }
            return $text;
        }
        return $description;
    }
}

if (!function_exists('show_date')) {

    function show_date($date, $format = 'Y-m-d H:i')
    {
        if (!$date) return '-';

        $timestamp = strtotime($date);


        $isFarsi = ($_SESSION['language'] ?? 'fa_IR') === 'fa_IR';

        static $enableJalali = null;
        if ($enableJalali === null) {
            $enableJalali = \App\Models\Setting::get('enable_jalali_date', '0');
        }

        if ($isFarsi && $enableJalali == '1') {
            return jdate($format, $timestamp);
        }

        return date($format, $timestamp);
    }
}
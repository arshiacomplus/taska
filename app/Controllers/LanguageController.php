<?php
namespace App\Controllers;
use App\Core\Controller;
class LanguageController extends Controller
{
    public function change($lang)
    {
        $allowedLanguages = ['fa_IR', 'en_US'];
        if (in_array($lang, $allowedLanguages)) {
            $_SESSION['language'] = $lang;
            setcookie('language', $lang, time() + (86400 * 30), "/");
        }
        $referer = $_SERVER['HTTP_REFERER'] ?? '/admin/dashboard';
        header("Location: $referer");
        exit();
    }
}
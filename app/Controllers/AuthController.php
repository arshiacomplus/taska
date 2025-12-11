<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{

    public function showLoginForm()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: /admin/dashboard');
            exit();
        }

        $this->view('auth.login');
    }


    public function login()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = User::where('email', $email);

        if ($user && password_verify($password, $user->password)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['username'] = $user->username;
            $_SESSION['user_role'] = $user->role;

            if (isset($_POST['remember'])) {

                setcookie('remember_me', $user->id, time() + (86400 * 30), "/");
            }

            header('Location: /admin/dashboard');
            exit();
        } else {
            $_SESSION['flash_error'] = 'ایمیل یا رمز عبور اشتباه است.';
            header('Location: /login');
            exit();
        }
    }


    public function logout()
    {
        session_destroy();

        if (isset($_COOKIE['remember_me'])) {
            setcookie('remember_me', '', time() - 3600, "/");
            unset($_COOKIE['remember_me']);
        }

        header('Location: /login');
        exit();
    }
}
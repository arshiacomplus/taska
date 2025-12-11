<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\User;
class HomeController extends Controller
{
    public function index()
    {
        $user = User::find(1);
        $message = $user ? "کاربر با موفقیت از طریق مدل User پیدا شد!" : "کاربر پیدا نشد.";
        $data = [
            'pageTitle' => 'صفحه اصلی تسکا',
            'connectionMessage' => $message,
            'user' => $user
        ];
        $this->view('home.index', $data);
    }
}
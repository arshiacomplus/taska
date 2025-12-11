<?php
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Models\User;
use App\Services\LoggerService;

class UserController extends Controller
{
    public function index()
    {
        if (isset($_GET['perPage'])) {
            $_SESSION['user_per_page'] = (int) $_GET['perPage'];
        }
        $perPage = $_SESSION['user_per_page'] ?? 10;
        $currentPage = $_GET['page'] ?? 1;
        $search = [
            'column' => $_GET['search_column'] ?? null,
            'query' => $_GET['search_query'] ?? null,
        ];
        $pagination = User::paginate($currentPage, $perPage, $search);
        $data = [
            'pagination' => $pagination,
            'perPageOptions' => [5, 10, 25, 50, 100],
            'search' => $search
        ];
        $this->view('admin.users.index', $data);
    }
    public function create()
    {
        $this->view('admin.users.create');
    }

    public function store()
    {
        $errors = [];
        $old_input = $_POST;
        if (empty($_POST['username'])) {
            $errors['username'] = trans('username_required');
        }
        if (empty($_POST['email'])) {
            $errors['email'] = trans('email_required');
        } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = trans('email_invalid');
        }
        if (empty($_POST['password'])) {
            $errors['password'] = trans('password_required');
        }
        if (!empty($errors)) {
            $_SESSION['flash_errors'] = $errors;
            $_SESSION['old_input'] = $old_input;
            header('Location: /admin/users/create');
            exit();
        }
        $data = [
            'username' => $_POST['username'],
            'email' => $_POST['email'],
            'password' => password_hash($_POST['password'], PASSWORD_BCRYPT),
            'role' => $_POST['role']
        ];
        $newUserId = User::create($data);
        if ($newUserId > 0) {
            $_SESSION['flash_message'] = trans('user_created_successfully', ['username' => $data['username']]);
            LoggerService::log('user_created', 'log_desc_user_created', ['username' => $data['username'], 'id' => $newUserId]);
        } else {
            $_SESSION['flash_error'] = trans('error_creating_user');
        }
        header('Location: /admin/users');
        exit();
    }
    public function edit($id)
    {
        $user = User::find($id);
        if (!$user) {
            die('User not found.');
        }
        $data = [
            'user' => $user
        ];
        $this->view('admin.users.edit', $data);
    }

    public function update($id)
    {
        $data = [
            'username' => $_POST['username'],
            'email' => $_POST['email'],
            'role' => $_POST['role']
        ];
        if (!empty($_POST['password'])) {
            $data['password'] = password_hash($_POST['password'], PASSWORD_BCRYPT);
        }
        User::update($id, $data);
        LoggerService::log('user_updated', 'log_desc_user_updated', ['username' => $data['username'], 'id' => $id]);
        $_SESSION['flash_message'] = trans('user_updated_successfully', ['username' => $data['username']]);
        header('Location: /admin/users');
        exit();
    }
    public function destroy($id)
    {
        $user = User::find($id);
        if ($user) {
            $username = $user->username;
            User::delete($id);
            LoggerService::log('user_deleted', 'log_desc_user_deleted', ['username' => $username, 'id' => $id]);
            $_SESSION['flash_message'] = trans('user_deleted_successfully');
        } else {
            $_SESSION['flash_error'] = trans('user_not_found');
        }
        header('Location: /admin/users');
        exit();
    }
    public function ajaxSearch()
    {
        ob_start();
        $perPage = $_SESSION['user_per_page'] ?? 10;
        $currentPage = $_GET['page'] ?? 1;
        $search = [
            'column' => $_GET['search_column'] ?? null,
            'query' => $_GET['search_query'] ?? null,
        ];
        $pagination = User::paginate($currentPage, $perPage, $search);
        ob_end_clean();
        $response = [
            'table' => $this->view('admin.users._table', ['pagination' => $pagination], true),
            'pagination' => $this->view('admin.users._pagination', ['pagination' => $pagination], true),
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }
}

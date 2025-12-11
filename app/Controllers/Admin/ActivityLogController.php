<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        if (isset($_GET['perPage'])) {
            $_SESSION['activity_log_per_page'] = (int) $_GET['perPage'];
        }
        $perPage = $_SESSION['activity_log_per_page'] ?? 15;
        $currentPage = $_GET['page'] ?? 1;

        $search = [
            'column' => $_GET['search_column'] ?? 'description',
            'query'  => $_GET['search_query'] ?? null,
        ];

        $customCondition = "board_id IS NULL";

        $pagination = ActivityLog::paginate($currentPage, $perPage, $search, 'created_at DESC', $customCondition);

        $data = [
            'pagination' => $pagination,
            'perPageOptions' => [10, 15, 25, 50, 100],
            'search' => $search,
        ];

        $this->view('admin.logs.index', $data);
    }

    public function destroy($id)
    {
        ActivityLog::delete($id);
        $_SESSION['flash_message'] = trans('log_deleted_successfully');

        header('Location: /admin/logs');
        exit();
    }

    public function clearAll()
    {
        global $link;

        $link->exec("TRUNCATE TABLE taska_activity_logs");

        $_SESSION['flash_message'] = trans('all_logs_cleared_success');

        header('Location: /admin/logs');
        exit();
    }
}
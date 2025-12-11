<?php
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Models\Board;
use App\Models\TaskList;
use App\Services\LoggerService;

class BoardController extends Controller
{
    public function index()
    {
        if (isset($_GET['perPage'])) {
            $_SESSION['boards_per_page'] = (int) $_GET['perPage'];
        }
        $perPage = $_SESSION['boards_per_page'] ?? 10;
        $currentPage = $_GET['page'] ?? 1;
        $search = [
            'column' => $_GET['search_column'] ?? 'name',
            'query'  => $_GET['search_query'] ?? null,
        ];

        $extraWhere = null;
        if (!is_admin()) {
            $userId = $_SESSION['user_id'];
            $extraWhere = "(user_id = $userId OR user_id = 1)";
        }

        $pagination = Board::paginate($currentPage, $perPage, $search, null, $extraWhere);

        $data = [
            'pagination'     => $pagination,
            'perPageOptions' => [5, 10, 25, 50],
            'search'         => $search,
            'boards'         => $pagination->data
        ];

        $this->view('admin.boards.index', $data);
    }

    public function create()
    {
        $this->view('admin.boards.create');
    }

    public function store()
    {
        $data = [
            'name' => $_POST['name'],
            'description' => $_POST['description'],
            'user_id' => $_SESSION['user_id']
        ];

        if (empty($data['name'])) {
            die(trans('project_name_required'));
        }

        $newBoardId = Board::create($data);
        if ($newBoardId > 0) {
            $_SESSION['flash_message'] = trans('project_created_successfully', ['name' => $data['name']]);
            LoggerService::log('board_created', 'log_desc_board_created', ['name' => $data['name'], 'id' => $newBoardId]);
        } else {
            $_SESSION['flash_error'] = trans('error_creating_project');
        }
        header('Location: /admin/projects');
        exit();
    }

    public function edit($id)
    {
        $board = $this->findBoardSecure($id);

        $data = [ 'board' => $board ];
        $this->view('admin.boards.edit', $data);
    }

    public function update($id)
    {
        $board = $this->findBoardSecure($id);

        $data = [
            'name' => $_POST['name'],
            'description' => $_POST['description']
        ];
        if (empty($data['name'])) {
            die(trans('project_name_required'));
        }

        Board::update($id, $data);
        LoggerService::log('board_updated', 'log_desc_board_updated', ['name' => $data['name'], 'id' => $id]);
        $_SESSION['flash_message'] = trans('project_updated_successfully', ['name' => $data['name']]);
        header('Location: /admin/projects');
        exit();
    }

    public function destroy($id)
    {
        $board = $this->findBoardSecure($id);
        $boardName = $board->name;
        Board::delete($id);

        LoggerService::log('board_deleted', 'log_desc_board_deleted', ['name' => $boardName, 'id' => $id]);
        $_SESSION['flash_message'] = trans('project_deleted_successfully');

        header('Location: /admin/projects');
        exit();
    }

    public function show($id)
    {
        $board = $this->findBoardSecure($id);
        $lists = TaskList::where('board_id', $id, true);
        $data = [
            'board' => $board,
            'lists' => $lists
        ];
        $this->view('admin.boards.show', $data);
    }

    private function findBoardSecure($id)
    {
        $board = Board::find($id);

        if (!$board) {
            header('Location: /admin/projects');
            exit();
        }
        if (!is_admin()) {
            if ($board->user_id != $_SESSION['user_id'] && $board->user_id != 1) {
                $_SESSION['flash_error'] = trans('no_access_permission');
                header('Location: /admin/projects');
                exit();
            }
        }

        return $board;
    }
}
<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\TaskList;
use App\Models\Card;
use App\Services\LoggerService;

class ListController extends Controller
{
    public function store()
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['name']) || empty($data['board_id'])) {
            echo json_encode(['success' => false, 'message' => 'نام لیست الزامی است']);
            exit;
        }

        $listId = TaskList::create([
            'board_id' => $data['board_id'],
            'name' => $data['name'],
            'position' => 9999
        ]);

        if ($listId) {
            LoggerService::log(
                'list_created',
                'log_list_created',
                ['name' => $data['name']],
                $data['board_id']
            );

            echo json_encode(['success' => true, 'id' => $listId]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطا در ذخیره سازی']);
        }
        exit;
    }

    public function update($id)
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['name'])) {
            echo json_encode(['success' => false]);
            exit;
        }

        $boardId = $this->getBoardIdByListId($id);

        $result = TaskList::update($id, ['name' => $data['name']]);

        if ($result && $boardId) {
            LoggerService::log(
                'list_updated',
                'log_list_updated',
                ['name' => $data['name']],
                $boardId
            );
        }
        echo json_encode(['success' => $result]);
        exit;
    }

    public function destroy($id)
    {
        header('Content-Type: application/json');

        $list = TaskList::find($id);
        $boardId = $list ? $list->board_id : null;
        $listName = $list ? $list->name : 'ناشناس';

        $result = TaskList::delete($id);

        if ($result && $boardId) {
            LoggerService::log(
                'list_deleted',
                'log_list_deleted',
                ['name' => $listName],
                $boardId
            );
        }

        echo json_encode(['success' => $result]);
        exit;
    }

    public function reorder()
    {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['order']) || !is_array($input['order'])) {
            echo json_encode(['success' => false]);
            exit;
        }

        $order = $input['order'];

        $boardId = null;
        if (!empty($order)) {
            $boardId = $this->getBoardIdByListId($order[0]);
        }

        foreach ($order as $position => $listId) {
            TaskList::update($listId, ['position' => $position + 1]);
        }

        if ($boardId) {
            LoggerService::log(
                'list_reordered',
                'log_list_reordered',
                [],
                $boardId
            );
        }
        echo json_encode(['success' => true]);
        exit;
    }

    private function getBoardIdByListId($listId) {
        global $link;
        if (!$listId) return null;

        $stmt = $link->prepare("SELECT board_id FROM taska_lists WHERE id = :id");
        $stmt->execute(['id' => $listId]);
        $res = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $res ? $res['board_id'] : null;
    }
}
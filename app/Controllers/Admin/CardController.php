<?php
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Models\Card;
use App\Services\LoggerService;
class CardController extends Controller
{
    public function store()
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        if (empty($data['title']) || empty($data['list_id'])) {
            echo json_encode(['success' => false, 'message' => 'عنوان و شناسه لیست الزامی است.']);
            exit;
        }
        $boardId = $data['board_id'] ?? $this->getBoardIdByListId($data['list_id']);
        $cardId = Card::create([
            'list_id' => $data['list_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'position' => 9999
        ]);
        if ($cardId) {
            LoggerService::log(
                'card_created',
                'log_card_created',
                ['title' => $data['title']],
                $boardId
            );
            echo json_encode(['success' => true, 'id' => $cardId]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطا در دیتابیس']);
        }
        exit;
    }
    public function update($id)
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        if (empty($data['title'])) {
            echo json_encode(['success' => false]);
            exit;
        }
        $updateFields = ['title' => $data['title']];
        if (isset($data['description'])) {
            $updateFields['description'] = $data['description'];
        }
        $boardId = $this->getBoardIdByCardId($id);
        $result = Card::update($id, $updateFields);
        if ($result && $boardId) {
            LoggerService::log(
                'card_updated',
                'log_card_updated',
                ['title' => $data['title']],
                $boardId
            );
        }
        echo json_encode(['success' => $result]);
        exit;
    }
    public function destroy($id)
    {
        header('Content-Type: application/json');

        $card = \App\Models\Card::find($id);

        if (!$card) {
            echo json_encode(['success' => false, 'message' => 'کارت یافت نشد']);
            exit;
        }

        $boardId = $this->getBoardIdByListId($card->list_id);

        $result = \App\Models\Card::delete($id);

        if ($result) {
            if ($boardId) {
                \App\Services\LoggerService::log(
                    'card_deleted',
                    'log_card_deleted', // تغییر یافت
                    ['title' => $card->title],
                    $boardId
                );
            }
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
        exit;
    }
    public function updateCardOrder()
    {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        if (!isset($input['list_id']) || !isset($input['cards']) || !is_array($input['cards'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid data']);
            exit;
        }
        $listId = $input['list_id'];
        $orderedCardIds = $input['cards'];
        if(!empty($orderedCardIds)) {
            $boardId = $this->getBoardIdByListId($listId);
            if($boardId) {
                LoggerService::log(
                    'card_moved',
                    'log_card_reordered',
                    [],
                    $boardId
                );
            }
        }
        foreach ($orderedCardIds as $position => $cardId) {
            \App\Models\Card::update($cardId, [
                'list_id' => $listId,
                'position' => $position + 1
            ]);
        }
        echo json_encode(['success' => true]);
        exit;
    }
    private function getBoardIdByListId($listId) {
        global $link;
        $stmt = $link->prepare("SELECT board_id FROM taska_lists WHERE id = :id");
        $stmt->execute(['id' => $listId]);
        $res = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $res ? $res['board_id'] : null;
    }
    private function getBoardIdByCardId($cardId) {
        global $link;
        $stmt = $link->prepare("
            SELECT l.board_id
            FROM taska_cards c
            JOIN taska_lists l ON c.list_id = l.id
            WHERE c.id = :id
        ");
        $stmt->execute(['id' => $cardId]);
        $res = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $res ? $res['board_id'] : null;
    }
}
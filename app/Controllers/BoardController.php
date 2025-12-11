<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Board;
use App\Models\TaskList;
use App\Models\Card;
class BoardController extends Controller
{
    public function show($id)
    {
        $board = Board::find($id);
        if (!$board) {
            header('Location: /admin/projects');
            exit();
        }
        $lists = TaskList::getByBoardId($id);
        foreach ($lists as $list) {
            $list->cards = Card::getByListId($list->id);
        }
        $data = [
            'board' => $board,
            'lists' => $lists,
            'pageTitle' => $board->name
        ];
        $this->view('boards.show', $data);
    }
}
<?php
namespace App\Models;
use App\Core\Model;
class TaskList extends Model
{
    protected static $table = 'lists';
    public static function getByBoardId($boardId)
    {
        $params = [
            'table' => static::$table,
            'where' => 'board_id = :board_id',
            'whereArray' => ['board_id' => $boardId],
            'order' => 'position ASC'
        ];
        $results = \DB::select($params);
        return array_map(function($row) {
            return (object) $row;
        }, $results);
    }
}
<?php
namespace App\Models;
use App\Core\Model;
class Card extends Model
{
    protected static $table = 'cards';
    public static function getByListId($listId)
    {
        $params = [
            'table' => static::$table,
            'where' => 'list_id = :list_id',
            'whereArray' => ['list_id' => $listId],
            'order' => 'position ASC'
        ];
        $results = \DB::select($params);
        return array_map(function($row) {
            return (object) $row;
        }, $results);
    }
}
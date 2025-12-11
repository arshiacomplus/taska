<?php
namespace App\Core;
class Model
{
    protected static $table;
    protected static $primaryKey = 'id';
    public static function find($id)
    {
        global $link;
        $params = [
            'table' => static::$table,
            'where' => static::$primaryKey . ' = :id',
            'whereArray' => ['id' => $id]
        ];
        $result = \DB::select($params);
        if (!empty($result)) {
            return (object) $result[0];
        }
        return null;
    }
    public static function all()
    {
        global $link;
        $params = [
            'table' => static::$table
        ];
        $results = \DB::select($params);
        return array_map(function($row) {
            return (object) $row;
        }, $results);
    }
    public static function create(array $data)
    {
        global $link;
        $params = [
            'table' => static::$table,
            'fields' => $data
        ];
        return \DB::insert($params);
    }
    public static function update($id, array $data)
    {
        global $link;
        $updateData = $data;
        $updateData[static::$primaryKey] = $id;
        $params = [
            'table' => static::$table,
            'fields' => $updateData,
            'where' => static::$primaryKey . ' = :' . static::$primaryKey
        ];
        return \DB::update($params);
    }
    public static function delete($id)
    {
        global $link;
        $params = [
            'table' => static::$table,
            'column' => static::$primaryKey,
            'ids' => [$id]
        ];
        return \DB::delete($params) > 0;
    }
    public static function paginate($page = 1, $perPage = 5, $search = [], $orderBy = null, $extraWhere = null)
    {
        global $link;

        $clauses = [];
        $whereArray = [];

        if (!empty($search['query']) && !empty($search['column'])) {
            $clauses[] = $search['column'] . " LIKE :query";
            $whereArray['query'] = '%' . $search['query'] . '%';
        }

        if (!empty($extraWhere)) {
            $clauses[] = "($extraWhere)";
        }

        $whereSQL = "";
        if (!empty($clauses)) {
            $whereSQL = "WHERE " . implode(' AND ', $clauses);
        }

        $totalQuery = $link->prepare("SELECT COUNT(*) as total FROM " . _PREFIX . static::$table . " " . $whereSQL);
        $totalQuery->execute($whereArray);
        $totalRecords = $totalQuery->fetch(\PDO::FETCH_ASSOC)['total'];

        $totalPages = ceil($totalRecords / $perPage);
        $offset = ($page - 1) * $perPage;

        $orderClause = $orderBy ?? static::$primaryKey . ' DESC';

        $params = [
            'table' => static::$table,
            'where' => ltrim($whereSQL, "WHERE "),

            'where' => implode(' AND ', $clauses),
            'whereArray' => $whereArray,
            'limit' => "LIMIT $perPage OFFSET $offset",
            'order' => $orderClause
        ];

        $data = \DB::select($params);

        return (object) [
            'data' => array_map(fn($row) => (object) $row, $data),
            'currentPage' => (int) $page,
            'totalPages' => (int) $totalPages,
            'perPage' => (int) $perPage,
            'totalRecords' => (int) $totalRecords
        ];
    }
    public static function where($column, $value, $findAll = false)
    {
        global $link;
        $params = [
            'table' => static::$table,
            'where' => "$column = :value",
            'whereArray' => ['value' => $value]
        ];
        $result = \DB::select($params);
        if ($findAll) {
            return array_map(fn($row) => (object) $row, $result);
        }
        if (!empty($result)) {
            return (object) $result[0];
        }
        return null;
    }
}
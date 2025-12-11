<?php
// app/Services/LoggerService.php
namespace App\Services;

class LoggerService
{
    /**
     * @param string $action The action key (e.g., 'user_created')
     * @param string|null $descriptionKey The language key for the description.
     * @param array $params The parameters to be stored for translation.
     */
    public static function log($action, $descriptionKey = null, $params = [], $boardId = null)
    {
        global $link;

        $descriptionPayload = json_encode([
            'key' => $descriptionKey,
            'params' => $params
        ], JSON_UNESCAPED_UNICODE);

        $data = [
            'action' => $action,
            'description' => $descriptionPayload,
            'user_id' => $_SESSION['user_id'] ?? null,
            'username' => $_SESSION['username'] ?? 'سیستم',
            'created_at' => date('Y-m-d H:i:s')
        ];

        if($boardId) {
            $data['board_id'] = $boardId;
        }

        $queryParams = [
            'table' => 'activity_logs',
            'fields' => $data
        ];

        \DB::insert($queryParams);
    }

}
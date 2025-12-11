<?php
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Models\ActivityLog;
use App\Services\LoggerService;
class BoardLogController extends Controller
{
    public function index($boardId)
    {
        error_reporting(0);
        ini_set('display_errors', 0);
        header('Content-Type: application/json');
        global $link;
        $query = "SELECT * FROM taska_activity_logs WHERE board_id = :board_id ORDER BY created_at DESC LIMIT 50";
        $stmt = $link->prepare($query);
        $stmt->execute(['board_id' => $boardId]);
        $logs = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $formattedLogs = [];
        foreach ($logs as $log) {
            $formattedLogs[] = [
                'user' => $log['username'],
                'text' => translate_log_description($log['description']),
                'time' => time_elapsed_string($log['created_at']),
                'icon' => $this->getActionIcon($log['action'])
            ];
        }
        echo json_encode(['success' => true, 'logs' => $formattedLogs]);
        exit;
    }
    public function clear($boardId)
    {
        header('Content-Type: application/json');
        global $link;
        $stmt = $link->prepare("DELETE FROM taska_activity_logs WHERE board_id = :board_id");
        $stmt->execute(['board_id' => $boardId]);
        LoggerService::log('history_cleared', 'log_history_cleared', [], $boardId);
        echo json_encode(['success' => true]);
        exit;
    }
    private function getActionIcon($action) {
        if (strpos($action, 'create') !== false) return 'bx-plus-circle text-success';
        if (strpos($action, 'delete') !== false) return 'bx-trash text-danger';
        if (strpos($action, 'update') !== false) return 'bx-pencil text-warning';
        if (strpos($action, 'move') !== false) return 'bx-move-horizontal text-info';
        return 'bx-info-circle';
    }
}
function time_elapsed_string($datetime, $full = false) {
    $now = new \DateTime;
    $ago = new \DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = [
        'y' => 'time_y',
        'm' => 'time_m',
        'w' => 'time_w',
        'd' => 'time_d',
        'h' => 'time_h',
        'i' => 'time_i',
        's' => 'time_s',
    ];

    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $unit = trans($v);

            if (($_SESSION['language'] ?? 'fa_IR') == 'en_US' && $diff->$k > 1) {
                $unit .= 's';
            }

            $v = $diff->$k . ' ' . $unit;
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);

    return $string ? implode(', ', $string) . ' ' . trans('time_ago') : trans('time_just_now');
}
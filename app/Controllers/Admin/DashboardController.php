<?php
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Models\User;
class DashboardController extends Controller
{
    public function index()
    {
        global $link;
        $userId = $_SESSION['user_id'];
        $isAdmin = is_admin();
        $userInfo = User::find($userId);
        $stats = [
            'total_users' => 0,
            'total_boards' => 0,
            'total_cards' => 0,
            'completed_cards' => 0,
        ];
        if ($isAdmin) {
            $stats['total_users'] = $this->getCount($link, 'users');
            $stats['total_boards'] = $this->getCount($link, 'boards');
            $stats['total_cards'] = $this->getCount($link, 'cards');
        } else {
            $stats['total_users'] = 1;
            $stats['total_boards'] = $this->getCount($link, 'boards', "user_id = $userId");
            $cardQuery = "SELECT COUNT(c.id) as total
                          FROM taska_cards c
                          JOIN taska_lists l ON c.list_id = l.id
                          JOIN taska_boards b ON l.board_id = b.id
                          WHERE b.user_id = :uid";
            $stmt = $link->prepare($cardQuery);
            $stmt->execute(['uid' => $userId]);
            $stats['total_cards'] = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
        }
        $chartData = $this->getWeeklyChartData($link, $isAdmin ? null : $userId);
        $data = [
            'user' => $userInfo,
            'stats' => $stats,
            'chartData' => json_encode([$chartData['series']]),
            'chartLabels' => json_encode($chartData['labels']),
            'isAdmin' => $isAdmin
        ];
        $this->view('admin.dashboard', $data);
    }
    private function getCount($link, $table, $where = null)
    {
        $sql = "SELECT COUNT(*) as total FROM taska_$table";
        if ($where) {
            $sql .= " WHERE $where";
        }
        $stmt = $link->query($sql);
        return $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
    }
    private function getWeeklyChartData($link, $userId = null)
    {
        $last7Days = [];
        $dataPoints = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $last7Days[$date] = 0;
        }
        $sql = "SELECT DATE(created_at) as date, COUNT(*) as count
                FROM taska_cards ";
        if ($userId) {
            $sql = "SELECT DATE(c.created_at) as date, COUNT(c.id) as count
                    FROM taska_cards c
                    JOIN taska_lists l ON c.list_id = l.id
                    JOIN taska_boards b ON l.board_id = b.id
                    WHERE b.user_id = :uid AND c.created_at >= DATE(NOW()) - INTERVAL 7 DAY
                    GROUP BY DATE(c.created_at)";
        } else {
            $sql .= "WHERE created_at >= DATE(NOW()) - INTERVAL 7 DAY
                     GROUP BY DATE(created_at)";
        }
        $stmt = $link->prepare($sql);
        if ($userId) {
            $stmt->execute(['uid' => $userId]);
        } else {
            $stmt->execute();
        }
        $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($results as $row) {
            if (isset($last7Days[$row['date']])) {
                $last7Days[$row['date']] = (int)$row['count'];
            }
        }
        $labels = [];
        $series = [];
        $dayNames = [
            'Sat' => 'saturday', 'Sun' => 'sunday', 'Mon' => 'monday',
            'Tue' => 'tuesday', 'Wed' => 'wednesday', 'Thu' => 'thursday', 'Fri' => 'friday'
        ];
        foreach ($last7Days as $date => $count) {
            $dayName = date('D', strtotime($date));
            $labels[] = trans($dayNames[$dayName]);
            $series[] = $count;
        }
        return [
            'labels' => $labels,
            'series' => [
                'name' => trans('weekly_activity_new_tasks'),
                'data' => $series
            ]
        ];
    }
}
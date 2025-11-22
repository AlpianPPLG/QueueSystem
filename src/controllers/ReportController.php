<?php
// src/controllers/ReportController.php
require_once __DIR__ . '/../../config/database.php';

class ReportController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getSummaryStats($start_date = null, $end_date = null) {
        $where = "WHERE 1=1";
        $params = [];
        if ($start_date) {
            $where .= " AND DATE(issue_time) >= ?";
            $params[] = $start_date;
        }
        if ($end_date) {
            $where .= " AND DATE(issue_time) <= ?";
            $params[] = $end_date;
        }

        // Total Tickets
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM queue_entries $where");
        $stmt->execute($params);
        $total = $stmt->fetch()['total'];

        // Avg Wait Time (Issue to Call)
        $stmt = $this->pdo->prepare("SELECT AVG(TIMESTAMPDIFF(MINUTE, issue_time, call_time)) as avg_wait FROM queue_entries $where AND call_time IS NOT NULL");
        $stmt->execute($params);
        $avg_wait = $stmt->fetch()['avg_wait'];

        // Avg Service Time (Call to Done)
        $stmt = $this->pdo->prepare("SELECT AVG(TIMESTAMPDIFF(MINUTE, service_start_time, service_end_time)) as avg_serve FROM queue_entries $where AND service_end_time IS NOT NULL");
        $stmt->execute($params);
        $avg_serve = $stmt->fetch()['avg_serve'];

        return [
            'total_tickets' => $total,
            'avg_wait_time' => round($avg_wait ?? 0, 1),
            'avg_service_time' => round($avg_serve ?? 0, 1)
        ];
    }

    public function getTicketsPerDay($days = 7) {
        $sql = "SELECT DATE(issue_time) as date, COUNT(*) as count 
                FROM queue_entries 
                WHERE issue_time >= DATE_SUB(NOW(), INTERVAL ? DAY)
                GROUP BY DATE(issue_time) 
                ORDER BY date ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$days]);
        return $stmt->fetchAll();
    }

    public function getTicketsPerCounter() {
        $sql = "SELECT c.name, COUNT(q.id) as count 
                FROM counters c
                LEFT JOIN queue_entries q ON c.id = q.counter_id
                GROUP BY c.id, c.name";
        return $this->pdo->query($sql)->fetchAll();
    }
}
?>

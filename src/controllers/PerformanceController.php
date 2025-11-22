<?php
// src/controllers/PerformanceController.php
require_once __DIR__ . '/../../config/database.php';

class PerformanceController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getOperatorStats($operator_id = null, $days = 7) {
        $where = "WHERE DATE(q.service_end_time) >= DATE_SUB(CURDATE(), INTERVAL ? DAY)";
        $params = [$days];
        
        if ($operator_id) {
            $where .= " AND cl.operator_id = ?";
            $params[] = $operator_id;
        }
        
        $sql = "SELECT 
                    u.id as operator_id,
                    u.full_name as operator_name,
                    COUNT(DISTINCT q.id) as tickets_served,
                    AVG(TIMESTAMPDIFF(MINUTE, q.service_start_time, q.service_end_time)) as avg_service_time,
                    SUM(TIMESTAMPDIFF(MINUTE, q.service_start_time, q.service_end_time)) as total_service_time,
                    AVG(f.rating) as avg_rating,
                    COUNT(DISTINCT f.id) as feedback_count
                FROM users u
                LEFT JOIN call_logs cl ON u.id = cl.operator_id AND cl.action_type = 'DONE'
                LEFT JOIN queue_entries q ON cl.queue_entry_id = q.id
                LEFT JOIN feedback f ON q.id = f.queue_entry_id
                $where
                GROUP BY u.id, u.full_name
                HAVING tickets_served > 0
                ORDER BY tickets_served DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getOperatorDailyPerformance($operator_id, $days = 30) {
        $sql = "SELECT 
                    DATE(q.service_end_time) as date,
                    COUNT(*) as tickets_served,
                    AVG(TIMESTAMPDIFF(MINUTE, q.service_start_time, q.service_end_time)) as avg_service_time
                FROM queue_entries q
                JOIN call_logs cl ON q.id = cl.queue_entry_id
                WHERE cl.operator_id = ? 
                AND cl.action_type = 'DONE'
                AND DATE(q.service_end_time) >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
                GROUP BY DATE(q.service_end_time)
                ORDER BY date ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$operator_id, $days]);
        return $stmt->fetchAll();
    }

    public function getLeaderboard($period = 'today') {
        $dateFilter = "DATE(q.service_end_time) = CURDATE()";
        
        if ($period === 'week') {
            $dateFilter = "YEARWEEK(q.service_end_time) = YEARWEEK(NOW())";
        } elseif ($period === 'month') {
            $dateFilter = "YEAR(q.service_end_time) = YEAR(NOW()) AND MONTH(q.service_end_time) = MONTH(NOW())";
        }
        
        $sql = "SELECT 
                    u.id,
                    u.full_name,
                    COUNT(DISTINCT q.id) as tickets_served,
                    AVG(TIMESTAMPDIFF(MINUTE, q.service_start_time, q.service_end_time)) as avg_service_time,
                    AVG(f.rating) as avg_rating,
                    COUNT(DISTINCT f.id) as feedback_count,
                    (COUNT(DISTINCT q.id) * 10 + 
                     (5 - COALESCE(AVG(TIMESTAMPDIFF(MINUTE, q.service_start_time, q.service_end_time)), 5)) * 5 +
                     COALESCE(AVG(f.rating), 0) * 20) as performance_score
                FROM users u
                LEFT JOIN call_logs cl ON u.id = cl.operator_id AND cl.action_type = 'DONE'
                LEFT JOIN queue_entries q ON cl.queue_entry_id = q.id AND $dateFilter
                LEFT JOIN feedback f ON q.id = f.queue_entry_id
                WHERE u.role = 'OPERATOR'
                GROUP BY u.id, u.full_name
                HAVING tickets_served > 0
                ORDER BY performance_score DESC
                LIMIT 10";
        
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getOperatorIdleTime($operator_id, $date = null) {
        if (!$date) $date = date('Y-m-d');
        
        // Get total work time (first call to last done)
        $sql = "SELECT 
                    MIN(cl.action_time) as first_action,
                    MAX(cl.action_time) as last_action
                FROM call_logs cl
                WHERE cl.operator_id = ? AND DATE(cl.action_time) = ?";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$operator_id, $date]);
        $times = $stmt->fetch();
        
        if (!$times['first_action']) return 0;
        
        $total_time = strtotime($times['last_action']) - strtotime($times['first_action']);
        
        // Get active service time
        $sql = "SELECT SUM(TIMESTAMPDIFF(SECOND, q.service_start_time, q.service_end_time)) as active_time
                FROM queue_entries q
                JOIN call_logs cl ON q.id = cl.queue_entry_id
                WHERE cl.operator_id = ? 
                AND DATE(q.service_end_time) = ?
                AND q.service_end_time IS NOT NULL";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$operator_id, $date]);
        $active = $stmt->fetch();
        
        $idle_seconds = $total_time - ($active['active_time'] ?? 0);
        return max(0, round($idle_seconds / 60)); // Convert to minutes
    }

    public function updateDailyLogs() {
        // Update performance logs for today
        $sql = "INSERT INTO operator_performance_logs 
                (operator_id, date, tickets_served, total_service_time, avg_service_time, avg_rating)
                SELECT 
                    cl.operator_id,
                    CURDATE(),
                    COUNT(DISTINCT q.id),
                    SUM(TIMESTAMPDIFF(MINUTE, q.service_start_time, q.service_end_time)),
                    AVG(TIMESTAMPDIFF(MINUTE, q.service_start_time, q.service_end_time)),
                    AVG(f.rating)
                FROM call_logs cl
                JOIN queue_entries q ON cl.queue_entry_id = q.id
                LEFT JOIN feedback f ON q.id = f.queue_entry_id
                WHERE cl.action_type = 'DONE'
                AND DATE(q.service_end_time) = CURDATE()
                GROUP BY cl.operator_id
                ON DUPLICATE KEY UPDATE
                    tickets_served = VALUES(tickets_served),
                    total_service_time = VALUES(total_service_time),
                    avg_service_time = VALUES(avg_service_time),
                    avg_rating = VALUES(avg_rating)";
        
        return $this->pdo->exec($sql);
    }
}
?>

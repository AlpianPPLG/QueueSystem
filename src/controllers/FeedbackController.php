<?php
// src/controllers/FeedbackController.php
require_once __DIR__ . '/../../config/database.php';

class FeedbackController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function submitFeedback($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO feedback (queue_entry_id, operator_id, counter_id, rating, wait_time_rating, service_rating, comments)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['queue_entry_id'],
            $data['operator_id'] ?? null,
            $data['counter_id'] ?? null,
            $data['rating'],
            $data['wait_time_rating'] ?? null,
            $data['service_rating'] ?? null,
            $data['comments'] ?? null
        ]);
        
        // Mark feedback as requested
        $stmt = $this->pdo->prepare("UPDATE queue_entries SET feedback_requested = 1 WHERE id = ?");
        $stmt->execute([$data['queue_entry_id']]);
        
        return true;
    }

    public function getFeedbackStats($operator_id = null, $counter_id = null, $days = 30) {
        $where = "WHERE f.created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)";
        $params = [$days];
        
        if ($operator_id) {
            $where .= " AND f.operator_id = ?";
            $params[] = $operator_id;
        }
        
        if ($counter_id) {
            $where .= " AND f.counter_id = ?";
            $params[] = $counter_id;
        }
        
        $sql = "SELECT 
                    COUNT(*) as total_feedback,
                    AVG(rating) as avg_rating,
                    AVG(wait_time_rating) as avg_wait_time,
                    AVG(service_rating) as avg_service,
                    SUM(CASE WHEN rating >= 4 THEN 1 ELSE 0 END) as positive_count,
                    SUM(CASE WHEN rating <= 2 THEN 1 ELSE 0 END) as negative_count
                FROM feedback f
                $where";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    public function getRecentFeedback($limit = 10, $operator_id = null) {
        $where = "";
        $params = [];
        
        if ($operator_id) {
            $where = "WHERE f.operator_id = ?";
            $params[] = $operator_id;
        }
        
        $sql = "SELECT f.*, 
                       q.queue_number_full,
                       u.full_name as operator_name,
                       c.name as counter_name
                FROM feedback f
                LEFT JOIN queue_entries q ON f.queue_entry_id = q.id
                LEFT JOIN users u ON f.operator_id = u.id
                LEFT JOIN counters c ON f.counter_id = c.id
                $where
                ORDER BY f.created_at DESC
                LIMIT ?";
        
        $params[] = $limit;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getNPSScore($days = 30) {
        $sql = "SELECT 
                    SUM(CASE WHEN rating >= 4 THEN 1 ELSE 0 END) as promoters,
                    SUM(CASE WHEN rating <= 2 THEN 1 ELSE 0 END) as detractors,
                    COUNT(*) as total
                FROM feedback
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$days]);
        $data = $stmt->fetch();
        
        if ($data['total'] == 0) return 0;
        
        $nps = (($data['promoters'] - $data['detractors']) / $data['total']) * 100;
        return round($nps, 1);
    }
}
?>

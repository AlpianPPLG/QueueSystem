<?php
// src/controllers/AdminController.php
require_once __DIR__ . '/../../config/database.php';

class AdminController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getStats() {
        $stats = [
            'total_tickets' => 0,
            'waiting' => 0,
            'serving' => 0,
            'done' => 0
        ];

        $stmt = $this->pdo->query("SELECT status, COUNT(*) as count FROM queue_entries GROUP BY status");
        $rows = $stmt->fetchAll();

        foreach ($rows as $row) {
            $stats['total_tickets'] += $row['count'];
            if ($row['status'] === 'WAITING') $stats['waiting'] += $row['count'];
            if ($row['status'] === 'SERVING' || $row['status'] === 'CALLED') $stats['serving'] += $row['count'];
            if ($row['status'] === 'DONE') $stats['done'] += $row['count'];
        }
        return $stats;
    }

    public function getCountersWithOperators() {
        $sql = "SELECT c.*, u.username as operator_name, u.id as operator_id 
                FROM counters c 
                LEFT JOIN operator_assignments oa ON c.id = oa.counter_id 
                LEFT JOIN users u ON oa.operator_id = u.id";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getUnassignedOperators() {
        $sql = "SELECT * FROM users 
                WHERE role = 'OPERATOR' 
                AND id NOT IN (SELECT operator_id FROM operator_assignments)";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function assignOperator($operator_id, $counter_id) {
        $stmt = $this->pdo->prepare("DELETE FROM operator_assignments WHERE operator_id = ?");
        $stmt->execute([$operator_id]);
        
        $stmt = $this->pdo->prepare("INSERT INTO operator_assignments (operator_id, counter_id) VALUES (?, ?)");
        $stmt->execute([$operator_id, $counter_id]);
        return true;
    }
    
    public function unassignOperator($operator_id) {
         $stmt = $this->pdo->prepare("DELETE FROM operator_assignments WHERE operator_id = ?");
         $stmt->execute([$operator_id]);
         return true;
    }

    // NEW: Get all active tickets for management
    public function getActiveTickets() {
        $sql = "SELECT q.*, c.name as counter_name, p.name as priority_name, p.color_code
                FROM queue_entries q
                JOIN counters c ON q.counter_id = c.id
                JOIN priorities p ON q.priority_id = p.id
                WHERE q.status IN ('WAITING', 'CALLED', 'SERVING', 'HOLD')
                ORDER BY q.issue_time ASC";
        return $this->pdo->query($sql)->fetchAll();
    }
}
?>

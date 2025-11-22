<?php
// src/controllers/QueueController.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../helpers.php';

class QueueController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function generateTicket($counter_id, $priority_id) {
        $stmt = $this->pdo->prepare("SELECT prefix, last_issued_number FROM counters WHERE id = ? FOR UPDATE");
        $stmt->execute([$counter_id]);
        $counter = $stmt->fetch();
        
        if (!$counter) throw new Exception("Counter not found");

        $new_seq = $counter['last_issued_number'] + 1;
        $queue_number = $counter['prefix'] . str_pad($new_seq, 3, '0', STR_PAD_LEFT);

        $stmt = $this->pdo->prepare("INSERT INTO queue_entries (counter_id, queue_number_full, number_sequence, priority_id, status) VALUES (?, ?, ?, ?, 'WAITING')");
        $stmt->execute([$counter_id, $queue_number, $new_seq, $priority_id]);
        $queue_id = $this->pdo->lastInsertId();

        $stmt = $this->pdo->prepare("UPDATE counters SET last_issued_number = ? WHERE id = ?");
        $stmt->execute([$new_seq, $counter_id]);

        triggerUpdate($this->pdo, 'NEW_TICKET');
        
        return [
            'id' => $queue_id,
            'number' => $queue_number
        ];
    }

    public function callNext($operator_id, $counter_id) {
        $sql = "SELECT q.*, p.name as priority_name 
                FROM queue_entries q
                JOIN priorities p ON q.priority_id = p.id
                WHERE q.counter_id = ? AND q.status = 'WAITING'
                ORDER BY p.level ASC, q.issue_time ASC
                LIMIT 1 FOR UPDATE";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$counter_id]);
        $next = $stmt->fetch();

        if (!$next) {
            return null;
        }

        $update = $this->pdo->prepare("UPDATE queue_entries SET status = 'CALLED', call_time = NOW(), service_start_time = NOW() WHERE id = ?");
        $update->execute([$next['id']]);

        $updateCounter = $this->pdo->prepare("UPDATE counters SET current_status = 'SERVING', last_called_number = ? WHERE id = ?");
        $updateCounter->execute([$next['number_sequence'], $counter_id]);

        $this->logAction($next['id'], $operator_id, 'CALL');

        triggerUpdate($this->pdo, 'CALL');

        return $next;
    }

    public function setStatus($queue_id, $status, $operator_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM queue_entries WHERE id = ?");
        $stmt->execute([$queue_id]);
        $entry = $stmt->fetch();

        if (!$entry) throw new Exception("Queue entry not found");

        $valid_statuses = ['HOLD', 'DONE', 'SKIPPED', 'SERVING'];
        if (!in_array($status, $valid_statuses)) throw new Exception("Invalid status");

        $sql = "UPDATE queue_entries SET status = ?";
        if ($status === 'DONE') {
            $sql .= ", service_end_time = NOW()";
        }
        $sql .= " WHERE id = ?";
        
        $update = $this->pdo->prepare($sql);
        $update->execute([$status, $queue_id]);

        if ($status === 'DONE' || $status === 'HOLD') {
            $updateCounter = $this->pdo->prepare("UPDATE counters SET current_status = 'IDLE' WHERE id = ?");
            $updateCounter->execute([$entry['counter_id']]);
        }

        $this->logAction($queue_id, $operator_id, $status === 'SERVING' ? 'RESUME' : $status);
        triggerUpdate($this->pdo, $status);

        return true;
    }

    public function transfer($queue_id, $new_counter_id, $operator_id) {
        // 1. Get current ticket info to log the 'from' counter
        $stmt = $this->pdo->prepare("SELECT counter_id FROM queue_entries WHERE id = ?");
        $stmt->execute([$queue_id]);
        $current = $stmt->fetch();

        // 2. Update Ticket: Change Counter ID, Set Status to WAITING (so it appears in new counter's list)
        $stmt = $this->pdo->prepare("UPDATE queue_entries SET counter_id = ?, status = 'WAITING' WHERE id = ?");
        $stmt->execute([$new_counter_id, $queue_id]);

        // 3. Set OLD counter to IDLE (since the ticket left it)
        if ($current) {
            $updateCounter = $this->pdo->prepare("UPDATE counters SET current_status = 'IDLE' WHERE id = ?");
            $updateCounter->execute([$current['counter_id']]);
        }
        
        // 4. Log Transfer
        // We can store the target counter ID in notes or a separate field if needed. 
        // For now, let's put it in notes.
        $targetCounterName = $this->getCounterName($new_counter_id);
        $note = "Transferred to $targetCounterName";
        
        $this->logAction($queue_id, $operator_id, 'TRANSFER', $note);
        triggerUpdate($this->pdo, 'TRANSFER');
        
        return $targetCounterName;
    }

    private function logAction($queue_id, $operator_id, $action, $notes = null) {
        $stmt = $this->pdo->prepare("INSERT INTO call_logs (queue_entry_id, operator_id, action_type, notes) VALUES (?, ?, ?, ?)");
        $stmt->execute([$queue_id, $operator_id, $action, $notes]);
    }

    public function getServingOrHold($operator_id) {
        $stmt = $this->pdo->prepare("SELECT counter_id FROM operator_assignments WHERE operator_id = ?");
        $stmt->execute([$operator_id]);
        $assignment = $stmt->fetch();
        
        if (!$assignment) return null;

        // We also want to know if this ticket was transferred FROM somewhere else or TO somewhere else?
        // Actually, if it's serving, it's here.
        
        // Fetch the ticket
        $stmt = $this->pdo->prepare("SELECT * FROM queue_entries WHERE counter_id = ? AND status IN ('CALLED', 'SERVING', 'HOLD') ORDER BY call_time DESC LIMIT 1");
        $stmt->execute([$assignment['counter_id']]);
        $ticket = $stmt->fetch();

        if ($ticket) {
            // Check if there is a transfer log for this ticket to see where it came from (optional, for history)
        }

        return $ticket;
    }

    private function getCounterName($id) {
        $stmt = $this->pdo->prepare("SELECT name FROM counters WHERE id = ?");
        $stmt->execute([$id]);
        $res = $stmt->fetch();
        return $res ? $res['name'] : 'Unknown';
    }
}
?>

<?php
// src/controllers/VirtualQueueController.php
require_once __DIR__ . '/../../config/database.php';

class VirtualQueueController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function generateVirtualTicket($data) {
        // Generate unique check-in code
        $checkin_code = $this->generateCheckinCode();
        
        // Calculate estimated arrival (default 30 minutes from now)
        $estimated_arrival = date('Y-m-d H:i:s', strtotime('+30 minutes'));
        if (isset($data['estimated_arrival'])) {
            $estimated_arrival = $data['estimated_arrival'];
        }
        
        // Get counter info for ticket number
        $stmt = $this->pdo->prepare("SELECT prefix, last_issued_number FROM counters WHERE id = ? FOR UPDATE");
        $stmt->execute([$data['counter_id']]);
        $counter = $stmt->fetch();
        
        if (!$counter) throw new Exception("Counter not found");
        
        $new_seq = $counter['last_issued_number'] + 1;
        $queue_number = $counter['prefix'] . str_pad($new_seq, 3, '0', STR_PAD_LEFT);
        
        // Insert virtual ticket
        $stmt = $this->pdo->prepare("
            INSERT INTO queue_entries (
                counter_id, priority_id, queue_number_full, number_sequence,
                is_virtual, customer_phone, customer_email, customer_name,
                checkin_code, estimated_arrival, status
            ) VALUES (?, ?, ?, ?, 1, ?, ?, ?, ?, ?, 'WAITING')
        ");
        
        $stmt->execute([
            $data['counter_id'],
            $data['priority_id'],
            $queue_number,
            $new_seq,
            $data['phone'] ?? null,
            $data['email'] ?? null,
            $data['name'] ?? null,
            $checkin_code,
            $estimated_arrival
        ]);
        
        $ticket_id = $this->pdo->lastInsertId();
        
        // Update counter
        $stmt = $this->pdo->prepare("UPDATE counters SET last_issued_number = ? WHERE id = ?");
        $stmt->execute([$new_seq, $data['counter_id']]);
        
        // Generate QR Code (simplified - just store the code)
        $qr_data = json_encode([
            'ticket_id' => $ticket_id,
            'code' => $checkin_code,
            'number' => $queue_number
        ]);
        
        $stmt = $this->pdo->prepare("UPDATE queue_entries SET qr_code_path = ? WHERE id = ?");
        $stmt->execute([$qr_data, $ticket_id]);
        
        // Queue notification
        $this->queueNotification($ticket_id, 'TICKET_CREATED', $data);
        
        return [
            'ticket_id' => $ticket_id,
            'queue_number' => $queue_number,
            'checkin_code' => $checkin_code,
            'estimated_arrival' => $estimated_arrival,
            'qr_data' => $qr_data
        ];
    }

    public function checkIn($checkin_code) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM queue_entries 
            WHERE checkin_code = ? AND is_virtual = 1 AND checked_in = 0
        ");
        $stmt->execute([$checkin_code]);
        $ticket = $stmt->fetch();
        
        if (!$ticket) {
            throw new Exception("Invalid check-in code or already checked in");
        }
        
        // Mark as checked in
        $stmt = $this->pdo->prepare("
            UPDATE queue_entries 
            SET checked_in = 1, checkin_time = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$ticket['id']]);
        
        return $ticket;
    }

    public function getTicketStatus($ticket_id) {
        $stmt = $this->pdo->prepare("
            SELECT q.*, c.name as counter_name, p.name as priority_name,
                   (SELECT COUNT(*) FROM queue_entries 
                    WHERE counter_id = q.counter_id 
                    AND status = 'WAITING' 
                    AND issue_time < q.issue_time) as position_in_queue
            FROM queue_entries q
            JOIN counters c ON q.counter_id = c.id
            JOIN priorities p ON q.priority_id = p.id
            WHERE q.id = ?
        ");
        $stmt->execute([$ticket_id]);
        return $stmt->fetch();
    }

    public function estimateWaitTime($counter_id) {
        // Get average service time for this counter
        $stmt = $this->pdo->prepare("
            SELECT AVG(TIMESTAMPDIFF(MINUTE, service_start_time, service_end_time)) as avg_time
            FROM queue_entries
            WHERE counter_id = ? AND service_end_time IS NOT NULL
            AND DATE(service_end_time) = CURDATE()
        ");
        $stmt->execute([$counter_id]);
        $result = $stmt->fetch();
        $avg_service_time = $result['avg_time'] ?? 5; // Default 5 minutes
        
        // Get current queue length
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as waiting
            FROM queue_entries
            WHERE counter_id = ? AND status = 'WAITING'
        ");
        $stmt->execute([$counter_id]);
        $waiting = $stmt->fetch()['waiting'];
        
        $estimated_minutes = $waiting * $avg_service_time;
        
        return [
            'waiting_count' => $waiting,
            'avg_service_time' => round($avg_service_time, 1),
            'estimated_wait_minutes' => round($estimated_minutes, 0)
        ];
    }

    private function generateCheckinCode() {
        return strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
    }

    private function queueNotification($ticket_id, $type, $data) {
        if (empty($data['email']) && empty($data['phone'])) return;
        
        $channels = [];
        if (!empty($data['email'])) $channels[] = ['EMAIL', $data['email']];
        if (!empty($data['phone'])) $channels[] = ['SMS', $data['phone']];
        
        foreach ($channels as list($channel, $recipient)) {
            $stmt = $this->pdo->prepare("
                INSERT INTO notification_queue (queue_entry_id, notification_type, channel, recipient, message)
                VALUES (?, ?, ?, ?, ?)
            ");
            $message = $this->getNotificationMessage($type, $data);
            $stmt->execute([$ticket_id, $type, $channel, $recipient, $message]);
        }
    }

    private function getNotificationMessage($type, $data) {
        switch ($type) {
            case 'TICKET_CREATED':
                return "Your ticket {$data['queue_number']} has been created. Check-in code: {$data['checkin_code']}";
            case 'TURN_SOON':
                return "Your turn is coming soon! Please proceed to the counter.";
            case 'NOW_SERVING':
                return "Now serving your ticket! Please proceed to the counter.";
            default:
                return "Queue update notification";
        }
    }

    public function autoCancelExpired() {
        // Cancel virtual tickets that haven't checked in 15 minutes after estimated arrival
        $stmt = $this->pdo->prepare("
            UPDATE queue_entries 
            SET status = 'CANCELLED', auto_cancelled = 1
            WHERE is_virtual = 1 
            AND checked_in = 0 
            AND estimated_arrival < DATE_SUB(NOW(), INTERVAL 15 MINUTE)
            AND status = 'WAITING'
        ");
        return $stmt->execute();
    }
}
?>

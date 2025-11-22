<?php
session_start();
require_once 'config/database.php';

// Simple customer auth check
$customer_logged_in = isset($_SESSION['customer_id']);
$customer = null;

if ($customer_logged_in) {
    $stmt = $pdo->prepare("SELECT * FROM customer_accounts WHERE id = ?");
    $stmt->execute([$_SESSION['customer_id']]);
    $customer = $stmt->fetch();
}

// Get customer's tickets
$my_tickets = [];
if ($customer_logged_in) {
    $stmt = $pdo->prepare("
        SELECT q.*, c.name as counter_name, p.name as priority_name,
               (SELECT COUNT(*) FROM queue_entries 
                WHERE counter_id = q.counter_id 
                AND status = 'WAITING' 
                AND issue_time < q.issue_time) as position_in_queue
        FROM queue_entries q
        JOIN counters c ON q.counter_id = c.id
        JOIN priorities p ON q.priority_id = p.id
        WHERE (q.customer_email = ? OR q.customer_phone = ?)
        AND DATE(q.issue_time) = CURDATE()
        ORDER BY q.issue_time DESC
    ");
    $stmt->execute([$customer['email'], $customer['phone']]);
    $my_tickets = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Portal - Q-Lite Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="public/css/dashboard.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .portal-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .portal-header {
            text-align: center;
            color: white;
            margin-bottom: 3rem;
        }

        .portal-header h1 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 0.5rem;
            color: white;
        }

        .portal-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .ticket-card-large {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f7fafc;
        }

        .ticket-number-large {
            font-size: 3rem;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .status-badge-large {
            padding: 0.5rem 1rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.875rem;
        }

        .status-waiting { background: #FEF3C7; color: #92400E; }
        .status-serving { background: #D1FAE5; color: #065F46; }
        .status-done { background: #DBEAFE; color: #1E40AF; }

        .ticket-info {
            margin: 1.5rem 0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f7fafc;
        }

        .info-label {
            color: #718096;
            font-weight: 500;
        }

        .info-value {
            color: #1a202c;
            font-weight: 700;
        }

        .position-indicator {
            text-align: center;
            padding: 2rem;
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            border-radius: 16px;
            margin: 1.5rem 0;
        }

        .position-number {
            font-size: 4rem;
            font-weight: 900;
            color: #667eea;
        }

        .position-label {
            color: #718096;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .btn-track {
            flex: 1;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 24px;
        }

        .empty-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }
    </style>
</head>
<body>
    <div class="portal-container">
        <div class="portal-header">
            <h1>🎫 Customer Portal</h1>
            <p style="font-size: 1.25rem; opacity: 0.9;">Track your queue status in real-time</p>
        </div>

        <?php if (!$customer_logged_in): ?>
            <div class="empty-state">
                <div class="empty-icon">🔐</div>
                <h2>Welcome to Q-Lite Pro</h2>
                <p style="color: #718096; margin: 1rem 0 2rem;">Please enter your ticket code or email to track your queue</p>
                
                <form method="GET" action="track.php" style="max-width: 400px; margin: 0 auto;">
                    <input type="text" name="code" placeholder="Enter your ticket code" 
                           style="width: 100%; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 12px; margin-bottom: 1rem;">
                    <button type="submit" class="btn-track">Track My Ticket</button>
                </form>
                
                <div style="margin-top: 2rem;">
                    <a href="virtual_ticket.php" style="color: #667eea; font-weight: 600;">Get Virtual Ticket →</a>
                </div>
            </div>
        <?php else: ?>
            <?php if (empty($my_tickets)): ?>
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h2>No Active Tickets</h2>
                    <p style="color: #718096; margin: 1rem 0 2rem;">You don't have any tickets today</p>
                    <a href="virtual_ticket.php" class="btn-track" style="display: inline-block; text-decoration: none;">Get Virtual Ticket</a>
                </div>
            <?php else: ?>
                <div class="portal-grid">
                    <?php foreach ($my_tickets as $ticket): ?>
                        <div class="ticket-card-large">
                            <div class="ticket-header">
                                <div class="ticket-number-large"><?= htmlspecialchars($ticket['queue_number_full']) ?></div>
                                <div class="status-badge-large status-<?= strtolower($ticket['status']) ?>">
                                    <?= $ticket['status'] ?>
                                </div>
                            </div>

                            <div class="ticket-info">
                                <div class="info-row">
                                    <span class="info-label">Counter</span>
                                    <span class="info-value"><?= htmlspecialchars($ticket['counter_name']) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Priority</span>
                                    <span class="info-value"><?= htmlspecialchars($ticket['priority_name']) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Issued</span>
                                    <span class="info-value"><?= date('H:i', strtotime($ticket['issue_time'])) ?></span>
                                </div>
                                <?php if ($ticket['is_virtual'] && !$ticket['checked_in']): ?>
                                <div class="info-row">
                                    <span class="info-label">Check-in Code</span>
                                    <span class="info-value" style="font-family: monospace; font-size: 1.25rem;"><?= $ticket['checkin_code'] ?></span>
                                </div>
                                <?php endif; ?>
                            </div>

                            <?php if ($ticket['status'] === 'WAITING'): ?>
                                <div class="position-indicator">
                                    <div class="position-number"><?= $ticket['position_in_queue'] + 1 ?></div>
                                    <div class="position-label">People ahead of you</div>
                                </div>
                            <?php endif; ?>

                            <div class="action-buttons">
                                <?php if ($ticket['is_virtual'] && !$ticket['checked_in']): ?>
                                    <button onclick="checkIn('<?= $ticket['checkin_code'] ?>')" class="btn-track">Check In Now</button>
                                <?php endif; ?>
                                <?php if ($ticket['status'] === 'DONE'): ?>
                                    <a href="feedback.php?ticket=<?= $ticket['id'] ?>" class="btn-track" style="text-decoration: none;">Leave Feedback</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="index.php" style="color: white; font-weight: 600; text-decoration: none;">← Back to Home</a>
        </div>
    </div>

    <script>
        async function checkIn(code) {
            if (!confirm('Check in now?')) return;
            
            try {
                const res = await fetch('api/virtual_queue_action.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'checkin', code: code })
                });
                
                const data = await res.json();
                if (data.success) {
                    alert('✓ Checked in successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (e) {
                alert('Error checking in');
            }
        }

        // Auto-refresh every 30 seconds
        setTimeout(() => location.reload(), 30000);
    </script>
</body>
</html>

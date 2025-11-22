<?php
session_start();

// Get ticket ID from URL
$ticket_id = $_GET['ticket'] ?? null;

if (!$ticket_id) {
    die("Invalid ticket ID");
}

require_once 'config/database.php';

// Get ticket details
$stmt = $pdo->prepare("
    SELECT q.*, c.name as counter_name, u.full_name as operator_name, u.id as operator_id
    FROM queue_entries q
    LEFT JOIN counters c ON q.counter_id = c.id
    LEFT JOIN operator_assignments oa ON c.id = oa.counter_id
    LEFT JOIN users u ON oa.operator_id = u.id
    WHERE q.id = ? AND q.status = 'DONE'
");
$stmt->execute([$ticket_id]);
$ticket = $stmt->fetch();

if (!$ticket) {
    die("Ticket not found or not completed");
}

// Check if feedback already submitted
$stmt = $pdo->prepare("SELECT id FROM feedback WHERE queue_entry_id = ?");
$stmt->execute([$ticket_id]);
$existing_feedback = $stmt->fetch();

$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$existing_feedback) {
    require_once 'src/controllers/FeedbackController.php';
    $feedbackCtrl = new FeedbackController($pdo);
    
    $feedbackCtrl->submitFeedback([
        'queue_entry_id' => $ticket_id,
        'operator_id' => $ticket['operator_id'],
        'counter_id' => $ticket['counter_id'],
        'rating' => $_POST['rating'],
        'wait_time_rating' => $_POST['wait_time_rating'],
        'service_rating' => $_POST['service_rating'],
        'comments' => $_POST['comments']
    ]);
    
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Q-Lite Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .feedback-container {
            max-width: 600px;
            width: 100%;
            background: white;
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: slideUp 0.6s ease-out;
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: 2rem;
            color: #1a202c;
            margin-bottom: 0.5rem;
        }

        .ticket-info {
            background: #f7fafc;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            text-align: center;
        }

        .ticket-number {
            font-size: 2rem;
            font-weight: 800;
            color: #667eea;
        }

        .rating-group {
            margin-bottom: 2rem;
        }

        .rating-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 1rem;
            display: block;
        }

        .stars {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        .star {
            font-size: 2.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            color: #e2e8f0;
        }

        .star:hover,
        .star.active {
            color: #fbbf24;
            transform: scale(1.2);
        }

        textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            resize: vertical;
            min-height: 100px;
        }

        textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn-submit {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .success-message {
            text-align: center;
            padding: 2rem;
        }

        .success-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="feedback-container">
        <?php if ($success || $existing_feedback): ?>
            <div class="success-message">
                <div class="success-icon">✓</div>
                <h1>Thank You!</h1>
                <p style="color: #718096; margin-top: 1rem;">Your feedback has been submitted successfully.</p>
                <a href="index.php" style="display: inline-block; margin-top: 2rem; color: #667eea; text-decoration: none; font-weight: 600;">← Back to Home</a>
            </div>
        <?php else: ?>
            <div class="header">
                <div class="icon">⭐</div>
                <h1>Rate Your Experience</h1>
                <p style="color: #718096;">Help us improve our service</p>
            </div>

            <div class="ticket-info">
                <div style="font-size: 0.875rem; color: #718096; margin-bottom: 0.5rem;">Ticket Number</div>
                <div class="ticket-number"><?= htmlspecialchars($ticket['queue_number_full']) ?></div>
                <div style="font-size: 0.875rem; color: #718096; margin-top: 0.5rem;">
                    <?= htmlspecialchars($ticket['counter_name']) ?>
                    <?php if ($ticket['operator_name']): ?>
                        • <?= htmlspecialchars($ticket['operator_name']) ?>
                    <?php endif; ?>
                </div>
            </div>

            <form method="POST">
                <div class="rating-group">
                    <label class="rating-label">Overall Experience</label>
                    <div class="stars" id="rating-stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="star" data-rating="<?= $i ?>" onclick="setRating('rating', <?= $i ?>)">★</span>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="rating" id="rating" required>
                </div>

                <div class="rating-group">
                    <label class="rating-label">Wait Time</label>
                    <div class="stars" id="wait-time-stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="star" data-rating="<?= $i ?>" onclick="setRating('wait_time_rating', <?= $i ?>)">★</span>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="wait_time_rating" id="wait_time_rating">
                </div>

                <div class="rating-group">
                    <label class="rating-label">Service Quality</label>
                    <div class="stars" id="service-stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="star" data-rating="<?= $i ?>" onclick="setRating('service_rating', <?= $i ?>)">★</span>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="service_rating" id="service_rating">
                </div>

                <div class="rating-group">
                    <label class="rating-label">Additional Comments (Optional)</label>
                    <textarea name="comments" placeholder="Tell us more about your experience..."></textarea>
                </div>

                <button type="submit" class="btn-submit">Submit Feedback</button>
            </form>
        <?php endif; ?>
    </div>

    <script>
        function setRating(fieldName, value) {
            document.getElementById(fieldName).value = value;
            
            const container = document.getElementById(fieldName + '-stars') || 
                            document.getElementById(fieldName.replace('_rating', '') + '-stars');
            
            const stars = container.querySelectorAll('.star');
            stars.forEach((star, index) => {
                if (index < value) {
                    star.classList.add('active');
                } else {
                    star.classList.remove('active');
                }
            });
        }
    </script>
</body>
</html>

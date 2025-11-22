<?php
require_once 'config/database.php';
$counters = $pdo->query("SELECT * FROM counters")->fetchAll();
$priorities = $pdo->query("SELECT * FROM priorities ORDER BY level ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Virtual Ticket - Q-Lite Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 3rem;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 0.5rem;
        }

        .card {
            background: white;
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        input, select {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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
            margin-top: 1rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .info-box {
            background: #f7fafc;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }

        .info-box h3 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .info-box ul {
            margin-left: 1.5rem;
            color: #718096;
        }

        .success-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .success-content {
            background: white;
            border-radius: 24px;
            padding: 3rem;
            max-width: 500px;
            text-align: center;
        }

        .ticket-display {
            font-size: 4rem;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 1rem 0;
        }

        .checkin-code {
            font-size: 2rem;
            font-weight: 800;
            font-family: monospace;
            color: #667eea;
            background: #f7fafc;
            padding: 1rem;
            border-radius: 12px;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🌐 Get Virtual Ticket</h1>
            <p style="font-size: 1.125rem; opacity: 0.9;">Skip the wait, arrive when it's your turn</p>
        </div>

        <div class="card">
            <div class="info-box">
                <h3>✨ How it works</h3>
                <ul>
                    <li>Get your ticket number remotely</li>
                    <li>Receive check-in code via email/SMS</li>
                    <li>Arrive when it's almost your turn</li>
                    <li>Check in with your code</li>
                </ul>
            </div>

            <form id="virtualTicketForm">
                <div class="form-group">
                    <label>Your Name *</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone" required placeholder="+62...">
                </div>

                <div class="form-group">
                    <label>Email (Optional)</label>
                    <input type="email" name="email" placeholder="your@email.com">
                </div>

                <div class="form-group">
                    <label>Select Service *</label>
                    <select name="counter_id" required>
                        <option value="">Choose a service...</option>
                        <?php foreach ($counters as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Priority *</label>
                    <select name="priority_id" required>
                        <option value="">Choose priority...</option>
                        <?php foreach ($priorities as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Estimated Arrival Time</label>
                    <input type="datetime-local" name="estimated_arrival" 
                           value="<?= date('Y-m-d\TH:i', strtotime('+30 minutes')) ?>">
                </div>

                <button type="submit" class="btn-submit">Get My Virtual Ticket</button>
            </form>
        </div>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="index.php" style="color: white; font-weight: 600; text-decoration: none;">← Back to Home</a>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="success-modal" id="successModal">
        <div class="success-content">
            <div style="font-size: 4rem; margin-bottom: 1rem;">✓</div>
            <h2>Virtual Ticket Created!</h2>
            <div class="ticket-display" id="ticketNumber">A001</div>
            <p style="color: #718096; margin-bottom: 1rem;">Your Check-in Code:</p>
            <div class="checkin-code" id="checkinCode">ABC123</div>
            <p style="color: #718096; margin: 1rem 0;">
                Please save this code. You'll need it to check in when you arrive.
            </p>
            <div style="margin-top: 2rem;">
                <a href="portal.php" style="display: inline-block; padding: 1rem 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px; text-decoration: none; font-weight: 700;">
                    Track My Ticket
                </a>
            </div>
        </div>
    </div>

    <script src="public/js/app.js"></script>
    <script>
        document.getElementById('virtualTicketForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const data = {
                action: 'generate_virtual',
                name: formData.get('name'),
                phone: formData.get('phone'),
                email: formData.get('email'),
                counter_id: formData.get('counter_id'),
                priority_id: formData.get('priority_id'),
                estimated_arrival: formData.get('estimated_arrival')
            };
            
            try {
                const res = await apiRequest('api/virtual_queue_action.php', 'POST', data);
                
                if (res.success) {
                    document.getElementById('ticketNumber').innerText = res.ticket.queue_number;
                    document.getElementById('checkinCode').innerText = res.ticket.checkin_code;
                    document.getElementById('successModal').style.display = 'flex';
                } else {
                    alert('Error: ' + res.message);
                }
            } catch (e) {
                alert('Error creating virtual ticket');
                console.error(e);
            }
        });
    </script>
</body>
</html>

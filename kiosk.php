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
    <title>Get Ticket - Q-Lite Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .kiosk-container {
            max-width: 1200px;
            width: 100%;
        }

        .header {
            text-align: center;
            margin-bottom: 3rem;
            animation: fadeInDown 0.6s ease-out;
        }

        .header h1 {
            color: white;
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 20px rgba(0,0,0,0.2);
        }

        .header p {
            color: rgba(255,255,255,0.9);
            font-size: 1.25rem;
            font-weight: 300;
        }

        .steps {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            animation: fadeInUp 0.6s ease-out 0.2s backwards;
        }

        .step-card {
            background: white;
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .step-card.disabled {
            opacity: 0.5;
            pointer-events: none;
        }

        .step-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .step-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a202c;
        }

        .options {
            display: grid;
            gap: 1rem;
        }

        .option-btn {
            padding: 1.5rem;
            border: 3px solid #e2e8f0;
            border-radius: 16px;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.125rem;
            font-weight: 600;
            color: #2d3748;
            text-align: left;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .option-btn:hover {
            border-color: #667eea;
            transform: translateX(5px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
        }

        .option-btn.selected {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .option-btn .icon {
            font-size: 1.5rem;
        }

        .priority-btn {
            padding: 1.5rem;
            border: none;
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.125rem;
            font-weight: 700;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .priority-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            align-items: center;
            justify-content: center;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 32px;
            padding: 4rem 3rem;
            text-align: center;
            max-width: 500px;
            width: 90%;
            animation: modalPop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .ticket-number {
            font-size: 6rem;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 1rem 0;
            line-height: 1;
        }

        .modal h2 {
            color: #1a202c;
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .modal p {
            color: #718096;
            font-size: 1.125rem;
            margin-bottom: 2rem;
        }

        .btn-close {
            padding: 1rem 3rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-close:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .back-link {
            text-align: center;
            margin-top: 2rem;
        }

        .back-link a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: gap 0.3s ease;
        }

        .back-link a:hover {
            gap: 0.75rem;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes modalPop {
            0% { opacity: 0; transform: scale(0.8); }
            100% { opacity: 1; transform: scale(1); }
        }

        @media (max-width: 768px) {
            .steps { grid-template-columns: 1fr; }
            .header h1 { font-size: 2rem; }
            .ticket-number { font-size: 4rem; }
        }
    </style>
</head>
<body>
    <div class="kiosk-container">
        <div class="header">
            <h1>🎫 Get Your Ticket</h1>
            <p>Select service and priority to get your queue number</p>
        </div>

        <div class="steps">
            <!-- Step 1: Service -->
            <div class="step-card" id="step-1">
                <div class="step-header">
                    <div class="step-number">1</div>
                    <div class="step-title">Select Service</div>
                </div>
                <div class="options">
                    <?php foreach ($counters as $c): ?>
                    <button class="option-btn" id="service-<?= $c['id'] ?>" onclick="selectService(<?= $c['id'] ?>, '<?= htmlspecialchars($c['name']) ?>')">
                        <span><?= htmlspecialchars($c['name']) ?></span>
                        <span class="icon">→</span>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Step 2: Priority -->
            <div class="step-card disabled" id="step-2">
                <div class="step-header">
                    <div class="step-number">2</div>
                    <div class="step-title">Select Priority</div>
                </div>
                <div class="options">
                    <?php foreach ($priorities as $p): ?>
                    <button class="priority-btn" style="background: <?= $p['color_code'] ?>;" onclick="generateTicket(<?= $p['id'] ?>)">
                        <span><?= htmlspecialchars($p['name']) ?></span>
                        <span class="icon">✓</span>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="back-link">
            <a href="index.php">
                <span>←</span>
                <span>Back to Home</span>
            </a>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal" id="ticket-modal">
        <div class="modal-content">
            <h2>✓ Ticket Generated!</h2>
            <div class="ticket-number" id="ticket-number">A001</div>
            <p>Please wait for your number to be called</p>
            <button class="btn-close" onclick="location.reload()">Get Another Ticket</button>
        </div>
    </div>

    <script src="public/js/app.js"></script>
    <script>
        let selectedService = null;

        function selectService(id, name) {
            selectedService = id;
            
            // Update UI
            document.querySelectorAll('.option-btn').forEach(btn => {
                btn.classList.remove('selected');
            });
            document.getElementById('service-' + id).classList.add('selected');

            // Enable Step 2
            document.getElementById('step-2').classList.remove('disabled');
        }

        async function generateTicket(priorityId) {
            if (!selectedService) return;

            try {
                const res = await apiRequest('api/kiosk_action.php', 'POST', {
                    counter_id: selectedService,
                    priority_id: priorityId
                });

                if (res.success) {
                    document.getElementById('ticket-number').innerText = res.ticket.number;
                    document.getElementById('ticket-modal').classList.add('show');
                    
                    // Auto close after 5 seconds
                    setTimeout(() => location.reload(), 5000);
                }
            } catch (e) {
                console.error(e);
                showToast('Error generating ticket', 'error');
            }
        }
    </script>
</body>
</html>

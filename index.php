<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Q-Lite Pro - Modern Queue Management System</title>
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
            padding: 2rem;
        }

        .container {
            max-width: 1200px;
            width: 100%;
        }

        .hero {
            text-align: center;
            margin-bottom: 4rem;
            animation: fadeInDown 0.8s ease-out;
        }

        .logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        h1 {
            color: white;
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 20px rgba(0,0,0,0.2);
        }

        .tagline {
            color: rgba(255,255,255,0.9);
            font-size: 1.25rem;
            font-weight: 300;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            animation: fadeInUp 0.8s ease-out 0.2s backwards;
        }

        .menu-card {
            background: white;
            border-radius: 24px;
            padding: 3rem 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .menu-card:hover::before {
            transform: scaleX(1);
        }

        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .menu-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }

        .menu-card:hover .menu-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .menu-card h2 {
            color: #1a202c;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .menu-card p {
            color: #718096;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .menu-card .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.875rem 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .menu-card .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .footer {
            text-align: center;
            margin-top: 4rem;
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
            animation: fadeIn 1s ease-out 0.4s backwards;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @media (max-width: 768px) {
            h1 { font-size: 2.5rem; }
            .menu-grid { grid-template-columns: 1fr; gap: 1.5rem; }
            .menu-card { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero">
            <div class="logo">⚡</div>
            <h1>Q-Lite Pro</h1>
            <p class="tagline">Modern Queue Management System</p>
        </div>

        <div class="menu-grid">
            <!-- Kiosk -->
            <div class="menu-card">
                <div class="menu-icon">🎫</div>
                <h2>Get Ticket</h2>
                <p>Get your queue number instantly and wait comfortably until your turn</p>
                <a href="kiosk.php" class="btn">
                    <span>Get Ticket</span>
                    <span>→</span>
                </a>
            </div>

            <!-- Virtual Ticket -->
            <div class="menu-card">
                <div class="menu-icon">🌐</div>
                <h2>Virtual Queue</h2>
                <p>Get your ticket remotely and arrive when it's almost your turn</p>
                <a href="virtual_ticket.php" class="btn">
                    <span>Get Virtual Ticket</span>
                    <span>→</span>
                </a>
            </div>

            <!-- Display Board -->
            <div class="menu-card">
                <div class="menu-icon">📺</div>
                <h2>Display Board</h2>
                <p>Real-time queue display with voice announcements and live updates</p>
                <a href="display.php" class="btn">
                    <span>View Display</span>
                    <span>→</span>
                </a>
            </div>

            <!-- Customer Portal -->
            <div class="menu-card">
                <div class="menu-icon">👤</div>
                <h2>Track Ticket</h2>
                <p>Track your queue status and position in real-time</p>
                <a href="portal.php" class="btn">
                    <span>Track Now</span>
                    <span>→</span>
                </a>
            </div>

            <!-- Staff Login -->
            <div class="menu-card">
                <div class="menu-icon">🔐</div>
                <h2>Staff Portal</h2>
                <p>Login to access operator dashboard and manage queue operations</p>
                <a href="login.php" class="btn">
                    <span>Staff Login</span>
                    <span>→</span>
                </a>
            </div>
        </div>

        <div class="footer">
            <p>&copy; 2025 Q-Lite Pro. All rights reserved.</p>
        </div>
    </div>
</body>
</html>

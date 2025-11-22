<?php
session_start();
require_once 'config/database.php';
require_once 'src/helpers.php';
require_once 'src/controllers/PerformanceController.php';

requireAuth();
requireRole('ADMIN');

$perf = new PerformanceController($pdo);
$period = $_GET['period'] ?? 'today';
$leaderboard = $perf->getLeaderboard($period);
$all_stats = $perf->getOperatorStats(null, 7);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Performance Dashboard - Q-Lite Pro</title>
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="public/css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        .leaderboard-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .leaderboard-item {
            display: flex;
            align-items: center;
            padding: 1.5rem;
            margin-bottom: 1rem;
            background: #f7fafc;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .leaderboard-item:hover {
            transform: translateX(8px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .rank {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 900;
            margin-right: 1.5rem;
        }

        .rank-1 { background: linear-gradient(135deg, #FFD700, #FFA500); color: white; }
        .rank-2 { background: linear-gradient(135deg, #C0C0C0, #A8A8A8); color: white; }
        .rank-3 { background: linear-gradient(135deg, #CD7F32, #B8860B); color: white; }
        .rank-other { background: #e2e8f0; color: #718096; }

        .operator-info {
            flex: 1;
        }

        .operator-name {
            font-size: 1.125rem;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 0.25rem;
        }

        .operator-stats {
            display: flex;
            gap: 1.5rem;
            font-size: 0.875rem;
            color: #718096;
        }

        .stat-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .performance-score {
            font-size: 2rem;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .period-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .period-tab {
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            background: white;
            border: 2px solid #e2e8f0;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            color: #718096;
        }

        .period-tab.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .metric-card {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .metric-label {
            font-size: 0.875rem;
            color: #718096;
            margin-bottom: 0.5rem;
        }

        .metric-value {
            font-size: 2rem;
            font-weight: 800;
            color: #1a202c;
        }

        .metric-trend {
            font-size: 0.875rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        .trend-up { color: #10b981; }
        .trend-down { color: #ef4444; }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <?php include 'src/views/partials/sidebar.php'; ?>

        <main class="main-content">
            <?php 
            $page_title = 'Operator Performance';
            include 'src/views/partials/header.php'; 
            ?>

            <!-- Period Tabs -->
            <div class="period-tabs">
                <a href="?period=today" class="period-tab <?= $period === 'today' ? 'active' : '' ?>">Today</a>
                <a href="?period=week" class="period-tab <?= $period === 'week' ? 'active' : '' ?>">This Week</a>
                <a href="?period=month" class="period-tab <?= $period === 'month' ? 'active' : '' ?>">This Month</a>
            </div>

            <!-- Overall Stats -->
            <div class="stats-grid">
                <?php 
                $total_tickets = array_sum(array_column($all_stats, 'tickets_served'));
                $avg_service = array_sum(array_column($all_stats, 'avg_service_time')) / max(count($all_stats), 1);
                $avg_rating = array_sum(array_column($all_stats, 'avg_rating')) / max(count($all_stats), 1);
                ?>
                <div class="metric-card">
                    <div class="metric-label">Total Tickets Served (7 days)</div>
                    <div class="metric-value" style="color: #667eea;"><?= number_format($total_tickets) ?></div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Avg Service Time</div>
                    <div class="metric-value" style="color: #10b981;"><?= round($avg_service, 1) ?> <span style="font-size: 1rem; color: #718096;">min</span></div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Avg Customer Rating</div>
                    <div class="metric-value" style="color: #f59e0b;">
                        <?= round($avg_rating, 1) ?> <span style="font-size: 1rem; color: #718096;">/ 5.0</span>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Active Operators</div>
                    <div class="metric-value" style="color: #3b82f6;"><?= count($all_stats) ?></div>
                </div>
            </div>

            <!-- Leaderboard -->
            <div class="leaderboard-card">
                <h2 style="margin-bottom: 2rem;">🏆 Leaderboard - <?= ucfirst($period) ?></h2>
                
                <?php if (empty($leaderboard)): ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📊</div>
                        <div class="empty-state-text">No performance data available</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($leaderboard as $index => $op): ?>
                        <div class="leaderboard-item">
                            <div class="rank rank-<?= $index < 3 ? ($index + 1) : 'other' ?>">
                                <?= $index < 3 ? ['🥇', '🥈', '🥉'][$index] : ($index + 1) ?>
                            </div>
                            
                            <div class="operator-info">
                                <div class="operator-name"><?= htmlspecialchars($op['full_name']) ?></div>
                                <div class="operator-stats">
                                    <span class="stat-badge">
                                        🎫 <?= $op['tickets_served'] ?> tickets
                                    </span>
                                    <span class="stat-badge">
                                        ⏱️ <?= round($op['avg_service_time'], 1) ?> min avg
                                    </span>
                                    <?php if ($op['avg_rating']): ?>
                                    <span class="stat-badge">
                                        ⭐ <?= round($op['avg_rating'], 1) ?>/5.0
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="performance-score">
                                <?= round($op['performance_score']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Detailed Stats Table -->
            <div class="card p-6" style="margin-top: 2rem;">
                <h3 class="mb-4">Detailed Performance (Last 7 Days)</h3>
                <div style="overflow-x: auto;">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Operator</th>
                                <th>Tickets Served</th>
                                <th>Avg Service Time</th>
                                <th>Total Time</th>
                                <th>Avg Rating</th>
                                <th>Feedback Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_stats as $stat): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($stat['operator_name']) ?></strong></td>
                                    <td><?= $stat['tickets_served'] ?></td>
                                    <td><?= round($stat['avg_service_time'], 1) ?> min</td>
                                    <td><?= round($stat['total_service_time'], 0) ?> min</td>
                                    <td>
                                        <?php if ($stat['avg_rating']): ?>
                                            <span style="color: #f59e0b; font-weight: 700;">
                                                ⭐ <?= round($stat['avg_rating'], 1) ?>
                                            </span>
                                        <?php else: ?>
                                            <span style="color: #a0aec0;">No ratings</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $stat['feedback_count'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

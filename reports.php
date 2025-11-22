<?php
session_start();
require_once 'config/database.php';
require_once 'src/helpers.php';
require_once 'src/controllers/ReportController.php';

requireAuth();
requireRole('ADMIN');

$report = new ReportController($pdo);
$stats = $report->getSummaryStats();
$daily_data = $report->getTicketsPerDay(7);
$counter_data = $report->getTicketsPerCounter();

// Prepare data for Chart.js
$dates = array_column($daily_data, 'date');
$counts = array_column($daily_data, 'count');

$counter_names = array_column($counter_data, 'name');
$counter_counts = array_column($counter_data, 'count');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Q-Lite Pro</title>
    <link rel="stylesheet" href="public/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-layout">
        <?php include 'src/views/partials/sidebar.php'; ?>

        <main class="main-content">
            <?php 
            $page_title = 'Analytics & Reports';
            include 'src/views/partials/header.php'; 
            ?>

            <!-- Summary Cards -->
            <div class="grid grid-cols-3 gap-6 mb-8">
                <div class="card p-6">
                    <div class="text-gray text-sm">Total Tickets (All Time)</div>
                    <div class="text-3xl font-bold text-primary"><?= $stats['total_tickets'] ?></div>
                </div>
                <div class="card p-6">
                    <div class="text-gray text-sm">Avg. Wait Time</div>
                    <div class="text-3xl font-bold text-warning"><?= $stats['avg_wait_time'] ?> <span class="text-sm text-gray">min</span></div>
                </div>
                <div class="card p-6">
                    <div class="text-gray text-sm">Avg. Service Time</div>
                    <div class="text-3xl font-bold text-success"><?= $stats['avg_service_time'] ?> <span class="text-sm text-gray">min</span></div>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-2 gap-6">
                <!-- Line Chart: Tickets per Day -->
                <div class="card p-6">
                    <h3 class="mb-4">Traffic (Last 7 Days)</h3>
                    <canvas id="trafficChart"></canvas>
                </div>

                <!-- Bar Chart: Tickets per Counter -->
                <div class="card p-6">
                    <h3 class="mb-4">Load Distribution</h3>
                    <canvas id="counterChart"></canvas>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Traffic Chart
        const ctxTraffic = document.getElementById('trafficChart').getContext('2d');
        new Chart(ctxTraffic, {
            type: 'line',
            data: {
                labels: <?= json_encode($dates) ?>,
                datasets: [{
                    label: 'Tickets Issued',
                    data: <?= json_encode($counts) ?>,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: { responsive: true }
        });

        // Counter Chart
        const ctxCounter = document.getElementById('counterChart').getContext('2d');
        new Chart(ctxCounter, {
            type: 'bar',
            data: {
                labels: <?= json_encode($counter_names) ?>,
                datasets: [{
                    label: 'Total Tickets Served',
                    data: <?= json_encode($counter_counts) ?>,
                    backgroundColor: [
                        '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'
                    ],
                    borderRadius: 6
                }]
            },
            options: { responsive: true }
        });
    </script>
</body>
</html>

<?php
session_start();
require_once 'config/database.php';
require_once 'src/helpers.php';
require_once 'src/controllers/QueueController.php';
require_once 'src/controllers/AdminController.php';

requireAuth();

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$queue = new QueueController($pdo);
$admin = new AdminController($pdo);

// Get Operator Assignment
$stmt = $pdo->prepare("SELECT c.* FROM counters c JOIN operator_assignments oa ON c.id = oa.counter_id WHERE oa.operator_id = ?");
$stmt->execute([$user_id]);
$my_counter = $stmt->fetch();

// --- DATA FETCHING BASED ON ROLE --- //

// 1. OPERATOR DATA
$current_ticket = null;
$waiting_list = [];
$all_counters = [];

// Always fetch all counters for transfer dropdowns with Operator Names
$sql = "SELECT c.*, u.full_name as operator_name, u.role as operator_role
        FROM counters c 
        LEFT JOIN operator_assignments oa ON c.id = oa.counter_id 
        LEFT JOIN users u ON oa.operator_id = u.id";
$all_counters = $pdo->query($sql)->fetchAll();

if ($role === 'OPERATOR' || $my_counter) {
    if ($my_counter) {
        $current_ticket = $queue->getServingOrHold($user_id);
        $stmt = $pdo->prepare("SELECT q.*, p.name as priority_name, p.color_code 
                               FROM queue_entries q 
                               JOIN priorities p ON q.priority_id = p.id 
                               WHERE q.counter_id = ? AND q.status = 'WAITING' 
                               ORDER BY p.level ASC, q.issue_time ASC");
        $stmt->execute([$my_counter['id']]);
        $waiting_list = $stmt->fetchAll();
    }
}

// 2. ADMIN DATA
$stats = [];
$counters_overview = [];
$active_tickets = [];

if ($role === 'ADMIN') {
    $stats = $admin->getStats();
    $counters_overview = $admin->getCountersWithOperators();
    $active_tickets = $admin->getActiveTickets();
}

// 3. UNASSIGNED DATA (Available counters to join)
$available_counters = [];
if (!$my_counter) {
    $stmt = $pdo->query("SELECT * FROM counters");
    $available_counters = $stmt->fetchAll();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Q-Lite Pro</title>
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="public/css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <?php include 'src/views/partials/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <?php 
            $page_title = 'Dashboard';
            $show_counter_status = true;
            include 'src/views/partials/header.php'; 
            ?>

            <!-- ========================================== -->
            <!-- VIEW 1: ADMIN DASHBOARD -->
            <!-- ========================================== -->
            <?php if ($role === 'ADMIN'): ?>
                <!-- Stats Row -->
                <div class="grid grid-cols-4 gap-6 mb-8">
                    <div class="stat-card stat-primary">
                        <div class="stat-label">Total Tickets</div>
                        <div class="stat-value" style="color: #667eea;"><?= $stats['total_tickets'] ?></div>
                        <div class="stat-change positive">↗ All time</div>
                    </div>
                    <div class="stat-card stat-warning">
                        <div class="stat-label">Waiting</div>
                        <div class="stat-value" style="color: #f59e0b;"><?= $stats['waiting'] ?></div>
                        <div class="stat-change">In queue</div>
                    </div>
                    <div class="stat-card stat-success">
                        <div class="stat-label">Serving</div>
                        <div class="stat-value" style="color: #10b981;"><?= $stats['serving'] ?></div>
                        <div class="stat-change">Active now</div>
                    </div>
                    <div class="stat-card stat-primary">
                        <div class="stat-label">Completed</div>
                        <div class="stat-value" style="color: #3b82f6;"><?= $stats['done'] ?></div>
                        <div class="stat-change positive">Today</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Counter Management -->
                    <div class="card p-6">
                        <h3 class="mb-4">Live Counter Status</h3>
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 text-gray-500 text-sm">
                                    <th class="pb-3">Counter</th>
                                    <th class="pb-3">Status</th>
                                    <th class="pb-3">Operator</th>
                                    <th class="pb-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($counters_overview as $c): ?>
                                <tr class="border-b border-gray-100">
                                    <td class="py-4 font-bold"><?= htmlspecialchars($c['name']) ?></td>
                                    <td class="py-4">
                                        <span class="badge badge-<?= $c['current_status'] === 'SERVING' ? 'success' : 'secondary' ?>">
                                            <?= $c['current_status'] ?>
                                        </span>
                                    </td>
                                    <td class="py-4">
                                        <?php if ($c['operator_name']): ?>
                                            <span class="text-primary font-medium">👤 <?= htmlspecialchars($c['operator_name']) ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-400 italic">Unmanned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4">
                                        <?php if (!$c['operator_name']): ?>
                                            <button onclick="assignSelf(<?= $c['id'] ?>)" class="btn btn-sm btn-primary">Take Over</button>
                                        <?php else: ?>
                                            <button onclick="unassignOp(<?= $c['operator_id'] ?>)" class="btn btn-sm btn-danger">Unassign</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Ticket Management (Transfer) -->
                    <div class="card p-6">
                        <h3 class="mb-4">Active Ticket Management</h3>
                        <div style="max-height: 400px; overflow-y: auto;">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-gray-200 text-gray-500 text-sm">
                                        <th class="pb-3">Ticket</th>
                                        <th class="pb-3">Current Loc</th>
                                        <th class="pb-3">Status</th>
                                        <th class="pb-3">Transfer To</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($active_tickets as $t): ?>
                                    <tr class="border-b border-gray-100">
                                        <td class="py-3 font-bold"><?= $t['queue_number_full'] ?></td>
                                        <td class="py-3 text-sm"><?= htmlspecialchars($t['counter_name']) ?></td>
                                        <td class="py-3">
                                            <span class="badge badge-<?= $t['status'] === 'SERVING' ? 'success' : ($t['status'] === 'HOLD' ? 'warning' : 'secondary') ?>">
                                                <?= $t['status'] ?>
                                            </span>
                                        </td>
                                        <td class="py-3 flex gap-2">
                                            <select id="admin-transfer-<?= $t['id'] ?>" class="input-field py-1 px-2 text-sm" style="width: 180px;">
                                                <option value="">Select...</option>
                                                <?php foreach ($all_counters as $c): ?>
                                                    <?php if ($c['id'] != $t['counter_id']): ?>
                                                    <option value="<?= $c['id'] ?>">
                                                        <?= htmlspecialchars($c['name']) ?> 
                                                        <?= $c['operator_name'] ? '('.$c['operator_name'].')' : '(Unmanned)' ?>
                                                    </option>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </select>
                                            <button onclick="adminTransfer(<?= $t['id'] ?>)" class="btn btn-sm btn-secondary">Go</button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <?php if (empty($active_tickets)): ?>
                                <p class="text-center text-gray mt-4">No active tickets.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>


            <!-- ========================================== -->
            <!-- VIEW 2: OPERATOR CONTROL PANEL (If Assigned) -->
            <!-- ========================================== -->
            <?php if ($my_counter): ?>
            <div class="grid grid-cols-2 gap-6 mt-8">
                <!-- Control Panel -->
                <div class="card p-6">
                    <h3 class="mb-4">Current Session</h3>
                    
                    <div id="current-ticket-display" class="text-center py-8 mb-4" style="background: var(--light); border-radius: var(--radius-md);">
                        <?php if ($current_ticket): ?>
                            <div class="text-gray">Serving Ticket</div>
                            <div style="font-size: 4rem; font-weight: 800; color: var(--primary);"><?= $current_ticket['queue_number_full'] ?></div>
                            <div class="badge badge-<?= $current_ticket['status'] === 'HOLD' ? 'warning' : 'success' ?>"><?= $current_ticket['status'] ?></div>
                        <?php else: ?>
                            <div class="text-gray">No active ticket</div>
                            <div style="font-size: 2rem; font-weight: 600; color: var(--gray-500);">IDLE</div>
                        <?php endif; ?>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <button onclick="callNext()" class="btn btn-primary btn-lg w-full" <?= $current_ticket ? 'disabled' : '' ?>>
                            📢 Call Next
                        </button>
                        <button onclick="updateStatus('DONE')" class="btn btn-secondary btn-lg w-full" <?= !$current_ticket ? 'disabled' : '' ?>>
                            ✅ Done
                        </button>
                        <button onclick="updateStatus('HOLD')" class="btn btn-warning btn-lg w-full" <?= (!$current_ticket || $current_ticket['status'] === 'HOLD') ? 'disabled' : '' ?>>
                            ⏸ Hold
                        </button>
                        <button onclick="updateStatus('SERVING')" class="btn btn-info btn-lg w-full" <?= (!$current_ticket || $current_ticket['status'] !== 'HOLD') ? 'disabled' : '' ?>>
                            ▶ Resume
                        </button>
                    </div>

                    <div class="mt-4">
                         <label class="input-label">Transfer Current Ticket:</label>
                         <div class="flex gap-2">
                             <select id="transfer-counter" class="input-field">
                                 <?php foreach ($all_counters as $c): ?>
                                     <?php if ($c['id'] != $my_counter['id']): ?>
                                     <option value="<?= $c['id'] ?>">
                                         <?= htmlspecialchars($c['name']) ?>
                                         <?= $c['operator_name'] ? '('.$c['operator_name'].')' : '(Unmanned)' ?>
                                     </option>
                                     <?php endif; ?>
                                 <?php endforeach; ?>
                             </select>
                             <button onclick="transferTicket()" class="btn btn-secondary" <?= !$current_ticket ? 'disabled' : '' ?>>Transfer</button>
                         </div>
                    </div>
                </div>

                <!-- Waiting List -->
                <div class="card p-6">
                    <h3 class="mb-4">Waiting List (<?= count($waiting_list) ?>)</h3>
                    <div style="max-height: 400px; overflow-y: auto;">
                        <?php if (empty($waiting_list)): ?>
                            <p class="text-gray text-center">No one is waiting.</p>
                        <?php else: ?>
                            <?php foreach ($waiting_list as $w): ?>
                            <div class="flex justify-between items-center p-3 mb-2 bg-gray-50 rounded border border-gray-200">
                                <div>
                                    <span class="font-bold text-lg"><?= $w['queue_number_full'] ?></span>
                                    <span class="badge" style="background-color: <?= $w['color_code'] ?>20; color: <?= $w['color_code'] ?>;">
                                        <?= $w['priority_name'] ?>
                                    </span>
                                </div>
                                <div class="text-sm text-gray">
                                    <?= date('H:i', strtotime($w['issue_time'])) ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <?php elseif (!$my_counter && $role !== 'ADMIN'): ?>
            <!-- ========================================== -->
            <!-- VIEW 3: UNASSIGNED OPERATOR -->
            <!-- ========================================== -->
            <div class="card p-8 text-center max-w-2xl mx-auto mt-8">
                <h3 class="mb-4 text-2xl">👋 Hello, <?= htmlspecialchars($_SESSION['full_name']) ?></h3>
                <p class="text-gray mb-8">You are not currently assigned to any counter. Please select a counter to start serving.</p>
                
                <div class="grid grid-cols-1 gap-4">
                    <?php foreach ($available_counters as $c): ?>
                    <div class="flex justify-between items-center p-4 border rounded-lg hover:bg-gray-50 transition">
                        <div class="text-left">
                            <div class="font-bold text-lg"><?= $c['name'] ?></div>
                            <div class="text-sm text-gray">Prefix: <?= $c['prefix'] ?></div>
                        </div>
                        <button onclick="assignSelf(<?= $c['id'] ?>)" class="btn btn-primary">Join Counter</button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        </main>
    </div>

    <script src="public/js/app.js"></script>
    <script>
        const currentTicketId = <?= $current_ticket ? $current_ticket['id'] : 'null' ?>;
        const counterId = <?= $my_counter ? $my_counter['id'] : 'null' ?>;
        const myUserId = <?= $user_id ?>;

        // Operator Actions
        async function callNext() {
            try {
                const res = await apiRequest('api/action.php', 'POST', { action: 'call_next', counter_id: counterId });
                if (res.success) location.reload();
                else showToast(res.message || 'No tickets waiting', 'warning');
            } catch (e) { console.error(e); }
        }

        async function updateStatus(status) {
            if (!currentTicketId) return;
            try {
                const res = await apiRequest('api/action.php', 'POST', { action: 'update_status', queue_id: currentTicketId, status: status });
                if (res.success) location.reload();
            } catch (e) { console.error(e); }
        }

        async function transferTicket() {
            if (!currentTicketId) return;
            const select = document.getElementById('transfer-counter');
            const targetId = select.value;
            const targetText = select.options[select.selectedIndex].text;
            
            if (!targetId) return showToast('Please select a target counter', 'warning');

            try {
                const res = await apiRequest('api/action.php', 'POST', { action: 'transfer', queue_id: currentTicketId, target_counter_id: targetId });
                if (res.success) {
                    showToast(`Successfully transferred to ${targetText}`, 'success');
                    setTimeout(() => location.reload(), 1500);
                }
            } catch (e) { console.error(e); }
        }

        // Admin Actions
        async function assignSelf(targetCounterId) {
            try {
                const res = await apiRequest('api/admin_action.php', 'POST', { action: 'assign_operator', operator_id: myUserId, counter_id: targetCounterId });
                if (res.success) location.reload();
            } catch (e) { console.error(e); }
        }
        
        async function unassignOp(opId) {
            if(!confirm('Are you sure you want to unassign this operator?')) return;
            try {
                const res = await apiRequest('api/admin_action.php', 'POST', { action: 'unassign_operator', operator_id: opId });
                if (res.success) location.reload();
            } catch (e) { console.error(e); }
        }

        async function adminTransfer(ticketId) {
            const select = document.getElementById('admin-transfer-' + ticketId);
            const targetId = select.value;
            const targetText = select.options[select.selectedIndex].text;

            if (!targetId) return showToast('Please select a target counter', 'warning');
            
            try {
                const res = await apiRequest('api/admin_action.php', 'POST', { 
                    action: 'admin_transfer', 
                    queue_id: ticketId, 
                    target_counter_id: targetId 
                });
                if (res.success) {
                    showToast(`Ticket transferred to ${targetText}`, 'success');
                    setTimeout(() => location.reload(), 1000);
                }
            } catch (e) { console.error(e); }
        }
    </script>
</body>
</html>

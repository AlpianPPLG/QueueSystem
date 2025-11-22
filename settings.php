<?php
session_start();
require_once 'config/database.php';
require_once 'src/helpers.php';
require_once 'src/controllers/SettingsController.php';

requireAuth();
requireRole('ADMIN');

$settings = new SettingsController($pdo);
$users = $settings->getUsers();
$counters = $settings->getCounters();
$priorities = $settings->getPriorities();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Q-Lite Pro</title>
    <link rel="stylesheet" href="public/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        .tab-btn {
            padding: 0.75rem 1.5rem;
            border-bottom: 2px solid transparent;
            color: var(--gray-500);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .tab-btn.active {
            border-bottom-color: var(--primary);
            color: var(--primary);
        }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <?php include 'src/views/partials/sidebar.php'; ?>

        <main class="main-content">
            <?php 
            $page_title = 'System Settings';
            include 'src/views/partials/header.php'; 
            ?>

            <div class="card p-0 overflow-hidden">
                <!-- Tabs -->
                <div class="flex border-b border-gray-200 bg-gray-50 px-6">
                    <button class="tab-btn active" onclick="switchTab('users')">Users</button>
                    <button class="tab-btn" onclick="switchTab('counters')">Counters</button>
                    <button class="tab-btn" onclick="switchTab('priorities')">Priorities</button>
                </div>

                <div class="p-6">
                    <!-- USERS TAB -->
                    <div id="tab-users" class="tab-content active">
                        <div class="flex justify-between items-center mb-6">
                            <h3>User Management</h3>
                            <button onclick="openUserModal()" class="btn btn-primary">+ Add User</button>
                        </div>
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 text-gray-500 text-sm">
                                    <th class="pb-3">Username</th>
                                    <th class="pb-3">Full Name</th>
                                    <th class="pb-3">Role</th>
                                    <th class="pb-3">Status</th>
                                    <th class="pb-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): ?>
                                <tr class="border-b border-gray-100">
                                    <td class="py-3 font-bold"><?= htmlspecialchars($u['username']) ?></td>
                                    <td class="py-3"><?= htmlspecialchars($u['full_name']) ?></td>
                                    <td class="py-3"><span class="badge badge-info"><?= $u['role'] ?></span></td>
                                    <td class="py-3">
                                        <span class="badge badge-<?= $u['is_active'] ? 'success' : 'danger' ?>">
                                            <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                                        </span>
                                    </td>
                                    <td class="py-3 text-right">
                                        <button onclick='editUser(<?= json_encode($u) ?>)' class="btn btn-sm btn-secondary">Edit</button>
                                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                        <button onclick="deleteItem('user', <?= $u['id'] ?>)" class="btn btn-sm btn-danger">Delete</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- COUNTERS TAB -->
                    <div id="tab-counters" class="tab-content">
                        <div class="flex justify-between items-center mb-6">
                            <h3>Counter Management</h3>
                            <button onclick="openCounterModal()" class="btn btn-primary">+ Add Counter</button>
                        </div>
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 text-gray-500 text-sm">
                                    <th class="pb-3">Name</th>
                                    <th class="pb-3">Prefix</th>
                                    <th class="pb-3">Description</th>
                                    <th class="pb-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($counters as $c): ?>
                                <tr class="border-b border-gray-100">
                                    <td class="py-3 font-bold"><?= htmlspecialchars($c['name']) ?></td>
                                    <td class="py-3"><span class="badge badge-primary"><?= $c['prefix'] ?></span></td>
                                    <td class="py-3 text-gray-500"><?= htmlspecialchars($c['description']) ?></td>
                                    <td class="py-3 text-right">
                                        <button onclick='editCounter(<?= json_encode($c) ?>)' class="btn btn-sm btn-secondary">Edit</button>
                                        <button onclick="deleteItem('counter', <?= $c['id'] ?>)" class="btn btn-sm btn-danger">Delete</button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- PRIORITIES TAB -->
                    <div id="tab-priorities" class="tab-content">
                        <div class="flex justify-between items-center mb-6">
                            <h3>Priority Levels</h3>
                            <button onclick="openPriorityModal()" class="btn btn-primary">+ Add Priority</button>
                        </div>
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 text-gray-500 text-sm">
                                    <th class="pb-3">Name</th>
                                    <th class="pb-3">Level (1=Highest)</th>
                                    <th class="pb-3">Color</th>
                                    <th class="pb-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($priorities as $p): ?>
                                <tr class="border-b border-gray-100">
                                    <td class="py-3 font-bold"><?= htmlspecialchars($p['name']) ?></td>
                                    <td class="py-3"><?= $p['level'] ?></td>
                                    <td class="py-3">
                                        <div class="flex items-center gap-2">
                                            <div style="width: 20px; height: 20px; background: <?= $p['color_code'] ?>; border-radius: 4px;"></div>
                                            <?= $p['color_code'] ?>
                                        </div>
                                    </td>
                                    <td class="py-3 text-right">
                                        <button onclick='editPriority(<?= json_encode($p) ?>)' class="btn btn-sm btn-secondary">Edit</button>
                                        <button onclick="deleteItem('priority', <?= $p['id'] ?>)" class="btn btn-sm btn-danger">Delete</button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- MODALS -->
    <!-- User Modal -->
    <div id="user-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="card p-6 w-full max-w-md animate-fade-in">
            <h3 class="mb-4" id="user-modal-title">Add User</h3>
            <form id="user-form" onsubmit="saveUser(event)">
                <input type="hidden" name="id" id="user-id">
                <div class="input-group">
                    <label class="input-label">Username</label>
                    <input type="text" name="username" id="user-username" class="input-field" required>
                </div>
                <div class="input-group">
                    <label class="input-label">Full Name</label>
                    <input type="text" name="full_name" id="user-fullname" class="input-field" required>
                </div>
                <div class="input-group">
                    <label class="input-label">Email</label>
                    <input type="email" name="email" id="user-email" class="input-field" required>
                </div>
                <div class="input-group">
                    <label class="input-label">Role</label>
                    <select name="role" id="user-role" class="input-field">
                        <option value="OPERATOR">Operator</option>
                        <option value="ADMIN">Admin</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label">Status</label>
                    <select name="is_active" id="user-active" class="input-field">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label">Password <span class="text-sm text-gray font-normal">(Leave blank to keep current)</span></label>
                    <input type="password" name="password" id="user-password" class="input-field">
                </div>
                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" onclick="closeModal('user-modal')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Counter Modal -->
    <div id="counter-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="card p-6 w-full max-w-md animate-fade-in">
            <h3 class="mb-4" id="counter-modal-title">Add Counter</h3>
            <form id="counter-form" onsubmit="saveCounter(event)">
                <input type="hidden" name="id" id="counter-id">
                <div class="input-group">
                    <label class="input-label">Name</label>
                    <input type="text" name="name" id="counter-name" class="input-field" required>
                </div>
                <div class="input-group">
                    <label class="input-label">Prefix</label>
                    <input type="text" name="prefix" id="counter-prefix" class="input-field" maxlength="2" required>
                </div>
                <div class="input-group">
                    <label class="input-label">Description</label>
                    <textarea name="description" id="counter-desc" class="input-field" rows="3"></textarea>
                </div>
                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" onclick="closeModal('counter-modal')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Priority Modal -->
    <div id="priority-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="card p-6 w-full max-w-md animate-fade-in">
            <h3 class="mb-4" id="priority-modal-title">Add Priority</h3>
            <form id="priority-form" onsubmit="savePriority(event)">
                <input type="hidden" name="id" id="priority-id">
                <div class="input-group">
                    <label class="input-label">Name</label>
                    <input type="text" name="name" id="priority-name" class="input-field" required>
                </div>
                <div class="input-group">
                    <label class="input-label">Level (1 = Highest)</label>
                    <input type="number" name="level" id="priority-level" class="input-field" required min="1">
                </div>
                <div class="input-group">
                    <label class="input-label">Color Code</label>
                    <input type="color" name="color_code" id="priority-color" class="input-field" style="height: 50px;">
                </div>
                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" onclick="closeModal('priority-modal')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script src="public/js/app.js"></script>
    <script>
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            
            document.getElementById('tab-' + tabName).classList.add('active');
            event.target.classList.add('active');
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        // --- USER FUNCTIONS ---
        function openUserModal() {
            document.getElementById('user-form').reset();
            document.getElementById('user-id').value = '';
            document.getElementById('user-modal-title').innerText = 'Add User';
            document.getElementById('user-modal').style.display = 'flex';
        }
        function editUser(user) {
            openUserModal();
            document.getElementById('user-modal-title').innerText = 'Edit User';
            document.getElementById('user-id').value = user.id;
            document.getElementById('user-username').value = user.username;
            document.getElementById('user-fullname').value = user.full_name;
            document.getElementById('user-email').value = user.email;
            document.getElementById('user-role').value = user.role;
            document.getElementById('user-active').value = user.is_active;
        }
        async function saveUser(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());
            try {
                const res = await apiRequest('api/settings_action.php', 'POST', { action: 'save_user', data: data });
                if(res.success) location.reload();
            } catch(err) { showToast(err.message, 'error'); }
        }

        // --- COUNTER FUNCTIONS ---
        function openCounterModal() {
            document.getElementById('counter-form').reset();
            document.getElementById('counter-id').value = '';
            document.getElementById('counter-modal-title').innerText = 'Add Counter';
            document.getElementById('counter-modal').style.display = 'flex';
        }
        function editCounter(c) {
            openCounterModal();
            document.getElementById('counter-modal-title').innerText = 'Edit Counter';
            document.getElementById('counter-id').value = c.id;
            document.getElementById('counter-name').value = c.name;
            document.getElementById('counter-prefix').value = c.prefix;
            document.getElementById('counter-desc').value = c.description;
        }
        async function saveCounter(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());
            try {
                const res = await apiRequest('api/settings_action.php', 'POST', { action: 'save_counter', data: data });
                if(res.success) location.reload();
            } catch(err) { showToast(err.message, 'error'); }
        }

        // --- PRIORITY FUNCTIONS ---
        function openPriorityModal() {
            document.getElementById('priority-form').reset();
            document.getElementById('priority-id').value = '';
            document.getElementById('priority-modal-title').innerText = 'Add Priority';
            document.getElementById('priority-modal').style.display = 'flex';
        }
        function editPriority(p) {
            openPriorityModal();
            document.getElementById('priority-modal-title').innerText = 'Edit Priority';
            document.getElementById('priority-id').value = p.id;
            document.getElementById('priority-name').value = p.name;
            document.getElementById('priority-level').value = p.level;
            document.getElementById('priority-color').value = p.color_code;
        }
        async function savePriority(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());
            try {
                const res = await apiRequest('api/settings_action.php', 'POST', { action: 'save_priority', data: data });
                if(res.success) location.reload();
            } catch(err) { showToast(err.message, 'error'); }
        }

        // --- COMMON DELETE ---
        async function deleteItem(type, id) {
            if(!confirm('Are you sure? This cannot be undone.')) return;
            try {
                const res = await apiRequest('api/settings_action.php', 'POST', { action: 'delete_' + type, id: id });
                if(res.success) location.reload();
            } catch(err) { showToast(err.message, 'error'); }
        }
    </script>
</body>
</html>

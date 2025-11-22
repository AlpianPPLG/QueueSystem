<?php
session_start();
require_once 'config/database.php';
require_once 'src/helpers.php';

requireAuth();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    try {
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, password_hash = ? WHERE id = ?");
            $stmt->execute([$full_name, $email, $hash, $user_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
            $stmt->execute([$full_name, $email, $user_id]);
        }
        
        // Update session
        $_SESSION['full_name'] = $full_name;
        $success = "Profile updated successfully!";
    } catch (PDOException $e) {
        $error = "Error updating profile: " . $e->getMessage();
    }
}

// Fetch current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Q-Lite Pro</title>
    <link rel="stylesheet" href="public/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard-layout">
        <?php include 'src/views/partials/sidebar.php'; ?>

        <main class="main-content">
            <?php 
            $page_title = 'My Profile';
            include 'src/views/partials/header.php'; 
            ?>

            <div class="max-w-xl mx-auto">
                <div class="card p-8">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-20 h-20 bg-primary rounded-full flex items-center justify-center text-3xl text-white font-bold">
                            <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                        </div>
                        <div>
                            <h2 class="m-0"><?= htmlspecialchars($user['full_name']) ?></h2>
                            <p class="text-gray"><?= $user['role'] ?></p>
                        </div>
                    </div>

                    <?php if ($success): ?>
                        <div class="bg-green-100 text-green-800 p-4 rounded mb-4"><?= $success ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="bg-red-100 text-red-800 p-4 rounded mb-4"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="input-group">
                            <label class="input-label">Username</label>
                            <input type="text" value="<?= htmlspecialchars($user['username']) ?>" class="input-field bg-gray-100" disabled>
                            <p class="text-xs text-gray mt-1">Username cannot be changed.</p>
                        </div>
                        
                        <div class="input-group">
                            <label class="input-label">Full Name</label>
                            <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" class="input-field" required>
                        </div>

                        <div class="input-group">
                            <label class="input-label">Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="input-field" required>
                        </div>

                        <div class="input-group">
                            <label class="input-label">New Password</label>
                            <input type="password" name="password" class="input-field" placeholder="Leave blank to keep current password">
                        </div>

                        <div class="mt-8 flex justify-end">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

<!-- src/views/partials/header.php -->
<header class="dashboard-header">
    <div class="header-left">
        <h1 class="page-title"><?= $page_title ?? 'Dashboard' ?></h1>
        <p class="page-subtitle">Welcome back, <?= htmlspecialchars($_SESSION['full_name']) ?></p>
    </div>
    
    <div class="header-right">
        <?php if (isset($my_counter) && $my_counter): ?>
        <div class="counter-badge">
            <span class="badge-icon">🎯</span>
            <div class="badge-content">
                <div class="badge-label">Active Counter</div>
                <div class="badge-value"><?= htmlspecialchars($my_counter['name']) ?> (<?= htmlspecialchars($my_counter['prefix']) ?>)</div>
            </div>
        </div>
        <?php elseif (isset($show_counter_status) && $show_counter_status): ?>
        <div class="counter-badge counter-badge-warning">
            <span class="badge-icon">⚠️</span>
            <div class="badge-content">
                <div class="badge-label">Status</div>
                <div class="badge-value">No Counter Assigned</div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="header-actions">
            <div class="current-time" id="current-time"></div>
        </div>
    </div>
</header>

<style>
.dashboard-header {
    background: white;
    padding: 2rem;
    border-radius: 16px;
    margin-bottom: 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    flex-wrap: wrap;
    gap: 1.5rem;
}

.header-left {
    flex: 1;
    min-width: 250px;
}

.page-title {
    font-size: 2rem;
    font-weight: 800;
    color: #1a202c;
    margin: 0 0 0.25rem 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.page-subtitle {
    color: #718096;
    font-size: 0.95rem;
    margin: 0;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.counter-badge {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.5rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    color: white;
}

.counter-badge-warning {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}

.badge-icon {
    font-size: 1.75rem;
}

.badge-label {
    font-size: 0.75rem;
    opacity: 0.9;
    font-weight: 500;
}

.badge-value {
    font-size: 1rem;
    font-weight: 700;
}

.current-time {
    font-size: 1.125rem;
    font-weight: 600;
    color: #4a5568;
    font-variant-numeric: tabular-nums;
}

@media (max-width: 768px) {
    .dashboard-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .header-right {
        width: 100%;
        flex-direction: column;
        align-items: stretch;
    }
    
    .counter-badge {
        width: 100%;
    }
}
</style>

<script>
// Update time
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('en-US', { 
        hour: '2-digit', 
        minute: '2-digit',
        second: '2-digit',
        hour12: false 
    });
    const dateString = now.toLocaleDateString('en-US', { 
        weekday: 'short', 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
    });
    const timeEl = document.getElementById('current-time');
    if (timeEl) {
        timeEl.innerHTML = `<div style="font-size: 0.75rem; color: #a0aec0;">${dateString}</div><div>${timeString}</div>`;
    }
}
updateTime();
setInterval(updateTime, 1000);
</script>

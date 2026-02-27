<?php
$page_title = "Dashboard";
require_once '../includes/auth_check.php';
require_once '../config/db.php';
include '../includes/header.php';

// Fetch User Stats
$user_id = $_SESSION['user_id'];

// Total Social Accounts
$stmt = $pdo->prepare("SELECT COUNT(*) FROM social_accounts WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_accounts = $stmt->fetchColumn();

// Total Content
$stmt = $pdo->prepare("SELECT COUNT(*) FROM contents WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_content = $stmt->fetchColumn();

// Total Messages (for this demo user, maybe system-wide or user-specific if we had a mailbox)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM messages"); // Simplified
$total_messages = $stmt->fetchColumn();
?>

<div class="dashboard-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div style="margin-bottom: 2rem;">
            <p style="text-transform: uppercase; font-size: 0.75rem; color: var(--text-muted); font-weight: 600; letter-spacing: 0.05em; margin-bottom: 1rem;">Main Menu</p>
            <a href="dashboard.php" class="sidebar-link active"><i class="fas fa-home"></i> Overview</a>
            <a href="manage_social.php" class="sidebar-link"><i class="fas fa-share-nodes"></i> Social Accounts</a>
            <a href="manage_content.php" class="sidebar-link"><i class="fas fa-file-lines"></i> My Content</a>
        </div>
        <div style="margin-bottom: 2rem;">
            <p style="text-transform: uppercase; font-size: 0.75rem; color: var(--text-muted); font-weight: 600; letter-spacing: 0.05em; margin-bottom: 1rem;">Account</p>
            <a href="profile.php" class="sidebar-link"><i class="fas fa-user-gear"></i> Profile Settings</a>
            <a href="../auth/logout.php" class="sidebar-link" style="color: var(--accent-color);"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>

        <!-- Dark Mode Toggle -->
        <div style="position: absolute; bottom: 2rem; left: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-sun"></i>
            <label class="switch" style="position: relative; display: inline-block; width: 40px; height: 20px;">
                <input type="checkbox" id="theme-toggle" style="opacity: 0; width: 0; height: 0;">
                <span class="slider" style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 20px;"></span>
            </label>
            <i class="fas fa-moon"></i>
        </div>
    </aside>

    <!-- Main Content -->
    <main style="padding: 2rem; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="font-size: 1.8rem; margin-bottom: 0.25rem;">Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>! 🚀</h1>
                <p style="color: var(--text-muted);">Welcome back to your creator command center.</p>
            </div>
            <a href="add_content.php" class="btn btn-primary"><i class="fas fa-plus"></i> New Post</a>
        </div>

        <!-- Stats Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Social Accounts</p>
                        <h2 style="font-size: 2rem;"><?php echo $total_accounts; ?></h2>
                    </div>
                    <i class="fas fa-link" style="font-size: 1.5rem; color: var(--primary-color); opacity: 0.5;"></i>
                </div>
            </div>
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">Content Items</p>
                        <h2 style="font-size: 2rem;"><?php echo $total_content; ?></h2>
                    </div>
                    <i class="fas fa-photo-video" style="font-size: 1.5rem; color: var(--secondary-color); opacity: 0.5;"></i>
                </div>
            </div>
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="color: var(--text-muted); font-size: 0.875rem; font-weight: 500;">System Messages</p>
                        <h2 style="font-size: 2rem;"><?php echo $total_messages; ?></h2>
                    </div>
                    <i class="fas fa-envelope-open-text" style="font-size: 1.5rem; color: var(--accent-color); opacity: 0.5;"></i>
                </div>
            </div>
        </div>

        <!-- Analytics Chart -->
        <div class="card" style="margin-bottom: 2rem;">
            <h3 style="margin-bottom: 1.5rem;">Engagement Growth</h3>
            <div style="height: 300px; position: relative;">
                <canvas id="analyticsChart"></canvas>
            </div>
        </div>
    </main>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('analyticsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Follower Growth',
                data: [1200, 1900, 3000, 5000, 4800, 7500],
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Post Impressions',
                data: [5000, 7000, 6500, 12000, 15000, 18000],
                borderColor: '#a855f7',
                backgroundColor: 'rgba(168, 85, 247, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>

<style>
/* Slider styles for dark mode toggle */
.slider:before {
  position: absolute;
  content: "";
  height: 14px;
  width: 14px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: .4s;
  border-radius: 50%;
}
input:checked + .slider {
  background-color: var(--primary-color);
}
input:checked + .slider:before {
  transform: translateX(20px);
}
</style>

<?php include '../includes/footer.php'; ?>

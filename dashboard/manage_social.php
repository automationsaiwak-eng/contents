<?php
$page_title = "Manage Social Accounts";
require_once '../includes/auth_check.php';
require_once '../config/db.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM social_accounts WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    header("Location: manage_social.php");
    exit();
}

// Fetch Accounts
$stmt = $pdo->prepare("SELECT * FROM social_accounts WHERE user_id = ? ORDER BY platform ASC");
$stmt->execute([$user_id]);
$accounts = $stmt->fetchAll();
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <a href="dashboard.php" class="sidebar-link"><i class="fas fa-home"></i> Overview</a>
        <a href="manage_social.php" class="sidebar-link active"><i class="fas fa-share-nodes"></i> Social Accounts</a>
        <a href="manage_content.php" class="sidebar-link"><i class="fas fa-file-lines"></i> My Content</a>
        <a href="profile.php" class="sidebar-link"><i class="fas fa-user-gear"></i> Profile</a>
    </aside>

    <main style="padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Connect Your Platforms</h1>
            <a href="add_social.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Account</a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
            <?php if (empty($accounts)): ?>
                <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 4rem;">
                    <i class="fas fa-plug" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1.5rem;"></i>
                    <h3>No accounts connected yet</h3>
                    <p style="color: var(--text-muted); margin-bottom: 2rem;">Connect your social media platforms to start tracking engagement.</p>
                    <a href="add_social.php" class="btn btn-primary">Connect Now</a>
                </div>
            <?php else: ?>
                <?php foreach ($accounts as $acc): ?>
                    <div class="card">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                            <div style="width: 40px; height: 40px; background: var(--primary-color); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <?php
                                $icon = "fa-hashtag";
                                if ($acc['platform'] == 'YouTube') $icon = "fa-youtube";
                                if ($acc['platform'] == 'Instagram') $icon = "fa-instagram";
                                if ($acc['platform'] == 'TikTok') $icon = "fa-tiktok";
                                if ($acc['platform'] == 'Twitter') $icon = "fa-twitter";
                                if ($acc['platform'] == 'Facebook') $icon = "fa-facebook";
                                if ($acc['platform'] == 'LinkedIn') $icon = "fa-linkedin";
                                ?>
                                <i class="fab <?php echo $icon; ?>"></i>
                            </div>
                            <div>
                                <h4 style="margin: 0;"><?php echo htmlspecialchars($acc['platform']); ?></h4>
                                <p style="margin: 0; font-size: 0.875rem; color: var(--text-muted);"><?php echo htmlspecialchars($acc['account_handle']); ?></p>
                            </div>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <p style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Followers</p>
                            <h3 style="margin: 0;"><?php echo number_format($acc['follower_count']); ?></h3>
                        </div>

                        <div style="display: flex; gap: 0.5rem;">
                            <a href="<?php echo htmlspecialchars($acc['account_link']); ?>" target="_blank" class="btn btn-outline" style="flex: 1; padding: 0.5rem; font-size: 0.875rem; text-align: center;">View Profile</a>
                            <a href="?delete=<?php echo $acc['id']; ?>" class="btn btn-outline" style="color: var(--accent-color); border-color: var(--accent-color); padding: 0.5rem;" onclick="return confirm('Are you sure you want to disconnect this account?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

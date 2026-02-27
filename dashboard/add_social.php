<?php
$page_title = "Add Social Account";
require_once '../includes/auth_check.php';
require_once '../config/db.php';
include '../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $platform = $_POST['platform'];
    $handle = trim($_POST['account_handle']);
    $link = trim($_POST['account_link']);
    $followers = (int)$_POST['follower_count'];
    $user_id = $_SESSION['user_id'];

    if ($platform && $handle) {
        $stmt = $pdo->prepare("INSERT INTO social_accounts (user_id, platform, account_handle, account_link, follower_count) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$user_id, $platform, $handle, $link, $followers])) {
            $success = "Account added successfully! <a href='manage_social.php'>Manage Accounts</a>";
        } else {
            $error = "Failed to add account. Please try again.";
        }
    } else {
        $error = "Please fill in required fields.";
    }
}
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <!-- Reusing sidebar for consistency -->
        <a href="dashboard.php" class="sidebar-link"><i class="fas fa-home"></i> Overview</a>
        <a href="manage_social.php" class="sidebar-link active"><i class="fas fa-share-nodes"></i> Social Accounts</a>
        <a href="manage_content.php" class="sidebar-link"><i class="fas fa-file-lines"></i> My Content</a>
        <a href="profile.php" class="sidebar-link"><i class="fas fa-user-gear"></i> Profile</a>
    </aside>

    <main style="padding: 2rem;">
        <div style="max-width: 600px;">
            <h1 style="margin-bottom: 2rem;">Add New Social Account</h1>

            <?php if ($error): ?>
                <div style="background: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1rem;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div style="background: #dcfce7; color: #15803d; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1rem;">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <form action="" method="POST">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem;">Platform</label>
                        <select name="platform" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main);">
                            <option value="YouTube">YouTube</option>
                            <option value="Instagram">Instagram</option>
                            <option value="TikTok">TikTok</option>
                            <option value="Twitter">Twitter</option>
                            <option value="Facebook">Facebook</option>
                            <option value="LinkedIn">LinkedIn</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem;">Account Handle (e.g., @username)</label>
                        <input type="text" name="account_handle" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main);">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem;">Profile Link (Optional)</label>
                        <input type="url" name="account_link" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main);">
                    </div>
                    <div style="margin-bottom: 2rem;">
                        <label style="display: block; margin-bottom: 0.5rem;">Follower Count</label>
                        <input type="number" name="follower_count" value="0" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main);">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Add Account</button>
                </form>
            </div>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

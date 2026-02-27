<?php
$page_title = "Profile Settings";
require_once '../includes/auth_check.php';
require_once '../config/db.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Fetch Current Info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $bio = trim($_POST['bio']);
    
    // Simple update logic
    $stmt = $pdo->prepare("UPDATE users SET email = ?, bio = ? WHERE id = ?");
    if ($stmt->execute([$email, $bio, $user_id])) {
        $success = "Profile updated successfully!";
        // Refresh local data
        $user['email'] = $email;
        $user['bio'] = $bio;
    } else {
        $error = "Failed to update profile.";
    }
}
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <a href="dashboard.php" class="sidebar-link"><i class="fas fa-home"></i> Overview</a>
        <a href="manage_social.php" class="sidebar-link"><i class="fas fa-share-nodes"></i> Social Accounts</a>
        <a href="manage_content.php" class="sidebar-link"><i class="fas fa-file-lines"></i> My Content</a>
        <a href="profile.php" class="sidebar-link active"><i class="fas fa-user-gear"></i> Profile</a>
    </aside>

    <main style="padding: 2rem;">
        <div style="max-width: 600px;">
            <h1 style="margin-bottom: 2rem;">Profile Settings</h1>

            <?php if ($success): ?>
                <div style="background: #dcfce7; color: #15803d; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1rem;">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border-color);">
                    <div style="width: 80px; height: 80px; background: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white;">
                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                    </div>
                    <div>
                        <h2 style="margin: 0;"><?php echo htmlspecialchars($user['username']); ?></h2>
                        <p style="color: var(--text-muted);">Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                    </div>
                </div>

                <form action="" method="POST">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main);">
                    </div>
                    <div style="margin-bottom: 2rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Short Bio</label>
                        <textarea name="bio" rows="4" placeholder="Tell us about your content..." style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main); font-family: inherit;"><?php echo htmlspecialchars($user['bio']); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Save Changes</button>
                </form>
            </div>

            <div class="card" style="margin-top: 2rem; border-color: rgba(244, 63, 94, 0.2);">
                <h3 style="color: var(--accent-color); margin-bottom: 1rem;">Danger Zone</h3>
                <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 1.5rem;">Once you delete your account, there is no going back. Please be certain.</p>
                <button class="btn btn-outline" style="color: var(--accent-color); border-color: var(--accent-color);">Delete Account</button>
            </div>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

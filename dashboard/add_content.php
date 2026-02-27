<?php
$page_title = "Create Content";
require_once '../includes/auth_check.php';
require_once '../config/db.php';
include '../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];
    $platform = $_POST['platform'];
    $user_id = $_SESSION['user_id'];
    
    // File Upload Handling
    $media_path = '';
    $media_type = 'text';

    if (isset($_FILES['media']) && $_FILES['media']['error'] == 0) {
        $target_dir = "../uploads/media/";
        $file_name = time() . "_" . basename($_FILES["media"]["name"]);
        $target_file = $target_dir . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Basic Validation
        $allowed_images = ['jpg', 'png', 'jpeg', 'gif'];
        $allowed_videos = ['mp4', 'mov', 'avi'];

        if (in_array($file_type, $allowed_images)) {
            $media_type = 'image';
        } elseif (in_array($file_type, $allowed_videos)) {
            $media_type = 'video';
        }

        if (move_uploaded_file($_FILES["media"]["tmp_name"], $target_file)) {
            $media_path = 'uploads/media/' . $file_name;
        } else {
            $error = "Error uploading file.";
        }
    }

    if (!$error && $title) {
        $stmt = $pdo->prepare("INSERT INTO contents (user_id, title, description, media_path, media_type, status, platform) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$user_id, $title, $description, $media_path, $media_type, $status, $platform])) {
            $success = "Content added successfully! <a href='manage_content.php'>Manage Content</a>";
        } else {
            $error = "Failed to save content.";
        }
    }
}
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <a href="dashboard.php" class="sidebar-link"><i class="fas fa-home"></i> Overview</a>
        <a href="manage_social.php" class="sidebar-link"><i class="fas fa-share-nodes"></i> Social Accounts</a>
        <a href="manage_content.php" class="sidebar-link active"><i class="fas fa-file-lines"></i> My Content</a>
        <a href="profile.php" class="sidebar-link"><i class="fas fa-user-gear"></i> Profile</a>
    </aside>

    <main style="padding: 2rem;">
        <div style="max-width: 700px;">
            <h1 style="margin-bottom: 2rem;">Create New Content</h1>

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
                <form action="" method="POST" enctype="multipart/form-data">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem;">Post Title</label>
                        <input type="text" name="title" required placeholder="e.g., Summer Vlog #1" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main);">
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem;">Caption / Description</label>
                        <textarea name="description" rows="4" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main); font-family: inherit;"></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem;">Platform</label>
                            <select name="platform" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main);">
                                <option value="General">General</option>
                                <option value="YouTube">YouTube</option>
                                <option value="Instagram">Instagram</option>
                                <option value="TikTok">TikTok</option>
                                <option value="Twitter">Twitter</option>
                            </select>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem;">Status</label>
                            <select name="status" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main);">
                                <option value="draft">Draft</option>
                                <option value="scheduled">Scheduled</option>
                                <option value="published">Published</option>
                            </select>
                        </div>
                    </div>

                    <div style="margin-bottom: 2rem;">
                        <label style="display: block; margin-bottom: 0.5rem;">Media Upload (Image or Video)</label>
                        <input type="file" name="media" accept="image/*,video/*" style="width: 100%; padding: 0.75rem; border: 1px dashed var(--primary-color); border-radius: var(--radius-md); background: rgba(99, 102, 241, 0.05);">
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">Create Post</button>
                </form>
            </div>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

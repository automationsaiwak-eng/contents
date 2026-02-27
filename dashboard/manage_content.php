<?php
$page_title = "Manage Content";
require_once '../includes/auth_check.php';
require_once '../config/db.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];

// Handle Search and Filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$platform_filter = isset($_GET['platform']) ? $_GET['platform'] : '';

$query = "SELECT * FROM contents WHERE user_id = :user_id";
$params = [':user_id' => $user_id];

if ($search) {
    $query .= " AND (title LIKE :search OR description LIKE :search)";
    $params[':search'] = "%$search%";
}

if ($platform_filter && $platform_filter != 'All') {
    $query .= " AND platform = :platform";
    $params[':platform'] = $platform_filter;
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$contents = $stmt->fetchAll();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$GET['delete'];
    // In real app, also delete the file from server
    $stmt = $pdo->prepare("DELETE FROM contents WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    header("Location: manage_content.php");
    exit();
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
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>My Content Library</h1>
            <a href="add_content.php" class="btn btn-primary"><i class="fas fa-plus"></i> New Post</a>
        </div>

        <!-- Filters -->
        <div class="card" style="margin-bottom: 2.5rem; padding: 1.5rem;">
            <form action="" method="GET" style="display: flex; gap: 1rem; align-items: flex-end;">
                <div style="flex: 1;">
                    <label style="display: block; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--text-muted);">Search</label>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search titles or captions..." style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main);">
                </div>
                <div style="width: 180px;">
                    <label style="display: block; font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--text-muted);">Platform</label>
                    <select name="platform" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main);">
                        <option value="All">All Platforms</option>
                        <option value="YouTube" <?php if($platform_filter == 'YouTube') echo 'selected'; ?>>YouTube</option>
                        <option value="Instagram" <?php if($platform_filter == 'Instagram') echo 'selected'; ?>>Instagram</option>
                        <option value="TikTok" <?php if($platform_filter == 'TikTok') echo 'selected'; ?>>TikTok</option>
                        <option value="Twitter" <?php if($platform_filter == 'Twitter') echo 'selected'; ?>>Twitter</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="padding: 0.6rem 1.5rem;">Filter</button>
                <a href="manage_content.php" class="btn btn-outline" style="padding: 0.6rem 1rem;">Reset</a>
            </form>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2rem;">
            <?php if (empty($contents)): ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 5rem 0;">
                    <i class="fas fa-folder-open" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                    <p style="color: var(--text-muted);">No content found matching your filters.</p>
                </div>
            <?php else: ?>
                <?php foreach ($contents as $item): ?>
                    <div class="card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
                        <?php if ($item['media_path']): ?>
                            <div style="height: 200px; background: #000; display: flex; align-items: center; justify-content: center; position: relative;">
                                <?php if ($item['media_type'] == 'image'): ?>
                                    <img src="../<?php echo $item['media_path']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <div style="text-align: center; color: white;">
                                        <i class="fas fa-video" style="font-size: 2rem;"></i>
                                        <p style="font-size: 0.75rem; margin-top: 0.5rem;">Video Content</p>
                                    </div>
                                <?php endif; ?>
                                <div style="position: absolute; top: 1rem; right: 1rem; background: rgba(0,0,0,0.6); color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem;">
                                    <?php echo ucfirst($item['status']); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div style="padding: 1.5rem; flex: 1;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                                <h3 style="font-size: 1.1rem; margin: 0;"><?php echo htmlspecialchars($item['title']); ?></h3>
                                <span style="font-size: 0.75rem; color: var(--primary-color); font-weight: 600;"><?php echo $item['platform']; ?></span>
                            </div>
                            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars($item['description']); ?>
                            </p>
                            
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-size: 0.8rem; color: var(--text-muted);"><i class="far fa-calendar"></i> <?php echo date('M d, Y', strtotime($item['created_at'])); ?></span>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;"><i class="fas fa-edit"></i></button>
                                    <a href="?delete=<?php echo $item['id']; ?>" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; color: var(--accent-color); border-color: var(--accent-color);" onclick="return confirm('Delete this post?')"><i class="fas fa-trash"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

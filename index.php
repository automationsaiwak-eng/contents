<?php
$page_title = "Home";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero container">
    <div class="hero-content reveal">
        <h1>Empower Your <br>Creative Journey</h1>
        <p>Manage all your social media accounts and content from one central, beautiful dashboard. Built for creators by creators.</p>
        <div class="hero-btns">
            <a href="auth/register.php" class="btn btn-primary">Get Started Free</a>
            <a href="#about" class="btn btn-outline" style="margin-left: 1rem;">Learn More</a>
        </div>
    </div>
    <div class="hero-image reveal" style="flex: 1; display: flex; justify-content: center;">
        <img src="https://cdni.iconscout.com/illustration/premium/thumb/content-creator-illustration-download-in-svg-png-gif-formats--social-media-influencer-sharing-digital-pack-people-illustrations-5211244.png" alt="Content Creator Illustration" style="width: 100%; max-width: 500px;">
    </div>
</section>

<!-- About Preview Section -->
<section id="about" class="section reveal" style="background: var(--card-bg); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
    <div class="container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
        <div>
            <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem;">Why CreatorHub?</h2>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">We know that managing multiple platforms can be overwhelming. CreatorHub simplifies your workflow by providing a unified interface for your content strategy.</p>
            <ul style="margin-bottom: 2rem;">
                <li style="margin-bottom: 1rem;"><i class="fas fa-check-circle" style="color: var(--primary-color);"></i> Unified Social Dashboard</li>
                <li style="margin-bottom: 1rem;"><i class="fas fa-check-circle" style="color: var(--primary-color);"></i> Intuitive Content Management</li>
                <li style="margin-bottom: 1rem;"><i class="fas fa-check-circle" style="color: var(--primary-color);"></i> Detailed Analytics & Insights</li>
            </ul>
            <a href="about.php" class="btn btn-outline">Read Our Story</a>
        </div>
        <div>
           <div class="card" style="text-align: center;">
               <i class="fas fa-chart-line" style="font-size: 3rem; color: var(--secondary-color); margin-bottom: 1rem;"></i>
               <h3>Scale Faster</h3>
               <p>Use our data-driven tools to understand what works and what doesn't.</p>
           </div>
        </div>
    </div>
</section>

<!-- Features / Services -->
<section class="section container">
    <h2 style="text-align: center; margin-bottom: 3rem; font-size: 2.5rem;">Our Features</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
        <div class="card reveal">
            <div style="width: 50px; height: 50px; background: rgba(99, 102, 241, 0.1); display: flex; align-items: center; justify-content: center; border-radius: 12px; margin-bottom: 1.5rem;">
                <i class="fas fa-share-nodes" style="color: var(--primary-color); font-size: 1.5rem;"></i>
            </div>
            <h3>Multi-Platform Sync</h3>
            <p style="color: var(--text-muted);">Connect YouTube, Instagram, and more to see all your accounts in one place.</p>
        </div>
        <div class="card reveal">
            <div style="width: 50px; height: 50px; background: rgba(168, 85, 247, 0.1); display: flex; align-items: center; justify-content: center; border-radius: 12px; margin-bottom: 1.5rem;">
                <i class="fas fa-calendar-check" style="color: var(--secondary-color); font-size: 1.5rem;"></i>
            </div>
            <h3>Content Scheduling</h3>
            <p style="color: var(--text-muted);">Plan your posts ahead of time and stay consistent without the stress.</p>
        </div>
        <div class="card reveal">
            <div style="width: 50px; height: 50px; background: rgba(244, 63, 94, 0.1); display: flex; align-items: center; justify-content: center; border-radius: 12px; margin-bottom: 1.5rem;">
                <i class="fas fa-shield-halved" style="color: var(--accent-color); font-size: 1.5rem;"></i>
            </div>
            <h3>Secure & Private</h3>
            <p style="color: var(--text-muted);">Your data is encrypted and secure. We prioritize your privacy above all.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<?php
$page_title = "Contact Us";
include 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if ($name && $email && $message) {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $success = "Your message has been sent successfully!";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}
?>

<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem;">
            <div class="reveal">
                <h1 style="font-size: 2.5rem; margin-bottom: 1.5rem;">Get in <span style="color: var(--primary-color);">Touch</span></h1>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">Have questions or feedback? We'd love to hear from you. Fill out the form and our team will get back to you within 24 hours.</p>
                
                <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
                    <i class="fas fa-envelope" style="color: var(--primary-color);"></i>
                    <span>support@creatorhub.com</span>
                </div>
                <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
                    <i class="fas fa-location-dot" style="color: var(--primary-color);"></i>
                    <span>123 Creator Lane, Digital City, DC</span>
                </div>
            </div>

            <div class="card reveal">
                <?php if ($success): ?>
                    <div style="background: #dcfce7; color: #15803d; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1rem;">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div style="background: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1rem;">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="needs-validation">
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem;">Name</label>
                        <input type="text" name="name" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main);">
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem;">Email</label>
                        <input type="email" name="email" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main);">
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem;">Subject</label>
                        <input type="text" name="subject" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main);">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem;">Message</label>
                        <textarea name="message" required rows="5" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); background: var(--bg-color); color: var(--text-main); font-family: inherit;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

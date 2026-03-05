<?php
session_start();

// Initialize session variables
if (!isset($_SESSION['uploaded_files'])) {
    $_SESSION['uploaded_files'] = [];
}

// Get success/error messages
$message = '';
$message_type = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dark Mode Image Gallery</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1><i class="fas fa-images"></i> Dark Mode Image Gallery</h1>
            <p>Upload and manage your images in style</p>
        </header>

        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <main class="main-content">
            <section class="upload-section">
                <div class="upload-card">
                    <h2><i class="fas fa-cloud-upload-alt"></i> Upload Image</h2>
                    <form action="upload.php" method="POST" enctype="multipart/form-data" class="upload-form">
                        <div class="file-input-wrapper">
                            <input type="file" name="image" id="image" accept="image/*" required>
                            <label for="image" class="file-input-label">
                                <i class="fas fa-image"></i>
                                <span>Choose an image</span>
                            </label>
                        </div>
                        
                        <div class="file-info">
                            <p><i class="fas fa-info-circle"></i> Accepted formats: JPG, PNG, GIF, WebP</p>
                            <p><i class="fas fa-weight"></i> Maximum size: 5MB</p>
                        </div>
                        
                        <button type="submit" class="upload-btn">
                            <i class="fas fa-upload"></i>
                            Upload Image
                        </button>
                    </form>
                </div>
            </section>

            <section class="stats-section">
                <div class="stats-grid">
                    <div class="stat-card">
                        <i class="fas fa-images"></i>
                        <div class="stat-info">
                            <h3><?php echo count($_SESSION['uploaded_files']); ?></h3>
                            <p>Total Images</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-hdd"></i>
                        <div class="stat-info">
                            <h3><?php 
                                $total_size = 0;
                                foreach ($_SESSION['uploaded_files'] as $file) {
                                    if (file_exists('uploads/' . $file)) {
                                        $total_size += filesize('uploads/' . $file);
                                    }
                                }
                                echo round($total_size / 1024 / 1024, 2);
                            ?> MB</h3>
                            <p>Total Size</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="action-section">
                <div class="action-buttons">
                    <a href="gallery.php" class="btn-primary">
                        <i class="fas fa-th"></i>
                        View Gallery
                    </a>
                    <?php if (count($_SESSION['uploaded_files']) > 0): ?>
                        <a href="clear_gallery.php" class="btn-secondary" onclick="return confirm('Are you sure you want to clear all images?')">
                            <i class="fas fa-trash"></i>
                            Clear Gallery
                        </a>
                    <?php endif; ?>
                </div>
            </section>
        </main>

        <footer class="footer">
            <p>&copy; 2026 Dark Mode Image Gallery | Built with PHP & <i class="fas fa-heart"></i></p>
        </footer>
    </div>

    <script>
        // File input preview
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const label = document.querySelector('.file-input-label span');
            
            if (file) {
                label.textContent = file.name;
                document.querySelector('.file-input-label').classList.add('has-file');
            } else {
                label.textContent = 'Choose an image';
                document.querySelector('.file-input-label').classList.remove('has-file');
            }
        });
    </script>
</body>
</html>

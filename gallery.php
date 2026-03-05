<?php
session_start();

// Initialize session variables
if (!isset($_SESSION['uploaded_files'])) {
    $_SESSION['uploaded_files'] = [];
}

// Handle image deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_image'])) {
    $filename = $_POST['delete_image'];
    
    // Remove file from filesystem
    if (file_exists('uploads/' . $filename)) {
        unlink('uploads/' . $filename);
    }
    
    // Remove from session
    if (($key = array_search($filename, $_SESSION['uploaded_files'])) !== false) {
        unset($_SESSION['uploaded_files'][$key]);
        $_SESSION['uploaded_files'] = array_values($_SESSION['uploaded_files']); // Re-index array
    }
    
    // Remove metadata
    if (isset($_SESSION['file_metadata'][$filename])) {
        unset($_SESSION['file_metadata'][$filename]);
    }
    
    $_SESSION['message'] = 'Image deleted successfully!';
    $_SESSION['message_type'] = 'success';
    header('Location: gallery.php');
    exit();
}

// Get uploaded files with metadata
$uploaded_files = [];
foreach ($_SESSION['uploaded_files'] as $filename) {
    $filepath = 'uploads/' . $filename;
    if (file_exists($filepath)) {
        $metadata = isset($_SESSION['file_metadata'][$filename]) ? $_SESSION['file_metadata'][$filename] : [];
        $uploaded_files[] = [
            'filename' => $filename,
            'filepath' => $filepath,
            'size' => filesize($filepath),
            'upload_time' => isset($metadata['upload_time']) ? $metadata['upload_time'] : filemtime($filepath),
            'original_name' => isset($metadata['original_name']) ? $metadata['original_name'] : $filename,
            'mime_type' => isset($metadata['mime_type']) ? $metadata['mime_type'] : mime_content_type($filepath)
        ];
    }
}

// Sort files by upload time (newest first)
usort($uploaded_files, function($a, $b) {
    return $b['upload_time'] - $a['upload_time'];
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Dark Mode Image Gallery</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1><i class="fas fa-images"></i> Image Gallery</h1>
            <div class="header-nav">
                <a href="index.php" class="btn-secondary">
                    <i class="fas fa-upload"></i>
                    Upload More
                </a>
                <?php if (count($uploaded_files) > 0): ?>
                    <a href="clear_gallery.php" class="btn-danger" onclick="return confirm('Are you sure you want to delete all images?')">
                        <i class="fas fa-trash"></i>
                        Clear All
                    </a>
                <?php endif; ?>
            </div>
        </header>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="message <?php echo $_SESSION['message_type']; ?>">
                <i class="fas <?php echo $_SESSION['message_type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                <?php echo htmlspecialchars($_SESSION['message']); ?>
            </div>
            <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
        <?php endif; ?>

        <main class="main-content">
            <?php if (empty($uploaded_files)): ?>
                <div class="empty-gallery">
                    <i class="fas fa-images"></i>
                    <h2>No images uploaded yet</h2>
                    <p>Start by uploading some images to see them here!</p>
                    <a href="index.php" class="btn-primary">
                        <i class="fas fa-upload"></i>
                        Upload Your First Image
                    </a>
                </div>
            <?php else: ?>
                <div class="gallery-controls">
                    <div class="gallery-info">
                        <span><i class="fas fa-images"></i> <?php echo count($uploaded_files); ?> images</span>
                        <span><i class="fas fa-hdd"></i> <?php echo round(array_sum(array_column($uploaded_files, 'size')) / 1024 / 1024, 2); ?> MB</span>
                    </div>
                    <div class="view-toggle">
                        <button class="view-btn active" data-view="grid">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="view-btn" data-view="list">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>

                <div class="gallery-grid" id="gallery">
                    <?php foreach ($uploaded_files as $file): ?>
                        <div class="gallery-item" data-filename="<?php echo htmlspecialchars($file['filename']); ?>">
                            <div class="image-container">
                                <img src="<?php echo htmlspecialchars($file['filepath']); ?>" 
                                     alt="<?php echo htmlspecialchars($file['original_name']); ?>"
                                     loading="lazy">
                                <div class="image-overlay">
                                    <div class="overlay-actions">
                                        <button class="btn-icon view-btn" onclick="viewImage('<?php echo htmlspecialchars($file['filepath']); ?>', '<?php echo htmlspecialchars($file['original_name']); ?>')">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                        <button class="btn-icon download-btn" onclick="downloadImage('<?php echo htmlspecialchars($file['filepath']); ?>', '<?php echo htmlspecialchars($file['original_name']); ?>')">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this image?')">
                                            <input type="hidden" name="delete_image" value="<?php echo htmlspecialchars($file['filename']); ?>">
                                            <button type="submit" class="btn-icon delete-btn">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="image-info">
                                <h3><?php echo htmlspecialchars($file['original_name']); ?></h3>
                                <div class="image-meta">
                                    <span><i class="fas fa-weight"></i> <?php echo round($file['size'] / 1024, 2); ?> KB</span>
                                    <span><i class="fas fa-clock"></i> <?php echo date('M j, Y', $file['upload_time']); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>

        <footer class="footer">
            <p>&copy; 2026 Dark Mode Image Gallery | Built with PHP & <i class="fas fa-heart"></i></p>
        </footer>
    </div>

    <!-- Image Viewer Modal -->
    <div id="imageModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <img id="modalImage" src="" alt="">
            <div class="modal-info">
                <h3 id="modalTitle"></h3>
            </div>
        </div>
    </div>

    <script>
        // View toggle functionality
        const viewBtns = document.querySelectorAll('.view-btn');
        const gallery = document.getElementById('gallery');
        
        viewBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                viewBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const view = this.dataset.view;
                if (view === 'list') {
                    gallery.classList.add('list-view');
                } else {
                    gallery.classList.remove('list-view');
                }
            });
        });

        // Modal functionality
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImage');
        const modalTitle = document.getElementById('modalTitle');
        const closeBtn = document.querySelector('.close');

        function viewImage(src, title) {
            modal.style.display = 'flex';
            modalImg.src = src;
            modalTitle.textContent = title;
            document.body.style.overflow = 'hidden';
        }

        closeBtn.addEventListener('click', function() {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });

        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });

        // Download functionality
        function downloadImage(src, filename) {
            const link = document.createElement('a');
            link.href = src;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (modal.style.display === 'flex') {
                if (e.key === 'Escape') {
                    modal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            }
        });
    </script>
</body>
</html>

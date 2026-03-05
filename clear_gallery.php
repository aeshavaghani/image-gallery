<?php
session_start();

// Clear all uploaded files
if (isset($_SESSION['uploaded_files'])) {
    foreach ($_SESSION['uploaded_files'] as $filename) {
        $filepath = 'uploads/' . $filename;
        if (file_exists($filepath)) {
            unlink($filepath);
        }
    }
    
    $_SESSION['uploaded_files'] = [];
}

// Clear metadata
if (isset($_SESSION['file_metadata'])) {
    $_SESSION['file_metadata'] = [];
}

$_SESSION['message'] = 'Gallery cleared successfully!';
$_SESSION['message_type'] = 'success';

header('Location: index.php');
exit();
?>

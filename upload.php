<?php
session_start();

// Initialize session variables
if (!isset($_SESSION['uploaded_files'])) {
    $_SESSION['uploaded_files'] = [];
}

// Configuration
$max_file_size = 5 * 1024 * 1024; // 5MB
$allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$upload_dir = 'uploads/';

// Function to generate unique filename
function generateUniqueFilename($filename) {
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $basename = pathinfo($filename, PATHINFO_FILENAME);
    $timestamp = time();
    $random = mt_rand(1000, 9999);
    
    // Clean basename
    $basename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $basename);
    
    return $basename . '_' . $timestamp . '_' . $random . '.' . $extension;
}

// Function to validate image
function validateImage($file) {
    global $max_file_size, $allowed_types, $allowed_extensions;
    
    // Check if file was uploaded
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Error uploading file: ' . getUploadErrorMessage($file['error'])];
    }
    
    // Check file size
    if ($file['size'] > $max_file_size) {
        return ['success' => false, 'message' => 'File size exceeds maximum limit of 5MB'];
    }
    
    // Check file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime_type, $allowed_types)) {
        return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and WebP images are allowed'];
    }
    
    // Check extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowed_extensions)) {
        return ['success' => false, 'message' => 'Invalid file extension. Only jpg, jpeg, png, gif, and webp are allowed'];
    }
    
    // Additional check: verify it's actually an image
    if (!getimagesize($file['tmp_name'])) {
        return ['success' => false, 'message' => 'The uploaded file is not a valid image'];
    }
    
    return ['success' => true];
}

// Function to get upload error message
function getUploadErrorMessage($error_code) {
    switch ($error_code) {
        case UPLOAD_ERR_INI_SIZE:
            return 'The uploaded file exceeds the upload_max_filesize directive in php.ini';
        case UPLOAD_ERR_FORM_SIZE:
            return 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form';
        case UPLOAD_ERR_PARTIAL:
            return 'The uploaded file was only partially uploaded';
        case UPLOAD_ERR_NO_FILE:
            return 'No file was uploaded';
        case UPLOAD_ERR_NO_TMP_DIR:
            return 'Missing a temporary folder';
        case UPLOAD_ERR_CANT_WRITE:
            return 'Failed to write file to disk';
        case UPLOAD_ERR_EXTENSION:
            return 'A PHP extension stopped the file upload';
        default:
            return 'Unknown upload error';
    }
}

// Process upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $validation_result = validateImage($_FILES['image']);
    
    if ($validation_result['success']) {
        $unique_filename = generateUniqueFilename($_FILES['image']['name']);
        $upload_path = $upload_dir . $unique_filename;
        
        // Create upload directory if it doesn't exist
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Move uploaded file
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
            // Add to session
            $_SESSION['uploaded_files'][] = $unique_filename;
            
            // Store additional metadata
            if (!isset($_SESSION['file_metadata'])) {
                $_SESSION['file_metadata'] = [];
            }
            $_SESSION['file_metadata'][$unique_filename] = [
                'original_name' => $_FILES['image']['name'],
                'upload_time' => time(),
                'file_size' => $_FILES['image']['size'],
                'mime_type' => $_FILES['image']['type']
            ];
            
            $_SESSION['message'] = 'Image uploaded successfully!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Failed to move uploaded file. Please check directory permissions.';
            $_SESSION['message_type'] = 'error';
        }
    } else {
        $_SESSION['message'] = $validation_result['message'];
        $_SESSION['message_type'] = 'error';
    }
    
    // Redirect back to index
    header('Location: index.php');
    exit();
} else {
    // If not a POST request, redirect to index
    header('Location: index.php');
    exit();
}
?>

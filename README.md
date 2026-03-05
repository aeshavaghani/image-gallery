# Dark Mode Image Gallery

A cool, modern image gallery application built with PHP, featuring dark mode styling and comprehensive file management capabilities.

## Features

- **🎨 Dark Mode Design**: Modern, sleek interface with gradient accents and smooth animations
- **📤 Image Upload**: Secure file upload with comprehensive validation
- **🖼️ Gallery View**: Grid and list view options for browsing images
- **🔍 Image Viewer**: Modal viewer for full-size image display
- **⬇️ Download**: Direct download functionality for uploaded images
- **🗑️ Management**: Individual and bulk delete options
- **📊 Statistics**: Real-time file count and storage usage tracking
- **📱 Responsive**: Fully responsive design for all devices

## Technical Implementation

### File Validation
- **File Types**: JPG, PNG, GIF, WebP only
- **File Size**: Maximum 5MB per image
- **Security**: MIME type verification and image validation
- **Unique Naming**: Timestamp-based filename generation to prevent conflicts

### Session Management
- Tracks uploaded files across sessions
- Stores file metadata (original name, upload time, size)
- Maintains gallery state between page loads

### Security Features
- Input sanitization with `htmlspecialchars()`
- File type validation using both MIME type and extension
- Secure file handling with `move_uploaded_file()`
- Session-based file tracking

## Project Structure

```
windsurf-project/
├── index.php          # Main upload page
├── upload.php         # File processing and validation
├── gallery.php        # Gallery display and management
├── clear_gallery.php  # Bulk delete functionality
├── uploads/           # Uploaded images directory
├── css/
│   └── style.css      # Dark mode styling
└── README.md          # This file
```

## Setup Instructions

1. **Web Server Requirements**:
   - PHP 7.4 or higher
   - Apache/Nginx web server
   - File upload permissions enabled

2. **Installation**:
   - Place files in your web server's document root
   - Ensure the `uploads/` directory has write permissions
   - Configure PHP settings if needed:
     ```ini
     upload_max_filesize = 5M
     post_max_size = 5M
     file_uploads = On
     ```

3. **Access**:
   - Navigate to `index.php` in your browser
   - Start uploading images to build your gallery

## Usage Guide

### Uploading Images
1. Visit the main page (`index.php`)
2. Click "Choose an image" or drag and drop
3. Select an image file (JPG, PNG, GIF, WebP)
4. Click "Upload Image" to process

### Managing Gallery
- **View Gallery**: Click "View Gallery" to see all uploaded images
- **Download**: Click the download icon on any image
- **Delete Individual**: Click the trash icon for single image removal
- **Clear All**: Use "Clear Gallery" to remove all images
- **Toggle View**: Switch between grid and list layouts

### File Information
- Original filename preservation
- Upload timestamp tracking
- File size display
- Image format detection

## Design Features

### Visual Elements
- **Gradient Accents**: Purple-to-pink gradients for visual interest
- **Smooth Animations**: Hover effects and transitions throughout
- **Card-Based Layout**: Clean, organized content sections
- **Icon Integration**: Font Awesome icons for intuitive navigation

### User Experience
- **Loading States**: Visual feedback during operations
- **Confirmation Dialogs**: Safety prompts for destructive actions
- **Keyboard Navigation**: ESC key to close modal viewer
- **Mobile Optimized**: Touch-friendly interface elements

## Browser Compatibility

- ✅ Chrome 80+
- ✅ Firefox 75+
- ✅ Safari 13+
- ✅ Edge 80+
- ✅ Mobile browsers (iOS Safari, Chrome Mobile)

## Security Considerations

- All user inputs are sanitized
- File uploads are validated for type and size
- Session-based file tracking prevents unauthorized access
- No direct file system exposure
- CSRF protection through session validation

## Performance Optimizations

- Lazy loading for gallery images
- Efficient file naming and organization
- Minimal JavaScript for faster loading
- Optimized CSS with modern properties
- Responsive image handling

## Future Enhancements

Potential features for future versions:
- Image editing capabilities (crop, rotate, filters)
- Album/folder organization
- User authentication and private galleries
- Image search and tagging
- Batch upload functionality
- Image compression and optimization
- Social sharing features

## Educational Value

This project demonstrates:
- PHP file handling and validation
- Session management techniques
- Form processing and security
- Modern CSS design principles
- Responsive web development
- User interface/UX best practices
- Error handling and user feedback

Perfect for learning PHP web development, file management, and modern web design principles!

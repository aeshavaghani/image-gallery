# XAMPP Setup Instructions for Dark Mode Image Gallery

## 🚀 Quick Setup Guide

### 1. Locate Your XAMPP Installation
Find where XAMPP is installed on your PC:
- Common locations: `C:\xampp\` or `D:\xampp\`
- Look for the `xampp` folder on your system

### 2. Create Project Directory
1. Open your XAMPP installation folder
2. Navigate to `htdocs` folder
3. Create a new folder named `image-gallery`

### 3. Copy Project Files
Copy these files from the current project to your new `htdocs\image-gallery` folder:

```
htdocs/image-gallery/
├── index.php
├── upload.php
├── gallery.php
├── clear_gallery.php
├── css/
│   └── style.css
├── uploads/ (create this folder)
└── README.md
```

### 4. Set Up Permissions
1. Right-click on the `uploads` folder
2. Go to Properties → Security
3. Ensure "Everyone" or "IUSR" has write permissions

### 5. Start XAMPP Services
1. Open XAMPP Control Panel
2. Start Apache service
3. (Optional) Start MySQL if needed for database features

### 6. Access Your Gallery
Open your web browser and go to:
```
http://localhost/image-gallery/
```

## 🔧 Alternative: Use Current Location

If you want to use the current project location, you can:

1. **Configure XAMPP Apache** to serve from this directory:
   - Edit `C:\xampp\apache\conf\httpd.conf`
   - Add this at the end:
   ```apache
   <Directory "d:/ALAS/CascadeProjects/windsurf-project">
       Options Indexes FollowSymLinks
       AllowOverride All
       Require all granted
   </Directory>
   
   Alias /image-gallery "d:/ALAS/CascadeProjects/windsurf-project"
   ```
   
2. **Restart Apache** in XAMPP Control Panel

3. **Access at:** `http://localhost/image-gallery/`

## 📁 File Structure Check

Make sure your final structure looks like this:
```
image-gallery/
├── index.php          ✅ Main upload page
├── upload.php         ✅ File processing
├── gallery.php        ✅ Gallery display
├── clear_gallery.php  ✅ Clear all images
├── css/
│   └── style.css      ✅ Dark mode styles
├── uploads/           ✅ Image storage (must be writable)
└── README.md          ✅ Documentation
```

## 🐛 Troubleshooting

### If you get "404 Not Found":
- Check that Apache is running in XAMPP
- Verify the folder name is correct
- Make sure files are in `htdocs` folder

### If uploads don't work:
- Check `uploads` folder permissions
- Ensure PHP file uploads are enabled
- Check `php.ini` settings:
  ```ini
  file_uploads = On
  upload_max_filesize = 5M
  post_max_size = 5M
  ```

### If styling doesn't load:
- Check that `css/style.css` exists
- Verify file paths in `index.php`

## 🎯 Ready to Use

Once set up, you'll have:
- ✅ Cool dark mode interface
- ✅ Secure image uploads
- ✅ Gallery management
- ✅ Responsive design
- ✅ All features working perfectly!

Enjoy your Dark Mode Image Gallery! 🎨

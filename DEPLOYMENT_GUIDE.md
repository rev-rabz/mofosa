# MOFOSA Deployment Guide for HostAfrica

## 📁 Folder Structure on Production Server

```
domains/
├── mofosa.co.ke/
│   └── public_html/          ← Main domain files go here
│       ├── index.php
│       ├── blog.php
│       ├── gallery.php
│       ├── about.php
│       ├── advertising.php
│       ├── admin/
│       │   └── config.php    ← IMPORTANT: Copy this file here
│       └── assets/
│           ├── css/
│           ├── images/
│           └── js/
│
└── admin.mofosa.co.ke/
    └── public_html/          ← Admin files go here
        ├── index.php
        ├── login.php
        ├── config.php
        ├── gallery.php
        ├── blog.php
        └── ... (all admin files)
```

## 🚀 Deployment Steps

### Step 1: Upload Main Domain Files

1. **Zip your main domain files** (everything except admin folder):
   - `index.php`
   - `blog.php`
   - `gallery.php`
   - `about.php`
   - `advertising.php`
   - `blog-post.php`
   - `assets/` folder
   - All other frontend files

2. **Upload to**: `domains/mofosa.co.ke/public_html/`
   - Extract the zip file here

### Step 2: Upload Admin Files

1. **Zip your admin folder**:
   - All files from `admin/` folder
   - Include `config.php`

2. **Upload to**: `domains/admin.mofosa.co.ke/public_html/`
   - Extract the zip file here

### Step 3: Copy config.php to Main Domain

**CRITICAL STEP**: Copy `config.php` to main domain's admin folder:

1. Go to: `domains/admin.mofosa.co.ke/public_html/`
2. Copy `config.php`
3. Go to: `domains/mofosa.co.ke/public_html/`
4. Create folder: `admin` (if it doesn't exist)
5. Paste `config.php` into: `domains/mofosa.co.ke/public_html/admin/config.php`

### Step 4: Update Database Credentials

Edit **BOTH** config.php files:

1. **`domains/mofosa.co.ke/public_html/admin/config.php`**
2. **`domains/admin.mofosa.co.ke/public_html/config.php`**

Update these lines in both files:

```php
define('DB_HOST', 'localhost');  // Usually 'localhost' on shared hosting
define('DB_NAME', 'your_database_name');  // Your actual database name
define('DB_USER', 'your_database_username');  // Your database username  
define('DB_PASS', 'your_database_password');  // Your database password
```

**Note**: Both files should have the SAME database credentials since they use the same database.

### Step 5: Verify URLs

The URLs are already set correctly in config.php:
- `SITE_URL`: `https://mofosa.co.ke`
- `ADMIN_URL`: `https://admin.mofosa.co.ke`
- `ASSETS_URL`: `https://mofosa.co.ke/assets`

No changes needed unless your domain is different.

## ✅ Testing Checklist

After deployment, test:

- [ ] Visit `https://mofosa.co.ke` - Should load homepage
- [ ] Visit `https://mofosa.co.ke/blog.php` - Should show blog posts
- [ ] Visit `https://mofosa.co.ke/gallery.php` - Should show gallery
- [ ] Visit `https://admin.mofosa.co.ke` - Should show login page
- [ ] Login to admin panel - Should work
- [ ] Upload an image in admin - Should save correctly
- [ ] View uploaded image on frontend - Should display

## 🔧 Troubleshooting

### Error: "Database configuration file not found"

**Solution**: Make sure `config.php` exists in `mofosa.co.ke/public_html/admin/config.php`

### Error: "Database connection failed"

**Solution**: Check database credentials in config.php match your hosting database

### Images not displaying

**Solution**: 
- Check that `assets/` folder exists in `mofosa.co.ke/public_html/`
- Verify file permissions (should be 755 for folders, 644 for files)

### Admin can't upload files

**Solution**: 
- Check that upload directories exist and have write permissions (755)
- Verify paths in config.php are correct

## 📝 Important Notes

1. **Same Database**: Both domains use the same database
2. **Same Config**: Both config.php files should have identical database credentials
3. **Assets Location**: All assets (images, CSS, JS) are in main domain's `assets/` folder
4. **File Uploads**: Files uploaded from admin panel are saved to main domain's assets folder
5. **Session**: Admin sessions work across subdomain (configured in config.php)

## 🎯 Quick Reference

- **Main Domain**: `https://mofosa.co.ke`
- **Admin Panel**: `https://admin.mofosa.co.ke`
- **Default Login**: `admin` / `admin123` (change after first login!)
- **Config Location 1**: `mofosa.co.ke/public_html/admin/config.php`
- **Config Location 2**: `admin.mofosa.co.ke/public_html/config.php`


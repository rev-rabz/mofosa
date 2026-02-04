# MOFOSA Admin Dashboard

A PHP-based content management system for the MOFOSA bus booking portal.

## Features

- **Gallery Management**: Upload and manage photos for the gallery page
- **Bus Companies**: Add/edit/delete bus companies with logos and redirect URLs
- **Blog/Newsletter**: Create and manage blog posts and newsletters
- **Advertisements**: Manage advertisements with images, links, and scheduling

## Setup Instructions

### 1. Database Setup

1. Create a MySQL database named `mofosa_db` (or change the name in `config.php`)
2. Update database credentials in `admin/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'mofosa_db');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```

### 2. Admin Credentials

**IMPORTANT**: Change the default admin credentials in `admin/config.php`:

```php
define('ADMIN_USERNAME', 'admin'); // Change this
define('ADMIN_PASSWORD', password_hash('admin123', PASSWORD_DEFAULT)); // Change 'admin123'
```

To generate a new password hash, you can use:
```php
echo password_hash('your_new_password', PASSWORD_DEFAULT);
```

### 3. File Permissions

Make sure the following directories are writable (chmod 755 or 777):
- `assets/uploads/`
- `assets/images/gallery/`
- `assets/images/blog/`
- `assets/images/ads/`

### 4. Upload to HostAfrica

1. Upload all files to your hosting via File Manager or FTP
2. Ensure PHP version is 7.4 or higher
3. The database tables will be created automatically on first access

### 5. Access the Dashboard

Navigate to: `https://yourdomain.com/admin/login.php`

Default credentials (CHANGE THESE):
- Username: `admin`
- Password: `admin123`

## File Structure

```
admin/
├── config.php          # Database and configuration
├── login.php           # Admin login page
├── index.php           # Dashboard home
├── logout.php          # Logout handler
├── sidebar.php         # Sidebar navigation component
├── gallery.php         # Gallery management
├── bus-companies.php   # Bus companies management
├── blog.php            # Blog/Newsletter management
├── advertisements.php  # Advertisement management
└── README.md           # This file

assets/
├── images/
│   ├── gallery/        # Gallery photos (auto-created)
│   ├── blog/          # Blog featured images (auto-created)
│   └── ads/           # Advertisement images (auto-created)
└── uploads/           # General uploads (auto-created)
```

## Security Notes

1. **Change default credentials immediately**
2. **Use strong passwords**
3. **Keep PHP updated**
4. **Regularly backup your database**
5. **Restrict access to admin folder** (consider using .htaccess)

## Next Steps

After setting up the admin dashboard, you'll need to:

1. Create public-facing pages that pull data from the database
2. Update your existing HTML pages to use PHP includes
3. Create API endpoints if needed for AJAX calls

## Support

For issues or questions, check the configuration in `config.php` and ensure:
- Database connection is working
- File upload directories exist and are writable
- PHP version is 7.4+


# Migration Guide: HTML to PHP

## Current Situation

You have duplicate files:
- **HTML files** (old, static): `index.html`, `gallery.html`
- **PHP files** (new, dynamic): `index.php`, `gallery.php`

## Why This Happened

The HTML files were your original static website. The PHP files were created to add database functionality. Now you have both versions, which is confusing.

## Recommended Action: Remove HTML Duplicates

### Option 1: Delete HTML Files (Recommended)

Since PHP versions are now the primary pages that pull from the database, you can safely delete:

- ✅ `index.html` → Use `index.php` instead
- ✅ `gallery.html` → Use `gallery.php` instead

**Keep these HTML files** (they don't have PHP versions yet):
- `about.html` - Static page, no database needed
- `advertising.html` - Static page, no database needed

### Option 2: Keep as Backups

If you want to keep HTML files as backups:
1. Rename them: `index.html.backup`, `gallery.html.backup`
2. The `.htaccess` file will redirect visitors to PHP versions

## What I've Done

1. ✅ Created `.htaccess` redirects so `index.html` → `index.php` automatically
2. ✅ Updated navigation links in PHP files to point to `.php` versions

## Next Steps

1. **Test the redirects**: Visit `index.html` - it should redirect to `index.php`
2. **Update any external links**: If you have links pointing to `.html`, they'll auto-redirect
3. **Delete HTML duplicates** (optional): Remove `index.html` and `gallery.html` once you confirm everything works

## Files Status

| File | Status | Action |
|------|--------|--------|
| `index.html` | Duplicate | Delete or keep as backup |
| `gallery.html` | Duplicate | Delete or keep as backup |
| `about.html` | Unique | Keep (no PHP version) |
| `advertising.html` | Unique | Keep (no PHP version) |
| `index.php` | **Primary** | ✅ Use this |
| `gallery.php` | **Primary** | ✅ Use this |
| `blog.php` | **Primary** | ✅ Use this |

## Benefits of Using PHP Versions

- ✅ Dynamic content from database
- ✅ Easy to update via admin dashboard
- ✅ No code changes needed to add content
- ✅ Better SEO (content updates automatically)


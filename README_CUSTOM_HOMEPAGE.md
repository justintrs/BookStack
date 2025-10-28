# 📚 BookStack Custom Homepage - Complete Package

## 🎯 Overview

This package contains everything needed to deploy and initialize the custom homepage feature in BookStack.

**Created by**: HKS Group  
**Base Version**: BookStack 12.26.4  
**Docker Image**: `khanggreen/bookstack-not-free-for-hds:latest`

## 📦 Package Contents

### Documentation Files
1. **DEPLOYMENT_GUIDE.md** (8.2 KB)
   - Complete deployment instructions
   - Docker setup guide
   - Environment variables
   - Troubleshooting guide

2. **CUSTOM_HOMEPAGE_SETUP.md** (15 KB)
   - Detailed technical documentation
   - Database schema changes
   - Step-by-step setup process
   - Customization guide

3. **SETUP_QUICK_REFERENCE.md** (4.2 KB)
   - Quick command reference
   - Verification queries
   - Common troubleshooting
   - One-page cheat sheet

### Setup Scripts
4. **setup-custom-homepage.sql** (5.9 KB)
   - SQL script for database initialization
   - Creates 21 organizational shelves
   - Configures settings table
   - Can be run directly with mysql command

5. **setup-custom-homepage.sh** (8.0 KB, executable)
   - Automated setup script
   - Works with both Docker and direct installation
   - Auto-detects environment
   - Includes verification steps

6. **docker-init-custom-homepage.sh** (1.2 KB, executable)
   - Docker container initialization
   - Runs on container startup
   - Idempotent (safe to run multiple times)

7. **Dockerfile.custom-homepage**
   - Dockerfile snippet
   - Shows how to include scripts in image
   - Ready to merge into main Dockerfile

## 🚀 Quick Start Guide

### For Fresh Installation

**Option 1: Using the automated script**
```bash
# Clone or download the repository
cd /path/to/BookStack

# Run the setup script
./setup-custom-homepage.sh
```

**Option 2: Using SQL import**
```bash
mysql -u bookstack -p bookstack < setup-custom-homepage.sql
php artisan bookstack:regenerate-permissions
php artisan cache:clear
```

**Option 3: Using Docker**
```bash
# Pull the pre-built image
docker pull khanggreen/bookstack-not-free-for-hds:latest

# Run with docker-compose
docker-compose up -d

# Initialize the database
docker exec bookstack bash /app/www/setup-custom-homepage.sh
```

### For Existing Installation

If you already have data in BookStack:

1. Review the shelf names in `setup-custom-homepage.sql`
2. Adjust shelf IDs in the JSON configuration
3. Run the SQL script or bash script
4. Rebuild permissions: `php artisan bookstack:regenerate-permissions`

## 📋 What Gets Installed

### Database Changes

**Shelves Created**: 21 organizational shelves across 5 categories
```
- Welcome & Onboarding (2)
- Processes & Methodologies (5)
- Tools & Technologies (6)
- Best Practices & Guidelines (4)
- Templates & Resources (4)
```

**Settings Added**:
- `app-homepage-type`: `custom-navigation`
- `custom-homepage-sidebar`: JSON array with navigation structure
- `custom-homepage-content-page`: (optional) Homepage content

### Code Changes

**New Controllers**:
- `app/App/CustomHomepageController.php`
- Modified: `app/App/HomeController.php`
- Modified: `app/Settings/SettingController.php`

**New Views**:
- `resources/views/home/custom-navigation.blade.php`
- `resources/views/home/parts/custom-sidebar-display.blade.php`
- `resources/views/settings/categories/sidebar.blade.php`

**Modified Views**:
- `resources/views/shelves/show.blade.php` (Book Navigation sidebar)
- `resources/views/books/show.blade.php` (Page Navigation sidebar)
- `resources/views/entities/book-tree.blade.php` (Page Navigation only)
- `resources/views/entities/breadcrumbs.blade.php` (Homepage link)

**New JavaScript**:
- `resources/js/components/custom-homepage-sidebar.js`

**Routes Added**:
- `GET /` → Custom navigation homepage
- `GET /settings/sidebar` → Sidebar settings page
- `POST /custom-homepage/sidebar` → Save sidebar configuration
- `POST /custom-homepage/content-page` → Save content page

## 🎨 Features

### ✨ Custom Homepage
- Tri-layout design (sidebar + content)
- Organized navigation with sections
- Direct access to all organizational shelves
- Customizable content area

### 📂 Enhanced Shelf View
- Book Navigation sidebar
- Colored vertical bars for hierarchy
- Quick book access

### 📖 Enhanced Book View
- Collapsible Page Navigation sidebar
- Chapter/page organization
- Clean main content area

### 📄 Enhanced Page View
- Context-aware page navigation
- Shows only pages within current book
- Streamlined interface

### ⚙️ Settings Interface
- Drag-and-drop editor at `/settings/sidebar`
- Visual shelf/page selection
- Real-time configuration
- Easy customization

## 🔧 Usage

### Access Points
- **Homepage**: `http://yoursite/`
- **Settings**: `http://yoursite/settings/sidebar` (admin only)
- **Shelf List**: `http://yoursite/shelves`

### Customization
1. Navigate to `/settings/sidebar`
2. Add/remove/reorder navigation items
3. Select homepage content page
4. Save changes

### Adding New Content
1. Create shelves via BookStack UI
2. Go to `/settings/sidebar`
3. Click "Add Link"
4. Select new shelf
5. Save

## 📊 Verification

After setup, verify installation:

```bash
# Check shelves created
docker exec bookstack mysql -u bookstack -p bookstack -e \
  "SELECT COUNT(*) FROM bookshelves;"
# Should show at least 21

# Check settings configured
docker exec bookstack mysql -u bookstack -p bookstack -e \
  "SELECT setting_key, LEFT(value, 30) FROM settings WHERE setting_key LIKE 'custom-homepage%';"
# Should show 1-2 rows

# Test homepage
curl http://localhost:8080/ | grep "Custom Homepage"
# Should find text
```

## 🐛 Troubleshooting

| Problem | Solution |
|---------|----------|
| Shelves not visible | `php artisan bookstack:regenerate-permissions` |
| Homepage shows default | Check `app-homepage-type` = `custom-navigation` |
| Settings blank | `php artisan cache:clear && php artisan view:clear` |
| Permission errors | Login as admin user |
| Dropdowns empty | Verify shelves exist in database |

## 📝 File Checklist

Before deploying, ensure you have:

- [ ] DEPLOYMENT_GUIDE.md
- [ ] CUSTOM_HOMEPAGE_SETUP.md
- [ ] SETUP_QUICK_REFERENCE.md
- [ ] setup-custom-homepage.sql
- [ ] setup-custom-homepage.sh (executable)
- [ ] docker-init-custom-homepage.sh (executable)
- [ ] Dockerfile.custom-homepage (optional)

## 🔄 Update Process

To update an existing deployment:

1. **Update code files** (Blade templates, controllers, JS)
2. **Clear caches**:
   ```bash
   php artisan cache:clear
   php artisan view:clear
   npm run build  # If JS/CSS changed
   ```
3. **Rebuild permissions** if entity changes:
   ```bash
   php artisan bookstack:regenerate-permissions
   ```

## 🐳 Docker Image

Pre-built image available at: `khanggreen/bookstack-not-free-for-hds:latest`

To rebuild:
```bash
# Build
docker build -t bookstack-app .

# Tag
docker tag bookstack-app:latest khanggreen/bookstack-not-free-for-hds:latest

# Push
docker login
docker push khanggreen/bookstack-not-free-for-hds:latest
```

## 📚 Documentation Hierarchy

1. **Start Here**: DEPLOYMENT_GUIDE.md
   - For deploying the application

2. **Need Details**: CUSTOM_HOMEPAGE_SETUP.md
   - For understanding how it works

3. **Quick Reference**: SETUP_QUICK_REFERENCE.md
   - For commands and troubleshooting

## 🙏 Credits

- **BookStack**: https://github.com/BookStackApp/BookStack
- **Custom Homepage**: HKS Group
- **Contributors**: Development team

## 📄 License

Based on BookStack (MIT License)
Custom modifications by HKS Group

## 🆘 Support

For issues:
1. Check DEPLOYMENT_GUIDE.md troubleshooting section
2. Review browser console for JS errors
3. Check Docker logs: `docker logs bookstack`
4. Verify database settings

---

**Last Updated**: October 27, 2025  
**Package Version**: 1.0  
**BookStack Version**: 12.26.4

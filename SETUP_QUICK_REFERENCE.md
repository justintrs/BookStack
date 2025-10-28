# Custom Homepage Setup - Quick Reference

## Files Created

1. **CUSTOM_HOMEPAGE_SETUP.md** - Detailed setup documentation
2. **setup-custom-homepage.sql** - SQL script for database initialization
3. **setup-custom-homepage.sh** - Automated bash setup script
4. **docker-init-custom-homepage.sh** - Docker container initialization
5. **DEPLOYMENT_GUIDE.md** - Complete deployment instructions

## Quick Setup (3 Methods)

### Method 1: Automated Script (Recommended)
```bash
./setup-custom-homepage.sh
```

### Method 2: SQL Import
```bash
mysql -u bookstack -p bookstack < setup-custom-homepage.sql
php artisan bookstack:regenerate-permissions
```

### Method 3: Docker
```bash
docker cp setup-custom-homepage.sh bookstack:/app/www/
docker exec -it bookstack bash /app/www/setup-custom-homepage.sh
```

## What Gets Created

### Database Tables Modified
- **bookshelves**: 21 new shelves created
- **settings**: 2-3 new settings added
  - `app-homepage-type`: `custom-navigation`
  - `custom-homepage-sidebar`: JSON configuration
  - `custom-homepage-content-page`: Optional page ID

### Organizational Structure
```
Welcome & Onboarding (2 shelves)
├── Started Guide
└── New Hire Guide

Processes & Methodologies (5 shelves)
├── COE Charter & Missions
├── Team Directory & Roles
├── Cloud Governance Framework
├── Architecture Review Process
└── Project Lifecycle & Workflows

Tools & Technologies (6 shelves)
├── Cloud Platforms Overview
├── AWS Resources
├── Azure Resources
├── GCP Resources
├── DevOps & CI/CD
└── Monitoring & Observability

Best Practices & Guidelines (4 shelves)
├── Security Best Practices
├── Cost Optimization
├── Performance Guidelines
└── Disaster Recovery

Templates & Resources (4 shelves)
├── Architecture Templates
├── Code Snippets Library
├── Runbooks & Playbooks
└── FAQs & Troubleshooting
```

## Post-Setup Commands

### Required (in order)
```bash
# 1. Rebuild permissions
php artisan bookstack:regenerate-permissions

# 2. Clear caches
php artisan cache:clear
php artisan view:clear
```

### For Docker
```bash
docker exec bookstack php artisan bookstack:regenerate-permissions
docker exec bookstack php artisan cache:clear
docker exec bookstack php artisan view:clear
```

## Verification

### Check Settings
```sql
SELECT setting_key, LEFT(value, 50) as preview 
FROM settings 
WHERE setting_key LIKE 'custom-homepage%' 
   OR setting_key = 'app-homepage-type';
```

### Count Shelves
```sql
SELECT COUNT(*) as total_shelves FROM bookshelves;
-- Should return at least 21
```

### View Sidebar Config
```sql
SELECT value FROM settings WHERE setting_key = 'custom-homepage-sidebar';
-- Should return JSON array with 26 items (5 headers + 21 links)
```

## Access Points

- **Homepage**: http://localhost:8080/
- **Settings**: http://localhost:8080/settings/sidebar (admin only)
- **Shelf List**: http://localhost:8080/shelves

## Customization

### Add New Shelf to Sidebar
1. Go to `/settings/sidebar`
2. Click "Add Link"
3. Select shelf from dropdown
4. Click "Save Changes"

### Change Homepage Content
1. Go to `/settings/sidebar`
2. Select page from "Content Page" dropdown
3. Click "Save Changes"

### Reorder Items
1. Go to `/settings/sidebar`
2. Drag items using the handle icon
3. Click "Save Changes"

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Shelves not showing | `php artisan bookstack:regenerate-permissions` |
| Homepage shows default view | Check `app-homepage-type` setting = `custom-navigation` |
| Settings page blank | Clear cache: `php artisan cache:clear` |
| Dropdowns empty | Verify shelves exist in database |
| Permission denied | Login as admin user |

## Important Notes

⚠️ **Shelf IDs**: The SQL script assumes IDs 8-28. If you have existing shelves, adjust the JSON in `custom-homepage-sidebar` setting.

⚠️ **Admin User**: `created_by` and `updated_by` are set to `1` (assumes admin user ID = 1).

⚠️ **Permissions**: Must rebuild permissions after any shelf creation.

⚠️ **Cache**: Clear cache after any settings changes.

## Credits

**Idea and Implementation**: HKS Group
**Base Platform**: BookStack (https://www.bookstackapp.com)

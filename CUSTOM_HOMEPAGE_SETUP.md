# Custom Homepage Setup Guide

## Overview
This guide explains how to set up the custom homepage with sidebar navigation in a fresh BookStack installation.

## Features Implemented
- **Custom Homepage**: Tri-layout homepage with editable sidebar navigation
- **Settings Page**: Configure sidebar items and content page at `/settings/sidebar`
- **Navigation Structure**: 5 section headers organizing 21 shelf links
- **Enhanced Views**: 
  - Shelf view: Book Navigation sidebar
  - Book view: Collapsible Page Navigation sidebar
  - Page view: Page Navigation (pages within current book only)
- **Breadcrumb**: "Homepage" link in breadcrumbs pointing to custom homepage

## Initial Database Setup

### Step 1: Create Shelves

Run these SQL commands to create the organizational structure:

```sql
-- Insert 21 shelves organized into 5 sections
INSERT INTO bookshelves (name, slug, description, created_by, updated_by, created_at, updated_at) VALUES
-- Welcome & Onboarding
('Started Guide', 'started-guide', 'Getting started with Cloud COE', 1, 1, NOW(), NOW()),
('New Hire Guide', 'new-hire-guide', 'Onboarding guide for new team members', 1, 1, NOW(), NOW()),

-- Processes & Methodologies
('COE Charter & Missions', 'coe-charter-missions', 'Charter and mission statements', 1, 1, NOW(), NOW()),
('Team Directory & Roles', 'team-directory-roles', 'Team member directory and roles', 1, 1, NOW(), NOW()),
('Cloud Governance Framework', 'cloud-governance-framework', 'Governance policies and framework', 1, 1, NOW(), NOW()),
('Architecture Review Process', 'architecture-review-process', 'Architecture review guidelines', 1, 1, NOW(), NOW()),
('Project Lifecycle & Workflows', 'project-lifecycle-workflows', 'Project management workflows', 1, 1, NOW(), NOW()),

-- Tools & Technologies
('Cloud Platforms Overview', 'cloud-platforms-overview', 'Overview of cloud platforms', 1, 1, NOW(), NOW()),
('AWS Resources', 'aws-resources', 'AWS documentation and resources', 1, 1, NOW(), NOW()),
('Azure Resources', 'azure-resources', 'Azure documentation and resources', 1, 1, NOW(), NOW()),
('GCP Resources', 'gcp-resources', 'GCP documentation and resources', 1, 1, NOW(), NOW()),
('DevOps & CI/CD', 'devops-cicd', 'DevOps tools and CI/CD pipelines', 1, 1, NOW(), NOW()),
('Monitoring & Observability', 'monitoring-observability', 'Monitoring and logging tools', 1, 1, NOW(), NOW()),

-- Best Practices & Guidelines
('Security Best Practices', 'security-best-practices', 'Security guidelines and standards', 1, 1, NOW(), NOW()),
('Cost Optimization', 'cost-optimization', 'Cost management strategies', 1, 1, NOW(), NOW()),
('Performance Guidelines', 'performance-guidelines', 'Performance optimization guides', 1, 1, NOW(), NOW()),
('Disaster Recovery', 'disaster-recovery', 'DR and backup strategies', 1, 1, NOW(), NOW()),

-- Templates & Resources
('Architecture Templates', 'architecture-templates', 'Architecture diagram templates', 1, 1, NOW(), NOW()),
('Code Snippets Library', 'code-snippets-library', 'Reusable code snippets', 1, 1, NOW(), NOW()),
('Runbooks & Playbooks', 'runbooks-playbooks', 'Operational runbooks', 1, 1, NOW(), NOW()),
('FAQs & Troubleshooting', 'faqs-troubleshooting', 'Common questions and solutions', 1, 1, NOW(), NOW());
```

### Step 2: Migrate to Unified Entity Table

After creating shelves, ensure they're in the unified `entities` table:

```sql
-- This should already be done by BookStack's migration system
-- But verify that all shelves exist in entities table:
SELECT e.id, e.name, e.type 
FROM entities e 
WHERE e.type = 'bookshelf' 
ORDER BY e.id;
```

### Step 3: Set Homepage Type

Configure BookStack to use the custom homepage:

```sql
-- Set homepage type to custom navigation
INSERT INTO settings (setting_key, value) VALUES 
('app-homepage-type', 'custom-navigation')
ON DUPLICATE KEY UPDATE value = 'custom-navigation';
```

### Step 4: Configure Sidebar Navigation

Insert the sidebar configuration with 5 headers and 21 links:

```sql
-- Configure custom homepage sidebar
INSERT INTO settings (setting_key, value) VALUES 
('custom-homepage-sidebar', '[
  {"type":"header","text":"Welcome & Onboarding"},
  {"type":"link","shelf_id":8},
  {"type":"link","shelf_id":9},
  {"type":"header","text":"Processes & Methodologies"},
  {"type":"link","shelf_id":10},
  {"type":"link","shelf_id":11},
  {"type":"link","shelf_id":12},
  {"type":"link","shelf_id":13},
  {"type":"link","shelf_id":14},
  {"type":"header","text":"Tools & Technologies"},
  {"type":"link","shelf_id":15},
  {"type":"link","shelf_id":16},
  {"type":"link","shelf_id":17},
  {"type":"link","shelf_id":18},
  {"type":"link","shelf_id":19},
  {"type":"link","shelf_id":20},
  {"type":"header","text":"Best Practices & Guidelines"},
  {"type":"link","shelf_id":21},
  {"type":"link","shelf_id":22},
  {"type":"link","shelf_id":23},
  {"type":"link","shelf_id":24},
  {"type":"header","text":"Templates & Resources"},
  {"type":"link","shelf_id":25},
  {"type":"link","shelf_id":26},
  {"type":"link","shelf_id":27},
  {"type":"link","shelf_id":28}
]')
ON DUPLICATE KEY UPDATE value = '[
  {"type":"header","text":"Welcome & Onboarding"},
  {"type":"link","shelf_id":8},
  {"type":"link","shelf_id":9},
  {"type":"header","text":"Processes & Methodologies"},
  {"type":"link","shelf_id":10},
  {"type":"link","shelf_id":11},
  {"type":"link","shelf_id":12},
  {"type":"link","shelf_id":13},
  {"type":"link","shelf_id":14},
  {"type":"header","text":"Tools & Technologies"},
  {"type":"link","shelf_id":15},
  {"type":"link","shelf_id":16},
  {"type":"link","shelf_id":17},
  {"type":"link","shelf_id":18},
  {"type":"link","shelf_id":19},
  {"type":"link","shelf_id":20},
  {"type":"header","text":"Best Practices & Guidelines"},
  {"type":"link","shelf_id":21},
  {"type":"link","shelf_id":22},
  {"type":"link","shelf_id":23},
  {"type":"link","shelf_id":24},
  {"type":"header","text":"Templates & Resources"},
  {"type":"link","shelf_id":25},
  {"type":"link","shelf_id":26},
  {"type":"link","shelf_id":27},
  {"type":"link","shelf_id":28}
]';
```

### Step 5: Set Homepage Content Page (Optional)

If you want to display a specific page as homepage content:

```sql
-- Set the content page (replace 7 with your page ID)
INSERT INTO settings (setting_key, value) VALUES 
('custom-homepage-content-page', '7')
ON DUPLICATE KEY UPDATE value = '7';
```

### Step 6: Rebuild Permissions

After creating shelves, rebuild permissions so they're visible:

```bash
# Run this in your BookStack container
php artisan bookstack:regenerate-permissions
```

## Quick Setup Script

For easy deployment, use this bash script:

```bash
#!/bin/bash
# File: setup-custom-homepage.sh

echo "Setting up Custom Homepage..."

# Database connection details
DB_HOST="${DB_HOST:-localhost}"
DB_NAME="${DB_DATABASE:-bookstack}"
DB_USER="${DB_USERNAME:-bookstack}"
DB_PASS="${DB_PASSWORD:-secret}"

# Execute SQL setup
mysql -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" <<'EOF'
-- Create shelves
INSERT INTO bookshelves (name, slug, description, created_by, updated_by, created_at, updated_at) VALUES
('Started Guide', 'started-guide', 'Getting started with Cloud COE', 1, 1, NOW(), NOW()),
('New Hire Guide', 'new-hire-guide', 'Onboarding guide for new team members', 1, 1, NOW(), NOW()),
('COE Charter & Missions', 'coe-charter-missions', 'Charter and mission statements', 1, 1, NOW(), NOW()),
('Team Directory & Roles', 'team-directory-roles', 'Team member directory and roles', 1, 1, NOW(), NOW()),
('Cloud Governance Framework', 'cloud-governance-framework', 'Governance policies and framework', 1, 1, NOW(), NOW()),
('Architecture Review Process', 'architecture-review-process', 'Architecture review guidelines', 1, 1, NOW(), NOW()),
('Project Lifecycle & Workflows', 'project-lifecycle-workflows', 'Project management workflows', 1, 1, NOW(), NOW()),
('Cloud Platforms Overview', 'cloud-platforms-overview', 'Overview of cloud platforms', 1, 1, NOW(), NOW()),
('AWS Resources', 'aws-resources', 'AWS documentation and resources', 1, 1, NOW(), NOW()),
('Azure Resources', 'azure-resources', 'Azure documentation and resources', 1, 1, NOW(), NOW()),
('GCP Resources', 'gcp-resources', 'GCP documentation and resources', 1, 1, NOW(), NOW()),
('DevOps & CI/CD', 'devops-cicd', 'DevOps tools and CI/CD pipelines', 1, 1, NOW(), NOW()),
('Monitoring & Observability', 'monitoring-observability', 'Monitoring and logging tools', 1, 1, NOW(), NOW()),
('Security Best Practices', 'security-best-practices', 'Security guidelines and standards', 1, 1, NOW(), NOW()),
('Cost Optimization', 'cost-optimization', 'Cost management strategies', 1, 1, NOW(), NOW()),
('Performance Guidelines', 'performance-guidelines', 'Performance optimization guides', 1, 1, NOW(), NOW()),
('Disaster Recovery', 'disaster-recovery', 'DR and backup strategies', 1, 1, NOW(), NOW()),
('Architecture Templates', 'architecture-templates', 'Architecture diagram templates', 1, 1, NOW(), NOW()),
('Code Snippets Library', 'code-snippets-library', 'Reusable code snippets', 1, 1, NOW(), NOW()),
('Runbooks & Playbooks', 'runbooks-playbooks', 'Operational runbooks', 1, 1, NOW(), NOW()),
('FAQs & Troubleshooting', 'faqs-troubleshooting', 'Common questions and solutions', 1, 1, NOW(), NOW());

-- Set homepage type
INSERT INTO settings (setting_key, value) VALUES 
('app-homepage-type', 'custom-navigation')
ON DUPLICATE KEY UPDATE value = 'custom-navigation';

-- Configure sidebar (note: shelf_id values may need adjustment based on actual IDs)
INSERT INTO settings (setting_key, value) VALUES 
('custom-homepage-sidebar', '[{"type":"header","text":"Welcome & Onboarding"},{"type":"link","shelf_id":8},{"type":"link","shelf_id":9},{"type":"header","text":"Processes & Methodologies"},{"type":"link","shelf_id":10},{"type":"link","shelf_id":11},{"type":"link","shelf_id":12},{"type":"link","shelf_id":13},{"type":"link","shelf_id":14},{"type":"header","text":"Tools & Technologies"},{"type":"link","shelf_id":15},{"type":"link","shelf_id":16},{"type":"link","shelf_id":17},{"type":"link","shelf_id":18},{"type":"link","shelf_id":19},{"type":"link","shelf_id":20},{"type":"header","text":"Best Practices & Guidelines"},{"type":"link","shelf_id":21},{"type":"link","shelf_id":22},{"type":"link","shelf_id":23},{"type":"link","shelf_id":24},{"type":"header","text":"Templates & Resources"},{"type":"link","shelf_id":25},{"type":"link","shelf_id":26},{"type":"link","shelf_id":27},{"type":"link","shelf_id":28}]')
ON DUPLICATE KEY UPDATE value = '[{"type":"header","text":"Welcome & Onboarding"},{"type":"link","shelf_id":8},{"type":"link","shelf_id":9},{"type":"header","text":"Processes & Methodologies"},{"type":"link","shelf_id":10},{"type":"link","shelf_id":11},{"type":"link","shelf_id":12},{"type":"link","shelf_id":13},{"type":"link","shelf_id":14},{"type":"header","text":"Tools & Technologies"},{"type":"link","shelf_id":15},{"type":"link","shelf_id":16},{"type":"link","shelf_id":17},{"type":"link","shelf_id":18},{"type":"link","shelf_id":19},{"type":"link","shelf_id":20},{"type":"header","text":"Best Practices & Guidelines"},{"type":"link","shelf_id":21},{"type":"link","shelf_id":22},{"type":"link","shelf_id":23},{"type":"link","shelf_id":24},{"type":"header","text":"Templates & Resources"},{"type":"link","shelf_id":25},{"type":"link","shelf_id":26},{"type":"link","shelf_id":27},{"type":"link","shelf_id":28}]';

EOF

# Rebuild permissions
echo "Rebuilding permissions..."
php artisan bookstack:regenerate-permissions

echo "Custom homepage setup complete!"
echo "Visit /settings/sidebar to customize the navigation."
```

## Docker Container Setup

If deploying via Docker, you can include this in your startup script:

```dockerfile
# In your Dockerfile or docker-entrypoint.sh
RUN php artisan bookstack:regenerate-permissions
```

Or use docker-compose exec:

```bash
docker-compose exec app bash -c "php artisan bookstack:regenerate-permissions"
```

## Verification

After setup, verify everything is working:

1. **Check Settings Table:**
   ```sql
   SELECT setting_key, value 
   FROM settings 
   WHERE setting_key IN ('app-homepage-type', 'custom-homepage-sidebar', 'custom-homepage-content-page');
   ```

2. **Check Shelves Created:**
   ```sql
   SELECT COUNT(*) as shelf_count FROM entities WHERE type = 'bookshelf';
   ```

3. **Visit Pages:**
   - Homepage: `http://yoursite/`
   - Settings: `http://yoursite/settings/sidebar`
   - Shelf view: Click any shelf from homepage
   - Book view: Click any book from shelf

## Customization

### Adding New Shelf Links

Via UI:
1. Go to `/settings/sidebar`
2. Click "Add Link"
3. Select shelf from dropdown
4. Optionally add custom label
5. Click "Save Changes"

Via Database:
```sql
-- Get current sidebar config
SELECT value FROM settings WHERE setting_key = 'custom-homepage-sidebar';

-- Update with new shelf (add to JSON array)
-- Use the UI method recommended for easier editing
```

### Changing Content Page

1. Go to `/settings/sidebar`
2. Select page from "Content Page" dropdown
3. Click "Save Changes"

Or via SQL:
```sql
UPDATE settings SET value = 'YOUR_PAGE_ID' WHERE setting_key = 'custom-homepage-content-page';
```

## Troubleshooting

### Shelves Not Showing in Sidebar
- Rebuild permissions: `php artisan bookstack:regenerate-permissions`
- Check shelf IDs match in settings JSON
- Verify user has view permissions

### Homepage Not Using Custom Layout
- Check setting: `SELECT value FROM settings WHERE setting_key = 'app-homepage-type';`
- Should be: `custom-navigation`

### Settings Page Not Loading Shelves
- Ensure shelves exist in database
- Check browser console for JavaScript errors
- Verify `window.bookstackShelves` is populated in page source

## Code Credits

Custom homepage implementation by HKS Group.

## Related Files

- Backend Controller: `app/App/CustomHomepageController.php`
- Settings Controller: `app/Settings/SettingController.php`
- Homepage Controller: `app/App/HomeController.php`
- Frontend Component: `resources/js/components/custom-homepage-sidebar.js`
- Templates:
  - `resources/views/home/custom-navigation.blade.php`
  - `resources/views/home/parts/custom-sidebar-display.blade.php`
  - `resources/views/settings/categories/sidebar.blade.php`
  - `resources/views/shelves/show.blade.php`
  - `resources/views/books/show.blade.php`
  - `resources/views/entities/book-tree.blade.php`
  - `resources/views/entities/breadcrumbs.blade.php`

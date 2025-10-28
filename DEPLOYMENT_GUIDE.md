# BookStack Custom Homepage - Deployment Guide

## Overview

This is a customized version of BookStack with an enhanced navigation system featuring:
- Custom homepage with sidebar navigation
- Settings-based configuration at `/settings/sidebar`
- Enhanced shelf, book, and page views with navigation sidebars
- Organized structure with 21 shelves across 5 categories

**Idea and implemented by HKS Group**

## Quick Start

### Option 1: Using Docker (Recommended)

1. **Pull the image:**
   ```bash
   docker pull khanggreen/bookstack-not-free-for-hds:latest
   ```

2. **Run with docker-compose:**
   ```yaml
   version: '3'
   services:
     db:
       image: mysql:8.4
       environment:
         MYSQL_ROOT_PASSWORD: secret
         MYSQL_DATABASE: bookstack
         MYSQL_USER: bookstack
         MYSQL_PASSWORD: secret
       volumes:
         - db_data:/var/lib/mysql
     
     bookstack:
       image: khanggreen/bookstack-not-free-for-hds:latest
       depends_on:
         - db
       environment:
         DB_HOST: db
         DB_DATABASE: bookstack
         DB_USERNAME: bookstack
         DB_PASSWORD: secret
         APP_URL: http://localhost:8080
       ports:
         - "8080:80"
       volumes:
         - storage_data:/app/www/storage
         - public_uploads:/app/www/public/uploads
   
   volumes:
     db_data:
     storage_data:
     public_uploads:
   ```

3. **Start the containers:**
   ```bash
   docker-compose up -d
   ```

4. **Run the initialization script:**
   ```bash
   # Copy the script into the container
   docker cp setup-custom-homepage.sh bookstack:/app/www/
   
   # Execute it
   docker exec -it bookstack bash /app/www/setup-custom-homepage.sh
   ```

5. **Access BookStack:**
   - Homepage: http://localhost:8080
   - Settings: http://localhost:8080/settings/sidebar

### Option 2: Using Pre-built Image with Auto-Init

If you include the setup scripts in your image:

```dockerfile
# In your Dockerfile
FROM khanggreen/bookstack-not-free-for-hds:latest

# Copy initialization scripts
COPY setup-custom-homepage.sh /app/www/
COPY docker-init-custom-homepage.sh /docker-entrypoint.d/

RUN chmod +x /app/www/setup-custom-homepage.sh && \
    chmod +x /docker-entrypoint.d/docker-init-custom-homepage.sh
```

### Option 3: Manual Database Setup

1. **Import the SQL script:**
   ```bash
   mysql -u bookstack -p bookstack < setup-custom-homepage.sql
   ```

2. **Rebuild permissions:**
   ```bash
   php artisan bookstack:regenerate-permissions
   ```

3. **Clear cache:**
   ```bash
   php artisan cache:clear
   php artisan view:clear
   ```

## Database Initialization Details

The setup creates:

### Shelves (21 total)

**Welcome & Onboarding (2)**
- Started Guide
- New Hire Guide

**Processes & Methodologies (5)**
- COE Charter & Missions
- Team Directory & Roles
- Cloud Governance Framework
- Architecture Review Process
- Project Lifecycle & Workflows

**Tools & Technologies (6)**
- Cloud Platforms Overview
- AWS Resources
- Azure Resources
- GCP Resources
- DevOps & CI/CD
- Monitoring & Observability

**Best Practices & Guidelines (4)**
- Security Best Practices
- Cost Optimization
- Performance Guidelines
- Disaster Recovery

**Templates & Resources (4)**
- Architecture Templates
- Code Snippets Library
- Runbooks & Playbooks
- FAQs & Troubleshooting

### Settings

- `app-homepage-type`: `custom-navigation`
- `custom-homepage-sidebar`: JSON array with 5 headers and 21 shelf links
- `custom-homepage-content-page`: (optional) Page ID to display on homepage

## Environment Variables

Standard BookStack environment variables apply:

```env
# Database
DB_HOST=mysql
DB_DATABASE=bookstack
DB_USERNAME=bookstack
DB_PASSWORD=secret

# Application
APP_URL=http://localhost:8080
APP_KEY=base64:...

# Optional: Enable debug mode
APP_DEBUG=false
```

## Customization After Deployment

### Via Web Interface

1. Navigate to `/settings/sidebar`
2. Add/remove/reorder navigation items
3. Select homepage content page
4. Save changes

### Via Database

```sql
-- Update homepage type
UPDATE settings SET value = 'custom-navigation' 
WHERE setting_key = 'app-homepage-type';

-- Update sidebar configuration (JSON)
UPDATE settings SET value = '[...]' 
WHERE setting_key = 'custom-homepage-sidebar';

-- Set homepage content page
UPDATE settings SET value = '7' 
WHERE setting_key = 'custom-homepage-content-page';
```

After database changes:
```bash
php artisan cache:clear
php artisan view:clear
php artisan bookstack:regenerate-permissions
```

## Features

### Custom Homepage
- Tri-layout with sidebar navigation (left), content area (center)
- Organized navigation with collapsible sections
- Direct links to all organizational shelves

### Enhanced Shelf View
- Book Navigation sidebar (left) instead of Details/Recent Activity
- Colored vertical bars for visual hierarchy
- Quick access to all books within shelf

### Enhanced Book View
- Page Navigation sidebar (left) with collapsible chapters
- Removed duplicate navigation from main content
- Clean, focused reading experience

### Enhanced Page View
- Page Navigation showing only pages within current book
- Breadcrumb "Homepage" link returns to custom homepage
- Contextual navigation without clutter

### Settings Page
- Drag-and-drop sidebar editor at `/settings/sidebar`
- Dropdown selectors for shelves and pages
- Real-time preview capability
- Content page selection for homepage

## Troubleshooting

### Shelves Not Appearing

```bash
# Rebuild permissions
docker exec -it bookstack php artisan bookstack:regenerate-permissions

# Check shelf IDs
docker exec -it bookstack mysql -u bookstack -p bookstack -e \
  "SELECT id, name FROM bookshelves ORDER BY id;"
```

### Homepage Shows Default View

```bash
# Check setting
docker exec -it bookstack mysql -u bookstack -p bookstack -e \
  "SELECT value FROM settings WHERE setting_key='app-homepage-type';"

# Should return: custom-navigation
```

### Settings Page Not Loading

```bash
# Clear cache
docker exec -it bookstack php artisan cache:clear
docker exec -it bookstack php artisan view:clear

# Check logs
docker logs bookstack
```

### Cannot Access Settings Page

Ensure you're logged in as admin user. Settings require admin permissions.

## File Structure

Key files in this custom build:

```
app/
  App/
    CustomHomepageController.php    # Sidebar API endpoints
    HomeController.php              # Homepage rendering
  Settings/
    SettingController.php           # Settings page + data loading

resources/
  js/components/
    custom-homepage-sidebar.js      # Sidebar editor component
  views/
    home/
      custom-navigation.blade.php   # Homepage template
      parts/
        custom-sidebar-display.blade.php  # Sidebar display
    settings/categories/
      sidebar.blade.php             # Settings editor page
    shelves/
      show.blade.php                # Enhanced shelf view
    books/
      show.blade.php                # Enhanced book view
    entities/
      book-tree.blade.php           # Page navigation component
      breadcrumbs.blade.php         # Modified breadcrumbs

routes/
  web.php                           # Routes for custom endpoints

Setup Scripts:
  CUSTOM_HOMEPAGE_SETUP.md          # Detailed documentation
  setup-custom-homepage.sql         # SQL initialization
  setup-custom-homepage.sh          # Bash setup script
  docker-init-custom-homepage.sh    # Docker entrypoint script
```

## Updating the Image

To rebuild and push updates:

```bash
# Build your custom image
docker build -t bookstack-app .

# Tag for Docker Hub
docker tag bookstack-app:latest khanggreen/bookstack-not-free-for-hds:latest

# Login to Docker Hub
docker login

# Push
docker push khanggreen/bookstack-not-free-for-hds:latest
```

## Support

For issues specific to the custom homepage implementation, refer to:
- `CUSTOM_HOMEPAGE_SETUP.md` for detailed setup instructions
- Check browser console for JavaScript errors
- Review Docker logs: `docker logs bookstack`
- Verify database settings in `settings` table

For general BookStack issues, see: https://www.bookstackapp.com/docs/

## License

This is based on BookStack which is licensed under MIT License.
Custom homepage modifications by HKS Group.

## Credits

- BookStack: https://github.com/BookStackApp/BookStack
- Custom Homepage Implementation: HKS Group

-- Custom Homepage Database Setup Script
-- Run this script on a fresh BookStack installation to set up the custom homepage
-- 
-- Usage:
--   mysql -u bookstack -p bookstack < setup-custom-homepage.sql
--   OR from within MySQL:
--   source /path/to/setup-custom-homepage.sql

-- Create 21 organizational shelves
INSERT INTO bookshelves (name, slug, description, created_by, updated_by, created_at, updated_at) VALUES
-- Welcome & Onboarding (2 shelves)
('Started Guide', 'started-guide', 'Getting started with Cloud COE', 1, 1, NOW(), NOW()),
('New Hire Guide', 'new-hire-guide', 'Onboarding guide for new team members', 1, 1, NOW(), NOW()),

-- Processes & Methodologies (5 shelves)
('COE Charter & Missions', 'coe-charter-missions', 'Charter and mission statements', 1, 1, NOW(), NOW()),
('Team Directory & Roles', 'team-directory-roles', 'Team member directory and roles', 1, 1, NOW(), NOW()),
('Cloud Governance Framework', 'cloud-governance-framework', 'Governance policies and framework', 1, 1, NOW(), NOW()),
('Architecture Review Process', 'architecture-review-process', 'Architecture review guidelines', 1, 1, NOW(), NOW()),
('Project Lifecycle & Workflows', 'project-lifecycle-workflows', 'Project management workflows', 1, 1, NOW(), NOW()),

-- Tools & Technologies (6 shelves)
('Cloud Platforms Overview', 'cloud-platforms-overview', 'Overview of cloud platforms', 1, 1, NOW(), NOW()),
('AWS Resources', 'aws-resources', 'AWS documentation and resources', 1, 1, NOW(), NOW()),
('Azure Resources', 'azure-resources', 'Azure documentation and resources', 1, 1, NOW(), NOW()),
('GCP Resources', 'gcp-resources', 'GCP documentation and resources', 1, 1, NOW(), NOW()),
('DevOps & CI/CD', 'devops-cicd', 'DevOps tools and CI/CD pipelines', 1, 1, NOW(), NOW()),
('Monitoring & Observability', 'monitoring-observability', 'Monitoring and logging tools', 1, 1, NOW(), NOW()),

-- Best Practices & Guidelines (4 shelves)
('Security Best Practices', 'security-best-practices', 'Security guidelines and standards', 1, 1, NOW(), NOW()),
('Cost Optimization', 'cost-optimization', 'Cost management strategies', 1, 1, NOW(), NOW()),
('Performance Guidelines', 'performance-guidelines', 'Performance optimization guides', 1, 1, NOW(), NOW()),
('Disaster Recovery', 'disaster-recovery', 'DR and backup strategies', 1, 1, NOW(), NOW()),

-- Templates & Resources (4 shelves)
('Architecture Templates', 'architecture-templates', 'Architecture diagram templates', 1, 1, NOW(), NOW()),
('Code Snippets Library', 'code-snippets-library', 'Reusable code snippets', 1, 1, NOW(), NOW()),
('Runbooks & Playbooks', 'runbooks-playbooks', 'Operational runbooks', 1, 1, NOW(), NOW()),
('FAQs & Troubleshooting', 'faqs-troubleshooting', 'Common questions and solutions', 1, 1, NOW(), NOW());

-- Set homepage type to custom navigation
INSERT INTO settings (setting_key, value) VALUES 
('app-homepage-type', 'custom-navigation')
ON DUPLICATE KEY UPDATE value = 'custom-navigation';

-- Configure custom homepage sidebar with 5 headers and 21 shelf links
-- Note: shelf_id values (8-28) assume these are the IDs assigned by the INSERT above
-- If you already have shelves, adjust these IDs accordingly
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

-- Optional: Set a homepage content page (uncomment and set page_id if needed)
-- INSERT INTO settings (setting_key, value) VALUES 
-- ('custom-homepage-content-page', '7')
-- ON DUPLICATE KEY UPDATE value = '7';

-- Verification queries
SELECT '=== Shelves Created ===' as '';
SELECT id, name, slug FROM bookshelves ORDER BY id DESC LIMIT 21;

SELECT '=== Settings Configured ===' as '';
SELECT setting_key, LEFT(value, 50) as value_preview 
FROM settings 
WHERE setting_key IN ('app-homepage-type', 'custom-homepage-sidebar', 'custom-homepage-content-page');

-- Note: After running this script, you must rebuild permissions:
-- docker-compose exec app php artisan bookstack:regenerate-permissions
-- OR
-- php artisan bookstack:regenerate-permissions

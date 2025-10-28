#!/bin/bash
# Custom Homepage Setup Script
# Automates the setup of custom homepage in BookStack
# 
# Usage:
#   ./setup-custom-homepage.sh
#   OR with custom DB credentials:
#   DB_HOST=mysql DB_DATABASE=bookstack DB_USERNAME=user DB_PASSWORD=pass ./setup-custom-homepage.sh

set -e  # Exit on error

echo "================================================"
echo "BookStack Custom Homepage Setup"
echo "Idea and implemented by HKS Group"
echo "================================================"
echo ""

# Database connection details (with defaults)
DB_HOST="${DB_HOST:-localhost}"
DB_DATABASE="${DB_DATABASE:-bookstack}"
DB_USERNAME="${DB_USERNAME:-bookstack}"
DB_PASSWORD="${DB_PASSWORD:-secret}"

# Check if we're in a Docker environment
if [ -f "docker-compose.yml" ]; then
    USE_DOCKER=true
    echo "✓ Detected docker-compose.yml"
    echo "✓ Will use Docker containers"
else
    USE_DOCKER=false
    echo "✓ Using direct database connection"
fi

echo ""
echo "Database Configuration:"
echo "  Host: $DB_HOST"
echo "  Database: $DB_DATABASE"
echo "  Username: $DB_USERNAME"
echo ""

# Function to execute SQL
execute_sql() {
    if [ "$USE_DOCKER" = true ]; then
        docker compose exec -T db mysql -u "$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE"
    else
        mysql -h "$DB_HOST" -u "$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE"
    fi
}

# Function to execute artisan command
run_artisan() {
    if [ "$USE_DOCKER" = true ]; then
        docker compose exec app php artisan "$@"
    else
        php artisan "$@"
    fi
}

echo "Step 1: Creating organizational shelves..."
execute_sql <<'EOF'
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
EOF
echo "✓ Created 21 shelves"

echo ""
echo "Step 2: Configuring homepage type..."
execute_sql <<'EOF'
INSERT INTO settings (setting_key, value) VALUES 
('app-homepage-type', 'custom-navigation')
ON DUPLICATE KEY UPDATE value = 'custom-navigation';
EOF
echo "✓ Set homepage type to custom-navigation"

echo ""
echo "Step 3: Configuring sidebar navigation..."

# Get the shelf IDs that were just created
SHELF_IDS=$(execute_sql -N <<'EOF'
SELECT GROUP_CONCAT(id ORDER BY id SEPARATOR ',') 
FROM bookshelves 
WHERE slug IN (
    'started-guide', 'new-hire-guide', 'coe-charter-missions', 'team-directory-roles',
    'cloud-governance-framework', 'architecture-review-process', 'project-lifecycle-workflows',
    'cloud-platforms-overview', 'aws-resources', 'azure-resources', 'gcp-resources',
    'devops-cicd', 'monitoring-observability', 'security-best-practices', 'cost-optimization',
    'performance-guidelines', 'disaster-recovery', 'architecture-templates', 'code-snippets-library',
    'runbooks-playbooks', 'faqs-troubleshooting'
)
ORDER BY id;
EOF
)

# Convert to array
IFS=',' read -ra SHELF_ID_ARRAY <<< "$SHELF_IDS"

# Build JSON configuration
SIDEBAR_JSON="["
SIDEBAR_JSON+="{\"type\":\"header\",\"text\":\"Welcome & Onboarding\"},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[0]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[1]}},"
SIDEBAR_JSON+="{\"type\":\"header\",\"text\":\"Processes & Methodologies\"},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[2]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[3]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[4]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[5]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[6]}},"
SIDEBAR_JSON+="{\"type\":\"header\",\"text\":\"Tools & Technologies\"},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[7]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[8]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[9]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[10]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[11]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[12]}},"
SIDEBAR_JSON+="{\"type\":\"header\",\"text\":\"Best Practices & Guidelines\"},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[13]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[14]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[15]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[16]}},"
SIDEBAR_JSON+="{\"type\":\"header\",\"text\":\"Templates & Resources\"},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[17]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[18]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[19]}},"
SIDEBAR_JSON+="{\"type\":\"link\",\"shelf_id\":${SHELF_ID_ARRAY[20]}}"
SIDEBAR_JSON+="]"

# Insert sidebar configuration
execute_sql <<EOF
INSERT INTO settings (setting_key, value) VALUES 
('custom-homepage-sidebar', '$SIDEBAR_JSON')
ON DUPLICATE KEY UPDATE value = '$SIDEBAR_JSON';
EOF
echo "✓ Configured sidebar with 5 sections and 21 shelf links"

echo ""
echo "Step 4: Rebuilding permissions..."
run_artisan bookstack:regenerate-permissions
echo "✓ Permissions regenerated"

echo ""
echo "Step 5: Clearing cache..."
run_artisan cache:clear
run_artisan view:clear
echo "✓ Cache cleared"

echo ""
echo "================================================"
echo "✓ Custom Homepage Setup Complete!"
echo "================================================"
echo ""
echo "Next steps:"
echo "  1. Visit your BookStack homepage: http://localhost:8080"
echo "  2. Customize navigation at: http://localhost:8080/settings/sidebar"
echo "  3. Create books and pages within the shelves"
echo ""
echo "Verification:"
execute_sql <<'EOF'
SELECT CONCAT('  - ', COUNT(*), ' shelves created') as result
FROM bookshelves;
EOF

execute_sql <<'EOF'
SELECT CONCAT('  - Homepage type: ', value) as result
FROM settings 
WHERE setting_key = 'app-homepage-type';
EOF

echo ""
echo "Done! 🎉"

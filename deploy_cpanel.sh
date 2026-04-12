#!/bin/bash

echo "=========================================="
echo "IntegrityScan cPanel Deployment Script"
echo "=========================================="
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Step 1: Copy production environment file
echo -e "${YELLOW}Step 1: Setting up production environment...${NC}"
if [ -f .env.production ]; then
    cp .env.production .env
    echo -e "${GREEN}✓ Production .env file copied${NC}"
else
    echo -e "${RED}✗ .env.production not found!${NC}"
    exit 1
fi

# Step 2: Clear all caches
echo ""
echo -e "${YELLOW}Step 2: Clearing caches...${NC}"
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
echo -e "${GREEN}✓ All caches cleared${NC}"

# Step 3: Fix migrations
echo ""
echo -e "${YELLOW}Step 3: Fixing migration records...${NC}"
php fix_migrations.php
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Migration records fixed${NC}"
else
    echo -e "${RED}✗ Failed to fix migrations${NC}"
    exit 1
fi

# Step 4: Run pending migrations
echo ""
echo -e "${YELLOW}Step 4: Running pending migrations...${NC}"
php artisan migrate --force
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Migrations completed${NC}"
else
    echo -e "${RED}✗ Migration failed${NC}"
    exit 1
fi

# Step 5: Create storage symlink
echo ""
echo -e "${YELLOW}Step 5: Creating storage symlink...${NC}"
php artisan storage:link
echo -e "${GREEN}✓ Storage linked${NC}"

# Step 6: Set permissions
echo ""
echo -e "${YELLOW}Step 6: Setting permissions...${NC}"
chmod -R 755 storage bootstrap/cache
echo -e "${GREEN}✓ Permissions set${NC}"

# Step 7: Optimize for production
echo ""
echo -e "${YELLOW}Step 7: Optimizing for production...${NC}"
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo -e "${GREEN}✓ Application optimized${NC}"

# Step 8: Check migration status
echo ""
echo -e "${YELLOW}Step 8: Checking migration status...${NC}"
php artisan migrate:status

# Final summary
echo ""
echo "=========================================="
echo -e "${GREEN}Deployment Complete!${NC}"
echo "=========================================="
echo ""
echo "Next steps:"
echo "1. Visit: https://scan.vla-software.com/integrity"
echo "2. Test plagiarism check feature"
echo "3. Monitor logs: tail -f storage/logs/laravel.log"
echo ""
echo "Database: vlasgfxr_scan"
echo "Python Service: https://integrity-scan.onrender.com"
echo ""

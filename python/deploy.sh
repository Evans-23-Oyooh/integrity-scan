#!/bin/bash

# IntegrityScan Python AI API - Quick Deploy to Render

echo "=========================================="
echo "IntegrityScan AI API - Render Deployment"
echo "=========================================="
echo ""

# Check if git is initialized
if [ ! -d ".git" ]; then
    echo "Initializing git repository..."
    git init
    git add .
    git commit -m "Initial commit: Python AI API"
fi

echo ""
echo "Next steps:"
echo ""
echo "1. Create GitHub repository:"
echo "   - Go to https://github.com/new"
echo "   - Name: integrityscan-ai-api"
echo "   - Create repository"
echo ""
echo "2. Push code to GitHub:"
echo "   git remote add origin https://github.com/YOUR_USERNAME/integrityscan-ai-api.git"
echo "   git branch -M main"
echo "   git push -u origin main"
echo ""
echo "3. Deploy to Render:"
echo "   - Go to https://dashboard.render.com"
echo "   - Click 'New +' → 'Web Service'"
echo "   - Connect your GitHub repository"
echo "   - Select 'integrityscan-ai-api'"
echo "   - Render will auto-detect Dockerfile"
echo "   - Click 'Create Web Service'"
echo ""
echo "4. Get your API URL (after deployment):"
echo "   https://integrityscan-ai-api.onrender.com"
echo ""
echo "5. Update Laravel .env:"
echo "   RAILWAY_API_URL=https://integrityscan-ai-api.onrender.com"
echo ""
echo "6. Test the API:"
echo "   curl https://integrityscan-ai-api.onrender.com/health"
echo ""
echo "=========================================="
echo "Deployment takes 5-10 minutes"
echo "Free tier: $0/month (with cold starts)"
echo "Starter tier: $7/month (always on)"
echo "=========================================="

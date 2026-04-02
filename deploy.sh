#!/bin/bash

# IntegrityScan Railway Deployment Quick Start
# This script helps you deploy to Railway and test locally

set -e

echo "╔════════════════════════════════════════════════════════════╗"
echo "║   IntegrityScan - Railway Deployment Quick Start           ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo ""

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if running from correct directory
if [ ! -f "python/main.py" ]; then
    echo -e "${RED}Error: Run this script from the integrity root directory${NC}"
    exit 1
fi

# Menu
show_menu() {
    echo ""
    echo "What would you like to do?"
    echo "1) Setup for local testing"
    echo "2) Deploy to Railway"
    echo "3) Test local API"
    echo "4) Update .env for Railway"
    echo "5) Check service health"
    echo "6) View deployment guide"
    echo "0) Exit"
    echo ""
    read -p "Enter choice [0-6]: " choice
}

# 1. Setup for local testing
setup_local() {
    echo -e "${YELLOW}Setting up for local testing...${NC}"
    
    # Check Python
    if ! command -v python &> /dev/null; then
        echo -e "${RED}Python not found. Please install Python 3.11+${NC}"
        exit 1
    fi
    
    echo -e "${GREEN}✓ Python found: $(python --version)${NC}"
    
    # Create virtual environment
    if [ ! -d "python/venv" ]; then
        echo "Creating virtual environment..."
        cd python
        python -m venv venv
        cd ..
        echo -e "${GREEN}✓ Virtual environment created${NC}"
    fi
    
    # Activate and install dependencies
    echo "Installing dependencies..."
    source python/venv/Scripts/activate 2>/dev/null || source python/venv/bin/activate
    pip install -r python/requirements.txt -q
    echo -e "${GREEN}✓ Dependencies installed${NC}"
    
    echo ""
    echo -e "${GREEN}Setup complete!${NC}"
    echo "To start the service locally, run:"
    echo "  cd python"
    echo "  source venv/bin/activate  # or venv\\Scripts\\activate on Windows"
    echo "  python -m uvicorn main:app --host 0.0.0.0 --port 8001"
}

# 2. Deploy to Railway
deploy_railway() {
    echo -e "${YELLOW}Preparing for Railway deployment...${NC}"
    
    # Check if git is initialized
    if [ ! -d ".git" ]; then
        echo "Initializing git repository..."
        git init
        git add .
        git commit -m "Initial commit with Railway deployment config"
        echo -e "${GREEN}✓ Git repository initialized${NC}"
    fi
    
    # Check Railway CLI
    if ! command -v railway &> /dev/null; then
        echo -e "${YELLOW}Railway CLI not found. Installing...${NC}"
        npm install -g @railway/cli
    fi
    
    echo ""
    echo -e "${GREEN}Next steps:${NC}"
    echo "1. Go to https://railway.app"
    echo "2. Sign up with GitHub"
    echo "3. Create new project"
    echo "4. Select 'Deploy from GitHub'"
    echo "5. Choose your integrity repository"
    echo "6. Set root directory to: python/"
    echo "7. Add environment variables:"
    echo "   - PORT=8000"
    echo "   - PYTHONUNBUFFERED=1"
    echo "   - PYTHONDONTWRITEBYTECODE=1"
    echo "8. Deploy!"
    echo ""
    echo "After deployment, update .env with your Railway URL"
}

# 3. Test local API
test_local() {
    echo -e "${YELLOW}Testing local API...${NC}"
    
    # Check if service is running
    if ! curl -s http://localhost:8001/health > /dev/null; then
        echo -e "${RED}Error: Service not running on http://localhost:8001${NC}"
        echo "Start it with: cd python && python -m uvicorn main:app --host 0.0.0.0 --port 8001"
        exit 1
    fi
    
    echo -e "${GREEN}✓ Service is running${NC}"
    echo ""
    
    # Test endpoints
    echo "Testing endpoints..."
    
    # Health check
    echo -n "Health check... "
    if curl -s http://localhost:8001/health | grep -q "ok"; then
        echo -e "${GREEN}✓${NC}"
    else
        echo -e "${RED}✗${NC}"
    fi
    
    # AI Detection
    echo -n "AI Detection... "
    if curl -s -X POST http://localhost:8001/detect-ai \
        -H "Content-Type: application/json" \
        -d '{"text": "This is a test sentence."}' | grep -q "ai_score"; then
        echo -e "${GREEN}✓${NC}"
    else
        echo -e "${RED}✗${NC}"
    fi
    
    # Sentiment
    echo -n "Sentiment Analysis... "
    if curl -s -X POST http://localhost:8001/sentiment \
        -H "Content-Type: application/json" \
        -d '{"text": "I love this!"}' | grep -q "sentiment"; then
        echo -e "${GREEN}✓${NC}"
    else
        echo -e "${RED}✗${NC}"
    fi
    
    # Summarization
    echo -n "Summarization... "
    if curl -s -X POST http://localhost:8001/summarize \
        -H "Content-Type: application/json" \
        -d '{"text": "This is a long text that needs to be summarized. It contains multiple sentences and ideas that should be condensed into a shorter version."}' | grep -q "summary"; then
        echo -e "${GREEN}✓${NC}"
    else
        echo -e "${RED}✗${NC}"
    fi
    
    echo ""
    echo -e "${GREEN}All tests completed!${NC}"
}

# 4. Update .env for Railway
update_env() {
    echo -e "${YELLOW}Updating .env for Railway...${NC}"
    
    read -p "Enter your Railway API URL (e.g., https://integrity-main.up.railway.app): " railway_url
    
    if [ -z "$railway_url" ]; then
        echo -e "${RED}URL cannot be empty${NC}"
        return
    fi
    
    # Update .env
    if grep -q "RAILWAY_API_URL=" .env; then
        sed -i "s|RAILWAY_API_URL=.*|RAILWAY_API_URL=$railway_url|" .env
    else
        echo "RAILWAY_API_URL=$railway_url" >> .env
    fi
    
    echo -e "${GREEN}✓ .env updated${NC}"
    echo "RAILWAY_API_URL=$railway_url"
}

# 5. Check service health
check_health() {
    echo -e "${YELLOW}Checking service health...${NC}"
    
    # Check local
    echo -n "Local service (http://localhost:8001)... "
    if curl -s http://localhost:8001/health > /dev/null 2>&1; then
        echo -e "${GREEN}✓ Online${NC}"
    else
        echo -e "${RED}✗ Offline${NC}"
    fi
    
    # Check Railway
    if grep -q "RAILWAY_API_URL=" .env; then
        railway_url=$(grep "RAILWAY_API_URL=" .env | cut -d '=' -f 2)
        echo -n "Railway service ($railway_url)... "
        if curl -s "$railway_url/health" > /dev/null 2>&1; then
            echo -e "${GREEN}✓ Online${NC}"
        else
            echo -e "${RED}✗ Offline${NC}"
        fi
    fi
}

# 6. View deployment guide
view_guide() {
    if command -v less &> /dev/null; then
        less RAILWAY_DEPLOYMENT.md
    else
        cat RAILWAY_DEPLOYMENT.md
    fi
}

# Main loop
while true; do
    show_menu
    
    case $choice in
        1) setup_local ;;
        2) deploy_railway ;;
        3) test_local ;;
        4) update_env ;;
        5) check_health ;;
        6) view_guide ;;
        0) echo "Goodbye!"; exit 0 ;;
        *) echo -e "${RED}Invalid choice${NC}" ;;
    esac
done

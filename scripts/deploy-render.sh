#!/bin/bash

# ============================================================================
# RENDER DEPLOYMENT SCRIPT
# ============================================================================
# Deploys Python FastAPI service to Render with health checks and rollback

set -e

# Configuration
RENDER_API_KEY="${RENDER_API_KEY}"
SERVICE_ID="${1:-}"
ENVIRONMENT="${2:-staging}"
MAX_RETRIES=5
RETRY_DELAY=10

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# ============================================================================
# FUNCTIONS
# ============================================================================

log_info() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

log_warn() {
    echo -e "${YELLOW}[WARN]${NC} $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

check_prerequisites() {
    log_info "Checking prerequisites..."
    
    if [ -z "$RENDER_API_KEY" ]; then
        log_error "RENDER_API_KEY environment variable not set"
        exit 1
    fi
    
    if [ -z "$SERVICE_ID" ]; then
        log_error "SERVICE_ID argument required"
        exit 1
    fi
    
    if ! command -v curl &> /dev/null; then
        log_error "curl is required but not installed"
        exit 1
    fi
    
    log_info "Prerequisites check passed"
}

trigger_deployment() {
    log_info "Triggering deployment for service: $SERVICE_ID"
    
    RESPONSE=$(curl -s -X POST \
        "https://api.render.com/deploy/srv-${SERVICE_ID}?key=${RENDER_API_KEY}" \
        -H "Content-Type: application/json")
    
    if echo "$RESPONSE" | grep -q "error"; then
        log_error "Deployment trigger failed: $RESPONSE"
        return 1
    fi
    
    log_info "Deployment triggered successfully"
    return 0
}

wait_for_deployment() {
    log_info "Waiting for deployment to complete..."
    
    local retry_count=0
    local service_url=""
    
    # Determine service URL based on environment
    if [ "$ENVIRONMENT" = "production" ]; then
        service_url="https://ai-service.integrityscan.com"
    else
        service_url="https://staging-ai-service.integrityscan.com"
    fi
    
    while [ $retry_count -lt $MAX_RETRIES ]; do
        log_info "Health check attempt $((retry_count + 1))/$MAX_RETRIES..."
        
        if curl -f -s "$service_url/health" > /dev/null 2>&1; then
            log_info "Service is healthy"
            return 0
        fi
        
        retry_count=$((retry_count + 1))
        if [ $retry_count -lt $MAX_RETRIES ]; then
            log_warn "Service not ready, retrying in ${RETRY_DELAY}s..."
            sleep $RETRY_DELAY
        fi
    done
    
    log_error "Service failed to become healthy after $MAX_RETRIES attempts"
    return 1
}

run_smoke_tests() {
    log_info "Running smoke tests..."
    
    local service_url=""
    local api_url=""
    local api_token=""
    
    if [ "$ENVIRONMENT" = "production" ]; then
        service_url="https://ai-service.integrityscan.com"
        api_url="https://api.integrityscan.com"
        api_token="${PRODUCTION_API_TOKEN}"
    else
        service_url="https://staging-ai-service.integrityscan.com"
        api_url="https://staging-api.integrityscan.com"
        api_token="${STAGING_API_TOKEN}"
    fi
    
    # Test health endpoint
    log_info "Testing health endpoint..."
    if ! curl -f -s "$service_url/health" > /dev/null; then
        log_error "Health endpoint test failed"
        return 1
    fi
    
    # Test AI detection endpoint
    log_info "Testing AI detection endpoint..."
    RESPONSE=$(curl -s -X POST "$api_url/api/v1/ai-detection/detect" \
        -H "Authorization: Bearer $api_token" \
        -H "Content-Type: application/json" \
        -d '{"text": "This is a test sentence."}')
    
    if echo "$RESPONSE" | grep -q "error"; then
        log_error "AI detection test failed: $RESPONSE"
        return 1
    fi
    
    log_info "All smoke tests passed"
    return 0
}

rollback_deployment() {
    log_warn "Rolling back deployment..."
    
    RESPONSE=$(curl -s -X POST \
        "https://api.render.com/deploy/srv-${SERVICE_ID}/rollback?key=${RENDER_API_KEY}" \
        -H "Content-Type: application/json")
    
    if echo "$RESPONSE" | grep -q "error"; then
        log_error "Rollback failed: $RESPONSE"
        return 1
    fi
    
    log_info "Rollback completed successfully"
    return 0
}

# ============================================================================
# MAIN EXECUTION
# ============================================================================

main() {
    log_info "Starting deployment process for $ENVIRONMENT environment"
    
    check_prerequisites
    
    if ! trigger_deployment; then
        log_error "Failed to trigger deployment"
        exit 1
    fi
    
    if ! wait_for_deployment; then
        log_error "Deployment health check failed"
        rollback_deployment
        exit 1
    fi
    
    if ! run_smoke_tests; then
        log_error "Smoke tests failed"
        rollback_deployment
        exit 1
    fi
    
    log_info "Deployment completed successfully!"
    exit 0
}

main "$@"

#!/bin/bash

# ============================================================================
# AWS EC2 DEPLOYMENT SCRIPT
# ============================================================================
# Deploys Python FastAPI service to AWS EC2 with auto-scaling and monitoring

set -e

# Configuration
AWS_REGION="${AWS_REGION:-us-east-1}"
ENVIRONMENT="${1:-staging}"
INSTANCE_TYPE="${2:-t3.medium}"
MIN_SIZE=1
MAX_SIZE=3
DESIRED_CAPACITY=2

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

log_info() { echo -e "${GREEN}[INFO]${NC} $1"; }
log_warn() { echo -e "${YELLOW}[WARN]${NC} $1"; }
log_error() { echo -e "${RED}[ERROR]${NC} $1"; }

# ============================================================================
# FUNCTIONS
# ============================================================================

check_aws_cli() {
    log_info "Checking AWS CLI..."
    if ! command -v aws &> /dev/null; then
        log_error "AWS CLI not installed"
        exit 1
    fi
    aws --version
}

create_launch_template() {
    log_info "Creating launch template for $ENVIRONMENT..."
    
    TEMPLATE_NAME="integrity-python-ai-${ENVIRONMENT}"
    
    # User data script for EC2 initialization
    USER_DATA=$(cat <<'EOF'
#!/bin/bash
set -e

# Update system
apt-get update
apt-get upgrade -y

# Install Docker
curl -fsSL https://get.docker.com -o get-docker.sh
sh get-docker.sh
usermod -aG docker ec2-user

# Install Docker Compose
curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
chmod +x /usr/local/bin/docker-compose

# Clone repository
cd /opt
git clone https://github.com/your-org/integrity.git
cd integrity

# Create environment file
cat > .env.production << 'ENVEOF'
ENVIRONMENT=production
LOG_LEVEL=INFO
PYTHON_AI_SERVICE_URL=https://ai-service.integrityscan.com
PYTHON_AI_SERVICE_API_KEY=${PYTHON_AI_SERVICE_API_KEY}
ENVEOF

# Start services
docker-compose -f docker-compose.yml up -d

# Install CloudWatch agent
wget https://s3.amazonaws.com/amazoncloudwatch-agent/amazon_linux/amd64/latest/amazon-cloudwatch-agent.rpm
rpm -U ./amazon-cloudwatch-agent.rpm

# Configure CloudWatch
cat > /opt/aws/amazon-cloudwatch-agent/etc/amazon-cloudwatch-agent.json << 'CWEOF'
{
  "metrics": {
    "namespace": "IntegrityScan",
    "metrics_collected": {
      "cpu": {
        "measurement": [
          {
            "name": "cpu_usage_idle",
            "rename": "CPU_IDLE",
            "unit": "Percent"
          }
        ],
        "metrics_collection_interval": 60
      },
      "mem": {
        "measurement": [
          {
            "name": "mem_used_percent",
            "rename": "MEM_USED",
            "unit": "Percent"
          }
        ],
        "metrics_collection_interval": 60
      },
      "disk": {
        "measurement": [
          {
            "name": "used_percent",
            "rename": "DISK_USED",
            "unit": "Percent"
          }
        ],
        "metrics_collection_interval": 60,
        "resources": ["/"]
      }
    }
  },
  "logs": {
    "logs_collected": {
      "files": {
        "collect_list": [
          {
            "file_path": "/var/log/docker.log",
            "log_group_name": "/aws/ec2/integrity-python-ai",
            "log_stream_name": "{instance_id}"
          }
        ]
      }
    }
  }
}
CWEOF

# Start CloudWatch agent
/opt/aws/amazon-cloudwatch-agent/bin/amazon-cloudwatch-agent-ctl \
  -a fetch-config \
  -m ec2 \
  -s \
  -c file:/opt/aws/amazon-cloudwatch-agent/etc/amazon-cloudwatch-agent.json
EOF
)

    # Create launch template
    aws ec2 create-launch-template \
        --launch-template-name "$TEMPLATE_NAME" \
        --version-description "IntegrityScan Python AI Service" \
        --launch-template-data "{
            \"ImageId\": \"ami-0c55b159cbfafe1f0\",
            \"InstanceType\": \"$INSTANCE_TYPE\",
            \"KeyName\": \"integrity-${ENVIRONMENT}\",
            \"SecurityGroupIds\": [\"sg-${ENVIRONMENT}\"],
            \"IamInstanceProfile\": {
                \"Name\": \"integrity-ec2-role\"
            },
            \"UserData\": \"$(echo -n "$USER_DATA" | base64 -w 0)\",
            \"TagSpecifications\": [
                {
                    \"ResourceType\": \"instance\",
                    \"Tags\": [
                        {\"Key\": \"Name\", \"Value\": \"integrity-python-ai-${ENVIRONMENT}\"},
                        {\"Key\": \"Environment\", \"Value\": \"$ENVIRONMENT\"},
                        {\"Key\": \"Service\", \"Value\": \"python-ai\"}
                    ]
                }
            ]
        }" \
        --region "$AWS_REGION"
    
    log_info "Launch template created: $TEMPLATE_NAME"
}

create_auto_scaling_group() {
    log_info "Creating Auto Scaling Group..."
    
    ASG_NAME="integrity-python-ai-${ENVIRONMENT}-asg"
    TEMPLATE_NAME="integrity-python-ai-${ENVIRONMENT}"
    
    aws autoscaling create-auto-scaling-group \
        --auto-scaling-group-name "$ASG_NAME" \
        --launch-template "LaunchTemplateName=$TEMPLATE_NAME,Version=\$Latest" \
        --min-size $MIN_SIZE \
        --max-size $MAX_SIZE \
        --desired-capacity $DESIRED_CAPACITY \
        --vpc-zone-identifier "subnet-12345678,subnet-87654321" \
        --target-group-arns "arn:aws:elasticloadbalancing:${AWS_REGION}:123456789012:targetgroup/integrity-python-ai-${ENVIRONMENT}/1234567890123456" \
        --health-check-type ELB \
        --health-check-grace-period 300 \
        --region "$AWS_REGION"
    
    log_info "Auto Scaling Group created: $ASG_NAME"
}

create_scaling_policies() {
    log_info "Creating scaling policies..."
    
    ASG_NAME="integrity-python-ai-${ENVIRONMENT}-asg"
    
    # Scale up policy
    SCALE_UP_POLICY=$(aws autoscaling put-scaling-policy \
        --auto-scaling-group-name "$ASG_NAME" \
        --policy-name "${ASG_NAME}-scale-up" \
        --policy-type TargetTrackingScaling \
        --target-tracking-configuration "{
            \"TargetValue\": 70.0,
            \"PredefinedMetricSpecification\": {
                \"PredefinedMetricType\": \"ASGAverageCPUUtilization\"
            },
            \"ScaleOutCooldown\": 300,
            \"ScaleInCooldown\": 600
        }" \
        --region "$AWS_REGION" \
        --query 'PolicyARN' \
        --output text)
    
    log_info "Scaling policies created"
}

setup_load_balancer() {
    log_info "Setting up Application Load Balancer..."
    
    ALB_NAME="integrity-python-ai-${ENVIRONMENT}-alb"
    
    # Create ALB
    ALB_ARN=$(aws elbv2 create-load-balancer \
        --name "$ALB_NAME" \
        --subnets subnet-12345678 subnet-87654321 \
        --security-groups sg-${ENVIRONMENT} \
        --scheme internet-facing \
        --type application \
        --region "$AWS_REGION" \
        --query 'LoadBalancers[0].LoadBalancerArn' \
        --output text)
    
    # Create target group
    TG_ARN=$(aws elbv2 create-target-group \
        --name "integrity-python-ai-${ENVIRONMENT}" \
        --protocol HTTP \
        --port 8001 \
        --vpc-id vpc-12345678 \
        --health-check-enabled \
        --health-check-protocol HTTP \
        --health-check-path /health \
        --health-check-interval-seconds 30 \
        --health-check-timeout-seconds 5 \
        --healthy-threshold-count 2 \
        --unhealthy-threshold-count 3 \
        --region "$AWS_REGION" \
        --query 'TargetGroups[0].TargetGroupArn' \
        --output text)
    
    # Create listener
    aws elbv2 create-listener \
        --load-balancer-arn "$ALB_ARN" \
        --protocol HTTPS \
        --port 443 \
        --certificates CertificateArn=arn:aws:acm:${AWS_REGION}:123456789012:certificate/12345678-1234-1234-1234-123456789012 \
        --default-actions Type=forward,TargetGroupArn=$TG_ARN \
        --region "$AWS_REGION"
    
    log_info "Load Balancer configured: $ALB_NAME"
}

setup_monitoring() {
    log_info "Setting up CloudWatch monitoring..."
    
    # Create SNS topic for alarms
    SNS_TOPIC=$(aws sns create-topic \
        --name "integrity-python-ai-${ENVIRONMENT}-alerts" \
        --region "$AWS_REGION" \
        --query 'TopicArn' \
        --output text)
    
    # Create CPU alarm
    aws cloudwatch put-metric-alarm \
        --alarm-name "integrity-python-ai-${ENVIRONMENT}-high-cpu" \
        --alarm-description "Alert when CPU exceeds 80%" \
        --metric-name CPUUtilization \
        --namespace AWS/EC2 \
        --statistic Average \
        --period 300 \
        --threshold 80 \
        --comparison-operator GreaterThanThreshold \
        --evaluation-periods 2 \
        --alarm-actions "$SNS_TOPIC" \
        --region "$AWS_REGION"
    
    # Create memory alarm
    aws cloudwatch put-metric-alarm \
        --alarm-name "integrity-python-ai-${ENVIRONMENT}-high-memory" \
        --alarm-description "Alert when memory exceeds 80%" \
        --metric-name MemoryUtilization \
        --namespace IntegrityScan \
        --statistic Average \
        --period 300 \
        --threshold 80 \
        --comparison-operator GreaterThanThreshold \
        --evaluation-periods 2 \
        --alarm-actions "$SNS_TOPIC" \
        --region "$AWS_REGION"
    
    log_info "CloudWatch monitoring configured"
}

# ============================================================================
# MAIN
# ============================================================================

main() {
    log_info "Starting AWS EC2 deployment for $ENVIRONMENT environment"
    
    check_aws_cli
    create_launch_template
    create_auto_scaling_group
    create_scaling_policies
    setup_load_balancer
    setup_monitoring
    
    log_info "AWS EC2 deployment completed successfully!"
}

main "$@"

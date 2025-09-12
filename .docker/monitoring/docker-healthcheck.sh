#!/bin/bash
# Docker Health Monitoring Script for 1GB Memory Environment
# This script provides comprehensive health checks and resource monitoring

set -euo pipefail

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Configuration
MEMORY_WARNING_THRESHOLD=80    # Warn when memory usage > 80%
MEMORY_CRITICAL_THRESHOLD=90   # Critical when memory usage > 90%
CPU_WARNING_THRESHOLD=75       # Warn when CPU usage > 75%
DISK_WARNING_THRESHOLD=80      # Warn when disk usage > 80%

log_info() {
    echo -e "${BLUE}[INFO]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1"
}

log_warning() {
    echo -e "${YELLOW}[WARN]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1"
}

log_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $(date '+%Y-%m-%d %H:%M:%S') - $1"
}

check_container_health() {
    local container_name=$1
    local status
    
    if ! docker ps --filter "name=${container_name}" --filter "status=running" | grep -q "${container_name}"; then
        log_error "Container ${container_name} is not running"
        return 1
    fi
    
    status=$(docker inspect --format='{{.State.Health.Status}}' "${container_name}" 2>/dev/null || echo "no-healthcheck")
    
    case $status in
        "healthy")
            log_success "Container ${container_name} is healthy"
            return 0
            ;;
        "unhealthy")
            log_error "Container ${container_name} is unhealthy"
            return 1
            ;;
        "starting")
            log_warning "Container ${container_name} is starting"
            return 0
            ;;
        "no-healthcheck")
            log_warning "Container ${container_name} has no healthcheck configured"
            return 0
            ;;
        *)
            log_error "Container ${container_name} has unknown health status: ${status}"
            return 1
            ;;
    esac
}

check_memory_usage() {
    local container_name=$1
    local memory_stats
    
    if ! memory_stats=$(docker stats "${container_name}" --no-stream --format "table {{.MemUsage}}\t{{.MemPerc}}" 2>/dev/null); then
        log_error "Failed to get memory stats for ${container_name}"
        return 1
    fi
    
    local mem_percent
    mem_percent=$(echo "${memory_stats}" | tail -n1 | awk '{print $2}' | sed 's/%//')
    
    if (( $(echo "${mem_percent} > ${MEMORY_CRITICAL_THRESHOLD}" | bc -l) )); then
        log_error "Container ${container_name} memory usage is critical: ${mem_percent}%"
        return 1
    elif (( $(echo "${mem_percent} > ${MEMORY_WARNING_THRESHOLD}" | bc -l) )); then
        log_warning "Container ${container_name} memory usage is high: ${mem_percent}%"
    else
        log_info "Container ${container_name} memory usage is normal: ${mem_percent}%"
    fi
    
    return 0
}

check_database_connectivity() {
    local db_container="mariadb-prod"
    local db_host="localhost"
    local db_port="3306"
    
    log_info "Checking database connectivity..."
    
    if docker exec "${db_container}" mysqladmin ping -h "${db_host}" --silent 2>/dev/null; then
        log_success "Database is accessible"
        
        # Check for slow queries
        local slow_queries
        slow_queries=$(docker exec "${db_container}" mysql -e "SHOW GLOBAL STATUS LIKE 'Slow_queries';" 2>/dev/null | tail -n1 | awk '{print $2}' || echo "0")
        
        if [[ "${slow_queries}" -gt 10 ]]; then
            log_warning "Database has ${slow_queries} slow queries - check slow query log"
        fi
        
        return 0
    else
        log_error "Database is not accessible"
        return 1
    fi
}

check_redis_connectivity() {
    local redis_container="redis-prod"
    
    log_info "Checking Redis connectivity..."
    
    if docker exec "${redis_container}" redis-cli ping 2>/dev/null | grep -q "PONG"; then
        log_success "Redis is accessible"
        
        # Check Redis memory usage
        local redis_memory
        redis_memory=$(docker exec "${redis_container}" redis-cli info memory 2>/dev/null | grep "used_memory_human" | cut -d: -f2 | tr -d '\r')
        log_info "Redis memory usage: ${redis_memory}"
        
        return 0
    else
        log_error "Redis is not accessible"
        return 1
    fi
}

check_application_endpoints() {
    local app_url="${1:-http://localhost}"
    
    log_info "Checking application endpoints..."
    
    # Health check endpoint
    if curl -s -f "${app_url}/health" >/dev/null 2>&1; then
        log_success "Application health endpoint is accessible"
    else
        log_warning "Application health endpoint is not accessible"
    fi
    
    # Main page
    if curl -s -f "${app_url}" >/dev/null 2>&1; then
        log_success "Application main page is accessible"
    else
        log_error "Application main page is not accessible"
        return 1
    fi
    
    return 0
}

check_disk_usage() {
    log_info "Checking disk usage..."
    
    local disk_usage
    disk_usage=$(df -h / | tail -1 | awk '{print $5}' | sed 's/%//')
    
    if [[ "${disk_usage}" -gt "${DISK_WARNING_THRESHOLD}" ]]; then
        log_warning "Disk usage is high: ${disk_usage}%"
    else
        log_info "Disk usage is normal: ${disk_usage}%"
    fi
}

check_log_sizes() {
    log_info "Checking log file sizes..."
    
    local log_dirs=(".logs/nginx" ".logs/php" ".logs/mariadb" ".logs/supervisor")
    
    for log_dir in "${log_dirs[@]}"; do
        if [[ -d "${log_dir}" ]]; then
            local total_size
            total_size=$(du -sh "${log_dir}" 2>/dev/null | awk '{print $1}' || echo "0K")
            log_info "Log directory ${log_dir}: ${total_size}"
        fi
    done
}

generate_report() {
    local exit_code=$1
    local report_file="/tmp/health_report_$(date +%Y%m%d_%H%M%S).txt"
    
    {
        echo "=== Docker Health Check Report ==="
        echo "Timestamp: $(date)"
        echo "Exit Code: ${exit_code}"
        echo ""
        echo "=== Container Status ==="
        docker ps --format "table {{.Names}}\t{{.Status}}\t{{.Ports}}"
        echo ""
        echo "=== Memory Usage ==="
        docker stats --no-stream --format "table {{.Container}}\t{{.CPUPerc}}\t{{.MemUsage}}\t{{.MemPerc}}"
        echo ""
        echo "=== System Resources ==="
        free -h
        echo ""
        df -h
        echo ""
    } > "${report_file}"
    
    log_info "Health report generated: ${report_file}"
    
    if [[ "${exit_code}" -ne 0 ]]; then
        log_error "Health check failed! Check the report for details."
    else
        log_success "All health checks passed!"
    fi
}

main() {
    log_info "Starting Docker environment health check..."
    
    local overall_status=0
    local environment="${1:-production}"
    
    # Set container names based on environment
    local containers
    if [[ "${environment}" == "development" ]]; then
        containers=("laravel-blog-dev" "mariadb-dev" "redis-dev" "nginx-dev")
    else
        containers=("laravel-blog-prod" "mariadb-prod" "redis-prod" "nginx-prod")
    fi
    
    # Check each container
    for container in "${containers[@]}"; do
        if ! check_container_health "${container}"; then
            overall_status=1
        fi
        
        if ! check_memory_usage "${container}"; then
            overall_status=1
        fi
    done
    
    # Check services
    if ! check_database_connectivity; then
        overall_status=1
    fi
    
    if ! check_redis_connectivity; then
        overall_status=1
    fi
    
    # System checks
    check_disk_usage
    check_log_sizes
    
    # Generate report
    generate_report "${overall_status}"
    
    exit "${overall_status}"
}

# Check if script is being sourced or executed
if [[ "${BASH_SOURCE[0]}" == "${0}" ]]; then
    main "$@"
fi
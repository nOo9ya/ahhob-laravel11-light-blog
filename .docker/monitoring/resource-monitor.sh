#!/bin/bash
# Resource Monitoring Script for 1GB Memory Environment
# Monitors and alerts on resource usage with automated responses

set -euo pipefail

# Configuration
ALERT_EMAIL="${ALERT_EMAIL:-admin@localhost}"
MEMORY_ALERT_THRESHOLD=85
CPU_ALERT_THRESHOLD=80
DISK_ALERT_THRESHOLD=85
CHECK_INTERVAL=60  # seconds
LOG_FILE="/var/log/resource-monitor.log"

# Ensure log directory exists
mkdir -p "$(dirname "${LOG_FILE}")"

log_message() {
    echo "$(date '+%Y-%m-%d %H:%M:%S') - $1" | tee -a "${LOG_FILE}"
}

get_container_memory_percent() {
    local container_name=$1
    docker stats "${container_name}" --no-stream --format "{{.MemPerc}}" 2>/dev/null | sed 's/%//' || echo "0"
}

get_container_cpu_percent() {
    local container_name=$1
    docker stats "${container_name}" --no-stream --format "{{.CPUPerc}}" 2>/dev/null | sed 's/%//' || echo "0"
}

get_system_memory_percent() {
    free | grep Mem | awk '{printf("%.1f", ($3/$2) * 100)}'
}

get_disk_usage_percent() {
    df / | tail -1 | awk '{print $5}' | sed 's/%//'
}

restart_container_gracefully() {
    local container_name=$1
    log_message "ALERT: Restarting container ${container_name} due to high resource usage"
    
    # Send SIGTERM first for graceful shutdown
    docker kill --signal=SIGTERM "${container_name}" 2>/dev/null || true
    sleep 10
    
    # Force kill if still running
    if docker ps --filter "name=${container_name}" --filter "status=running" | grep -q "${container_name}"; then
        docker kill "${container_name}" 2>/dev/null || true
    fi
    
    # Start the container
    docker start "${container_name}"
    
    log_message "Container ${container_name} restarted successfully"
}

cleanup_logs() {
    local log_dir=$1
    local max_size_mb=${2:-100}  # Default 100MB
    
    if [[ -d "${log_dir}" ]]; then
        local current_size_mb
        current_size_mb=$(du -sm "${log_dir}" 2>/dev/null | awk '{print $1}' || echo "0")
        
        if [[ "${current_size_mb}" -gt "${max_size_mb}" ]]; then
            log_message "Cleaning up logs in ${log_dir} (${current_size_mb}MB > ${max_size_mb}MB)"
            
            # Keep only last 7 days of logs
            find "${log_dir}" -type f -name "*.log" -mtime +7 -delete 2>/dev/null || true
            
            # Truncate large log files
            find "${log_dir}" -type f -name "*.log" -size +50M -exec truncate -s 10M {} \; 2>/dev/null || true
        fi
    fi
}

optimize_mysql_performance() {
    local mysql_container="${1:-mariadb-prod}"
    
    log_message "Optimizing MySQL performance for ${mysql_container}"
    
    # Flush query cache
    docker exec "${mysql_container}" mysql -e "FLUSH QUERY CACHE;" 2>/dev/null || true
    
    # Optimize tables
    docker exec "${mysql_container}" mysql -e "OPTIMIZE TABLE information_schema.TABLES;" 2>/dev/null || true
    
    # Reset connections if too many
    local connections
    connections=$(docker exec "${mysql_container}" mysql -e "SHOW STATUS LIKE 'Threads_connected';" 2>/dev/null | tail -n1 | awk '{print $2}' || echo "0")
    
    if [[ "${connections}" -gt 20 ]]; then
        log_message "High MySQL connections detected (${connections}), consider restarting"
    fi
}

optimize_redis_performance() {
    local redis_container="${1:-redis-prod}"
    
    log_message "Optimizing Redis performance for ${redis_container}"
    
    # Get memory usage
    local used_memory
    used_memory=$(docker exec "${redis_container}" redis-cli info memory 2>/dev/null | grep "used_memory:" | cut -d: -f2 | tr -d '\r' || echo "0")
    
    # Trigger background save if memory usage is high
    if [[ "${used_memory}" -gt 50000000 ]]; then  # 50MB
        docker exec "${redis_container}" redis-cli bgsave 2>/dev/null || true
        log_message "Redis background save triggered due to high memory usage"
    fi
}

send_alert() {
    local subject=$1
    local body=$2
    
    # Log the alert
    log_message "ALERT: ${subject}"
    log_message "Details: ${body}"
    
    # Send email if mail is available
    if command -v mail >/dev/null 2>&1; then
        echo "${body}" | mail -s "${subject}" "${ALERT_EMAIL}" 2>/dev/null || true
    fi
    
    # Send to syslog
    logger "Laravel Blog Alert: ${subject} - ${body}" || true
}

monitor_containers() {
    local environment="${1:-production}"
    
    # Set container names based on environment
    local containers
    if [[ "${environment}" == "development" ]]; then
        containers=("laravel-blog-dev" "mariadb-dev" "redis-dev" "nginx-dev")
    else
        containers=("laravel-blog-prod" "mariadb-prod" "redis-prod" "nginx-prod")
    fi
    
    for container in "${containers[@]}"; do
        # Skip if container is not running
        if ! docker ps --filter "name=${container}" --filter "status=running" | grep -q "${container}"; then
            continue
        fi
        
        local mem_percent
        local cpu_percent
        
        mem_percent=$(get_container_memory_percent "${container}")
        cpu_percent=$(get_container_cpu_percent "${container}")
        
        # Memory alerts
        if (( $(echo "${mem_percent} > ${MEMORY_ALERT_THRESHOLD}" | bc -l) )); then
            send_alert "High Memory Usage: ${container}" \
                "Container ${container} memory usage: ${mem_percent}%"
            
            # Auto-restart if memory is critically high (>95%)
            if (( $(echo "${mem_percent} > 95" | bc -l) )); then
                restart_container_gracefully "${container}"
            fi
        fi
        
        # CPU alerts
        if (( $(echo "${cpu_percent} > ${CPU_ALERT_THRESHOLD}" | bc -l) )); then
            send_alert "High CPU Usage: ${container}" \
                "Container ${container} CPU usage: ${cpu_percent}%"
        fi
    done
}

monitor_system() {
    local system_memory
    local disk_usage
    
    system_memory=$(get_system_memory_percent)
    disk_usage=$(get_disk_usage_percent)
    
    # System memory alert
    if (( $(echo "${system_memory} > ${MEMORY_ALERT_THRESHOLD}" | bc -l) )); then
        send_alert "High System Memory Usage" \
            "System memory usage: ${system_memory}%"
        
        # Cleanup logs if memory is high
        cleanup_logs ".logs" 50
    fi
    
    # Disk usage alert
    if [[ "${disk_usage}" -gt "${DISK_ALERT_THRESHOLD}" ]]; then
        send_alert "High Disk Usage" \
            "Disk usage: ${disk_usage}%"
        
        # Cleanup logs and temporary files
        cleanup_logs ".logs" 30
        docker system prune -f >/dev/null 2>&1 || true
    fi
}

perform_maintenance() {
    log_message "Performing routine maintenance tasks"
    
    # Optimize database performance
    optimize_mysql_performance
    
    # Optimize Redis performance
    optimize_redis_performance
    
    # Clean up Docker system
    docker system prune -f >/dev/null 2>&1 || true
    
    # Cleanup logs
    cleanup_logs ".logs" 100
    
    log_message "Maintenance tasks completed"
}

main() {
    local environment="${1:-production}"
    local maintenance_counter=0
    
    log_message "Starting resource monitor for ${environment} environment"
    
    while true; do
        # Monitor containers and system
        monitor_containers "${environment}"
        monitor_system
        
        # Perform maintenance every hour (3600 seconds / 60 seconds interval = 60 cycles)
        if [[ $((maintenance_counter % 60)) -eq 0 ]]; then
            perform_maintenance
        fi
        
        maintenance_counter=$((maintenance_counter + 1))
        
        # Reset counter to prevent overflow
        if [[ "${maintenance_counter}" -gt 1000 ]]; then
            maintenance_counter=0
        fi
        
        sleep "${CHECK_INTERVAL}"
    done
}

# Handle signals for graceful shutdown
trap 'log_message "Resource monitor stopping"; exit 0' SIGTERM SIGINT

# Check if script is being sourced or executed
if [[ "${BASH_SOURCE[0]}" == "${0}" ]]; then
    main "$@"
fi
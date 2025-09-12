#!/bin/bash
# .scripts/log-management.sh - 로그 관리 및 백업 스크립트

set -e

PROJECT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
LOG_DIR="$PROJECT_DIR/.logs"
BACKUP_DIR="$PROJECT_DIR/.data/backups/logs"
ENV_FILE=".env.production"

log() {
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a /var/log/log-management.log
}

# 환경 변수 로드
load_env() {
    if [ -f "$ENV_FILE" ]; then
        source $ENV_FILE
    else
        log "WARNING: $ENV_FILE 파일을 찾을 수 없습니다"
    fi
}

# 로그 백업 생성
backup_logs() {
    log "로그 백업 시작..."
    
    mkdir -p $BACKUP_DIR
    
    # 현재 날짜
    BACKUP_DATE=$(date +%Y%m%d_%H%M%S)
    BACKUP_FILE="$BACKUP_DIR/logs_backup_$BACKUP_DATE.tar.gz"
    
    # 로그 파일들 압축
    if [ -d "$LOG_DIR" ]; then
        tar -czf $BACKUP_FILE -C $PROJECT_DIR .logs/
        
        if [ $? -eq 0 ]; then
            log "로그 백업 완료: $BACKUP_FILE"
            
            # 백업 파일 크기 확인
            BACKUP_SIZE=$(du -h $BACKUP_FILE | cut -f1)
            log "백업 파일 크기: $BACKUP_SIZE"
            
            send_notification "📦 로그 백업 완료" "로그 백업이 성공적으로 완료되었습니다. (크기: $BACKUP_SIZE)"
        else
            log "ERROR: 로그 백업 실패"
            send_notification "🚨 로그 백업 실패" "로그 백업 중 오류가 발생했습니다."
            exit 1
        fi
    else
        log "WARNING: 로그 디렉터리를 찾을 수 없습니다: $LOG_DIR"
    fi
}

# logrotate 실행
rotate_logs() {
    log "로그 로테이션 시작..."
    
    # logrotate 설정 파일 경로
    LOGROTATE_CONFIG="$PROJECT_DIR/.docker/logrotate/laravel-blog"
    
    if [ -f "$LOGROTATE_CONFIG" ]; then
        # logrotate 실행 (테스트 모드)
        logrotate -d $LOGROTATE_CONFIG
        
        # 실제 로테이션 실행
        logrotate $LOGROTATE_CONFIG
        
        if [ $? -eq 0 ]; then
            log "로그 로테이션 완료"
        else
            log "WARNING: 로그 로테이션 중 일부 오류 발생"
        fi
    else
        log "WARNING: logrotate 설정 파일을 찾을 수 없습니다: $LOGROTATE_CONFIG"
    fi
}

# 오래된 로그 파일 정리 (180일 이상)
cleanup_old_logs() {
    log "오래된 로그 파일 정리 시작..."
    
    # 압축된 로그 파일 정리 (180일 이상)
    find $LOG_DIR -name "*.gz" -mtime +180 -type f -delete 2>/dev/null || true
    
    # 일반 로그 파일 중 너무 오래된 것들 정리 (90일 이상)
    find $LOG_DIR -name "*.log.*" -mtime +90 -type f -delete 2>/dev/null || true
    
    # 로그 백업 파일 정리 (1년 이상)
    find $BACKUP_DIR -name "logs_backup_*.tar.gz" -mtime +365 -type f -delete 2>/dev/null || true
    
    log "오래된 로그 파일 정리 완료"
}

# Docker 컨테이너 로그 정리
cleanup_docker_logs() {
    log "Docker 컨테이너 로그 정리..."
    
    # 컨테이너 이름 목록
    CONTAINERS=("laravel-blog-prod" "laravel-blog-dev" "nginx-prod" "nginx-dev" "mariadb-prod" "mariadb-dev" "redis-prod" "redis-dev")
    
    for container in "${CONTAINERS[@]}"; do
        if docker ps -a --format "table {{.Names}}" | grep -q "^$container$"; then
            # 컨테이너 로그 크기 확인
            LOG_SIZE=$(docker logs --details $container 2>/dev/null | wc -c)
            
            if [ $LOG_SIZE -gt 104857600 ]; then  # 100MB 이상
                log "컨테이너 $container 로그 크기가 큼: $(($LOG_SIZE / 1024 / 1024))MB"
                
                # 로그를 파일로 백업한 후 Docker 로그 정리는 하지 않음 (Docker 자체 로테이션 사용)
                docker logs $container > "$LOG_DIR/docker-$container-$(date +%Y%m%d).log" 2>&1 || true
            fi
        fi
    done
}

# 로그 디스크 사용량 모니터링
monitor_log_disk_usage() {
    log "로그 디스크 사용량 모니터링..."
    
    # .logs 폴더 크기 확인
    LOGS_SIZE=$(du -sh $LOG_DIR 2>/dev/null | cut -f1 || echo "0B")
    
    # 백업 폴더 크기 확인
    BACKUP_SIZE=$(du -sh $BACKUP_DIR 2>/dev/null | cut -f1 || echo "0B")
    
    log "현재 로그 사용량: $LOGS_SIZE, 백업 사용량: $BACKUP_SIZE"
    
    # 디스크 사용량이 큰 경우 알림
    LOGS_SIZE_MB=$(du -sm $LOG_DIR 2>/dev/null | cut -f1 || echo "0")
    if [ $LOGS_SIZE_MB -gt 1024 ]; then  # 1GB 이상
        send_notification "⚠️ 로그 디스크 사용량 높음" "로그 폴더 크기: $LOGS_SIZE, 백업 폴더 크기: $BACKUP_SIZE"
    fi
}

send_notification() {
    local title="$1"
    local message="$2"
    local notification_sent=false

    # 환경 변수에서 웹훅 URL 읽기
    if [ -f "$ENV_FILE" ]; then
        source $ENV_FILE
    fi

    # 슬랙 알림
    if [ ! -z "$SLACK_WEBHOOK" ]; then
        curl -X POST -H 'Content-type: application/json' \
            --data "{\"text\":\"$title\\n$message\"}" \
            $SLACK_WEBHOOK > /dev/null 2>&1 && notification_sent=true || true
    fi

    # 디스코드 알림
    if [ ! -z "$DISCORD_WEBHOOK" ]; then
        curl -X POST -H 'Content-type: application/json' \
            --data "{\"content\":\"**$title**\\n$message\"}" \
            $DISCORD_WEBHOOK > /dev/null 2>&1 && notification_sent=true || true
    fi

    # 알림 전송 상태 로그
    if [ "$notification_sent" = true ]; then
        log "알림 전송 완료"
    else
        log "WARNING: 설정된 알림 방법이 없거나 알림 전송 실패"
    fi
}

main() {
    log "=== 로그 관리 프로세스 시작 ==="
    
    cd $PROJECT_DIR
    
    # 환경 변수 로드
    load_env
    
    # 작업 수행
    case "${1:-all}" in
        "backup")
            backup_logs
            ;;
        "rotate")
            rotate_logs
            ;;
        "cleanup")
            cleanup_old_logs
            cleanup_docker_logs
            ;;
        "monitor")
            monitor_log_disk_usage
            ;;
        "all")
            rotate_logs
            backup_logs
            cleanup_old_logs
            cleanup_docker_logs
            monitor_log_disk_usage
            ;;
        *)
            echo "사용법: $0 {backup|rotate|cleanup|monitor|all}"
            echo "  backup  - 로그 백업 생성"
            echo "  rotate  - 로그 로테이션 실행"
            echo "  cleanup - 오래된 로그 파일 정리"
            echo "  monitor - 디스크 사용량 모니터링"
            echo "  all     - 모든 작업 실행 (기본값)"
            exit 1
            ;;
    esac
    
    log "=== 로그 관리 프로세스 완료 ==="
}

# 스크립트 실행
main "$@"
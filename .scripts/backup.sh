#!/bin/bash
# .scripts/backup.sh - 백업 스크립트

set -e

PROJECT_DIR="/opt/laravel-blog"
BACKUP_BASE_DIR=".databases/backups"
DAILY_DIR="$BACKUP_BASE_DIR/daily"
WEEKLY_DIR="$BACKUP_BASE_DIR/weekly"
LOG_FILE="/var/log/backup.log"

log() {
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a $LOG_FILE
}

create_backup() {
    local backup_type=$1
    local backup_dir=$2

    log "백업 시작 (유형: $backup_type)"

    mkdir -p $backup_dir

    # 데이터베이스 백업
    BACKUP_FILE="$backup_dir/db_backup_$(date +%Y%m%d_%H%M%S).sql"

    docker compose -f docker-compose.production.yml exec -T mariadb \
        mysqldump -u root -p$DB_ROOT_PASSWORD \
        --single-transaction \
        --routines \
        --triggers \
        $DB_DATABASE > $BACKUP_FILE

    if [ $? -eq 0 ]; then
        log "데이터베이스 백업 완료: $BACKUP_FILE"

        # 압축
        gzip $BACKUP_FILE
        log "백업 파일 압축 완료"

        # 파일 백업 (uploads 등)
        UPLOADS_BACKUP="$backup_dir/uploads_backup_$(date +%Y%m%d_%H%M%S).tar.gz"
        tar -czf $UPLOADS_BACKUP -C storage/app public 2>/dev/null || true

        if [ -f $UPLOADS_BACKUP ] && [ -s $UPLOADS_BACKUP ]; then
            log "파일 백업 완료: $UPLOADS_BACKUP"
        fi

    else
        log "ERROR: 데이터베이스 백업 실패"
        exit 1
    fi
}

cleanup_backups() {
    log "오래된 백업 파일 정리..."

    # 일일 백업 7일 보관
    find $DAILY_DIR -name "*.gz" -mtime +7 -delete 2>/dev/null || true

    # 주간 백업 30일 보관
    find $WEEKLY_DIR -name "*.gz" -mtime +30 -delete 2>/dev/null || true

    log "백업 파일 정리 완료"
}

main() {
    log "=== 백업 프로세스 시작 ==="

    cd $PROJECT_DIR

    # 매일 백업
    create_backup "daily" $DAILY_DIR

    # 주간 백업 (일요일)
    if [ $(date +%u) -eq 7 ]; then
        create_backup "weekly" $WEEKLY_DIR
    fi

    cleanup_backups

    log "=== 백업 프로세스 완료 ==="
}

# 스크립트 실행
main "$@"
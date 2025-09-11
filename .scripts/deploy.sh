#!/bin/bash
# .scripts/deploy.sh - 배포 스크립트

set -e

PROJECT_DIR="/opt/laravel-blog"
BACKUP_DIR=".databases/backups/manual"
LOG_FILE="/var/log/deploy.log"

log() {
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a $LOG_FILE
}

backup_database() {
    log "데이터베이스 백업 시작..."

    mkdir -p $BACKUP_DIR
    BACKUP_FILE="$BACKUP_DIR/backup_$(date +%Y%m%d_%H%M%S).sql"

    docker compose -f docker-compose.production.yml exec -T mariadb \
        mysqladmin -u root -p$DB_ROOT_PASSWORD processlist

    docker compose -f docker-compose.production.yml exec -T mariadb \
        mysqldump -u root -p$DB_ROOT_PASSWORD $DB_DATABASE > $BACKUP_FILE

    if [ $? -eq 0 ]; then
        log "데이터베이스 백업 완료: $BACKUP_FILE"
        gzip $BACKUP_FILE
    else
        log "ERROR: 데이터베이스 백업 실패"
        exit 1
    fi
}

pull_latest_image() {
    log "최신 Docker 이미지 가져오기..."

    docker compose -f docker-compose.production.yml pull app

    if [ $? -eq 0 ]; then
        log "Docker 이미지 업데이트 완료"
    else
        log "ERROR: Docker 이미지 가져오기 실패"
        exit 1
    fi
}

deploy_application() {
    log "애플리케이션 배포 시작..."

    # 새 컨테이너 시작 (무중단 배포)
    docker compose -f docker-compose.production.yml up -d --no-deps app

    # 헬스체크 대기
    log "헬스체크 대기 중..."
    sleep 30

    # 애플리케이션 상태 확인
    if docker compose -f docker-compose.production.yml exec -T app php artisan schedule:list > /dev/null 2>&1; then
        log "애플리케이션 헬스체크 성공"
    else
        log "ERROR: 애플리케이션 헬스체크 실패"
        exit 1
    fi

    # 마이그레이션 실행 (필요시)
    log "데이터베이스 마이그레이션 실행..."
    docker compose -f docker-compose.production.yml exec -T app php artisan migrate --force

    # 캐시 최적화
    log "캐시 최적화 실행..."
    docker compose -f docker-compose.production.yml exec -T app php artisan optimize:clear
    docker compose -f docker-compose.production.yml exec -T app php artisan optimize

    log "배포 완료!"
}

cleanup() {
    log "정리 작업 시작..."

    # 사용하지 않는 Docker 이미지 제거
    docker image prune -f

    # 30일 이상 된 백업 파일 삭제
    find $BACKUP_DIR -name "*.gz" -mtime +30 -delete

    log "정리 작업 완료"
}

main() {
    log "=== 배포 프로세스 시작 ==="

    cd $PROJECT_DIR

    backup_database
    pull_latest_image
    deploy_application
    cleanup

    log "=== 배포 프로세스 완료 ==="
}

# 스크립트 실행
main "$@"
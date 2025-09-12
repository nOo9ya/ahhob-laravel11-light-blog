#!/bin/bash
# .scripts/deploy.sh - 배포 스크립트

set -e

PROJECT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
BACKUP_DIR="$PROJECT_DIR/.data/backups/manual"
LOG_FILE="/var/log/deploy.log"
ENV_FILE=".env.production"

log() {
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a $LOG_FILE
}

# 환경 변수 로드
load_env() {
    if [ -f "$ENV_FILE" ]; then
        source $ENV_FILE
    else
        log "ERROR: $ENV_FILE 파일을 찾을 수 없습니다"
        exit 1
    fi
}

backup_database() {
    log "데이터베이스 백업 시작..."

    mkdir -p $BACKUP_DIR
    BACKUP_FILE="$BACKUP_DIR/backup_$(date +%Y%m%d_%H%M%S).sql"

    docker compose -f docker-compose.production.yml --env-file $ENV_FILE exec -T mariadb \
        mysqladmin -u root -p$DB_ROOT_PASSWORD processlist

    docker compose -f docker-compose.production.yml --env-file $ENV_FILE exec -T mariadb \
        mysqldump -u root -p$DB_ROOT_PASSWORD $DB_DATABASE > $BACKUP_FILE

    if [ $? -eq 0 ]; then
        log "데이터베이스 백업 완료: $BACKUP_FILE"
        gzip $BACKUP_FILE
        send_notification "💾 배포 백업 완료" "배포 전 데이터베이스 백업이 완료되었습니다."
    else
        log "ERROR: 데이터베이스 백업 실패"
        send_notification "🚨 배포 백업 실패" "배포 전 데이터베이스 백업에 실패했습니다."
        exit 1
    fi
}

pull_latest_image() {
    log "최신 Docker 이미지 빌드 시작..."

    # 이미지 pull 대신 build 사용 (로컬 빌드 방식)
    docker compose -f docker-compose.production.yml --env-file $ENV_FILE build --no-cache app

    if [ $? -eq 0 ]; then
        log "Docker 이미지 빌드 완료"
    else
        log "ERROR: Docker 이미지 빌드 실패"
        send_notification "🚨 이미지 빌드 실패" "Docker 이미지 빌드에 실패했습니다."
        exit 1
    fi
}

deploy_application() {
    log "애플리케이션 배포 시작..."

    # 새 컨테이너 시작 (무중단 배포)
    docker compose -f docker-compose.production.yml --env-file $ENV_FILE up -d --no-deps app

    # 헬스체크 대기
    log "헬스체크 대기 중..."
    sleep 30

    # 애플리케이션 상태 확인 (Supervisor 프로세스 상태 확인)
    if docker compose -f docker-compose.production.yml --env-file $ENV_FILE exec -T app supervisorctl status > /dev/null 2>&1; then
        log "애플리케이션 헬스체크 성공"
    else
        log "ERROR: 애플리케이션 헬스체크 실패"
        send_notification "🚨 배포 헬스체크 실패" "애플리케이션 헬스체크에 실패했습니다."
        exit 1
    fi

    # 마이그레이션 실행 (필요시)
    log "데이터베이스 마이그레이션 실행..."
    docker compose -f docker-compose.production.yml --env-file $ENV_FILE exec -T app php artisan migrate --force

    # 캐시 최적화
    log "캐시 최적화 실행..."
    docker compose -f docker-compose.production.yml --env-file $ENV_FILE exec -T app php artisan optimize:clear
    docker compose -f docker-compose.production.yml --env-file $ENV_FILE exec -T app php artisan optimize

    # Cron 작업 설정
    setup_cron_jobs

    log "배포 완료!"
    send_notification "🚀 배포 완료" "애플리케이션이 성공적으로 배포되었습니다."
}

setup_cron_jobs() {
    log "Cron 작업 설정 시작..."

    # Cron 설정 파일 경로
    CRON_CONFIG="$PROJECT_DIR/.docker/cron/laravel-blog-cron"
    SYSTEM_CRON_FILE="/etc/cron.d/laravel-blog"

    if [ -f "$CRON_CONFIG" ]; then
        # PROJECT_DIR을 실제 프로젝트 경로로 치환
        sed "s|PROJECT_DIR=/opt/laravel-blog|PROJECT_DIR=$PROJECT_DIR|g" $CRON_CONFIG > /tmp/laravel-blog-cron

        # 시스템 cron에 설치
        if [ -w "/etc/cron.d" ] || [ "$(whoami)" = "root" ]; then
            sudo cp /tmp/laravel-blog-cron $SYSTEM_CRON_FILE
            sudo chmod 644 $SYSTEM_CRON_FILE
            sudo chown root:root $SYSTEM_CRON_FILE

            # cron 서비스 재시작
            if command -v systemctl >/dev/null 2>&1; then
                sudo systemctl reload cron || sudo systemctl restart cron
            elif command -v service >/dev/null 2>&1; then
                sudo service cron reload || sudo service cron restart
            fi

            log "Cron 작업이 시스템에 등록되었습니다: $SYSTEM_CRON_FILE"
            send_notification "⏰ Cron 설정 완료" "자동화된 로그 관리 및 백업 작업이 등록되었습니다."
        else
            log "WARNING: Cron 설정을 위해 관리자 권한이 필요합니다."
            log "수동으로 설정하세요: sudo cp $CRON_CONFIG $SYSTEM_CRON_FILE"
        fi

        # 임시 파일 정리
        rm -f /tmp/laravel-blog-cron
    else
        log "WARNING: Cron 설정 파일을 찾을 수 없습니다: $CRON_CONFIG"
    fi
}

cleanup() {
    log "정리 작업 시작..."

    # 사용하지 않는 Docker 이미지 제거
    docker image prune -f

    # 30일 이상 된 백업 파일 삭제
    find $BACKUP_DIR -name "*.gz" -mtime +30 -delete 2>/dev/null || true

    log "정리 작업 완료"
}

send_notification() {
    local title="$1"
    local message="$2"
    local notification_sent=false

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
        log "WARNING: 설정된 웹훅이 없거나 알림 전송 실패"
    fi
}

main() {
    log "=== 배포 프로세스 시작 ==="

    cd $PROJECT_DIR
    
    # 환경 변수 로드
    load_env

    backup_database
    pull_latest_image
    deploy_application
    cleanup

    log "=== 배포 프로세스 완료 ==="
}

# 스크립트 실행
main "$@"
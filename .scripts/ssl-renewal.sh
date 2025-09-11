#!/bin/bash
# .scripts/ssl-renewal.sh - SSL 인증서 자동 갱신

set -e

PROJECT_DIR="/opt/laravel-blog"
LOG_FILE="/var/log/ssl-renewal.log"

log() {
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a $LOG_FILE
}

renew_certificates() {
    log "SSL 인증서 갱신 시작"

    cd $PROJECT_DIR

    # 인증서 갱신 시도
    if docker compose -f docker-compose.production.yml run --rm certbot renew --quiet; then
        log "인증서 갱신 성공"

        # Nginx 설정 테스트
        if docker compose -f docker-compose.production.yml exec nginx nginx -t; then
            log "Nginx 설정 테스트 통과"

            # Nginx 리로드
            docker compose -f docker-compose.production.yml exec nginx nginx -s reload
            log "Nginx 리로드 완료"

            # 알림 전송
            send_notification "✅ SSL 인증서 갱신 완료" "archiveskorea.com SSL 인증서가 성공적으로 갱신되었습니다."

        else
            log "ERROR: Nginx 설정 테스트 실패"
            send_notification "🚨 SSL 갱신 후 Nginx 오류" "SSL 인증서는 갱신되었지만 Nginx 설정에 문제가 있습니다."
            exit 1
        fi
    else
        log "인증서 갱신 실패 또는 갱신 불필요"
    fi
}

check_expiry() {
    local cert_file=".docker/ssl/live/archiveskorea.com/fullchain.pem"

    if [ -f "$cert_file" ]; then
        local expiry_date=$(openssl x509 -enddate -noout -in "$cert_file" | cut -d= -f2)
        local expiry_timestamp=$(date -d "$expiry_date" +%s)
        local current_timestamp=$(date +%s)
        local days_until_expiry=$(( (expiry_timestamp - current_timestamp) / 86400 ))

        log "SSL 인증서 만료까지: ${days_until_expiry}일"

        if [ $days_until_expiry -lt 7 ]; then
            send_notification "⚠️ SSL 인증서 만료 임박" "SSL 인증서가 ${days_until_expiry}일 후 만료됩니다."
        fi
    fi
}

send_notification() {
    local title="$1"
    local message="$2"

    # 슬랙 알림
    if [ ! -z "$SLACK_WEBHOOK" ]; then
        curl -X POST -H 'Content-type: application/json' \
            --data "{\"text\":\"$title\\n$message\"}" \
            $SLACK_WEBHOOK > /dev/null 2>&1 || true
    fi

    # 이메일 알림 (선택사항)
    if command -v mail &> /dev/null; then
        echo "$message" | mail -s "$title" admin@archiveskorea.com || true
    fi
}

main() {
    log "=== SSL 인증서 관리 시작 ==="

    renew_certificates
    check_expiry

    # 시스템 정리
    docker system prune -f > /dev/null 2>&1 || true

    log "=== SSL 인증서 관리 완료 ==="
}

# 스크립트 실행
main "$@"
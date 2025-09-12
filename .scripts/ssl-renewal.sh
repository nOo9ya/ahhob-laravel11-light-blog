#!/bin/bash
# .scripts/ssl-renewal.sh - SSL 인증서 자동 갱신

set -e

PROJECT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
LOG_FILE="/var/log/ssl-renewal.log"
ENV_FILE=".env.production"

log() {
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a $LOG_FILE
}

# 도메인 이름을 환경 변수에서 읽기
get_domain() {
    if [ -f "$ENV_FILE" ]; then
        DOMAIN=$(grep "^DOMAIN=" $ENV_FILE | cut -d'=' -f2)
        echo ${DOMAIN:-"ahhob.com"}
    else
        echo "ahhob.com"
    fi
}

renew_certificates() {
    log "SSL 인증서 갱신 시작"

    cd $PROJECT_DIR

    # 환경 변수 파일 확인
    if [ ! -f "$ENV_FILE" ]; then
        log "ERROR: $ENV_FILE 파일을 찾을 수 없습니다"
        exit 1
    fi

    # 인증서 갱신 시도 (Cloudflare 우선)
    if docker compose -f docker-compose.production.yml --env-file $ENV_FILE run --rm certbot renew --quiet; then
        log "인증서 갱신 성공 (Cloudflare)"
        renewal_success=true
    # Route53이 활성화되어 있다면 시도
    elif docker compose -f docker-compose.production.yml --env-file $ENV_FILE ps | grep -q certbot-route53; then
        if docker compose -f docker-compose.production.yml --env-file $ENV_FILE run --rm certbot-route53 renew --quiet; then
            log "인증서 갱신 성공 (Route53)"
            renewal_success=true
        else
            log "인증서 갱신 실패 (Route53)"
            renewal_success=false
        fi
    else
        log "인증서 갱신 실패 또는 갱신 불필요"
        renewal_success=false
    fi

    if [ "$renewal_success" = true ]; then
        # Nginx 설정 테스트
        if docker compose -f docker-compose.production.yml --env-file $ENV_FILE exec nginx nginx -t; then
            log "Nginx 설정 테스트 통과"

            # Nginx 리로드
            docker compose -f docker-compose.production.yml --env-file $ENV_FILE exec nginx nginx -s reload
            log "Nginx 리로드 완료"

            # 알림 전송
            local domain=$(get_domain)
            send_notification "✅ SSL 인증서 갱신 완료" "$domain SSL 인증서가 성공적으로 갱신되었습니다."

        else
            log "ERROR: Nginx 설정 테스트 실패"
            send_notification "🚨 SSL 갱신 후 Nginx 오류" "SSL 인증서는 갱신되었지만 Nginx 설정에 문제가 있습니다."
            exit 1
        fi
    fi
}

check_expiry() {
    local domain=$(get_domain)
    local cert_file=".docker/ssl/live/$domain/fullchain.pem"

    if [ -f "$cert_file" ]; then
        local expiry_date=$(openssl x509 -enddate -noout -in "$cert_file" | cut -d= -f2)
        local expiry_timestamp=$(date -d "$expiry_date" +%s)
        local current_timestamp=$(date +%s)
        local days_until_expiry=$(( (expiry_timestamp - current_timestamp) / 86400 ))

        log "SSL 인증서 만료까지: ${days_until_expiry}일 ($domain)"

        if [ $days_until_expiry -lt 7 ]; then
            send_notification "⚠️ SSL 인증서 만료 임박" "$domain SSL 인증서가 ${days_until_expiry}일 후 만료됩니다."
        fi
    else
        log "WARNING: SSL 인증서 파일을 찾을 수 없습니다: $cert_file"
    fi
}

send_notification() {
    local title="$1"
    local message="$2"
    local domain=$(get_domain)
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

    # 이메일 알림 (선택사항)
    if command -v mail &> /dev/null; then
        echo "$message" | mail -s "$title" admin@$domain && notification_sent=true || true
    fi

    # 알림 전송 상태 로그
    if [ "$notification_sent" = true ]; then
        log "알림 전송 완료"
    else
        log "WARNING: 설정된 알림 방법이 없거나 알림 전송 실패"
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
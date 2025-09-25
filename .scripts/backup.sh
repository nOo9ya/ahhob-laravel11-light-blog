#!/bin/bash
# .scripts/backup.sh - 백업 스크립트

set -e

PROJECT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
BACKUP_BASE_DIR="$PROJECT_DIR/.data/backups"
DAILY_DIR="$BACKUP_BASE_DIR/daily"
WEEKLY_DIR="$BACKUP_BASE_DIR/weekly"
ENV_FILE="${ENV_FILE:-.env.production}"

# 환경에 따른 설정
if [ "$ENV_FILE" = ".env.dev" ]; then
    COMPOSE_FILE="docker-compose.dev.yml"
    CONTAINER_PREFIX="dev"
    LOG_FILE="$PROJECT_DIR/.logs/backup-dev.log"
else
    COMPOSE_FILE="docker-compose.production.yml"
    CONTAINER_PREFIX="prod"
    LOG_FILE="/var/log/backup.log"
fi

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

create_backup() {
    local backup_type=$1
    local backup_dir=$2

    log "백업 시작 (유형: $backup_type)"

    mkdir -p $backup_dir

    # 데이터베이스 백업
    BACKUP_FILE="$backup_dir/db_backup_$(date +%Y%m%d_%H%M%S).sql"

    docker compose -f $COMPOSE_FILE --env-file $ENV_FILE exec -T mariadb \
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
        if [ -d "laravel/storage/app/public" ]; then
            tar -czf $UPLOADS_BACKUP -C laravel/storage/app public 2>/dev/null || true
            
            if [ -f $UPLOADS_BACKUP ] && [ -s $UPLOADS_BACKUP ]; then
                log "파일 백업 완료: $UPLOADS_BACKUP"
            fi
        else
            log "WARNING: 파일 백업 디렉터리를 찾을 수 없습니다"
        fi

        # 로그 백업 (주간 백업시에만)
        if [ "$backup_type" = "weekly" ] && [ -d ".logs" ]; then
            LOGS_BACKUP="$backup_dir/logs_backup_$(date +%Y%m%d_%H%M%S).tar.gz"
            tar -czf $LOGS_BACKUP .logs/ 2>/dev/null || true
            
            if [ -f $LOGS_BACKUP ] && [ -s $LOGS_BACKUP ]; then
                log "로그 백업 완료: $LOGS_BACKUP"
            fi
        fi

        # 백업 파일 전송 (설정된 경우)
        send_backup_files "$backup_type" "$backup_dir"

        # 백업 성공 알림
        send_notification "✅ 백업 완료" "데이터베이스 백업이 성공적으로 완료되었습니다. ($backup_type)"

    else
        log "ERROR: 데이터베이스 백업 실패"
        send_notification "🚨 백업 실패" "데이터베이스 백업에 실패했습니다."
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

send_backup_files() {
    local backup_type="$1"
    local backup_dir="$2"
    local files_sent=false

    log "백업 파일 전송 시작..."

    # 환경 변수에서 전송 설정 확인
    local send_to_discord=${BACKUP_SEND_DISCORD:-false}
    local send_to_slack=${BACKUP_SEND_SLACK:-false}
    local send_via_email=${BACKUP_SEND_EMAIL:-false}
    local max_file_size=${BACKUP_MAX_FILE_SIZE:-25} # MB

    # 오늘 생성된 백업 파일들 찾기
    local today=$(date +%Y%m%d)
    local backup_files=($(find $backup_dir -name "*$today*" -type f -size -${max_file_size}M 2>/dev/null))

    if [ ${#backup_files[@]} -eq 0 ]; then
        log "전송할 백업 파일이 없습니다 (크기 제한: ${max_file_size}MB)"
        return 0
    fi

    for backup_file in "${backup_files[@]}"; do
        local filename=$(basename "$backup_file")
        local filesize=$(du -h "$backup_file" | cut -f1)
        
        log "백업 파일 전송 중: $filename (크기: $filesize)"

        # Discord로 전송
        if [ "$send_to_discord" = "true" ] && [ ! -z "$DISCORD_WEBHOOK" ]; then
            send_file_to_discord "$backup_file" "$filename" "$backup_type" && files_sent=true
        fi

        # Slack으로 전송
        if [ "$send_to_slack" = "true" ] && [ ! -z "$SLACK_WEBHOOK" ]; then
            send_file_to_slack "$backup_file" "$filename" "$backup_type" && files_sent=true
        fi

        # 이메일로 전송
        if [ "$send_via_email" = "true" ] && [ ! -z "$BACKUP_EMAIL_TO" ]; then
            send_file_via_email "$backup_file" "$filename" "$backup_type" && files_sent=true
        fi
    done

    if [ "$files_sent" = true ]; then
        log "백업 파일 전송 완료"
        send_notification "📤 백업 파일 전송 완료" "백업 파일들이 설정된 채널로 전송되었습니다. ($backup_type)"
    else
        log "백업 파일 전송이 설정되지 않았거나 실패했습니다"
    fi
}

send_file_to_discord() {
    local file_path="$1"
    local filename="$2"
    local backup_type="$3"

    if [ ! -f "$file_path" ]; then
        log "ERROR: 파일을 찾을 수 없습니다: $file_path"
        return 1
    fi

    # Discord는 8MB 파일 크기 제한이 있음
    local file_size_mb=$(du -m "$file_path" | cut -f1)
    if [ $file_size_mb -gt 8 ]; then
        log "WARNING: 파일이 너무 큼 (Discord 8MB 제한): $filename"
        return 1
    fi

    # Discord webhook으로 파일 전송
    curl -X POST \
        -F "file=@$file_path" \
        -F "content=**🗄️ 백업 파일 ($backup_type)**\n파일명: \`$filename\`\n생성시간: $(date '+%Y-%m-%d %H:%M:%S')" \
        "$DISCORD_WEBHOOK" > /dev/null 2>&1

    if [ $? -eq 0 ]; then
        log "Discord로 파일 전송 완료: $filename"
        return 0
    else
        log "ERROR: Discord 파일 전송 실패: $filename"
        return 1
    fi
}

send_file_to_slack() {
    local file_path="$1"
    local filename="$2"
    local backup_type="$3"

    if [ ! -f "$file_path" ]; then
        log "ERROR: 파일을 찾을 수 없습니다: $file_path"
        return 1
    fi

    # Slack 파일 업로드를 위해서는 Bot Token이 필요
    if [ -z "$SLACK_BOT_TOKEN" ]; then
        log "WARNING: SLACK_BOT_TOKEN이 설정되지 않아 Slack 파일 전송을 건너뜁니다"
        return 1
    fi

    # Slack API를 통한 파일 업로드
    local response=$(curl -s -X POST \
        -H "Authorization: Bearer $SLACK_BOT_TOKEN" \
        -F "file=@$file_path" \
        -F "filename=$filename" \
        -F "title=백업 파일 ($backup_type)" \
        -F "initial_comment=🗄️ 백업 파일이 생성되었습니다.\n파일명: $filename\n생성시간: $(date '+%Y-%m-%d %H:%M:%S')" \
        -F "channels=$SLACK_CHANNEL" \
        "https://slack.com/api/files.upload")

    if echo "$response" | grep -q '"ok":true'; then
        log "Slack으로 파일 전송 완료: $filename"
        return 0
    else
        log "ERROR: Slack 파일 전송 실패: $filename"
        log "Slack 응답: $response"
        return 1
    fi
}

send_file_via_email() {
    local file_path="$1"
    local filename="$2"
    local backup_type="$3"

    if [ ! -f "$file_path" ]; then
        log "ERROR: 파일을 찾을 수 없습니다: $file_path"
        return 1
    fi

    # 이메일 전송 도구 확인
    if ! command -v mail >/dev/null 2>&1; then
        log "WARNING: mail 명령어를 찾을 수 없어 이메일 전송을 건너뜁니다"
        return 1
    fi

    # 파일 크기 확인 (이메일 첨부파일 제한: 일반적으로 25MB)
    local file_size_mb=$(du -m "$file_path" | cut -f1)
    if [ $file_size_mb -gt 25 ]; then
        log "WARNING: 파일이 너무 큼 (이메일 25MB 제한): $filename"
        return 1
    fi

    # 이메일 제목과 본문
    local subject="[백업] Laravel Blog 백업 파일 - $backup_type"
    local body="안녕하세요,

Laravel Blog 프로젝트의 백업 파일을 전송드립니다.

• 백업 유형: $backup_type
• 파일명: $filename
• 생성시간: $(date '+%Y-%m-%d %H:%M:%S')
• 파일 크기: $(du -h "$file_path" | cut -f1)

첨부된 백업 파일을 안전한 장소에 보관해 주세요.

---
Laravel Blog 자동 백업 시스템"

    # 이메일 전송
    echo "$body" | mail -s "$subject" -a "$file_path" "$BACKUP_EMAIL_TO"

    if [ $? -eq 0 ]; then
        log "이메일로 파일 전송 완료: $filename → $BACKUP_EMAIL_TO"
        return 0
    else
        log "ERROR: 이메일 파일 전송 실패: $filename"
        return 1
    fi
}

main() {
    log "=== 백업 프로세스 시작 ==="

    cd $PROJECT_DIR
    
    # 환경 변수 로드
    load_env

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
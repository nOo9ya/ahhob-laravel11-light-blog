#!/bin/bash
# clean-project.sh - Laravel 프로젝트 불필요한 파일 정리 스크립트

echo "🧹 Laravel 프로젝트 파일 정리 시작..."
echo "===================================="
echo ""

PROJECT_DIR="/home/noo9ya/workspace/projects/ahhob-laravel11-light-blog/laravel"
DELETED_COUNT=0
TOTAL_SIZE=0

# 삭제할 파일 패턴들
declare -a PATTERNS=(
    "*.backup"              # 백업 파일
    "*.bak"                 # 백업 파일
    "*.orig"                # Git merge 원본 파일
    "*.rej"                 # 패치 거부 파일
    "*~"                    # 임시 파일
    "*.tmp"                 # 임시 파일
    "*.swp"                 # Vim swap 파일
    "*.swo"                 # Vim swap 파일
    ".DS_Store"             # macOS 시스템 파일
    "Thumbs.db"             # Windows 썸네일 파일
    "*conflicted*"          # Git 충돌 파일
    ".phpunit.result.cache" # PHPUnit 캐시 파일
    "temp_*.txt"            # 임시 텍스트 파일
    "debug_*.log"           # 디버그 로그 파일
)

# 안전하게 삭제할 수 있는 로그 파일들 (storage/logs 제외)
declare -a LOG_PATTERNS=(
    "*.log.backup"
    "*.log.old"
    "debug.log"
    "error.log"
)

# 함수: 파일 크기 계산
get_file_size() {
    if [[ -f "$1" ]]; then
        stat -c%s "$1" 2>/dev/null || echo 0
    else
        echo 0
    fi
}

# 함수: 파일 삭제 및 로깅
delete_file() {
    local file="$1"
    local size=$(get_file_size "$file")

    if [[ -f "$file" ]]; then
        echo "🗑️  삭제: $file ($(du -h "$file" | cut -f1))"
        rm -f "$file"
        DELETED_COUNT=$((DELETED_COUNT + 1))
        TOTAL_SIZE=$((TOTAL_SIZE + size))
    fi
}

echo "📋 발견된 불필요한 파일들:"
echo ""

# 각 패턴별로 파일 검색 및 삭제
for pattern in "${PATTERNS[@]}"; do
    echo "🔍 검색 중: $pattern"

    # Laravel 디렉토리에서 해당 패턴 검색
    while IFS= read -r -d '' file; do
        delete_file "$file"
    done < <(find "$PROJECT_DIR" -name "node_modules" -prune -o -name "vendor" -prune -o -name ".git" -prune -o -type f -name "$pattern" -print0 2>/dev/null)
done

echo ""
echo "🗂️  로그 파일 정리:"

# storage/logs의 오래된 로그 파일들 (laravel.log 제외)
if [[ -d "$PROJECT_DIR/storage/logs" ]]; then
    for pattern in "${LOG_PATTERNS[@]}"; do
        while IFS= read -r -d '' file; do
            delete_file "$file"
        done < <(find "$PROJECT_DIR/storage/logs" -type f -name "$pattern" -print0 2>/dev/null)
    done

    # 7일 이상 된 로그 파일들 찾기 (laravel.log 제외)
    find "$PROJECT_DIR/storage/logs" -type f -name "*.log" ! -name "laravel.log" -mtime +7 -print0 2>/dev/null | while IFS= read -r -d '' file; do
        delete_file "$file"
    done
fi

echo ""
echo "🔍 특정 파일 검사 및 삭제:"

# 알려진 특정 파일들
SPECIFIC_FILES=(
    "$PROJECT_DIR/temp_nav_addition.txt"
    "$PROJECT_DIR/phpunit.result.cache"
    "$PROJECT_DIR/.phpunit.result.cache"
    "$PROJECT_DIR/composer.lock.backup"
    "$PROJECT_DIR/.env.backup"
    "$PROJECT_DIR/package-lock.json.backup"
)

for file in "${SPECIFIC_FILES[@]}"; do
    if [[ -f "$file" ]]; then
        delete_file "$file"
    fi
done

echo ""
echo "🧹 빈 디렉토리 정리:"

# 빈 디렉토리 찾기 및 삭제 (중요한 Laravel 디렉토리는 제외)
find "$PROJECT_DIR" -type d -empty -not -path "*/storage/*" -not -path "*/bootstrap/cache" -not -path "*/vendor/*" -not -path "*/node_modules/*" -not -path "*/.git/*" 2>/dev/null | while read -r dir; do
    if [[ -d "$dir" ]]; then
        echo "📁 빈 디렉토리 삭제: $dir"
        rmdir "$dir" 2>/dev/null || echo "   ⚠️  삭제 실패 (권한 또는 숨김 파일 존재)"
    fi
done

echo ""
echo "✅ 정리 완료!"
echo "===================="
echo "🗑️  삭제된 파일 수: $DELETED_COUNT"

if [[ $TOTAL_SIZE -gt 0 ]]; then
    # 바이트를 읽기 쉬운 형태로 변환
    if [[ $TOTAL_SIZE -gt 1048576 ]]; then
        SIZE_MB=$((TOTAL_SIZE / 1048576))
        echo "💾 절약된 용량: ${SIZE_MB}MB"
    elif [[ $TOTAL_SIZE -gt 1024 ]]; then
        SIZE_KB=$((TOTAL_SIZE / 1024))
        echo "💾 절약된 용량: ${SIZE_KB}KB"
    else
        echo "💾 절약된 용량: ${TOTAL_SIZE} bytes"
    fi
fi

echo ""
echo "🎯 프로젝트가 깔끔하게 정리되었습니다!"
echo ""
echo "💡 앞으로 이런 파일들을 방지하려면:"
echo "   - .gitignore에 임시 파일 패턴 추가"
echo "   - 개발 시 백업 파일 생성 습관 개선"
echo "   - 정기적으로 이 스크립트 실행"
#!/bin/bash
# deploy-flexible.sh - 환경 자동 감지 및 유연한 배포 스크립트
# WSL, AWS, Azure, Oracle Cloud 등 모든 환경 지원

set -e  # 오류 시 스크립트 중단

echo "🚀 Laravel Blog - 유연한 배포 스크립트"
echo "=================================="

# === 환경 감지 ===
detect_environment() {
    if grep -q "microsoft" /proc/version 2>/dev/null; then
        echo "WSL"
    elif curl -s -m 2 http://169.254.169.254/latest/meta-data/ > /dev/null 2>&1; then
        echo "AWS"
    elif curl -s -m 2 -H "Metadata:true" "http://169.254.169.254/metadata/instance" > /dev/null 2>&1; then
        echo "Azure"
    elif curl -s -m 2 http://169.254.169.254/opc/v1/instance/ > /dev/null 2>&1; then
        echo "Oracle"
    else
        echo "Linux"
    fi
}

# === 현재 사용자 정보 감지 ===
USER_ID=$(id -u)
GROUP_ID=$(id -g)
USER_NAME=$(whoami)
ENVIRONMENT=$(detect_environment)

echo "🌐 감지된 환경: $ENVIRONMENT"
echo "👤 현재 사용자: $USER_NAME ($USER_ID:$GROUP_ID)"

# === 환경변수 설정 ===
export USER_ID=$USER_ID
export GROUP_ID=$GROUP_ID
export USER_NAME=$USER_NAME
export GROUP_NAME=$USER_NAME

# === Docker 이미지 존재 여부 확인 ===
if docker images | grep -q "laravel-blog-flexible"; then
    echo "🔄 기존 Docker 이미지 제거 중..."
    docker rmi $(docker images | grep "laravel-blog-flexible" | awk '{print $3}') 2>/dev/null || true
fi

# === 기존 컨테이너 정리 ===
echo "🧹 기존 컨테이너 정리 중..."
docker-compose -f docker-compose.flexible.yml down 2>/dev/null || true

# === 권한 문제 해결 (WSL 환경용) ===
if [ "$ENVIRONMENT" = "WSL" ]; then
    echo "🔧 WSL 권한 문제 해결 중..."

    # Laravel 디렉토리 권한 복구
    if [ -d "./laravel" ]; then
        # 현재 소유자 확인
        CURRENT_OWNER=$(stat -c "%U:%G" ./laravel 2>/dev/null || echo "unknown")
        echo "현재 laravel 폴더 소유자: $CURRENT_OWNER"

        if [ "$CURRENT_OWNER" != "$USER_NAME:$USER_NAME" ]; then
            echo "권한을 $USER_NAME:$USER_NAME으로 변경 중..."

            # 소유권 변경 (sudo 없이 시도)
            chown -R $USER_ID:$GROUP_ID ./laravel/ 2>/dev/null || {
                echo "⚠️  권한 변경 실패. 수동으로 실행하세요:"
                echo "sudo chown -R $USER_NAME:$USER_NAME ./laravel/"
                echo ""
                read -p "권한을 수동으로 변경했나요? (y/N): " -n 1 -r
                echo
                if [[ ! $REPLY =~ ^[Yy]$ ]]; then
                    echo "❌ 배포 중단. 권한을 먼저 해결하세요."
                    exit 1
                fi
            }
        fi
    fi
fi

# === 환경변수 파일 로드 ===
if [ -f ".env.docker" ]; then
    echo "📋 환경변수 파일 로드 중..."
    set -a  # 모든 변수 자동 export
    source .env.docker
    set +a
else
    echo "⚠️  .env.docker 파일이 없습니다. 기본값 사용."
fi

# === Docker Compose 빌드 및 실행 ===
echo "🐳 Docker 컨테이너 빌드 및 시작..."
docker-compose -f docker-compose.flexible.yml build --no-cache
docker-compose -f docker-compose.flexible.yml up -d

# === 상태 확인 ===
echo ""
echo "⏳ 컨테이너 상태 확인 중..."
sleep 5

if docker-compose -f docker-compose.flexible.yml ps | grep -q "Up"; then
    echo "✅ 배포 성공!"
    echo ""
    echo "🌐 접속 정보:"
    echo "   - 블로그: http://localhost:8080"
    echo "   - 관리자: http://localhost:8080/admin"
    echo ""
    echo "📊 컨테이너 상태:"
    docker-compose -f docker-compose.flexible.yml ps
else
    echo "❌ 배포 실패. 로그를 확인하세요:"
    echo "docker-compose -f docker-compose.flexible.yml logs"
    exit 1
fi

echo ""
echo "🎉 $ENVIRONMENT 환경에서 배포 완료!"
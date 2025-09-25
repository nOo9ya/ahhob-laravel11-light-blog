#!/bin/bash
# fix-wsl-permissions.sh - WSL 환경 권한 문제 해결 전용 스크립트
# Docker 컨테이너가 파일 소유권을 변경했을 때 복구용

echo "🔧 WSL Ubuntu 권한 문제 해결 스크립트"
echo "===================================="

USER_NAME=$(whoami)
USER_ID=$(id -u)
GROUP_ID=$(id -g)

echo "👤 현재 사용자: $USER_NAME ($USER_ID:$GROUP_ID)"
echo ""

# === Laravel 폴더 권한 상태 확인 ===
if [ -d "./laravel" ]; then
    CURRENT_OWNER=$(stat -c "%U:%G" ./laravel 2>/dev/null || echo "unknown")
    CURRENT_NUMERIC=$(stat -c "%u:%g" ./laravel 2>/dev/null || echo "unknown")

    echo "📁 현재 Laravel 폴더 상태:"
    echo "   소유자: $CURRENT_OWNER (숫자: $CURRENT_NUMERIC)"

    # 권한 문제 있는지 확인
    if [ "$CURRENT_NUMERIC" = "82:82" ] || [ "$CURRENT_NUMERIC" = "33:33" ]; then
        echo "❌ Docker 권한 문제 발견! (컨테이너 사용자: $CURRENT_NUMERIC)"
        echo ""

        # 수정 권한 확인
        if [ -w "./laravel" ]; then
            echo "✅ 수정 권한 있음. 자동 복구 중..."
            chown -R $USER_ID:$GROUP_ID ./laravel/
            echo "✅ 권한 복구 완료!"
        else
            echo "⚠️  sudo 권한이 필요합니다."
            echo ""
            echo "다음 명령어를 실행하세요:"
            echo "sudo chown -R $USER_NAME:$USER_NAME ./laravel/"
            echo ""

            read -p "위 명령어를 실행했나요? (y/N): " -n 1 -r
            echo
            if [[ $REPLY =~ ^[Yy]$ ]]; then
                echo "✅ 권한 복구 확인됨!"
            else
                echo "❌ 권한 문제가 해결되지 않았습니다."
                exit 1
            fi
        fi
    else
        echo "✅ 권한 상태 정상!"
    fi
else
    echo "❌ Laravel 폴더를 찾을 수 없습니다."
    exit 1
fi

echo ""
echo "=== 최종 권한 상태 ==="
ls -la ./laravel/ | head -5

echo ""
echo "🎉 WSL 권한 문제 해결 완료!"
echo ""
echo "💡 앞으로 이런 일을 방지하려면:"
echo "   1. Docker 컨테이너 정지: docker-compose down"
echo "   2. 파일 수정 작업"
echo "   3. 테스트할 때만 컨테이너 시작: docker-compose up -d"
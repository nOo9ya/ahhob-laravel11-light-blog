# Makefile - Laravel 11 블로그 DevOps 명령어
# 최적화된 버전 - 핵심 기능만 포함

.PHONY: help up down logs shell migrate test build clean status
.DEFAULT_GOAL := help

# 색상 코드
GREEN=\033[0;32m
YELLOW=\033[1;33m
RED=\033[0;31m
NC=\033[0m # No Color

# 기본 명령어
help: ## 사용 가능한 명령어 표시
	@echo "$(GREEN)Laravel 11 블로그 DevOps 명령어$(NC)"
	@echo "$(YELLOW)========================================$(NC)"
	@echo ""
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "  $(GREEN)%-15s$(NC) %s\n", $$1, $$2}' $(MAKEFILE_LIST)
	@echo ""
	@echo "$(YELLOW)📁 주요 스크립트:$(NC)"
	@echo "  $(GREEN).scripts/deploy-flexible.sh$(NC)     환경변수 기반 자동 배포"
	@echo "  $(GREEN).scripts/fix-wsl-permissions.sh$(NC) WSL 권한 문제 해결"
	@echo "  $(GREEN).scripts/clean-project.sh$(NC)       프로젝트 정리"

# === 핵심 개발 환경 명령어 ===
up: ## 개발환경 시작 (flexible 시스템)
	@echo "$(GREEN)🚀 개발환경 시작 중...$(NC)"
	@if [ -f ".scripts/deploy-flexible.sh" ]; then \
		./.scripts/deploy-flexible.sh; \
	else \
		echo "$(RED)❌ deploy-flexible.sh 스크립트를 찾을 수 없습니다$(NC)"; \
		echo "대체 명령어: docker-compose -f docker-compose.flexible.yml up -d"; \
	fi

down: ## 개발환경 종료
	@echo "$(YELLOW)🛑 개발환경 종료 중...$(NC)"
	docker-compose -f docker-compose.flexible.yml down

logs: ## 실시간 로그 확인
	docker-compose -f docker-compose.flexible.yml logs -f

shell: ## Laravel 컨테이너 접속
	docker-compose -f docker-compose.flexible.yml exec app bash

# === Laravel 개발 명령어 ===
migrate: ## 마이그레이션 실행
	docker-compose -f docker-compose.flexible.yml exec app php artisan migrate

migrate-fresh: ## 마이그레이션 초기화 및 시드
	docker-compose -f docker-compose.flexible.yml exec app php artisan migrate:fresh --seed

test: ## 테스트 실행
	docker-compose -f docker-compose.flexible.yml exec app php artisan test

build: ## 프론트엔드 자산 빌드
	docker-compose -f docker-compose.flexible.yml exec app npm run build

dev-build: ## 프론트엔드 개발용 빌드
	docker-compose -f docker-compose.flexible.yml exec app npm run dev

# === 편의 명령어 ===
artisan: ## Artisan 명령어 실행 (예: make artisan CMD="make:controller Test")
	@if [ -z "$(CMD)" ]; then \
		echo "$(RED)사용법: make artisan CMD=\"명령어\"$(NC)"; \
		echo "예시: make artisan CMD=\"make:controller TestController\""; \
		exit 1; \
	fi
	docker-compose -f docker-compose.flexible.yml exec app php artisan $(CMD)

composer: ## Composer 명령어 실행 (예: make composer CMD="require package")
	@if [ -z "$(CMD)" ]; then \
		echo "$(RED)사용법: make composer CMD=\"명령어\"$(NC)"; \
		echo "예시: make composer CMD=\"require laravel/sanctum\""; \
		exit 1; \
	fi
	docker-compose -f docker-compose.flexible.yml exec app composer $(CMD)

npm: ## NPM 명령어 실행 (예: make npm CMD="install package")
	@if [ -z "$(CMD)" ]; then \
		echo "$(RED)사용법: make npm CMD=\"명령어\"$(NC)"; \
		echo "예시: make npm CMD=\"install vue\""; \
		exit 1; \
	fi
	docker-compose -f docker-compose.flexible.yml exec app npm $(CMD)

# === 유지보수 명령어 ===
status: ## 컨테이너 상태 확인
	@echo "$(GREEN)📊 컨테이너 상태:$(NC)"
	docker-compose -f docker-compose.flexible.yml ps

clean: ## Docker 리소스 정리
	@echo "$(YELLOW)🧹 Docker 리소스 정리 중...$(NC)"
	docker system prune -f
	docker volume prune -f

clean-all: ## 모든 Docker 리소스 정리 (위험!)
	@echo "$(RED)⚠️  모든 Docker 이미지, 컨테이너, 볼륨이 삭제됩니다!$(NC)"
	@echo -n "계속하려면 'yes'를 입력하세요: "
	@read confirm && [ "$$confirm" = "yes" ] || (echo "취소됨" && exit 1)
	docker system prune -a -f --volumes

# === 권한 관리 ===
fix-permissions: ## WSL 권한 문제 해결
	@echo "$(GREEN)🔧 WSL 권한 문제 해결 중...$(NC)"
	@if [ -f ".scripts/fix-wsl-permissions.sh" ]; then \
		./.scripts/fix-wsl-permissions.sh; \
	else \
		echo "$(RED)❌ fix-wsl-permissions.sh 스크립트를 찾을 수 없습니다$(NC)"; \
	fi

clean-project: ## 프로젝트 전체 정리
	@echo "$(GREEN)🧹 프로젝트 정리 중...$(NC)"
	@if [ -f ".scripts/clean-project.sh" ]; then \
		./.scripts/clean-project.sh; \
	else \
		echo "$(RED)❌ clean-project.sh 스크립트를 찾을 수 없습니다$(NC)"; \
	fi

# === 초기화 명령어 ===
init: ## 프로젝트 초기 설정
	@echo "$(GREEN)🎯 프로젝트 초기 설정 시작...$(NC)"
	@if [ ! -f ".env.docker" ]; then \
		echo "$(RED)❌ .env.docker 파일이 필요합니다!$(NC)"; \
		exit 1; \
	fi
	make up
	@echo "$(YELLOW)⏳ 컨테이너 시작 대기 중... (10초)$(NC)"
	sleep 10
	docker-compose -f docker-compose.flexible.yml exec app composer install
	docker-compose -f docker-compose.flexible.yml exec app npm install
	docker-compose -f docker-compose.flexible.yml exec app php artisan key:generate
	make migrate
	make build
	@echo "$(GREEN)✅ 프로젝트 초기 설정 완료!$(NC)"
	@echo "$(GREEN)🌐 http://localhost:8080 에서 확인하세요$(NC)"

reset: ## 개발환경 완전 재설정
	@echo "$(YELLOW)🔄 개발환경 완전 재설정 중...$(NC)"
	make down
	docker-compose -f docker-compose.flexible.yml down -v
	make init

# === 백업 ===
backup: ## 데이터베이스 백업
	@echo "$(GREEN)💾 데이터베이스 백업 중...$(NC)"
	@if [ -f ".scripts/backup.sh" ]; then \
		./.scripts/backup.sh; \
	else \
		echo "$(RED)❌ backup.sh 스크립트를 찾을 수 없습니다$(NC)"; \
	fi

# === 정보 ===
info: ## 프로젝트 정보 출력
	@echo "$(GREEN)📋 Laravel 11 블로그 프로젝트 정보$(NC)"
	@echo "$(YELLOW)====================================$(NC)"
	@echo "프로젝트: 초경량 Laravel 11 통합 웹앱 블로그"
	@echo "목표: 1GB 메모리 이하 환경에서 안정적 동작"
	@echo "아키텍처: Frontend + Backend 통합"
	@echo ""
	@echo "$(GREEN)주요 URL:$(NC)"
	@echo "  블로그 메인: http://localhost:8080"
	@echo "  관리자: http://localhost:8080/admin"
	@echo ""
	@echo "$(GREEN)개발 가이드:$(NC)"
	@echo "  CLAUDE.md - 프로젝트 개발 가이드"
	@echo "  docs/prd.md - 제품 요구사항 문서"
# Makefile - 편의 명령어 모음

.PHONY: help dev-up dev-down dev-build dev-shell prod-up prod-down prod-deploy backup ssl-init

# 기본 명령어 - 도움말
help: ## 사용 가능한 명령어 표시
	@echo "Docker Laravel 11 light Blog 프로젝트 관리 명령어:"
	@echo ""
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "  %-20s %s\n", $$1, $$2}' $(MAKEFILE_LIST)

# 개발환경 명령어 (환경 변수 파일 사용)
dev-up: ## 개발환경 시작
	docker compose -f docker-compose.dev.yml --env-file .env.dev up -d

dev-down: ## 개발환경 종료
	docker compose -f docker-compose.dev.yml --env-file .env.dev down

dev-build: ## 개발환경 이미지 빌드
	docker compose -f docker-compose.dev.yml --env-file .env.dev build --no-cache

dev-shell: ## Laravel 컨테이너 접속
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app bash

dev-logs: ## 개발환경 로그 확인
	docker compose -f docker-compose.dev.yml --env-file .env.dev logs -f

dev-install: ## Laravel 의존성 설치
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app composer install
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app npm install

dev-migrate: ## 개발환경 마이그레이션 실행
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app php artisan migrate

dev-seed: ## 개발환경 시더 실행
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app php artisan db:seed

dev-test: ## 개발환경 테스트 실행
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app php artisan test

dev-frontend: ## 프론트엔드 개발 서버 시작 (Vite HMR 포함)
	docker compose -f docker-compose.dev.yml --env-file .env.dev --profile frontend up -d

dev-frontend-logs: ## 프론트엔드 개발 서버 로그 확인
	docker compose -f docker-compose.dev.yml --env-file .env.dev logs -f node

dev-build-assets: ## 프론트엔드 자산 빌드 (프로덕션)
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app npm run build

# 프로덕션 환경 명령어 (환경 변수 파일 사용)
prod-up: ## 프로덕션 환경 시작 (완전 자동화)
	@echo "🚀 Starting production environment with zero manual intervention..."
	@echo "📋 Checking environment file..."
	@test -f .env.production || (echo "❌ .env.production not found!" && exit 1)
	@echo "🔧 Starting services with automated permission setup..."
	docker compose -f docker-compose.production.yml --env-file .env.production up -d
	@echo "⏳ Waiting for services to be healthy..."
	@timeout 300 sh -c 'until docker compose -f docker-compose.production.yml --env-file .env.production ps | grep -q "healthy"; do sleep 2; done' || (echo "❌ Services failed to start within 5 minutes" && exit 1)
	@echo "✅ Production environment is ready!"
	@echo "📊 Service status:"
	@docker compose -f docker-compose.production.yml --env-file .env.production ps

prod-down: ## 프로덕션 환경 종료
	docker compose -f docker-compose.production.yml --env-file .env.production down

prod-build: ## 프로덕션 이미지 빌드
	docker compose -f docker-compose.production.yml --env-file .env.production build --no-cache

prod-deploy: ## 프로덕션 배포 (백업 포함)
	@echo "프로덕션 배포 시작..."
	docker compose -f docker-compose.production.yml --env-file .env.production down
	docker compose -f docker-compose.production.yml --env-file .env.production build --no-cache
	docker compose -f docker-compose.production.yml --env-file .env.production up -d
	sleep 30
	docker compose -f docker-compose.production.yml --env-file .env.production exec -T app php artisan migrate --force
	make prod-optimize

prod-logs: ## 프로덕션 로그 확인
	docker compose -f docker-compose.production.yml --env-file .env.production logs -f

prod-shell: ## 프로덕션 Laravel 컨테이너 접속
	docker compose -f docker-compose.production.yml --env-file .env.production exec app bash

prod-optimize: ## Laravel 최적화 실행
	docker compose -f docker-compose.production.yml --env-file .env.production exec app php artisan config:cache
	docker compose -f docker-compose.production.yml --env-file .env.production exec app php artisan route:cache
	docker compose -f docker-compose.production.yml --env-file .env.production exec app php artisan view:cache

# SSL 관련 명령어
ssl-init: ## SSL 인증서 초기 발급 (Cloudflare DNS)
	docker compose -f docker-compose.production.yml --env-file .env.production --profile ssl-init up certbot

ssl-init-route53: ## SSL 인증서 초기 발급 (AWS Route53 DNS)
	docker compose -f docker-compose.production.yml --env-file .env.production --profile ssl-init-route53 up certbot-route53

ssl-renew: ## SSL 인증서 갱신
	./scripts/ssl-renewal.sh

# 백업 및 복원
backup: ## 데이터베이스 백업
	./.scripts/backup.sh

backup-restore: ## 백업 복원 (파일명 지정 필요: make backup-restore FILE=backup.sql.gz)
	@if [ -z "$(FILE)" ]; then \
	    echo "사용법: make backup-restore FILE=backup_filename.sql.gz"; \
	    exit 1; \
	fi
	@echo "백업 복원 중: $(FILE)"
	gunzip -c .databases/backups/$(FILE) | docker compose -f docker-compose.production.yml exec -T mariadb mysql -u root -p$(DB_ROOT_PASSWORD) $(DB_DATABASE)

backup-send-test: ## 백업 파일 전송 테스트 (프로덕션 환경)
	@echo "백업 파일 전송 테스트 실행..."
	@./.scripts/backup.sh && echo "백업 및 전송 테스트 완료"

dev-backup-test: ## 개발환경 백업 파일 전송 테스트
	@echo "개발환경 백업 파일 전송 테스트 실행..."
	@PROJECT_DIR="$(shell pwd)" ENV_FILE=".env.dev" ./.scripts/backup.sh && echo "개발환경 백업 및 전송 테스트 완료"

# 모니터링 및 유지보수
monitor: ## 시스템 모니터링 실행
	./scripts/monitor.sh

status: ## 모든 컨테이너 상태 확인
	@echo "=== 개발환경 컨테이너 상태 ==="
	docker compose -f docker-compose.dev.yml ps 2>/dev/null || echo "개발환경이 실행되지 않음"
	@echo ""
	@echo "=== 프로덕션 컨테이너 상태 ==="
	docker compose -f docker-compose.production.yml ps 2>/dev/null || echo "프로덕션 환경이 실행되지 않음"

clean: ## 사용하지 않는 Docker 리소스 정리
	docker system prune -f
	docker volume prune -f

clean-all: ## 모든 Docker 리소스 정리 (위험!)
	@echo "⚠️  모든 Docker 이미지, 컨테이너, 볼륨이 삭제됩니다!"
	@echo "계속하려면 'yes'를 입력하세요:"
	@read confirm && [ "$confirm" = "yes" ] || exit 1
	docker system prune -a -f --volumes

# Laravel 관련 명령어
artisan: ## Artisan 명령어 실행 (예: make artisan CMD="make:controller BlogController")
	@if [ -z "$(CMD)" ]; then \
	    echo "사용법: make artisan CMD=\"명령어\""; \
	    echo "예시: make artisan CMD=\"make:controller BlogController\""; \
	    exit 1; \
	fi
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app php artisan $(CMD)

composer: ## Composer 명령어 실행 (예: make composer CMD="require package-name")
	@if [ -z "$(CMD)" ]; then \
	    echo "사용법: make composer CMD=\"명령어\""; \
	    echo "예시: make composer CMD=\"require laravel/sanctum\""; \
	    exit 1; \
	fi
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app composer $(CMD)

npm: ## NPM 명령어 실행 (예: make npm CMD="install package-name")
	@if [ -z "$(CMD)" ]; then \
	    echo "사용법: make npm CMD=\"명령어\""; \
	    echo "예시: make npm CMD=\"install vue\""; \
	    exit 1; \
	fi
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app npm $(CMD)

# 설정 및 초기화
init-dev: ## 개발환경 초기 설정
	@echo "개발환경 초기 설정 시작..."
	@if [ ! -f .env.dev ]; then \
	    echo "❌ .env.dev 파일이 필요합니다!"; \
	    echo "   .env.dev 파일을 확인하세요."; \
	    exit 1; \
	fi
	make dev-build
	make dev-up
	sleep 10
	make dev-install
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app php artisan key:generate
	make dev-migrate
	@echo "개발환경 설정 완료!"
	@echo "http://localhost:8080 에서 확인하세요."

init-prod: ## 프로덕션 환경 초기 설정
	@echo "프로덕션 환경 초기 설정 시작..."
	@if [ ! -f .env.production ]; then \
	    echo "❌ .env.production 파일이 필요합니다!"; \
	    echo "   .env.production 파일을 확인하세요."; \
	    exit 1; \
	fi
	make ssl-init
	make prod-build
	make prod-up
	sleep 30
	docker compose -f docker-compose.production.yml --env-file .env.production exec app php artisan migrate --force
	make prod-optimize
	@echo "프로덕션 환경 설정 완료!"

# 개발 워크플로우
dev-reset: ## 개발환경 완전 재설정
	make dev-down
	docker compose -f docker-compose.dev.yml down -v
	make dev-build
	make init-dev

# Supervisor 관리
supervisor-status: ## Supervisor 프로세스 상태 확인
	docker compose -f docker-compose.production.yml --env-file .env.production exec app supervisorctl status

supervisor-restart: ## Supervisor 프로세스 재시작
	docker compose -f docker-compose.production.yml --env-file .env.production exec app supervisorctl restart all

supervisor-logs: ## Supervisor 로그 확인
	docker compose -f docker-compose.production.yml --env-file .env.production exec app supervisorctl tail -f all

dev-supervisor-status: ## 개발환경 Supervisor 프로세스 상태 확인
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app supervisorctl status

dev-supervisor-restart: ## 개발환경 Supervisor 프로세스 재시작
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app supervisorctl restart all

# 보안 및 업데이트
security-check: ## 보안 취약점 체크
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app composer audit
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app npm audit

update-deps: ## 의존성 업데이트
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app composer update
	docker compose -f docker-compose.dev.yml --env-file .env.dev exec app npm update

# 로그 관리
log-backup: ## 로그 백업 생성
	./.scripts/log-management.sh backup

log-rotate: ## 로그 로테이션 실행
	./.scripts/log-management.sh rotate

log-cleanup: ## 오래된 로그 파일 정리
	./.scripts/log-management.sh cleanup

log-monitor: ## 로그 디스크 사용량 모니터링
	./.scripts/log-management.sh monitor

log-manage: ## 전체 로그 관리 (로테이션, 백업, 정리, 모니터링)
	./.scripts/log-management.sh all
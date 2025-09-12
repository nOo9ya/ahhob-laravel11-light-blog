# 프로젝트 클론 후 초기 설정

## 저장소 클론
```bash
git clone git@github.com:nOo9ya/ahhob-laravel11-light-blog.git
cd ahhob-laravel11-light-blog
```

## develop 브랜치에서 개발하기
```bash
# 원격 브랜치 정보 가져오기
git fetch origin

# develop 브랜치로 전환
git checkout develop

# 브랜치 추적 상태 확인
git branch -vv
```

## 원격 저장소 관리

### 현재 원격 저장소 확인
```bash
git remote -v
```

### 원격 저장소 추가 (필요시)
```bash
# HTTPS 방식
git remote add origin https://github.com/nOo9ya/ahhob-laravel11-light-blog.git

# SSH 방식 (권장)
git remote add origin git@github.com:nOo9ya/ahhob-laravel11-light-blog.git
```

### 원격 저장소 URL 변경
```bash
# HTTPS에서 SSH로 변경
git remote set-url origin git@github.com:nOo9ya/ahhob-laravel11-light-blog.git

# SSH에서 HTTPS로 변경  
git remote set-url origin https://github.com/nOo9ya/ahhob-laravel11-light-blog.git
```

# 프로젝트 아키텍처

## Supervisor 기반 통합 컨테이너 구조

이 프로젝트는 **Supervisor**를 사용하여 단일 컨테이너에서 여러 프로세스를 효율적으로 관리합니다:

### **컨테이너 구성**
```
app 컨테이너 (PHP 8.3 + Supervisor):
├── PHP-FPM          # 웹 요청 처리
├── Laravel Scheduler # cron 작업 (매분 실행)
└── Queue Worker     # 백그라운드 작업 처리
```

### **장점**
- **리소스 효율성**: 3개 컨테이너 → 1개 컨테이너로 통합 (메모리 60-70% 절약)
- **프로세스 관리**: 자동 재시작, 로깅, 모니터링 기능 제공
- **운영 편의성**: 중앙화된 로그 관리 및 헬스체크
- **확장성**: 필요시 개별 컨테이너로 분리 가능

### **Supervisor 명령어**
```bash
# 프로세스 상태 확인
make supervisor-status

# 프로세스 재시작
make supervisor-restart

# 실시간 로그 확인
make supervisor-logs
```

---

# 환경 설정

## 환경 변수 파일 설정

프로젝트에서 사용하는 환경 변수 파일들:

### 1. 개발환경 (`.env.dev`)
개발환경에서 사용하는 Docker Compose 변수들
```bash
# 예제 파일에서 복사하여 사용
cp .env.dev.example .env.dev
# 로컬 수정이 필요한 경우
cp .env.dev.example .env.dev.local
```

### 2. 운영환경 (`.env.production`)
운영환경에서 사용하는 Docker Compose 변수들
```bash
# 예제 파일에서 복사하여 설정 (보안 값들을 실제 값으로 변경 필요)
cp .env.production.example .env.production
# 또는 로컬 파일로 복사
cp .env.production.example .env.production.local
# .env.production에서 다음 값들을 수정:
# - DB_ROOT_PASSWORD: 실제 루트 패스워드
# - DB_PASSWORD: 실제 데이터베이스 패스워드  
# - SSL_EMAIL: 실제 이메일 주소
# - SLACK_WEBHOOK: 실제 슬랙 웹훅 URL
# - DISCORD_WEBHOOK: 실제 디스코드 웹훅 URL
```

### 3. GitHub Actions (`.env.github`)
GitHub Actions에서 사용할 시크릿들의 참조 파일
```bash
# 예제 파일에서 복사하여 참조
cp .env.github.example .env.github
# 이 파일의 변수들을 GitHub 저장소 Settings > Secrets에 설정
```

### 4. Laravel 환경 설정
Laravel 애플리케이션 자체의 환경 설정
```bash
# 개발환경
cd laravel
cp .env.example .env
php artisan key:generate

# 운영환경 (별도 설정 필요)
cp .env.example .env.production
# .env.production에서 운영환경에 맞게 설정 수정
```

## 개발환경 시작

### 방법 1: 환경 변수 파일 사용 (권장)
```bash
# 개발환경 시작
docker-compose -f docker-compose.dev.yml --env-file .env.dev up -d

# 프론트엔드 개발이 필요한 경우
docker-compose -f docker-compose.dev.yml --env-file .env.dev --profile frontend up -d
```

### 방법 2: Makefile 사용
```bash
make init-dev
```

## Laravel 작업
```bash
# Artisan 명령어 실행
docker-compose -f docker-compose.dev.yml exec app php artisan make:controller BlogController

# Composer 패키지 설치
docker-compose -f docker-compose.dev.yml exec app composer require laravel/sanctum

# 또는 Makefile 사용 (개발 컨테이너가 실행중일 때)
make artisan CMD="make:controller BlogController"
make composer CMD="require laravel/sanctum"
```

## 운영환경 배포

### 방법 1: 환경 변수 파일 사용
```bash
# 운영환경 배포
docker-compose -f docker-compose.production.yml --env-file .env.production up -d --build

# SSL 인증서 초기 설정 (최초 1회) - DNS 제공자별 선택
# Cloudflare 사용시
docker-compose -f docker-compose.production.yml --env-file .env.production --profile ssl-init up certbot

# AWS Route53 사용시 (docker-compose.production.yml에서 주석 해제 필요)
docker-compose -f docker-compose.production.yml --env-file .env.production --profile ssl-init-route53 up certbot-route53
```

### 방법 2: Makefile 사용
```bash
# SSL 제공자별 초기 설정
make ssl-init         # Cloudflare 사용시
make ssl-init-route53 # AWS Route53 사용시

make init-prod
make prod-deploy
```

## GitHub Actions 설정

GitHub Actions를 사용하려면 다음 시크릿들을 저장소 Settings > Secrets에 설정:

```
PROD_HOST=your_server_ip_or_domain
PROD_USERNAME=your_ssh_username  
PROD_SSH_KEY=your_private_ssh_key
SLACK_WEBHOOK=your_slack_webhook_url
```

## Makefile 명령어 가이드

프로젝트에서 제공하는 모든 Makefile 명령어들:

### **기본 명령어**
```bash
make help              # 사용 가능한 명령어 목록 표시
```

### **개발환경 명령어**
```bash
# 환경 관리
make init-dev          # 개발환경 초기 설정 (권장)
make dev-up            # 개발환경 시작
make dev-down          # 개발환경 종료
make dev-build         # 개발환경 이미지 빌드
make dev-logs          # 개발환경 로그 확인
make dev-reset         # 개발환경 완전 재설정

# 개발 도구
make dev-shell         # Laravel 컨테이너 접속
make dev-install       # Laravel 의존성 설치 (composer + npm)
make dev-migrate       # 데이터베이스 마이그레이션 실행
make dev-seed          # 데이터베이스 시더 실행
make dev-test          # Laravel 테스트 실행

# 프론트엔드 개발
make dev-frontend      # 프론트엔드 개발 서버 시작 (Vite HMR 포함)
make dev-frontend-logs # 프론트엔드 개발 서버 로그 확인
make dev-build-assets  # 프론트엔드 자산 빌드 (프로덕션)

# 개발환경 Supervisor 관리
make dev-supervisor-status    # 개발환경 Supervisor 프로세스 상태 확인
make dev-supervisor-restart   # 개발환경 Supervisor 프로세스 재시작
```

### **Laravel 작업 명령어**
```bash
# Artisan 명령어 (개발 컨테이너가 실행중일 때)
make artisan CMD="make:controller BlogController"
make artisan CMD="make:model Post -m"
make artisan CMD="migrate:rollback"
make artisan CMD="tinker"

# Composer 패키지 관리
make composer CMD="require laravel/sanctum"
make composer CMD="require --dev phpunit/phpunit"
make composer CMD="update"

# NPM 패키지 관리
make npm CMD="install vue"
make npm CMD="run build"
make npm CMD="run dev"
```

### **운영환경 명령어**
```bash
# 환경 관리
make init-prod         # 운영환경 초기 설정
make prod-up           # 운영환경 시작
make prod-down         # 운영환경 종료
make prod-build        # 운영환경 이미지 빌드
make prod-deploy       # 운영환경 배포 (권장 - 전체 프로세스)

# 운영 도구
make prod-logs         # 운영환경 로그 확인
make prod-shell        # 운영 Laravel 컨테이너 접속
make prod-optimize     # Laravel 최적화 (캐시 생성)
```

### **SSL 인증서 관리**
```bash
# DNS 챌린지 방식 (와일드카드 인증서 지원)
make ssl-init          # SSL 인증서 초기 발급 (Cloudflare DNS)
make ssl-init-route53  # SSL 인증서 초기 발급 (AWS Route53 DNS)

# 인증서 갱신
make ssl-renew         # SSL 인증서 갱신
```

### **데이터베이스 백업 및 복원**
```bash
make backup            # 데이터베이스 백업 (프로덕션)
make backup-restore FILE=backup_filename.sql.gz  # 백업 복원
make backup-send-test  # 백업 생성 및 파일 전송 테스트 (프로덕션)
make dev-backup-test   # 개발환경 백업 파일 전송 테스트
```

### **Supervisor 프로세스 관리**
```bash
# 운영환경
make supervisor-status    # Supervisor 프로세스 상태 확인
make supervisor-restart   # Supervisor 프로세스 재시작
make supervisor-logs      # Supervisor 로그 확인

# 개발환경
make dev-supervisor-status    # 개발환경 Supervisor 프로세스 상태 확인
make dev-supervisor-restart   # 개발환경 Supervisor 프로세스 재시작
```

### **로그 관리**
```bash
make log-backup        # 로그 백업 생성
make log-rotate        # 로그 로테이션 실행
make log-cleanup       # 오래된 로그 파일 정리 (180일+)
make log-monitor       # 로그 디스크 사용량 모니터링
make log-manage        # 전체 로그 관리 (로테이션, 백업, 정리, 모니터링)
```

### **시스템 관리 및 보안**
```bash
make status            # 모든 컨테이너 상태 확인
make monitor           # 시스템 모니터링 실행
make security-check    # 보안 취약점 체크
make update-deps       # 의존성 업데이트
make clean             # 사용하지 않는 Docker 이미지 정리
make clean-all         # 모든 Docker 리소스 정리 (주의!)
```

## **일반적인 개발 워크플로우**

### **1. 처음 시작하기**
```bash
# 1. 환경 설정
make init-dev

# 2. 기본 개발환경 시작
make dev-up

# 3. 프론트엔드 개발이 필요한 경우 (CSS/JS 실시간 변경)
make dev-frontend

# 4. 로그 확인 (선택사항)
make dev-logs          # Laravel 로그
make dev-frontend-logs # Vite 로그
```

### **2. 일상적인 개발**
```bash
# Laravel 명령어 실행
make artisan CMD="make:controller PostController"
make artisan CMD="migrate"

# 패키지 설치
make composer CMD="require package-name"

# 프론트엔드 개발 (CSS/JS 실시간 변경 시)
make dev-frontend           # Vite HMR 서버 시작
make dev-frontend-logs      # 프론트엔드 로그 확인

# 또는 간단한 수정 시 (빌드 기반)
make dev-build-assets       # CSS/JS 빌드 후 새로고침
```

### **3. 프론트엔드 개발 패턴**

#### **실시간 개발 (HMR 사용)**
```bash
# Vite 개발 서버 시작 (권장)
make dev-frontend

# 접속 URL:
# - Laravel: http://localhost:8080 (CSS/JS 실시간 반영)
# - Vite HMR: http://localhost:5173 (개발 서버)
```

#### **빌드 기반 개발**
```bash
# CSS/JS 변경 후 빌드
make dev-build-assets

# Laravel에서 빌드된 파일 사용
# 새로고침하여 변경사항 확인
```

### **4. 배포하기**
```bash
# 운영환경 배포 (전체 프로세스)
# ✅ 자동으로 npm run build 실행됨
make prod-deploy

# 또는 단계별 배포
make prod-down
make prod-build
make prod-up
make prod-optimize
```

## **SSL 인증서 설정 가이드**

Let's Encrypt를 사용한 무료 SSL 인증서 발급을 지원합니다. DNS 제공자에 따라 선택하세요.

### **1. Cloudflare 사용 (권장)**

#### 준비사항
1. Cloudflare에서 도메인 관리
2. API 토큰 발급: https://dash.cloudflare.com/profile/api-tokens
3. 필요 권한: `Zone:Zone:Read`, `Zone:DNS:Edit`

#### 설정방법
```bash
# 1. 자격 증명 파일 생성
cp .docker/certbot/cloudflare.ini.example .docker/certbot/cloudflare.ini
chmod 600 .docker/certbot/cloudflare.ini

# 2. API 토큰 입력 (cloudflare.ini 파일 수정)
dns_cloudflare_api_token = your_cloudflare_api_token_here

# 3. SSL 인증서 발급
make ssl-init
```

### **2. AWS Route53 사용**

#### 준비사항
1. AWS Route53에서 도메인 관리
2. IAM 사용자 생성 및 액세스 키 발급
3. 필요 권한: `route53:ListHostedZones`, `route53:ChangeResourceRecordSets`

#### 설정방법
```bash
# 1. Docker Compose에서 Route53 컨테이너 활성화
# docker-compose.production.yml에서 certbot-route53 섹션 주석 해제

# 2. 자격 증명 파일 생성
cp .docker/certbot/route53.ini.example .docker/certbot/route53.ini
chmod 600 .docker/certbot/route53.ini

# 3. AWS 자격 증명 입력 (route53.ini 파일 수정)
aws_access_key_id = AKIAIOSFODNN7EXAMPLE
aws_secret_access_key = wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY
aws_region = ap-northeast-2

# 4. SSL 인증서 발급
make ssl-init-route53
```

### **3. 와일드카드 인증서**

두 방법 모두 와일드카드 인증서(`*.ahhob.com`)를 지원합니다:
- `ahhob.com`
- `*.ahhob.com` (api.ahhob.com, blog.ahhob.com 등 모든 서브도메인)

### **4. 인증서 갱신**

Let's Encrypt 인증서는 90일마다 갱신해야 합니다:
```bash
# 수동 갱신
make ssl-renew

# Cron으로 자동 갱신 설정 (월 1회)
0 0 1 * * cd /opt/laravel-blog && make ssl-renew
```

## **로그 관리 시스템**

프로젝트는 체계적인 로그 관리 시스템을 제공합니다.

### **로그 구조**
```
.logs/
├── supervisor/   # PHP-FPM, Queue Worker, Scheduler 로그
├── nginx/        # 웹서버 액세스, 에러 로그
├── mariadb/      # 데이터베이스 로그
├── redis/        # 캐시 서버 로그
├── node/         # 프론트엔드 개발 서버 로그
└── certbot/      # SSL 인증서 관련 로그
```

### **로그 관리 명령어**
```bash
# 개별 작업
make log-backup        # 로그 백업 생성
make log-rotate        # 로그 로테이션 실행
make log-cleanup       # 오래된 로그 파일 정리 (180일+)
make log-monitor       # 로그 디스크 사용량 모니터링

# 통합 관리
make log-manage        # 전체 로그 관리 (권장)
```

### **자동 로그 로테이션**
- **일별 로테이션**: Nginx, MariaDB, Redis, Supervisor 로그
- **180일 보관**: 실서버에서 6개월간 로그 보관
- **자동 압축**: gzip으로 디스크 공간 절약
- **Docker 로테이션**: 컨테이너별 10MB × 30파일 보관

### **로그 백업**
- **주간 백업**: 매주 일요일 로그 파일 백업
- **데이터베이스 백업 포함**: 주간 데이터베이스 백업에 로그 포함
- **1년 보관**: 백업을 통한 장기 로그 보존

## **백업 파일 자동 전송**

백업 완료 후 Discord, Slack, 이메일로 백업 파일을 자동 전송할 수 있습니다.

### **지원하는 전송 방법**
- **Discord**: Webhook을 통한 파일 전송 (8MB 제한)
- **Slack**: Bot Token을 사용한 파일 업로드 (무제한)
- **이메일**: 첨부파일로 전송 (25MB 제한)

### **설정 방법**
`.env.production` 파일에서 전송 옵션을 활성화:
```bash
# 백업 파일 자동 전송 설정
BACKUP_SEND_DISCORD=true         # Discord로 전송
BACKUP_SEND_SLACK=true           # Slack으로 전송  
BACKUP_SEND_EMAIL=true           # 이메일로 전송
BACKUP_MAX_FILE_SIZE=25          # 최대 파일 크기 (MB)

# Slack 설정 (Bot Token 방식)
SLACK_BOT_TOKEN=xoxb-your-bot-token
SLACK_CHANNEL=C1234567890

# 이메일 설정
BACKUP_EMAIL_TO=admin@example.com
```

### **Slack Bot 설정**
1. [Slack API](https://api.slack.com/apps)에서 새 앱 생성
2. **OAuth & Permissions**에서 다음 스코프 추가:
   - `files:write`
   - `chat:write`
3. **Bot Token** 복사하여 `SLACK_BOT_TOKEN`에 설정
4. 채널 ID를 `SLACK_CHANNEL`에 설정

### **전송 시점**
- **일별 백업 후**: 데이터베이스 백업 완료 시
- **주간 백업 후**: 데이터베이스 + 로그 백업 완료 시  
- **수동 백업 후**: `make backup` 실행 시

### **전송되는 파일들**
- 데이터베이스 백업 파일 (`.sql.gz`)
- 업로드 파일 백업 (`.tar.gz`)
- 로그 백업 파일 (주간 백업 시)

### **안전 기능**
- **파일 크기 제한**: 설정 가능한 최대 파일 크기
- **당일 파일만**: 오늘 생성된 백업 파일만 전송
- **오류 처리**: 전송 실패 시 로그 기록 및 알림
- **다중 전송**: Discord + Slack + 이메일 동시 전송 가능

### **사용 시나리오**

#### **개인 프로젝트**
```bash
# Discord로 간편한 백업 확인
BACKUP_SEND_DISCORD=true
BACKUP_MAX_FILE_SIZE=8
```

#### **팀 프로젝트**  
```bash
# Slack으로 팀 공유
BACKUP_SEND_SLACK=true
SLACK_BOT_TOKEN=xoxb-your-token
SLACK_CHANNEL=C1234567890
```

#### **기업 환경**
```bash
# 이메일로 공식 보관
BACKUP_SEND_EMAIL=true
BACKUP_EMAIL_TO=backup@company.com
BACKUP_MAX_FILE_SIZE=25
```

### **테스트 명령어**
```bash
# 프로덕션 환경
make backup-send-test    # 백업 생성 및 전송 테스트

# 개발 환경  
make dev-backup-test     # 개발환경 백업 파일 전송 테스트
```

### **개발 환경 설정**
개발 환경에서도 백업 파일 전송을 테스트할 수 있습니다:

```bash
# .env.dev 파일 설정
BACKUP_SEND_DISCORD=true         # 테스트용 Discord 전송
BACKUP_MAX_FILE_SIZE=5           # 개발용은 작은 크기로 제한
DISCORD_WEBHOOK=https://discord.com/api/webhooks/...

# 테스트 실행
make dev-backup-test
```

**개발 환경 특징**:
- 개발용 데이터베이스 백업 (`laravel_blog_dev`)
- 로그 파일: `.logs/backup-dev.log`
- 작은 파일 크기 제한 권장 (5-10MB)
- 테스트 목적의 전송

### **자동화 설정**
실서버 배포 시 자동으로 cron 작업이 등록됩니다:
```bash
# 매일 새벽 2시 - 로그 로테이션
# 매주 일요일 새벽 3시 - 로그 백업  
# 매일 새벽 4시 - 오래된 로그 정리
# 매일 오전 9시 - 디스크 사용량 모니터링
```

**배포 시 cron 자동 등록**:
- `make prod-deploy` 실행 시 자동으로 `/etc/cron.d/laravel-blog`에 cron 작업 등록
- 프로젝트 경로에 맞게 자동으로 경로 조정
- Slack/Discord로 cron 설정 완료 알림 전송

**수동 cron 설정** (필요시):
```bash
# cron 설정 파일 복사
sudo cp .docker/cron/laravel-blog-cron /etc/cron.d/laravel-blog
sudo chmod 644 /etc/cron.d/laravel-blog
sudo systemctl reload cron
```

## **주의사항**

- **환경 변수 보안**: `.env.*.example` 파일들은 예제용이므로 실제 보안 정보를 입력하지 마세요
- **실제 환경 설정**: 예제 파일을 복사하여 `.env.dev`, `.env.production` 파일을 생성하고 실제 값으로 수정하세요
- **로컬 파일 사용**: 개발 시 실제 값이 필요한 경우 `.env.*.local` 파일을 생성하여 사용하세요
- **Git 무시 설정**: `.env.*` 파일들은 `.gitignore`에 포함되어 있어 커밋되지 않습니다 (`.env.*.example` 제외)
- **Docker 정리**: `make clean-all` 명령어는 모든 Docker 데이터를 삭제하므로 주의해서 사용하세요
- **SSL 권한**: SSL 자격 증명 파일들(`cloudflare.ini`, `route53.ini`)의 권한을 반드시 600으로 설정하세요
- **알림 설정**: 스크립트들은 Slack과 Discord 웹훅 모두 지원하며, 설정된 채널로만 알림이 전송됩니다
- **백업 파일 전송**: 민감한 데이터가 포함된 백업 파일 전송 시 보안에 주의하세요
- **파일 크기 제한**: Discord(8MB), 이메일(25MB) 크기 제한을 고려하여 `BACKUP_MAX_FILE_SIZE` 설정하세요
- **Slack Bot Token**: Slack 파일 업로드를 위해서는 Webhook이 아닌 Bot Token이 필요합니다
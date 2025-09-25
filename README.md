# Laravel 11 초경량 블로그 시스템

1GB 메모리 이하 환경에서 동작하는 고성능 Laravel 11 블로그 시스템입니다.

## 빠른 시작

### 1. 저장소 클론
```bash
git clone https://github.com/nOo9ya/ahhob-laravel11-light-blog.git
cd ahhob-laravel11-light-blog
git checkout develop
```

### 2. 개발환경 시작
```bash
# 환경 설정 파일 복사
cp .env.dev.example .env.dev

# Docker 컨테이너 시작
make up

# Laravel 초기 설정
make migrate
```

### 3. 접속 확인
- **블로그**: http://localhost:8080
- **관리자**: http://localhost:8080/admin/login
  - 이메일: admin@example.com
  - 비밀번호: password

## 주요 기능

- **Laravel 11** + **PHP 8.3** + **MariaDB** + **Redis**
- **관리자 대시보드** - 포스트/카테고리/태그 관리
- **마크다운 에디터** - 실시간 미리보기
- **2단계 인증** - Google Authenticator 지원
- **소셜 로그인** - 구글/카카오/네이버
- **파일 관리** - 드래그앤드롭 업로드, 썸네일 생성
- **검색 시스템** - 통합 검색, 자동완성
- **SEO 최적화** - Open Graph, JSON-LD
- **테마 시스템** - 다중 테마 지원

## Docker 명령어

### 개발환경
```bash
make up               # 개발환경 시작
make down             # 개발환경 종료
make shell            # Laravel 컨테이너 접속
make logs             # 로그 확인
make migrate          # 마이그레이션 실행
make test             # 테스트 실행
make build            # 프론트엔드 빌드
```

### Laravel 명령어
```bash
make artisan CMD="make:controller PostController"
make composer CMD="require package-name"
make npm CMD="run dev"
```

### 운영환경
```bash
# 환경 설정
cp .env.production.example .env.production
# .env.production 파일에서 DB 패스워드 등 실제 값으로 수정

# 배포
make prod-deploy      # 운영환경 배포
make ssl-init         # SSL 인증서 발급 (Cloudflare)
make backup           # 데이터베이스 백업
```

## 시스템 요구사항

- **Docker** 및 **Docker Compose**
- **최소 메모리**: 1GB
- **권장 메모리**: 2GB
- **디스크 공간**: 최소 5GB

## 전체 명령어 목록

### 핵심 개발 명령어
```bash
make up                    # 개발환경 시작 (환경변수 기반 자동 배포)
make down                  # 개발환경 종료
make logs                  # 실시간 로그 확인
make shell                 # Laravel 컨테이너 접속
```

### Laravel 개발 명령어
```bash
make migrate               # 마이그레이션 실행
make migrate-fresh         # 마이그레이션 초기화 및 시드
make test                  # 테스트 실행
make build                 # 프론트엔드 자산 빌드
make dev-build             # 프론트엔드 개발용 빌드
```

### 편의 명령어
```bash
make artisan CMD="..."     # Artisan 명령어 실행
make composer CMD="..."    # Composer 명령어 실행
make npm CMD="..."         # NPM 명령어 실행
```

### 유지보수 명령어
```bash
make status                # 컨테이너 상태 확인
make clean                 # Docker 리소스 정리
make clean-all             # 모든 Docker 리소스 정리 (주의!)
make fix-permissions       # WSL 권한 문제 해결
make clean-project         # 프로젝트 전체 정리
```

### 초기화 명령어
```bash
make init                  # 프로젝트 초기 설정
make reset                 # 개발환경 완전 재설정
make backup                # 데이터베이스 백업
make info                  # 프로젝트 정보 출력
make help                  # 모든 명령어 도움말
```

### Make 설치 (필요시)

Make가 설치되어 있지 않다면 다음 명령어로 설치하세요:

```bash
# Ubuntu/Debian
sudo apt update && sudo apt install make

# CentOS/RHEL/Fedora
sudo yum install make
# 또는 (최신 버전)
sudo dnf install make

# macOS (Homebrew)
brew install make

# macOS (Xcode Command Line Tools)
xcode-select --install

# Windows (Chocolatey)
choco install make

# Windows (Scoop)
scoop install make

# Windows (WSL - Ubuntu 기준)
sudo apt update && sudo apt install make
```

**참고:** Docker Desktop이 설치되어 있다면 Make 없이도 직접 Docker Compose 명령어를 사용할 수 있습니다:
```bash
# Make 명령어 대신 직접 사용 가능
docker-compose -f docker-compose.flexible.yml up -d    # make up 대신
docker-compose -f docker-compose.flexible.yml down     # make down 대신
```

## 기여하기

1. 이 저장소를 포크합니다
2. 새 브랜치를 생성합니다: `git checkout -b feature/새기능`
3. 변경사항을 커밋합니다: `git commit -m '새 기능 추가'`
4. 브랜치에 푸시합니다: `git push origin feature/새기능`
5. Pull Request를 생성합니다

## 라이선스

이 프로젝트는 MIT 라이선스 하에 배포됩니다. 자세한 내용은 [LICENSE](LICENSE) 파일을 참조하세요.
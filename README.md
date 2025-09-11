# 프로젝트 클론 후 초기 설정
git clone git@github.com:nOo9ya/ahhob-laravel11-light-blog.git
cd ahhob-laravel11-light-blog

# 개발환경 시작
make init-dev

# Laravel 작업
make artisan CMD="make:controller BlogController"
make composer CMD="require laravel/sanctum"

# 프로덕션 배포
make init-prod
make prod-deploy
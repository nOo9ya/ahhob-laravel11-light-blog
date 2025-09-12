import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js',
                'resources/js/admin.js'
            ],
            refresh: true,
        }),
    ],
    server: {
        host: '0.0.0.0', // Docker 컨테이너에서 외부 접근 허용
        port: 5173,
        hmr: {
            host: 'localhost', // 브라우저에서 접근할 HMR 호스트
        },
        watch: {
            usePolling: true, // Docker 환경에서 파일 변경 감지 개선
        },
    },
});

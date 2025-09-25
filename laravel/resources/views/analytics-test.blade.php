<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $locale === 'ko' ? '분석 테스트' : 'Analytics Test' }} - {{ $locale }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
        .info {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .analytics-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #007bff;
        }
        .language-switcher {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #ffc107;
        }
        .lang-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 16px;
            margin: 5px;
            border-radius: 4px;
            cursor: pointer;
        }
        .lang-btn:hover {
            background: #0056b3;
        }
        .lang-btn.active {
            background: #28a745;
        }
        .status {
            margin-top: 10px;
            padding: 10px;
            border-radius: 4px;
        }
        .status.success {
            background: #d4edda;
            color: #155724;
        }
        .status.error {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="success">✅ {{ $message }}</h1>
        
        <div class="language-switcher">
            <h3>🌐 {{ $locale === 'ko' ? '언어 변경 (세션 기반)' : 'Language Switcher (Session-based)' }}</h3>
            <p>{{ $locale === 'ko' ? 'URL은 변경되지 않고 세션만 변경됩니다.' : 'URL stays the same, only session changes.' }}</p>
            <button class="lang-btn {{ $locale === 'ko' ? 'active' : '' }}" onclick="changeLanguage('ko')">
                🇰🇷 한국어
            </button>
            <button class="lang-btn {{ $locale === 'en' ? 'active' : '' }}" onclick="changeLanguage('en')">
                🇺🇸 English
            </button>
            <div id="language-status" class="status" style="display: none;"></div>
        </div>
        
        <div class="info">
            <h3>{{ $locale === 'ko' ? '언어 정보' : 'Language Information' }}</h3>
            <p><strong>{{ $locale === 'ko' ? '현재 언어' : 'Current Language' }}:</strong> {{ $current_app_locale }}</p>
            <p><strong>{{ $locale === 'ko' ? '현재 시간' : 'Current Time' }}:</strong> {{ now()->format('Y-m-d H:i:s') }}</p>
            <p><strong>URL:</strong> {{ request()->fullUrl() }}</p>
        </div>

        <div class="analytics-info">
            <h3>🔍 {{ $locale === 'ko' ? '분석 추적 시스템 테스트' : 'Analytics Tracking System Test' }}</h3>
            <p>{{ $locale === 'ko' ? '이 페이지는 다음 정보를 자동으로 추적합니다:' : 'This page automatically tracks the following information:' }}</p>
            <ul>
                <li>{{ $locale === 'ko' ? '페이지 뷰' : 'Page Views' }} (URL: {{ request()->fullUrl() }})</li>
                <li>{{ $locale === 'ko' ? '사용자 세션' : 'User Session' }} (Session ID: {{ session()->getId() }})</li>
                <li>{{ $locale === 'ko' ? '브라우저 정보' : 'Browser Info' }} (User Agent: {{ substr(request()->header('User-Agent'), 0, 50) }}...)</li>
                <li>{{ $locale === 'ko' ? 'IP 주소' : 'IP Address' }}: {{ request()->ip() }}</li>
                <li>{{ $locale === 'ko' ? '언어 설정' : 'Language Setting' }}: {{ $current_app_locale }}</li>
                <li>{{ $locale === 'ko' ? '페이지 타입' : 'Page Type' }}: home</li>
            </ul>
        </div>

        <div class="info">
            <h3>{{ $locale === 'ko' ? '테스트 방법' : 'Test Instructions' }}</h3>
            <ol>
                <li>{{ $locale === 'ko' ? '위의 언어 버튼을 클릭하여 언어를 변경해보세요.' : 'Click the language buttons above to change the language.' }}</li>
                <li>{{ $locale === 'ko' ? 'URL이 변경되지 않는 것을 확인하세요.' : 'Notice that the URL does not change.' }}</li>
                <li>{{ $locale === 'ko' ? '페이지 새로고침 후에도 언어가 유지되는지 확인하세요.' : 'Refresh the page to see if the language is maintained.' }}</li>
                <li>{{ $locale === 'ko' ? '개발자 도구에서 네트워크 탭을 확인하여 AJAX 요청을 확인하세요.' : 'Check the Network tab in developer tools to see AJAX requests.' }}</li>
            </ol>
        </div>
    </div>

    <script>
        // CSRF 토큰 설정
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        function changeLanguage(locale) {
            const statusDiv = document.getElementById('language-status');
            statusDiv.style.display = 'block';
            statusDiv.className = 'status';
            statusDiv.textContent = 'Changing language...';
            
            fetch('/language/change', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    locale: locale
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    statusDiv.className = 'status success';
                    statusDiv.textContent = 'Language changed successfully! Reloading page...';
                    
                    // 페이지 새로고침으로 언어 변경 반영
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    statusDiv.className = 'status error';
                    statusDiv.textContent = 'Error: ' + data.message;
                }
            })
            .catch(error => {
                statusDiv.className = 'status error';
                statusDiv.textContent = 'Request failed: ' + error.message;
            });
        }
        
        // 실시간 방문자 추적을 위한 heartbeat (30초마다)
        setInterval(function() {
            fetch('/language/current', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                }
            }).catch(e => console.log('Heartbeat error:', e));
        }, 30000);
    </script>
</body>
</html>

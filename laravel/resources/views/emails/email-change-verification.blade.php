<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>이메일 변경 인증</title>
    <style>
        /* 이메일 스타일 */
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f8fafc;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 40px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 40px;
        }
        .greeting {
            font-size: 18px;
            color: #2d3748;
            margin-bottom: 20px;
        }
        .message {
            color: #4a5568;
            margin-bottom: 30px;
            line-height: 1.8;
        }
        .email-change-info {
            background-color: #edf2f7;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .email-change-info h3 {
            margin: 0 0 10px 0;
            color: #2d3748;
            font-size: 16px;
        }
        .email-item {
            margin: 8px 0;
            font-family: 'Courier New', monospace;
            font-size: 14px;
        }
        .old-email {
            color: #e53e3e;
            text-decoration: line-through;
        }
        .new-email {
            color: #38a169;
            font-weight: 600;
        }
        .verify-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            padding: 16px 32px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            text-align: center;
            margin: 20px 0;
            transition: transform 0.2s ease;
        }
        .verify-button:hover {
            transform: translateY(-1px);
            color: white;
            text-decoration: none;
        }
        .url-fallback {
            background-color: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 15px;
            margin: 20px 0;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            word-break: break-all;
            color: #4a5568;
        }
        .security-notice {
            background-color: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 4px;
            padding: 15px;
            margin: 20px 0;
            color: #c53030;
        }
        .footer {
            background-color: #f7fafc;
            padding: 30px 40px;
            text-align: center;
            color: #718096;
            font-size: 14px;
            border-top: 1px solid #e2e8f0;
        }
        .footer a {
            color: #667eea;
            text-decoration: none;
        }
        .expiry-time {
            font-weight: 600;
            color: #e53e3e;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- 헤더 -->
        <div class="header">
            <h1>🔐 이메일 변경 인증</h1>
        </div>

        <!-- 메인 콘텐츠 -->
        <div class="content">
            <!-- 인사말 -->
            <div class="greeting">
                안녕하세요, <strong>{{ $userName }}</strong>님!
            </div>

            <!-- 메시지 -->
            <div class="message">
                {{ config('app.name') }} 관리자 계정의 이메일 변경 요청을 받았습니다.
                아래 정보를 확인하시고 이메일 변경을 완료해주세요.
            </div>

            <!-- 이메일 변경 정보 -->
            <div class="email-change-info">
                <h3>📧 이메일 변경 정보</h3>
                <div class="email-item">
                    <strong>현재 이메일:</strong>
                    <span class="old-email">{{ $currentEmail }}</span>
                </div>
                <div class="email-item">
                    <strong>새 이메일:</strong>
                    <span class="new-email">{{ $newEmail }}</span>
                </div>
            </div>

            <!-- 인증 버튼 -->
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $verificationUrl }}" class="verify-button">
                    ✅ 이메일 변경 인증하기
                </a>
            </div>

            <!-- URL 대체 수단 -->
            <div class="message">
                버튼이 작동하지 않는 경우 아래 링크를 복사하여 브라우저에 직접 입력해주세요:
            </div>
            <div class="url-fallback">
                {{ $verificationUrl }}
            </div>

            <!-- 보안 주의사항 -->
            <div class="security-notice">
                <strong>⚠️ 보안 주의사항</strong><br>
                • 이 링크는 <span class="expiry-time">{{ $expiresAt }}</span>까지 유효합니다.<br>
                • 본인이 요청하지 않은 변경이라면 즉시 관리자에게 문의해주세요.<br>
                • 이 메일을 다른 사람과 공유하지 마세요.
            </div>

            <!-- 추가 정보 -->
            <div class="message">
                이메일 변경이 완료되면 새 이메일 주소로 로그인하실 수 있습니다.
                기존 세션은 보안을 위해 종료될 수 있습니다.
            </div>
        </div>

        <!-- 푸터 -->
        <div class="footer">
            <p>
                이 메일은 {{ config('app.name') }}에서 자동으로 발송되었습니다.<br>
                문의사항이 있으시면 <a href="mailto:{{ config('mail.from.address') }}">고객지원팀</a>으로 연락해주세요.
            </p>
            <p style="margin-top: 20px; font-size: 12px; color: #a0aec0;">
                © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
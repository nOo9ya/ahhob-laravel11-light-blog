@extends('blog.themes.default.pages.default')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- 헤더 영역 -->
    <div class="bg-gradient-to-r from-gray-700 to-gray-900 text-white">
        <div class="max-w-4xl mx-auto px-6 py-16">
            <div class="text-center">
                <h1 class="text-5xl font-bold mb-6">
                    {{ $page->title }}
                </h1>

                @if($page->meta_description)
                    <p class="text-xl text-gray-200 max-w-2xl mx-auto leading-relaxed">
                        {{ $page->meta_description }}
                    </p>
                @endif

                <!-- 최종 업데이트 정보 -->
                @if(isset($last_updated))
                    <div class="mt-8">
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-white bg-opacity-20 text-white">
                            최종 업데이트: {{ $last_updated }}
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- 메인 콘텐츠 영역 -->
    <div class="max-w-4xl mx-auto px-6 py-12">
        <!-- 빠른 네비게이션 -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">빠른 찾기</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="#collection" class="text-blue-600 hover:text-blue-800 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    개인정보 수집 및 이용
                </a>
                <a href="#purpose" class="text-blue-600 hover:text-blue-800 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    개인정보 처리 목적
                </a>
                <a href="#retention" class="text-blue-600 hover:text-blue-800 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    개인정보 보유 및 이용기간
                </a>
                <a href="#rights" class="text-blue-600 hover:text-blue-800 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    정보주체의 권리
                </a>
            </div>
        </div>

        <!-- 소개 콘텐츠 -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-8">
            <div class="px-8 py-10">
                <div class="prose prose-lg max-w-none">
                    {!! $page->content_html !!}
                </div>
            </div>
        </div>

        <!-- 상세 개인정보처리방침 섹션들 -->
        <div class="space-y-8">
            <!-- 개인정보 수집 및 이용 -->
            <div id="collection" class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="px-8 py-6 bg-blue-50 border-b">
                    <h2 class="text-2xl font-bold text-gray-900">1. 개인정보 수집 및 이용</h2>
                </div>
                <div class="px-8 py-6">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">가. 수집하는 개인정보 항목</h3>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <ul class="space-y-2 text-gray-700">
                                    <li class="flex items-start">
                                        <span class="w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3 flex-shrink-0"></span>
                                        <span><strong>필수항목:</strong> 이름, 이메일 주소</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3 flex-shrink-0"></span>
                                        <span><strong>선택항목:</strong> 전화번호, 회사명</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3 flex-shrink-0"></span>
                                        <span><strong>자동수집항목:</strong> IP주소, 쿠키, 방문기록, 서비스 이용기록</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">나. 개인정보 수집 방법</h3>
                            <ul class="space-y-2 text-gray-700">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    홈페이지 회원가입 및 서비스 이용 과정에서 이용자가 개인정보 수집에 대해 동의를 하고 직접 정보를 입력하는 경우
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    고객센터를 통한 상담 과정에서 웹페이지, 메일, 팩스, 전화 등을 통해 수집
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    로그 분석 프로그램을 통한 자동 수집
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 개인정보 처리 목적 -->
            <div id="purpose" class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="px-8 py-6 bg-green-50 border-b">
                    <h2 class="text-2xl font-bold text-gray-900">2. 개인정보 처리 목적</h2>
                </div>
                <div class="px-8 py-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">서비스 제공</h3>
                            <ul class="space-y-2 text-gray-700 text-sm">
                                <li>• 콘텐츠 제공 및 맞춤 서비스</li>
                                <li>• 본인인증 및 회원관리</li>
                                <li>• 서비스 이용에 따른 정보 제공</li>
                                <li>• 고객상담 및 불만처리</li>
                            </ul>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">서비스 개선</h3>
                            <ul class="space-y-2 text-gray-700 text-sm">
                                <li>• 신규 서비스 개발 및 마케팅</li>
                                <li>• 서비스 이용통계 및 분석</li>
                                <li>• 접속빈도 파악 및 서비스 이용패턴 분석</li>
                                <li>• 개인화된 서비스 제공</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 개인정보 보유 및 이용기간 -->
            <div id="retention" class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="px-8 py-6 bg-yellow-50 border-b">
                    <h2 class="text-2xl font-bold text-gray-900">3. 개인정보 보유 및 이용기간</h2>
                </div>
                <div class="px-8 py-6">
                    <div class="space-y-4">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h3 class="font-semibold text-gray-900 mb-2">일반 개인정보</h3>
                            <p class="text-gray-700">회원 탈퇴 시까지 또는 개인정보 처리 목적 달성 시까지</p>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4">
                            <h3 class="font-semibold text-gray-900 mb-2">관련 법령에 의한 보존</h3>
                            <ul class="space-y-1 text-gray-700 text-sm">
                                <li>• 계약 또는 청약철회 관련 기록: 5년 (전자상거래법)</li>
                                <li>• 대금결제 및 재화 공급 기록: 5년 (전자상거래법)</li>
                                <li>• 소비자 불만 또는 분쟁처리 기록: 3년 (전자상거래법)</li>
                                <li>• 웹사이트 방문기록: 3개월 (통신비밀보호법)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 정보주체의 권리 -->
            <div id="rights" class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="px-8 py-6 bg-purple-50 border-b">
                    <h2 class="text-2xl font-bold text-gray-900">4. 정보주체의 권리</h2>
                </div>
                <div class="px-8 py-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">행사 가능한 권리</h3>
                            <ul class="space-y-2">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-purple-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-gray-700">개인정보 처리현황 통지요구</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-purple-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-gray-700">개인정보 열람요구</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-purple-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-gray-700">개인정보 정정/삭제 요구</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-purple-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-gray-700">개인정보 처리정지 요구</span>
                                </li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">권리 행사 방법</h3>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <p class="text-gray-700 text-sm mb-3">
                                    개인정보보호법에 따라 개인정보 처리에 관한 권리를 행사하실 수 있습니다.
                                </p>
                                <div class="space-y-2 text-sm">
                                    <div class="flex items-center">
                                        <span class="font-medium text-gray-900 mr-2">이메일:</span>
                                        <a href="mailto:{{ $contact_email ?? 'privacy@example.com' }}" class="text-blue-600 hover:text-blue-800">
                                            {{ $contact_email ?? 'privacy@example.com' }}
                                        </a>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="font-medium text-gray-900 mr-2">연락처:</span>
                                        <a href="{{ route('page.show', 'contact') }}" class="text-blue-600 hover:text-blue-800">
                                            연락처 페이지
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 연락처 정보 -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="px-8 py-6 bg-gray-100 border-b">
                    <h2 class="text-2xl font-bold text-gray-900">5. 개인정보 보호책임자</h2>
                </div>
                <div class="px-8 py-6">
                    <div class="bg-blue-50 rounded-lg p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">개인정보 보호책임자</h3>
                                <div class="space-y-2 text-gray-700">
                                    <div>담당부서: {{ $company_name ?? config('app.name') }}</div>
                                    <div>이메일: {{ $contact_email ?? 'privacy@example.com' }}</div>
                                    <div>
                                        연락처: <a href="{{ route('page.show', 'contact') }}" class="text-blue-600 hover:text-blue-800">연락처 페이지 참조</a>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">개인정보 침해신고센터</h3>
                                <div class="space-y-2 text-gray-700 text-sm">
                                    <div>개인정보 침해신고센터: privacy.go.kr</div>
                                    <div>개인정보 분쟁조정위원회: www.kopico.go.kr</div>
                                    <div>대검찰청 사이버범죄수사단: www.spo.go.kr</div>
                                    <div>경찰청 사이버안전국: cyberbureau.police.go.kr</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 페이지 푸터 -->
        <div class="mt-12 pt-8 border-t border-gray-200 text-center">
            <p class="text-gray-600">
                이 개인정보처리방침은 {{ $last_updated ?? now()->format('Y년 m월 d일') }}부터 적용됩니다.
            </p>
            <p class="text-gray-500 text-sm mt-2">
                개인정보처리방침의 변경이 있는 경우 웹사이트 공지사항을 통하여 공지할 것입니다.
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
// 부드러운 스크롤 네비게이션
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            const offsetTop = target.offsetTop - 80; // 헤더 여백 고려
            window.scrollTo({
                top: offsetTop,
                behavior: 'smooth'
            });
        }
    });
});

// 스크롤 위치에 따른 현재 섹션 하이라이트
function highlightCurrentSection() {
    const sections = document.querySelectorAll('[id]');
    const navLinks = document.querySelectorAll('a[href^="#"]');

    let current = '';
    sections.forEach(section => {
        const sectionTop = section.offsetTop - 100;
        const sectionHeight = section.offsetHeight;
        if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
            current = section.getAttribute('id');
        }
    });

    navLinks.forEach(link => {
        link.classList.remove('text-blue-800', 'font-semibold');
        link.classList.add('text-blue-600');
        if (link.getAttribute('href') === '#' + current) {
            link.classList.remove('text-blue-600');
            link.classList.add('text-blue-800', 'font-semibold');
        }
    });
}

window.addEventListener('scroll', highlightCurrentSection);
</script>
@endpush
@endsection
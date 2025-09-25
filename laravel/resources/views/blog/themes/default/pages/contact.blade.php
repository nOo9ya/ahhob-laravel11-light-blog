@extends('blog.themes.default.pages.default')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- 헤더 영역 -->
    <div class="bg-gradient-to-r from-green-600 to-blue-600 text-white">
        <div class="max-w-4xl mx-auto px-6 py-16">
            <div class="text-center">
                <h1 class="text-5xl font-bold mb-6">
                    {{ $page->title }}
                </h1>

                @if($page->meta_description)
                    <p class="text-xl text-green-100 max-w-2xl mx-auto leading-relaxed">
                        {{ $page->meta_description }}
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- 메인 콘텐츠 영역 -->
    <div class="max-w-6xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- 연락처 정보 -->
            <div>
                <!-- 소개 콘텐츠 -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-8">
                    <div class="px-6 py-8">
                        <div class="prose prose-lg max-w-none">
                            {!! $page->content_html !!}
                        </div>
                    </div>
                </div>

                <!-- 연락처 정보 카드 -->
                <div class="space-y-6">
                    @if(isset($contact_info))
                        @if($contact_info['email'])
                            <div class="bg-white rounded-lg shadow-sm p-6">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900 mb-1">이메일</h3>
                                        <p class="text-gray-600">
                                            <a href="mailto:{{ $contact_info['email'] }}" class="text-blue-600 hover:text-blue-800">
                                                {{ $contact_info['email'] }}
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($contact_info['phone'])
                            <div class="bg-white rounded-lg shadow-sm p-6">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900 mb-1">전화번호</h3>
                                        <p class="text-gray-600">
                                            <a href="tel:{{ $contact_info['phone'] }}" class="text-green-600 hover:text-green-800">
                                                {{ $contact_info['phone'] }}
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($contact_info['address'])
                            <div class="bg-white rounded-lg shadow-sm p-6">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900 mb-1">주소</h3>
                                        <p class="text-gray-600">{{ $contact_info['address'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($contact_info['business_hours'])
                            <div class="bg-white rounded-lg shadow-sm p-6">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900 mb-1">운영시간</h3>
                                        <p class="text-gray-600">{{ $contact_info['business_hours'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif

                    <!-- 소셜 링크 -->
                    @if(isset($social_links) && array_filter($social_links))
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">소셜 미디어</h3>
                            <div class="flex space-x-4">
                                @if($social_links['facebook'])
                                    <a href="{{ $social_links['facebook'] }}" target="_blank" class="text-gray-400 hover:text-blue-600 transition-colors duration-200">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                        </svg>
                                    </a>
                                @endif

                                @if($social_links['twitter'])
                                    <a href="{{ $social_links['twitter'] }}" target="_blank" class="text-gray-400 hover:text-blue-400 transition-colors duration-200">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                        </svg>
                                    </a>
                                @endif

                                @if($social_links['instagram'])
                                    <a href="{{ $social_links['instagram'] }}" target="_blank" class="text-gray-400 hover:text-pink-500 transition-colors duration-200">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 6.62 5.367 11.987 11.988 11.987s11.987-5.367 11.987-11.987C24.004 5.367 18.637.001 12.017.001zM8.449 16.988c-1.297 0-2.448-.49-3.323-1.297C4.198 14.895 3.708 13.744 3.708 12.447s.49-2.448 1.418-3.323c.875-.807 2.026-1.297 3.323-1.297s2.448.49 3.323 1.297c.928.875 1.418 2.026 1.418 3.323s-.49 2.448-1.418 3.323c-.875.807-2.026 1.297-3.323 1.297zm7.83-9.9c-.49 0-.875-.385-.875-.875s.385-.875.875-.875.875.385.875.875-.385.875-.875.875zm0 0"/>
                                        </svg>
                                    </a>
                                @endif

                                @if($social_links['linkedin'])
                                    <a href="{{ $social_links['linkedin'] }}" target="_blank" class="text-gray-400 hover:text-blue-700 transition-colors duration-200">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- 연락처 폼 -->
            <div>
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <div class="px-6 py-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">문의하기</h2>

                        <form id="contactForm" class="space-y-6">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">이름 *</label>
                                    <input type="text"
                                           id="name"
                                           name="name"
                                           required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">이메일 *</label>
                                    <input type="email"
                                           id="email"
                                           name="email"
                                           required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                                </div>
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">전화번호</label>
                                <input type="tel"
                                       id="phone"
                                       name="phone"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">제목 *</label>
                                <input type="text"
                                       id="subject"
                                       name="subject"
                                       required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">메시지 *</label>
                                <textarea id="message"
                                          name="message"
                                          rows="6"
                                          required
                                          placeholder="문의사항을 자세히 적어주세요..."
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"></textarea>
                            </div>

                            <div>
                                <div class="flex items-start">
                                    <input type="checkbox"
                                           id="privacy_agree"
                                           name="privacy_agree"
                                           required
                                           class="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <label for="privacy_agree" class="ml-2 text-sm text-gray-600">
                                        <a href="{{ route('page.show', 'privacy') }}" target="_blank" class="text-blue-600 hover:text-blue-800">개인정보처리방침</a>에 동의합니다. *
                                    </label>
                                </div>
                            </div>

                            <div>
                                <button type="submit"
                                        class="w-full bg-blue-600 text-white py-3 px-4 rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors duration-200 font-medium">
                                    문의 보내기
                                </button>
                            </div>
                        </form>

                        <!-- 폼 상태 메시지 -->
                        <div id="formMessage" class="mt-4 hidden">
                            <div id="formAlert" class="p-4 rounded-md"></div>
                        </div>
                    </div>
                </div>

                <!-- 추가 안내 -->
                <div class="mt-8 bg-blue-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-3">문의 안내</h3>
                    <ul class="space-y-2 text-sm text-blue-800">
                        <li class="flex items-start">
                            <svg class="w-4 h-4 text-blue-600 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            일반 문의는 1-2일 내 답변드립니다.
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 text-blue-600 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            기술 관련 문의는 상세히 적어주시면 빠른 해결이 가능합니다.
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 text-blue-600 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            개인정보는 문의 처리 목적으로만 사용됩니다.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const messageDiv = document.getElementById('formMessage');
    const alertDiv = document.getElementById('formAlert');

    // 폼 제출 시 버튼 비활성화
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.textContent;
    submitButton.disabled = true;
    submitButton.textContent = '전송 중...';

    // 실제 환경에서는 실제 API 엔드포인트로 전송
    // 여기서는 데모를 위해 가상의 응답을 시뮬레이션
    setTimeout(() => {
        messageDiv.classList.remove('hidden');
        alertDiv.className = 'p-4 rounded-md bg-green-50 border border-green-200';
        alertDiv.innerHTML = `
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-green-800">문의가 성공적으로 전송되었습니다!</h3>
                    <div class="mt-2 text-sm text-green-700">
                        <p>빠른 시일 내에 답변드리겠습니다. 소중한 문의에 감사드립니다.</p>
                    </div>
                </div>
            </div>
        `;

        // 폼 초기화
        this.reset();

        // 버튼 활성화
        submitButton.disabled = false;
        submitButton.textContent = originalText;

        // 3초 후 메시지 숨기기
        setTimeout(() => {
            messageDiv.classList.add('hidden');
        }, 5000);
    }, 1500);
});
</script>
@endpush
@endsection
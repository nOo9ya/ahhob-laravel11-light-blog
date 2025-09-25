@extends('blog.themes.default.layouts.app')

@section('title', 'Contact - PersonalBlog')
@section('meta_description', '문의사항이나 제안이 있으시면 언제든지 연락주세요. PersonalBlog와 함께 소통해요.')

@section('content')
<div class="min-h-screen bg-white">
    {{-- 헤로 섹션 --}}
    <div class="bg-gradient-to-r from-green-600 to-blue-600 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Contact</h1>
                <p class="text-xl md:text-2xl opacity-90 leading-relaxed">
                    궁금한 점이나 제안이 있으시면<br>
                    언제든지 연락주세요
                </p>
            </div>
        </div>
    </div>

    {{-- 메인 콘텐츠 --}}
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        {{-- 연락처 정보 --}}
        <section class="mb-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

                {{-- 연락처 카드들 --}}
                <div class="space-y-6">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">연락처 정보</h2>

                    {{-- 이메일 --}}
                    <div class="bg-blue-50 rounded-lg p-6 border border-blue-100">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-blue-900">이메일</h3>
                                <p class="text-blue-700">가장 빠른 연락 방법</p>
                            </div>
                        </div>
                        <a href="mailto:contact@personalblog.com"
                           class="text-blue-600 hover:text-blue-800 font-medium transition-colors duration-200">
                            contact@personalblog.com
                        </a>
                    </div>

                    {{-- 응답 시간 --}}
                    <div class="bg-green-50 rounded-lg p-6 border border-green-100">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-green-600 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-green-900">응답 시간</h3>
                                <p class="text-green-700">평균 응답 시간</p>
                            </div>
                        </div>
                        <p class="text-green-600 font-medium">1-2 영업일 내 답변</p>
                    </div>

                    {{-- 소셜 미디어 --}}
                    <div class="bg-purple-50 rounded-lg p-6 border border-purple-100">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M6.503 20.752c0 1.794-1.456 3.248-3.251 3.248-1.796 0-3.252-1.454-3.252-3.248 0-1.794 1.456-3.248 3.252-3.248 1.795.001 3.251 1.454 3.251 3.248zm-6.503-12.572v4.811c6.05.062 10.96 4.966 11.022 11.009h4.817c-.062-8.71-7.118-15.758-15.839-15.82z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-purple-900">RSS 피드</h3>
                                <p class="text-purple-700">최신 글 구독</p>
                            </div>
                        </div>
                        <a href="/rss"
                           class="text-purple-600 hover:text-purple-800 font-medium transition-colors duration-200">
                            RSS 피드 구독하기
                        </a>
                    </div>
                </div>

                {{-- 문의 양식 --}}
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">문의하기</h2>

                    <form class="space-y-6" action="#" method="POST">
                        @csrf

                        {{-- 이름 --}}
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                이름 *
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                   placeholder="성함을 입력해주세요">
                        </div>

                        {{-- 이메일 --}}
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                이메일 *
                            </label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                   placeholder="이메일 주소를 입력해주세요">
                        </div>

                        {{-- 문의 유형 --}}
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                                문의 유형
                            </label>
                            <select id="subject"
                                    name="subject"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                <option value="">문의 유형을 선택해주세요</option>
                                <option value="general">일반 문의</option>
                                <option value="content">콘텐츠 관련</option>
                                <option value="collaboration">협업 제안</option>
                                <option value="feedback">피드백</option>
                                <option value="technical">기술적 문제</option>
                                <option value="other">기타</option>
                            </select>
                        </div>

                        {{-- 메시지 --}}
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                메시지 *
                            </label>
                            <textarea id="message"
                                      name="message"
                                      rows="6"
                                      required
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                      placeholder="자세한 문의 내용을 입력해주세요"></textarea>
                        </div>

                        {{-- 개인정보 동의 --}}
                        <div class="flex items-start">
                            <input type="checkbox"
                                   id="privacy"
                                   name="privacy"
                                   required
                                   class="mt-1 w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="privacy" class="ml-3 text-sm text-gray-600">
                                개인정보 수집 및 이용에 동의합니다.
                                <a href="/privacy" class="text-blue-600 hover:text-blue-800 underline">
                                    개인정보처리방침 보기
                                </a>
                            </label>
                        </div>

                        {{-- 제출 버튼 --}}
                        <button type="submit"
                                class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold py-3 px-6 rounded-lg hover:from-blue-700 hover:to-purple-700 focus:ring-4 focus:ring-blue-300 transition-all duration-200">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            메시지 보내기
                        </button>
                    </form>
                </div>
            </div>
        </section>

        {{-- FAQ 섹션 --}}
        <section class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">자주 묻는 질문</h2>

            <div class="space-y-6">
                {{-- FAQ 아이템 1 --}}
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        Q. 투자 조언을 받을 수 있나요?
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        이 블로그는 정보 제공을 목적으로 하며, 개별적인 투자 조언은 제공하지 않습니다.
                        모든 콘텐츠는 교육 및 정보 공유 목적이며, 실제 투자 결정 시에는 전문가와 상담하시기 바랍니다.
                    </p>
                </div>

                {{-- FAQ 아이템 2 --}}
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        Q. 협업이나 광고 문의는 어떻게 하나요?
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        협업이나 광고 관련 문의는 위의 문의 양식에서 '협업 제안'을 선택하여 보내주시거나,
                        직접 이메일로 연락해주세요. 검토 후 1-2 영업일 내에 답변드리겠습니다.
                    </p>
                </div>

                {{-- FAQ 아이템 3 --}}
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        Q. 특정 주제에 대한 글 요청이 가능한가요?
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        네, 금융, 부동산, IT, 과학 분야 내에서 다루었으면 하는 주제가 있으시면
                        언제든지 제안해주세요. 가능한 범위 내에서 해당 주제로 글을 작성하도록 하겠습니다.
                    </p>
                </div>

                {{-- FAQ 아이템 4 --}}
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        Q. 새로운 글은 어떻게 알 수 있나요?
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        RSS 피드를 구독하시면 새로운 글이 발행될 때마다 자동으로 알림을 받을 수 있습니다.
                        RSS 피드 링크는 사이트 하단이나 위의 연락처 정보에서 확인하실 수 있습니다.
                    </p>
                </div>
            </div>
        </section>

        {{-- 추가 정보 --}}
        <section class="text-center">
            <div class="bg-blue-50 rounded-lg p-8 border border-blue-100">
                <h2 class="text-2xl font-bold text-blue-900 mb-4">다른 방법으로 소통하기</h2>
                <p class="text-blue-800 mb-6 leading-relaxed">
                    PersonalBlog의 다양한 콘텐츠와 소식을 놓치지 마세요
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/"
                       class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors duration-200">
                        최신 글 보기
                    </a>
                    <a href="/rss"
                       class="border border-blue-600 text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition-colors duration-200">
                        RSS 구독
                    </a>
                </div>
            </div>
        </section>

    </div>
</div>

{{-- 알림 메시지 (필요시 표시) --}}
@if(session('success'))
<div x-data="{ show: true }"
     x-show="show"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 transform translate-y-2"
     x-transition:enter-end="opacity-100 transform translate-y-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 transform translate-y-0"
     x-transition:leave-end="opacity-0 transform translate-y-2"
     class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
    <div class="flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        {{ session('success') }}
        <button @click="show = false" class="ml-4 text-green-200 hover:text-white">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>
@endif
@endsection
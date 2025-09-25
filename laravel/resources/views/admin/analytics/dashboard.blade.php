@extends('admin.layouts.app')

@section('title', '분석 대시보드(Analytics Dashboard)')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="md:flex md:items-center md:justify-between mb-6">
        <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                분석 대시보드(Analytics Dashboard)
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                블로그 콘텐츠 성과와 사용자 행동을 분석합니다.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                전체 포스트(Total Posts)
                            </dt>
                            <dd class="text-lg font-medium text-gray-900">
                                {{ number_format($overallStats['total_posts']) }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                30일 조회수(30d Views)
                            </dt>
                            <dd class="text-lg font-medium text-gray-900">
                                {{ number_format($overallStats['total_views_30d']) }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                실시간 방문자(Active Visitors)
                            </dt>
                            <dd class="text-lg font-medium text-gray-900" id="activeVisitors">
                                {{ $overallStats['active_visitors'] }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                전체 카테고리(Total Categories)
                            </dt>
                            <dd class="text-lg font-medium text-gray-900">
                                {{ number_format($overallStats['total_categories']) }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-md mb-8">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">
                최고 성과 포스트(Top Performing Posts)
            </h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                {{ $period }}일간 가장 많이 조회된 포스트 목록입니다.
            </p>
        </div>
        <ul class="divide-y divide-gray-200">
            @forelse($topPosts as $index => $post)
            <li>
                <div class="px-4 py-4 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-8 w-8">
                            <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center">
                                <span class="text-sm font-medium text-gray-600">{{ $index + 1 }}</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">
                                {{ $post['title'] }}
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-medium text-gray-900">
                            {{ number_format($post['views']) }} 조회수
                        </div>
                    </div>
                </div>
            </li>
            @empty
            <li class="px-4 py-8 text-center text-gray-500">
                분석할 데이터가 없습니다.
            </li>
            @endforelse
        </ul>
    </div>
</div>
@endsection

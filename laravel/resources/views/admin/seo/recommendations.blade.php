@extends('admin.layouts.app')

@section('title', 'SEO Recommendations - ' . $post->title)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-lg font-semibold text-gray-900 dark:text-white">
                        SEO Improvement Recommendations
                    </h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        {{ $post->title }}
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100">
                        Current Score: {{ $recommendations['current_score'] }}/100
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">
                        Potential: {{ $recommendations['potential_score'] }}/100
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Wins Section -->
    @if(!empty($recommendations['quick_wins']))
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-medium text-gray-900 dark:text-white">
                🚀 Quick Wins (Easy + High Impact)
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Start with these high-impact, easy-to-implement improvements
            </p>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($recommendations['quick_wins'] as $item)
                <div class="border border-green-200 dark:border-green-800 rounded-lg p-4 bg-green-50 dark:bg-green-900/20">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="font-medium text-gray-900 dark:text-white">{{ $item['title'] }}</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $item['description'] }}</p>
                            <div class="mt-2 text-sm text-gray-800 dark:text-gray-200">
                                <strong>Action:</strong> {{ $item['action'] }}
                            </div>
                            @if(!empty($item['example']))
                            <div class="mt-2 p-2 bg-gray-100 dark:bg-gray-800 rounded text-xs">
                                <strong>Example:</strong> {{ $item['example'] }}
                            </div>
                            @endif
                        </div>
                        <div class="ml-4 text-right">
                            <div class="text-sm font-medium text-green-600 dark:text-green-400">
                                Impact: {{ $item['impact_score'] }}%
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $item['estimated_time'] }}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Action Plan -->
    @if(!empty($recommendations['action_plan']))
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-medium text-gray-900 dark:text-white">
                📋 Step-by-Step Action Plan
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Recommended implementation sequence
            </p>
        </div>
        <div class="p-6">
            @foreach($recommendations['action_plan'] as $phase)
            <div class="mb-6 last:mb-0">
                <div class="flex items-center mb-3">
                    <div class="flex items-center justify-center w-8 h-8 bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100 rounded-full text-sm font-medium">
                        {{ $phase['phase'] }}
                    </div>
                    <div class="ml-3">
                        <h3 class="font-medium text-gray-900 dark:text-white">{{ $phase['title'] }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $phase['duration'] }}</p>
                    </div>
                </div>
                <div class="ml-11 space-y-3">
                    @foreach($phase['items'] as $item)
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-3">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900 dark:text-white">{{ $item['title'] }}</h4>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $item['action'] }}</p>
                                <div class="mt-2 flex items-center space-x-4 text-xs text-gray-500 dark:text-gray-400">
                                    <span>Current: {{ $item['current_value'] }}</span>
                                    <span>→</span>
                                    <span>Target: {{ $item['target_value'] }}</span>
                                </div>
                            </div>
                            <div class="ml-4 text-right">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                    @if($item['difficulty'] === 'easy') bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100
                                    @elseif($item['difficulty'] === 'medium') bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100
                                    @else bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100 @endif">
                                    {{ $item['difficulty'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- All Recommendations by Priority -->
    @foreach(['critical', 'important', 'suggested'] as $priority)
        @if(!empty($recommendations['recommendations'][$priority]))
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white">
                    @if($priority === 'critical')
                        🔴 Critical Issues
                    @elseif($priority === 'important')
                        🟡 Important Improvements
                    @else
                        🔵 Suggested Enhancements
                    @endif
                </h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($recommendations['recommendations'][$priority] as $item)
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-medium text-gray-900 dark:text-white">{{ $item['title'] }}</h3>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $item['description'] }}</p>
                                <div class="mt-2 text-sm text-gray-800 dark:text-gray-200">
                                    <strong>Action:</strong> {{ $item['action'] }}
                                </div>
                                @if(!empty($item['seo_benefit']))
                                <div class="mt-2 text-sm text-blue-600 dark:text-blue-400">
                                    <strong>SEO Benefit:</strong> {{ $item['seo_benefit'] }}
                                </div>
                                @endif
                                @if(!empty($item['example']))
                                <div class="mt-3 p-3 bg-gray-50 dark:bg-gray-700 rounded text-sm">
                                    <strong>Example:</strong><br>
                                    {{ $item['example'] }}
                                </div>
                                @endif
                            </div>
                            <div class="ml-4 text-right">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                    Impact: {{ $item['impact_score'] }}%
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $item['estimated_time'] }}
                                </div>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium mt-1
                                    @if($item['difficulty'] === 'easy') bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100
                                    @elseif($item['difficulty'] === 'medium') bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100
                                    @else bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100 @endif">
                                    {{ $item['difficulty'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    @endforeach

    <!-- Back to Post -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-medium text-gray-900 dark:text-white">Ready to implement?</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Go back to edit your post and apply these recommendations
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.posts.edit', $post->id) }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    Edit Post
                </a>
                <a href="{{ route('admin.seo.posts.analyze', $post->id) }}" 
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    View Analysis
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

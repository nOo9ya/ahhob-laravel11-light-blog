@extends('admin.layouts.app')

@section('title', '실시간 분석(Real-time Analytics)')

@section('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="md:flex md:items-center md:justify-between mb-6">
        <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                실시간 분석 대시보드(Real-time Analytics Dashboard)
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                실시간 방문자 현황과 콘텐츠 성과를 모니터링합니다.
            </p>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4">
            <div class="flex items-center space-x-2">
                <div class="h-3 w-3 bg-green-500 rounded-full animate-pulse"></div>
                <span class="text-sm font-medium text-gray-900">Live</span>
            </div>
        </div>
    </div>

    <!-- 실시간 통계 카드 -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                현재 접속자(Active Visitors)
                            </dt>
                            <dd class="text-2xl font-bold text-gray-900" id="activeVisitors">
                                <span class="animate-pulse">-</span>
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
                                지난 1시간 조회수(Views/1h)
                            </dt>
                            <dd class="text-2xl font-bold text-gray-900" id="viewsLastHour">
                                <span class="animate-pulse">-</span>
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
                                오늘 총 조회수(Today Views)
                            </dt>
                            <dd class="text-2xl font-bold text-gray-900" id="viewsToday">
                                <span class="animate-pulse">-</span>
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
                                실시간 성과 점수(Performance)
                            </dt>
                            <dd class="text-2xl font-bold text-gray-900" id="performanceScore">
                                <span class="animate-pulse">-</span>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 실시간 차트 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">실시간 방문자(Real-time Visitors)</h3>
                <div class="flex items-center space-x-2">
                    <div class="h-2 w-2 bg-green-500 rounded-full animate-pulse"></div>
                    <span class="text-xs text-gray-500">업데이트 중...</span>
                </div>
            </div>
            <div class="h-64">
                <canvas id="realTimeVisitorsChart"></canvas>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">페이지뷰 트렌드(Pageview Trends)</h3>
            </div>
            <div class="h-64">
                <canvas id="pageviewTrendsChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 실시간 활동 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">실시간 활동(Live Activity)</h3>
                <span class="text-xs text-gray-500" id="lastUpdated">업데이트 중...</span>
            </div>
            <div class="space-y-3" id="liveActivity">
                <div class="animate-pulse">
                    <div class="flex items-center space-x-3">
                        <div class="h-2 w-2 bg-gray-300 rounded-full"></div>
                        <div class="h-4 bg-gray-300 rounded w-3/4"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">실시간 인기 콘텐츠(Trending Content)</h3>
                <span class="text-xs text-gray-500">지난 30분</span>
            </div>
            <div class="space-y-3" id="trendingContent">
                <div class="animate-pulse">
                    <div class="flex items-center justify-between">
                        <div class="h-4 bg-gray-300 rounded w-3/4"></div>
                        <div class="h-4 bg-gray-300 rounded w-16"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const charts = {};
    let updateInterval;

    // 실시간 방문자 차트 초기화
    function initRealTimeVisitorsChart() {
        const ctx = document.getElementById('realTimeVisitorsChart').getContext('2d');

        charts.visitors = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    label: '활성 방문자',
                    data: [],
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    // 페이지뷰 트렌드 차트 초기화
    function initPageviewTrendsChart() {
        const ctx = document.getElementById('pageviewTrendsChart').getContext('2d');

        charts.pageviews = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    label: '페이지뷰',
                    data: [],
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: 'rgb(59, 130, 246)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    // 실시간 데이터 업데이트
    function updateRealTimeData() {
        fetch('/admin/analytics/realtime-advanced', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('activeVisitors').textContent = data.active_visitors;
            document.getElementById('viewsLastHour').textContent = data.views_last_hour.toLocaleString();
            document.getElementById('viewsToday').textContent = data.views_today.toLocaleString();

            const now = new Date().toLocaleTimeString();
            const visitorsChart = charts.visitors;

            visitorsChart.data.labels.push(now);
            visitorsChart.data.datasets[0].data.push(data.active_visitors);

            if (visitorsChart.data.labels.length > 20) {
                visitorsChart.data.labels.shift();
                visitorsChart.data.datasets[0].data.shift();
            }

            visitorsChart.update();

            document.getElementById('lastUpdated').textContent = '마지막 업데이트: ' + now;
        })
        .catch(error => {
            console.error('Error fetching real-time data:', error);
        });
    }

    initRealTimeVisitorsChart();
    initPageviewTrendsChart();
    updateRealTimeData();
    updateInterval = setInterval(updateRealTimeData, 5000);

    window.addEventListener('beforeunload', function() {
        if (updateInterval) {
            clearInterval(updateInterval);
        }
    });
});
</script>
@endsection

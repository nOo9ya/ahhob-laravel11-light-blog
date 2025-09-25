<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * 성능 모니터링 미들웨어
 *
 * 요청별 성능 지표를 수집하고 모니터링합니다.
 */
class PerformanceMonitoringMiddleware
{
    /**
     * 요청 처리
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 성능 측정 시작
        $startTime = microtime(true);
        $startMemory = memory_get_usage(true);

        // 쿼리 카운터 초기화
        $queryCount = 0;
        $queryTime = 0;

        // 데이터베이스 쿼리 모니터링
        DB::listen(function ($query) use (&$queryCount, &$queryTime) {
            $queryCount++;
            $queryTime += $query->time;
        });

        // 요청 처리
        $response = $next($request);

        // 성능 측정 종료
        $endTime = microtime(true);
        $endMemory = memory_get_usage(true);

        // 성능 지표 계산
        $metrics = [
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'response_time' => round(($endTime - $startTime) * 1000, 2), // ms
            'memory_usage' => $endMemory - $startMemory, // bytes
            'memory_peak' => memory_get_peak_usage(true), // bytes
            'query_count' => $queryCount,
            'query_time' => round($queryTime, 2), // ms
            'status_code' => $response->getStatusCode(),
            'user_agent' => $request->userAgent(),
            'ip' => $request->ip(),
            'timestamp' => now()->toISOString(),
        ];

        // 성능 지표 저장
        $this->storeMetrics($metrics);

        // 성능 헤더 추가 (개발 환경)
        if (app()->environment(['local', 'development'])) {
            $response->headers->set('X-Response-Time', $metrics['response_time'] . 'ms');
            $response->headers->set('X-Memory-Usage', $this->formatBytes($metrics['memory_usage']));
            $response->headers->set('X-Query-Count', $metrics['query_count']);
            $response->headers->set('X-Query-Time', $metrics['query_time'] . 'ms');
        }

        // 느린 요청 경고
        if ($metrics['response_time'] > 1000) { // 1초 이상
            logger()->warning('Slow request detected', $metrics);
        }

        // 메모리 사용량 경고
        if ($metrics['memory_usage'] > 50 * 1024 * 1024) { // 50MB 이상
            logger()->warning('High memory usage detected', $metrics);
        }

        // 쿼리 수 경고
        if ($metrics['query_count'] > 20) {
            logger()->warning('High query count detected', $metrics);
        }

        return $response;
    }

    /**
     * 성능 지표 저장
     */
    private function storeMetrics(array $metrics): void
    {
        try {
            // 실시간 성능 지표 (Redis)
            $hourKey = 'performance_' . now()->format('Y-m-d-H');
            $dailyKey = 'performance_daily_' . now()->format('Y-m-d');

            // 시간별 데이터
            Cache::increment($hourKey . '_requests');
            Cache::increment($hourKey . '_total_time', $metrics['response_time']);
            Cache::increment($hourKey . '_total_memory', $metrics['memory_usage']);
            Cache::increment($hourKey . '_total_queries', $metrics['query_count']);

            // 일별 데이터
            Cache::increment($dailyKey . '_requests');
            Cache::increment($dailyKey . '_total_time', $metrics['response_time']);
            Cache::increment($dailyKey . '_total_memory', $metrics['memory_usage']);
            Cache::increment($dailyKey . '_total_queries', $metrics['query_count']);

            // 상태 코드별 통계
            Cache::increment($hourKey . '_status_' . $metrics['status_code']);
            Cache::increment($dailyKey . '_status_' . $metrics['status_code']);

            // 캐시 키 만료 시간 설정
            Cache::expire($hourKey . '_requests', 86400); // 24시간
            Cache::expire($dailyKey . '_requests', 86400 * 30); // 30일

            // 최근 성능 지표 리스트 (최근 100개만 유지)
            $recentKey = 'performance_recent';
            $recent = Cache::get($recentKey, []);
            array_unshift($recent, $metrics);
            $recent = array_slice($recent, 0, 100);
            Cache::put($recentKey, $recent, 3600); // 1시간

        } catch (\Exception $e) {
            // 캐시 저장 실패 시 로그만 남기고 계속 진행
            logger()->error('Performance metrics storage failed', [
                'error' => $e->getMessage(),
                'metrics' => $metrics
            ]);
        }
    }

    /**
     * 바이트를 읽기 쉬운 형태로 변환
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $unitIndex = 0;

        while ($bytes >= 1024 && $unitIndex < count($units) - 1) {
            $bytes /= 1024;
            $unitIndex++;
        }

        return round($bytes, 2) . ' ' . $units[$unitIndex];
    }

    /**
     * 성능 통계 조회
     */
    public static function getPerformanceStats(string $period = 'hour'): array
    {
        $cacheKey = 'performance_stats_' . $period;

        return Cache::remember($cacheKey, 300, function () use ($period) {
            try {
                if ($period === 'hour') {
                    $key = 'performance_' . now()->format('Y-m-d-H');
                } else {
                    $key = 'performance_daily_' . now()->format('Y-m-d');
                }

                $requests = Cache::get($key . '_requests', 0);
                $totalTime = Cache::get($key . '_total_time', 0);
                $totalMemory = Cache::get($key . '_total_memory', 0);
                $totalQueries = Cache::get($key . '_total_queries', 0);

                $stats = [
                    'period' => $period,
                    'requests' => $requests,
                    'avg_response_time' => $requests > 0 ? round($totalTime / $requests, 2) : 0,
                    'avg_memory_usage' => $requests > 0 ? round($totalMemory / $requests) : 0,
                    'avg_query_count' => $requests > 0 ? round($totalQueries / $requests, 1) : 0,
                    'total_response_time' => $totalTime,
                    'total_memory_usage' => $totalMemory,
                    'total_query_count' => $totalQueries,
                ];

                // 상태 코드별 통계
                $statusCodes = [200, 201, 301, 302, 400, 401, 403, 404, 422, 500, 502, 503];
                $stats['status_codes'] = [];

                foreach ($statusCodes as $code) {
                    $count = Cache::get($key . '_status_' . $code, 0);
                    if ($count > 0) {
                        $stats['status_codes'][$code] = $count;
                    }
                }

                return $stats;

            } catch (\Exception $e) {
                logger()->error('Performance stats retrieval failed', [
                    'period' => $period,
                    'error' => $e->getMessage()
                ]);

                return [
                    'period' => $period,
                    'requests' => 0,
                    'avg_response_time' => 0,
                    'avg_memory_usage' => 0,
                    'avg_query_count' => 0,
                    'status_codes' => [],
                    'error' => 'Failed to retrieve stats'
                ];
            }
        });
    }

    /**
     * 최근 성능 지표 조회
     */
    public static function getRecentMetrics(int $limit = 10): array
    {
        try {
            $recent = Cache::get('performance_recent', []);
            return array_slice($recent, 0, $limit);
        } catch (\Exception $e) {
            logger()->error('Recent metrics retrieval failed', [
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    /**
     * 성능 대시보드 데이터
     */
    public static function getDashboardData(): array
    {
        return [
            'current_hour' => self::getPerformanceStats('hour'),
            'current_day' => self::getPerformanceStats('day'),
            'recent_requests' => self::getRecentMetrics(20),
            'cache_stats' => self::getCacheStats(),
            'server_stats' => self::getServerStats(),
        ];
    }

    /**
     * 캐시 통계
     */
    private static function getCacheStats(): array
    {
        try {
            if (Cache::getStore() instanceof \Illuminate\Cache\RedisStore) {
                $redis = Cache::getRedis();
                $info = $redis->info('stats');

                return [
                    'hits' => $info['keyspace_hits'] ?? 0,
                    'misses' => $info['keyspace_misses'] ?? 0,
                    'hit_rate' => isset($info['keyspace_hits'], $info['keyspace_misses'])
                        ? round(($info['keyspace_hits'] / ($info['keyspace_hits'] + $info['keyspace_misses'])) * 100, 2)
                        : 0,
                    'total_keys' => $redis->dbsize(),
                    'memory_usage' => $info['used_memory_human'] ?? 'N/A',
                ];
            }

            return ['type' => 'non-redis', 'status' => 'limited_stats'];
        } catch (\Exception $e) {
            return ['error' => 'Cache stats unavailable'];
        }
    }

    /**
     * 서버 통계
     */
    private static function getServerStats(): array
    {
        return [
            'php_version' => PHP_VERSION,
            'memory_limit' => ini_get('memory_limit'),
            'memory_usage' => self::formatBytes(memory_get_usage(true)),
            'memory_peak' => self::formatBytes(memory_get_peak_usage(true)),
            'server_load' => function_exists('sys_getloadavg') ? sys_getloadavg()[0] : 'N/A',
            'uptime' => function_exists('uptime') ? uptime() : 'N/A',
        ];
    }

    /**
     * 바이트를 읽기 쉬운 형태로 변환 (정적 메서드)
     */
    private static function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $unitIndex = 0;

        while ($bytes >= 1024 && $unitIndex < count($units) - 1) {
            $bytes /= 1024;
            $unitIndex++;
        }

        return round($bytes, 2) . ' ' . $units[$unitIndex];
    }
}
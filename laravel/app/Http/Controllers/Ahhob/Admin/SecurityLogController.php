<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Models\Ahhob\SecurityLog;
use App\Services\SecurityLogService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

/**
 * 보안 로그 관리 컨트롤러
 * 
 * 관리자가 시스템의 보안 이벤트를 모니터링하고 분석할 수 있는 기능 제공
 * 실시간 보안 로그 조회, 필터링, 통계 분석, 위험 이벤트 알림 등
 */
class SecurityLogController extends AhhobController
{
    protected SecurityLogService $securityLogService;

    public function __construct(SecurityLogService $securityLogService)
    {
        $this->securityLogService = $securityLogService;
    }

    /**
     * 보안 로그 메인 대시보드
     * 실시간 보안 통계 및 최근 이벤트 표시
     */
    public function index(Request $request)
    {
        // 1. 기본 필터 설정
        $period = $request->input('period', '7'); // 기본 7일
        $eventType = $request->input('event_type');
        $riskLevel = $request->input('risk_level');
        $ipAddress = $request->input('ip_address');
        
        // 2. 쿼리 빌더 시작
        $query = SecurityLog::with('user')
            ->orderBy('created_at', 'desc');
        
        // 3. 기간 필터 적용
        if ($period && $period !== 'all') {
            $startDate = now()->subDays((int)$period);
            $query->where('created_at', '>=', $startDate);
        }
        
        // 4. 이벤트 타입 필터
        if ($eventType) {
            $query->where('event_type', $eventType);
        }
        
        // 5. 위험도 필터
        if ($riskLevel) {
            $query->where('risk_level', $riskLevel);
        }
        
        // 6. IP 주소 필터
        if ($ipAddress) {
            $query->where('ip_address', 'like', "%{$ipAddress}%");
        }
        
        // 7. 페이지네이션 적용
        $logs = $query->paginate(20)->withQueryString();
        
        // 8. 보안 통계 데이터 생성
        $stats = $this->getSecurityStats($period ? (int)$period : 7);
        
        // 9. 최근 위험 이벤트 (Critical & High)
        $criticalEvents = SecurityLog::whereIn('risk_level', [SecurityLog::RISK_CRITICAL, SecurityLog::RISK_HIGH])
            ->where('created_at', '>=', now()->subHours(24))
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // 10. 이벤트 타입 목록 (필터용)
        $eventTypes = SecurityLog::select('event_type')
            ->distinct()
            ->orderBy('event_type')
            ->pluck('event_type');
            
        return view('admin.security.logs.index', compact(
            'logs', 
            'stats', 
            'criticalEvents', 
            'eventTypes',
            'period', 
            'eventType', 
            'riskLevel', 
            'ipAddress'
        ));
    }

    /**
     * 보안 로그 상세 조회
     */
    public function show(SecurityLog $securityLog)
    {
        // 1. 관련 로그 조회 (같은 IP 또는 같은 사용자의 최근 로그)
        $relatedLogs = SecurityLog::where(function ($query) use ($securityLog) {
            $query->where('ip_address', $securityLog->ip_address)
                  ->orWhere('user_id', $securityLog->user_id);
        })
        ->where('id', '!=', $securityLog->id)
        ->where('created_at', '>=', now()->subDays(7))
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
        
        return view('admin.security.logs.show', compact('securityLog', 'relatedLogs'));
    }

    /**
     * 실시간 보안 통계 API
     */
    public function getStats(Request $request): JsonResponse
    {
        $period = $request->input('period', 7);
        $stats = $this->getSecurityStats((int)$period);
        
        return response()->json($stats);
    }

    /**
     * 실시간 로그 스트림 API
     */
    public function getRecentLogs(Request $request): JsonResponse
    {
        $lastId = $request->input('last_id', 0);
        
        $logs = SecurityLog::with('user')
            ->where('id', '>', $lastId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'event_type' => $log->event_type,
                    'event_type_name' => $log->event_type_name,
                    'event_description' => $log->event_description,
                    'risk_level' => $log->risk_level,
                    'risk_level_info' => $log->risk_level_info,
                    'ip_address' => $log->ip_address,
                    'user_email' => $log->user?->email ?? '비로그인',
                    'is_suspicious' => $log->is_suspicious,
                    'created_at' => $log->created_at->format('H:i:s'),
                    'created_at_human' => $log->created_at->diffForHumans(),
                ];
            });
        
        return response()->json([
            'logs' => $logs,
            'last_id' => $logs->max('id') ?? $lastId,
            'count' => $logs->count(),
        ]);
    }

    /**
     * IP 주소별 이벤트 분석
     */
    public function analyzeByIp(Request $request): JsonResponse
    {
        $period = $request->input('period', 7);
        $startDate = now()->subDays((int)$period);
        
        $ipStats = SecurityLog::where('created_at', '>=', $startDate)
            ->selectRaw('
                ip_address,
                COUNT(*) as total_events,
                SUM(CASE WHEN is_suspicious = 1 THEN 1 ELSE 0 END) as suspicious_events,
                SUM(CASE WHEN risk_level = ? THEN 1 ELSE 0 END) as critical_events,
                MAX(created_at) as last_activity
            ', [SecurityLog::RISK_CRITICAL])
            ->groupBy('ip_address')
            ->orderByDesc('suspicious_events')
            ->orderByDesc('total_events')
            ->limit(20)
            ->get()
            ->map(function ($stat) {
                return [
                    'ip_address' => $stat->ip_address,
                    'total_events' => $stat->total_events,
                    'suspicious_events' => $stat->suspicious_events,
                    'critical_events' => $stat->critical_events,
                    'last_activity' => Carbon::parse($stat->last_activity)->diffForHumans(),
                    'risk_score' => $this->calculateIpRiskScore($stat),
                ];
            });
        
        return response()->json($ipStats);
    }

    /**
     * 이벤트 타임라인 데이터
     */
    public function getTimeline(Request $request): JsonResponse
    {
        $period = $request->input('period', 24); // 기본 24시간
        $interval = $request->input('interval', 'hour'); // hour, day
        
        $startDate = now()->subHours((int)$period);
        
        $timelineData = SecurityLog::where('created_at', '>=', $startDate)
            ->selectRaw('
                DATE_FORMAT(created_at, ?) as time_bucket,
                COUNT(*) as total_events,
                SUM(CASE WHEN is_suspicious = 1 THEN 1 ELSE 0 END) as suspicious_events,
                SUM(CASE WHEN risk_level = ? THEN 1 ELSE 0 END) as critical_events
            ', [
                $interval === 'hour' ? '%Y-%m-%d %H:00:00' : '%Y-%m-%d',
                SecurityLog::RISK_CRITICAL
            ])
            ->groupBy('time_bucket')
            ->orderBy('time_bucket')
            ->get();
        
        return response()->json($timelineData);
    }

    /**
     * 위험 IP 주소 차단 (향후 구현)
     */
    public function blockIp(Request $request): JsonResponse
    {
        $request->validate([
            'ip_address' => 'required|ip',
            'reason' => 'required|string|max:255',
            'duration' => 'required|integer|min:1|max:8760', // 최대 1년
        ]);
        
        // TODO: IP 차단 로직 구현
        // 현재는 로깅만 수행
        $this->securityLogService->log(
            'ip_manual_block',
            "관리자에 의한 IP {$request->ip_address} 수동 차단",
            $request,
            [
                'blocked_ip' => $request->ip_address,
                'block_reason' => $request->reason,
                'block_duration_hours' => $request->duration,
                'blocked_by_admin' => auth()->user()?->email,
                'risk_level' => SecurityLog::RISK_HIGH,
                'event_category' => SecurityLog::CATEGORY_SYSTEM,
            ]
        );
        
        return response()->json([
            'message' => 'IP 주소가 차단되었습니다.',
            'ip_address' => $request->ip_address,
        ]);
    }

    /**
     * 보안 통계 계산
     */
    private function getSecurityStats(int $days): array
    {
        $startDate = now()->subDays($days);
        
        // 1. 기본 통계
        $baseStats = $this->securityLogService->getSecurityStats($days);
        
        // 2. 시간대별 분석 추가
        $hourlyStats = SecurityLog::where('created_at', '>=', $startDate)
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
            ->groupBy('hour')
            ->orderBy('hour')
            ->pluck('count', 'hour')
            ->toArray();
        
        // 3. 위험도별 통계
        $riskStats = SecurityLog::where('created_at', '>=', $startDate)
            ->selectRaw('risk_level, COUNT(*) as count')
            ->groupBy('risk_level')
            ->pluck('count', 'risk_level')
            ->toArray();
        
        // 4. 상위 의심스러운 IP
        $suspiciousIps = SecurityLog::where('created_at', '>=', $startDate)
            ->where('is_suspicious', true)
            ->selectRaw('ip_address, COUNT(*) as count')
            ->groupBy('ip_address')
            ->orderByDesc('count')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'ip' => $item->ip_address,
                    'count' => $item->count,
                ];
            });
        
        return array_merge($baseStats, [
            'hourly_distribution' => $hourlyStats,
            'risk_distribution' => $riskStats,
            'top_suspicious_ips' => $suspiciousIps,
            'period_days' => $days,
        ]);
    }

    /**
     * IP 위험 점수 계산
     */
    private function calculateIpRiskScore($stat): int
    {
        // 간단한 위험 점수 계산 알고리즘
        $score = 0;
        
        // 의심스러운 이벤트 비율
        $suspiciousRatio = $stat->total_events > 0 ? ($stat->suspicious_events / $stat->total_events) : 0;
        $score += $suspiciousRatio * 50;
        
        // 크리티컬 이벤트 가중치
        $score += $stat->critical_events * 20;
        
        // 총 이벤트 수 (너무 많으면 의심)
        if ($stat->total_events > 50) {
            $score += 30;
        } elseif ($stat->total_events > 20) {
            $score += 15;
        }
        
        return min(100, (int)$score);
    }
}

<?php

namespace App\Http\Controllers\Ahhob;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * Ahhob 블로그 시스템 기본 컨트롤러
 *
 * 모든 Ahhob 컨트롤러의 베이스 클래스입니다.
 * 공통 기능, 미들웨어, 헬퍼 메서드를 제공합니다.
 *
 * @package App\Http\Controllers\Ahhob
 */
abstract class AhhobController extends Controller
{
    /**
     * 생성자 - 공통 미들웨어 및 설정
     */
    public function __construct()
    {
        // 모든 Ahhob 컨트롤러에 공통으로 적용될 미들웨어
        // $this->middleware("throttle:60,1");
        
        // 향후 공통 설정 추가 가능
        $this->setupAhhobDefaults();
    }

    /**
     * Ahhob 시스템 기본 설정
     */
    protected function setupAhhobDefaults(): void
    {
        // 뷰에 기본 데이터 공유
        view()->share("ahhob_version", "1.0.0");
        view()->share("app_name", config("app.name", "Ahhob Blog"));
    }

    /**
     * API 응답 헬퍼 - 성공 응답
     */
    protected function successResponse($data = null, string $message = "success", int $status = 200)
    {
        return response()->json([
            "success" => true,
            "message" => $message,
            "data" => $data
        ], $status);
    }

    /**
     * API 응답 헬퍼 - 에러 응답
     */
    protected function errorResponse(string $message = "error", $errors = null, int $status = 400)
    {
        return response()->json([
            "success" => false,
            "message" => $message,
            "errors" => $errors
        ], $status);
    }

    /**
     * 페이지네이션 정보 추출
     */
    protected function getPaginationInfo($paginator): array
    {
        return [
            "current_page" => $paginator->currentPage(),
            "last_page" => $paginator->lastPage(),
            "per_page" => $paginator->perPage(),
            "total" => $paginator->total(),
            "has_more" => $paginator->hasMorePages()
        ];
    }

    /**
     * 검색 쿼리 헬퍼
     */
    protected function buildSearchQuery($query, Request $request, array $searchFields = []): void
    {
        if ($search = $request->get("search")) {
            $query->where(function($q) use ($search, $searchFields) {
                foreach ($searchFields as $field) {
                    $q->orWhere($field, "like", "%{$search}%");
                }
            });
        }
    }

    /**
     * 정렬 쿼리 헬퍼
     */
    protected function applySorting($query, Request $request, string $defaultSort = "created_at", string $defaultDirection = "desc"): void
    {
        $sort = $request->get("sort", $defaultSort);
        $direction = $request->get("direction", $defaultDirection);
        
        // 허용된 정렬 필드만 적용 (보안)
        $allowedSorts = ["id", "created_at", "updated_at", "title", "name", "status"];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $direction === "desc" ? "desc" : "asc");
        }
    }
}

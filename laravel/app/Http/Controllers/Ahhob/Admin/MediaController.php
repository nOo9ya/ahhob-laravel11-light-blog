<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Models\Ahhob\Media;
use App\Services\Ahhob\MediaUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Exception;

/**
 * 관리자 미디어 관리 컨트롤러
 *
 * 파일 업로드, 수정, 삭제 기능과 미디어 라이브러리 관리를 담당합니다.
 * MediaUploadService를 통한 파일 처리 및 썸네일 생성을 지원합니다.
 *
 * @package App\Http\Controllers\Ahhob\Admin
 */
class MediaController extends AhhobController
{
    protected MediaUploadService $uploadService;

    /**
     * MediaUploadService 초기화
     */
    public function __construct(MediaUploadService $uploadService)
    {
        $this->uploadService = $uploadService;
    }

    /**
     * 미디어 라이브러리 목록을 표시합니다.
     */
    public function index(Request $request): View
    {
        // 업로더 정보와 함께 활성화된 미디어만 조회
        $query = Media::with('uploader')->active()->latest();

        // 타입별 필터링 (image, document, video, audio)
        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }

        // 파일명 또는 alt 텍스트로 검색
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('alt_text', 'like', "%{$search}%");
            });
        }

        // 24개씩 페이지네이션
        $media = $query->paginate(24);

        return view('admin.media.index', compact('media'));
    }

    /**
     * 파일을 업로드합니다 (AJAX).
     */
    public function upload(Request $request): JsonResponse
    {
        try {
            // 파일 유효성 검사 (최대 10MB, 허용된 확장자만)
            $request->validate([
                'file' => 'required|file|max:10240|mimes:jpeg,jpg,png,gif,webp,pdf,doc,docx,txt'
            ]);

            $file = $request->file('file');

            // MediaUploadService를 통한 파일 업로드 처리
            $media = $this->uploadService->upload($file, auth()->id());

            return response()->json([
                'success' => true,
                'media' => [
                    'id' => $media->id,
                    'name' => $media->name,
                    'url' => $media->url,
                    'thumbnail_url' => $media->thumbnail_url,
                    'type' => $media->type,
                    'size' => $media->human_readable_size,
                ],
                'message' => '파일이 성공적으로 업로드되었습니다.'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '파일 업로드 중 오류가 발생했습니다: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * 미디어 상세 정보를 반환합니다 (AJAX).
     */
    public function show(Media $media): JsonResponse
    {
        // 업로더 정보와 함께 조회
        $media->load('uploader');

        return response()->json([
            'success' => true,
            'media' => [
                'id' => $media->id,
                'name' => $media->name,
                'url' => $media->url,
                'thumbnail_url' => $media->thumbnail_url,
                'type' => $media->type,
                'alt_text' => $media->alt_text,
                'caption' => $media->caption,
                'uploader' => $media->uploader->name,
                'uploaded_at' => $media->created_at->format('Y-m-d H:i:s'),
            ]
        ]);
    }

    /**
     * 미디어 정보를 업데이트합니다 (AJAX).
     */
    public function update(Request $request, Media $media): JsonResponse
    {
        try {
            // 미디어 메타데이터 유효성 검사
            $request->validate([
                'alt_text' => 'nullable|string|max:255',
                'caption' => 'nullable|string|max:500',
                'name' => 'required|string|max:255',
            ]);

            // 허용된 필드만 업데이트
            $media->update($request->only(['alt_text', 'caption', 'name']));

            return response()->json([
                'success' => true,
                'message' => '미디어 정보가 업데이트되었습니다.'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '업데이트 중 오류가 발생했습니다: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * 미디어를 삭제합니다 (AJAX).
     */
    public function destroy(Media $media): JsonResponse
    {
        try {
            // MediaUploadService를 통한 파일 및 썸네일 삭제
            $this->uploadService->delete($media);

            return response()->json([
                'success' => true,
                'message' => '미디어가 삭제되었습니다.'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '삭제 중 오류가 발생했습니다: ' . $e->getMessage()
            ], 422);
        }
    }
}
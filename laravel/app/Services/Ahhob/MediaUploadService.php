<?php

namespace App\Services\Ahhob;

use App\Models\Ahhob\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Carbon\Carbon;

/**
 * Media Upload Service
 * 미디어 업로드 서비스
 *
 * Handles file uploads, validation, image processing, and thumbnail generation.
 * 파일 업로드, 검증, 이미지 처리 및 썸네일 생성을 담당합니다.
 *
 * @package App\Services\Ahhob
 */
class MediaUploadService
{
    /**
     * Allowed image MIME types
     * 허용된 이미지 MIME 타입
     */
    const ALLOWED_IMAGE_TYPES = [
        'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp'
    ];

    /**
     * Allowed document MIME types
     * 허용된 문서 MIME 타입
     */
    const ALLOWED_DOCUMENT_TYPES = [
        'application/pdf', 'application/msword', 'text/plain'
    ];

    /**
     * Maximum file size (10MB)
     * 최대 파일 크기 (10MB)
     */
    const MAX_FILE_SIZE = 10 * 1024 * 1024;

    /**
     * Maximum image dimensions
     * 최대 이미지 크기
     */
    const MAX_IMAGE_WIDTH = 2048;
    const MAX_IMAGE_HEIGHT = 2048;

    /**
     * Thumbnail dimensions
     * 썸네일 크기
     */
    const THUMBNAIL_WIDTH = 300;
    const THUMBNAIL_HEIGHT = 300;

    /**
     * Upload and process file
     * 파일 업로드 및 처리
     *
     * @param UploadedFile $file Uploaded file / 업로드된 파일
     * @param int $userId User ID / 사용자 ID
     * @param string $disk Storage disk / 저장소 디스크
     * @return Media Created media record / 생성된 미디어 레코드
     */
    public function upload(UploadedFile $file, int $userId, string $disk = 'public'): Media
    {
        // 파일 유효성 검증 (크기, MIME 타입)
        $this->validateFile($file);

        // 파일 타입 결정 (image, document, other)
        $fileType = $this->determineFileType($file);

        // 고유한 파일명 생성 (UUID 기반)
        $fileName = $this->generateUniqueFileName($file);

        // 저장 경로 생성 (연도/월별 폴더 구조)
        $path = $this->generateStoragePath($fileType, $fileName);

        // 파일을 디스크에 저장
        $storedPath = $file->storeAs(dirname($path), basename($path), $disk);

        // 메타데이터 수집 (크기, 날짜, 이미지 정보 등)
        $metadata = $this->collectMetadata($file, $storedPath, $disk);

        // 이미지인 경우 추가 처리 (리사이징, 썸네일 생성)
        if ($fileType === 'image') {
            $this->processImage($storedPath, $disk);
            $this->generateThumbnail($storedPath, $disk);
        }

        // Media 모델 레코드 생성 및 반환
        return $this->createMediaRecord([
            'name' => $file->getClientOriginalName(),
            'file_name' => $fileName,
            'mime_type' => $file->getMimeType(),
            'disk' => $disk,
            'path' => $storedPath,
            'url' => Storage::disk($disk)->url($storedPath),
            'size' => $file->getSize(),
            'metadata' => $metadata,
            'type' => $fileType,
            'status' => 'active',
            'uploaded_by' => $userId,
        ]);
    }

    /**
     * Validate uploaded file
     * 업로드된 파일 유효성 검증
     *
     * @param UploadedFile $file Uploaded file / 업로드된 파일
     * @throws \Exception Invalid file exception / 유효하지 않은 파일 예외
     */
    private function validateFile(UploadedFile $file): void
    {
        // 파일 크기 검증 (10MB 제한)
        if ($file->getSize() > self::MAX_FILE_SIZE) {
            throw new \Exception('파일 크기가 너무 큽니다.');
        }

        // MIME 타입 검증 (허용된 타입만)
        $mimeType = $file->getMimeType();
        $allowedTypes = array_merge(self::ALLOWED_IMAGE_TYPES, self::ALLOWED_DOCUMENT_TYPES);

        if (!in_array($mimeType, $allowedTypes)) {
            throw new \Exception('지원하지 않는 파일 형식입니다.');
        }
    }

    /**
     * Determine file type based on MIME type
     * MIME 타입을 기반으로 파일 타입 결정
     *
     * @param UploadedFile $file Uploaded file / 업로드된 파일
     * @return string File type (image, document, other) / 파일 타입
     */
    private function determineFileType(UploadedFile $file): string
    {
        $mimeType = $file->getMimeType();

        // 이미지 타입 확인
        if (in_array($mimeType, self::ALLOWED_IMAGE_TYPES)) {
            return 'image';
        }

        // 문서 타입 확인
        if (in_array($mimeType, self::ALLOWED_DOCUMENT_TYPES)) {
            return 'document';
        }

        // 기타 파일 타입
        return 'other';
    }

    /**
     * Generate unique filename with UUID
     * UUID를 사용한 고유 파일명 생성
     *
     * @param UploadedFile $file Uploaded file / 업로드된 파일
     * @return string Unique filename / 고유 파일명
     */
    private function generateUniqueFileName(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $uuid = Str::uuid();
        return $uuid . '.' . $extension;
    }

    /**
     * Generate storage path with date structure
     * 날짜 구조를 가진 저장 경로 생성
     *
     * @param string $fileType File type / 파일 타입
     * @param string $fileName File name / 파일명
     * @return string Storage path / 저장 경로
     */
    private function generateStoragePath(string $fileType, string $fileName): string
    {
        $year = Carbon::now()->year;
        $month = Carbon::now()->format('m');
        return "media/{$fileType}s/{$year}/{$month}/{$fileName}";
    }

    /**
     * Collect file metadata
     * 파일 메타데이터 수집
     *
     * @param UploadedFile $file Uploaded file / 업로드된 파일
     * @param string $storedPath Stored file path / 저장된 파일 경로
     * @param string $disk Storage disk / 저장소 디스크
     * @return array Metadata array / 메타데이터 배열
     */
    private function collectMetadata(UploadedFile $file, string $storedPath, string $disk): array
    {
        // 기본 메타데이터 설정
        $metadata = [
            'original_name' => $file->getClientOriginalName(),
            'uploaded_at' => Carbon::now()->toISOString(),
        ];

        // 이미지인 경우 추가 정보 수집 (가로/세로 크기)
        if ($this->determineFileType($file) === 'image') {
            try {
                $fullPath = Storage::disk($disk)->path($storedPath);
                $imageInfo = getimagesize($fullPath);

                if ($imageInfo) {
                    $metadata['width'] = $imageInfo[0];
                    $metadata['height'] = $imageInfo[1];
                }
            } catch (\Exception $e) {
                // 이미지 정보를 가져올 수 없는 경우 무시
            }
        }

        return $metadata;
    }

    /**
     * Process and resize image if needed
     * 필요한 경우 이미지 처리 및 리사이징
     *
     * @param string $path Stored file path / 저장된 파일 경로
     * @param string $disk Storage disk / 저장소 디스크
     */
    private function processImage(string $path, string $disk): void
    {
        try {
            $fullPath = Storage::disk($disk)->path($path);
            $image = Image::read($fullPath);

            // 최대 크기를 초과하는 경우 리사이징
            if ($image->width() > self::MAX_IMAGE_WIDTH || $image->height() > self::MAX_IMAGE_HEIGHT) {
                $image->scale(width: self::MAX_IMAGE_WIDTH, height: self::MAX_IMAGE_HEIGHT);
                $image->save($fullPath);
            }
        } catch (\Exception $e) {
            // 이미지 처리 실패 시 무시 (원본 유지)
        }
    }

    /**
     * Generate thumbnail for image
     * 이미지 썸네일 생성
     *
     * @param string $path Original image path / 원본 이미지 경로
     * @param string $disk Storage disk / 저장소 디스크
     */
    private function generateThumbnail(string $path, string $disk): void
    {
        try {
            $fullPath = Storage::disk($disk)->path($path);
            $image = Image::read($fullPath);

            // 300x300 크기의 썸네일 생성 (cover 메서드로 비율 유지하며 크롭)
            $thumbnail = $image->cover(self::THUMBNAIL_WIDTH, self::THUMBNAIL_HEIGHT);

            // 썸네일 저장 경로 생성
            $pathInfo = pathinfo($path);
            $thumbnailPath = 'thumbnails/' . $pathInfo['filename'] . '_thumb.' . $pathInfo['extension'];
            $thumbnailFullPath = Storage::disk($disk)->path($thumbnailPath);

            // 썸네일 디렉토리 생성
            $thumbnailDir = dirname($thumbnailFullPath);
            if (!is_dir($thumbnailDir)) {
                mkdir($thumbnailDir, 0755, true);
            }

            // 썸네일 저장
            $thumbnail->save($thumbnailFullPath);
        } catch (\Exception $e) {
            // 썸네일 생성 실패 시 무시
        }
    }

    /**
     * Create media record in database
     * 데이터베이스에 미디어 레코드 생성
     *
     * @param array $data Media data / 미디어 데이터
     * @return Media Created media record / 생성된 미디어 레코드
     */
    private function createMediaRecord(array $data): Media
    {
        return Media::create($data);
    }

    /**
     * Delete media file and record
     * 미디어 파일 및 레코드 삭제
     *
     * @param Media $media Media record to delete / 삭제할 미디어 레코드
     * @return bool Success status / 삭제 성공 여부
     */
    public function delete(Media $media): bool
    {
        try {
            return $media->delete();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get all allowed MIME types
     * 모든 허용된 MIME 타입 반환
     *
     * @return array All allowed MIME types / 모든 허용된 MIME 타입
     */
    public static function getAllowedMimeTypes(): array
    {
        return array_merge(self::ALLOWED_IMAGE_TYPES, self::ALLOWED_DOCUMENT_TYPES);
    }

    /**
     * Get maximum file size in MB
     * 최대 파일 크기 MB 단위로 반환
     *
     * @return int Max file size in MB / MB 단위 최대 파일 크기
     */
    public static function getMaxFileSizeMB(): int
    {
        return self::MAX_FILE_SIZE / 1024 / 1024;
    }
}
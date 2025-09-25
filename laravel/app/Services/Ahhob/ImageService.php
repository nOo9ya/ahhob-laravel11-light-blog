<?php

namespace App\Services\Ahhob;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

/**
 * Image processing and management service
 * 이미지 처리 및 관리 서비스
 *
 * Handles image uploads, resizing, format conversion, and deletion.
 * 이미지 업로드, 리사이징, 포맷 변환 및 삭제를 처리합니다.
 *
 * @package App\Services\Ahhob
 */
class ImageService
{
    /**
     * Intervention Image Manager instance
     * Intervention Image Manager 인스턴스
     */
    protected $imageManager;

    /**
     * Initialize the service with GD driver
     * GD 드라이버로 서비스 초기화
     */
    public function __construct()
    {
        // GD 드라이버로 ImageManager 초기화
        $this->imageManager = new ImageManager(new Driver());
    }

    /**
     * Upload and process image with multiple sizes
     * 이미지 업로드 및 다중 사이즈 처리
     *
     * @param UploadedFile $file Uploaded image file / 업로드된 이미지 파일
     * @param string $directory Storage directory / 저장 디렉토리
     * @param array $sizes Custom size definitions / 커스텀 사이즈 정의
     * @return array Processed image paths / 처리된 이미지 경로들
     */
    public function uploadAndProcess(UploadedFile $file, string $directory = "posts", array $sizes = []): array
    {
        // 원본 파일을 public 디스크에 저장
        $originalPath = $file->store($directory, "public");

        // 결과 배열 초기화
        $result = [
            "original" => $originalPath,
            "sizes" => []
        ];

        // 사이즈가 지정되지 않은 경우 기본 사이즈 적용
        if (empty($sizes)) {
            $sizes = [
                "thumbnail" => ["width" => 300, "height" => 200],   // 썸네일 사이즈
                "medium" => ["width" => 600, "height" => 400],      // 중간 사이즈
                "large" => ["width" => 1200, "height" => 800]       // 큰 사이즈
            ];
        }

        // Intervention Image로 원본 이미지 로드
        $image = $this->imageManager->read(Storage::disk("public")->path($originalPath));

        // 정의된 각 사이즈별로 리사이즈된 이미지 생성
        foreach ($sizes as $sizeName => $dimensions) {
            // 원본 이미지 복사 (원본 보존)
            $resizedImage = clone $image;

            // 종횡비를 유지하면서 지정된 크기로 스케일 다운
            $resizedImage->scaleDown(
                width: $dimensions["width"],
                height: $dimensions["height"]
            );

            // 리사이즈된 이미지의 파일명 생성 (_sizeName 접미사 추가)
            $pathInfo = pathinfo($originalPath);
            $resizedPath = $pathInfo["dirname"] . "/" . $pathInfo["filename"] . "_" . $sizeName . "." . $pathInfo["extension"];

            // 리사이즈된 이미지를 디스크에 저장 (85% 품질로 압축)
            $fullPath = Storage::disk("public")->path($resizedPath);
            $resizedImage->save($fullPath, 85);

            // 결과 배열에 리사이즈된 이미지 경로 추가
            $result["sizes"][$sizeName] = $resizedPath;
        }

        return $result;
    }

    /**
     * Delete image and all its resized versions
     * 이미지 및 모든 리사이즈 버전 삭제
     *
     * @param string $imagePath Image path to delete / 삭제할 이미지 경로
     * @return bool Success status / 삭제 성공 여부
     */
    public function deleteImage(string $imagePath): bool
    {
        try {
            // 원본 이미지 경로 정보 추출
            $pathInfo = pathinfo($imagePath);

            // 같은 파일명을 가진 모든 파일 검색 (원본 + 리사이즈 버전들)
            $pattern = $pathInfo["dirname"] . "/" . $pathInfo["filename"] . "*." . $pathInfo["extension"];

            // 패턴과 일치하는 모든 파일 목록 가져오기
            $files = Storage::disk("public")->glob($pattern);

            // 각 파일 순차 삭제 (원본, thumbnail, medium, large 등)
            foreach ($files as $file) {
                Storage::disk("public")->delete($file);
            }

            return true;
        } catch (\Exception $e) {
            // 삭제 실패 시 false 반환
            return false;
        }
    }

    /**
     * Get image URL for specific size
     * 특정 사이즈 이미지 URL 가져오기
     *
     * @param string $imagePath Original image path / 원본 이미지 경로
     * @param string $size Image size (original, thumbnail, medium, large) / 이미지 사이즈
     * @return string Image URL / 이미지 URL
     */
    public function getImageUrl(string $imagePath, string $size = "original"): string
    {
        // 원본 사이즈 요청 시 바로 원본 URL 반환
        if ($size === "original") {
            return Storage::disk("public")->url($imagePath);
        }

        // 리사이즈된 이미지 경로 생성
        $pathInfo = pathinfo($imagePath);
        $resizedPath = $pathInfo["dirname"] . "/" . $pathInfo["filename"] . "_" . $size . "." . $pathInfo["extension"];

        // 리사이즈 버전이 존재하는지 확인
        if (Storage::disk("public")->exists($resizedPath)) {
            return Storage::disk("public")->url($resizedPath);
        }

        // 리사이즈 버전이 없으면 원본 이미지 URL 반환 (Fallback)
        return Storage::disk("public")->url($imagePath);
    }

    /**
     * Generate WebP format version of image
     * 이미지의 WebP 포맷 버전 생성
     *
     * @param string $imagePath Original image path / 원본 이미지 경로
     * @return string|null WebP image path or null on failure / WebP 이미지 경로 또는 실패 시 null
     */
    public function generateWebP(string $imagePath): ?string
    {
        try {
            // Intervention Image로 원본 이미지 로드
            $image = $this->imageManager->read(Storage::disk("public")->path($imagePath));

            // WebP 파일 경로 생성 (확장자를 .webp로 변경)
            $pathInfo = pathinfo($imagePath);
            $webpPath = $pathInfo["dirname"] . "/" . $pathInfo["filename"] . ".webp";
            $fullWebpPath = Storage::disk("public")->path($webpPath);

            // WebP 포맷으로 변환 후 85% 품질로 저장
            $image->toWebp(85)->save($fullWebpPath);

            return $webpPath;
        } catch (\Exception $e) {
            // WebP 변환 실패 시 null 반환
            return null;
        }
    }
}

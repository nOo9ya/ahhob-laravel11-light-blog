<?php

namespace App\Services\Ahhob;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

/**
 * 이미지 최적화 서비스
 *
 * 이미지 업로드, 리사이징, 압축, 썸네일 생성 등을 처리합니다.
 */
class ImageOptimizationService
{
    private ImageManager $imageManager;

    /**
     * 이미지 크기 설정
     */
    private const SIZES = [
        'thumbnail' => ['width' => 300, 'height' => 300],
        'medium' => ['width' => 800, 'height' => 600],
        'large' => ['width' => 1200, 'height' => 900],
        'original' => ['width' => 2000, 'height' => 1500],
    ];

    /**
     * 허용된 이미지 타입
     */
    private const ALLOWED_TYPES = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    /**
     * 최대 파일 크기 (10MB)
     */
    private const MAX_FILE_SIZE = 10 * 1024 * 1024;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    /**
     * 이미지 업로드 및 최적화
     */
    public function uploadAndOptimize(UploadedFile $file, string $folder = 'images'): array
    {
        // 파일 검증
        $this->validateFile($file);

        // 고유 파일명 생성
        $filename = $this->generateFilename($file);
        $path = $folder . '/' . date('Y/m');

        // 원본 이미지 처리
        $image = $this->imageManager->read($file->getPathname());
        $optimizedVersions = [];

        // 다양한 크기로 이미지 생성
        foreach (self::SIZES as $sizeName => $dimensions) {
            $resizedImage = clone $image;

            // 크기 조정 (비율 유지)
            if ($sizeName !== 'original') {
                $resizedImage->scale(
                    width: $dimensions['width'],
                    height: $dimensions['height']
                );
            } else {
                // 원본은 최대 크기로만 제한
                if ($image->width() > $dimensions['width'] || $image->height() > $dimensions['height']) {
                    $resizedImage->scale(
                        width: $dimensions['width'],
                        height: $dimensions['height']
                    );
                }
            }

            // WebP 포맷으로 저장 (압축률 높음)
            $webpFilename = $this->getFilenameWithSize($filename, $sizeName, 'webp');
            $webpPath = $path . '/' . $webpFilename;

            $webpContent = $resizedImage->toWebp(85); // 85% 품질
            Storage::disk('public')->put($webpPath, $webpContent);

            // JPEG 포맷으로도 저장 (호환성)
            $jpegFilename = $this->getFilenameWithSize($filename, $sizeName, 'jpg');
            $jpegPath = $path . '/' . $jpegFilename;

            $jpegContent = $resizedImage->toJpeg(85); // 85% 품질
            Storage::disk('public')->put($jpegPath, $jpegContent);

            $optimizedVersions[$sizeName] = [
                'webp' => [
                    'path' => $webpPath,
                    'url' => Storage::disk('public')->url($webpPath),
                    'size' => strlen($webpContent),
                    'width' => $resizedImage->width(),
                    'height' => $resizedImage->height(),
                ],
                'jpeg' => [
                    'path' => $jpegPath,
                    'url' => Storage::disk('public')->url($jpegPath),
                    'size' => strlen($jpegContent),
                    'width' => $resizedImage->width(),
                    'height' => $resizedImage->height(),
                ]
            ];
        }

        // 메타데이터 저장
        $metadata = [
            'original_name' => $file->getClientOriginalName(),
            'original_size' => $file->getSize(),
            'original_mime' => $file->getMimeType(),
            'versions' => $optimizedVersions,
            'created_at' => now()->toISOString(),
        ];

        // 캐시에 메타데이터 저장
        Cache::put("image_meta_{$filename}", $metadata, 86400 * 30); // 30일

        return $metadata;
    }

    /**
     * 반응형 이미지 HTML 생성
     */
    public function generateResponsiveImageHtml(array $metadata, string $alt = '', string $class = ''): string
    {
        $versions = $metadata['versions'];

        // picture 태그를 사용한 반응형 이미지
        $html = '<picture class="' . $class . '">';

        // WebP 소스들 (최신 브라우저용)
        $html .= '<source type="image/webp" ';
        $html .= 'srcset="';
        $html .= $versions['thumbnail']['webp']['url'] . ' 300w, ';
        $html .= $versions['medium']['webp']['url'] . ' 800w, ';
        $html .= $versions['large']['webp']['url'] . ' 1200w" ';
        $html .= 'sizes="(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 33vw">';

        // JPEG 소스들 (호환성)
        $html .= '<source type="image/jpeg" ';
        $html .= 'srcset="';
        $html .= $versions['thumbnail']['jpeg']['url'] . ' 300w, ';
        $html .= $versions['medium']['jpeg']['url'] . ' 800w, ';
        $html .= $versions['large']['jpeg']['url'] . ' 1200w" ';
        $html .= 'sizes="(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 33vw">';

        // 기본 img 태그
        $html .= '<img src="' . $versions['medium']['jpeg']['url'] . '" ';
        $html .= 'alt="' . htmlspecialchars($alt) . '" ';
        $html .= 'loading="lazy" ';
        $html .= 'decoding="async">';

        $html .= '</picture>';

        return $html;
    }

    /**
     * 이미지 삭제
     */
    public function deleteImage(string $filename): bool
    {
        try {
            // 캐시에서 메타데이터 가져오기
            $metadata = Cache::get("image_meta_{$filename}");

            if (!$metadata) {
                return false;
            }

            // 모든 버전의 이미지 파일 삭제
            foreach ($metadata['versions'] as $version) {
                foreach (['webp', 'jpeg'] as $format) {
                    if (isset($version[$format]['path'])) {
                        Storage::disk('public')->delete($version[$format]['path']);
                    }
                }
            }

            // 캐시에서 메타데이터 삭제
            Cache::forget("image_meta_{$filename}");

            return true;
        } catch (\Exception $e) {
            logger()->error('Image deletion failed', [
                'filename' => $filename,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * 파일 검증
     */
    private function validateFile(UploadedFile $file): void
    {
        // 파일 크기 검증
        if ($file->getSize() > self::MAX_FILE_SIZE) {
            throw new \InvalidArgumentException('파일 크기가 너무 큽니다. (최대 10MB)');
        }

        // 파일 타입 검증
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, self::ALLOWED_TYPES)) {
            throw new \InvalidArgumentException('지원하지 않는 파일 형식입니다.');
        }

        // MIME 타입 검증
        $mimeType = $file->getMimeType();
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (!in_array($mimeType, $allowedMimes)) {
            throw new \InvalidArgumentException('유효하지 않은 이미지 파일입니다.');
        }

        // 이미지 파일인지 확인
        if (!getimagesize($file->getPathname())) {
            throw new \InvalidArgumentException('손상된 이미지 파일입니다.');
        }
    }

    /**
     * 고유 파일명 생성
     */
    private function generateFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $hash = hash('sha256', $file->getClientOriginalName() . time() . random_bytes(16));
        return substr($hash, 0, 32);
    }

    /**
     * 크기별 파일명 생성
     */
    private function getFilenameWithSize(string $filename, string $size, string $extension): string
    {
        return $filename . '_' . $size . '.' . $extension;
    }

    /**
     * 이미지 통계 정보 조회
     */
    public function getImageStats(): array
    {
        $totalSize = 0;
        $totalCount = 0;
        $formatStats = [
            'webp' => ['count' => 0, 'size' => 0],
            'jpeg' => ['count' => 0, 'size' => 0],
        ];

        // 캐시에서 모든 이미지 메타데이터 조회 (이는 예시이며, 실제로는 DB나 다른 저장소 사용)
        // 실제 구현에서는 더 효율적인 방법 필요

        return [
            'total_count' => $totalCount,
            'total_size' => $totalSize,
            'format_stats' => $formatStats,
            'average_compression' => $totalCount > 0 ? ($formatStats['webp']['size'] / $formatStats['jpeg']['size']) * 100 : 0,
        ];
    }
}
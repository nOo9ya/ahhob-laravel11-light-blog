<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Media;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaModelTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        Storage::fake('public');
    }

    public function test_미디어_파일의_타입을_올바르게_결정할_수_있다(): void
    {
        $imageMedia = Media::factory()->create([
            'file_name' => 'image.jpg',
            'mime_type' => 'image/jpeg',
        ]);

        $documentMedia = Media::factory()->create([
            'file_name' => 'document.pdf',
            'mime_type' => 'application/pdf',
        ]);

        $videoMedia = Media::factory()->create([
            'file_name' => 'video.mp4',
            'mime_type' => 'video/mp4',
        ]);

        $audioMedia = Media::factory()->create([
            'file_name' => 'audio.mp3',
            'mime_type' => 'audio/mpeg',
        ]);

        $this->assertEquals('image', $imageMedia->type);
        $this->assertEquals('document', $documentMedia->type);
        $this->assertEquals('video', $videoMedia->type);
        $this->assertEquals('audio', $audioMedia->type);
    }

    public function test_미디어가_이미지인지_확인할_수_있다(): void
    {
        $imageMedia = Media::factory()->create([
            'mime_type' => 'image/jpeg',
        ]);

        $documentMedia = Media::factory()->create([
            'mime_type' => 'application/pdf',
        ]);

        $this->assertTrue($imageMedia->isImage());
        $this->assertFalse($documentMedia->isImage());
    }

    public function test_미디어가_문서인지_확인할_수_있다(): void
    {
        $documentMedia = Media::factory()->create([
            'mime_type' => 'application/pdf',
        ]);

        $imageMedia = Media::factory()->create([
            'mime_type' => 'image/jpeg',
        ]);

        $this->assertTrue($documentMedia->isDocument());
        $this->assertFalse($imageMedia->isDocument());
    }

    public function test_미디어가_비디오인지_확인할_수_있다(): void
    {
        $videoMedia = Media::factory()->create([
            'mime_type' => 'video/mp4',
        ]);

        $imageMedia = Media::factory()->create([
            'mime_type' => 'image/jpeg',
        ]);

        $this->assertTrue($videoMedia->isVideo());
        $this->assertFalse($imageMedia->isVideo());
    }

    public function test_미디어가_오디오인지_확인할_수_있다(): void
    {
        $audioMedia = Media::factory()->create([
            'mime_type' => 'audio/mpeg',
        ]);

        $imageMedia = Media::factory()->create([
            'mime_type' => 'image/jpeg',
        ]);

        $this->assertTrue($audioMedia->isAudio());
        $this->assertFalse($imageMedia->isAudio());
    }

    public function test_미디어의_전체_URL을_가져올_수_있다(): void
    {
        $media = Media::factory()->create([
            'file_path' => 'uploads/2023/image.jpg',
        ]);

        $url = $media->getUrl();
        
        $this->assertStringContainsString('uploads/2023/image.jpg', $url);
        $this->assertStringContainsString('storage', $url);
    }

    public function test_미디어의_썸네일_URL을_가져올_수_있다(): void
    {
        $imageMedia = Media::factory()->create([
            'file_path' => 'uploads/2023/image.jpg',
            'thumbnail_path' => 'uploads/2023/thumbnails/image.jpg',
        ]);

        $nonImageMedia = Media::factory()->create([
            'file_path' => 'uploads/2023/document.pdf',
            'thumbnail_path' => null,
        ]);

        $thumbnailUrl = $imageMedia->getThumbnailUrl();
        $nonImageThumbnailUrl = $nonImageMedia->getThumbnailUrl();
        
        $this->assertStringContainsString('thumbnails/image.jpg', $thumbnailUrl);
        $this->assertNull($nonImageThumbnailUrl);
    }

    public function test_미디어의_사람이_읽기_쉬운_파일_크기를_가져올_수_있다(): void
    {
        $smallFile = Media::factory()->create(['file_size' => 1024]); // 1KB
        $mediumFile = Media::factory()->create(['file_size' => 1048576]); // 1MB
        $largeFile = Media::factory()->create(['file_size' => 1073741824]); // 1GB

        $this->assertEquals('1.00 KB', $smallFile->getHumanReadableSize());
        $this->assertEquals('1.00 MB', $mediumFile->getHumanReadableSize());
        $this->assertEquals('1.00 GB', $largeFile->getHumanReadableSize());
    }

    public function test_미디어의_파일_확장자를_가져올_수_있다(): void
    {
        $media = Media::factory()->create([
            'file_name' => 'example.jpg',
        ]);

        $this->assertEquals('jpg', $media->getExtension());
    }

    public function test_미디어의_아이콘_클래스를_가져올_수_있다(): void
    {
        $imageMedia = Media::factory()->create(['mime_type' => 'image/jpeg']);
        $documentMedia = Media::factory()->create(['mime_type' => 'application/pdf']);
        $videoMedia = Media::factory()->create(['mime_type' => 'video/mp4']);
        $audioMedia = Media::factory()->create(['mime_type' => 'audio/mpeg']);

        $this->assertEquals('fas fa-image', $imageMedia->getIconClass());
        $this->assertEquals('fas fa-file-pdf', $documentMedia->getIconClass());
        $this->assertEquals('fas fa-video', $videoMedia->getIconClass());
        $this->assertEquals('fas fa-music', $audioMedia->getIconClass());
    }

    public function test_미디어의_업로더_관계가_올바르게_작동한다(): void
    {
        $uploader = User::factory()->create(['name' => 'John Doe']);
        
        $media = Media::factory()->create([
            'uploaded_by' => $uploader->id,
        ]);

        $this->assertEquals('John Doe', $media->uploader->name);
        $this->assertInstanceOf(User::class, $media->uploader);
    }

    public function test_미디어의_포스트_관계가_올바르게_작동한다(): void
    {
        $category = Category::factory()->create();
        $media = Media::factory()->create();
        
        $post1 = Post::factory()->create([
            'category_id' => $category->id,
            'user_id' => $this->user->id,
        ]);
        
        $post2 = Post::factory()->create([
            'category_id' => $category->id,
            'user_id' => $this->user->id,
        ]);

        $media->posts()->attach([
            $post1->id => ['usage_type' => 'featured'],
            $post2->id => ['usage_type' => 'attachment'],
        ]);

        $this->assertCount(2, $media->posts);
        $this->assertEquals('featured', $media->posts->first()->pivot->usage_type);
    }

    public function test_이미지_타입_미디어만_조회하는_스코프가_작동한다(): void
    {
        Media::factory()->count(3)->create(['mime_type' => 'image/jpeg']);
        Media::factory()->count(2)->create(['mime_type' => 'application/pdf']);

        $images = Media::images()->get();
        
        $this->assertCount(3, $images);
    }

    public function test_문서_타입_미디어만_조회하는_스코프가_작동한다(): void
    {
        Media::factory()->count(2)->create(['mime_type' => 'application/pdf']);
        Media::factory()->count(3)->create(['mime_type' => 'image/jpeg']);

        $documents = Media::documents()->get();
        
        $this->assertCount(2, $documents);
    }

    public function test_최근_업로드된_미디어_조회_스코프가_작동한다(): void
    {
        Media::factory()->create(['created_at' => now()->subDays(3)]);
        Media::factory()->create(['created_at' => now()->subDay()]);
        Media::factory()->create(['created_at' => now()]);

        $recentMedia = Media::recent(2)->get();
        
        $this->assertCount(2, $recentMedia);
        $this->assertTrue($recentMedia->first()->created_at->isAfter($recentMedia->last()->created_at));
    }

    public function test_특정_사용자가_업로드한_미디어만_조회하는_스코프가_작동한다(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        Media::factory()->count(3)->create(['uploaded_by' => $user1->id]);
        Media::factory()->count(2)->create(['uploaded_by' => $user2->id]);

        $user1Media = Media::uploadedBy($user1->id)->get();
        
        $this->assertCount(3, $user1Media);
    }

    public function test_미디어_파일이_존재하는지_확인할_수_있다(): void
    {
        $existingFile = UploadedFile::fake()->image('test.jpg');
        $filePath = $existingFile->store('uploads', 'public');
        
        $existingMedia = Media::factory()->create([
            'file_path' => $filePath,
        ]);

        $nonExistingMedia = Media::factory()->create([
            'file_path' => 'non-existing/file.jpg',
        ]);

        $this->assertTrue($existingMedia->fileExists());
        $this->assertFalse($nonExistingMedia->fileExists());
    }

    public function test_미디어의_이미지_치수를_가져올_수_있다(): void
    {
        $imageMedia = Media::factory()->create([
            'mime_type' => 'image/jpeg',
            'width' => 1920,
            'height' => 1080,
        ]);

        $nonImageMedia = Media::factory()->create([
            'mime_type' => 'application/pdf',
            'width' => null,
            'height' => null,
        ]);

        $this->assertEquals('1920x1080', $imageMedia->getDimensions());
        $this->assertNull($nonImageMedia->getDimensions());
    }

    public function test_미디어의_가로세로_비율을_계산할_수_있다(): void
    {
        $squareImage = Media::factory()->create([
            'width' => 1000,
            'height' => 1000,
        ]);

        $wideImage = Media::factory()->create([
            'width' => 1920,
            'height' => 1080,
        ]);

        $tallImage = Media::factory()->create([
            'width' => 1080,
            'height' => 1920,
        ]);

        $this->assertEquals(1.0, $squareImage->getAspectRatio());
        $this->assertEqualsWithDelta(1.778, $wideImage->getAspectRatio(), 0.01);
        $this->assertEqualsWithDelta(0.563, $tallImage->getAspectRatio(), 0.01);
    }

    public function test_미디어가_가로_이미지인지_확인할_수_있다(): void
    {
        $landscapeImage = Media::factory()->create([
            'width' => 1920,
            'height' => 1080,
        ]);

        $portraitImage = Media::factory()->create([
            'width' => 1080,
            'height' => 1920,
        ]);

        $this->assertTrue($landscapeImage->isLandscape());
        $this->assertFalse($portraitImage->isLandscape());
    }

    public function test_미디어가_세로_이미지인지_확인할_수_있다(): void
    {
        $portraitImage = Media::factory()->create([
            'width' => 1080,
            'height' => 1920,
        ]);

        $landscapeImage = Media::factory()->create([
            'width' => 1920,
            'height' => 1080,
        ]);

        $this->assertTrue($portraitImage->isPortrait());
        $this->assertFalse($landscapeImage->isPortrait());
    }

    public function test_미디어를_안전하게_삭제할_수_있다(): void
    {
        $file = UploadedFile::fake()->image('test.jpg');
        $filePath = $file->store('uploads', 'public');
        
        $media = Media::factory()->create([
            'file_path' => $filePath,
        ]);

        // 파일이 존재하는지 확인
        $this->assertTrue(Storage::disk('public')->exists($filePath));

        $result = $media->safeDelete();
        
        $this->assertTrue($result);
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        $this->assertFalse(Storage::disk('public')->exists($filePath));
    }

    public function test_미디어의_메타데이터를_업데이트할_수_있다(): void
    {
        $media = Media::factory()->create([
            'metadata' => ['original_name' => 'old_name.jpg'],
        ]);

        $newMetadata = [
            'alt_text' => 'New alt text',
            'caption' => 'New caption',
            'title' => 'New title',
        ];

        $media->updateMetadata($newMetadata);
        
        $this->assertEquals('New alt text', $media->fresh()->metadata['alt_text']);
        $this->assertEquals('New caption', $media->fresh()->metadata['caption']);
        $this->assertEquals('New title', $media->fresh()->metadata['title']);
        $this->assertEquals('old_name.jpg', $media->fresh()->metadata['original_name']); // 기존 메타데이터는 유지
    }

    public function test_미디어의_특정_메타데이터를_가져올_수_있다(): void
    {
        $media = Media::factory()->create([
            'metadata' => [
                'alt_text' => 'Sample alt text',
                'caption' => 'Sample caption',
            ],
        ]);

        $this->assertEquals('Sample alt text', $media->getMetadata('alt_text'));
        $this->assertEquals('Sample caption', $media->getMetadata('caption'));
        $this->assertNull($media->getMetadata('non_existent'));
        $this->assertEquals('default', $media->getMetadata('non_existent', 'default'));
    }
}

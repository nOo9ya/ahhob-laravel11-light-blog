<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Ahhob\Media;
use Spatie\Permission\Models\Role;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // 관리자 역할 생성
        Role::create(['name' => 'admin']);
        
        // 테스트용 관리자 사용자 생성
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        // 테스트용 스토리지 가상 파일시스템 설정
        Storage::fake('public');
    }

    /** @test */
    public function 관리자는_미디어_목록을_볼_수_있다()
    {
        // Given: 미디어 파일들이 존재
        Media::factory()->count(5)->create(['user_id' => $this->admin->id]);

        // When: 관리자가 미디어 목록에 접근
        $response = $this->actingAs($this->admin)->get('/admin/media');

        // Then: 성공적으로 응답
        $response->assertStatus(200);
        $response->assertViewIs('admin.media.index');
        $response->assertViewHas('media');
    }

    /** @test */
    public function 관리자는_이미지_파일을_업로드할_수_있다()
    {
        // Given: 이미지 파일 준비
        $file = UploadedFile::fake()->image('test-image.jpg', 800, 600);

        // When: 관리자가 파일 업로드
        $response = $this->actingAs($this->admin)
                         ->post('/admin/media/upload', [
                             'file' => $file,
                             'title' => '테스트 이미지',
                             'alt_text' => '테스트 이미지 대체 텍스트',
                         ]);

        // Then: 파일이 업로드되고 데이터베이스에 기록됨
        $response->assertStatus(200);
        $this->assertDatabaseHas('media', [
            'original_filename' => 'test-image.jpg',
            'type' => 'image',
            'title' => '테스트 이미지',
            'user_id' => $this->admin->id,
        ]);

        // 실제 파일이 저장되었는지 확인
        $media = Media::where('original_filename', 'test-image.jpg')->first();
        Storage::disk('public')->assertExists($media->file_path);
    }

    /** @test */
    public function 관리자는_문서_파일을_업로드할_수_있다()
    {
        // Given: PDF 파일 준비
        $file = UploadedFile::fake()->create('document.pdf', 1024, 'application/pdf');

        // When: 관리자가 파일 업로드
        $response = $this->actingAs($this->admin)
                         ->post('/admin/media/upload', [
                             'file' => $file,
                             'title' => '테스트 문서',
                         ]);

        // Then: 파일이 업로드됨
        $response->assertStatus(200);
        $this->assertDatabaseHas('media', [
            'original_filename' => 'document.pdf',
            'type' => 'document',
            'mime_type' => 'application/pdf',
        ]);
    }

    /** @test */
    public function 이미지_업로드시_썸네일이_자동_생성된다()
    {
        // Given: 이미지 파일 준비
        $file = UploadedFile::fake()->image('photo.jpg', 1200, 800);

        // When: 이미지 업로드
        $response = $this->actingAs($this->admin)
                         ->post('/admin/media/upload', [
                             'file' => $file,
                         ]);

        // Then: 썸네일이 생성됨
        $response->assertStatus(200);
        $media = Media::where('original_filename', 'photo.jpg')->first();
        $this->assertNotNull($media->thumbnail_path);
        Storage::disk('public')->assertExists($media->thumbnail_path);
    }

    /** @test */
    public function 관리자는_미디어_정보를_수정할_수_있다()
    {
        // Given: 미디어 파일이 존재
        $media = Media::factory()->create(['user_id' => $this->admin->id]);

        // When: 관리자가 미디어 정보 수정
        $updateData = [
            'title' => '수정된 제목',
            'alt_text' => '수정된 대체 텍스트',
            'caption' => '수정된 캡션',
            'description' => '수정된 설명',
        ];

        $response = $this->actingAs($this->admin)
                         ->put("/admin/media/{$media->id}", $updateData);

        // Then: 미디어 정보가 수정됨
        $response->assertRedirect();
        $this->assertDatabaseHas('media', [
            'id' => $media->id,
            'title' => '수정된 제목',
            'alt_text' => '수정된 대체 텍스트',
        ]);
    }

    /** @test */
    public function 관리자는_미디어_파일을_삭제할_수_있다()
    {
        // Given: 미디어 파일이 존재
        $media = Media::factory()->image()->create(['user_id' => $this->admin->id]);
        
        // 실제 파일과 썸네일 생성
        Storage::disk('public')->put($media->file_path, 'fake image content');
        Storage::disk('public')->put($media->thumbnail_path, 'fake thumbnail content');

        // When: 관리자가 미디어 삭제
        $response = $this->actingAs($this->admin)
                         ->delete("/admin/media/{$media->id}");

        // Then: 미디어가 삭제되고 실제 파일도 삭제됨
        $response->assertRedirect();
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        Storage::disk('public')->assertMissing($media->file_path);
        Storage::disk('public')->assertMissing($media->thumbnail_path);
    }

    /** @test */
    public function 파일_타입별로_필터링할_수_있다()
    {
        // Given: 다양한 타입의 미디어가 존재
        Media::factory()->image()->count(3)->create(['user_id' => $this->admin->id]);
        Media::factory()->document()->count(2)->create(['user_id' => $this->admin->id]);

        // When: 이미지만 필터링
        $response = $this->actingAs($this->admin)
                         ->get('/admin/media?type=image');

        // Then: 이미지만 표시됨
        $response->assertStatus(200);
        $response->assertViewHas('media');
    }

    /** @test */
    public function 파일명으로_검색할_수_있다()
    {
        // Given: 다양한 파일명의 미디어가 존재
        Media::factory()->create([
            'original_filename' => 'important-document.pdf',
            'user_id' => $this->admin->id
        ]);
        Media::factory()->create([
            'original_filename' => 'random-photo.jpg',
            'user_id' => $this->admin->id
        ]);

        // When: 'important'로 검색
        $response = $this->actingAs($this->admin)
                         ->get('/admin/media?search=important');

        // Then: 해당 파일만 표시됨
        $response->assertStatus(200);
        $response->assertSee('important-document.pdf');
        $response->assertDontSee('random-photo.jpg');
    }

    /** @test */
    public function 허용되지_않은_파일_타입은_업로드할_수_없다()
    {
        // Given: 허용되지 않은 파일 타입 (예: .exe)
        $file = UploadedFile::fake()->create('malicious.exe', 1024);

        // When: 파일 업로드 시도
        $response = $this->actingAs($this->admin)
                         ->post('/admin/media/upload', [
                             'file' => $file,
                         ]);

        // Then: 업로드 실패
        $response->assertSessionHasErrors('file');
    }

    /** @test */
    public function 파일_크기_제한이_적용된다()
    {
        // Given: 크기 제한을 초과하는 파일 (11MB)
        $file = UploadedFile::fake()->create('large-file.jpg', 11264); // 11MB

        // When: 파일 업로드 시도
        $response = $this->actingAs($this->admin)
                         ->post('/admin/media/upload', [
                             'file' => $file,
                         ]);

        // Then: 업로드 실패
        $response->assertSessionHasErrors('file');
    }

    /** @test */
    public function 다중_파일_업로드가_가능하다()
    {
        // Given: 여러 이미지 파일 준비
        $files = [
            UploadedFile::fake()->image('image1.jpg'),
            UploadedFile::fake()->image('image2.jpg'),
            UploadedFile::fake()->image('image3.jpg'),
        ];

        // When: 다중 파일 업로드
        $response = $this->actingAs($this->admin)
                         ->post('/admin/media/upload-multiple', [
                             'files' => $files,
                         ]);

        // Then: 모든 파일이 업로드됨
        $response->assertStatus(200);
        $this->assertDatabaseHas('media', ['original_filename' => 'image1.jpg']);
        $this->assertDatabaseHas('media', ['original_filename' => 'image2.jpg']);
        $this->assertDatabaseHas('media', ['original_filename' => 'image3.jpg']);
    }

    /** @test */
    public function 미디어_URL을_복사할_수_있다()
    {
        // Given: 미디어 파일이 존재
        $media = Media::factory()->create(['user_id' => $this->admin->id]);

        // When: 미디어 URL 요청
        $response = $this->actingAs($this->admin)
                         ->get("/admin/media/{$media->id}/url");

        // Then: URL이 반환됨
        $response->assertStatus(200);
        $response->assertJson([
            'url' => $media->getFullUrl(),
        ]);
    }

    /** @test */
    public function 비인증_사용자는_미디어_관리에_접근할_수_없다()
    {
        // When: 비인증 사용자가 미디어 관리 페이지에 접근
        $response = $this->get('/admin/media');

        // Then: 로그인 페이지로 리다이렉트
        $response->assertRedirect('/admin/login');
    }

    /** @test */
    public function 이미지_메타데이터가_자동_추출된다()
    {
        // Given: 이미지 파일 준비
        $file = UploadedFile::fake()->image('photo.jpg', 1920, 1080);

        // When: 이미지 업로드
        $response = $this->actingAs($this->admin)
                         ->post('/admin/media/upload', [
                             'file' => $file,
                         ]);

        // Then: 이미지 크기 정보가 저장됨
        $response->assertStatus(200);
        $media = Media::where('original_filename', 'photo.jpg')->first();
        $this->assertEquals(1920, $media->width);
        $this->assertEquals(1080, $media->height);
    }
}

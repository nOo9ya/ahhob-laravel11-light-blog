<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 기본 관리자 계정 및 권한 설정
        $this->call([
            AdminUserSeeder::class,
            CategorySeeder::class,
            ThemeSeeder::class,
            BlogSettingSeeder::class,
            PageSeeder::class, // 정적 페이지 시더 추가
            TestDataSeeder::class, // 테스트 데이터는 마지막에
        ]);

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}

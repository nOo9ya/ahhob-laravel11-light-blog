<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;

/**
 * 관리자 사용자 시더
 *
 * 기본 관리자와 편집자 계정을 생성하고,
 * Spatie Permission 패키지를 통해 역할을 할당합니다.
 */
class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 데이터베이스 시드 실행
     */
    public function run(): void
    {
        // 권한 시스템에 role이 없으면 생성
        $adminRole = Role::firstOrCreate(["name" => "admin"]);
        $editorRole = Role::firstOrCreate(["name" => "editor"]);

        // 기본 관리자 계정 생성
        $admin = User::firstOrCreate([
            "email" => "admin@example.com"
        ], [
            "name" => "Admin User",
            "password" => Hash::make("password"),
            "role" => "admin",
            "email_verified_at" => now(),
        ]);
        
        // 관리자 role 할당
        if (!$admin->hasRole("admin")) {
            $admin->assignRole("admin");
        }

        // 테스트용 편집자 계정 생성
        $editor = User::firstOrCreate([
            "email" => "editor@example.com"
        ], [
            "name" => "Editor User",
            "password" => Hash::make("password"),
            "role" => "editor",
            "email_verified_at" => now(),
        ]);
        
        // 편집자 role 할당
        if (!$editor->hasRole("editor")) {
            $editor->assignRole("editor");
        }

        $this->command->info("Admin user created: admin@example.com / password");
        $this->command->info("Editor user created: editor@example.com / password");
    }
}

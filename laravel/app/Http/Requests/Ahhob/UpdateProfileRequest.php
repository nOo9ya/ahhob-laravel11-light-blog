<?php

namespace App\Http\Requests\Ahhob;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * 프로필 수정 요청 검증 클래스
 *
 * 관리자의 프로필 정보(이름, 이메일, bio, 아바타) 수정 시
 * 유효성 검사와 권한 검사를 담당합니다.
 * 표준 Form Request 패턴을 적용했습니다.
 *
 * @package App\Http\Requests\Ahhob
 */
class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 사용자가 이 요청을 할 권한이 있는지 확인
     *
     * 현재 인증된 사용자만 자신의 프로필을 수정할 수 있습니다.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // 인증된 사용자만 프로필 수정 가능
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     * 요청에 적용할 유효성 검사 규칙 정의
     *
     * 다양한 검증 규칙을 적용합니다.
     * - 이름: 필수, 문자열, 최대 255자
     * - 이메일: 필수, 이메일 형식, 고유값 (현재 사용자 제외)
     * - bio: 선택사항, 문자열, 최대 1000자
     * - 아바타: 선택사항, 이미지 파일, 최대 2MB, JPG/PNG/WebP
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 이름 검증 규칙
            'name' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],

            // 이메일 검증 규칙 (현재 사용자 제외하고 고유성 검사)
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                Rule::unique('users')->ignore($this->user()->id),
            ],

            // 자기소개 검증 규칙 (선택사항)
            'bio' => [
                'nullable',
                'string',
                'max:1000',
            ],

            // 아바타 이미지 검증 규칙 (선택사항)
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:2048', // 2MB
                'dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000',
            ],
        ];
    }

    /**
     * 검증 실패 시 사용자 친화적인 에러 메시지 정의
     *
     * 한글로 작성된 명확하고 구체적인 에러 메시지를 제공합니다.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // 이름 관련 메시지
            'name.required' => '이름을 입력해주세요.',
            'name.string' => '이름은 문자열이어야 합니다.',
            'name.max' => '이름은 255자를 초과할 수 없습니다.',
            'name.min' => '이름은 최소 2자 이상이어야 합니다.',

            // 이메일 관련 메시지
            'email.required' => '이메일을 입력해주세요.',
            'email.string' => '이메일은 문자열이어야 합니다.',
            'email.email' => '올바른 이메일 형식을 입력해주세요.',
            'email.max' => '이메일은 255자를 초과할 수 없습니다.',
            'email.unique' => '이미 사용 중인 이메일입니다.',

            // 자기소개 관련 메시지
            'bio.string' => '자기소개는 문자열이어야 합니다.',
            'bio.max' => '자기소개는 1000자를 초과할 수 없습니다.',

            // 아바타 관련 메시지
            'avatar.image' => '아바타는 이미지 파일이어야 합니다.',
            'avatar.mimes' => '아바타는 JPEG, JPG, PNG, WebP 형식만 지원됩니다.',
            'avatar.max' => '아바타 파일 크기는 2MB를 초과할 수 없습니다.',
            'avatar.dimensions' => '아바타 이미지는 최소 100x100, 최대 2000x2000 픽셀이어야 합니다.',
        ];
    }

    /**
     * 검증 속성의 사용자 친화적인 이름 정의
     *
     * 에러 메시지에서 :attribute 플레이스홀더에 사용될 한글 이름을 정의합니다.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => '이름',
            'email' => '이메일',
            'bio' => '자기소개',
            'avatar' => '아바타',
        ];
    }

    /**
     * 검증 후 추가 처리가 필요한 경우 사용
     *
     * Laravel 11 권장 패턴으로 추가적인 비즈니스 로직 검증을 수행합니다.
     *
     * @return array
     */
    public function after(): array
    {
        return [
            function ($validator) {
                // 이메일이 변경되었는지 확인
                if ($this->email !== $this->user()->email) {
                    // 이메일 변경 시 추가 검증 로직이 필요하면 여기에 추가
                    // 예: 이메일 인증 토큰 생성, 보안 로그 기록 등
                }

                // 아바타 파일 업로드 시 추가 검증
                if ($this->hasFile('avatar')) {
                    $file = $this->file('avatar');

                    // 파일이 실제로 이미지인지 추가 검증
                    if (!getimagesize($file->getPathname())) {
                        $validator->errors()->add(
                            'avatar',
                            '업로드된 파일이 유효한 이미지가 아닙니다.'
                        );
                    }
                }
            }
        ];
    }
}
<?php

namespace App\Http\Requests\Ahhob;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * 패스워드 변경 요청 검증 클래스
 *
 * 관리자의 패스워드 변경 시 현재 패스워드 확인 및 새 패스워드 유효성 검사를 담당합니다.
 * Laravel 11의 Password 규칙을 활용하여 강력한 패스워드 정책을 적용합니다.
 *
 * @package App\Http\Requests\Ahhob
 */
class ChangePasswordRequest extends FormRequest
{
    /**
     * 사용자가 이 요청을 할 권한이 있는지 확인
     *
     * 인증된 사용자만 패스워드를 변경할 수 있습니다.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // 인증된 사용자만 패스워드 변경 가능
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     * 요청에 적용할 유효성 검사 규칙 정의
     *
     * 강력한 패스워드 정책을 적용합니다:
     * - 현재 패스워드: 필수, 현재 사용자의 패스워드와 일치
     * - 새 패스워드: 필수, 최소 8자, 대소문자/숫자/특수문자 포함, 유출된 패스워드 금지
     * - 패스워드 확인: 필수, 새 패스워드와 일치
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 현재 패스워드 검증 규칙
            'current_password' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // 현재 패스워드가 일치하는지 확인
                    if (!Hash::check($value, $this->user()->password)) {
                        $fail('현재 패스워드가 올바르지 않습니다.');
                    }
                },
            ],

            // 새 패스워드 검증 규칙 (Laravel 11 Password 규칙 활용)
            'new_password' => [
                'required',
                'string',
                'confirmed', // new_password_confirmation과 일치해야 함
                Password::min(8) // 최소 8자
                    ->letters() // 문자 포함
                    ->mixedCase() // 대소문자 포함
                    ->numbers() // 숫자 포함
                    ->symbols() // 특수문자 포함
                    ->uncompromised(), // 유출된 패스워드 금지
            ],

            // 새 패스워드 확인 검증 규칙
            'new_password_confirmation' => [
                'required',
                'string',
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
            // 현재 패스워드 관련 메시지
            'current_password.required' => '현재 패스워드를 입력해주세요.',
            'current_password.string' => '현재 패스워드는 문자열이어야 합니다.',

            // 새 패스워드 관련 메시지
            'new_password.required' => '새 패스워드를 입력해주세요.',
            'new_password.string' => '새 패스워드는 문자열이어야 합니다.',
            'new_password.confirmed' => '새 패스워드 확인이 일치하지 않습니다.',
            'new_password.min' => '새 패스워드는 최소 :min자 이상이어야 합니다.',

            // 새 패스워드 확인 관련 메시지
            'new_password_confirmation.required' => '새 패스워드 확인을 입력해주세요.',
            'new_password_confirmation.string' => '새 패스워드 확인은 문자열이어야 합니다.',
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
            'current_password' => '현재 패스워드',
            'new_password' => '새 패스워드',
            'new_password_confirmation' => '새 패스워드 확인',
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
                // 새 패스워드가 현재 패스워드와 같은지 확인
                if ($this->filled('current_password') && $this->filled('new_password')) {
                    if (Hash::check($this->new_password, $this->user()->password)) {
                        $validator->errors()->add(
                            'new_password',
                            '새 패스워드는 현재 패스워드와 달라야 합니다.'
                        );
                    }
                }

                // 소셜 로그인 사용자의 경우 패스워드가 없을 수 있으므로 추가 검증
                if ($this->user()->isSocialUser() && empty($this->user()->password)) {
                    $validator->errors()->add(
                        'current_password',
                        '소셜 로그인 사용자는 먼저 패스워드를 설정해주세요.'
                    );
                }
            }
        ];
    }
}
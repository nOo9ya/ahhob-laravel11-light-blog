<?php

namespace App\Http\Requests\Ahhob;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

/**
 * 이메일 변경 인증 요청 검증 클래스
 *
 * 관리자의 이메일 변경 시 인증 토큰 검증과 새 이메일 확인을 담당합니다.
 * 보안을 위해 현재 패스워드 확인도 포함합니다.
 *
 * @package App\Http\Requests\Ahhob
 */
class VerifyEmailChangeRequest extends FormRequest
{
    /**
     * 사용자가 이 요청을 할 권한이 있는지 확인
     *
     * 인증된 사용자만 이메일 변경 인증을 할 수 있습니다.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // 인증된 사용자만 이메일 변경 인증 가능
        return $this->user() !== null;
    }

    /**
     * 요청에 적용할 유효성 검사 규칙 정의
     *
     * Laravel 11 모범 사례에 따라 이메일 변경 인증에 필요한 규칙을 적용합니다.
     * - 인증 토큰: 필수, 문자열, 정확한 길이
     * - 새 이메일: 필수, 이메일 형식, 고유값
     * - 현재 패스워드: 필수, 보안 확인용
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 인증 토큰 검증 규칙
            'token' => [
                'required',
                'string',
                'size:60', // Laravel의 기본 토큰 길이
            ],

            // 새 이메일 검증 규칙
            'new_email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                'unique:users,email', // 완전히 고유해야 함
            ],

            // 현재 패스워드 검증 규칙 (보안 강화)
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
            // 인증 토큰 관련 메시지
            'token.required' => '인증 토큰을 입력해주세요.',
            'token.string' => '인증 토큰은 문자열이어야 합니다.',
            'token.size' => '유효하지 않은 인증 토큰입니다.',

            // 새 이메일 관련 메시지
            'new_email.required' => '새 이메일을 입력해주세요.',
            'new_email.string' => '새 이메일은 문자열이어야 합니다.',
            'new_email.email' => '올바른 이메일 형식을 입력해주세요.',
            'new_email.max' => '이메일은 255자를 초과할 수 없습니다.',
            'new_email.unique' => '이미 사용 중인 이메일입니다.',

            // 현재 패스워드 관련 메시지
            'current_password.required' => '현재 패스워드를 입력해주세요.',
            'current_password.string' => '현재 패스워드는 문자열이어야 합니다.',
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
            'token' => '인증 토큰',
            'new_email' => '새 이메일',
            'current_password' => '현재 패스워드',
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
                // 새 이메일이 현재 이메일과 같은지 확인
                if ($this->filled('new_email') && $this->new_email === $this->user()->email) {
                    $validator->errors()->add(
                        'new_email',
                        '새 이메일은 현재 이메일과 달라야 합니다.'
                    );
                }

                // 소셜 로그인 사용자의 경우 패스워드가 없을 수 있으므로 추가 검증
                if ($this->user()->isSocialUser() && empty($this->user()->password)) {
                    $validator->errors()->add(
                        'current_password',
                        '소셜 로그인 사용자는 먼저 패스워드를 설정해주세요.'
                    );
                }

                // 토큰 형식 추가 검증 (영숫자만 허용)
                if ($this->filled('token') && !preg_match('/^[a-zA-Z0-9]+$/', $this->token)) {
                    $validator->errors()->add(
                        'token',
                        '유효하지 않은 인증 토큰 형식입니다.'
                    );
                }
            }
        ];
    }
}
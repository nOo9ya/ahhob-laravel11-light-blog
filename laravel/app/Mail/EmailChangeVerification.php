<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

/**
 * 이메일 변경 인증 메일 클래스
 *
 * 관리자가 이메일을 변경할 때 새 이메일 주소로 발송되는 인증 메일을 처리합니다.
 * Laravel 11의 새로운 Mailable 구조를 적용했습니다.
 *
 * @package App\Mail
 */
class EmailChangeVerification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * 사용자 정보
     *
     * @var User
     */
    public User $user;

    /**
     * 새 이메일 주소
     *
     * @var string
     */
    public string $newEmail;

    /**
     * 인증 토큰
     *
     * @var string
     */
    public string $token;

    /**
     * 인증 URL
     *
     * @var string
     */
    public string $verificationUrl;

    /**
     * 생성자
     *
     * @param User $user 사용자 정보
     * @param string $newEmail 새 이메일 주소
     * @param string $token 인증 토큰
     */
    public function __construct(User $user, string $newEmail, string $token)
    {
        $this->user = $user;
        $this->newEmail = $newEmail;
        $this->token = $token;
        $this->verificationUrl = route('admin.profile.verify-email', ['token' => $token]);
    }

    /**
     * 메일 제목과 수신자 정보를 정의합니다.
     *
     * @return Envelope
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[' . config('app.name') . '] 이메일 변경 인증',
            to: [$this->newEmail],
        );
    }

    /**
     * 메일 내용을 정의합니다.
     *
     * @return Content
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.email-change-verification',
            with: [
                'userName' => $this->user->name,
                'currentEmail' => $this->user->email,
                'newEmail' => $this->newEmail,
                'verificationUrl' => $this->verificationUrl,
                'token' => $this->token,
                'expiresAt' => now()->addHour()->format('Y-m-d H:i:s'),
            ],
        );
    }

    /**
     * 메일 첨부파일을 정의합니다.
     *
     * @return array
     */
    public function attachments(): array
    {
        return [];
    }
}
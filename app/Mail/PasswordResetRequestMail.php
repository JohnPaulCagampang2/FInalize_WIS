<?php
// ========================================
// FILE 1: app/Mail/PasswordResetRequestMail.php
// ========================================

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $resetCode;

    public function __construct(User $user, $resetCode)
    {
        $this->user = $user;
        $this->resetCode = $resetCode;
    }

    public function build()
    {
        return $this->subject('Password Reset Request - Dog Vaccination System')
                    ->view('emails.password-reset-request');
    }
}
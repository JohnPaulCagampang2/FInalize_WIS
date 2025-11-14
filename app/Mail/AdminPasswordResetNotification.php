<?php
// ========================================
// FILE 2: app/Mail/AdminPasswordResetNotification.php
// ========================================

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminPasswordResetNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $resetCode;
    public $resetRequest;

    public function __construct(User $user, $resetCode, $resetRequest)
    {
        $this->user = $user;
        $this->resetCode = $resetCode;
        $this->resetRequest = $resetRequest;
    }

    public function build()
    {
        return $this->subject('Password Reset Request - ' . $this->user->username)
                    ->view('emails.admin-password-reset-notification');
    }
}
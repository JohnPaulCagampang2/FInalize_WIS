<?php
// ========================================
// FILE 4: app/Mail/PasswordResetRejected.php
// ========================================

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetRejected extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function build()
    {
        return $this->subject('Password Reset Request Rejected')
                    ->view('emails.password-reset-rejected');
    }
}
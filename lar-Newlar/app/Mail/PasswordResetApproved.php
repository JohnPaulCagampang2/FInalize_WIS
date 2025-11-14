<?php
// ========================================
// FILE 3: app/Mail/PasswordResetApproved.php
// ========================================

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetApproved extends Mailable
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
        return $this->subject('Password Reset Approved - Dog Vaccination System')
                    ->view('emails.password-reset-approved');
    }
}

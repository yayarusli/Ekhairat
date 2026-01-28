<?php

namespace App\Mail;

use App\Models\AjkRegister;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AjkApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $app;

    public function __construct(AjkRegister $app)
    {
        $this->app = $app;
    }

    public function build()
    {
        return $this->subject('Pendaftaran sistem E-Khairat Anda Telah Diluluskan')
                    ->view('emails.ajk_approved');
    }
}

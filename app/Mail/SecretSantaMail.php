<?php

namespace App\Mail;

use App\Models\SecretSanta2026;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SecretSantaMail extends Mailable
{
    use Queueable, SerializesModels;

    public SecretSanta2026 $santa;

    public SecretSanta2026 $match;

    /**
     * Create a new message instance.
     */
    public function __construct(SecretSanta2026 $santa, SecretSanta2026 $match)
    {
        $this->santa = $santa;
        $this->match = $match;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("Secret Santa - You've been matched!")
            ->markdown('mail.secretsanta');
    }
}

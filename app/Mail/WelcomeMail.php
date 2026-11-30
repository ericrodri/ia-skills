<?php

namespace App\Mail;

use App\Support\ProfessionPack;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Bienvenida al crear la cuenta, con el pack de regalo (App\Support\WelcomePack).
 * Si no se sabe qué miraba, se le manda a «Guardadas» a elegir profesión.
 */
class WelcomeMail extends Mailable
{
    use Queueable;

    /** @param  array{name: string, title: string, url: string}|null  $pack */
    public function __construct(public ?array $pack) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->pack
            ? "Tu regalo: {$this->pack['title']}"
            : 'Tu cuenta de ia-skills y un pack de regalo');
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.welcome',
            with: [
                'packUrl' => $this->pack['url'] ?? null,
                'packTitle' => $this->pack['title'] ?? null,
                'chooseUrl' => route('skills.saved'),
                'mcpUrl' => url('/guias/conectar-ia-skills-a-claude'),
                'days' => ProfessionPack::LINK_DAYS,
            ],
        );
    }
}

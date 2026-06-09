<?php

namespace App\Mail;

use App\Models\Comanda;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ComandaPlasata extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Comanda $comanda) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmare comandă #' . $this->comanda->id . ' — Infinity Doors',
            replyTo: [config('site.email')],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.comanda-plasata',
            with: ['comanda' => $this->comanda->load('produse')],
        );
    }
}

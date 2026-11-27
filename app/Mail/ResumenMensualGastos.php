<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class ResumenMensualGastos extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public Collection $gastos,
        public float $total,
        public string $mesNombre
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Resumen de Gastos - {$this->mesNombre}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.resumen-mensual',
        );
    }
}
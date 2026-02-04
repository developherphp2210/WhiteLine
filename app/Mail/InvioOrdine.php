<?php

namespace App\Mail;

use App\Models\Cordini;
use App\Models\Impostazioni;
use App\Models\Tordini;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvioOrdine extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $ordine = [];
    public function __construct($dati)
    {
        $this->ordine = $dati;
        // $this->ordine['imp'] = Impostazioni::GetImp(1);
        
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invio Ordine',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'email.invioordine',
            with: [
                'testata' => $this->ordine['testata'],
                'corpo' => $this->ordine['corpo'],
                'imp' =>  $this->ordine['imp'],
                'logo' => $this->ordine['logo']               
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

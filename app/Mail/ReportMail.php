<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class ReportMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $data;
    public $pdfPath;
    public $type;

    public function __construct($data, $pdfPath, $type)
    {
        $this->data = $data;
        $this->pdfPath = $pdfPath;
        $this->type = $type;
    }

    public function envelope(): Envelope
    {
        $subject = $this->type == 'sales' ? 'Sales Report' : 'Inventory Report';
        return new Envelope(
            subject: $subject . ' - ' . now()->format('F d, Y'),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.reports.mail',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->pdfPath)
                ->as(basename($this->pdfPath))
                ->withMime('application/pdf'),
        ];
    }
}
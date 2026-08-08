<?php

namespace App\Mail;

use App\Models\Calculation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CalculationReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Calculation $calculation)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your SolarMap ROI Report',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.calculation_report',
            with: ['calculation' => $this->calculation],
        );
    }
}

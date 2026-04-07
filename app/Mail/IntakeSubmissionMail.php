<?php

namespace App\Mail;

use App\Models\IntakeSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class IntakeSubmissionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public IntakeSubmission $submission,
        public ?string $extraMessage = null,
    ) {}

    public function envelope(): Envelope
    {
        $projectName = $this->submission->getProjectName();
        $subject = "Solicitud #{$this->submission->id}";

        if ($projectName) {
            $subject .= " — {$projectName}";
        }

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        $formData = $this->submission->form_data ?? [];

        return new Content(
            view: 'emails.intake-submission',
            with: [
                'submission' => $this->submission,
                'formData' => $formData,
                'clientName' => $this->submission->user?->name ?? 'N/A',
                'clientEmail' => $this->submission->user?->email ?? 'N/A',
                'extraMessage' => $this->extraMessage,
            ],
        );
    }
}

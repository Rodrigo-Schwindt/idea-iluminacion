<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewsletterMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectText;
    public $bodyText;
    public $fileAttachments;
    public $fromEmail;

    public function __construct($subjectText, $bodyText, $fileAttachments = [], $fromEmail = null)
    {
        $this->subjectText = $subjectText;
        $this->bodyText = $bodyText;
        $this->fileAttachments = $fileAttachments;
        $this->fromEmail = $fromEmail;
    }

    public function build()
    {
        $email = $this->subject($this->subjectText)
                    ->view('emails.newsletter')
                    ->with([
                        'bodyText' => $this->bodyText,
                    ]);

        if ($this->fromEmail) {
            $email->from($this->fromEmail, 'Idea Iluminación');
        }

        foreach ($this->fileAttachments as $attachment) {
            $email->attach($attachment['path'], [
                'as' => $attachment['name'],
                'mime' => $attachment['mime'],
            ]);
        }

        return $email;
    }
}

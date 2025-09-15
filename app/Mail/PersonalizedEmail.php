<?php

// app/Mail/PersonalizedEmail.php
namespace App\Mail;

use App\Models\Template;
use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PersonalizedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $template;
    public $contact;

    public function __construct(Template $template, Contact $contact)
    {
        $this->template = $template;
        $this->contact = $contact;
    }

    public function build()
    {
        $subject = $this->personalizeContent($this->template->subject);
        $contentText = $this->personalizeContent($this->template->content_text);
        $contentHtml = $this->template->content_html
            ? $this->personalizeContent($this->template->content_html)
            : null;

        $email = $this->subject($subject)
            ->text('emails.plain', ['content' => $contentText]); // Always include text version

        if ($contentHtml) {
            $email->view('emails.html', ['content' => $contentHtml]); // Optional HTML version
        }

        return $email;
    }

    public function personalizeContent($content)
    {
        // First create base replacements
        $replacements = [
            '{{first_name}}' => $this->contact->first_name,
            '{{last_name}}' => $this->contact->last_name,
            '{{greeting}}' => $this->contact->greeting ?:
                ($this->contact->formal
                    ? 'Dear Mr./Ms. '.$this->contact->last_name
                    : 'Hello '.$this->contact->first_name)
        ];

        // Then perform replacements
        $content = str_replace(
            array_keys($replacements),
            array_values($replacements),
            $content
        );

        return $content;
    }
}
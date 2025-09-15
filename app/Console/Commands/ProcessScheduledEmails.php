<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ScheduledEmail;
use App\Models\Contact;
use App\Mail\PersonalizedEmail;
use App\Models\EmailHistory;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class ProcessScheduledEmails extends Command
{
    protected $signature = 'emails:process-scheduled';
    protected $description = 'Process and send all scheduled emails that are due';

    public function handle()
    {
        $dueEmails = ScheduledEmail::where('scheduled_at', '<=', Carbon::now('UTC'))
            ->where('is_sent', false)
            ->get();

        foreach ($dueEmails as $scheduledEmail) {
            $template = $scheduledEmail->template;
            $contacts = Contact::whereIn('id', $scheduledEmail->recipients)->get();

            foreach ($contacts as $contact) {
                $email = new PersonalizedEmail($template, $contact);
                Mail::to($contact->email)->send($email);

                EmailHistory::create([
                    'user_id' => $scheduledEmail->user_id,
                    'template_id' => $template->id,
                    'contact_id' => $contact->id,
                    'subject' => $email->personalizeContent($template->subject),
                    'content_text' => $email->personalizeContent($template->content_text),
                    'content_html' => $template->content_html
                        ? $email->personalizeContent($template->content_html)
                        : null,
                    'meta' => [
                        'attachments' => collect($scheduledEmail->attachments)->pluck('original_name')->toArray(),
                        'status' => 'sent'
                    ]
                ]);
            }

            $scheduledEmail->update(['is_sent' => true]);
        }

        $this->info("Processed all due scheduled emails.");
    }
}
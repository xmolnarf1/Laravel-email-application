<?php

// app/Http/Controllers/EmailController.php
namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\PersonalizedEmail;
use App\Models\EmailHistory;

class EmailController extends Controller
{
    public function create()
    {
        return view('emails.create', [
            'templates' => auth()->user()->templates,
            'contacts' => auth()->user()->contacts
        ]);
    }

    public function send(Request $request)
    {
        $request->validate([
            'template_id' => 'required|exists:templates,id',
            'contact_ids' => 'required|array|min:1',
            'contact_ids.*' => 'exists:contacts,id',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240',
        ]);

        $template = Template::find($request->template_id);
        $contacts = Contact::whereIn('id', $request->contact_ids)->get();
        $user = auth()->user();

        foreach ($contacts as $contact) {
            $email = new PersonalizedEmail($template, $contact);

            // Personalize content
            $subject = $email->personalizeContent($template->subject);
            $contentText = $email->personalizeContent($template->content_text);
            $contentHtml = $template->content_html
                ? $email->personalizeContent($template->content_html)
                : null;

            // Send email
            Mail::to($contact->email)->send($email);

            // Store in history
            EmailHistory::create([
                'user_id' => $user->id,
                'template_id' => $template->id,
                'contact_id' => $contact->id,
                'subject' => $subject,
                'content_text' => $contentText,
                'content_html' => $contentHtml,
                'meta' => [
                    'attachments' => $request->hasFile('attachments')
                        ? $request->file('attachments')->getClientOriginalNames()
                        : null,
                    'status' => 'sent'
                ]
            ]);
        }

        return back()->with('success', 'Emails sent and recorded successfully!');
    }
}
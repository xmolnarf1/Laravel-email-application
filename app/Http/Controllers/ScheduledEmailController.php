<?php

namespace App\Http\Controllers;

use App\Models\ScheduledEmail;
use App\Models\Contact;
use App\Models\EmailHistory;
use App\Mail\PersonalizedEmail;
use Illuminate\Support\Facades\Mail;
use App\Models\Template;
use Illuminate\Http\Request;

class ScheduledEmailController extends Controller
{
    public function sendNow($id)
    {
        $scheduledEmail = ScheduledEmail::findOrFail($id);

        if ($scheduledEmail->is_sent) {
            return redirect()->back()->with('error', 'Email has already been sent.');
        }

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

        return redirect()->back()->with('success', 'Scheduled email sent successfully.');
    }
    public function index()
    {
        $scheduled = ScheduledEmail::with('template')->latest()->paginate(10);

        return view('emails/scheduled.index', compact('scheduled'));
    }

    public function create()
    {
        $templates = Template::all(); // Get all templates
        $contacts = Contact::all();   // Get all contacts
        return view('emails/scheduled.create', compact('templates', 'contacts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'template_id' => 'required|exists:templates,id',
            'contact_ids' => 'required|array|min:1',
            'contact_ids.*' => 'exists:contacts,id',
            'scheduled_at' => 'required|date|after:now',
            'attachments' => 'nullable|array'
        ]);

        $email = auth()->user()->scheduledEmails()->create([
            'template_id' => $validated['template_id'],
            'recipients' => $validated['contact_ids'],
            'scheduled_at' => $validated['scheduled_at'],
            'attachments' => $this->storeAttachments($request)
        ]);

        return redirect()->route('scheduled-emails.index')
            ->with('success', 'Email scheduled successfully!');
    }

    protected function storeAttachments($request)
    {
        if (!$request->hasFile('attachments')) return null;

        return collect($request->file('attachments'))->map(function ($file) {
            $path = $file->store('attachments');
            return [
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType()
            ];
        });
    }

//    public function create()
//    {
//        return view('emails.scheduled.create', [
//            'templates' => auth()->user()->templates,
//            'contacts' => auth()->user()->contacts
//        ]);
//    }
}

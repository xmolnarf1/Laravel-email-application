<?php

namespace App\Http\Controllers;

use App\Models\EmailHistory;
use Illuminate\Http\Request;
use App\Mail\PersonalizedEmail;
use App\Models\Template;
use Illuminate\Support\Facades\Mail;

class EmailHistoryController extends Controller
{
//    public function index()
//    {
//        $history = auth()->user()->emailHistory()
//            ->with(['template', 'contact'])
//            ->orderBy('sent_at', 'desc')
//            ->paginate(10);
//
//        return view('email-history.index', compact('history'));
//    }

    public function show(EmailHistory $emailHistory)
    {
        $this->authorize('view', $emailHistory);

        return view('email-history.show', compact('emailHistory'));
    }

    public function duplicate(EmailHistory $emailHistory)
    {
        // Replicate the email history
        $newEmail = $emailHistory->replicate();

        // Set the sent_at to the current time
        $newEmail->sent_at = now();

        // Save the new duplicated email
        $newEmail->save();

        // Copy the contact from the original email history
        $newEmail->contact()->associate($emailHistory->contact);
        $newEmail->save();

        // Get the template associated with the original email
        $template = Template::find($emailHistory->template_id);
        $contact = $newEmail->contact;

        // Send the duplicated email immediately
        Mail::to($contact->email)->send(new PersonalizedEmail($template, $contact));

        return redirect()->route('email-history.index')->with('success', 'Email duplicated and sent successfully.');
    }


    public function edit($id)
    {
        $emailHistory = EmailHistory::findOrFail($id);

        // Return the view with the email history to be edited
        return view('email-history.edit', compact('emailHistory'));
    }

    public function update(Request $request, $id)
    {
        $emailHistory = EmailHistory::findOrFail($id);
        $emailHistory->update($request->all());  // Validate and update necessary fields

        return redirect()->route('email-history.index')->with('success', 'Email updated successfully.');
    }

    public function index(Request $request)
    {
        $query = EmailHistory::query();

        if ($request->has('task') && $request->task != '') {
            $query->where('task', $request->task);
        }

        $history = $query->paginate(10);

        return view('email-history.index', compact('history'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\SentEmail;
use Illuminate\Http\Request;

class SentEmailController extends Controller
{
    public function index()
    {
        $sentEmails = auth()->user()->sentEmails()
            ->with(['template', 'contact'])
            ->latest()
            ->paginate(10);

        return view('sent-emails.index', compact('sentEmails'));
    }

    public function show(SentEmail $sentEmail)
    {
        $this->authorize('view', $sentEmail);

        return view('sent-emails.show', compact('sentEmail'));
    }
}

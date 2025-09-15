<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\EmailController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScheduledEmailController;
use App\Http\Controllers\EmailHistoryController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/test-gmail', function() {
    try {
        Mail::raw('This is a test email from Laravel', function($message) {
            $message->to('molnarfrigyes7@gmail.com')->subject('Gmail Test');
        });
        return "Email sent successfully! Check your inbox.";
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Contacts routes
    Route::resource('contacts', ContactController::class);

    // Template routes
    Route::resource('templates', TemplateController::class);
    Route::post('templates/{template}/duplicate', [TemplateController::class, 'duplicate'])->name('templates.duplicate');

    // Email routes
    Route::get('emails', [EmailController::class, 'create'])->name('emails.create');
    Route::post('emails', [EmailController::class, 'send'])->name('emails.send');


    Route::resource('scheduled-emails', ScheduledEmailController::class);
    Route::post('scheduled-emails/{email}/send-now', [ScheduledEmailController::class, 'sendNow'])->name('scheduled-emails.send-now');
    Route::get('/scheduled-emails/create', [ScheduledEmailController::class, 'create'])->name('scheduled.create');

    // Remove this duplicate line unless you really need it:
    // Route::resource('people', \App\Http\Controllers\PersonController::class);


    Route::get('email-history', [EmailHistoryController::class, 'index'])->name('email-history.index');
    Route::get('email-history/{emailHistory}', [EmailHistoryController::class, 'show'])->name('email-history.show');
    Route::get('email-history/{emailHistory}/duplicate', [EmailHistoryController::class, 'duplicate'])->name('email-history.duplicate');
    Route::get('email-history/{emailHistory}/edit', [EmailHistoryController::class, 'edit'])->name('email-history.edit');
    Route::patch('email-history/{emailHistory}', [EmailHistoryController::class, 'update'])->name('email-history.update');

    Route::post('/scheduled-emails/{id}/send', [ScheduledEmailController::class, 'sendNow'])->name('scheduled-emails.send');
    Route::get('/scheduled-emails', [ScheduledEmailController::class, 'index'])->name('scheduled-emails.index');

    // Change the duplicate route to POST
    Route::post('email-history/{emailHistory}/duplicate', [EmailHistoryController::class, 'duplicate'])->name('email-history.duplicate');

});

require __DIR__.'/auth.php';
<?php

namespace App\Controllers\Contact;

use App\Mailers\ContactMailer;

class ContactController extends Controller
{
    public function show()
    {
        $sent = flash()->display('sent') ?? false;
        $contactEmail = _env('CONTACT_EMAIL', _env('MAIL_SENDER_EMAIL'));

        response()->inertia('contact', [
            'sent' => $sent,
            'contactEmail' => $contactEmail,
        ]);
    }

    public function submit()
    {
        $data = request()->validate([
            'first_name' => 'string|min:2',
            'last_name' => 'string|min:2',
            'email' => 'email',
            'job_title' => 'optional|string',
            'company' => 'string|min:2',
            'message' => 'string|min:10',
        ]);

        // Inertia hands whatever is flashed as 'errors' to the form on the next page
        if (!$data) {
            return response()
                ->withFlash('errors', request()->errors())
                ->redirect('/contact', 303);
        }

        ContactMailer::message($data)->send();

        response()
            ->withFlash('sent', true)
            ->redirect('/contact', 303);
    }
}

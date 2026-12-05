@php
    $appName = _env('APP_NAME', 'Leaf MVC');
    // CONTACT_EMAIL can be set but empty, so fall back when it has no value
    $contactEmail = _env('CONTACT_EMAIL') ?: 'support@example.com';

    // Each section's text says what to write there. Replace it with your own wording.
    // The text is printed as HTML, so a link is fine.
    $sections = [
        [
            'id' => 'account',
            'title' => 'Your account',
            'text' => 'Set out what an account holder is responsible for: giving accurate information, keeping their password safe, and meeting a minimum age if you have one.',
        ],
        [
            'id' => 'use',
            'title' => 'Acceptable use',
            'text' => 'Say what people may not do, such as abusing other users, posting illegal content, trying to break the service or reselling it without permission.',
        ],
        [
            'id' => 'payments',
            'title' => 'Payments and refunds',
            'text' => 'Describe the billing cycle, how to cancel and your refund policy. Delete this section if the service is free.',
        ],
        [
            'id' => 'termination',
            'title' => 'Ending an account',
            'text' => 'Say when you may suspend or close an account, and what happens to the account holder\'s data afterwards.',
        ],
        [
            'id' => 'liability',
            'title' => 'Disclaimers and liability',
            'text' => 'State that the service is provided "as is", and limit your liability as far as your jurisdiction allows. Have a lawyer review this section in particular.',
        ],
        [
            'id' => 'contact',
            'title' => 'Contact',
            'text' => 'Questions about these terms? Write to us at <a href="mailto:' . e($contactEmail) . '">' . e($contactEmail) . '</a>.',
        ],
    ];
@endphp

@extends('layouts.legal', [
    'title' => 'Terms of Service',
    'lead' => "These terms cover your use of $appName. By using the service, you agree to them.",
    // Change this date whenever you change the terms
    'updated' => '1 January 2026',
    'sections' => $sections,
])

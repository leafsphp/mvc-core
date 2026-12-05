@php
    $appName = _env('APP_NAME', 'Leaf MVC');
    // CONTACT_EMAIL can be set but empty, so fall back when it has no value
    $contactEmail = _env('CONTACT_EMAIL') ?: 'support@example.com';

    // A section marked 'todo' shows as a box asking you to write it.
    // Replace its text with your own and remove the 'todo' line.
    $sections = [
        [
            'id' => 'collect',
            'title' => 'What we collect',
            'todo' => true,
            'text' => 'List what you actually collect. Common examples are account details such as name and email, usage data, payment information handled by your payment provider, and the cookies needed to keep people signed in.',
        ],
        [
            'id' => 'use',
            'title' => 'How we use it',
            'todo' => true,
            'text' => 'Say what the data is for. Typical uses are running and improving the service, taking payments, sending account emails and answering support requests. If you use data for marketing or analytics, say so here.',
        ],
        [
            'id' => 'share',
            'title' => 'What we share',
            'todo' => true,
            'text' => 'Name the companies that process data for you, such as your hosting, payment, email and analytics providers. If you never sell personal data, state it.',
        ],
        [
            'id' => 'retention',
            'title' => 'Keeping and deleting data',
            'todo' => true,
            'text' => "Say how long you keep data and how someone asks for theirs to be deleted, for example by emailing $contactEmail.",
        ],
        [
            'id' => 'contact',
            'title' => 'Contact',
            'text' => 'Questions about this policy? Write to us at <a href="mailto:' . e($contactEmail) . '">' . e($contactEmail) . '</a>.',
        ],
    ];
@endphp

@extends('layouts.legal', [
    'title' => 'Privacy Policy',
    'lead' => "$appName respects your privacy. This policy explains what we collect, why we collect it and what we do with it.",
    // Change this date whenever you change the policy
    'updated' => '1 January 2026',
    'sections' => $sections,
])

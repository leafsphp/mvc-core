<?php

app()->get('/privacy', function () {
    response()->inertia('legal/privacy', [
        // CONTACT_EMAIL can be set but empty, so fall back when it has no value
        'contactEmail' => _env('CONTACT_EMAIL') ?: 'support@example.com',
    ]);
});

app()->get('/terms', function () {
    response()->inertia('legal/terms', [
        'contactEmail' => _env('CONTACT_EMAIL') ?: 'support@example.com',
    ]);
});

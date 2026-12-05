<?php

app()->get('/privacy', function () {
    response()->inertia('legal/privacy', [
        'contactEmail' => _env('CONTACT_EMAIL', 'support@example.com'),
    ]);
});

app()->get('/terms', function () {
    response()->inertia('legal/terms', [
        'contactEmail' => _env('CONTACT_EMAIL', 'support@example.com'),
    ]);
});

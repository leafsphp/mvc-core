<?php

namespace App\Controllers\Waitlist;

use App\Models\WaitlistEmail;

class JoinController extends Controller
{
    public function handle()
    {
        $data = request()->validate(['email' => 'email']);

        // Inertia hands whatever is flashed as 'errors' to the form on the next page
        if (!$data) {
            return response()
                ->withFlash('errors', request()->errors())
                ->redirect('/', 303);
        }

        if (WaitlistEmail::where('email', $data['email'])->exists()) {
            return response()->redirect('/', 303);
        }

        $waitlistEmail = new WaitlistEmail();
        $waitlistEmail->email = $data['email'];
        $waitlistEmail->save();

        return response()->redirect('/', 303);
    }
}

<?php

namespace App\Mailers;

class ContactMailer
{
    /**
     * A message submitted through the contact form,
     * delivered to your team inbox (CONTACT_EMAIL in .env)
     */
    public static function message(array $data)
    {
        $name = "{$data['first_name']} {$data['last_name']}";
        $jobTitle = $data['job_title'] ?? '';
        $role = $jobTitle !== '' ? "$jobTitle at {$data['company']}" : $data['company'];

        return mailer()->create([
            'subject' => "New enquiry from $name at {$data['company']}",
            'body' => "{$data['message']}\n\n---\nFrom: $name <{$data['email']}>\n$role",
            'recipientEmail' => _env('CONTACT_EMAIL', _env('MAIL_SENDER_EMAIL')),
            'recipientName' => _env('APP_NAME', 'Team'),
            'replyToEmail' => $data['email'],
            'replyToName' => $name,
        ]);
    }
}

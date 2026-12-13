<?php

namespace App\Http\Controllers;

use App\Models\ContactSubmission;
use App\Support\SpamFilter;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    /** What visitors can pick in "What do you need help with?" (stored as the subject). */
    public const SERVICES = [
        'SEO',
        'Social Media Marketing',
        'Google / Meta Ads',
        'Website Development',
        'App Development',
        'Branding & Logo Design',
        'Graphic Design / Video',
        'Content Writing',
        'Monthly Marketing Package',
        'Something else',
    ];

    /** A person needs at least this long to fill in the form. */
    private const MIN_SECONDS = 4;

    public function submit(Request $request)
    {
        $thanks = fn ($package = null) => redirect()->route('contact')
            ->with('success', 'Thank you for reaching out! We\'ll get back to you shortly.')
            ->with('package', $package);

        // Bot traps. Bots get the normal "thank you" so they don't learn they were blocked.
        if (filled($request->input('company_website')) || ! $this->filledLikeAPerson($request->input('form_token'))) {
            return $thanks();
        }

        $validated = $request->validate([
            'name'    => 'required|string|min:2|max:100',
            'phone'   => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s\-()]{8,20}$/'],
            'email'   => 'required|email|max:150',
            'service' => ['required', Rule::in(self::SERVICES)],
            // The form marks the message as optional; the column is NOT NULL, so store '' when empty.
            'message' => 'nullable|string|max:3000',
            'package' => 'nullable|in:basic,standard,advanced,premium',
        ], [
            'phone.required'   => 'Please add a phone or WhatsApp number so we can reach you.',
            'phone.regex'      => 'Please enter a valid phone number, for example +92 300 1234567.',
            'service.required' => 'Please choose what you need help with.',
        ]);

        $package = $validated['package'] ?? null;

        $data = [
            'name'    => $validated['name'],
            'phone'   => $validated['phone'],
            'email'   => $validated['email'],
            'subject' => $package ? 'Package enquiry: ' . ucfirst($package) : $validated['service'],
            'message' => $validated['message'] ?? '',
        ];

        // Sales pitches and junk are kept, but go to Admin > Contact Inbox > Spam instead of the inbox.
        $reasons = SpamFilter::reasons($data);
        $data['is_spam']     = (bool) $reasons;
        $data['spam_reason'] = $reasons ? mb_substr(implode('; ', $reasons), 0, 255) : null;

        ContactSubmission::create($data);

        return $thanks($package);
    }

    /** The form carries an encrypted timestamp; scripts that post directly, or submit instantly, fail this. */
    private function filledLikeAPerson(?string $token): bool
    {
        if (! $token) {
            return false;
        }
        try {
            $started = (int) Crypt::decryptString($token);
        } catch (DecryptException) {
            return false;
        }

        return time() - $started >= self::MIN_SECONDS;
    }
}

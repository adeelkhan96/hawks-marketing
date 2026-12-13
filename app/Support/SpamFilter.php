<?php

namespace App\Support;

use App\Models\ContactSubmission;

/**
 * Flags contact-form messages that look like sales pitches or junk.
 * Flagged messages are still stored (Admin > Contact Inbox > Spam) so a real lead is never lost.
 */
class SpamFilter
{
    /** Phrases that show up in pitches sent TO an agency, not enquiries FROM clients. */
    private const PHRASES = [
        'backlink', 'guest post', 'link building', 'link-building', 'domain authority',
        'first page of google', 'page 1 of google', 'rank your website', 'ranking your website',
        'increase your traffic', 'website traffic', 'targeted traffic',
        'your website', 'your site', 'your business website', 'came across your', 'noticed your',
        'email list', 'mailing list', 'contact list', 'b2b data', 'leads list', 'lead list',
        'decision makers', 'decision-makers', 'database of',
        'outsourc', 'offshore', 'white label', 'white-label', 'virtual assistant',
        'per hour', 'hourly rate', '/hr', ' usd ', 'usd/', '$',
        'crypto', 'bitcoin', 'forex', 'casino', 'betting', 'business loan', 'funding offer', 'loan offer',
        'unsubscribe', 'opt out', 'opt-out', 'reply stop', 'reply "stop"', 'no longer wish',
        'explainer video', 'animated video', 'whiteboard video',
        'partnership opportunity', 'collaboration opportunity', 'sponsored post',
    ];

    /** Email addresses or domains that sell lists or data. */
    private const EMAIL_PATTERN = '/(b2b|data|leads?|lists?|mailing|outreach)[\w.-]*@|@[\w.-]*(b2b|data|leads|lists?|outreach)[\w.-]*\./i';

    /**
     * @param  array{name?:string,email?:string,phone?:?string,message?:?string}  $data
     * @return string[]  Reasons; an empty array means the message looks genuine.
     */
    public static function reasons(array $data, ?int $ignoreId = null): array
    {
        $email   = strtolower(trim($data['email'] ?? ''));
        $name    = trim($data['name'] ?? '');
        $message = (string) ($data['message'] ?? '');
        $text    = strtolower($name . ' ' . $message);
        $reasons = [];

        if (str_ends_with($email, '@thehawksmarketing.com')) {
            $reasons[] = 'uses our own email domain';
        }
        if ($email !== '' && preg_match(self::EMAIL_PATTERN, $email)) {
            $reasons[] = 'list or data seller address';
        }
        if (preg_match_all('~https?://|www\.~i', $message) >= 2) {
            $reasons[] = 'several links';
        }
        if (preg_match('/[\x{0400}-\x{04FF}]/u', $text)) {
            $reasons[] = 'Cyrillic text';
        }
        foreach (self::PHRASES as $phrase) {
            if (str_contains($text, $phrase)) {
                $reasons[] = 'sales phrase "' . $phrase . '"';
                break;
            }
        }
        if ($email !== '') {
            $repeat = ContactSubmission::where('email', $email)
                ->where('created_at', '>=', now()->subDays(30))
                ->when($ignoreId, fn ($q) => $q->where('id', '<', $ignoreId))
                ->exists();
            if ($repeat) {
                $reasons[] = 'same email already wrote in the last 30 days';
            }
        }

        // A repeat on its own is not spam (people follow up); it only counts with another signal.
        $strong = array_filter($reasons, fn ($r) => ! str_starts_with($r, 'same email'));

        return $strong ? $reasons : [];
    }
}

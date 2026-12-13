<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * SEO audit (13 Dec 2026): puts the keyword-map titles, metas and H1s into
 * page_contents so they are editable in Admin > Content, retitles the blog posts
 * that competed with the service pages (D10) and sets one NAP on /contact (D19).
 */
return new class extends Migration
{
    public function up(): void
    {
        $pages = require config_path('seo.php');
        $now   = now();

        // Editable title + meta per page (section "seo"). Never overwrite an existing override.
        foreach ($pages['pages'] as $cfg) {
            foreach (['title' => $cfg['title'], 'meta_description' => $cfg['meta']] as $key => $value) {
                $this->insertIfMissing($cfg['page'], 'seo', $key, $value, $now);
            }
        }

        // H1 text: service pages and /contact use their editable intro heading as the H1.
        foreach ($pages['pages'] as $routeName => $cfg) {
            if (isset($cfg['service']) || $routeName === 'contact') {
                $this->set($cfg['page'], 'intro', 'heading', $cfg['h1'], $now);
            }
        }
        $this->set('home', 'about', 'subheading', $pages['pages']['home']['h1'], $now);
        $this->set('home', 'services', 'heading', 'Digital Marketing Services in Islamabad', $now);

        // Clients intro (D13)
        $this->insertIfMissing('clients', 'intro', 'text',
            'Hawks Marketing works with businesses in Islamabad, Rawalpindi and across Pakistan — from skincare and retail brands to e-commerce stores and service businesses. Here is what we delivered for them.', $now);

        // One NAP on /contact, identical to the footer and schema (D19)
        $nap = $pages['nap'];
        $this->set('contact', 'info', 'address', $nap['address'], $now);
        $this->set('contact', 'info', 'email1', $nap['email'], $now);
        $this->set('contact', 'info', 'phone1', $nap['phone'], $now);
        $this->set('contact', 'info', 'phone2', $nap['whatsapp'], $now);

        // Blog titles that took a service page's keyword (D10). URLs stay the same.
        $retitle = [
            'compare-digital-marketing-proposals-islamabad'                   => 'Comparing Digital Marketing Proposals in Islamabad',
            'digital-marketing-agency-islamabad-first-two-weeks'              => 'First Two Weeks With a Marketing Agency: What to Expect',
            'digital-marketing-companies-pakistan-agency-freelancer-in-house' => 'Agency, Freelancer or In-House Marketing? How to Decide',
            'facebook-ads-budget-pakistan-from-your-numbers'                  => 'How to Set a Facebook Ads Budget From Your Own Numbers',
            'seo-services-islamabad-local-businesses'                         => 'Local SEO in Islamabad: Maps, Reviews and Sector Pages',
            'seo-services-islamabad-search-console-monthly-check'             => '5 Search Console Reports to Check Every Month',
            'seo-services-pakistan-how-to-hire'                               => 'How to Hire an SEO Company: Google’s Own Checklist',
            'social-media-agency-pakistan-what-to-expect'                     => 'What a Social Media Agency Should Do Each Month',
            'social-media-marketing-packages-pakistan'                        => 'What a Rs 30k–70k Social Media Package Includes',
            'whatsapp-business-api-pakistan'                                  => 'WhatsApp Business API in Pakistan: Costs and Setup',
            'how-we-took-an-online-store-from-rs-0-to-rs-1-million-in-2-months' => 'Online Store: Rs 0 to Rs 1 Million in 2 Months',
        ];
        foreach ($retitle as $slug => $title) {
            DB::table('blogs')->where('slug', $slug)->update(['title' => $title, 'meta_title' => $title, 'updated_at' => $now]);
        }

        // Site copy must never describe Hawks as "best" (audit ground rule).
        $copy = [
            'choosing the best ad copy writers is vital' => 'choosing skilled ad copywriters is vital',
            'delivering on the topic in the best possible way' => 'delivering fully on the topic',
            'create best-suited content' => 'create well-suited content',
            'achieve the best return on your time and investment' => 'get a strong return on your time and investment',
            'optimised for the best possible user experience' => 'optimised for a smooth user experience',
        ];
        foreach ($copy as $from => $to) {
            DB::table('page_contents')->where('value', 'like', '%' . $from . '%')->update([
                'value' => DB::raw('REPLACE(value, ' . DB::getPdo()->quote($from) . ', ' . DB::getPdo()->quote($to) . ')'),
            ]);
        }

        // Never describe Hawks as "best": rephrase the quoted search phrase to "top".
        foreach (['best digital marketing agency in Islamabad', 'Best digital marketing agency in Islamabad', 'Best Digital Marketing Agency in Islamabad'] as $phrase) {
            $top = str_replace(['best', 'Best'], ['top', 'Top'], $phrase);
            foreach (['content', 'excerpt', 'meta_description'] as $column) {
                DB::table('blogs')->where($column, 'like', '%' . $phrase . '%')->update([
                    $column => DB::raw('REPLACE(' . $column . ', ' . DB::getPdo()->quote($phrase) . ', ' . DB::getPdo()->quote($top) . ')'),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Content change only; previous wording is not restorable from here.
        DB::table('page_contents')->where('section', 'seo')->delete();
    }

    private function insertIfMissing(string $page, string $section, string $key, string $value, $now): void
    {
        $exists = DB::table('page_contents')->where(compact('page', 'section', 'key'))->exists();
        if (! $exists) {
            DB::table('page_contents')->insert(compact('page', 'section', 'key', 'value') + ['created_at' => $now, 'updated_at' => $now]);
        }
    }

    private function set(string $page, string $section, string $key, string $value, $now): void
    {
        $exists = DB::table('page_contents')->where(compact('page', 'section', 'key'))->exists();
        if ($exists) {
            DB::table('page_contents')->where(compact('page', 'section', 'key'))->update(['value' => $value, 'updated_at' => $now]);
        } else {
            DB::table('page_contents')->insert(compact('page', 'section', 'key', 'value') + ['created_at' => $now, 'updated_at' => $now]);
        }
    }
};

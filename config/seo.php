<?php

/*
|--------------------------------------------------------------------------
| Per-page SEO defaults (keyword map from the Dec 2026 SEO audit)
|--------------------------------------------------------------------------
| Keyed by route name. `page` is the PageContent page key: the title and
| meta description can be overridden from Admin > Content (section "seo"),
| and the H1 is the page's existing editable heading. The values below are
| the fallbacks used when no override is stored.
|
| `service` marks a service page: it gets Service + BreadcrumbList schema,
| a "Related services" block (`related`: route => anchor text) and the
| packages call-out.
*/

return [

    'site_url' => 'https://thehawksmarketing.com',

    'nap' => [
        'name'           => 'Hawks Marketing',
        'street'         => 'Plot 3A, Korang Road, I-10/3',
        'city'           => 'Islamabad',
        'postcode'       => '44000',
        'address'        => 'Plot 3A, Korang Road, I-10/3, Islamabad 44000',
        'phone'          => '+92 336 9864931',
        'phone_e164'     => '+923369864931',
        'whatsapp'       => '+92 313 593 4637',
        'whatsapp_url'   => 'https://wa.me/923135934637',
        'email'          => 'Hawksmarketing2025@gmail.com',
    ],

    'pages' => [

        'home' => [
            'page'  => 'home',
            'title' => 'Digital Marketing Agency in Islamabad | Hawks Marketing',
            'meta'  => 'Hawks Marketing is a digital marketing agency in Islamabad helping businesses across Pakistan with SEO, social media, ads and websites since 2019.',
            'h1'    => 'Digital Marketing Agency in Islamabad, Serving All of Pakistan',
        ],
        'about-us' => [
            'page'  => 'about',
            'view'  => 'aboutus',
            'title' => 'About Hawks Marketing — Islamabad Agency Since 2019',
            'meta'  => 'Founded in 2019, Hawks Marketing is a digital marketing team at Plot 3A, Korang Road, I-10/3, Islamabad, working with small and medium businesses.',
            'h1'    => 'About Hawks Marketing: An Islamabad Agency Since 2019',
            'crumb' => 'About Us',
        ],
        'our-services' => [
            'page'  => 'our-services',
            'view'  => 'ourservices',
            'title' => 'Digital Marketing Services in Pakistan | Hawks Marketing',
            'meta'  => 'Digital marketing services from one Islamabad team: SEO, social media management, Google and Meta ads, web development, logo design and content.',
            'h1'    => 'Digital Marketing Services for Pakistani Businesses',
            'crumb' => 'Our Services',
        ],
        'seo-services' => [
            'page'    => 'seo-services',
            'title'   => 'SEO Services in Islamabad, Pakistan | Hawks Marketing',
            'meta'    => 'SEO company in Islamabad offering SEO services in Pakistan: technical fixes, on-page SEO, local SEO for Google Maps and monthly Search Console reports.',
            'h1'      => 'SEO Services in Pakistan from an SEO Company in Islamabad',
            'service' => 'SEO services in Islamabad',
            'crumb'   => 'SEO Services',
            'related' => [
                'web-development' => 'website development company in Islamabad',
                'content-writing' => 'SEO content writing',
                'blog-writing'    => 'blog writing services',
            ],
        ],
        'social-media' => [
            'page'    => 'social-media',
            'title'   => 'Social Media Marketing Agency in Islamabad | Hawks Marketing',
            'meta'    => 'Social media management for Pakistani businesses: content calendars, design, posting, community replies and monthly reports from an Islamabad team.',
            'h1'      => 'Social Media Marketing Agency in Islamabad',
            'service' => 'Social media marketing agency in Islamabad',
            'crumb'   => 'Social Media Management',
            'related' => [
                'social-media-design'     => 'social media post design',
                'video-editing'           => 'video editing services',
                'google-meta-advertising' => 'Facebook and Instagram ads',
            ],
        ],
        'web-development' => [
            'page'    => 'web-development',
            'title'   => 'Web Development Company in Islamabad | Hawks Marketing',
            'meta'    => 'Web development company in Islamabad building fast, mobile-friendly business websites and online stores for small and medium businesses in Pakistan.',
            'h1'      => 'Web Development Company in Islamabad',
            'service' => 'Web development company in Islamabad',
            'crumb'   => 'Website Development',
            'related' => [
                'ui-ux-designing'       => 'UI/UX design',
                'ecommerce-development' => 'ecommerce website development',
                'app-development'       => 'mobile app development',
                'seo-services'          => 'SEO services',
            ],
        ],
        'logo-designing' => [
            'page'    => 'logo-designing',
            'title'   => 'Logo Design in Islamabad | Hawks Marketing',
            'meta'    => 'Logo designing in Islamabad for new and growing businesses: concepts, revisions and final files for print, web and social media from one local team.',
            'h1'      => 'Logo Design in Islamabad for New and Growing Businesses',
            'service' => 'Logo design in Islamabad',
            'crumb'   => 'Logo Designing',
            'related' => [
                'branding-service'  => 'branding agency in Islamabad',
                'brand-manual'      => 'brand manual',
                'graphic-designing' => 'graphic design services',
            ],
        ],
        'ppc-advertising' => [
            'page'    => 'ppc-advertising',
            'title'   => 'Google Ads Management in Islamabad | Hawks Marketing',
            'meta'    => 'Google Ads (PPC) management in Islamabad: campaign setup, keyword research, conversion tracking and monthly optimisation for businesses in Pakistan.',
            'h1'      => 'Google Ads and PPC Management in Islamabad',
            'service' => 'Google Ads management in Islamabad',
            'crumb'   => 'PPC Advertising',
            'related' => [
                'google-meta-advertising' => 'Facebook and Instagram ads',
                'seo-services'            => 'SEO company in Islamabad',
                'web-development'         => 'web development company in Islamabad',
            ],
        ],
        'google-meta-advertising' => [
            'page'    => 'google-meta-advertising',
            'title'   => 'Facebook and Instagram Ads in Islamabad | Hawks Marketing',
            'meta'    => 'Meta ads management for Pakistani businesses: Facebook and Instagram campaigns, audiences, creatives, pixel tracking and monthly reporting.',
            'h1'      => 'Facebook and Instagram Ads Agency in Islamabad',
            'service' => 'Facebook and Instagram ads management',
            'crumb'   => 'Google & Meta Advertising',
            'related' => [
                'ppc-advertising'     => 'Google Ads management',
                'social-media'        => 'social media marketing agency in Islamabad',
                'social-media-design' => 'social media post design',
            ],
        ],
        'custom-website-development' => [
            'page'    => 'custom-website-development',
            'title'   => 'Custom Website Development in Islamabad | Hawks Marketing',
            'meta'    => 'Custom-built websites for businesses that have outgrown templates — scoped, designed and developed by our Islamabad team.',
            'h1'      => 'Custom Website Development for Growing Businesses',
            'service' => 'Custom website development',
            'crumb'   => 'Custom Website Development',
            'related' => [
                'web-development'       => 'web development company in Islamabad',
                'ecommerce-development' => 'ecommerce website development',
                'ui-ux-designing'       => 'UI/UX design',
            ],
        ],
        'ecommerce-development' => [
            'page'    => 'ecommerce-development',
            'title'   => 'Ecommerce Website Development in Pakistan | Hawks Marketing',
            'meta'    => 'Ecommerce website development in Islamabad: online stores with product catalogues, payment and delivery options, built for Pakistani shoppers.',
            'h1'      => 'Ecommerce Website Development in Islamabad',
            'service' => 'Ecommerce website development',
            'crumb'   => 'Ecommerce Development',
            'related' => [
                'web-development'         => 'web development company in Islamabad',
                'google-meta-advertising' => 'Facebook and Instagram ads',
                'seo-services'            => 'SEO services in Pakistan',
            ],
        ],
        'app-development' => [
            'page'    => 'app-development',
            'title'   => 'Mobile App Development in Islamabad | Hawks Marketing',
            'meta'    => 'Android and iOS app development for businesses in Islamabad and across Pakistan, from scoping and interface design to launch and maintenance.',
            'h1'      => 'Mobile App Development Company in Islamabad',
            'service' => 'Mobile app development in Islamabad',
            'crumb'   => 'App Development',
            'related' => [
                'ui-ux-designing' => 'UI/UX design services',
                'web-development' => 'web development company in Islamabad',
                'consultation'    => 'marketing consultation',
            ],
        ],
        'branding-service' => [
            'page'    => 'branding-service',
            'title'   => 'Branding Agency in Islamabad | Hawks Marketing',
            'meta'    => 'Branding in Islamabad: visual identity, colour systems, typography and brand guidelines that help small and medium businesses look consistent.',
            'h1'      => 'Branding Agency in Islamabad',
            'service' => 'Branding agency in Islamabad',
            'crumb'   => 'Branding Service',
            'related' => [
                'logo-designing'    => 'logo design in Islamabad',
                'brand-manual'      => 'brand manual',
                'branding-strategy' => 'brand strategy services',
            ],
        ],
        'branding-strategy' => [
            'page'    => 'branding-strategy',
            'title'   => 'Brand Strategy Services in Islamabad | Hawks Marketing',
            'meta'    => 'Brand positioning, messaging and market research that give your business a clear reason to be chosen — from an Islamabad marketing team.',
            'h1'      => 'Brand Strategy Services in Islamabad',
            'service' => 'Brand strategy services',
            'crumb'   => 'Branding Strategy',
            'related' => [
                'branding-service'  => 'branding agency in Islamabad',
                'business-analysis' => 'business analysis',
                'consultation'      => 'marketing consultation',
            ],
        ],
        'brand-manual' => [
            'page'    => 'brand-manual',
            'title'   => 'Brand Manual and Guidelines Design | Hawks Marketing',
            'meta'    => 'A brand manual documenting your logo, colours, fonts, tone of voice and usage rules so every designer and agency applies your brand correctly.',
            'h1'      => 'Brand Manual and Brand Guidelines Design',
            'service' => 'Brand manual design',
            'crumb'   => 'Brand Manual',
            'related' => [
                'logo-designing'    => 'logo design in Islamabad',
                'branding-service'  => 'branding agency in Islamabad',
                'graphic-designing' => 'graphic design services',
            ],
        ],
        'graphic-designing' => [
            'page'    => 'graphic-designing',
            'title'   => 'Graphic Design Services in Islamabad | Hawks Marketing',
            'meta'    => 'Graphic design in Islamabad: social media creatives, flyers, brochures and brand collateral designed for Pakistani audiences by our in-house team.',
            'h1'      => 'Graphic Design Services in Islamabad',
            'service' => 'Graphic design services in Islamabad',
            'crumb'   => 'Graphic Designing',
            'related' => [
                'logo-designing'      => 'logo design in Islamabad',
                'social-media-design' => 'social media post design',
                'brand-manual'        => 'brand manual',
            ],
        ],
        'social-media-design' => [
            'page'    => 'social-media-design',
            'title'   => 'Social Media Post Design in Islamabad | Hawks Marketing',
            'meta'    => 'Post templates, carousels, story sets and ad creatives designed for Facebook, Instagram and TikTok by our Islamabad design team.',
            'h1'      => 'Social Media Post Design in Islamabad',
            'service' => 'Social media post design',
            'crumb'   => 'Social Media Design',
            'related' => [
                'social-media'      => 'social media management',
                'graphic-designing' => 'graphic design services',
                'video-editing'     => 'video editing services',
            ],
        ],
        'ui-ux-designing' => [
            'page'    => 'ui-ux-designing',
            'title'   => 'UI/UX Design Services in Islamabad | Hawks Marketing',
            'meta'    => 'UI/UX design for websites and apps: wireframes, clickable prototypes and interface designs that make your product easier to use, from Islamabad.',
            'h1'      => 'UI/UX Design Services in Islamabad',
            'service' => 'UI/UX design services in Islamabad',
            'crumb'   => 'UI/UX Designing',
            'related' => [
                'web-development' => 'web development company in Islamabad',
                'app-development' => 'mobile app development',
                'graphic-designing' => 'graphic design services',
            ],
        ],
        'video-editing' => [
            'page'    => 'video-editing',
            'title'   => 'Video Editing Services in Islamabad | Hawks Marketing',
            'meta'    => 'Reels, ads, explainers and YouTube edits for Pakistani brands: cutting, subtitles, motion graphics and colour, edited by our Islamabad team.',
            'h1'      => 'Video Editing Services in Islamabad',
            'service' => 'Video editing services in Islamabad',
            'crumb'   => 'Video Editing',
            'related' => [
                'social-media'                  => 'social media marketing agency in Islamabad',
                'social-media-content-creation' => 'social media content creation',
                'google-meta-advertising'       => 'Facebook and Instagram ads',
            ],
        ],
        'content-writing' => [
            'page'    => 'content-writing',
            'title'   => 'Content Writing Services in Pakistan | Hawks Marketing',
            'meta'    => 'Website copy, service pages and marketing content written for Pakistani audiences — researched, edited and optimised for search by our team.',
            'h1'      => 'Content Writing Services in Pakistan',
            'service' => 'Content writing services',
            'crumb'   => 'Content Writing',
            'related' => [
                'blog-writing'    => 'blog writing services in Islamabad',
                'seo-services'    => 'SEO services in Islamabad',
                'web-development' => 'web development company in Islamabad',
            ],
        ],
        'blog-writing' => [
            'page'    => 'blog-writing',
            'title'   => 'Blog Writing Services in Islamabad | Hawks Marketing',
            'meta'    => 'SEO blog writing for businesses in Pakistan: topic research, outlines, drafts, internal links and publishing, handled by our Islamabad writers.',
            'h1'      => 'Blog Writing Services in Islamabad',
            'service' => 'Blog writing services in Islamabad',
            'crumb'   => 'Blog Writing',
            'related' => [
                'content-writing' => 'content writing services',
                'seo-services'    => 'SEO company in Islamabad',
                'social-media'    => 'social media management',
            ],
        ],
        'social-media-content-marketing' => [
            'page'    => 'social-media-content-marketing',
            'title'   => 'Social Media Content Marketing Services | Hawks Marketing',
            'meta'    => 'Monthly content strategy for social channels: planning, production and publishing for Pakistani brands. Part of our social media management.',
            'h1'      => 'Social Media Content Marketing Services',
            'service' => 'Social media content marketing',
            'crumb'   => 'Social Media Content Marketing',
            'related' => [
                'social-media'                  => 'social media marketing agency in Islamabad',
                'social-media-content-creation' => 'social media content creation',
                'social-media-design'           => 'social media post design',
            ],
        ],
        'social-media-content-creation' => [
            'page'    => 'social-media-content-creation',
            'title'   => 'Social Media Content Creation in Islamabad | Hawks Marketing',
            'meta'    => 'Photo, video and design content produced every month for your social channels by the creative team at our Islamabad office.',
            'h1'      => 'Social Media Content Creation in Islamabad',
            'service' => 'Social media content creation in Islamabad',
            'crumb'   => 'Social Media Content Creation',
            'related' => [
                'social-media'  => 'social media marketing agency in Islamabad',
                'video-editing' => 'video editing services',
                'social-media-design' => 'social media post design',
            ],
        ],
        'business-analysis' => [
            'page'    => 'business-analysis',
            'title'   => 'Business Analysis for Marketing Decisions | Hawks Marketing',
            'meta'    => 'Market, competitor and customer analysis that turns assumptions into marketing decisions, delivered by our team in Islamabad.',
            'h1'      => 'Business Analysis for Marketing Decisions',
            'service' => 'Business analysis for marketing decisions',
            'crumb'   => 'Business Analysis',
            'related' => [
                'consultation'      => 'marketing consultation in Islamabad',
                'branding-strategy' => 'brand strategy services',
                'seo-services'      => 'SEO services in Islamabad',
            ],
        ],
        'consultation' => [
            'page'    => 'consultation',
            'title'   => 'Marketing Consultation in Islamabad | Hawks Marketing',
            'meta'    => 'A strategy session with our senior team: review your marketing, find the gaps and leave with a prioritised plan. Islamabad office or online.',
            'h1'      => 'Digital Marketing Consultation in Islamabad',
            'service' => 'Digital marketing consultation in Islamabad',
            'crumb'   => 'Consultation',
            'related' => [
                'business-analysis' => 'business analysis',
                'branding-strategy' => 'brand strategy services',
                'our-services'      => 'digital marketing services',
            ],
        ],
        'clients' => [
            'page'  => 'clients',
            'title' => 'Client Results and Case Studies | Hawks Marketing',
            'meta'  => 'What Hawks Marketing delivered for businesses in Islamabad, Rawalpindi and across Pakistan — skincare, retail, food and e-commerce brands.',
            'h1'    => 'Client Results and Case Studies',
            'crumb' => 'Clients',
        ],
        'career' => [
            'page'  => 'career',
            'title' => 'Careers at Hawks Marketing, Islamabad',
            'meta'  => 'Open roles in SEO, social media, design and development at Hawks Marketing, a digital marketing agency at I-10/3, Islamabad, founded in 2019.',
            'h1'    => 'Careers at Hawks Marketing',
            'crumb' => 'Career',
        ],
        'contact' => [
            'page'  => 'contact',
            'title' => 'Contact Hawks Marketing | I-10/3, Islamabad',
            'meta'  => 'Visit Hawks Marketing at Plot 3A, Korang Road, I-10/3, Islamabad 44000. Call +92 336 9864931 or email Hawksmarketing2025@gmail.com.',
            'h1'    => 'Contact Hawks Marketing in Islamabad',
            'crumb' => 'Contact',
        ],
        'blogs' => [
            'page'  => 'blogs',
            'title' => 'Digital Marketing Blog for Pakistan | Hawks Marketing',
            'meta'  => 'Practical guides on SEO, social media, Facebook ads and pricing for small and medium businesses in Pakistan, from the Hawks Marketing team in Islamabad.',
            'h1'    => 'Digital Marketing Guides for Pakistani Businesses',
            'crumb' => 'Blog',
        ],
        'packages' => [
            'page'  => 'packages',
            'title' => 'Digital Marketing Packages in Pakistan | Hawks Marketing',
            'meta'  => 'Monthly digital marketing packages from Rs 30,000 to Rs 70,000 for small and medium businesses in Pakistan. Ad spend is billed separately.',
            'h1'    => 'Digital Marketing Packages in Pakistan: Rs 30,000 to Rs 70,000 a Month',
            'crumb' => 'Packages',
        ],
    ],

    /*
    | Blog post → parent service page (D17). Matched against the post slug in
    | order; the first prefix that matches wins.
    */
    'blog_parents' => [
        'seo-services-'                   => ['seo-services', 'SEO company in Islamabad'],
        'ultimate-guide-seo'              => ['seo-services', 'SEO services in Pakistan'],
        'social-media-marketing-packages' => ['social-media', 'social media marketing agency in Islamabad'],
        'social-media-agency'             => ['social-media', 'social media marketing agency in Islamabad'],
        'facebook-ads-'                   => ['google-meta-advertising', 'Facebook ads agency in Islamabad'],
        'digital-marketing-'              => ['home', 'digital marketing agency in Islamabad'],
        'compare-digital-marketing'       => ['our-services', 'digital marketing services'],
        'how-hawks-marketing-tripled'     => ['social-media', 'social media management'],
        'how-we-took-an-online-store'     => ['google-meta-advertising', 'Facebook and Instagram ads'],
        'whatsapp-business-api'           => ['social-media', 'social media management'],
    ],

    /*
    | Blog posts shown as case studies on /clients (D13), by slug prefix.
    */
    'case_studies' => [
        'how-hawks-marketing-tripled-sales',
        'how-we-took-an-online-store',
    ],
];

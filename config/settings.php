<?php

/*
| Everything the admin can change on the Settings page.
| group => [ key => [label, type, default, help] ]
| Types: text, textarea, image, select:<list in "fonts" below>, toggle.
| Image keys must start with "img_".
*/

return [
    'groups' => [
        'Brand' => [
            'site_name'   => ['Business name', 'text', 'Sourcewise', 'Shown in the header (when there is no logo), page titles and emails.'],
            'img_logo'    => ['Logo', 'image', null, 'Optional. PNG or SVG with a transparent background works best on the dark header. Leave empty to use the built-in "S" mark.'],
            'img_favicon' => ['Browser tab icon (favicon)', 'image', null, 'A square PNG, 512×512 is ideal.'],
        ],

        'Fonts' => [
            'font_heading' => ['Headings font', 'select:fonts', 'Libre Franklin', 'Used for big headlines and numbers.'],
            'font_body'    => ['Text font', 'select:fonts', 'Source Sans 3', 'Used for paragraphs, buttons and forms.'],
        ],

        'Contact details' => [
            'phone'            => ['Phone number', 'text', '020 8952 8810', 'Written the way people should read it. Used for every "Call" link.'],
            'phone_intl'       => ['Phone number with country code', 'text', '+44 20 8952 8810', 'Used for tap-to-call on phones, e.g. +44 20 8952 8810'],
            'email'            => ['Email address', 'text', 'info@sourcewisesolutions.com', null],
            'whatsapp'         => ['WhatsApp number', 'text', '+44 20 8952 8810', 'With country code, e.g. +44 7700 900123'],
            'whatsapp_message' => ['WhatsApp first message', 'text', 'Hi Sourcewise, I would like to know more about hiring a dedicated professional.', 'Pre-filled when someone opens the chat.'],
            'calendly_url'     => ['Booking link (Calendly etc.)', 'text', 'https://calendly.com/', 'Used for "Book a 20-minute consultation".'],
            'linkedin_url'     => ['LinkedIn page', 'text', 'https://www.linkedin.com/company/sourcewise-tech-solutions', null],
            'address_uk'       => ['UK address', 'textarea', "5 Parr Road, Stanmore\nMiddlesex HA7 1NP", null],
            'address_in'       => ['India address', 'textarea', "A3/401 Ganga Pavilion, Mundhwa\nPune 411036", null],
            'company_no'       => ['UK company number', 'text', '15942746', null],
            'gstin'            => ['India GSTIN', 'text', '27ABPCS2569B1Z3', null],
        ],

        'Floating buttons' => [
            'show_whatsapp' => ['Show the WhatsApp button', 'toggle', '1', 'Bottom-right corner of every page.'],
            'show_call'     => ['Show the call button', 'toggle', '1', 'Sits just above the WhatsApp button.'],
        ],

        'Enquiries' => [
            'lead_notify_email' => ['Send new enquiries to', 'text', 'info@sourcewisesolutions.com', 'One or more email addresses, separated by commas.'],
            'lead_autoreply'    => ['Email a thank-you to the person who enquired', 'toggle', '1', null],
        ],

        'Search engines (SEO)' => [
            'seo_title'           => ['Home page title', 'text', 'Sourcewise | Dedicated Offshore Staffing for UK Businesses', 'Around 50–60 characters. Shown in Google and the browser tab.'],
            'seo_description'     => ['Home page description', 'textarea', 'Dedicated offshore professionals for UK businesses: accountants, developers, marketers, support agents and admin staff on UK hours. You interview and choose. We employ, equip and manage them.', 'Around 150–160 characters. The grey text under the title in Google.'],
            'img_og'              => ['Sharing image', 'image', null, 'Shown when a page is shared on LinkedIn, WhatsApp etc. 1200×630 is ideal.'],
            'ga_id'               => ['Google Analytics ID', 'text', null, 'Starts with G-. Leave empty to turn off.'],
            'google_verification' => ['Google Search Console code', 'text', null, 'Only the code inside content="…" from the HTML tag method.'],
            'search_indexing'     => ['Let search engines show this website', 'toggle', '1', 'Switch off on a test or staging site.'],
        ],

        'Home page' => [
            'price'         => ['Starting price', 'text', '£[PRICE]', 'Shown as "from £…/mo".'],
            'img_hero'      => ['Top banner image', 'image', '9.jfif', null],
            'img_compare'   => ['"Why Sourcewise" image', 'image', '7.jfif', null],
            'img_guarantee' => ['Guarantee background', 'image', null, null],
            'img_cta'       => ['Final call-to-action background', 'image', null, null],
        ],
    ],

    // Google Fonts offered in the font pickers: name => [Google Fonts family spec, fallback]
    'fonts' => [
        'Bricolage Grotesque' => ['Bricolage+Grotesque:opsz,wght@12..96,400..800', 'sans-serif'],
        'Source Sans 3'       => ['Source+Sans+3:wght@400..800', 'sans-serif'],
        'Fraunces'            => ['Fraunces:opsz,wght@9..144,400..800', 'serif'],
        'Libre Franklin'      => ['Libre+Franklin:wght@400..800', 'sans-serif'],
        'Figtree'             => ['Figtree:wght@400..800', 'sans-serif'],
        'Karla'               => ['Karla:wght@400..800', 'sans-serif'],
        'Work Sans'           => ['Work+Sans:wght@400..800', 'sans-serif'],
        'Instrument Sans'     => ['Instrument+Sans:wght@400..700', 'sans-serif'],
        'DM Sans'             => ['DM+Sans:opsz,wght@9..40,400..800', 'sans-serif'],
        'Nunito Sans'         => ['Nunito+Sans:opsz,wght@6..12,400..800', 'sans-serif'],
        'Lora'                => ['Lora:wght@400..700', 'serif'],
        'Newsreader'          => ['Newsreader:opsz,wght@6..72,400..800', 'serif'],
        'Inter'               => ['Inter:wght@400..800', 'sans-serif'],
    ],
];

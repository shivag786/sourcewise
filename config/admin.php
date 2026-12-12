<?php

return [
    // Folder inside /public where the website's images live (used for uploads and previews).
    'image_folder' => 'images',

    // Sidebar: group => [route name (without "admin.") => [label, icon]]
    'nav' => [
        'Overview' => [
            'dashboard'     => ['Dashboard', 'home'],
            'leads.index'   => ['Enquiries', 'inbox'],
            'settings.edit' => ['Settings', 'settings'],
        ],
        'Website content' => [
            'services.index'        => ['Services', 'grid'],
            'spotlights.index'      => ['Spotlights', 'star'],
            'case-studies.index'    => ['Case studies', 'briefcase'],
            'success-stories.index' => ['Success stories', 'star'],
            'steps.index'           => ['How it works', 'steps'],
            'guarantees.index'      => ['Guarantees', 'badge'],
            'comparison-rows.index' => ['Comparison table', 'table'],
            'security-items.index'  => ['Security', 'lock'],
            'faqs.index'            => ['FAQs', 'help'],
            'testimonials.index'    => ['Testimonials', 'quote'],
            'blogs.index'           => ['Blog', 'blog'],
        ],
        'Team' => [
            'departments.index' => ['Departments & roles', 'users'],
        ],
    ],
];

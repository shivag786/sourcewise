<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Blog, CaseStudy, Lead, ComparisonRow, Department, Faq, Guarantee, Role, SecurityItem, Service, Spotlight, Step, SuccessStory, Testimonial};

class DashboardController extends Controller
{
    public function index()
    {
        // [label, count, route, icon]
        $sections = [
            ['New enquiries',    Lead::where('status', 'new')->count(), 'leads.index', 'inbox'],
            ['Services',         Service::count(),       'services.index',        'grid'],
            ['Spotlights',       Spotlight::count(),     'spotlights.index',      'star'],
            ['Case studies',     CaseStudy::count(),     'case-studies.index',    'briefcase'],
            ['Success stories',  SuccessStory::count(),  'success-stories.index', 'star'],
            ['Steps',            Step::count(),          'steps.index',           'steps'],
            ['Guarantees',       Guarantee::count(),     'guarantees.index',      'badge'],
            ['Comparison rows',  ComparisonRow::count(), 'comparison-rows.index', 'table'],
            ['Security items',   SecurityItem::count(),  'security-items.index',  'lock'],
            ['FAQs',             Faq::count(),           'faqs.index',            'help'],
            ['Testimonials',     Testimonial::count(),   'testimonials.index',    'quote'],
            ['Blog posts',       Blog::count(),          'blogs.index',           'blog'],
            ['Departments',      Department::count(),    'departments.index',     'users'],
            ['Roles',            Role::count(),          'departments.index',     'users'],
        ];

        $recentLeads = Lead::latest()->take(5)->get();

        return view('admin.dashboard', compact('sections', 'recentLeads'));
    }
}

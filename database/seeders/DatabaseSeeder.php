<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\CaseStudy;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $this->seedServices();
        $this->seedFirmProfile();
        $this->seedCaseStudies();
        $this->seedBlog();
    }

    private function seedSettings(): void
    {
        $settings = [
            ['group' => 'general', 'key' => 'firm_name', 'label' => 'Firm Name', 'value' => 'Law Firm Associates', 'type' => 'text', 'sort_order' => 1],
            ['group' => 'general', 'key' => 'brand_mark_text', 'label' => 'Fallback Brand Mark Text', 'value' => 'LA', 'type' => 'text', 'sort_order' => 2],
            ['group' => 'general', 'key' => 'logo', 'label' => 'Website Logo', 'value' => '', 'type' => 'image', 'sort_order' => 3],
            ['group' => 'general', 'key' => 'favicon', 'label' => 'Browser Favicon', 'value' => '', 'type' => 'image', 'sort_order' => 4],
            ['group' => 'appearance', 'key' => 'theme_preset', 'label' => 'Website Theme Preset', 'value' => 'royal_navy_gold', 'type' => 'theme', 'sort_order' => 19],
            ['group' => 'contact', 'key' => 'phone', 'label' => 'Phone', 'value' => '+92 300 0000000', 'type' => 'phone', 'sort_order' => 10],
            ['group' => 'contact', 'key' => 'whatsapp', 'label' => 'WhatsApp Number', 'value' => '923000000000', 'type' => 'phone', 'sort_order' => 11],
            ['group' => 'contact', 'key' => 'email', 'label' => 'Email', 'value' => 'info@example.com', 'type' => 'email', 'sort_order' => 12],
            ['group' => 'contact', 'key' => 'address', 'label' => 'Address', 'value' => 'Lahore, Pakistan', 'type' => 'textarea', 'sort_order' => 13],
            ['group' => 'appearance', 'key' => 'primary_color', 'label' => 'Advanced Primary Color', 'value' => '#07182f', 'type' => 'color', 'sort_order' => 20],
            ['group' => 'appearance', 'key' => 'secondary_color', 'label' => 'Advanced Secondary Color', 'value' => '#0e2a52', 'type' => 'color', 'sort_order' => 21],
            ['group' => 'appearance', 'key' => 'accent_color', 'label' => 'Advanced Accent Color', 'value' => '#b9852b', 'type' => 'color', 'sort_order' => 22],
            ['group' => 'appearance', 'key' => 'font_family', 'label' => 'Website Font Style', 'value' => 'Professional Sans', 'type' => 'font', 'sort_order' => 23],
            ['group' => 'homepage', 'key' => 'hero_eyebrow', 'label' => 'Hero Eyebrow', 'value' => 'Corporate Legal • Tax • Registration • Compliance', 'type' => 'text', 'sort_order' => 30],
            ['group' => 'homepage', 'key' => 'hero_title', 'label' => 'Hero Title', 'value' => 'Trusted legal, tax and corporate advisory for growing businesses', 'type' => 'textarea', 'sort_order' => 31],
            ['group' => 'homepage', 'key' => 'hero_subtitle', 'label' => 'Hero Subtitle', 'value' => 'We help individuals, startups, and companies handle registrations, tax compliance, intellectual property protection, and corporate legal matters with clarity and confidence.', 'type' => 'textarea', 'sort_order' => 32],
            ['group' => 'homepage', 'key' => 'hero_card_title', 'label' => 'Hero Card Title', 'value' => 'Why clients choose us', 'type' => 'text', 'sort_order' => 33],
            ['group' => 'homepage', 'key' => 'hero_card_points', 'label' => 'Hero Card Points', 'value' => "Tax, registration and corporate advisory under one roof\nService pages are fully CMS-controlled\nPrivate lead inbox with admin follow-up notes\nResponsive client experience across all screen sizes", 'type' => 'textarea', 'sort_order' => 34],
            ['group' => 'homepage', 'key' => 'services_heading', 'label' => 'Homepage Services Heading', 'value' => 'Legal and corporate support managed through CMS', 'type' => 'text', 'sort_order' => 35],
            ['group' => 'homepage', 'key' => 'services_intro', 'label' => 'Homepage Services Intro', 'value' => 'Publish services, assign categories, add complete details, requirements, process steps, FAQs, images and SEO data anytime.', 'type' => 'textarea', 'sort_order' => 36],
            ['group' => 'homepage', 'key' => 'hero_primary_button', 'label' => 'Hero Primary Button Label', 'value' => 'Request Consultation', 'type' => 'text', 'sort_order' => 37],
            ['group' => 'homepage', 'key' => 'hero_secondary_button', 'label' => 'Hero Secondary Button Label', 'value' => 'Explore Services', 'type' => 'text', 'sort_order' => 38],
            ['group' => 'homepage', 'key' => 'search_placeholder', 'label' => 'Global Search Placeholder', 'value' => 'Search services, tax, NTN, PSEB, IP...', 'type' => 'text', 'sort_order' => 38],
            ['group' => 'homepage', 'key' => 'highlight_badge', 'label' => 'Vibrant Highlight Badge', 'value' => 'Priority Desk', 'type' => 'text', 'sort_order' => 38],
            ['group' => 'homepage', 'key' => 'highlight_title', 'label' => 'Vibrant Highlight Title', 'value' => 'Fast-track registrations, tax, and corporate compliance support', 'type' => 'textarea', 'sort_order' => 38],
            ['group' => 'homepage', 'key' => 'highlight_text', 'label' => 'Vibrant Highlight Text', 'value' => 'Prominent service guidance, private lead handling, and CMS-managed content for every practice area.', 'type' => 'textarea', 'sort_order' => 38],
            ['group' => 'services', 'key' => 'services_page_title', 'label' => 'Services Page Title', 'value' => 'Complete Legal, Tax & Corporate Services', 'type' => 'text', 'sort_order' => 60],
            ['group' => 'services', 'key' => 'services_page_intro', 'label' => 'Services Page Intro', 'value' => 'Every published service opens its own detailed CMS-controlled page with process, requirements, FAQs, SEO, and consultation CTA.', 'type' => 'textarea', 'sort_order' => 61],
            ['group' => 'services', 'key' => 'search_page_title', 'label' => 'Search Page Title', 'value' => 'Find services, guidance, and practice areas', 'type' => 'text', 'sort_order' => 62],
            ['group' => 'services', 'key' => 'search_page_intro', 'label' => 'Search Page Intro', 'value' => 'Search is rate-limited and uses safe Eloquent queries. Results focus on published services first, then categories, insights, and public case studies.', 'type' => 'textarea', 'sort_order' => 63],
            ['group' => 'homepage', 'key' => 'practice_eyebrow', 'label' => 'Practice Areas Eyebrow', 'value' => 'Practice Areas', 'type' => 'text', 'sort_order' => 39],
            ['group' => 'homepage', 'key' => 'practice_heading', 'label' => 'Practice Areas Heading', 'value' => 'Organized service categories for quick navigation', 'type' => 'text', 'sort_order' => 40],
            ['group' => 'homepage', 'key' => 'practice_intro', 'label' => 'Practice Areas Intro', 'value' => 'Service categories automatically power the homepage, service index, dropdown menu and sitemap.', 'type' => 'textarea', 'sort_order' => 41],
            ['group' => 'homepage', 'key' => 'process_eyebrow', 'label' => 'Process Eyebrow', 'value' => 'How it works', 'type' => 'text', 'sort_order' => 42],
            ['group' => 'homepage', 'key' => 'process_heading', 'label' => 'Process Heading', 'value' => 'Simple client journey, controlled by admin content', 'type' => 'text', 'sort_order' => 43],
            ['group' => 'homepage', 'key' => 'process_step_1_title', 'label' => 'Process Step 1 Title', 'value' => 'Inquiry', 'type' => 'text', 'sort_order' => 43],
            ['group' => 'homepage', 'key' => 'process_step_1_text', 'label' => 'Process Step 1 Text', 'value' => 'Client submits a validated consultation request through the secure contact form.', 'type' => 'textarea', 'sort_order' => 43],
            ['group' => 'homepage', 'key' => 'process_step_2_title', 'label' => 'Process Step 2 Title', 'value' => 'Review', 'type' => 'text', 'sort_order' => 43],
            ['group' => 'homepage', 'key' => 'process_step_2_text', 'label' => 'Process Step 2 Text', 'value' => 'Admin reviews the lead, status, service interest and internal notes privately.', 'type' => 'textarea', 'sort_order' => 43],
            ['group' => 'homepage', 'key' => 'process_step_3_title', 'label' => 'Process Step 3 Title', 'value' => 'Guidance', 'type' => 'text', 'sort_order' => 43],
            ['group' => 'homepage', 'key' => 'process_step_3_text', 'label' => 'Process Step 3 Text', 'value' => 'The team shares requirements, documents, process steps and timeline.', 'type' => 'textarea', 'sort_order' => 43],
            ['group' => 'homepage', 'key' => 'process_step_4_title', 'label' => 'Process Step 4 Title', 'value' => 'Completion', 'type' => 'text', 'sort_order' => 43],
            ['group' => 'homepage', 'key' => 'process_step_4_text', 'label' => 'Process Step 4 Text', 'value' => 'The matter is tracked as contacted or closed with confidential follow-up notes.', 'type' => 'textarea', 'sort_order' => 43],
            ['group' => 'homepage', 'key' => 'team_heading', 'label' => 'Homepage Team Heading', 'value' => 'People behind the advisory practice', 'type' => 'text', 'sort_order' => 45],
            ['group' => 'homepage', 'key' => 'case_studies_heading', 'label' => 'Homepage Case Studies Heading', 'value' => 'Confidential success highlights', 'type' => 'text', 'sort_order' => 46],
            ['group' => 'homepage', 'key' => 'insights_heading', 'label' => 'Homepage Insights Heading', 'value' => 'Latest legal and compliance posts', 'type' => 'text', 'sort_order' => 47],
            ['group' => 'homepage', 'key' => 'testimonials_heading', 'label' => 'Homepage Testimonials Heading', 'value' => 'Client feedback', 'type' => 'text', 'sort_order' => 48],
            ['group' => 'homepage', 'key' => 'about_eyebrow', 'label' => 'About Page Eyebrow', 'value' => 'About the Firm', 'type' => 'text', 'sort_order' => 40],
            ['group' => 'homepage', 'key' => 'about_title', 'label' => 'About Page Title', 'value' => 'Practical legal, tax, and corporate advisory with a compliance-first approach.', 'type' => 'textarea', 'sort_order' => 41],
            ['group' => 'homepage', 'key' => 'about_intro', 'label' => 'About Page Intro', 'value' => 'Update the firm profile, achievements, team, services, blogs, and consultation leads from the admin panel without developer dependency.', 'type' => 'textarea', 'sort_order' => 42],
            ['group' => 'homepage', 'key' => 'about_content_heading', 'label' => 'About Content Heading', 'value' => 'Our Advisory Philosophy', 'type' => 'text', 'sort_order' => 43],
            ['group' => 'homepage', 'key' => 'about_content', 'label' => 'About Content Body', 'value' => '<p>We focus on clarity, process discipline, documentation quality, and long-term compliance. Whether the matter relates to registration, tax, corporate documentation, PSEB, intellectual property, or business advisory, the aim is to guide clients through a structured and professional process.</p><p>For confidentiality, public case studies should be published in anonymized form unless the client has approved disclosure.</p>', 'type' => 'textarea', 'sort_order' => 44],
            ['group' => 'cta', 'key' => 'header_cta_label', 'label' => 'Header Button Label', 'value' => 'Get Consultation', 'type' => 'text', 'sort_order' => 50],
            ['group' => 'cta', 'key' => 'cta_eyebrow', 'label' => 'CTA Eyebrow', 'value' => 'Confidential Consultation', 'type' => 'text', 'sort_order' => 51],
            ['group' => 'cta', 'key' => 'cta_title', 'label' => 'CTA Title', 'value' => 'Need legal, tax, registration, or compliance support?', 'type' => 'textarea', 'sort_order' => 52],
            ['group' => 'cta', 'key' => 'cta_text', 'label' => 'CTA Text', 'value' => 'Send a secure inquiry. Your message is saved inside the private admin CMS for professional follow-up.', 'type' => 'textarea', 'sort_order' => 53],
            ['group' => 'cta', 'key' => 'cta_button_label', 'label' => 'CTA Button Label', 'value' => 'Request a Quote', 'type' => 'text', 'sort_order' => 54],
            ['group' => 'contact', 'key' => 'contact_page_title', 'label' => 'Contact Page Title', 'value' => 'Request a Quote', 'type' => 'text', 'sort_order' => 55],
            ['group' => 'contact', 'key' => 'contact_page_intro', 'label' => 'Contact Page Intro', 'value' => 'Your inquiry is validated, rate-limited, and saved inside the confidential Filament admin lead inbox.', 'type' => 'textarea', 'sort_order' => 56],
            ['group' => 'contact', 'key' => 'contact_sidebar_title', 'label' => 'Contact Sidebar Title', 'value' => 'What happens next?', 'type' => 'text', 'sort_order' => 57],
            ['group' => 'contact', 'key' => 'contact_sidebar_text', 'label' => 'Contact Sidebar Text', 'value' => 'The lead appears in the admin panel as a confidential message. The team can track it as new, contacted, or closed and keep private internal notes.', 'type' => 'textarea', 'sort_order' => 58],
            ['group' => 'footer', 'key' => 'footer_description', 'label' => 'Footer Description', 'value' => 'Professional legal, tax, corporate registration, compliance, intellectual property, and business advisory support.', 'type' => 'textarea', 'sort_order' => 70],
            ['group' => 'seo', 'key' => 'meta_description', 'label' => 'Default SEO Description', 'value' => 'Professional legal, tax, company registration, intellectual property, compliance and business advisory services.', 'type' => 'textarea', 'sort_order' => 90],
            ['group' => 'legal', 'key' => 'privacy_intro', 'label' => 'Privacy Page Intro', 'value' => 'This privacy policy explains how consultation inquiries and website information are handled.', 'type' => 'textarea', 'sort_order' => 100],
            ['group' => 'legal', 'key' => 'privacy_title', 'label' => 'Privacy Page Title', 'value' => 'Privacy Policy', 'type' => 'text', 'sort_order' => 99],
            ['group' => 'legal', 'key' => 'privacy_content', 'label' => 'Privacy Page Content', 'value' => '<h2>Information collected</h2><p>The website may collect your name, phone, email, service interest and message when you submit the contact form. Basic technical data such as IP address, user agent and referrer may be stored to protect the form from spam and misuse.</p><h2>How information is used</h2><p>Submitted information is used only to respond to consultation requests, manage follow-up, and maintain internal records inside the secure admin CMS.</p><h2>Confidential documents</h2><p>Do not submit highly sensitive documents through the public form. The firm should request sensitive documents through a secure channel after initial consultation.</p><h2>Access control</h2><p>Contact messages are available only to authorized admin users. Admin pages are not cached and are protected by login authentication.</p>', 'type' => 'textarea', 'sort_order' => 101],
            ['group' => 'legal', 'key' => 'terms_title', 'label' => 'Terms Page Title', 'value' => 'Terms of Use', 'type' => 'text', 'sort_order' => 102],
            ['group' => 'legal', 'key' => 'terms_intro', 'label' => 'Terms Page Intro', 'value' => 'Use of this website is subject to the following general terms.', 'type' => 'textarea', 'sort_order' => 103],
            ['group' => 'legal', 'key' => 'terms_content', 'label' => 'Terms Page Content', 'value' => '<h2>General information</h2><p>Website content is provided for general guidance about legal, tax, registration, compliance and advisory services.</p><h2>No automatic engagement</h2><p>Submitting a form does not automatically create a client relationship. The firm will review the inquiry and respond with appropriate next steps.</p><h2>Accuracy of information</h2><p>Visitors should provide accurate information when requesting consultation. The firm may request additional details before giving formal guidance.</p><h2>Website changes</h2><p>The firm may update website content, service pages, policies and contact information through the admin CMS at any time.</p>', 'type' => 'textarea', 'sort_order' => 104],
            ['group' => 'legal', 'key' => 'disclaimer_title', 'label' => 'Disclaimer Page Title', 'value' => 'Professional Disclaimer', 'type' => 'text', 'sort_order' => 105],
            ['group' => 'legal', 'key' => 'disclaimer_intro', 'label' => 'Disclaimer Page Intro', 'value' => 'This website provides general information and service descriptions.', 'type' => 'textarea', 'sort_order' => 106],
            ['group' => 'legal', 'key' => 'disclaimer_content', 'label' => 'Disclaimer Page Content', 'value' => '<h2>Not legal advice by itself</h2><p>Information on this website is general in nature and should not be treated as complete legal, tax or regulatory advice for a specific matter.</p><h2>Professional review required</h2><p>Each matter depends on facts, documents, timelines and applicable authority requirements. Formal advice should be provided after professional review.</p><h2>Confidentiality</h2><p>Publicly visible case studies and success highlights should be anonymized unless the client has approved disclosure.</p>', 'type' => 'textarea', 'sort_order' => 107],
        ];

        foreach ($settings as $setting) {
            SiteSetting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }

    private function seedServices(): void
    {
        $data = [
            'Tax Services' => [
                'description' => 'Tax registration, return filing, filer support, sales tax, and related compliance services.',
                'services' => ['NTN Registration', 'Become a Filer', 'Income Tax Return Filing', 'Sales Tax Registration / Return', 'Other Tax Services'],
            ],
            'Business Registration' => [
                'description' => 'Business setup and registration support for individuals, firms, and companies.',
                'services' => ['Sole Proprietor Registration', 'Partnership / AOP Registration', 'SECP Company Registration', 'Chamber of Commerce & Industry Membership'],
            ],
            'Corporate & Compliance' => [
                'description' => 'Corporate documentation, regulatory compliance, and business advisory services.',
                'services' => ['Company Law Services', 'Corporate Compliance Advisory', 'PSW Registration', 'PRA / KPRA / SRB / BRA Return'],
            ],
            'Technology & PSEB' => [
                'description' => 'PSEB, IT export, software company registration, and digital compliance support.',
                'services' => ['PSEB Registration', 'IT Company Compliance', 'Digital Invoice & POS Advisory'],
            ],
            'Intellectual Property' => [
                'description' => 'Trademark, copyright, brand protection, and intellectual property advisory.',
                'services' => ['Trademark Registration', 'Copyright Advisory', 'Brand Protection Support'],
            ],
            'Accounting & Advisory' => [
                'description' => 'Bookkeeping, accounting, financial records, and business advisory services.',
                'services' => ['Accounting & Bookkeeping Services', 'Business Advisory', 'Financial Documentation Support'],
            ],
        ];

        $categoryOrder = 1;
        foreach ($data as $categoryName => $categoryData) {
            $category = ServiceCategory::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                [
                    'name' => $categoryName,
                    'description' => $categoryData['description'],
                    'sort_order' => $categoryOrder,
                    'is_active' => true,
                ]
            );

            $serviceOrder = 1;
            foreach ($categoryData['services'] as $serviceTitle) {
                Service::firstOrCreate(
                    ['slug' => Str::slug($serviceTitle)],
                    [
                        'service_category_id' => $category->id,
                        'title' => $serviceTitle,
                        'short_description' => $serviceTitle . ' service with professional document guidance, process support, and compliance-focused execution.',
                        'content' => '<p>Our team provides structured guidance for ' . e(strtolower($serviceTitle)) . ', including document review, process planning, submission support, and compliance follow-up.</p>',
                        'requirements' => '<ul><li>Valid CNIC or registration details</li><li>Business or personal information relevant to the service</li><li>Supporting documents after initial assessment</li><li>Authorization details where required</li></ul>',
                        'process_steps' => '<ol><li>Initial consultation and requirement check</li><li>Document checklist and preparation guidance</li><li>Filing, registration, or compliance support</li><li>Follow-up and completion guidance</li></ol>',
                        'faqs' => '<h3>How long does it take?</h3><p>The timeline depends on the service type, documents, and authority response.</p><h3>Can the process be handled remotely?</h3><p>Most initial guidance and document review can be managed online.</p>',
                        'confidentiality_note' => 'Your information is handled confidentially. Do not send sensitive documents through public forms unless requested through a secure channel.',
                        'meta_title' => $serviceTitle . ' Services',
                        'meta_description' => 'Professional ' . strtolower($serviceTitle) . ' support for individuals, businesses and companies.',
                        'sort_order' => $serviceOrder,
                        'is_featured' => $serviceOrder <= 2,
                        'status' => 'published',
                        'published_at' => now(),
                    ]
                );
                $serviceOrder++;
            }
            $categoryOrder++;
        }
    }

    private function seedFirmProfile(): void
    {
        Achievement::firstOrCreate(['title' => 'Client Matters Supported'], ['metric' => '500+', 'description' => 'Registrations, tax, compliance and advisory matters handled.', 'sort_order' => 1, 'is_active' => true]);
        Achievement::firstOrCreate(['title' => 'Years of Experience'], ['metric' => '10+', 'description' => 'Practical experience in corporate, tax and compliance advisory.', 'sort_order' => 2, 'is_active' => true]);
        Achievement::firstOrCreate(['title' => 'Service Categories'], ['metric' => '25+', 'description' => 'Broad range of legal, tax and business registration services.', 'sort_order' => 3, 'is_active' => true]);
        Achievement::firstOrCreate(['title' => 'Compliance Focus'], ['metric' => '100%', 'description' => 'Structured process and documentation-focused service delivery.', 'sort_order' => 4, 'is_active' => true]);

        TeamMember::firstOrCreate(['name' => 'Managing Partner'], [
            'designation' => 'Corporate, Tax & Legal Consultant',
            'bio' => 'Experienced consultant leading corporate registration, tax compliance, business advisory, and legal-support matters for individuals and companies.',
            'sort_order' => 1,
            'is_featured' => true,
            'is_active' => true,
        ]);

        Testimonial::firstOrCreate(['client_name' => 'Corporate Client'], [
            'client_title' => 'Business Registration Client',
            'content' => 'The team handled our registration and compliance process professionally and guided us clearly at every step.',
            'rating' => 5,
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }


    private function seedCaseStudies(): void
    {
        $service = Service::query()->where('slug', 'secp-company-registration')->first()
            ?? Service::query()->where('slug', 'ntn-registration')->first();

        CaseStudy::firstOrCreate(['slug' => 'anonymous-company-registration-compliance-support'], [
            'service_id' => $service?->id,
            'title' => 'Anonymous Company Registration & Compliance Support',
            'client_name' => null,
            'is_anonymous' => true,
            'summary' => 'A business client needed structured registration and compliance guidance while keeping identity private on the public website.',
            'content' => '<p>The matter involved initial requirement review, document checklist preparation, registration guidance, and compliance follow-up. The case study is intentionally anonymized to protect client confidentiality.</p><ul><li>Requirement assessment completed</li><li>Documentation checklist prepared</li><li>Registration process guided</li><li>Compliance follow-up organized</li></ul>',
            'outcome' => 'Registration and compliance process organized',
            'meta_title' => 'Company Registration Case Study',
            'meta_description' => 'Anonymized company registration and compliance support case study.',
            'sort_order' => 1,
            'is_featured' => true,
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    private function seedBlog(): void
    {
        $category = PostCategory::firstOrCreate(['slug' => 'legal-updates'], [
            'name' => 'Legal Updates',
            'description' => 'Tax, registration and compliance guidance.',
            'is_active' => true,
        ]);

        Post::firstOrCreate(['slug' => 'why-business-registration-matters'], [
            'post_category_id' => $category->id,
            'title' => 'Why Business Registration Matters',
            'excerpt' => 'A registered business builds trust, supports compliance, and creates a stronger foundation for growth.',
            'content' => '<p>Business registration gives your company a formal identity, supports tax and banking processes, and helps establish credibility with clients, vendors and regulators.</p>',
            'meta_title' => 'Why Business Registration Matters',
            'meta_description' => 'Learn why business registration is important for credibility, compliance and growth.',
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}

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
            ['group' => 'contact', 'key' => 'phone', 'label' => 'Phone', 'value' => '+92 300 0000000', 'type' => 'phone', 'sort_order' => 10],
            ['group' => 'contact', 'key' => 'whatsapp', 'label' => 'WhatsApp Number', 'value' => '923000000000', 'type' => 'phone', 'sort_order' => 11],
            ['group' => 'contact', 'key' => 'email', 'label' => 'Email', 'value' => 'info@example.com', 'type' => 'email', 'sort_order' => 12],
            ['group' => 'contact', 'key' => 'address', 'label' => 'Address', 'value' => 'Lahore, Pakistan', 'type' => 'textarea', 'sort_order' => 13],
            ['group' => 'appearance', 'key' => 'primary_color', 'label' => 'Primary Color', 'value' => '#07182f', 'type' => 'color', 'sort_order' => 20],
            ['group' => 'appearance', 'key' => 'secondary_color', 'label' => 'Secondary Color', 'value' => '#0e2a52', 'type' => 'color', 'sort_order' => 21],
            ['group' => 'appearance', 'key' => 'accent_color', 'label' => 'Accent Color', 'value' => '#b9852b', 'type' => 'color', 'sort_order' => 22],
            ['group' => 'appearance', 'key' => 'font_family', 'label' => 'Website Font Style', 'value' => 'Inter', 'type' => 'font', 'sort_order' => 23],
            ['group' => 'homepage', 'key' => 'hero_eyebrow', 'label' => 'Hero Eyebrow', 'value' => 'Corporate Legal • Tax • Registration • Compliance', 'type' => 'text', 'sort_order' => 30],
            ['group' => 'homepage', 'key' => 'hero_title', 'label' => 'Hero Title', 'value' => 'Trusted legal, tax and corporate advisory for growing businesses', 'type' => 'textarea', 'sort_order' => 31],
            ['group' => 'homepage', 'key' => 'hero_subtitle', 'label' => 'Hero Subtitle', 'value' => 'We help individuals, startups, and companies handle registrations, tax compliance, intellectual property protection, and corporate legal matters with clarity and confidence.', 'type' => 'textarea', 'sort_order' => 32],
            ['group' => 'homepage', 'key' => 'hero_card_title', 'label' => 'Hero Card Title', 'value' => 'Why clients choose us', 'type' => 'text', 'sort_order' => 33],
            ['group' => 'homepage', 'key' => 'hero_card_points', 'label' => 'Hero Card Points', 'value' => "Tax, registration and corporate advisory under one roof\nService pages are fully CMS-controlled\nPrivate lead inbox with admin follow-up notes\nResponsive client experience across all screen sizes", 'type' => 'textarea', 'sort_order' => 34],
            ['group' => 'homepage', 'key' => 'services_heading', 'label' => 'Homepage Services Heading', 'value' => 'Legal and corporate support managed through CMS', 'type' => 'text', 'sort_order' => 35],
            ['group' => 'homepage', 'key' => 'services_intro', 'label' => 'Homepage Services Intro', 'value' => 'Publish services, assign categories, add complete details, requirements, process steps, FAQs, images and SEO data anytime.', 'type' => 'textarea', 'sort_order' => 36],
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
            ['group' => 'footer', 'key' => 'footer_description', 'label' => 'Footer Description', 'value' => 'Professional legal, tax, corporate registration, compliance, intellectual property, and business advisory support.', 'type' => 'textarea', 'sort_order' => 70],
            ['group' => 'seo', 'key' => 'meta_description', 'label' => 'Default SEO Description', 'value' => 'Professional legal, tax, company registration, intellectual property, compliance and business advisory services.', 'type' => 'textarea', 'sort_order' => 90],
            ['group' => 'legal', 'key' => 'privacy_intro', 'label' => 'Privacy Page Intro', 'value' => 'This privacy policy explains how consultation inquiries and website information are handled.', 'type' => 'textarea', 'sort_order' => 100],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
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
            $category = ServiceCategory::updateOrCreate(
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
                Service::updateOrCreate(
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
        Achievement::updateOrCreate(['title' => 'Client Matters Supported'], ['metric' => '500+', 'description' => 'Registrations, tax, compliance and advisory matters handled.', 'sort_order' => 1, 'is_active' => true]);
        Achievement::updateOrCreate(['title' => 'Years of Experience'], ['metric' => '10+', 'description' => 'Practical experience in corporate, tax and compliance advisory.', 'sort_order' => 2, 'is_active' => true]);
        Achievement::updateOrCreate(['title' => 'Service Categories'], ['metric' => '25+', 'description' => 'Broad range of legal, tax and business registration services.', 'sort_order' => 3, 'is_active' => true]);
        Achievement::updateOrCreate(['title' => 'Compliance Focus'], ['metric' => '100%', 'description' => 'Structured process and documentation-focused service delivery.', 'sort_order' => 4, 'is_active' => true]);

        TeamMember::updateOrCreate(['name' => 'Managing Partner'], [
            'designation' => 'Corporate, Tax & Legal Consultant',
            'bio' => 'Experienced consultant leading corporate registration, tax compliance, business advisory, and legal-support matters for individuals and companies.',
            'sort_order' => 1,
            'is_featured' => true,
            'is_active' => true,
        ]);

        Testimonial::updateOrCreate(['client_name' => 'Corporate Client'], [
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

        CaseStudy::updateOrCreate(['slug' => 'anonymous-company-registration-compliance-support'], [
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
        $category = PostCategory::updateOrCreate(['slug' => 'legal-updates'], [
            'name' => 'Legal Updates',
            'description' => 'Tax, registration and compliance guidance.',
            'is_active' => true,
        ]);

        Post::updateOrCreate(['slug' => 'why-business-registration-matters'], [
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

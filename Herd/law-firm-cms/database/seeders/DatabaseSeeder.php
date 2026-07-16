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
            ['general', 'firm_name', 'Firm Name', 'Quick Legal Corporation', 'text', 1],
            ['general', 'brand_mark_text', 'Fallback Brand Mark Text', 'QLC', 'text', 2],
            ['general', 'logo', 'Website Logo', '', 'image', 3],
            ['general', 'favicon', 'Browser Favicon', '', 'image', 4],
            ['appearance', 'theme_preset', 'Website Theme Preset', 'royal_navy_gold', 'theme', 19],
            ['appearance', 'primary_color', 'Advanced Primary Color', '#07182f', 'color', 20],
            ['appearance', 'secondary_color', 'Advanced Secondary Color', '#0e2a52', 'color', 21],
            ['appearance', 'accent_color', 'Advanced Accent Color', '#b9852b', 'color', 22],
            ['appearance', 'font_family', 'Website Font Style', 'Professional Sans', 'font', 23],
            ['contact', 'phone', 'Phone', '+92 300 0000000', 'phone', 10],
            ['contact', 'whatsapp', 'WhatsApp Number', '923000000000', 'phone', 11],
            ['contact', 'email', 'Email', 'info@quicklegal.example', 'email', 12],
            ['contact', 'address', 'Address', 'Pakistan', 'textarea', 13],
            ['homepage', 'hero_eyebrow', 'Hero Eyebrow', 'Quick Legal • Tax • SECP • PSEB • IP', 'text', 30],
            ['homepage', 'hero_title', 'Hero Title', 'Fast, professional corporate legal and tax solutions in Pakistan', 'textarea', 31],
            ['homepage', 'hero_subtitle', 'Hero Subtitle', 'Quick Legal Corporation helps individuals, startups, software houses, import/export businesses and companies manage registrations, tax compliance, corporate documentation, intellectual property and business advisory with clear process guidance.', 'textarea', 32],
            ['homepage', 'hero_card_title', 'Hero Card Title', 'Built for quick client decisions', 'text', 33],
            ['homepage', 'hero_card_points', 'Hero Card Points', "NTN, filer, tax return, SECP, PSEB and IP services in one place\nEvery service opens a complete CMS-managed landing page\nSecure consultation form with private admin lead workflow\nTheme, logo, pages, services, blogs and legal text controlled from admin", 'textarea', 34],
            ['homepage', 'services_heading', 'Homepage Services Heading', 'High-demand services clients search for every day', 'text', 35],
            ['homepage', 'services_intro', 'Homepage Services Intro', 'Publish service pages with overview, documents, process, timeline, FAQs, SEO title and consultation CTA. The website stays useful for visitors and manageable for the admin team.', 'textarea', 36],
            ['homepage', 'hero_primary_button', 'Hero Primary Button Label', 'Start Consultation', 'text', 37],
            ['homepage', 'hero_secondary_button', 'Hero Secondary Button Label', 'View Services', 'text', 38],
            ['homepage', 'search_placeholder', 'Global Search Placeholder', 'Search NTN, tax return, SECP, PSEB, trademark...', 'text', 39],
            ['homepage', 'highlight_badge', 'Vibrant Highlight Badge', 'Quick Service Desk', 'text', 40],
            ['homepage', 'highlight_title', 'Vibrant Highlight Title', 'From business registration to compliance follow-up — guided step by step', 'textarea', 41],
            ['homepage', 'highlight_text', 'Vibrant Highlight Text', 'A prominent client-first flow, secure lead capture and admin-managed content help visitors understand services quickly and contact with confidence.', 'textarea', 42],
            ['homepage', 'practice_eyebrow', 'Practice Areas Eyebrow', 'Practice Areas', 'text', 43],
            ['homepage', 'practice_heading', 'Practice Areas Heading', 'Structured categories for tax, registration, compliance, PSEB and IP', 'text', 44],
            ['homepage', 'practice_intro', 'Practice Areas Intro', 'Categories automatically power the homepage, services index, navigation dropdown, search and sitemap.', 'textarea', 45],
            ['homepage', 'process_eyebrow', 'Process Eyebrow', 'How it works', 'text', 46],
            ['homepage', 'process_heading', 'Process Heading', 'A simple and professional client journey', 'text', 47],
            ['homepage', 'process_step_1_title', 'Process Step 1 Title', 'Share Requirement', 'text', 48],
            ['homepage', 'process_step_1_text', 'Process Step 1 Text', 'Client submits a secure inquiry with phone, service interest and basic details.', 'textarea', 49],
            ['homepage', 'process_step_2_title', 'Process Step 2 Title', 'Document Check', 'text', 50],
            ['homepage', 'process_step_2_text', 'Process Step 2 Text', 'Team reviews the matter and shares the required document checklist and process scope.', 'textarea', 51],
            ['homepage', 'process_step_3_title', 'Process Step 3 Title', 'Filing / Registration', 'text', 52],
            ['homepage', 'process_step_3_text', 'Process Step 3 Text', 'The relevant filing, registration, return, application or documentation process is handled with follow-up.', 'textarea', 53],
            ['homepage', 'process_step_4_title', 'Process Step 4 Title', 'Compliance Support', 'text', 54],
            ['homepage', 'process_step_4_text', 'Process Step 4 Text', 'The client receives completion guidance, next-step reminders and ongoing compliance support when needed.', 'textarea', 55],
            ['homepage', 'team_heading', 'Homepage Team Heading', 'Professional support team', 'text', 56],
            ['homepage', 'case_studies_heading', 'Homepage Case Studies Heading', 'Confidential success highlights', 'text', 57],
            ['homepage', 'insights_heading', 'Homepage Insights Heading', 'Latest tax and corporate insights', 'text', 58],
            ['homepage', 'testimonials_heading', 'Homepage Testimonials Heading', 'Client confidence', 'text', 59],
            ['homepage', 'about_eyebrow', 'About Page Eyebrow', 'About Quick Legal', 'text', 60],
            ['homepage', 'about_title', 'About Page Title', 'Quick legal, tax and corporate services with clear process guidance.', 'textarea', 61],
            ['homepage', 'about_intro', 'About Page Intro', 'Quick Legal Corporation is structured for Pakistan-based corporate, tax and registration needs, while keeping every public page editable from the CMS.', 'textarea', 62],
            ['homepage', 'about_content_heading', 'About Content Heading', 'Our advisory approach', 'text', 63],
            ['homepage', 'about_content', 'About Content Body', '<p>Quick Legal Corporation focuses on practical support for clients who need business registration, NTN, filer support, tax return filing, company documentation, PSEB guidance, trademark support, bookkeeping and compliance advisory.</p><p>The website is designed as a CMS-driven service platform: the admin can update service pages, legal content, themes, contact details, team profile, case studies, blogs and consultation leads without developer dependency.</p><p>All public information is general guidance. Final advice should be given after reviewing client facts, documents, current authority requirements and applicable law.</p>', 'textarea', 64],
            ['services', 'services_page_title', 'Services Page Title', 'Quick Legal, Tax & Corporate Services', 'text', 70],
            ['services', 'services_page_intro', 'Services Page Intro', 'Browse complete service pages for NTN, tax return, sales tax, SECP, PSEB, trademark, accounting and corporate compliance. Each service includes overview, required documents, process, FAQs and consultation CTA.', 'textarea', 71],
            ['services', 'search_page_title', 'Search Page Title', 'Find the right service quickly', 'text', 72],
            ['services', 'search_page_intro', 'Search Page Intro', 'Search published services, practice areas, insights and public case studies. Search requests are rate-limited and use safe Eloquent queries.', 'textarea', 73],
            ['services', 'blog_page_title', 'Blog Page Title', 'Legal, Tax and Corporate Insights', 'text', 74],
            ['services', 'blog_page_intro', 'Blog Page Intro', 'Admin-controlled posts for tax, registration, compliance, business documentation and digital service guidance.', 'textarea', 75],
            ['services', 'case_page_title', 'Case Studies Page Title', 'Confidential Success Highlights', 'text', 76],
            ['services', 'case_page_intro', 'Case Studies Page Intro', 'Publish anonymized success highlights while protecting client identity and confidential details.', 'textarea', 77],
            ['cta', 'header_cta_label', 'Header Button Label', 'Get Consultation', 'text', 80],
            ['cta', 'cta_eyebrow', 'CTA Eyebrow', 'Confidential Consultation', 'text', 81],
            ['cta', 'cta_title', 'CTA Title', 'Need tax, NTN, SECP, PSEB, IP or company support?', 'textarea', 82],
            ['cta', 'cta_text', 'CTA Text', 'Send a secure inquiry. Your message is saved inside the private admin CMS for professional follow-up and lead tracking.', 'textarea', 83],
            ['cta', 'cta_button_label', 'CTA Button Label', 'Request a Quote', 'text', 84],
            ['contact', 'contact_page_title', 'Contact Page Title', 'Start Your Consultation', 'text', 90],
            ['contact', 'contact_page_intro', 'Contact Page Intro', 'Tell us what you need. Your inquiry is validated, rate-limited and saved inside the confidential admin lead inbox.', 'textarea', 91],
            ['contact', 'contact_sidebar_title', 'Contact Sidebar Title', 'What happens next?', 'text', 92],
            ['contact', 'contact_sidebar_text', 'Contact Sidebar Text', 'The admin team reviews your inquiry, marks priority, tracks status and keeps private internal follow-up notes.', 'textarea', 93],
            ['footer', 'footer_description', 'Footer Description', 'Quick Legal Corporation provides professional legal, tax, corporate registration, PSEB, intellectual property, compliance and advisory support across Pakistan.', 'textarea', 100],
            ['seo', 'meta_description', 'Default SEO Description', 'Quick Legal Corporation provides legal, tax, NTN, SECP company registration, PSEB, intellectual property, compliance and business advisory services in Pakistan.', 'textarea', 110],
            ['legal', 'privacy_title', 'Privacy Page Title', 'Privacy Policy', 'text', 120],
            ['legal', 'privacy_intro', 'Privacy Page Intro', 'This privacy policy explains how consultation inquiries and website information are handled.', 'textarea', 121],
            ['legal', 'privacy_content', 'Privacy Page Content', '<h2>Information collected</h2><p>The website may collect your name, phone, email, service interest and message when you submit the contact form. Technical data such as IP address, user agent and referrer may be stored to protect the form from spam and misuse.</p><h2>How information is used</h2><p>Submitted information is used to respond to consultation requests, manage follow-up and maintain internal records inside the secure admin CMS.</p><h2>Confidential documents</h2><p>Do not submit highly sensitive documents through the public form. Sensitive documents should be requested through a secure channel after initial consultation.</p><h2>Access control</h2><p>Contact messages are available only to authorized admin users. Admin pages are not cached and are protected by login authentication.</p>', 'textarea', 122],
            ['legal', 'terms_title', 'Terms Page Title', 'Terms of Use', 'text', 123],
            ['legal', 'terms_intro', 'Terms Page Intro', 'Use of this website is subject to the following general terms.', 'textarea', 124],
            ['legal', 'terms_content', 'Terms Page Content', '<h2>General information</h2><p>Website content is provided for general guidance about legal, tax, registration, compliance and advisory services.</p><h2>No automatic engagement</h2><p>Submitting a form does not automatically create a client relationship. The firm will review the inquiry and respond with appropriate next steps.</p><h2>Accuracy of information</h2><p>Visitors should provide accurate information when requesting consultation. Additional documents or details may be required before formal guidance.</p><h2>Website changes</h2><p>The firm may update website content, service pages, policies and contact information through the admin CMS at any time.</p>', 'textarea', 125],
            ['legal', 'disclaimer_title', 'Disclaimer Page Title', 'Professional Disclaimer', 'text', 126],
            ['legal', 'disclaimer_intro', 'Disclaimer Page Intro', 'This website provides general information and service descriptions.', 'textarea', 127],
            ['legal', 'disclaimer_content', 'Disclaimer Page Content', '<h2>Not legal advice by itself</h2><p>Information on this website is general in nature and should not be treated as complete legal, tax or regulatory advice for a specific matter.</p><h2>Professional review required</h2><p>Each matter depends on facts, documents, timelines and applicable authority requirements. Formal advice should be provided after professional review.</p><h2>Confidentiality</h2><p>Publicly visible case studies and success highlights should be anonymized unless the client has approved disclosure.</p>', 'textarea', 128],
        ];

        foreach ($settings as [$group, $key, $label, $value, $type, $sortOrder]) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'group' => $group,
                    'label' => $label,
                    'value' => $value,
                    'type' => $type,
                    'sort_order' => $sortOrder,
                    'is_public' => true,
                ]
            );
        }
    }

    private function seedServices(): void
    {
        $data = [
            'Tax & FBR Services' => [
                'description' => 'NTN, filer status, income tax returns, sales tax and FBR compliance support for individuals and businesses.',
                'services' => [
                    ['NTN Registration', 'Register NTN for salaried persons, freelancers, sole proprietors, firms and companies with proper profile setup.'],
                    ['Become a Filer / ATL Support', 'Guidance for return submission and active taxpayer list support for eligible individuals and businesses.'],
                    ['Income Tax Return Filing', 'Annual income tax return preparation and filing support based on available income, expenses and records.'],
                    ['Sales Tax Registration', 'Sales tax registration guidance for businesses that need to manage invoice and return obligations.'],
                    ['Sales Tax Return Filing', 'Monthly/periodic sales tax return support with document and invoice review guidance.'],
                    ['Withholding Tax Compliance', 'Support for withholding tax challans, documentation and compliance record organization.'],
                ],
            ],
            'Business & SECP Registration' => [
                'description' => 'Business setup support for sole proprietors, partnerships, private companies, SMCs and memberships.',
                'services' => [
                    ['Sole Proprietor Registration', 'Business registration and tax profile support for individual business owners.'],
                    ['Partnership / AOP Registration', 'Documentation guidance for partnership and association of persons registration matters.'],
                    ['SECP Company Registration', 'Private limited company registration support including name reservation, incorporation documents and follow-up.'],
                    ['Single Member Company Registration', 'Single member company setup support for founders who need a separate corporate structure.'],
                    ['LLP Registration Support', 'Limited liability partnership registration guidance for eligible professional or business setups.'],
                    ['Chamber of Commerce Membership', 'Membership documentation support for businesses that need chamber registration for credibility or trade purposes.'],
                ],
            ],
            'Corporate Compliance' => [
                'description' => 'Corporate documents, board resolutions, annual filings, provincial returns and compliance advisory.',
                'services' => [
                    ['Company Law Services', 'Corporate record, statutory document and company law compliance support.'],
                    ['SECP Annual Filing Support', 'Annual return and statutory filing guidance for companies after incorporation.'],
                    ['Board Resolutions & Corporate Documents', 'Drafting support for resolutions, authority letters and business documents.'],
                    ['Corporate NTN & Bank Documentation', 'Corporate tax profile and bank-account documentation support for registered companies.'],
                    ['PRA / SRB / KPRA / BRA Registration & Returns', 'Provincial sales tax registration and return guidance according to business activity.'],
                    ['PSW Registration Support', 'Pakistan Single Window registration guidance for import/export related business needs.'],
                ],
            ],
            'Technology & PSEB' => [
                'description' => 'PSEB, IT company documentation, software house profile and digital business advisory support.',
                'services' => [
                    ['PSEB Registration', 'PSEB registration guidance for IT companies, software houses and eligible technology businesses.'],
                    ['IT Company Compliance', 'Support for IT service business documentation, profile setup and compliance readiness.'],
                    ['Freelancer Business Documentation', 'Documentation guidance for freelancers who want a structured tax or business profile.'],
                    ['Digital Invoice & POS Advisory', 'Advisory for invoice, POS and digital documentation needs based on business type.'],
                ],
            ],
            'Intellectual Property' => [
                'description' => 'Trademark, copyright, brand protection and IP advisory for businesses and creators.',
                'services' => [
                    ['Trademark Registration', 'Brand name/logo trademark filing support with document checklist and follow-up guidance.'],
                    ['Copyright Advisory', 'General copyright documentation guidance for creative, software, written or design work.'],
                    ['Brand Protection Support', 'Advisory for protecting business names, logos and brand assets through proper documentation.'],
                ],
            ],
            'Accounting & Advisory' => [
                'description' => 'Bookkeeping, financial records, payroll documentation, management reports and business advisory.',
                'services' => [
                    ['Accounting & Bookkeeping Services', 'Monthly bookkeeping, ledger organization and business record support.'],
                    ['Financial Statements Support', 'Financial statement preparation support based on available records and business needs.'],
                    ['Payroll Documentation', 'Payroll records, salary documentation and compliance-oriented record support.'],
                    ['Business Advisory', 'Practical advisory for business structure, documentation, registrations and compliance planning.'],
                    ['Financial Documentation Support', 'Support for organizing financial documents required for registrations, banking and compliance.'],
                ],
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
            foreach ($categoryData['services'] as [$serviceTitle, $shortDescription]) {
                Service::updateOrCreate(
                    ['slug' => Str::slug($serviceTitle)],
                    [
                        'service_category_id' => $category->id,
                        'title' => $serviceTitle,
                        'short_description' => $shortDescription,
                        'content' => $this->serviceOverview($serviceTitle, $categoryName),
                        'requirements' => $this->serviceRequirements($serviceTitle),
                        'process_steps' => $this->serviceProcess($serviceTitle),
                        'faqs' => $this->serviceFaqs($serviceTitle),
                        'confidentiality_note' => 'Client information is handled confidentially inside the authorized admin workflow. Sensitive documents should be shared only through a secure channel after initial consultation.',
                        'meta_title' => $serviceTitle.' | Quick Legal Corporation',
                        'meta_description' => $shortDescription,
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

    private function serviceOverview(string $serviceTitle, string $categoryName): string
    {
        $title = e($serviceTitle);
        $category = e($categoryName);

        return "<p><strong>{$title}</strong> is handled as part of our {$category} practice. The aim is to help clients understand the correct documentation, process flow, filing requirements and follow-up steps before they proceed.</p><p>Quick Legal Corporation keeps the process practical: we review the initial requirement, explain the checklist, organize the information and guide the client through submission or compliance support. Final advice may depend on client facts, documents and current authority requirements.</p><ul><li>Clear requirement review before starting</li><li>Document checklist and preparation guidance</li><li>Filing, registration or compliance support where applicable</li><li>Follow-up notes and completion guidance</li></ul>";
    }

    private function serviceRequirements(string $serviceTitle): string
    {
        return '<ul><li>Applicant CNIC or company/firm registration information</li><li>Active phone number and email for official communication</li><li>Business name, activity, address and ownership details where applicable</li><li>Relevant tax, bank, invoice, utility, rent or business records depending on the matter</li><li>Authorization or supporting documents if a representative is handling the process</li></ul>';
    }

    private function serviceProcess(string $serviceTitle): string
    {
        return '<ol><li><strong>Initial consultation:</strong> understand client requirement and service scope.</li><li><strong>Checklist:</strong> share required documents and missing information.</li><li><strong>Preparation:</strong> organize forms, records and supporting details.</li><li><strong>Submission / filing:</strong> proceed according to the applicable authority or compliance route.</li><li><strong>Follow-up:</strong> guide the client about completion, next steps and future compliance reminders.</li></ol>';
    }

    private function serviceFaqs(string $serviceTitle): string
    {
        return '<h3>Can this service be started online?</h3><p>Most initial consultation and document review can be started online. Some matters may require additional verification, signatures or authority-specific steps.</p><h3>How long does the process take?</h3><p>Timeline depends on service type, document readiness, client response and authority processing. The team explains expected timing after reviewing the matter.</p><h3>Is this information legal advice?</h3><p>Website content is general guidance. Formal advice should be provided after reviewing client-specific facts, documents and current rules.</p>';
    }

    private function seedFirmProfile(): void
    {
        Achievement::updateOrCreate(['title' => 'Client Matters Supported'], ['metric' => '500+', 'description' => 'Registrations, tax, compliance and advisory matters handled.', 'sort_order' => 1, 'is_active' => true]);
        Achievement::updateOrCreate(['title' => 'Core Service Areas'], ['metric' => '30+', 'description' => 'Tax, NTN, SECP, PSEB, IP, accounting and corporate services.', 'sort_order' => 2, 'is_active' => true]);
        Achievement::updateOrCreate(['title' => 'CMS-Controlled Pages'], ['metric' => '100%', 'description' => 'Services, content, themes, contact details and legal pages are admin managed.', 'sort_order' => 3, 'is_active' => true]);
        Achievement::updateOrCreate(['title' => 'Confidential Lead Workflow'], ['metric' => 'Private', 'description' => 'Contact leads are stored inside protected admin screens with status and priority.', 'sort_order' => 4, 'is_active' => true]);

        TeamMember::updateOrCreate(['name' => 'Managing Partner'], [
            'designation' => 'Corporate, Tax & Legal Consultant',
            'bio' => 'Leads Quick Legal Corporation with a focus on corporate registration, tax compliance, business documentation, PSEB guidance, intellectual property and advisory support for Pakistan-based clients.',
            'sort_order' => 1,
            'is_featured' => true,
            'is_active' => true,
        ]);

        Testimonial::updateOrCreate(['client_name' => 'Business Registration Client'], [
            'client_title' => 'Startup Founder',
            'content' => 'The team explained our registration and tax requirements clearly and helped us understand the next compliance steps.',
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
            'summary' => 'A business client needed structured registration, tax profile and compliance guidance while keeping identity private on the public website.',
            'content' => '<p>The matter involved requirement review, document checklist preparation, business registration guidance, tax profile support and compliance follow-up. The case study is intentionally anonymized to protect client confidentiality.</p><ul><li>Requirement assessment completed</li><li>Documentation checklist prepared</li><li>Registration process guided</li><li>Compliance follow-up organized</li></ul>',
            'outcome' => 'Registration and compliance process organized',
            'meta_title' => 'Company Registration Case Study | Quick Legal Corporation',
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
            'title' => 'Why Business Registration Matters in Pakistan',
            'excerpt' => 'A registered business creates a stronger foundation for tax compliance, banking, customer trust and future growth.',
            'content' => '<p>Business registration gives a company or business owner a formal identity. It can support tax profile creation, banking, contracts, vendor onboarding, compliance records and customer confidence.</p><p>The right registration route depends on the owner structure, business activity, growth plan, compliance obligations and documentation readiness.</p>',
            'meta_title' => 'Why Business Registration Matters | Quick Legal Corporation',
            'meta_description' => 'Learn why business registration is important for credibility, compliance and growth.',
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}

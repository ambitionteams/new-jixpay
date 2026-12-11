<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Plan;
use Illuminate\Database\Seeder;

/** Starting catalogue. Every price is editable in Admin → Plans. Re-running only adds what is missing; it never overwrites your edits. */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            ['CRM Software', 'crm', 'product', 'target', 'Ready-made CRM to manage leads, deals and customers.',
                'A configurable, cloud-hosted CRM for sales teams: leads, pipeline, follow-ups, quotations, invoices and reports.', [
                    ['CRM Starter', 'crm-starter', 'For small teams getting organised', 'subscription', 1499, 19, 14990, 190, ['Up to 3 users', 'Unlimited contacts & leads', 'Sales pipeline & tasks', 'Quotations & invoices', 'Email support'], 'Go-live in 3 business days', false],
                    ['CRM Growth', 'crm-growth', 'For growing sales teams', 'subscription', 3999, 49, 39990, 490, ['Up to 10 users', 'Everything in Starter', 'Custom fields & stages', 'Advanced reports & exports', 'Web-form lead capture', 'Priority support'], 'Go-live in 4 business days', true],
                    ['CRM Enterprise', 'crm-enterprise', 'For large and multi-branch teams', 'subscription', 9999, 129, 99990, 1290, ['Up to 50 users', 'Everything in Growth', 'REST API & webhooks', 'Branch-wise access control', 'Dedicated account manager', 'Custom module (1 per year)'], 'Go-live in 5 business days', false],
                    ['CRM Self-Hosted Licence', 'crm-self-hosted', 'Install on your own server', 'one_time', 49999, 699, null, null, ['Lifetime licence for one domain', 'Full installation on your server', '1 year of updates', '1 year of email support', 'Unlimited users'], 'Installed within 5 business days', false],
                ]],
            ['HRMS Software', 'hrms', 'product', 'users', 'HR, attendance, leave and payroll in one system.',
                'A complete HRMS covering employee records, attendance, leave, payroll, appraisals and self-service.', [
                    ['HRMS Starter', 'hrms-starter', 'For small businesses', 'subscription', 2499, 29, 24990, 290, ['Up to 25 employees', 'Employee database', 'Attendance & leave', 'Payroll & payslips', 'Employee self-service', 'Email support'], 'Go-live in 4 business days', false],
                    ['HRMS Business', 'hrms-business', 'For established companies', 'subscription', 5999, 69, 59990, 690, ['Up to 100 employees', 'Everything in Starter', 'Shifts & overtime', 'Statutory components (PF/ESI/PT/TDS)', 'Appraisals & documents', 'Priority support'], 'Go-live in 5 business days', true],
                    ['HRMS Enterprise', 'hrms-enterprise', 'For large organisations', 'subscription', 12999, 149, 129990, 1490, ['Up to 500 employees', 'Everything in Business', 'Multi-location & multi-company', 'Recruitment & exit modules', 'API access', 'Dedicated account manager'], 'Go-live in 7 business days', false],
                    ['HRMS Self-Hosted Licence', 'hrms-self-hosted', 'Install on your own server', 'one_time', 79999, 999, null, null, ['Lifetime licence for one company', 'Full installation on your server', '1 year of updates', '1 year of email support', 'Unlimited employees'], 'Installed within 7 business days', false],
                ]],
            ['Web Development', 'web-development', 'service', 'code', 'Websites, e-commerce stores and custom web apps.',
                'Fixed-price website and web application development with design, development, testing, launch and support.', [
                    ['Starter Website', 'website-starter', 'A professional presence online', 'one_time', 14999, 199, null, null, ['Up to 5 pages', 'Responsive design', 'Contact form & WhatsApp button', 'Basic on-page SEO', '30 days free support'], 'Delivered in 7–10 business days', false],
                    ['Business Website', 'website-business', 'For established businesses', 'one_time', 34999, 449, null, null, ['Up to 15 pages', 'Custom UI/UX design', 'Blog & admin panel', 'Speed & SEO optimisation', 'Analytics setup', '30 days free support'], 'Delivered in 15–20 business days', true],
                    ['E-commerce Store', 'website-ecommerce', 'Sell your products online', 'one_time', 74999, 949, null, null, ['Up to 200 products', 'Cart, checkout & coupons', 'Payment gateway integration', 'Order & inventory admin', 'Shipping rules & invoices', '30 days free support'], 'Delivered in 25–30 business days', false],
                    ['Custom Web Application', 'web-app-custom', 'Portals, dashboards & SaaS MVPs', 'one_time', 149999, 1899, null, null, ['Requirement & scope document', 'Up to 8 core modules', 'Role-based admin panel', 'REST API', 'Deployment to your server', '60 days free support'], 'Delivered in 35–45 business days', false],
                ]],
            ['Invoice Management', 'invoice-management', 'product', 'receipt', 'GST invoicing software — ready-made or built for you.',
                'Ready-made invoicing software with GST invoices, quotations, reminders and reports — or custom invoicing software built to your exact requirements.', [
                    ['Invoice Starter', 'invoice-starter', 'For freelancers and small businesses', 'subscription', 999, 12, 9990, 120, ['1 business, 2 users', 'Unlimited GST invoices & quotations', 'Customers & product catalogue', 'PDF by email + payment reminders', 'Basic reports', 'Email support'], 'Ready in 2 business days', false],
                    ['Invoice Business', 'invoice-business', 'For growing teams and multiple branches', 'subscription', 2499, 29, 24990, 290, ['Up to 10 users, 3 branches', 'Everything in Starter', 'Recurring invoices & credit notes', 'Part payments & receipts', 'Tax summary & outstanding reports', 'Priority support'], 'Ready in 3 business days', true],
                    ['Custom Invoicing Software', 'invoice-custom', 'Built to your requirements', 'one_time', 59999, 749, null, null, ['Requirement study & fixed quotation', 'Your own invoice templates & workflow', 'Approvals, roles & numbering rules', 'Integration with your CRM / ERP / website', 'Installed on your server or our cloud', '60 days free support'], 'Delivered in 20–30 business days', false],
                ]],
            ['SEO Services', 'seo', 'service', 'search', 'White-hat SEO to grow organic traffic and leads.',
                'Monthly search engine optimisation: technical SEO, on-page, content, local SEO and transparent reporting.', [
                    ['Local SEO', 'seo-local', 'For local and single-city businesses', 'subscription', 7999, 119, 79990, 1190, ['Up to 10 keywords', 'Google Business Profile optimisation', 'Local citations (10/month)', '2 blog articles / month', 'Monthly report'], 'Work starts within 3 business days', false],
                    ['Growth SEO', 'seo-growth', 'For businesses targeting a country', 'subscription', 14999, 219, 149990, 2190, ['Up to 25 keywords', 'Full technical audit & fixes', 'On-page optimisation (10 pages/month)', '4 blog articles / month', 'Ethical link outreach', 'Monthly report & call'], 'Work starts within 3 business days', true],
                    ['Enterprise SEO', 'seo-enterprise', 'For large and e-commerce websites', 'subscription', 29999, 429, 299990, 4290, ['Up to 60 keywords', 'Everything in Growth', 'E-commerce / international SEO', '8 blog articles / month', 'Competitor tracking', 'Dedicated SEO manager'], 'Work starts within 5 business days', false],
                ]],
        ];

        foreach ($catalog as $i => [$name, $slug, $type, $icon, $tagline, $summary, $plans]) {
            $category = Category::firstOrCreate(['slug' => $slug], compact('name', 'type', 'icon', 'tagline', 'summary') + ['sort' => $i + 1, 'is_active' => true]);
            foreach ($plans as $j => [$pName, $pSlug, $pTag, $billing, $inr, $usd, $yInr, $yUsd, $features, $delivery, $popular]) {
                Plan::firstOrCreate(['slug' => $pSlug], [
                    'category_id' => $category->id, 'name' => $pName, 'tagline' => $pTag, 'billing' => $billing,
                    'price_inr' => $inr, 'price_usd' => $usd, 'yearly_price_inr' => $yInr, 'yearly_price_usd' => $yUsd,
                    'features' => $features, 'delivery' => $delivery, 'is_popular' => $popular, 'is_active' => true, 'sort' => $j + 1,
                ]);
            }
        }
    }
}

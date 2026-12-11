<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Baseline policy pages. Placeholders such as {legal_name} are filled from Admin → Settings.
 * Existing pages are never overwritten, so edits made in Admin → Policies are kept.
 * Have these texts reviewed by a qualified professional for your jurisdiction before launch.
 */
class PolicySeeder extends Seeder
{
    public function run(): void
    {
        // Wallet clauses live in one place (the migration that adds them to existing sites).
        $wallet = (require database_path('migrations/2026_12_14_000000_add_wallet_clauses_to_policies.php'))::clauses();
        foreach ($this->pages() as $slug => [$title, $summary, $body]) {
            if (isset($wallet[$slug])) {
                $body = str_replace($wallet[$slug][0], $wallet[$slug][1], $body);
            }
            Page::firstOrCreate(['slug' => $slug], ['title' => $title, 'summary' => $summary, 'body' => trim($body)]);
        }
    }

    private function pages(): array
    {
        return [
            'privacy-policy' => ['Privacy Policy', 'How we collect, use, store and protect your personal information.', <<<'HTML'
<p>This Privacy Policy explains how <strong>{legal_name}</strong> (“{company}”, “we”, “us”, “our”) collects, uses, shares and protects personal information when you visit {website} (the “Website”), create an account, buy our software products (CRM, HRMS) or services (web development, SEO), or contact us. By using the Website you agree to the practices described here.</p>
<h2>1. Information we collect</h2>
<ul>
<li><strong>Account and contact details:</strong> name, email address, phone number, company name and password (stored only as a secure hash).</li>
<li><strong>Billing details:</strong> billing name, address, city, state, postal code, country and GSTIN (if provided), which we need to issue invoices.</li>
<li><strong>Enquiry details:</strong> information you submit through our contact form, such as the service you are interested in, your budget and your message.</li>
<li><strong>Technical data:</strong> IP address, browser type, device information, pages visited and the date and time of visits, collected through server logs and essential cookies.</li>
<li><strong>Customer data within our software:</strong> records you or your team enter into a CRM or HRMS we host for you. We process this data only on your instructions (see section 7).</li>
</ul>
<h2>2. Payment information</h2>
<p>Payments are processed by our payment partners, such as Razorpay, Cashfree Payments and Stripe. Card numbers, UPI credentials and bank login details are entered directly on the payment partner’s secure page and are <strong>never stored on our servers</strong>. We receive only the information needed to confirm your payment, such as a transaction reference, the amount, the status and the payment method type.</p>
<h2>3. How we use your information</h2>
<ul>
<li>To create and manage your account, process orders and issue invoices.</li>
<li>To deliver, configure, host and support the products and services you buy.</li>
<li>To respond to enquiries and support requests.</li>
<li>To send service messages, such as order confirmations, renewal reminders and important updates.</li>
<li>To prevent fraud, secure our systems and comply with legal, tax and accounting obligations.</li>
<li>To improve our Website and services using aggregated, non-identifying statistics.</li>
</ul>
<p>We send marketing emails only where you have agreed to them, and you can unsubscribe at any time.</p>
<h2>4. Legal basis</h2>
<p>We process personal information to perform our contract with you, to comply with legal obligations, for our legitimate business interests (such as securing our services), and with your consent where consent is required.</p>
<h2>5. Sharing of information</h2>
<p>We do not sell or rent your personal information. We share it only with:</p>
<ul>
<li>payment processors, to process your payments;</li>
<li>hosting, email and infrastructure providers who process data on our behalf under confidentiality obligations;</li>
<li>professional advisers, such as accountants and auditors;</li>
<li>government or law-enforcement authorities, where required by law.</li>
</ul>
<h2>6. Data retention</h2>
<p>We keep account and order information for as long as your account is active and afterwards for as long as tax and accounting laws require (generally up to 8 years for invoices). Enquiries that do not lead to an order are deleted within 24 months.</p>
<h2>7. Data you store in our hosted software</h2>
<p>For CRM and HRMS plans we host, you control the data your organisation enters. We act as a data processor: we access it only to provide support, maintenance or backups, or where you ask us to. You can export your data at any time during your term. Within 30 days after your service ends, we delete it unless you ask us to return it or the law requires us to keep it.</p>
<h2>8. Security</h2>
<p>We use HTTPS encryption, hashed passwords, encrypted storage of sensitive credentials, role-based access controls, firewalls and regular backups. No method of transmission over the Internet is completely secure, but we work hard to protect your information.</p>
<h2>9. Cookies</h2>
<p>We use essential cookies to keep you signed in, protect forms against misuse and remember your currency preference. For details, see our <a href="/cookie-policy">Cookie Policy</a>.</p>
<h2>10. Your rights</h2>
<p>Depending on where you live, you may have the right to access, correct, delete or export your personal information, to object to or restrict certain processing, and to withdraw consent. You can update most details in your account. For any other request, email us at <a href="mailto:{email}">{email}</a>. We respond within 30 days.</p>
<h2>11. Children</h2>
<p>Our services are intended for businesses and are not directed at individuals under 18. We do not knowingly collect information from children.</p>
<h2>12. International transfers</h2>
<p>Our service providers may process information in other countries. Where this happens, we take reasonable steps to make sure your information remains protected.</p>
<h2>13. Changes to this policy</h2>
<p>We may update this policy from time to time. The “Last updated” date at the top of this page shows when it last changed. Significant changes will be notified by email or on the Website.</p>
<h2>14. Contact &amp; grievance officer</h2>
<p>{legal_name}<br>{address}<br>Email: <a href="mailto:{email}">{email}</a><br>Phone: {phone}</p>
HTML],

            'terms-and-conditions' => ['Terms & Conditions', 'The agreement that governs your use of our website, software and services.', <<<'HTML'
<p>These Terms &amp; Conditions (“Terms”) form an agreement between you and <strong>{legal_name}</strong> (“{company}”, “we”, “us”) governing your use of {website} and your purchase of our software products and services. By creating an account or placing an order, you accept these Terms.</p>
<h2>1. Our products and services</h2>
<p>We provide (a) ready-made, cloud-hosted <strong>CRM</strong> and <strong>HRMS</strong> software on prepaid monthly or yearly plans, and as one-time self-hosted licences; (b) <strong>web development</strong> services sold as fixed-scope packages; and (c) <strong>SEO</strong> services on prepaid monthly or yearly plans. Each plan’s inclusions are described on its pricing card and product page at the time of purchase.</p>
<h2>2. Eligibility and accounts</h2>
<p>You must be at least 18 years old and able to enter into a binding contract. You are responsible for the accuracy of the information you provide, for keeping your password confidential and for all activity under your account.</p>
<h2>3. Orders and payment</h2>
<ul>
<li>Prices are shown in Indian Rupees (INR) or US Dollars (USD). Applicable taxes, such as GST, are shown separately at checkout before you pay.</li>
<li>Payment is made in advance through our payment partners. An order is confirmed only after we receive successful payment confirmation.</li>
<li>Subscription plans are prepaid for the selected term and <strong>do not renew automatically</strong>. We send a renewal reminder before expiry.</li>
<li>We issue an invoice for every successful payment, available in your account.</li>
</ul>
<h2>4. Software licence</h2>
<p>For hosted plans, we grant you a non-exclusive, non-transferable right to use the software for your internal business purposes during the paid term, for the number of users or employees in your plan. For self-hosted licences, we grant a perpetual licence to install the software on the number of domains or companies stated in the plan. You may not resell, sublicense, reverse engineer or remove copyright notices from the software.</p>
<h2>5. Service delivery</h2>
<p>Estimated go-live and delivery times are listed on each plan and explained in our <a href="/shipping-and-delivery-policy">Shipping &amp; Delivery Policy</a>. Timelines depend on you providing the required information, content and access promptly.</p>
<h2>6. Your responsibilities</h2>
<ul>
<li>Use our software and services lawfully and do not upload unlawful, infringing or malicious content.</li>
<li>Obtain all consents needed for the personal data you store in our software, including employee and customer data.</li>
<li>Provide accurate content and timely feedback for web development and SEO projects.</li>
</ul>
<h2>7. Intellectual property</h2>
<p>We retain all rights to our software, templates and know-how. For web development projects, after full payment you own the final website design, the custom code written for you and your content. Third-party components remain subject to their own licences.</p>
<h2>8. Support and availability</h2>
<p>We provide support by email and ticket during the business hours shown on our Contact page. We aim for high availability of hosted plans but do not guarantee uninterrupted service; planned maintenance is announced in advance where possible.</p>
<h2>9. SEO results</h2>
<p>Search engines decide rankings independently. We commit to performing the work included in your SEO plan and reporting on it, but we do not guarantee specific rankings, traffic or revenue.</p>
<h2>10. Refunds and cancellations</h2>
<p>Refunds and cancellations are governed by our <a href="/refund-policy">Refund Policy</a> and <a href="/cancellation-policy">Cancellation Policy</a>.</p>
<h2>11. Limitation of liability</h2>
<p>To the maximum extent permitted by law, our total liability for any claim relating to a product or service is limited to the amount you paid for it in the 12 months before the claim. We are not liable for indirect or consequential losses, such as loss of profit or data, except where the law does not allow such limits.</p>
<h2>12. Suspension and termination</h2>
<p>We may suspend or terminate access if you breach these Terms, misuse the service or fail to pay. You may stop using the service at any time; access continues until the end of your paid term.</p>
<h2>13. Governing law</h2>
<p>These Terms are governed by the laws of India. The courts at {jurisdiction} have exclusive jurisdiction over any dispute.</p>
<h2>14. Changes and contact</h2>
<p>We may update these Terms. Changes apply to orders placed after the update. Questions: <a href="mailto:{email}">{email}</a> · {phone} · {address}</p>
HTML],

            'refund-policy' => ['Refund Policy', 'When you are eligible for a refund and how refunds are processed.', <<<'HTML'
<p>We want you to be satisfied with every purchase from <strong>{company}</strong>. This policy explains when refunds are available. It applies to all orders placed on {website}.</p>
<h2>1. Hosted CRM &amp; HRMS plans</h2>
<ul>
<li><strong>Monthly plans:</strong> first-time purchases are eligible for a full refund if requested within <strong>7 days</strong> of payment, provided the account has not been used beyond setup and onboarding.</li>
<li><strong>Yearly plans:</strong> a full refund is available within <strong>14 days</strong> of payment. After that, no refund is available for the remaining term, but the service continues until the term ends.</li>
<li>Renewal payments are not refundable once the new term has started.</li>
</ul>
<h2>2. Self-hosted licences</h2>
<p>Because source code is delivered, self-hosted licences are refundable only if we are unable to install the software on a server that meets the published requirements and cannot resolve the problem within 10 business days.</p>
<h2>3. Web development packages</h2>
<ul>
<li>Full refund if you cancel <strong>before the design stage starts</strong>.</li>
<li>50% refund if you cancel after the design is shared but before development starts.</li>
<li>No refund after development has started or the website has been delivered, except where we fail to deliver the agreed scope.</li>
</ul>
<h2>4. SEO plans</h2>
<p>SEO plans can be refunded in full within <strong>7 days</strong> of payment if work for the month has not started. Once the audit or monthly work has started, the current month is not refundable.</p>
<h2>5. Non-refundable items</h2>
<ul>
<li>Third-party costs paid on your behalf, such as domains, hosting, premium plugins or paid tools.</li>
<li>Payment gateway charges levied by banks for international or currency conversion, where applicable.</li>
</ul>
<h2>6. How to request a refund</h2>
<p>Email <a href="mailto:{email}">{email}</a> from your registered email address with your order number (for example JX2600001) and the reason for your request. We acknowledge requests within 2 business days.</p>
<h2>7. Refund processing time</h2>
<p>Approved refunds are issued to the <strong>original payment method</strong> within <strong>5–7 business days</strong> of approval. Depending on your bank or card issuer, it may take a further 5–10 business days for the amount to appear in your account. We do not issue refunds in cash or to a different account.</p>
<h2>8. Chargebacks</h2>
<p>Please contact us before raising a dispute with your bank. We resolve most issues quickly and directly.</p>
HTML],

            'cancellation-policy' => ['Cancellation Policy', 'How to cancel an order, a subscription plan or a project.', <<<'HTML'
<p>This Cancellation Policy explains how you can cancel orders placed with <strong>{company}</strong>. Please read it together with our <a href="/refund-policy">Refund Policy</a>.</p>
<h2>1. Cancelling an unpaid order</h2>
<p>Orders that have not been paid can simply be left unpaid. They are not processed and you are not charged.</p>
<h2>2. Cancelling a subscription plan (CRM, HRMS, SEO)</h2>
<ul>
<li>Our plans are <strong>prepaid and do not renew automatically</strong>, so no action is needed to stop future charges: simply do not renew.</li>
<li>To end service early or ask for a refund, email <a href="mailto:{email}">{email}</a> with your order number.</li>
<li>Unless a refund applies, your access continues until the end of the paid term.</li>
</ul>
<h2>3. Cancelling a web development project</h2>
<p>You may cancel a project at any stage by writing to us. Any refund depends on the stage the project has reached, as set out in the Refund Policy. Work completed up to cancellation will be handed over on request.</p>
<h2>4. Cancellation by us</h2>
<p>We may cancel an order if we are unable to provide the service, if the order contains a pricing error, or if we suspect fraud. In these cases you receive a full refund.</p>
<h2>5. Data after cancellation</h2>
<p>After a hosted plan ends, you have 30 days to request an export of your data before it is deleted, as described in our <a href="/privacy-policy">Privacy Policy</a>.</p>
<h2>6. Contact</h2>
<p>Email: <a href="mailto:{email}">{email}</a> · Phone: {phone}</p>
HTML],

            'shipping-and-delivery-policy' => ['Shipping & Delivery Policy', 'How our digital products and services are delivered — no physical shipping.', <<<'HTML'
<p><strong>{company}</strong> sells only digital software and online services. <strong>No physical goods are shipped</strong>, and no shipping charges apply. This policy explains how and when each purchase is delivered.</p>
<h2>1. Order confirmation</h2>
<p>As soon as your payment succeeds, you see an on-screen confirmation, and the order and its invoice appear in your account dashboard.</p>
<h2>2. Hosted CRM &amp; HRMS plans</h2>
<ul>
<li>Our onboarding team contacts you within <strong>1 business day</strong> of payment.</li>
<li>Your configured software is usually live within <strong>3–7 business days</strong>, depending on the plan, as shown on each pricing card.</li>
<li>Login credentials and the access URL are delivered by email to the address used on the order.</li>
</ul>
<h2>3. Self-hosted licences</h2>
<p>We install the software on your server within the time stated on the plan after receiving server access. Licence details and documentation are delivered by email.</p>
<h2>4. Web development packages</h2>
<p>Each package lists an estimated delivery window, for example 7–10 business days for a Starter Website. The timeline starts when we receive your content and complete the discovery call. Progress is shared through a staging link, and the final website is launched on your domain.</p>
<h2>5. SEO plans</h2>
<p>Work begins within the period stated on the plan. A monthly report is emailed and is also available on request.</p>
<h2>6. Delays</h2>
<p>If we cannot meet a stated timeline for reasons within our control, we will tell you promptly and agree a revised date. If you prefer, you may cancel under our <a href="/refund-policy">Refund Policy</a>.</p>
<h2>7. Delivery issues</h2>
<p>If you have not received your onboarding email or access within the stated time, contact <a href="mailto:{email}">{email}</a> or call {phone}.</p>
HTML],

            'pricing-policy' => ['Pricing Policy', 'How our prices, currencies and taxes work.', <<<'HTML'
<p>This page explains how pricing works for products and services sold by <strong>{company}</strong> on {website}.</p>
<h2>1. Published prices</h2>
<p>All current prices are listed on our <a href="/pricing">Pricing</a> page and on each product or service page. The price you pay is the price shown at checkout when you place your order.</p>
<h2>2. Currencies</h2>
<p>Prices are available in Indian Rupees (INR) for customers in India and US Dollars (USD) for international customers. You can switch currency at the top of the website. Your bank may apply its own currency-conversion charges.</p>
<h2>3. Taxes</h2>
<p>For INR orders, GST at the applicable rate is added and shown separately at checkout. Business customers can enter their GSTIN to receive a GST-compliant invoice. Taxes for international orders, if any, are also shown at checkout.</p>
<h2>4. Billing cycles</h2>
<ul>
<li><strong>Monthly plans</strong> are prepaid for one month.</li>
<li><strong>Yearly plans</strong> are prepaid for twelve months, at a discount compared with paying monthly.</li>
<li><strong>One-time</strong> products and packages are paid once.</li>
</ul>
<p>Plans are not renewed or charged automatically.</p>
<h2>5. Price changes</h2>
<p>We may change prices for future purchases. A price change never affects a term you have already paid for.</p>
<h2>6. Custom quotations</h2>
<p>For requirements beyond our published packages, we provide a written quotation. Payment links for quoted work clearly show the amount and description before you pay.</p>
HTML],

            'cookie-policy' => ['Cookie Policy', 'Which cookies we use and why.', <<<'HTML'
<p>This Cookie Policy explains how <strong>{company}</strong> uses cookies on {website}.</p>
<h2>1. What are cookies?</h2>
<p>Cookies are small text files stored by your browser. They help websites remember information between pages and visits.</p>
<h2>2. Cookies we use</h2>
<ul>
<li><strong>Session cookie:</strong> keeps you signed in and remembers your cart and currency choice. Strictly necessary.</li>
<li><strong>XSRF-TOKEN:</strong> protects forms against cross-site request forgery. Strictly necessary.</li>
<li><strong>Payment partner cookies:</strong> set by Razorpay, Cashfree or Stripe on their checkout pages to process payments securely and prevent fraud.</li>
</ul>
<p>We do not use advertising cookies. If we add analytics cookies in future, we will update this policy and ask for consent where required.</p>
<h2>3. Managing cookies</h2>
<p>You can block or delete cookies in your browser settings. If you block strictly necessary cookies, signing in and checkout will not work.</p>
<h2>4. Contact</h2>
<p>Questions: <a href="mailto:{email}">{email}</a></p>
HTML],

            'disclaimer' => ['Disclaimer', 'Important limitations regarding the information on this website.', <<<'HTML'
<p>The information on {website} is published by <strong>{legal_name}</strong> for general information about our products and services.</p>
<h2>1. Accuracy of information</h2>
<p>We try to keep all information accurate and up to date, but we do not warrant that every detail is complete or current. Plan inclusions shown at checkout and in your invoice take precedence.</p>
<h2>2. No professional advice</h2>
<p>Statutory payroll components in our HRMS help you calculate deductions, but they do not constitute legal, tax or accounting advice. Please consult a qualified professional for compliance decisions.</p>
<h2>3. Search engine results</h2>
<p>Search rankings are controlled by third-party search engines. Any examples or estimates relating to SEO are not guarantees of results.</p>
<h2>4. Third-party links and services</h2>
<p>Our website may link to third-party websites and use third-party services, such as payment gateways. We are not responsible for their content or practices.</p>
<h2>5. Illustrations</h2>
<p>Product screens shown on this website are illustrative and may differ slightly from the configured software you receive.</p>
<h2>6. Contact</h2>
<p><a href="mailto:{email}">{email}</a> · {phone}</p>
HTML],
        ];
    }
}

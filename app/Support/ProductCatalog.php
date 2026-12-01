<?php

namespace App\Support;

class ProductCatalog
{
    /**
     * Products owned and operated by Aloflux that customers can use today.
     *
     * @return list<array<string, mixed>>
     */
    public static function live(): array
    {
        return [
            [
                'id' => 'school-management-system',
                'icon' => 'bx-book-reader',
                'name' => 'School Management System',
                'summary' => 'School administration covering records, attendance, timetables, fees, and parent communication. Works offline.',
                'tagline' => 'A complete administration platform for schools, designed for everyday conditions including low or intermittent connectivity.',
                'tags' => ['Education', 'SaaS', 'Offline Ready'],
                'best_for' => 'Schools and school groups',
                'delivery' => 'Hosted, with offline support',
                'visit' => 'https://schoolms.aloflux.com/',
                'cta' => 'Request a Demo',
                'features' => [
                    ['Student Records', 'Enrolment, personal details, academic history, and document storage for every student.'],
                    ['Academic Tracking', 'Grades, assessments, report cards, and performance records for every term.'],
                    ['Attendance Management', 'Daily class attendance with absence alerts and reporting for teachers and administrators.'],
                    ['Timetable Scheduling', 'Class timetables, teacher allocation, and room scheduling managed in one place.'],
                    ['Fee Management', 'School fee billing, payment tracking, and outstanding balance reporting.'],
                    ['Parent Communication', 'Notices, announcements, and direct communication between parents and the school.'],
                ],
                'suited' => 'Primary and secondary schools, private academies, and school groups with several campuses looking for a single platform to manage administration without relying on constant internet connectivity.',
            ],
            [
                'id' => 'tunzuri',
                'icon' => 'bx-plus-medical',
                'name' => 'Tunzuri',
                'summary' => 'Hospital management covering the full patient journey, from registration and consultation to pharmacy, wards, billing, and insurance.',
                'tagline' => 'A complete hospital management system that runs a facility from registration to discharge and payment, so every service rendered is billed.',
                'tags' => ['Healthcare', 'Multi Facility', 'SaaS'],
                'best_for' => 'Private hospitals and clinics',
                'delivery' => 'Hosted, multi facility',
                'cta' => 'Request a Demo',
                'features' => [
                    ['Patient Records and Queues', 'One record per patient across departments, with registration, appointments, live queues, and triage.'],
                    ['Clinical Care', 'Outpatient consultations, ICD 10 diagnoses, orders, prescriptions, and referral letters.'],
                    ['Lab, Imaging, and Pharmacy', 'Test and imaging orders, verified results, dispensing, and batch and expiry tracking.'],
                    ['Wards, Maternity, and Theatre', 'Admissions, bed management, nursing notes, medication charts, and discharge summaries.'],
                    ['Billing and Insurance', 'Automatic charge capture from every order, cashier shifts, waivers, and insurance claim batches.'],
                    ['Statutory Reporting', 'Ministry of Health reports generated from daily work instead of manual registers.'],
                ],
                'suited' => 'Private hospitals, clinics, and faith based facilities that want one system for clinical work, revenue, and operations, with each facility\'s data kept fully separate.',
            ],
            [
                'id' => 'aloflux-hrms',
                'icon' => 'bx-group',
                'name' => 'Aloflux HRMS',
                'summary' => 'People management from recruitment to offboarding, with payroll, leave, attendance, and performance in one place.',
                'tagline' => 'A human resource and payroll platform covering the full employee lifecycle, built to run in any country with its own tax and pension rules.',
                'tags' => ['HR', 'Payroll', 'SaaS'],
                'best_for' => 'Growing teams in any country',
                'delivery' => 'Hosted, multi company',
                'cta' => 'Request a Demo',
                'features' => [
                    ['Employee Records', 'Profiles, employment history, documents, bank and mobile money details, and disciplinary records.'],
                    ['Payroll', 'Payroll runs and payslips driven by a configurable income tax and social security engine for any jurisdiction.'],
                    ['Leave and Attendance', 'Leave requests and balances, approvals, attendance tracking, and a view of who is out today.'],
                    ['Recruitment and Onboarding', 'Hiring through onboarding and offboarding, tracked across the employee lifecycle.'],
                    ['Performance', 'Reviews and performance records that stay with each employee over time.'],
                    ['Organisation Structure', 'Multiple companies, branches, departments, positions, grades, and an interactive org chart.'],
                ],
                'suited' => 'SMEs, NGOs, and multi entity organisations that want HR and payroll in one system, with role based access and a full audit trail.',
            ],
            [
                'id' => 'pos-inventory',
                'icon' => 'bx-store-alt',
                'name' => 'POS and Inventory Management',
                'summary' => 'Point of sale, stock control, supplier purchasing, and sales reporting for retail and hospitality.',
                'tagline' => 'A fast point of sale and inventory platform that keeps sales, stock, suppliers, and cash in step every day.',
                'tags' => ['Retail', 'Hospitality', 'Inventory'],
                'best_for' => 'Retail shops, cafes, and distributors',
                'delivery' => 'Hosted or on premises',
                'cta' => 'Request a Demo',
                'features' => [
                    ['POS Terminal', 'Fast checkout with discounts, split payments across cash, card, and mobile money, barcode scanning, and receipts.'],
                    ['Inventory Control', 'Live stock levels, low stock alerts, and audited stock adjustments with a reason for every change.'],
                    ['Supplier Purchasing', 'Record deliveries, update costs automatically, and track balances owed to suppliers.'],
                    ['Cash Register Sessions', 'Opening floats, counted closing cash, and discrepancy tracking for every cashier shift.'],
                    ['Customers and Staff', 'Customer profiles with spend tiers, and staff accounts with role based permissions.'],
                    ['Reports', 'Sales by hour, product, payment method, and staff member, with downloadable PDF reports.'],
                ],
                'suited' => 'Shops, cafes, pharmacies, and small distributors that need reliable checkout and accurate stock without complex enterprise software.',
            ],
            [
                'id' => 'sheafkin',
                'icon' => 'bx-donate-heart',
                'name' => 'Sheafkin',
                'summary' => 'A fundraising platform where organisers run campaigns and supporters give in a few clicks, with or without an account.',
                'tagline' => 'Online fundraising for causes, communities, and organisations, with simple giving for supporters and clear tools for organisers.',
                'tags' => ['Fundraising', 'Payments', 'SaaS'],
                'best_for' => 'Charities, community groups, and individual fundraisers',
                'delivery' => 'Hosted web platform',
                'visit' => 'https://sheafkin.com',
                'cta' => 'Partner With Us',
                'features' => [
                    ['Campaign Pages', 'Public campaign pages with goals, progress, stories, and shareable links.'],
                    ['Guest Giving', 'Supporters can donate securely without creating an account.'],
                    ['Anonymous Donations', 'Donors can give anonymously in public while still receiving a private receipt.'],
                    ['Organiser Dashboard', 'Organisers create and manage their own campaigns and organisations in one place.'],
                    ['Receipts and Notifications', 'Automatic email receipts for donors and updates for organisers.'],
                    ['Review and Moderation', 'Campaigns are reviewed and approved before going live, keeping the platform trustworthy.'],
                ],
                'suited' => 'Charities, NGOs, faith and community groups, schools, and individuals raising money for a cause who want a trustworthy, easy to share giving page.',
            ],
            [
                'id' => 'versefountain',
                'icon' => 'bx-pen',
                'name' => 'Versefountain',
                'summary' => 'A publishing and community platform where writers, poets, and readers share and discover original work.',
                'tagline' => 'A creative platform built for writers, poets, and literary communities to publish, discover, and engage with original written work.',
                'tags' => ['Creative Platform', 'Community', 'SaaS'],
                'best_for' => 'Writers and literary communities',
                'delivery' => 'Hosted web platform',
                'visit' => 'https://versefountain.com',
                'cta' => 'Partner With Us',
                'features' => [
                    ['Publishing Tools', 'Writers can compose, format, and publish poetry, short stories, and longer pieces with a clean editor.'],
                    ['Discovery Feed', 'Readers browse new and trending work by genre, tag, or author with a personalised reading feed.'],
                    ['Community Engagement', 'Readers react, comment, and follow authors. Writers build an audience around their work.'],
                    ['Reading Lists', 'Readers save and organise work into collections to return to later.'],
                    ['Author Profiles', 'Each writer gets a public profile showcasing their published work, bio, and follower count.'],
                    ['Content Monetisation', 'Writers can gate premium content and earn from their audience directly on the platform.'],
                ],
                'suited' => 'Individual writers, poets, literary magazines, book clubs, writing communities, and publishers looking for a dedicated home for written creative work online.',
            ],
        ];
    }

    /**
     * Products owned by Aloflux that are in active development.
     *
     * @return list<array<string, string>>
     */
    public static function upcoming(): array
    {
        return [
            [
                'id' => 'ledgercircle',
                'icon' => 'bx-credit-card',
                'name' => 'LedgerCircle',
                'best_for' => 'Savings and credit cooperatives',
                'text' => 'Member management, savings, loan appraisal and repayments, and financial statements for SACCOs and credit unions, built on a true double entry ledger.',
            ],
            [
                'id' => 'ngo-programme-management',
                'icon' => 'bx-building',
                'name' => 'NGO Programme Management',
                'best_for' => 'NGOs and development organisations',
                'text' => 'Manage beneficiaries, track programme activities, handle grant reporting, and measure impact across multiple projects.',
            ],
        ];
    }

    /**
     * Every product keyed by its slug, flagged as live or in development.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        $products = [
            ...array_map(fn (array $p) => $p + ['live' => true], self::live()),
            ...array_map(fn (array $p) => $p + ['live' => false, 'summary' => $p['text']], self::upcoming()),
        ];

        return array_column($products, null, 'id');
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    /**
     * Organisations Aloflux works with. Shown by name only; engagement details stay private.
     *
     * @return list<string>
     */
    public static function clients(): array
    {
        return ['CONSENT', 'FoSCU'];
    }
}

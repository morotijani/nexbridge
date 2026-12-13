<?php
declare(strict_types=1);

/**
 * NexBridge Global Solutions - Central Site Configuration
 *
 * All content, pricing, SLA targets, and corporate disclaimers are sourced
 * from the NexBridge Corporate Documentation Portfolio (v1.0) and Legal &
 * Compliance Upgrade (v2.0, December 2026).
 *
 * Note per SEC-017 / SEC-018 / BD-013: Update entity address, official contact
 * email/phone, and effective dates below once corporate registration and counsel
 * sign-off are finalized.
 */

return [
    'brand' => [
        'legal_name' => 'NexBridge Global Solutions, Inc.',
        'display_name' => 'NexBridge Global Solutions',
        'short_name' => 'NexBridge',
        'tagline' => 'Global Talent. Seamless Operations.',
        'model_badge' => 'US Contracting Entity • Ghana-Based Managed Workforce',
        'version_note' => 'Corporate Framework v2.0 • Subject to Executed MSA & SOW',
        'colors' => [
            'navy' => '#102A43',
            'gold' => '#C9A76C',
            'white' => '#FFFFFF',
        ],
    ],

    // Replace bracketed [contact] fields here prior to public production launch.
    'contact' => [
        'general_email' => 'hello@nexbridgeglobalsolutions.com',
        'privacy_email' => 'privacy@nexbridgeglobalsolutions.com',
        'security_email' => 'security@nexbridgeglobalsolutions.com',
        'phone_display' => 'By Scheduled Consultation',
        'us_entity_hub' => 'North Dakota, United States (Contracting & Account Management)',
        'ghana_delivery_hub' => 'Accra, Ghana (Managed Operations & Workforce Delivery)',
        'business_hours' => 'US Business Hours Alignment (EST / CST / MST / PST)',
    ],

    // Core Managed Services & Indicative Monthly Schedule (BD-006 / BD-014)
    'services' => [
        [
            'id' => 'admin-support',
            'code' => 'SVC-01',
            'name' => 'Administrative Support',
            'rate' => 1500,
            'rate_label' => '$1,500',
            'unit' => 'per dedicated specialist / month',
            'summary' => 'Reliable back-office and executive coordination for growing US teams—managed daily under structured supervision and defined task scopes.',
            'ideal_for' => 'Property management admin, executive scheduling, CRM & document operations',
            'deliverables' => [
                'Inbox triage, calendar coordination, and vendor follow-ups',
                'Property management lease, maintenance & tenant admin workflows',
                'CRM data hygiene, reporting preparation, and SOP documentation',
                'Back-office order tracking and non-regulated billing coordination',
            ],
            'boundaries' => 'Excludes regulated financial advice, clinical tasks, and payment card storage.',
        ],
        [
            'id' => 'recruitment-support',
            'code' => 'SVC-02',
            'name' => 'Recruitment Support',
            'rate' => 1800,
            'rate_label' => '$1,800',
            'unit' => 'per dedicated specialist / month',
            'summary' => 'Structured candidate sourcing, screening coordination, and ATS administration designed to accelerate your internal hiring pipeline.',
            'ideal_for' => 'Staffing teams, HR departments, and multi-site service operators',
            'deliverables' => [
                'Targeted candidate sourcing and structured pipeline building',
                'Resume evaluation against client-approved role rubrics',
                'Interview scheduling, calendar coordination, and candidate updates',
                'ATS pipeline administration and pre-approved reference logistics',
            ],
            'boundaries' => 'Operates strictly as managed recruitment administration—never charges fees to candidates.',
        ],
        [
            'id' => 'customer-support',
            'code' => 'SVC-03',
            'name' => 'Customer Support',
            'rate' => 2000,
            'rate_label' => '$2,000',
            'unit' => 'per dedicated specialist / month',
            'summary' => 'Responsive, English-proficient multi-channel customer experience specialists integrated into your ticketing tools and escalation SLAs.',
            'ideal_for' => 'B2B service companies, SaaS operations, and multi-channel client desks',
            'deliverables' => [
                'Multi-channel email, live chat, and helpdesk ticket resolution',
                'Structured ticket triage, SLA response tracking, and escalation routing',
                'Account onboarding assistance and knowledge base updates',
                'Weekly supervisor QA sampling and monthly SLA attainment reporting',
            ],
            'boundaries' => 'Excludes unauthorized legal/clinical advice or unapproved cardholder data handling.',
        ],
    ],

    // Performance & SLA Framework (Section 06 - Statement of Work & SLA)
    'sla_metrics' => [
        [
            'label' => 'Scheduled Availability Target',
            'value' => '98%',
            'formula' => 'Delivered scheduled hours / eligible scheduled hours',
            'detail' => 'Backed by attendance tracking, backup power/internet plans, and trained reserve staff.',
        ],
        [
            'label' => 'Quality Accuracy Target',
            'value' => '95%',
            'formula' => 'Accepted sampled items / total sampled items',
            'detail' => 'Audited weekly by Ghana team supervisors and reported monthly to clients.',
        ],
        [
            'label' => 'Incident Notice Commitment',
            'value' => '24 hrs',
            'formula' => 'Suspected or confirmed security incident notification window',
            'detail' => 'Supported by immediate device isolation, log preservation, and counsel-led escalation.',
        ],
        [
            'label' => 'Vulnerability Remediation',
            'value' => '72 hrs',
            'formula' => 'Actively exploited critical issue remediation or isolation target',
            'detail' => 'Other critical issues within 7 days; high-severity issues within 30 days.',
        ],
    ],

    // Corporate Profile Values (BD-003 & Portfolio Overview)
    'mission' => 'Connect exceptional global talent with businesses through secure, ethical, reliable, and cost-effective workforce solutions.',
    'vision' => 'Become a globally recognized workforce solutions corporation connecting African professional talent with international economic opportunities.',
    'values' => [
        ['name' => 'Integrity', 'desc' => 'Transparent offshore locations, truthful capability statements, and zero unverified claims.'],
        ['name' => 'Excellence', 'desc' => 'Rigorous English and technical competency testing before any live client access.'],
        ['name' => 'Accountability', 'desc' => 'Weekly supervisor reviews, monthly SLA reporting, and structured CAPA remediation.'],
        ['name' => 'Innovation', 'desc' => 'Modern cloud workflows paired with approved, human-reviewed AI governance.'],
        ['name' => 'Confidentiality', 'desc' => 'Least-privilege access, managed endpoint encryption, and strict NDA/DPA safeguards.'],
        ['name' => 'Respect', 'desc' => 'Lawful Ghana employment contracts, statutory SSNIT benefits, and zero recruitment fees.'],
    ],

    // Gated Regulated Verticals (Section 10 & Policy F-06 / J-01..J-05)
    'gated_sectors' => [
        [
            'sector' => 'Healthcare Operations (HIPAA)',
            'gate' => 'Gated Pending Specialist Clearance',
            'requirements' => 'Requires counsel HIPAA role determination, executed Business Associate Agreement (BAA) chain, offshore permission, security risk analysis, and staff HIPAA training. No clinical care, triage, or prescribing.',
        ],
        [
            'sector' => 'Financial & Payment Workflows',
            'gate' => 'Gated Pending Specialist Clearance',
            'requirements' => 'No payment card data, bank credentials, or regulated advice without specialist GLBA/FTC Safeguards and PCI DSS scope assessment in client-controlled restricted environments.',
        ],
        [
            'sector' => 'Legal Support Services',
            'gate' => 'Gated Under Supervising Counsel',
            'requirements' => 'Requires supervising lawyer approval, conflict screening, privileged record restrictions, and strict prohibition on independent legal advice.',
        ],
        [
            'sector' => 'Government & Export-Controlled Work',
            'gate' => 'Restricted / Separate Clearance',
            'requirements' => 'Subject to contract restriction screening, OFAC/sanctions verification, citizenship/location rules, and export counsel clearance prior to access.',
        ],
    ],
];

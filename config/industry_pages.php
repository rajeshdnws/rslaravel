<?php

return [
    'industries' => [
        'ecommerce-software-development' => [
            'title' => 'eCommerce Software & Storefront Engineering',
            'sector' => 'eCommerce & Retail',
            'headline' => 'Scalable eCommerce Platforms, Magento 2 Engineering & Retail Inventory Integration',
            'subtitle' => 'We help online retailers, B2B wholesalers, and digital commerce agencies build high-converting stores, custom checkout/pricing engines, and automated ERP/inventory synchronization.',
            'meta_title' => 'eCommerce Software Development & Magento Solutions | RS ORANGETECH',
            'meta_description' => 'Custom eCommerce software development, Magento 2 modules, Shopify/WooCommerce engineering, and retail POS/ERP integration by RS ORANGETECH.',
            'excerpt' => 'Magento 2, Shopify, WooCommerce, custom B2B portals, and retail billing/inventory software engineered for international commerce teams.',
            'challenges' => [
                [
                    'title' => 'Disconnected Inventory Across Storefronts & Warehouses',
                    'detail' => 'Online stores frequently oversell or require manual CSV reconciliations when web checkout and warehouse/POS stock ledgers are not synchronized.',
                ],
                [
                    'title' => 'Slow Page Speed & Bloated Extension Stacks',
                    'detail' => 'Stacked third-party plugins slow down Core Web Vitals, break checkout compatibility during PHP upgrades, and raise conversion friction on mobile.',
                ],
                [
                    'title' => 'Complex B2B Tiered Pricing & Tax Rules',
                    'detail' => 'Wholesale buyers need customer-group quotes, bulk SKU ordering, credit limits, and multi-currency invoicing beyond default retail themes.',
                ],
            ],
            'solutions' => [
                'Custom Magento 2 / Adobe Commerce modules, B2B workflows & Composer upgrades',
                'Shopify custom apps, storefront UX optimization & multi-currency checkout flows',
                'WooCommerce customization & clean lightweight plugin architecture',
                'Bi-directional ERP, accounting, CRM, shipping & payment gateway API integration',
                'Retail inventory, POS billing & multi-terminal stock synchronization software',
            ],
            'integrations' => ['Stripe & Global Payment Gateways', 'ERP & Accounting Sync', 'HubSpot / Custom CRMs', 'Shipping Carriers & Tax APIs'],
            'security_notes' => 'Strict PCI-conscious payment delegation (never storing raw card numbers), server-side order pricing validation, role-scoped admin access, and staged upgrade verification.',
            'project_slugs' => ['little-steps-login', 'popular-holidays-enquiry'],
            'related_services' => ['magento-adobe-commerce-development', 'ecommerce-development', 'crm-erp-development', 'apis-integrations'],
            'faqs' => [
                [
                    'q' => 'Which eCommerce platforms does RS ORANGETECH engineer?',
                    'a' => 'We develop across Magento 2 / Adobe Commerce, Shopify, WooCommerce, and custom Laravel eCommerce architectures depending on SKU volume, B2B complexity, and integration needs.',
                ],
                [
                    'q' => 'Can you synchronize online orders with our ERP or retail billing software?',
                    'a' => 'Yes. Using REST/GraphQL webhooks and queue-backed jobs, we synchronize orders, stock counts, customer records, and invoices between your store and ERP.',
                ],
                [
                    'q' => 'Do you support digital agencies with white-label eCommerce development?',
                    'a' => 'Yes. International agencies partner with us under Mutual NDA for Magento 2, Shopify, and custom commerce engineering overflow.',
                ],
            ],
        ],

        'education-software-development' => [
            'title' => 'Education & EdTech Software Development',
            'sector' => 'Education & EdTech',
            'headline' => 'Custom Learning Portals, Online Assessment Engines & Student Mobile Applications',
            'subtitle' => 'Built on hands-on experience engineering Olympiad testing engines, student/parent analytics portals, OTP-authenticated mobile learning apps, and controlled AI study workflows.',
            'meta_title' => 'Education & EdTech Software Development Services | RS ORANGETECH',
            'meta_description' => 'Build custom EdTech platforms, timed online assessment portals, student/parent dashboards, and mobile learning apps with RS ORANGETECH.',
            'excerpt' => 'Timed assessment platforms, school & coaching portals, mobile learning apps, and grounded AI study assistants engineered for scale.',
            'challenges' => [
                [
                    'title' => 'Concurrent Exam & Assessment Traffic Spikes',
                    'detail' => 'Timed Olympiad tests and scheduled exams create sharp concurrency peaks that stall unoptimized queries and brittle hosting setups.',
                ],
                [
                    'title' => 'Fragmented Student, Parent & Educator Visibility',
                    'detail' => 'Institutions often juggle PDF result sheets and manual WhatsApp follow-ups instead of unified dashboards tracking progress, attendance, and fees.',
                ],
                [
                    'title' => 'Student Data Privacy & Safe AI Guidance',
                    'detail' => 'Educational portals require clean authentication, role separation between students/parents/admins, and curriculum-grounded AI support rather than unvetted answers.',
                ],
            ],
            'solutions' => [
                'Timed online assessment engines, question banks & automated evaluation scoring',
                'Student, parent & educator role-based portals with progress reporting',
                'Native Android & cross-platform Flutter learning apps with OTP/JWT auth',
                'Curriculum-grounded RAG study assistants scoped to approved course material',
                'Fee invoicing, admissions workflows & notification pipelines',
            ],
            'integrations' => ['OTP / SMS & Email Auth', 'Payment Gateways for Course Enrolment', 'Curriculum Knowledge Indexes (RAG)', 'Analytics & Reporting Exports'],
            'security_notes' => 'Enforced role isolation (student vs parent vs administrator), secure OTP/session tokens, encrypted document storage, and strict scope boundaries on AI tutoring prompts.',
            'project_slugs' => ['vidyapilot', 'vidyapilot-app'],
            'related_services' => ['custom-software-development', 'mobile-app-development', 'laravel-development', 'ai-automation'],
            'faqs' => [
                [
                    'q' => 'What EdTech software has RS ORANGETECH built?',
                    'a' => 'Our portfolio includes VidyaPilot (a full-stack EdTech web platform with timed Olympiad test series and student/parent dashboards) and the VidyaPilot Android mobile learning application.',
                ],
                [
                    'q' => 'Can you build timed online exam portals capable of handling concurrent students?',
                    'a' => 'Yes. We architect indexed relational schemas, Redis state caching, and queue-backed scoring pipelines to keep exam delivery responsive during peak test windows.',
                ],
                [
                    'q' => 'Can AI study assistants stay limited to approved curriculum content?',
                    'a' => 'Yes. Through Retrieval-Augmented Generation (RAG), AI study guidance can retrieve answers strictly from indexed syllabus materials and approved question banks.',
                ],
            ],
        ],
    ],
];

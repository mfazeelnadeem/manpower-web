<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Brand Identity
    |--------------------------------------------------------------------------
    */

    'brand' => [
        'name' => 'TAQDEES',
        'legal_name' => 'TAQDEES Technical Services L.L.C S.O.C.',
        'tagline' => 'Integrated Engineering & Technical Execution',
        'established' => 'Corporate Portfolio — Demonstration Copy',
    ],

    /*
    |--------------------------------------------------------------------------
    | Local Brand Logo Assets
    |--------------------------------------------------------------------------
    |
    | Place the two supplied TAQDEES logo files at the paths below under
    | public/ without altering their original aspect ratios. Components render
    | them with object-contain and intrinsic proportions, falling back to an
    | architectural wordmark until the files are present.
    |
    */

    'logos' => [
        'dark' => 'images/brand/taqdees-logo-dark.png',
        'light' => 'images/brand/taqdees-logo-light.png',
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO Defaults
    |--------------------------------------------------------------------------
    */

    'seo' => [
        'title_separator' => '—',
        'default_title' => 'TAQDEES Technical Services L.L.C S.O.C. — Engineering, MEP & Technical Fit-Out',
        'default_description' => 'Precision building engineering, MEP systems, bespoke interior fit-out, and facilities maintenance delivered by TAQDEES Technical Services L.L.C S.O.C.',
        'og_type' => 'website',
        'og_image' => 'images/editorial/hero-architecture.webp',
    ],

    /*
    |--------------------------------------------------------------------------
    | Placeholder Contact Information (Fictional Demonstration Copy)
    |--------------------------------------------------------------------------
    */

    'contact' => [
        'email' => 'inquiries@taqdees-technical.example',
        'phone' => '+971 4 000 0000',
        'location' => 'Business District, Dubai, United Arab Emirates (Placeholder)',
        'hours' => 'Monday – Saturday, 08:00 – 18:00 GST',
    ],

    /*
    |--------------------------------------------------------------------------
    | Primary Navigation
    |--------------------------------------------------------------------------
    */

    'navigation' => [
        [
            'label' => 'Overview',
            'route' => 'home',
            'anchor' => '#introduction',
        ],
        [
            'label' => 'Services',
            'route' => 'home',
            'anchor' => '#services',
        ],
        [
            'label' => 'Philosophy',
            'route' => 'home',
            'anchor' => '#philosophy',
        ],
        [
            'label' => 'Projects',
            'route' => 'home',
            'anchor' => '#projects',
        ],
        [
            'label' => 'Capabilities',
            'route' => 'home',
            'anchor' => '#capabilities',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Hero Section
    |--------------------------------------------------------------------------
    */

    'hero' => [
        'eyebrow' => 'TAQDEES Technical Services L.L.C S.O.C.',
        'headline_prefix' => 'Precision engineering for',
        'headline_emphasis' => 'built environments.',
        'summary' => 'Multidisciplinary building systems, architectural fit-out, and lifecycle technical operations executed with quiet rigor.',
        'primary_cta' => [
            'label' => 'Explore Disciplines',
            'href' => '#services',
        ],
        'secondary_cta' => [
            'label' => 'Start an Inquiry',
            'href' => '#inquiry',
        ],
        'image' => [
            'src' => 'images/editorial/hero-architecture.webp',
            'alt' => 'Contemporary glass and limestone corporate tower atrium illuminated at dusk against a deep navy sky',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Editorial Introduction
    |--------------------------------------------------------------------------
    */

    'introduction' => [
        'index' => '01',
        'eyebrow' => 'Who We Are',
        'title' => 'Where structural discipline meets architectural finish.',
        'paragraphs' => [
            'TAQDEES Technical Services L.L.C S.O.C. brings mechanical, electrical, civil, and interior disciplines under one accountable technical roof. Every commission is approached as an integrated system—balancing hidden infrastructure reliability with the tactile clarity of the finished space.',
            'From live commercial assets requiring minimal operational disruption to ground-up technical fit-outs, our field engineers and site craftsmen coordinate drawings, tolerances, and commissioning protocols down to the millimeter.',
        ],
        'pillars' => [
            [
                'code' => 'MEP',
                'label' => 'Mechanical, Electrical & Plumbing',
            ],
            [
                'code' => 'FIT',
                'label' => 'Architectural Interior Contracting',
            ],
            [
                'code' => 'O&M',
                'label' => 'Preventive Technical Maintenance',
            ],
        ],
        'image' => [
            'src' => 'images/editorial/intro-engineering.webp',
            'alt' => 'Precision fluted travertine wall paneling meeting brushed dark aluminum ceiling trim and linear architectural lighting',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Services Showcase (6 Plausible Categories)
    |--------------------------------------------------------------------------
    */

    'services' => [
        'index' => '02',
        'eyebrow' => 'Technical Disciplines',
        'title' => 'Six core practices engineered for complex assets.',
        'lead' => 'Structured delivery across building services, interior architecture, industrial utilities, and ongoing facility stewardship.',
        'items' => [
            [
                'number' => '01',
                'title' => 'MEP Engineering & Building Systems',
                'category' => 'Core Infrastructure',
                'description' => 'Design coordination, installation, and balancing of HVAC, chilled-water networks, LV/MV electrical distribution, and intelligent building management controls.',
                'scope' => ['Chilled-Water & HVAC Plants', 'Switchgear & Power Reticulation', 'BMS & Metering Integration'],
                'image' => 'images/editorial/service-mep.webp',
                'alt' => 'Modern electrical switchgear gallery with copper busbars and overhead stainless cable trays',
                'icon' => 'Cpu',
            ],
            [
                'number' => '02',
                'title' => 'Architectural Interior Fit-Out',
                'category' => 'Spatial Execution',
                'description' => 'Turnkey execution of commercial offices, executive pavilions, bespoke joinery, stone cladding, acoustic partitioning, and concealed service coordination.',
                'scope' => ['Bespoke Joinery & Stonework', 'Acoustic Ceilings & Partitions', 'Turnkey Commercial Interiors'],
                'image' => 'images/editorial/service-fitout.webp',
                'alt' => 'Executive corporate pavilion interior featuring honed sandstone floors and walnut acoustic wall slats',
                'icon' => 'Layers',
            ],
            [
                'number' => '03',
                'title' => 'Facilities & Preventive Maintenance',
                'category' => 'Asset Stewardship',
                'description' => 'Scheduled preventive routines, thermographic diagnostics, corrective response, and multi-trade upkeep protecting uptime across occupied buildings.',
                'scope' => ['Planned Preventive Maintenance', '24/7 Corrective Call-Out Teams', 'Asset Condition Audits'],
                'image' => 'images/editorial/philosophy-craft.webp',
                'alt' => 'Immaculate mechanical plant room with insulated stainless piping and precision brass manifolds',
                'icon' => 'Wrench',
            ],
            [
                'number' => '04',
                'title' => 'Industrial & Technical Contracting',
                'category' => 'Heavy Facilities',
                'description' => 'Structural steel framing, high-bay climate systems, industrial epoxy flooring, compressed air lines, and utility infrastructure for technical hubs.',
                'scope' => ['Long-Span Steel & Mezzanines', 'Process Piping & Utilities', 'High-Bay Environmental Control'],
                'image' => 'images/editorial/project-industrial.webp',
                'alt' => 'Climate-controlled industrial facility interior with dark steel roof trusses and overhead HVAC ductwork',
                'icon' => 'Factory',
            ],
            [
                'number' => '05',
                'title' => 'Lighting, Power & Low-Current',
                'category' => 'Smart Systems',
                'description' => 'Architectural lighting control, standby power synchronization, structured fiber cabling, access security, and life-safety system integration.',
                'scope' => ['DALI Architectural Lighting', 'Structured Data & ELV', 'Life-Safety Interface Works'],
                'image' => 'images/editorial/hero-architecture.webp',
                'alt' => 'Architectural atrium lighting and structural glass engineering illuminated at dusk',
                'icon' => 'Zap',
            ],
            [
                'number' => '06',
                'title' => 'Civil Refurbishment & Envelope',
                'category' => 'Structural Care',
                'description' => 'Targeted structural modifications, waterproofing rehabilitation, facade glazing maintenance, and live-building spatial reconfigurations.',
                'scope' => ['Structural Retrofits & Slabs', 'Waterproofing & Sealants', 'Facade & Podium Renewal'],
                'image' => 'images/editorial/project-tower.webp',
                'alt' => 'Mixed-use commercial podium featuring cantilevered limestone canopy and illuminated glass facade',
                'icon' => 'Building2',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Brand Philosophy (Large Image-Led Section)
    |--------------------------------------------------------------------------
    */

    'philosophy' => [
        'index' => '03',
        'eyebrow' => 'Engineering Philosophy',
        'statement' => 'Every lasting space begins behind the wall.',
        'narrative' => 'True architectural elegance relies on unseen precision: silent airflow, balanced loads, clean service risers, and junctions built to be maintained effortlessly years after handover.',
        'principles' => [
            [
                'title' => 'Zero-Guesswork Coordination',
                'detail' => 'Shop drawings, clash checks, and site benchmarks verified before fabrication begins.',
            ],
            [
                'title' => 'Material Honesty',
                'detail' => 'Specification-grade metals, stone, and mechanical assemblies selected for longevity.',
            ],
            [
                'title' => 'Quiet Site Discipline',
                'detail' => 'Clean work zones, documented HSE routines, and predictable handover schedules.',
            ],
        ],
        'image' => [
            'src' => 'images/editorial/philosophy-craft.webp',
            'alt' => 'Precision aligned insulated stainless steel piping and brass valves inside a dark architectural mechanical plant room',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Selected Projects (4 Clearly Marked Demonstration Projects)
    |--------------------------------------------------------------------------
    */

    'projects' => [
        'index' => '04',
        'eyebrow' => 'Selected Works',
        'title' => 'Representative commissions across sectors.',
        'lead' => 'Note: The four case profiles below are fictional demonstration concepts illustrating TAQDEES Technical Services capabilities and layout presentation.',
        'items' => [
            [
                'code' => 'DEMO — 01',
                'title' => 'Al-Mina Commercial Podium',
                'sector' => 'Commercial & Envelope',
                'scope' => 'Podium Fit-Out, MEP Integration & Facade Illumination',
                'summary' => 'Fictional demonstration concept: Coordinated lobby stone cladding, architectural canopy lighting, and concealed high-capacity HVAC distribution for a multi-tenant waterfront podium.',
                'deliverables' => ['Lobby & Atrium Fit-Out', 'Chilled-Water Risers', 'DALI Lighting'],
                'image' => 'images/editorial/project-tower.webp',
                'alt' => 'Al-Mina Commercial Podium demonstration concept showing limestone canopy and dusk architectural lighting',
            ],
            [
                'code' => 'DEMO — 02',
                'title' => 'Meridian Logistics & Cold-Chain Hub',
                'sector' => 'Industrial Engineering',
                'scope' => 'Climate Control, Power Distribution & Epoxy Flooring',
                'summary' => 'Fictional demonstration concept: Long-span environmental ducting, high-bay LED lighting arrays, and seamless heavy-duty floor systems engineered for temperature-sensitive operations.',
                'deliverables' => ['Spiral Duct Network', 'LV Switchgear', 'Industrial Flooring'],
                'image' => 'images/editorial/project-industrial.webp',
                'alt' => 'Meridian Logistics Hub demonstration concept showing steel roof trusses and precision HVAC ductwork',
            ],
            [
                'code' => 'DEMO — 03',
                'title' => 'Crescent Executive Pavilion',
                'sector' => 'Architectural Interiors',
                'scope' => 'Turnkey Interior Fit-Out & Custom Joinery',
                'summary' => 'Fictional demonstration concept: Acoustic walnut wall paneling, honed travertine flooring, bronze shadow-gap trims, and silent displacement ventilation across an executive floorplate.',
                'deliverables' => ['Acoustic Timber Joinery', 'Travertine Paving', 'Concealed MEP'],
                'image' => 'images/editorial/service-fitout.webp',
                'alt' => 'Crescent Executive Pavilion demonstration concept featuring walnut slats and warm sandstone interior',
            ],
            [
                'code' => 'DEMO — 04',
                'title' => 'Harbor District Central Plant',
                'sector' => 'MEP & Utilities',
                'scope' => 'Chilled-Water Manifold & Switchgear Modernization',
                'summary' => 'Fictional demonstration concept: Phased live-building replacement of primary chilled-water headers, variable-frequency drives, and copper busbar switchgear with zero unscheduled outage.',
                'deliverables' => ['Manifold Fabrication', 'VFD Commissioning', 'Thermal Insulation'],
                'image' => 'images/editorial/service-mep.webp',
                'alt' => 'Harbor District Central Plant demonstration concept showing modern electrical switchgear and copper busbars',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Capabilities & Execution Process
    |--------------------------------------------------------------------------
    */

    'capabilities' => [
        'index' => '05',
        'eyebrow' => 'Methodology & Delivery',
        'title' => 'A measured four-stage execution framework.',
        'lead' => 'Every engagement follows a transparent engineering sequence from initial site audit to post-handover technical support.',
        'stages' => [
            [
                'step' => '01',
                'title' => 'Site Survey & Diagnostics',
                'description' => 'As-built verification, load assessment, spatial laser/tape benchmarking, and risk identification prior to mobilization.',
            ],
            [
                'step' => '02',
                'title' => 'Technical Coordination',
                'description' => 'Detailed shop drawings, MEP-to-architecture clash resolution, material submittals, and phased work sequencing.',
            ],
            [
                'step' => '03',
                'title' => 'Controlled Site Execution',
                'description' => 'Dedicated trade supervision, quality hold-points, tidy containment in live facilities, and continuous HSE compliance.',
            ],
            [
                'step' => '04',
                'title' => 'Testing, Commissioning & Care',
                'description' => 'Air and water balancing, electrical load verification, O&M manuals, and structured preventive maintenance handover.',
            ],
        ],
        'image' => [
            'src' => 'images/editorial/service-mep.webp',
            'alt' => 'High-voltage electrical and HVAC building automation gallery with precision cable trays and copper busbars',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Full-Width Project Inquiry CTA
    |--------------------------------------------------------------------------
    */

    'cta' => [
        'eyebrow' => 'Project Inquiries',
        'title' => 'Planning a technical fit-out, MEP upgrade, or facility contract?',
        'description' => 'Share your project brief, scope drawings, or maintenance requirements with our engineering desk for a structured technical review. (Placeholder inquiry details.)',
        'primary_action' => [
            'label' => 'Email Engineering Desk',
            'href' => 'mailto:inquiries@taqdees-technical.example?subject=Project%20Inquiry%20%E2%80%94%20TAQDEES',
        ],
        'secondary_action' => [
            'label' => 'View Contact Details',
            'href' => '#contact',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Footer Structure
    |--------------------------------------------------------------------------
    */

    'footer' => [
        'summary' => 'Multidisciplinary engineering, interior fit-out, and technical maintenance delivered with disciplined execution and architectural clarity. (Demonstration corporate profile.)',
        'columns' => [
            [
                'heading' => 'Navigation',
                'links' => [
                    ['label' => 'Overview', 'href' => '#introduction'],
                    ['label' => 'Technical Services', 'href' => '#services'],
                    ['label' => 'Engineering Philosophy', 'href' => '#philosophy'],
                    ['label' => 'Selected Works (Demo)', 'href' => '#projects'],
                    ['label' => 'Execution Process', 'href' => '#capabilities'],
                ],
            ],
            [
                'heading' => 'Core Practices',
                'links' => [
                    ['label' => 'MEP & Building Systems', 'href' => '#services'],
                    ['label' => 'Architectural Interior Fit-Out', 'href' => '#services'],
                    ['label' => 'Facilities & Preventive Care', 'href' => '#services'],
                    ['label' => 'Industrial Contracting', 'href' => '#services'],
                    ['label' => 'Project Inquiries', 'href' => '#inquiry'],
                ],
            ],
        ],
    ],

];

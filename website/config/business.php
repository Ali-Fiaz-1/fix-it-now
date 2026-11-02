<?php

/*
 * Site content model.
 *
 * The page map below is the single source of truth for routing, navigation,
 * breadcrumbs, and per-page metadata. Paths are canonicalized from the
 * `Urls Structure` sheet of ../Fix It Now Garage Door.xlsx; see
 * CONTENT-SOURCES.md for the duplicate and double-slash entries reconciled here.
 *
 * Copy uses only verified business facts. No ratings, testimonials, license
 * numbers, guarantees, arrival windows, years in business, or job counts.
 */

return [
    'name' => 'Fix It Now Garage Doors',
    'phone' => '(480) 858-0170',
    'phone_link' => '+14808580170',
    'email' => 'fixitnowgaragedoors@gmail.com',
    'address' => '2401 W Southern Ave, Suite 250, Tempe, AZ 85282',
    'google' => 'https://share.google/ImKp5XlmVEDMGYYeC',
    'areas' => ['Tempe', 'Mesa', 'Chandler', 'Scottsdale', 'Gilbert', 'Phoenix', 'Glendale', 'Peoria', 'Goodyear', 'Avondale', 'Paradise Valley'],

    'services' => [
        ['id' => 'residential', 'title' => 'Residential garage doors', 'tag' => 'FOR YOUR HOME', 'description' => 'A smoother morning. A better first impression. Installation, replacement, and repairs for the door you use every day.', 'detail' => 'Tell us about your door, the issue you are experiencing, or the style you have in mind. We can help with residential overhead doors, repairs, and replacement installations.', 'path' => '/services/residential-garage-doors/'],
        ['id' => 'commercial', 'title' => 'Commercial garage doors', 'tag' => 'FOR YOUR BUSINESS', 'description' => 'Keep your operation moving with installation, maintenance, and repairs for commercial overhead doors.', 'detail' => 'From a damaged panel to a complete door replacement, talk to us about your facility’s overhead doors and commercial dock door needs.', 'path' => '/services/commercial-garage-doors/'],
        ['id' => 'springs', 'title' => 'Garage door spring repair', 'tag' => 'RESTORE THE BALANCE', 'description' => 'A broken spring can bring everything to a stop. Let an experienced professional get your door moving again.', 'detail' => 'If you suspect a broken spring, stop operating the door and call us. We handle spring replacement for residential and commercial garage doors.', 'path' => '/services/garage-door-spring-repair/'],
        ['id' => 'emergency', 'title' => 'Emergency repairs', 'tag' => 'HERE WHEN IT MATTERS', 'description' => 'Stuck open or stuck shut? Get help when you need it, with no extra charge for emergency service.', 'detail' => 'Call any time for emergency garage door service. Repair pricing depends on the issue; we do not add an extra emergency-service fee.', 'path' => '/services/emergency-repairs/'],
    ],

    'commercial' => [
        ['Dock levelers', 'Installation, repair, and maintenance for smoother loading and unloading.'],
        ['Loading dock pumps', 'Installation and repair of pumps that remove water from dock wells.'],
        ['Forklift armor', 'Protective bollards to help shield garage door tracks from forklift impacts.'],
        ['Forklift service', 'Service and maintenance to help keep your warehouse equipment moving.'],
        ['Steel entry doors', 'Commercial steel entry door installation and replacement.'],
        ['Welding service', 'Welding for loading dock railings, bollards, and commercial metalwork.'],
    ],

    'faqs' => [
        ['My garage door won’t open. What should I do?', 'Stop trying to operate it if it is stuck, crooked, or making unusual noises. Call us and describe what is happening so we can discuss the next step.'],
        ['Do you charge extra for emergency service?', 'No. We do not add an extra emergency-service charge. The repair itself is priced after the problem has been assessed. Call us to discuss your door.'],
        ['Can you repair both home and commercial doors?', 'Yes. We install and repair residential and commercial garage doors, including overhead doors and spring systems. We also service loading dock equipment.'],
        ['Can I replace a garage door spring myself?', 'Garage door springs are under significant tension. Leave spring repairs to an experienced professional and avoid operating a door with a suspected broken spring.'],
        ['Which areas do you serve?', 'We are based in Tempe and serve the surrounding Phoenix-area communities listed below. Call with your location and service needs to confirm availability.'],
    ],

    /*
     * Header and footer navigation. `path` on a group makes the group label a
     * real destination; `Commercial` has no hub page in the workbook, so its
     * trigger only opens the submenu rather than inventing a URL.
     */
    'nav' => [
        ['label' => 'Services', 'path' => '/services/', 'children' => [
            '/services/garage-door-services/',
            '/services/residential-garage-doors/',
            '/services/commercial-garage-doors/',
            '/services/garage-door-spring-repair/',
            '/services/emergency-repairs/',
        ]],
        ['label' => 'Commercial', 'children' => [
            '/commercial-services/dock-levelers/',
            '/commercial-services/loading-dock-pumps/',
            '/commercial-services/forklift-armor/',
            '/commercial-services/forklift-service/',
            '/commercial-services/steel-entry-doors/',
            '/commercial-services/welding-service/',
        ]],
        ['label' => 'Service areas', 'path' => '/service-areas/', 'children' => [
            '/mesa-az/', '/chandler-az/', '/scottsdale-az/', '/gilbert-az/', '/phoenix-az/',
            '/glendale-az/', '/peoria-az/', '/goodyear-az/', '/avondale-az/', '/paradise-valley-az/',
        ]],
        ['label' => 'About', 'path' => '/about-us/'],
        ['label' => 'Blog', 'path' => '/blogs/'],
        ['label' => 'FAQs', 'path' => '/faqs/'],
        ['label' => 'Contact', 'path' => '/contact-us/'],
    ],

    /*
     * Every non-home page. Keyed by canonical path (leading and trailing slash).
     * `index` lists child paths rendered as a card grid on hub pages.
     */
    'pages' => [
        '/services/' => [
            'nav' => 'Services',
            'title' => 'Garage door services',
            'lead' => 'Services',
            'meta_title' => 'Garage Door Services in Tempe, AZ',
            'meta' => 'Residential and commercial garage door installation, repair, spring repair, and emergency service in Tempe, AZ and across the Valley.',
            'intro' => 'Doors, springs, openers, and the loading dock equipment around them. One local team for the things that have to keep moving.',
            'points' => [
                'Residential and commercial garage door installation and replacement.',
                'Repairs for overhead doors, panels, tracks, and spring systems.',
                'Emergency service around the clock, with no extra emergency-service fee.',
                'Loading dock equipment and commercial metalwork for facilities.',
            ],
            'index' => [
                '/services/garage-door-services/',
                '/services/residential-garage-doors/',
                '/services/commercial-garage-doors/',
                '/services/garage-door-spring-repair/',
                '/services/emergency-repairs/',
            ],
        ],

        '/services/garage-door-services/' => [
            'nav' => 'Garage door services',
            'title' => 'Garage door services in Tempe, AZ',
            'lead' => 'Repair & installation',
            'meta_title' => 'Garage Door Services in Tempe, AZ',
            'meta' => 'Garage door repair, installation, and replacement in Tempe, AZ. Residential and commercial. Call (480) 858-0170.',
            'intro' => 'Whether the door is noisy, crooked, stuck, or simply past its best years, tell us what it is doing and we will talk through the options.',
            'points' => [
                'Garage door repair and troubleshooting for homes and businesses.',
                'New garage door installation and full door replacement.',
                'Spring, panel, track, and hardware replacement.',
                'Local service from a Tempe base, across the surrounding Valley.',
            ],
        ],

        '/services/residential-garage-doors/' => [
            'nav' => 'Residential garage doors',
            'title' => 'Residential garage doors in Tempe, AZ',
            'lead' => 'For your home',
            'meta_title' => 'Residential Garage Doors in Tempe, AZ',
            'meta' => 'Residential garage door installation, repair, and replacement in Tempe, AZ. Overhead and roll-up doors. Call (480) 858-0170.',
            'intro' => 'For most homes it is the largest moving thing you own and the door you actually use most. We install, repair, and replace residential overhead doors.',
            'points' => [
                'Residential garage door installation and replacement.',
                'Repairs for overhead and roll-up residential doors.',
                'Spring replacement and hardware maintenance.',
                'Honest conversation about whether a repair or a replacement makes more sense.',
            ],
        ],

        '/services/commercial-garage-doors/' => [
            'nav' => 'Commercial garage doors',
            'title' => 'Commercial garage doors in Tempe, AZ',
            'lead' => 'For your business',
            'meta_title' => 'Commercial Garage Doors in Tempe, AZ',
            'meta' => 'Commercial garage door installation, repair, maintenance, and replacement in Tempe, AZ. Overhead and dock doors. Call (480) 858-0170.',
            'intro' => 'When a commercial door stops, so does the work behind it. We install, maintain, and repair commercial overhead and dock doors.',
            'points' => [
                'Commercial garage door installation and replacement.',
                'Overhead door repair, including panel and track damage.',
                'Commercial dock door installation and service.',
                'Scheduled maintenance to help keep facility doors working.',
            ],
        ],

        '/services/garage-door-spring-repair/' => [
            'nav' => 'Spring repair',
            'title' => 'Garage door spring repair in Tempe, AZ',
            'lead' => 'Restore the balance',
            'meta_title' => 'Garage Door Spring Repair in Tempe, AZ',
            'meta' => 'Garage door spring repair and replacement in Tempe, AZ for residential and commercial doors. Call (480) 858-0170.',
            'intro' => 'Springs carry the weight of the door. When one breaks, the door becomes heavy, unbalanced, and unsafe to operate.',
            'points' => [
                'Spring replacement for residential and commercial garage doors.',
                'If you suspect a broken spring, stop operating the door and call us.',
                'Garage door springs are under significant tension and are not a DIY repair.',
                'Emergency spring service available, with no extra emergency-service fee.',
            ],
        ],

        '/services/emergency-repairs/' => [
            'nav' => 'Emergency repairs',
            'title' => 'Emergency garage door repairs',
            'lead' => 'Here when it matters',
            'meta_title' => 'Emergency Garage Door Repairs in Tempe, AZ',
            'meta' => '24/7 emergency garage door repair in Tempe, AZ, with no extra emergency-service fee. Residential and commercial. Call (480) 858-0170.',
            'intro' => 'A door stuck open is a security problem. A door stuck shut is a logistics problem. Call any time and tell us what is happening.',
            'points' => [
                'Emergency garage door service available 24 hours a day, 7 days a week.',
                'No extra emergency-service charge added to the visit.',
                'Repair pricing depends on the issue and is discussed after assessment.',
                'Residential and commercial emergency repairs.',
            ],
        ],

        '/commercial-services/dock-levelers/' => [
            'nav' => 'Dock levelers',
            'title' => 'Dock levelers in Tempe, AZ',
            'lead' => 'Loading dock equipment',
            'meta_title' => 'Dock Leveler Services in Tempe, AZ',
            'meta' => 'Dock leveler installation, repair, and maintenance in Tempe, AZ. Commercial loading dock service. Call (480) 858-0170.',
            'intro' => 'The leveler bridges the gap between your dock and the trailer. When it stops working properly, loading slows down and gets riskier.',
            'points' => [
                'Dock leveler installation and replacement.',
                'Dock leveler repair, including rusted and damaged equipment.',
                'Ongoing dock leveler maintenance for busy facilities.',
                'Emergency dock leveler service available 24/7.',
            ],
        ],

        '/commercial-services/loading-dock-pumps/' => [
            'nav' => 'Loading dock pumps',
            'title' => 'Loading dock pumps in Tempe, AZ',
            'lead' => 'Loading dock equipment',
            'meta_title' => 'Loading Dock Pumps in Tempe, AZ',
            'meta' => 'Loading dock pump installation and repair in Tempe, AZ. Dock well water removal and drainage. Call (480) 858-0170.',
            'intro' => 'A dock well that holds water damages equipment and makes the dock unsafe. Dock pumps move that water back out.',
            'points' => [
                'Loading dock pump installation and replacement.',
                'Dock well pump repair and drainage troubleshooting.',
                'Commercial loading dock pump service and maintenance.',
                'Emergency dock pump service available 24/7.',
            ],
        ],

        '/commercial-services/forklift-armor/' => [
            'nav' => 'Forklift armor',
            'title' => 'Forklift armor in Tempe, AZ',
            'lead' => 'Impact protection',
            'meta_title' => 'Forklift Armor in Tempe, AZ',
            'meta' => 'Forklift armor and impact protection in Tempe, AZ. Protective bollards for garage door tracks and dock areas. Call (480) 858-0170.',
            'intro' => 'One forklift strike can put a door track out of service. Protective bollards take the impact so the door does not.',
            'points' => [
                'Protective bollards to help shield garage door tracks from forklift impacts.',
                'Forklift impact protection for dock and warehouse areas.',
                'Installation designed around how your facility actually moves.',
                'Emergency forklift armor service available 24/7.',
            ],
        ],

        '/commercial-services/forklift-service/' => [
            'nav' => 'Forklift service',
            'title' => 'Forklift service in Tempe, AZ',
            'lead' => 'Warehouse equipment',
            'meta_title' => 'Forklift Service in Tempe, AZ',
            'meta' => 'Forklift repair, service, and maintenance in Tempe, AZ for warehouse and dock operations. Call (480) 858-0170.',
            'intro' => 'Service and maintenance to help keep your warehouse equipment moving, alongside the doors and docks it works around.',
            'points' => [
                'Forklift repair and troubleshooting.',
                'Forklift maintenance for warehouse and dock operations.',
                'Commercial and electric forklift service.',
                'Emergency forklift service available 24/7.',
            ],
        ],

        '/commercial-services/steel-entry-doors/' => [
            'nav' => 'Steel entry doors',
            'title' => 'Steel entry doors in Tempe, AZ',
            'lead' => 'Commercial entry',
            'meta_title' => 'Steel Entry Doors in Tempe, AZ',
            'meta' => 'Commercial steel entry door installation and replacement in Tempe, AZ. Steel walk doors and metal doors. Call (480) 858-0170.',
            'intro' => 'The walk door beside the bay takes more daily use than anything else on the building. Steel holds up to it.',
            'points' => [
                'Commercial steel entry door installation and replacement.',
                'Steel walk doors for warehouse and dock entrances.',
                'Commercial metal door hardware and frames.',
                'Emergency steel entry door service available 24/7.',
            ],
        ],

        '/commercial-services/welding-service/' => [
            'nav' => 'Welding service',
            'title' => 'Welding service in Tempe, AZ',
            'lead' => 'Commercial metalwork',
            'meta_title' => 'Commercial Welding Service in Tempe, AZ',
            'meta' => 'Commercial and mobile welding service in Tempe, AZ. Dock railings, bollards, gates, and metalwork. Call (480) 858-0170.',
            'intro' => 'Welding for loading dock railings, bollards, gates, and the commercial metalwork that keeps a facility intact.',
            'points' => [
                'Commercial welding for dock railings, bollards, and metalwork.',
                'Metal and steel welding service.',
                'Commercial gate and metal gate repair.',
                'Emergency welding service available 24/7.',
            ],
        ],

        '/service-areas/' => [
            'nav' => 'Service areas',
            'title' => 'Service areas',
            'lead' => 'Close to home',
            'meta_title' => 'Garage Door Service Areas | Tempe & the Phoenix Valley',
            'meta' => 'Garage door repair and installation across Tempe, Mesa, Chandler, Scottsdale, Gilbert, Phoenix, Glendale, Peoria, Goodyear, Avondale, and Paradise Valley, AZ.',
            'intro' => 'We are based in Tempe and serve the surrounding Phoenix-area communities. Call with your location and service needs to confirm availability.',
            'points' => [
                'Residential and commercial service across the Valley.',
                'Emergency service available 24/7 in the areas we cover.',
                'Loading dock and warehouse equipment service for facilities.',
                'Call to confirm service at your specific location.',
            ],
            'index' => [
                '/mesa-az/', '/chandler-az/', '/scottsdale-az/', '/gilbert-az/', '/phoenix-az/',
                '/glendale-az/', '/peoria-az/', '/goodyear-az/', '/avondale-az/', '/paradise-valley-az/',
            ],
        ],

        '/about-us/' => [
            'nav' => 'About us',
            'title' => 'The right fix. The right people.',
            'lead' => 'Your local door people',
            'meta_title' => 'About Fix It Now Garage Doors | Tempe, AZ',
            'meta' => 'Fix It Now Garage Doors is a Tempe, AZ garage door company serving homes and businesses across the Phoenix Valley.',
            'intro' => 'A working door is a small thing that makes a big difference. Our commitment is simple: quality work at a fair price, respect for every customer, and care for the homes and businesses we serve.',
            'points' => [
                'Based at 2401 W Southern Ave, Suite 250, Tempe, AZ 85282.',
                'Residential and commercial garage door experience.',
                'Loading dock equipment, forklift service, and commercial welding.',
                'Emergency help without an extra emergency-service fee.',
            ],
        ],

        '/contact-us/' => [
            'nav' => 'Contact us',
            'title' => 'Door not working? Let’s fix it now.',
            'lead' => 'Let’s open up your day',
            'meta_title' => 'Contact Fix It Now Garage Doors | Tempe, AZ',
            'meta' => 'Call (480) 858-0170 or email fixitnowgaragedoors@gmail.com. Garage door service in Tempe, AZ. Emergency service available 24/7.',
            'intro' => 'Tell us what is happening and where you are, and we will talk through your service needs and availability.',
            'points' => [
                'Call (480) 858-0170 — emergency service available 24/7.',
                'Email fixitnowgaragedoors@gmail.com.',
                'Visit 2401 W Southern Ave, Suite 250, Tempe, AZ 85282.',
                'No extra emergency-service charge.',
            ],
            'contact' => true,
        ],

        '/blogs/' => [
            'nav' => 'Blog',
            'title' => 'Blog',
            'lead' => 'Notes from the field',
            'meta_title' => 'Blog | Fix It Now Garage Doors',
            'meta' => 'Garage door maintenance and repair notes from Fix It Now Garage Doors in Tempe, AZ.',
            'intro' => 'We are putting this section together. In the meantime, if you have a question about your door, calling us is the fastest way to get a real answer.',
            'empty' => 'No posts published yet.',
        ],

        '/faqs/' => [
            'nav' => 'FAQs',
            'title' => 'Before you open the door.',
            'lead' => 'Good questions',
            'meta_title' => 'Garage Door FAQs | Fix It Now Garage Doors, Tempe AZ',
            'meta' => 'Answers to common garage door questions about emergency service, spring repair, and the areas we serve in Tempe, AZ.',
            'intro' => 'Have something else in mind? We are a phone call away.',
            'faqs' => true,
        ],
    ],

    /*
     * Location pages. The focus service for each city comes from the
     * `Areas Pages Urls` block (rows 37-46) of the workbook.
     */
    'locations' => [
        ['city' => 'Mesa', 'path' => '/mesa-az/', 'focus' => 'Commercial garage doors', 'focus_path' => '/services/commercial-garage-doors/'],
        ['city' => 'Chandler', 'path' => '/chandler-az/', 'focus' => 'Garage door services', 'focus_path' => '/services/garage-door-services/'],
        ['city' => 'Scottsdale', 'path' => '/scottsdale-az/', 'focus' => 'Emergency repairs', 'focus_path' => '/services/emergency-repairs/'],
        ['city' => 'Gilbert', 'path' => '/gilbert-az/', 'focus' => 'Garage door spring repair', 'focus_path' => '/services/garage-door-spring-repair/'],
        ['city' => 'Phoenix', 'path' => '/phoenix-az/', 'focus' => 'Residential garage doors', 'focus_path' => '/services/residential-garage-doors/'],
        ['city' => 'Glendale', 'path' => '/glendale-az/', 'focus' => 'Commercial garage doors', 'focus_path' => '/services/commercial-garage-doors/'],
        ['city' => 'Peoria', 'path' => '/peoria-az/', 'focus' => 'Forklift service', 'focus_path' => '/commercial-services/forklift-service/'],
        ['city' => 'Goodyear', 'path' => '/goodyear-az/', 'focus' => 'Loading dock pumps', 'focus_path' => '/commercial-services/loading-dock-pumps/'],
        ['city' => 'Avondale', 'path' => '/avondale-az/', 'focus' => 'Steel entry doors', 'focus_path' => '/commercial-services/steel-entry-doors/'],
        ['city' => 'Paradise Valley', 'path' => '/paradise-valley-az/', 'focus' => 'Welding service', 'focus_path' => '/commercial-services/welding-service/'],
    ],
];

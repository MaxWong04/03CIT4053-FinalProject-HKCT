<?php
/* =========================================================================
   Group Number: Group 7
   Group Members: S24810493 WONG Lai Man (Max), YULIN LIAO, JIEYI WANG
   Date: 2026-11-27
   Assignment Title: Final Project Part II - HKCS Dynamic Website (PHP + XML)
   File Description: Global data loader. Events and FAQ records are no longer
                     hard-coded here: they are read from data/events.xml and
                     data/faqs.xml on every request, so editing the XML updates
                     every page that lists them (home, listing, detail, FAQ).
   ========================================================================= */

require_once __DIR__ . '/xml_helper.php';

if (!defined('HKCS_DATA_LOADED')) {
    define('HKCS_DATA_LOADED', true);

    // --- HKCS Secretariat contact details (static site chrome) ---
    $contactInfo = [
        'address' => 'Room 1003, 10/F, Harbour Crystal Centre, 100 Granville Road, Tsim Sha Tsui East, Kowloon, Hong Kong',
        'email'   => 'hkcs@hkcs.org.hk',
        'phone'   => '(852) 2834-2228'
    ];

    // --- Primary navigation items connecting the eight project pages ---
    $navItems = [
        ['text' => 'HOME',                'url' => 'index.php'],
        ['text' => 'EVENTS & PROGRAMMES', 'url' => 'events.php'],
        ['text' => 'FEATURED SUMMIT',     'url' => 'event-detail.php?id=2'],
        ['text' => 'FAQ',                 'url' => 'faq.php'],
        ['text' => 'CONTACT US',          'url' => 'contact.php'],
        ['text' => 'MEMBER LOGIN',        'url' => 'login.php'],
        ['text' => 'REGISTER',            'url' => 'register.php']
    ];

    // --- Hero carousel banners (local relative paths only) ---
    $carouselBanners = [
        ['image' => 'assets/img/banner-ebook-2025.jpg',    'alt' => 'HKCS Collection of Articles 2025',          'fallback' => 'assets/img/hkcs-logo.png'],
        ['image' => 'assets/img/banner-iam-smart.jpg',     'alt' => 'HKCS Digital Membership Card on iAM Smart', 'fallback' => 'assets/img/hkcs-logo.png'],
        ['image' => 'assets/img/banner-corp-member.jpg',   'alt' => 'HKCS New Corporate Membership Packages',    'fallback' => 'assets/img/hkcs-logo.png'],
        ['image' => 'assets/img/banner-ciso-board.jpg',    'alt' => 'HKCS CISO Board and 55th Anniversary',      'fallback' => 'assets/img/hkcs-logo.png'],
        ['image' => 'assets/img/banner-student-promo.jpg', 'alt' => 'Join HKCS Student Membership for FREE',     'fallback' => 'assets/img/hkcs-logo.png']
    ];

    // --- Functional units shown on the home page ---
    $functionalUnits = [
        [
            'title' => 'CIO Board',
            'desc'  => 'The CIO Board is a group of CIOs and Heads of IT from prominent organizations in Hong Kong providing a strategic platform for knowledge sharing.',
            'link'  => 'events.php'
        ],
        [
            'title' => 'CISO Board',
            'desc'  => 'The CISO Board brings together Chief Information Security Officers to share threat intelligence and elevate cybersecurity standards.',
            'link'  => 'event-detail.php?id=2'
        ],
        [
            'title' => 'Specialist Groups',
            'desc'  => 'HKCS Specialist Groups (SG) form the cornerstone of technical excellence in Artificial Intelligence, Cyber Security, FinTech, and Robotics.',
            'link'  => 'events.php'
        ],
        [
            'title' => 'Industry Groups',
            'desc'  => 'Serving as a bridge between IT professionals and sector leaders across Construction, Health Tech, Retail Tech, and Startups.',
            'link'  => 'contact.php'
        ],
        [
            'title' => 'iLEAP',
            'desc'  => 'IT Leadership Accelerator Platform (iLEAP) empowers mid-to-senior IT managers with executive leadership capabilities.',
            'link'  => 'register.php'
        ],
        [
            'title' => 'FACE Club',
            'desc'  => 'The first ICT women club in Hong Kong dedicated to attracting, connecting, and engaging female IT talent.',
            'link'  => 'faq.php'
        ]
    ];

    /* ---------------------------------------------------------------
       Load records from XML. Every page receives plain PHP arrays, so the
       templates never need to know that the storage is XML.
       --------------------------------------------------------------- */

    // Items table: data/events.xml -> $upcomingEvents
    $eventXml = xml_load('events.xml', 'events');
    $upcomingEvents = [];
    foreach ($eventXml->event as $eventNode) {
        $upcomingEvents[] = xml_event_to_array($eventNode);
    }

    // FAQ table: data/faqs.xml -> $faqs
    $faqXml = xml_load('faqs.xml', 'faqs');
    $faqs = [];
    foreach ($faqXml->faq as $faqNode) {
        $faqs[] = [
            'id'       => (int)$faqNode->id,
            'question' => x_text($faqNode, 'question'),
            'answer'   => x_text($faqNode, 'answer'),   // trusted static markup
        ];
    }
}

<?php

declare(strict_types=1);

const BUSINESS = [
    'name' => 'Royal Kitchen Solution',
    'shortName' => 'RKS',
    'tagline' => 'Kitchen Chimney Service & Repair',
    'phoneDisplay' => '7011546526',
    'phoneHref' => 'tel:+917011546526',
    'email' => 'info@Royalkitchensolution.com',
    'emailHref' => 'mailto:info@Royalkitchensolution.com',
    'whatsappBase' => 'https://wa.me/917011546526',
];

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function buildWhatsAppLink(string $message): string
{
    return BUSINESS['whatsappBase'] . '?text=' . rawurlencode($message);
}

$whatsappDefaultHref = buildWhatsAppLink(
    'Hello Royal Kitchen Solution, I would like to book a kitchen chimney service.'
);

$navLinks = [
    ['label' => 'Home', 'href' => '#home'],
    ['label' => 'About Us', 'href' => '#about'],
    ['label' => 'Services', 'href' => '#services'],
    ['label' => 'Pricing', 'href' => '#pricing'],
    ['label' => 'Gallery', 'href' => '#gallery'],
    ['label' => 'Contact Us', 'href' => '#contact'],
];

$services = [
    [
        'id' => 'chimney-cleaning',
        'title' => 'Chimney Cleaning',
        'description' => 'Deep cleaning, grease removal and filter cleaning to restore strong suction and keep your kitchen smoke-free.',
        'highlights' => ['Deep degreasing', 'Baffle & mesh cleaning', 'Oil tray wash'],
    ],
    [
        'id' => 'chimney-repair',
        'title' => 'Chimney Repair',
        'description' => 'Repair services for motor, suction, touch panel, noise, and everyday operational problems.',
        'highlights' => ['Suction troubleshooting', 'Switch & PCB check', 'Doorstep repair'],
    ],
    [
        'id' => 'chimney-installation',
        'title' => 'Chimney Installation',
        'description' => 'Professional kitchen chimney fitting, ducting alignment, and secure wall-mounted installation.',
        'highlights' => ['Accurate mounting', 'Duct pipe setup', 'Final suction test'],
    ],
    [
        'id' => 'filter-replacement',
        'title' => 'Filter Replacement',
        'description' => 'Filter inspection and replacement for damaged, clogged, or worn-out baffle and mesh filters.',
        'highlights' => ['Filter condition check', 'Proper fitment', 'Improved airflow'],
    ],
    [
        'id' => 'motor-repair',
        'title' => 'Motor Repair',
        'description' => 'Chimney motor inspection, servicing, and repair for weak suction, overheating, or unusual vibration.',
        'highlights' => ['Motor & blower check', 'Noise reduction', 'Performance testing'],
    ],
    [
        'id' => 'annual-maintenance',
        'title' => 'Annual Maintenance',
        'description' => 'Regular chimney maintenance and periodic servicing to prevent heavy grease buildup and sudden breakdowns.',
        'highlights' => ['Scheduled checkups', 'Preventive cleaning', 'Priority support'],
    ],
];

$whyChooseUs = [
    [
        'title' => 'Professional Service',
        'description' => 'Neat, structured doorstep chimney service that keeps your countertops and cooking area clean.',
    ],
    [
        'title' => 'Experienced Technicians',
        'description' => 'Trained technicians equipped to inspect, clean, install, and repair kitchen chimneys carefully.',
    ],
    [
        'title' => 'Affordable Pricing',
        'description' => 'Fair, transparent charges shared after inspection or over a quick call before any work begins.',
    ],
    [
        'title' => 'Convenient Booking',
        'description' => 'Quick booking via direct phone call or WhatsApp at a time that suits your household.',
    ],
    [
        'title' => 'Quality Workmanship',
        'description' => 'Thorough degreasing, secure mounting, and careful post-service checks on every chimney.',
    ],
    [
        'title' => 'Customer Support',
        'description' => 'Responsive assistance on call and WhatsApp from initial enquiry through service completion.',
    ],
];

// TODO: Replace "Starting at ₹___" / "Price on Inspection" with confirmed pricing before launch.
$pricingItems = [
    [
        'id' => 'chimney-inspection',
        'title' => 'Chimney Inspection',
        'priceLabel' => 'Price on Inspection',
        'description' => 'Complete on-site checkup of suction, motor, filters, ducting, and electrical controls.',
        'features' => ['Suction & airflow diagnosis', 'Motor & filter inspection', 'Clear estimate before work'],
        'popular' => false,
    ],
    [
        'id' => 'chimney-deep-cleaning',
        'title' => 'Chimney Deep Cleaning',
        'priceLabel' => 'Starting at ₹___',
        'description' => 'Intensive degreasing of hood, baffle/mesh filters, oil collector, and blower housing.',
        'features' => ['Heavy grease & oil removal', 'Filter & oil-tray deep wash', 'Clean post-service finish'],
        'popular' => true,
    ],
    [
        'id' => 'chimney-repair',
        'title' => 'Chimney Repair',
        'priceLabel' => 'Price on Inspection',
        'description' => 'Targeted repair for low suction, noisy operation, touch panel, or power issues.',
        'features' => ['Fault diagnosis at doorstep', 'Careful component repair', 'Post-repair testing'],
        'popular' => false,
    ],
    [
        'id' => 'chimney-installation',
        'title' => 'Chimney Installation',
        'priceLabel' => 'Starting at ₹___',
        'description' => 'Secure wall-mounted fitting, height alignment, and ducting setup for new chimneys.',
        'features' => ['Proper height & level fitting', 'Duct pipe connection', 'Operational & suction check'],
        'popular' => false,
    ],
    [
        'id' => 'filter-replacement',
        'title' => 'Filter Replacement',
        'priceLabel' => 'Price on Inspection',
        'description' => 'Inspection and replacement of damaged or worn-out kitchen chimney filters.',
        'features' => ['Filter size & type check', 'Clean, snug replacement', 'Restored kitchen airflow'],
        'popular' => false,
    ],
    [
        'id' => 'motor-repair',
        'title' => 'Motor Repair',
        'priceLabel' => 'Price on Inspection',
        'description' => 'Specialized chimney motor servicing and repair for smooth, quiet suction.',
        'features' => ['Motor & capacitor inspection', 'Vibration & noise check', 'Full run-time verification'],
        'popular' => false,
    ],
];

$howItWorks = [
    [
        'step' => '01',
        'title' => 'Book Your Service',
        'description' => 'Call 7011546526, message on WhatsApp, or submit the quick enquiry form.',
    ],
    [
        'step' => '02',
        'title' => 'Share Your Details',
        'description' => 'Let us know your chimney service need, location, and any issue you are facing.',
    ],
    [
        'step' => '03',
        'title' => 'Technician Visit',
        'description' => 'Our technician visits your doorstep, inspects the chimney, and confirms the estimate.',
    ],
    [
        'step' => '04',
        'title' => 'Get Your Service Done',
        'description' => 'Enjoy a clean, high-suction, and smoke-free kitchen chimney.',
    ],
];

// TODO: Replace demo images in /images with real chimney service photos before publishing.
$galleryItems = [
    [
        'id' => 'gallery-1',
        'src' => 'images/gallery-dirty-filter.jpg',
        'alt' => 'Heavily greased stainless steel kitchen chimney baffle filter before deep cleaning',
        'title' => 'Greasy Filter (Before)',
        'category' => 'Before Cleaning',
        'isDemo' => true,
    ],
    [
        'id' => 'gallery-2',
        'src' => 'images/gallery-deep-cleaning.jpg',
        'alt' => 'Kitchen chimney baffle filter being deep cleaned with foaming degreaser and warm water spray',
        'title' => 'Foam Degreasing Process',
        'category' => 'Deep Cleaning',
        'isDemo' => true,
    ],
    [
        'id' => 'gallery-3',
        'src' => 'images/gallery-clean-filter.jpg',
        'alt' => 'Spotless, gleaming stainless steel kitchen chimney baffle filter after deep cleaning',
        'title' => 'Spotless Filter (After)',
        'category' => 'After Cleaning',
        'isDemo' => true,
    ],
    [
        'id' => 'gallery-4',
        'src' => 'images/technician-service.jpg',
        'alt' => 'Technician in black and gold-accented polo inspecting and servicing a modern black kitchen chimney',
        'title' => 'Doorstep Chimney Servicing',
        'category' => 'Technician Visit',
        'isDemo' => true,
    ],
    [
        'id' => 'gallery-5',
        'src' => 'images/gallery-installed-chimney.jpg',
        'alt' => 'Newly installed modern curved black tempered glass kitchen chimney hood in a modular kitchen',
        'title' => 'Modern Chimney Installation',
        'category' => 'Installation',
        'isDemo' => true,
    ],
    [
        'id' => 'gallery-6',
        'src' => 'images/hero-chimney.jpg',
        'alt' => 'Luxury modern kitchen featuring an angled black glass and brushed gold chimney hood',
        'title' => 'Designer Kitchen Chimney',
        'category' => 'Kitchen Setup',
        'isDemo' => true,
    ],
];

// TODO: Replace placeholder testimonials with verified customer reviews before launch.
// If this array is empty ([]), the Testimonials section hides automatically.
$testimonials = [
    [
        'id' => 'review-1',
        'quote' => 'Placeholder review: replace before launch with genuine feedback from a Royal Kitchen Solution chimney service customer.',
        'authorLabel' => 'Verified Customer (Placeholder)',
        'serviceTag' => 'Chimney Deep Cleaning',
        'isPlaceholder' => true,
    ],
    [
        'id' => 'review-2',
        'quote' => 'Placeholder review: replace before launch with real customer comments on doorstep chimney repair and suction restoration.',
        'authorLabel' => 'Verified Customer (Placeholder)',
        'serviceTag' => 'Chimney Repair',
        'isPlaceholder' => true,
    ],
    [
        'id' => 'review-3',
        'quote' => 'Placeholder review: replace before launch with actual feedback on chimney installation or annual maintenance.',
        'authorLabel' => 'Verified Customer (Placeholder)',
        'serviceTag' => 'Chimney Installation',
        'isPlaceholder' => true,
    ],
];

$faqItems = [
    [
        'id' => 'faq-1',
        'question' => 'How often should a kitchen chimney be cleaned?',
        'answer' => 'For regular Indian cooking, deep cleaning every 3 to 6 months helps prevent heavy grease buildup, keeps suction strong, and protects the motor.',
    ],
    [
        'id' => 'faq-2',
        'question' => 'What is the cost of chimney cleaning?',
        'answer' => 'The cost depends on your chimney type, model, and grease condition. The exact price is confirmed on call or after a quick doorstep inspection.',
    ],
    [
        'id' => 'faq-3',
        'question' => 'Do you provide doorstep chimney service?',
        'answer' => 'Yes, our technicians visit your home to inspect, clean, repair, or install your kitchen chimney right at your doorstep.',
    ],
    [
        'id' => 'faq-4',
        'question' => 'Do you repair all chimney brands?',
        'answer' => 'Please call or WhatsApp us at 7011546526 with your chimney brand and issue to confirm compatibility and parts availability.',
    ],
    [
        'id' => 'faq-5',
        'question' => 'How can I book a chimney service?',
        'answer' => 'You can call 7011546526 directly, message us on WhatsApp, or fill out the enquiry form below to send your details straight to our WhatsApp.',
    ],
    [
        'id' => 'faq-6',
        'question' => 'Do you provide chimney installation services?',
        'answer' => 'Yes, we provide professional wall-mounted chimney installation, height alignment, ducting setup, and final suction testing.',
    ],
];

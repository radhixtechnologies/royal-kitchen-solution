<?php

declare(strict_types=1);

require_once __DIR__ . '/data.php';

$formValues = [
    'name' => '',
    'mobile' => '',
    'service' => '',
    'location' => '',
    'description' => '',
];
$formErrors = [];
$whatsAppRedirectUrl = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formValues['name'] = trim((string) ($_POST['name'] ?? ''));
    $formValues['mobile'] = trim((string) ($_POST['mobile'] ?? ''));
    $formValues['service'] = trim((string) ($_POST['service'] ?? ''));
    $formValues['location'] = trim((string) ($_POST['location'] ?? ''));
    $formValues['description'] = trim((string) ($_POST['description'] ?? ''));

    if ($formValues['name'] === '') {
        $formErrors['name'] = 'Please enter your name.';
    }
    if (!preg_match('/^[6-9]\d{9}$/', $formValues['mobile'])) {
        $formErrors['mobile'] = 'Please enter a valid 10-digit Indian mobile number (starting with 6-9).';
    }
    if ($formValues['service'] === '') {
        $formErrors['service'] = 'Please select a service.';
    }
    if ($formValues['location'] === '') {
        $formErrors['location'] = 'Please enter your city or location.';
    }

    if (empty($formErrors)) {
        $lines = [
            'Hello ' . BUSINESS['name'] . ', I would like to book a service:',
            'Name: ' . $formValues['name'],
            'Mobile: ' . $formValues['mobile'],
            'Service: ' . $formValues['service'],
            'City / Location: ' . $formValues['location'],
        ];
        if ($formValues['description'] !== '') {
            $lines[] = 'Requirement: ' . $formValues['description'];
        }
        $whatsAppRedirectUrl = buildWhatsAppLink(implode("\n", $lines));
    }
}

$pageTitle = 'Kitchen Chimney Service & Repair | Royal Kitchen Solution';
$pageDescription = 'Book professional kitchen chimney cleaning, repair, installation and maintenance services with Royal Kitchen Solution. Call 7011546526.';

$localBusinessSchema = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'LocalBusiness',
    'name' => BUSINESS['name'],
    'logo' => 'https://royalkitchensolution.com/images/royal%20logo.jpeg',
    'telephone' => '+917011546526',
    'email' => BUSINESS['email'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$galleryJson = json_encode($galleryItems, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= h($pageTitle) ?></title>
  <meta name="description" content="<?= h($pageDescription) ?>" />
  <meta name="keywords" content="Kitchen Chimney Service, Chimney Cleaning Service, Chimney Repair, Chimney Installation, Kitchen Chimney Maintenance, Royal Kitchen Solution" />
  <meta property="og:title" content="<?= h($pageTitle) ?>" />
  <meta property="og:description" content="<?= h($pageDescription) ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:locale" content="en_IN" />
  <meta property="og:site_name" content="<?= h(BUSINESS['name']) ?>" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= h($pageTitle) ?>" />
  <meta name="twitter:description" content="<?= h($pageDescription) ?>" />
  <link rel="icon" type="image/svg+xml" href="favicon.svg" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css?v=<?= filemtime(__DIR__ . '/styles.css') ?>" />
  <script type="application/ld+json"><?= $localBusinessSchema ?></script>
</head>
<body>

  <!-- 1. Sticky Header -->
  <header id="site-header" class="site-header">
    <div class="container">
      <div class="header-inner">
        <a href="#home" class="brand-link" aria-label="<?= h(BUSINESS['name']) ?> Home">
          <img src="images/royal%20logo.jpeg" alt="<?= h(BUSINESS['name']) ?> Logo" width="138" height="46" class="brand-logo" />
        </a>

        <nav aria-label="Primary Navigation" class="nav-desktop">
          <?php foreach ($navLinks as $item): ?>
            <a href="<?= h($item['href']) ?>"><?= h($item['label']) ?></a>
          <?php endforeach; ?>
        </nav>

        <div class="header-actions">
          <a href="<?= h(BUSINESS['phoneHref']) ?>" class="btn btn-gold">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span>Call Now</span>
          </a>

          <button id="mobile-menu-btn" type="button" class="menu-toggle" aria-expanded="false" aria-controls="mobile-nav-menu" aria-label="Open navigation menu">
            <svg id="menu-icon-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
            <svg id="menu-icon-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
          </button>
        </div>
      </div>
    </div>

    <nav id="mobile-nav-menu" aria-label="Mobile Navigation" class="nav-mobile">
      <ul>
        <?php foreach ($navLinks as $item): ?>
          <li><a href="<?= h($item['href']) ?>" class="mobile-nav-link"><?= h($item['label']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </header>

  <main>
    <!-- 2. Hero -->
    <section id="home" class="hero">
      <img src="images/gallery-installed-chimney.jpg" alt="Authentic modern Indian modular kitchen with a curved black glass chimney hood above a brass-burner gas hob" class="hero-bg" />
      <div aria-hidden="true" class="hero-overlay"></div>

      <div class="container">
        <div class="hero-content">
          <div class="hero-pill"><?= h(BUSINESS['name']) ?></div>
          <h1 class="hero-title">Professional Kitchen Chimney Service at Your <span>Doorstep</span></h1>
          <p class="hero-subtitle">
            Expert Chimney Cleaning, Repair, Installation &amp; Maintenance Services. Keep Your Kitchen Fresh, Clean and Smoke-Free with Royal Kitchen Solution.
          </p>

          <div class="hero-buttons">
            <a href="<?= h(BUSINESS['phoneHref']) ?>" class="btn btn-lg btn-gold">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <span>Call Now: <?= h(BUSINESS['phoneDisplay']) ?></span>
            </a>
            <a href="<?= h($whatsappDefaultHref) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-lg btn-outline-gold">
              <svg class="icon-gold" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
              <span>WhatsApp Booking</span>
            </a>
            <a href="#contact" class="btn btn-lg btn-glass">
              <span>Book a Service</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>
            </a>
          </div>

          <ul class="hero-trust">
            <li>
              <svg class="icon-gold" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
              <span>Doorstep Service</span>
            </li>
            <li>
              <svg class="icon-gold" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
              <span>Cleaning / Repair / Installation</span>
            </li>
            <li>
              <svg class="icon-gold" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
              <span>Call or WhatsApp Booking</span>
            </li>
          </ul>
        </div>
      </div>
    </section>

    <!-- 3. Services -->
    <section id="services" class="section">
      <div class="container">
        <div class="section-header">
          <p class="eyebrow">What We Offer</p>
          <h2 class="section-title">Our Chimney Services</h2>
          <div class="gold-divider"></div>
          <p class="section-subtitle">
            Specialized doorstep kitchen chimney cleaning, repair, installation, and maintenance for a smoke-free kitchen.
          </p>
        </div>

        <div class="grid-3">
          <?php foreach ($services as $service): ?>
            <?php $waHref = buildWhatsAppLink('Hello Royal Kitchen Solution, I would like to book: ' . $service['title'] . '.'); ?>
            <article class="card">
              <div>
                <div class="card-icon">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                </div>
                <h3 class="card-title"><?= h($service['title']) ?></h3>
                <p class="card-desc"><?= h($service['description']) ?></p>
                <ul class="card-list">
                  <?php foreach ($service['highlights'] as $point): ?>
                    <li>
                      <svg class="icon-gold-dark" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                      <span><?= h($point) ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>

              <div class="card-footer">
                <a href="<?= h($waHref) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-black btn-block">
                  <span>Book Now</span>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 4. About Us -->
    <section id="about" class="section section-cream">
      <div class="container">
        <div class="about-grid">
          <div class="about-media">
            <img src="images/technician-service.jpg" alt="Royal Kitchen Solution technician inspecting and servicing a modern black kitchen chimney" loading="lazy" />
            <!-- TODO: Replace with a real photo of your chimney technician team before launch -->
            <span class="demo-badge">Demo image</span>
          </div>

          <div>
            <p class="eyebrow">Who We Are</p>
            <h2 class="section-title">About <?= h(BUSINESS['name']) ?></h2>
            <div class="gold-divider gold-divider-left"></div>

            <p class="about-text">
              Royal Kitchen Solution provides professional kitchen chimney cleaning, repair, installation and maintenance services. Our focus is on reliable service, customer satisfaction and convenient doorstep assistance.
            </p>

            <ul class="about-points">
              <li>
                <svg class="icon-gold-dark" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                <span>Convenient doorstep chimney inspection, cleaning, and repair</span>
              </li>
              <li>
                <svg class="icon-gold-dark" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                <span>Clear communication on call or WhatsApp before any work starts</span>
              </li>
              <li>
                <svg class="icon-gold-dark" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                <span>Clean, careful execution for baffle, mesh, and filterless chimneys</span>
              </li>
            </ul>

            <div class="about-cta">
              <a href="<?= h(BUSINESS['phoneHref']) ?>" class="btn btn-gold">Speak With Us</a>
              <a href="#contact" class="btn btn-outline-dark">Book Doorstep Visit</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 5. Why Choose Us -->
    <section class="section section-dark">
      <div class="container">
        <div class="section-header">
          <p class="eyebrow">Our Promise</p>
          <h2 class="section-title">Why Choose Us</h2>
          <div class="gold-divider"></div>
          <p class="section-subtitle">
            Practical, dependable kitchen chimney care focused on clean execution and straightforward service.
          </p>
        </div>

        <div class="grid-3">
          <?php foreach ($whyChooseUs as $item): ?>
            <div class="dark-card">
              <div class="dark-card-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
              </div>
              <h3><?= h($item['title']) ?></h3>
              <p><?= h($item['description']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 6. Pricing -->
    <section id="pricing" class="section">
      <div class="container">
        <div class="section-header">
          <p class="eyebrow">Transparent Estimates</p>
          <h2 class="section-title">Service Pricing</h2>
          <div class="gold-divider"></div>
          <p class="section-subtitle">
            Final charges depend on chimney type, condition, and service scope—confirmed clearly on call or after inspection.
          </p>
        </div>

        <div class="grid-3">
          <?php foreach ($pricingItems as $item): ?>
            <?php $waHref = buildWhatsAppLink('Hello Royal Kitchen Solution, I would like to know the pricing and book: ' . $item['title'] . '.'); ?>
            <article class="card <?= $item['popular'] ? 'pricing-card-popular' : '' ?>">
              <?php if ($item['popular']): ?>
                <span class="popular-badge">Popular Request</span>
              <?php endif; ?>

              <div>
                <h3 class="card-title" style="margin-top:0"><?= h($item['title']) ?></h3>
                <p class="price-label"><?= h($item['priceLabel']) ?></p>
                <p class="card-desc"><?= h($item['description']) ?></p>
                <ul class="card-list">
                  <?php foreach ($item['features'] as $feat): ?>
                    <li>
                      <svg class="icon-gold-dark" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                      <span><?= h($feat) ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>

              <div class="card-footer">
                <a href="<?= h($waHref) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-block <?= $item['popular'] ? 'btn-gold' : 'btn-black' ?>">
                  <span>Book Now</span>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 7. How It Works -->
    <section class="section section-cream">
      <div class="container">
        <div class="section-header">
          <p class="eyebrow">Simple Process</p>
          <h2 class="section-title">How It Works</h2>
          <div class="gold-divider"></div>
          <p class="section-subtitle">Booking a chimney service is quick and straightforward from your phone.</p>
        </div>

        <div class="timeline-wrap">
          <div aria-hidden="true" class="timeline-line"></div>
          <ol class="grid-4">
            <?php foreach ($howItWorks as $step): ?>
              <li class="step-card">
                <div class="step-circle"><?= h($step['step']) ?></div>
                <span class="step-tag">Step <?= h($step['step']) ?></span>
                <h3><?= h($step['title']) ?></h3>
                <p><?= h($step['description']) ?></p>
              </li>
            <?php endforeach; ?>
          </ol>
        </div>
      </div>
    </section>

    <!-- 8. Before & After Gallery -->
    <section id="gallery" class="section">
      <div class="container">
        <div class="section-header">
          <p class="eyebrow">Before &amp; After</p>
          <h2 class="section-title">Before &amp; After Gallery</h2>
          <div class="gold-divider"></div>
          <p class="section-subtitle">
            See chimney filter deep cleaning, technician servicing, and modern chimney installations. Click any image to view larger.
          </p>
        </div>

        <!-- TODO: Replace demo images in /images with real project photos before publishing -->
        <div class="grid-3">
          <?php foreach ($galleryItems as $idx => $item): ?>
            <button type="button" data-gallery-index="<?= (int) $idx ?>" aria-label="View <?= h($item['title']) ?> in lightbox" class="gallery-item gallery-trigger">
              <div class="gallery-media">
                <img src="<?= h($item['src']) ?>" alt="<?= h($item['alt']) ?>" loading="lazy" />
                <div aria-hidden="true" class="gallery-gradient"></div>
              </div>
              <?php if ($item['isDemo']): ?>
                <span class="demo-badge">Demo image</span>
              <?php endif; ?>
              <div class="gallery-caption">
                <span class="gallery-cat"><?= h($item['category']) ?></span>
                <h3><?= h($item['title']) ?></h3>
              </div>
            </button>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Lightbox Modal -->
      <div id="gallery-lightbox" role="dialog" aria-modal="true" aria-label="Gallery Image Preview" class="lightbox">
        <div id="lightbox-dialog" class="lightbox-dialog">
          <div class="lightbox-head">
            <div>
              <p id="lightbox-category" class="gallery-cat"></p>
              <h3 id="lightbox-title"></h3>
            </div>
            <button id="lightbox-close" type="button" aria-label="Close lightbox" class="lightbox-close">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
          </div>
          <div class="lightbox-stage">
            <img id="lightbox-image" src="" alt="" />
          </div>
          <div class="lightbox-foot">
            <button id="lightbox-prev" type="button" aria-label="Previous image" class="lightbox-nav-btn">&larr; Previous</button>
            <span id="lightbox-counter"></span>
            <button id="lightbox-next" type="button" aria-label="Next image" class="lightbox-nav-btn">Next &rarr;</button>
          </div>
        </div>
      </div>
    </section>

    <!-- 9. Testimonials (auto-hides if $testimonials is empty) -->
    <?php if (!empty($testimonials)): ?>
      <section class="section section-cream">
        <div class="container">
          <div class="section-header">
            <p class="eyebrow">Customer Feedback</p>
            <h2 class="section-title">Client Testimonials</h2>
            <div class="gold-divider"></div>
            <p class="section-subtitle">Placeholder cards ready to showcase verified customer reviews before launch.</p>
          </div>

          <div class="grid-3">
            <?php foreach ($testimonials as $review): ?>
              <article class="card">
                <div>
                  <div class="review-top">
                    <svg class="icon-gold" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>
                    <?php if ($review['isPlaceholder']): ?>
                      <span class="placeholder-pill">Placeholder</span>
                    <?php endif; ?>
                  </div>
                  <p class="review-quote">&ldquo;<?= h($review['quote']) ?>&rdquo;</p>
                </div>
                <div class="review-author">
                  <strong><?= h($review['authorLabel']) ?></strong>
                  <span><?= h($review['serviceTag']) ?></span>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <!-- 10. FAQ -->
    <section id="faq" class="section">
      <div class="container container-narrow">
        <div class="section-header">
          <p class="eyebrow">Common Questions</p>
          <h2 class="section-title">Frequently Asked Questions</h2>
          <div class="gold-divider"></div>
        </div>

        <div class="faq-list">
          <?php foreach ($faqItems as $idx => $faq): ?>
            <?php $isFirst = ($idx === 0); ?>
            <div class="faq-item">
              <h3>
                <button type="button" id="<?= h($faq['id']) ?>-btn" aria-expanded="<?= $isFirst ? 'true' : 'false' ?>" aria-controls="<?= h($faq['id']) ?>-panel" class="faq-btn faq-toggle">
                  <span><?= h($faq['question']) ?></span>
                  <svg class="faq-chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
              </h3>
              <div id="<?= h($faq['id']) ?>-panel" role="region" aria-labelledby="<?= h($faq['id']) ?>-btn" class="faq-panel" <?= $isFirst ? '' : 'hidden' ?>>
                <?= h($faq['answer']) ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 11. Contact & Booking -->
    <section id="contact" class="section section-dark">
      <div class="container">
        <div class="contact-grid">
          <div>
            <p class="eyebrow">Get In Touch</p>
            <h2 class="section-title">Book Your Chimney Service</h2>
            <div class="gold-divider gold-divider-left"></div>
            <p class="section-subtitle">
              Reach out directly by phone or WhatsApp, or fill in the quick enquiry form to send your booking details straight to our WhatsApp.
            </p>

            <div class="contact-cards">
              <a href="<?= h(BUSINESS['phoneHref']) ?>" class="contact-card">
                <span class="contact-card-icon">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </span>
                <div>
                  <span class="contact-card-label">Call Directly</span>
                  <div class="contact-card-value"><?= h(BUSINESS['phoneDisplay']) ?></div>
                </div>
              </a>

              <a href="<?= h($whatsappDefaultHref) ?>" target="_blank" rel="noopener noreferrer" class="contact-card">
                <span class="contact-card-icon">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                </span>
                <div>
                  <span class="contact-card-label">WhatsApp Booking</span>
                  <div class="contact-card-value">Chat on WhatsApp</div>
                </div>
              </a>

              <a href="<?= h(BUSINESS['emailHref']) ?>" class="contact-card">
                <span class="contact-card-icon">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                </span>
                <div>
                  <span class="contact-card-label">Email</span>
                  <div class="contact-card-value"><?= h(BUSINESS['email']) ?></div>
                </div>
              </a>
            </div>
          </div>

          <div>
            <form id="enquiry-form" method="post" action="#contact" novalidate class="booking-form">
              <h3>Quick Service Enquiry</h3>
              <p class="form-note">Your enquiry will open in WhatsApp with your details pre-filled.</p>

              <div class="form-grid">
                <div class="form-group">
                  <label for="customer-name">Customer Name <span class="req">*</span></label>
                  <input id="customer-name" name="name" type="text" required value="<?= h($formValues['name']) ?>" placeholder="Enter your full name" class="form-control" />
                  <p id="name-error" role="alert" class="field-error" <?= isset($formErrors['name']) ? '' : 'hidden' ?>><?= h($formErrors['name'] ?? '') ?></p>
                </div>

                <div class="form-group">
                  <label for="customer-mobile">Mobile Number <span class="req">*</span></label>
                  <input id="customer-mobile" name="mobile" type="tel" inputmode="numeric" maxlength="10" required value="<?= h($formValues['mobile']) ?>" placeholder="10-digit mobile number" class="form-control" />
                  <p id="mobile-error" role="alert" class="field-error" <?= isset($formErrors['mobile']) ? '' : 'hidden' ?>><?= h($formErrors['mobile'] ?? '') ?></p>
                </div>

                <div class="form-group">
                  <label for="select-service">Select Service <span class="req">*</span></label>
                  <select id="select-service" name="service" required class="form-control">
                    <option value="">Choose a chimney service</option>
                    <?php foreach ($services as $svc): ?>
                      <option value="<?= h($svc['title']) ?>" <?= $formValues['service'] === $svc['title'] ? 'selected' : '' ?>><?= h($svc['title']) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <p id="service-error" role="alert" class="field-error" <?= isset($formErrors['service']) ? '' : 'hidden' ?>><?= h($formErrors['service'] ?? '') ?></p>
                </div>

                <div class="form-group">
                  <label for="customer-location">City / Location <span class="req">*</span></label>
                  <input id="customer-location" name="location" type="text" required value="<?= h($formValues['location']) ?>" placeholder="Area / Sector / City" class="form-control" />
                  <p id="location-error" role="alert" class="field-error" <?= isset($formErrors['location']) ? '' : 'hidden' ?>><?= h($formErrors['location'] ?? '') ?></p>
                </div>
              </div>

              <div class="form-group mt-form-full">
                <label for="requirement-description">Problem Description <span class="opt">(Optional)</span></label>
                <textarea id="requirement-description" name="description" rows="3" placeholder="Briefly describe your chimney issue or requirement" class="form-control"><?= h($formValues['description']) ?></textarea>
              </div>

              <p id="form-success" role="status" class="form-success" <?= $whatsAppRedirectUrl !== '' ? '' : 'hidden' ?>>
                <?php if ($whatsAppRedirectUrl !== ''): ?>
                  Details validated. <a href="<?= h($whatsAppRedirectUrl) ?>" target="_blank" rel="noopener noreferrer" style="text-decoration:underline;font-weight:700">Click here to open WhatsApp</a> if it did not open automatically.
                <?php endif; ?>
              </p>

              <button type="submit" class="btn btn-lg btn-gold btn-block mt-form-full">
                Send Enquiry on WhatsApp
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- 12. Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <a href="#home" class="footer-logo-wrap" aria-label="<?= h(BUSINESS['name']) ?> Home">
            <img src="images/royal%20logo.jpeg" alt="<?= h(BUSINESS['name']) ?> Logo" width="132" height="44" class="footer-logo" />
          </a>
          <p class="footer-desc">
            Professional kitchen chimney cleaning, repair, installation, and maintenance services delivered conveniently at your doorstep.
          </p>
        </div>

        <div>
          <h3 class="footer-heading">Quick Links</h3>
          <ul class="footer-links">
            <?php foreach ($navLinks as $link): ?>
              <li><a href="<?= h($link['href']) ?>"><?= h($link['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div>
          <h3 class="footer-heading">Our Services</h3>
          <ul class="footer-links">
            <?php foreach ($services as $service): ?>
              <li><a href="#services"><?= h($service['title']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div>
          <h3 class="footer-heading">Contact Us</h3>
          <ul class="footer-links">
            <li><a href="<?= h(BUSINESS['phoneHref']) ?>"><?= h(BUSINESS['phoneDisplay']) ?></a></li>
            <li><a href="<?= h($whatsappDefaultHref) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Booking</a></li>
            <li><a href="<?= h(BUSINESS['emailHref']) ?>"><?= h(BUSINESS['email']) ?></a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> <?= h(BUSINESS['name']) ?>. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <!-- 13. Floating Actions & Mobile Sticky Bar -->
  <div class="floating-desktop">
    <a href="<?= h($whatsappDefaultHref) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat with Royal Kitchen Solution on WhatsApp" class="float-btn float-wa">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
    </a>
    <a href="<?= h(BUSINESS['phoneHref']) ?>" aria-label="Call Royal Kitchen Solution at 7011546526" class="float-btn float-call">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
    </a>
  </div>

  <div class="mobile-bar">
    <a href="<?= h(BUSINESS['phoneHref']) ?>" class="btn btn-gold" style="border-radius:12px">Call Now</a>
    <a href="<?= h($whatsappDefaultHref) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-gold" style="border-radius:12px">WhatsApp</a>
  </div>

  <script>
    (function () {
      const header = document.getElementById('site-header');
      const menuBtn = document.getElementById('mobile-menu-btn');
      const mobileMenu = document.getElementById('mobile-nav-menu');
      const iconOpen = document.getElementById('menu-icon-open');
      const iconClose = document.getElementById('menu-icon-close');

      window.addEventListener('scroll', function () {
        header.classList.toggle('scrolled', window.scrollY > 12);
      }, { passive: true });

      function setMenuOpen(open) {
        mobileMenu.classList.toggle('open', open);
        iconOpen.style.display = open ? 'none' : 'block';
        iconClose.style.display = open ? 'block' : 'none';
        menuBtn.setAttribute('aria-expanded', String(open));
        menuBtn.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
      }

      menuBtn.addEventListener('click', function () {
        setMenuOpen(menuBtn.getAttribute('aria-expanded') !== 'true');
      });

      document.querySelectorAll('.mobile-nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
          setMenuOpen(false);
        });
      });

      const galleryData = <?= $galleryJson ?>;
      const lightbox = document.getElementById('gallery-lightbox');
      const lightboxDialog = document.getElementById('lightbox-dialog');
      const lightboxImg = document.getElementById('lightbox-image');
      const lightboxTitle = document.getElementById('lightbox-title');
      const lightboxCat = document.getElementById('lightbox-category');
      const lightboxCounter = document.getElementById('lightbox-counter');
      let activeIdx = null;

      function renderLightbox(idx) {
        activeIdx = idx;
        const item = galleryData[idx];
        lightboxImg.src = item.src;
        lightboxImg.alt = item.alt;
        lightboxTitle.textContent = item.title;
        lightboxCat.textContent = item.category + (item.isDemo ? ' · Demo image' : '');
        lightboxCounter.textContent = (idx + 1) + ' / ' + galleryData.length;
        lightbox.classList.add('open');
      }

      function closeLightbox() {
        activeIdx = null;
        lightbox.classList.remove('open');
      }

      document.querySelectorAll('.gallery-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
          renderLightbox(Number(btn.getAttribute('data-gallery-index')));
        });
      });

      document.getElementById('lightbox-close').addEventListener('click', closeLightbox);
      document.getElementById('lightbox-prev').addEventListener('click', function () {
        if (activeIdx !== null) renderLightbox((activeIdx - 1 + galleryData.length) % galleryData.length);
      });
      document.getElementById('lightbox-next').addEventListener('click', function () {
        if (activeIdx !== null) renderLightbox((activeIdx + 1) % galleryData.length);
      });

      lightbox.addEventListener('click', closeLightbox);
      lightboxDialog.addEventListener('click', function (e) { e.stopPropagation(); });

      document.addEventListener('keydown', function (e) {
        if (activeIdx === null) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') renderLightbox((activeIdx - 1 + galleryData.length) % galleryData.length);
        if (e.key === 'ArrowRight') renderLightbox((activeIdx + 1) % galleryData.length);
      });

      document.querySelectorAll('.faq-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const isOpen = btn.getAttribute('aria-expanded') === 'true';
          document.querySelectorAll('.faq-toggle').forEach(function (other) {
            other.setAttribute('aria-expanded', 'false');
            const otherPanel = document.getElementById(other.getAttribute('aria-controls'));
            if (otherPanel) otherPanel.hidden = true;
          });
          if (!isOpen) {
            btn.setAttribute('aria-expanded', 'true');
            const panel = document.getElementById(btn.getAttribute('aria-controls'));
            if (panel) panel.hidden = false;
          }
        });
      });

      const form = document.getElementById('enquiry-form');
      const mobileRegex = /^[6-9]\d{9}$/;

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        const name = document.getElementById('customer-name').value.trim();
        const mobile = document.getElementById('customer-mobile').value.trim();
        const service = document.getElementById('select-service').value.trim();
        const location = document.getElementById('customer-location').value.trim();
        const description = document.getElementById('requirement-description').value.trim();

        const checks = [
          ['name-error', !name ? 'Please enter your name.' : ''],
          ['mobile-error', !mobileRegex.test(mobile) ? 'Please enter a valid 10-digit Indian mobile number (starting with 6-9).' : ''],
          ['service-error', !service ? 'Please select a service.' : ''],
          ['location-error', !location ? 'Please enter your city or location.' : ''],
        ];

        let hasError = false;
        checks.forEach(function ([id, msg]) {
          const el = document.getElementById(id);
          el.textContent = msg;
          el.hidden = !msg;
          if (msg) hasError = true;
        });

        const successEl = document.getElementById('form-success');
        if (hasError) {
          successEl.hidden = true;
          return;
        }

        const lines = [
          'Hello <?= BUSINESS['name'] ?>, I would like to book a service:',
          'Name: ' + name,
          'Mobile: ' + mobile,
          'Service: ' + service,
          'City / Location: ' + location,
        ];
        if (description) lines.push('Requirement: ' + description);

        const waUrl = '<?= BUSINESS['whatsappBase'] ?>?text=' + encodeURIComponent(lines.join('\n'));
        successEl.textContent = 'Details validated. Opening WhatsApp with your pre-filled enquiry...';
        successEl.hidden = false;
        window.open(waUrl, '_blank', 'noopener,noreferrer');
      });

      <?php if ($whatsAppRedirectUrl !== ''): ?>
      window.open(<?= json_encode($whatsAppRedirectUrl, JSON_UNESCAPED_SLASHES) ?>, '_blank', 'noopener,noreferrer');
      <?php endif; ?>
    })();
  </script>
</body>
</html>

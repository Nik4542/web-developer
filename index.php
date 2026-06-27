<?php
$videoPath = 'assets/videos/Create_a_clean_professional_an-ping-pong.mp4';
$videoVersion = (string) filemtime(__DIR__ . '/' . $videoPath);
$cssVersion = (string) filemtime(__DIR__ . '/assets/css/style.css');
$jsVersion = (string) filemtime(__DIR__ . '/assets/js/main.js');

$services = [
    [
        'value' => 'landing',
        'title' => 'Landingpages',
        'text' => 'Einseitige Websites für Angebote, Dienstleistungen, Produkte oder Kampagnen – klar aufgebaut und auf Anfragen ausgerichtet.',
    ],
    [
        'value' => 'portfolio',
        'title' => 'Portfolios',
        'text' => 'Persönliche Websites für Selbstständige, Kreative und Fachleute, die ihre Arbeit professionell präsentieren möchten.',
    ],
    [
        'value' => 'business',
        'title' => 'Websites für Unternehmen',
        'text' => 'Moderne Websites für kleine Unternehmen, Studios, lokale Anbieter und Dienstleister – mit Leistungen, Kontaktbereich und Anfrageformular.',
    ],
    [
        'value' => 'animation',
        'title' => 'Animationen für Websites',
        'text' => 'Dezente Bewegungen, Hero-Animationen, Scroll-Effekte und interaktive Elemente, die die Website lebendiger machen.',
    ],
    [
        'value' => 'mobile',
        'title' => 'Mobile Optimierung',
        'text' => 'Lesbare Texte, passende Abstände, klare Buttons und eine saubere Darstellung auf kleinen Bildschirmen.',
    ],
    [
        'value' => 'redesign',
        'title' => 'Redesign bestehender Websites',
        'text' => 'Überarbeitung veralteter Websites mit moderner Optik, klarerer Struktur und besserer mobiler Nutzerführung.',
    ],
];

$concepts = [
    [
        'title' => 'Landingpage-Konzept',
        'text' => 'Für Angebote, Dienstleistungen oder Produkte, die klar erklärt und überzeugend präsentiert werden sollen.',
        'class' => 'concept-preview-landing',
        'thumbnail' => 'assets/images/landingpage-concept-hq.png',
        'scroll' => false,
        'images' => [
            [
                'src' => 'assets/images/landingpage-concept-hq.png',
                'alt' => 'Vollständiges Beispiel für ein Landingpage-Konzept',
            ],
        ],
    ],
    [
        'title' => 'Portfolio-Konzept',
        'text' => 'Für persönliche Marken, Kreative oder Selbstständige, die ihre Arbeit professionell zeigen möchten.',
        'class' => 'concept-preview-portfolio',
        'thumbnail' => 'assets/images/portfolio-concept-start.png',
        'scroll' => true,
        'images' => [
            [
                'src' => 'assets/images/portfolio-concept-full-v2.png',
                'alt' => 'Vollständiges, vertikal verbundenes Portfolio-Konzept',
            ],
        ],
    ],
    [
        'title' => 'Business-Website-Konzept',
        'text' => 'Für kleine Unternehmen, Studios oder lokale Anbieter mit Leistungen, Kontaktbereich und klarer Struktur. Zum Beispiel als Website für ein Café.',
        'class' => 'concept-preview-business',
        'thumbnail' => 'assets/images/business-cafe-concept-start.png',
        'scroll' => true,
        'images' => [
            [
                'src' => 'assets/images/business-cafe-concept-full.png',
                'alt' => 'Vollständiges, vertikal verbundenes Business-Website-Konzept für ein Café',
            ],
        ],
    ],
];
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Moderne, mobile Websites für Selbstständige und kleine Unternehmen in Deutschland.">
    <title>Web Developer – Webdesign für Selbstständige und kleine Unternehmen</title>
    <link rel="icon" href="assets/images/web-developer-logo-mark.png" type="image/png">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo htmlspecialchars($cssVersion, ENT_QUOTES, 'UTF-8'); ?>">
</head>
<body>
    <a class="skip-link" href="#main">Zum Inhalt springen</a>

    <header class="site-header" data-header>
        <div class="container nav-shell">
            <a class="brand" href="#start" aria-label="Web Developer – Startseite">
                <span class="brand-mark" aria-hidden="true">
                    <img src="assets/images/web-developer-logo-mark.png" alt="">
                </span>
                <span class="brand-text" data-brand-typewriter="Web Developer">Web Developer</span>
            </a>

            <button class="nav-toggle" type="button" aria-label="Menü öffnen" aria-expanded="false" aria-controls="primary-nav" data-nav-toggle>
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="site-nav" id="primary-nav" aria-label="Hauptnavigation" data-nav>
                <a href="#services">Leistungen</a>
                <a href="#concepts">Konzepte</a>
                <a class="nav-cta" href="#contact">Anfrage senden</a>
            </nav>
        </div>
    </header>

    <main id="main">
        <section class="hero section" id="start">
            <div class="hero-background" aria-hidden="true">
                <video class="hero-bg-video is-active" autoplay muted loop playsinline preload="auto">
                    <source src="<?php echo htmlspecialchars($videoPath, ENT_QUOTES, 'UTF-8'); ?>?v=<?php echo htmlspecialchars($videoVersion, ENT_QUOTES, 'UTF-8'); ?>" type="video/mp4">
                </video>
                <div class="hero-video-shade"></div>
            </div>

            <div class="container hero-grid">
                <div class="hero-copy" data-reveal>
                    <h1>Moderne Websites für Selbstständige und kleine Unternehmen.</h1>
                    <p class="hero-subtitle">
                        Ich erstelle klare, mobile Websites mit modernen Animationen – für einen professionellen
                        ersten Eindruck und einfache Kontaktanfragen.
                    </p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="#services">Leistungen ansehen</a>
                        <a class="button button-secondary" href="#contact">Projekt anfragen</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section section-soft" id="services">
            <div class="container">
                <div class="section-heading" data-reveal>
                    <p class="eyebrow">Leistungen</p>
                    <h2>Was ich für Sie umsetzen kann</h2>
                    <p>
                        Von Landingpages bis zu animierten Website-Konzepten – klar strukturiert,
                        modern gestaltet und für mobile Geräte optimiert.
                    </p>
                </div>

                <div class="services-grid">
                    <?php foreach ($services as $index => $service): ?>
                        <article
                            class="service-card"
                            role="button"
                            tabindex="0"
                            aria-label="<?php echo htmlspecialchars($service['title'] . ' anfragen', ENT_QUOTES, 'UTF-8'); ?>"
                            data-reveal
                            data-service-card
                            data-service-target="<?php echo htmlspecialchars($service['value'], ENT_QUOTES, 'UTF-8'); ?>"
                        >
                            <span class="card-number"><?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                            <h3><?php echo htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?php echo htmlspecialchars($service['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section" id="concepts">
            <div class="container">
                <div class="section-heading" data-reveal>
                    <p class="eyebrow">Konzepte</p>
                    <h2>So könnte Ihre Website aussehen</h2>
                    <p>
                        Einige visuelle Konzepte zeigen, welche Richtung für Ihr Projekt möglich wäre –
                        modern, klar und passend zur jeweiligen Branche.
                    </p>
                </div>

                <div class="concepts-grid">
                    <?php foreach ($concepts as $index => $concept): ?>
                        <article class="concept-card" data-reveal>
                            <?php if (count($concept['images']) > 0): ?>
                                <button
                                    class="concept-preview concept-preview-button <?php echo htmlspecialchars($concept['class'], ENT_QUOTES, 'UTF-8'); ?>"
                                    type="button"
                                    aria-label="<?php echo htmlspecialchars($concept['title'] . ' vergrößern', ENT_QUOTES, 'UTF-8'); ?>"
                                    data-lightbox-src="<?php echo htmlspecialchars($concept['images'][0]['src'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-lightbox-alt="<?php echo htmlspecialchars($concept['images'][0]['alt'], ENT_QUOTES, 'UTF-8'); ?>"
                                    <?php if ($concept['scroll']): ?>
                                        data-lightbox-scroll
                                    <?php endif; ?>
                                    <?php if (count($concept['images']) > 1): ?>
                                        data-lightbox-items="<?php echo htmlspecialchars(json_encode($concept['images'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8'); ?>"
                                    <?php endif; ?>
                                >
                                    <img
                                        src="<?php echo htmlspecialchars($concept['thumbnail'] ?? $concept['images'][0]['src'], ENT_QUOTES, 'UTF-8'); ?>"
                                        alt=""
                                        loading="lazy"
                                    >
                                </button>
                            <?php else: ?>
                                <div class="concept-preview <?php echo htmlspecialchars($concept['class'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true">
                                    <span class="preview-bar"></span>
                                    <span class="preview-title"></span>
                                    <span class="preview-copy"></span>
                                    <span class="preview-action"></span>
                                </div>
                            <?php endif; ?>
                            <span class="concept-number">Konzept <?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                            <h3><?php echo htmlspecialchars($concept['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?php echo htmlspecialchars($concept['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section section-soft contact-section" id="contact">
            <div class="container contact-grid">
                <div class="contact-intro" data-reveal>
                    <div class="section-heading section-heading-left">
                        <p class="eyebrow">Kontakt</p>
                        <h2>Lassen Sie uns über Ihr Projekt sprechen</h2>
                        <p>
                            Beschreiben Sie kurz, welche Website Sie benötigen. Ich melde mich zurück
                            und sage Ihnen, welche Lösung am besten passt.
                        </p>
                    </div>

                    <div class="quick-contact" aria-label="Schnellkontakt">
                        <button type="button" class="quick-contact-button" data-contact-channel="Telegram">Telegram</button>
                        <button type="button" class="quick-contact-button" data-contact-channel="E-Mail">E-Mail</button>
                        <button type="button" class="quick-contact-button" data-contact-channel="WhatsApp">WhatsApp</button>
                    </div>
                </div>

                <form class="contact-form" id="contact-form" action="api/contact.php" method="post" novalidate data-contact-form data-reveal>
                    <div class="form-row">
                        <label for="name">Ihr Name</label>
                        <input id="name" name="name" type="text" autocomplete="name" placeholder="Vor- und Nachname" required minlength="2">
                        <small class="field-error" data-error-for="name"></small>
                    </div>

                    <div class="form-row">
                        <label for="contact_method">E-Mail oder Telegram</label>
                        <input id="contact_method" name="contact_method" type="text" autocomplete="email" placeholder="name@beispiel.de oder @telegramname" required minlength="3">
                        <small class="field-error" data-error-for="contact_method"></small>
                    </div>

                    <div class="form-row form-row-service">
                        <label id="service_type_label" for="service_type">Gewünschte Leistung</label>
                        <div class="service-picker" data-service-picker>
                            <select class="service-native-select" id="service_type" name="service_type" required data-service-select tabindex="-1" aria-hidden="true">
                                <option value="">Bitte auswählen</option>
                                <option value="landing">Landingpage</option>
                                <option value="portfolio">Portfolio</option>
                                <option value="business">Firmenwebsite</option>
                                <option value="animation">Website-Animationen</option>
                                <option value="mobile">Mobile Optimierung</option>
                                <option value="redesign">Redesign</option>
                                <option value="other">Andere Anfrage</option>
                            </select>

                            <button class="service-picker-trigger" type="button" aria-haspopup="listbox" aria-expanded="false" aria-labelledby="service_type_label service_type_current" data-service-trigger>
                                <span id="service_type_current" data-service-label>Bitte auswählen</span>
                                <span class="service-picker-icon" aria-hidden="true"></span>
                            </button>

                            <div class="service-picker-panel" role="listbox" aria-labelledby="service_type_label" hidden data-service-panel>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="landing" style="--i: 0; --x: 50%; --y: 18%; --r: -1deg;">
                                    <span>01</span>
                                    <strong>Landingpage</strong>
                                </button>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="portfolio" style="--i: 1; --x: 20%; --y: 39%; --r: 1deg;">
                                    <span>02</span>
                                    <strong>Portfolio</strong>
                                </button>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="business" style="--i: 2; --x: 80%; --y: 39%; --r: -1.5deg;">
                                    <span>03</span>
                                    <strong>Firmenwebsite</strong>
                                </button>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="animation" style="--i: 3; --x: 17%; --y: 65%; --r: -1deg;">
                                    <span>04</span>
                                    <strong>Website-Animationen</strong>
                                </button>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="mobile" style="--i: 4; --x: 50%; --y: 60%; --r: 1.5deg;">
                                    <span>05</span>
                                    <strong>Mobile Optimierung</strong>
                                </button>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="redesign" style="--i: 5; --x: 83%; --y: 65%; --r: 1deg;">
                                    <span>06</span>
                                    <strong>Redesign</strong>
                                </button>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="other" style="--i: 6; --x: 50%; --y: 84%; --r: 0deg;">
                                    <span>07</span>
                                    <strong>Andere Anfrage</strong>
                                </button>
                            </div>
                        </div>
                        <small class="field-error" data-error-for="service_type"></small>
                    </div>

                    <div class="form-row">
                        <label for="message">Ihre Nachricht</label>
                        <textarea id="message" name="message" rows="5" placeholder="Was möchten Sie umsetzen und was ist Ihnen dabei wichtig?" required minlength="10"></textarea>
                        <small class="field-error" data-error-for="message"></small>
                    </div>

                    <button class="button button-primary form-submit" type="submit">Anfrage senden</button>
                    <p class="form-status" role="status" aria-live="polite" data-form-status></p>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p class="footer-brand">
                <span class="footer-logo" aria-hidden="true">
                    <img src="assets/images/web-developer-logo-mark.png" alt="">
                </span>
                <span>© 2026 Web Developer</span>
            </p>
            <nav class="footer-links" aria-label="Rechtliche Informationen">
                <a href="#footer-notice" data-legal-link="Impressum">Impressum</a>
                <a href="#footer-notice" data-legal-link="Datenschutz">Datenschutz</a>
                <a href="#footer-notice" data-legal-link="Cookie-Einstellungen">Cookie-Einstellungen</a>
            </nav>
            <p class="footer-notice" id="footer-notice" aria-live="polite" data-footer-notice></p>
        </div>
    </footer>

    <div class="image-lightbox" role="dialog" aria-modal="true" aria-label="Konzeptvorschau" hidden data-lightbox>
        <button class="lightbox-close" type="button" aria-label="Vorschau schließen" data-lightbox-close>×</button>
        <button class="lightbox-nav lightbox-prev" type="button" aria-label="Vorheriges Bild" hidden data-lightbox-prev>‹</button>
        <div class="lightbox-content">
            <img src="" alt="" data-lightbox-image>
        </div>
        <button class="lightbox-nav lightbox-next" type="button" aria-label="Nächstes Bild" hidden data-lightbox-next>›</button>
        <p class="lightbox-counter" hidden data-lightbox-counter></p>
    </div>

    <script src="assets/js/main.js?v=<?php echo htmlspecialchars($jsVersion, ENT_QUOTES, 'UTF-8'); ?>" defer></script>
</body>
</html>

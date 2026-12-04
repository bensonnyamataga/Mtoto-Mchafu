<?php
$siteRoot = dirname(__DIR__);
$pageUrl = 'https://deeptanzaniatours.com/ndutu-southern-serengeti/3-days-ndutu-safari-from-zanzibar.php';
$pageTitle = '3 Days Ndutu Safari from Zanzibar';
$pageDescription = 'Fly from Zanzibar to Ndutu for a 3-day seasonal safari with two nights at Tanzania Bush Camps, a full Ndutu game drive and Ngorongoro Crater. Mid-December–March.';
$faqs = [
    ['question' => 'Is Ndutu enough for a short safari?', 'answer' => 'Yes. During the southern migration season, Ndutu offers rewarding game drives without needing to continue to Central Serengeti. This itinerary gives you the arrival-day game drive, a full day in Ndutu and a different wildlife experience in Ngorongoro Crater on the final day.'],
    ['question' => 'When does this safari operate?', 'answer' => 'The suggested travel window is mid-December to the end of March. The herds follow rainfall and fresh short grass. Calving is usually concentrated from January to March, often peaking around February; herd locations and individual wildlife sightings vary.'],
    ['question' => 'Is the Zanzibar to Ndutu flight nonstop?', 'answer' => 'We arrange a flight booking to Ndutu Airstrip, avoiding a long road transfer from Central Serengeti. A scheduled safari flight may stop at Arusha, Manyara or another airstrip. The operator, routing and flight times are confirmed for your dates.'],
    ['question' => 'Can we return to Zanzibar after the crater visit on Day 3?', 'answer' => 'Yes, when a sufficiently late flight from Arusha and the road-transfer timetable allow it. The crater visit is a morning game drive and the departure time is planned around airport check-in. If the available flight is too early, we recommend an Arusha overnight and onward flight the following day.'],
    ['question' => 'Where will we stay?', 'answer' => 'Two nights are planned at Tanzania Bush Camps – Ndutu Mobile Camp, subject to availability for your dates. We confirm the tent arrangement and seasonal camp location in your quotation. Any alternative is agreed with you before booking.'],
    ['question' => 'Is off-road driving allowed in Ndutu?', 'answer' => 'Your guide may use permitted off-road routes in authorised parts of the Ndutu conservation area. This is subject to local rules and conditions, with respectful distances from wildlife. It is not a general permission to drive off-road throughout Serengeti National Park.'],
    ['question' => 'Is this safari suitable for families with children?', 'answer' => 'Couples, honeymooners, friends and families can request this itinerary. Tell us the children’s ages so we can confirm airline requirements, room arrangements and a suitable game-drive pace. Day 3 includes a substantial road transfer.'],
    ['question' => 'Can we finish in Arusha instead of Zanzibar?', 'answer' => 'Yes. We can arrange an Arusha hotel after the safari and an onward transfer to Kilimanjaro International Airport. Allow approximately 1.5–2 hours for that airport transfer, depending on your hotel, traffic and road conditions. The extra hotel, airport transfer and onward flight are quoted separately.'],
];
$schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        ['@type' => 'TouristTrip', '@id' => $pageUrl . '#trip', 'name' => $pageTitle, 'description' => $pageDescription, 'url' => $pageUrl, 'image' => 'https://deeptanzaniatours.com/img/Ndutu-and-Southern-Serengeti.jpg', 'touristType' => ['Couples', 'Honeymooners', 'Friends', 'Families'], 'provider' => ['@type' => 'TravelAgency', 'name' => 'Deep Tanzania Tours', 'url' => 'https://deeptanzaniatours.com/'], 'itinerary' => ['@type' => 'ItemList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Zanzibar to Ndutu by morning flight; Ndutu game drive; Tanzania Bush Camps'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Full-day Ndutu game drive; Tanzania Bush Camps'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Ngorongoro Crater morning game drive; Arusha and onward Zanzibar flight or optional Arusha overnight'],
        ]]],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://deeptanzaniatours.com/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Safaris from Zanzibar', 'item' => 'https://deeptanzaniatours.com/zanzibar-packages.php'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $pageTitle, 'item' => $pageUrl],
        ]],
        ['@type' => 'FAQPage', 'mainEntity' => array_map(static function ($faq) { return ['@type' => 'Question', 'name' => $faq['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']]]; }, $faqs)],
    ],
];
function ndEscape(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
// Reuse the site's navigation without nesting its full HTML document inside this page.
ob_start();
require $siteRoot . '/plugins-folder/header.php';
$navigationDocument = ob_get_clean();
preg_match('/<head\b[^>]*>(.*?)<\/head>/is', $navigationDocument, $headMatch);
preg_match('/<body\b[^>]*>(.*?)<\/body>/is', $navigationDocument, $bodyMatch);
$navigationHead = preg_replace('/<title\b[^>]*>.*?<\/title>|<meta\b[^>]*>/is', '', $headMatch[1] ?? '');
$navigationBody = $bodyMatch[1] ?? $navigationDocument;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3 Days Ndutu Safari from Zanzibar | Tanzania Bush Camps</title>
    <meta name="description" content="<?= ndEscape($pageDescription) ?>">
    <link rel="canonical" href="<?= ndEscape($pageUrl) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= ndEscape($pageTitle) ?> | Deep Tanzania Tours">
    <meta property="og:description" content="<?= ndEscape($pageDescription) ?>">
    <meta property="og:url" content="<?= ndEscape($pageUrl) ?>">
    <meta property="og:image" content="https://deeptanzaniatours.com/img/Ndutu-and-Southern-Serengeti.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/png" href="../img/favicon-icon.png">
    <link rel="stylesheet" href="../style/package.css">
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/remove-highlight-icons.css">
    <link rel="stylesheet" href="../style/hero.css?v=1">
    <script src="../script/hero.js?v=1" defer></script>
    <?= $navigationHead ?>
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <style>

    /* Match the site's centred day-trip layout while retaining the Ndutu content. */
    .nd-page{--nd-ink:#2b211d;--nd-gold:#c89b3c;--nd-paper:#f7f1e8;--nd-line:#e5ddd0;background:#fff;color:#444;font-size:16px;line-height:1.8}
    .nd-page *{box-sizing:border-box}
    .nd-wrap{width:100%;max-width:848px;margin:0 auto;padding:0 24px}
    .nd-page h2{position:relative;font-size:26px;font-weight:700;line-height:1.3;text-align:center;color:#1a1a1a;margin:0 0 25px;padding-bottom:16px}
    .nd-page h2:after{content:'';position:absolute;width:50px;height:3px;background:var(--secondary,#c89b3c);bottom:0;left:50%;transform:translateX(-50%)}
    .nd-page h3{font-size:21px;line-height:1.4;color:var(--nd-ink);margin:0 0 16px}
    .nd-page p{font-size:16px;line-height:1.8;margin:0 0 18px}
    .nd-page a{color:inherit}
    .nd-page .nd-eyebrow{display:block;color:#80601b;font-size:14px;letter-spacing:.1em;text-transform:uppercase;font-weight:700;margin:0 auto 12px;text-align:center}

    /* The same hero structure, sizing, alignment and buttons as day-trips/daytrips.php. */
    .nd-page .hero-altoo>.container{width:100%;max-width:1200px;margin:0 auto;padding:0 24px;position:relative;z-index:1}
    .nd-page .hero-altoo-content{width:100%;max-width:800px;margin:0 auto;padding:0;text-align:center}
    .nd-page .hero-altoo-background img{object-fit:cover;object-position:center}
    .nd-page .hero-altoo h1{font-size:36px;font-weight:800;color:#fff;line-height:1.3;margin:0 0 20px}
    .nd-page .hero-altoo p.hero-subtitle{font-size:18px;line-height:1.8;color:rgba(255,255,255,.9);margin:0 0 30px;opacity:1}
    .nd-page .hero-altoo-btns{display:flex;justify-content:center;align-items:center;gap:15px;flex-wrap:wrap;opacity:1}
    .nd-page .safari-hero-btn{display:inline-flex;align-items:center;justify-content:center;min-width:290px;min-height:54px;padding:14px 26px;border-radius:999px;text-decoration:none;text-align:center;font-size:14px;font-weight:800;line-height:1.2;letter-spacing:.8px;text-transform:uppercase;transition:background-color .2s ease,transform .2s ease}
    .nd-page .safari-hero-btn--light{background:#8b7a23;color:#fff;border:2px solid #8b7a23}
    .nd-page .safari-hero-btn--light:hover{background:#7b6c1f;border-color:#7b6c1f;transform:translateY(-2px)}
    .nd-page .safari-hero-btn--dark{background:#e0b64c;color:#111;border:2px solid #e0b64c;box-shadow:0 8px 18px rgba(224,182,76,.2)}
    .nd-page .safari-hero-btn--dark:hover{background:#d1a73a;border-color:#d1a73a;transform:translateY(-2px)}

    .nd-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:22px}
    .nd-page .nd-btn{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:12px 22px;border-radius:8px;background:#c89b3c;color:#211a11;font-size:16px;font-weight:700;text-decoration:none;border:1px solid transparent;cursor:pointer}
    .nd-page .nd-btn:hover{background:#ddb35b}
    .nd-page .nd-btn-outline{border-color:currentColor;background:transparent;color:inherit}
    .nd-page .nd-btn-outline:hover{background:rgba(200,155,60,.14)}
    .nd-facts{background:var(--nd-paper);border-bottom:1px solid var(--nd-line)}
    .nd-facts .nd-wrap{max-width:1200px;display:grid;grid-template-columns:repeat(4,1fr)}
    .nd-fact{padding:22px 18px;border-right:1px solid var(--nd-line);text-align:center}
    .nd-fact:last-child{border:0}.nd-fact strong,.nd-fact span{display:block}.nd-fact span{font-size:14px;color:#685c50}
    .nd-nav{border-bottom:1px solid var(--nd-line);background:#fff}
    .nd-nav .nd-wrap{max-width:1200px;display:flex;justify-content:center;gap:24px;overflow-x:auto;padding-top:17px;padding-bottom:17px}
    .nd-nav a{font-weight:600;font-size:15px;white-space:nowrap;text-decoration:underline;text-underline-offset:6px}
    .nd-section{padding:60px 0 40px;scroll-margin-top:95px}
    .nd-section-soft{background:var(--nd-paper)}
    .nd-grid,.nd-two{display:grid;grid-template-columns:minmax(0,1fr);gap:28px;align-items:start}
    .nd-card{padding:27px;border:1px solid var(--nd-line);border-radius:12px;background:#fff;min-width:0}
    .nd-card h3{margin-top:0}
    .nd-page ul{padding-left:22px;margin:12px 0 20px}.nd-page li{margin-bottom:10px}
    .nd-note{background:var(--nd-paper);padding:20px 24px;border-left:4px solid var(--nd-gold);margin:24px 0}.nd-note p:last-child{margin-bottom:0}.nd-section-soft .nd-note{background:#fff}
    .nd-photo{width:100%;height:auto;max-height:500px;aspect-ratio:16/10;object-fit:cover;border-radius:10px;display:block}
    .nd-grid>figure{margin:0}.nd-photo-caption{font-size:14px;color:#6a5d4f;margin-top:9px}
    .nd-highlights{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:17px;margin-top:28px}
    .nd-highlight{padding:20px;background:var(--nd-paper);border-radius:10px}.nd-highlight strong{display:block;margin-bottom:7px}.nd-highlight p{font-size:15px;margin:0}
    .nd-day{border:1px solid var(--nd-line);border-radius:12px;overflow:hidden;margin:0 0 28px;background:#fff}
    .nd-day-head{padding:23px 28px;background:var(--nd-paper);border-bottom:1px solid var(--nd-line);display:flex;gap:18px;align-items:center}
    .nd-day-number{flex:0 0 52px;width:52px;height:52px;display:grid;place-items:center;background:var(--nd-ink);color:#fff;border-radius:10px;font-weight:700}
    .nd-day-head h3{margin:0}.nd-day-body{padding:28px;display:grid;grid-template-columns:minmax(0,1fr);gap:20px;align-items:start}
    .nd-day-body img{display:block;width:100%;max-height:460px;aspect-ratio:16/10;object-fit:cover;border-radius:10px}
    .nd-day-stats{padding:18px 28px;border-top:1px solid var(--nd-line);display:flex;flex-wrap:wrap;gap:8px 25px;font-size:14px;background:#fcfaf6}
    .nd-photo-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
    .nd-table-wrap{overflow-x:auto;border:1px solid var(--nd-line);border-radius:10px;margin:25px 0}
    .nd-table{width:100%;border-collapse:collapse;font-size:15px}.nd-table th{background:var(--nd-ink);color:#fff;text-align:left}
    .nd-table td,.nd-table th{padding:15px 18px;border-bottom:1px solid var(--nd-line);vertical-align:top;min-width:160px}.nd-table tr:last-child td{border-bottom:0}
    .nd-faq details{border:1px solid var(--nd-line);border-radius:10px;background:#fff;margin-bottom:12px;padding:20px 24px}
    .nd-faq summary{font-weight:700;cursor:pointer;font-size:17px}.nd-faq details p{margin-top:15px;margin-bottom:0}
    .nd-small{font-size:14px;color:#65594c}
    .nd-page a:focus-visible,.nd-page summary:focus-visible{outline:3px solid #a77c24;outline-offset:3px}
    @media(max-width:768px){
        .nd-wrap{padding:0 18px}.nd-section{padding:42px 0 30px}
        .nd-page .hero-altoo>.container{padding:0}
        .nd-page .hero-altoo-btns{flex-direction:column;gap:12px}
        .nd-page .safari-hero-btn{width:100%;max-width:290px;min-width:0;min-height:48px;padding:12px 16px;font-size:13px;letter-spacing:.4px}
        .nd-facts .nd-wrap{grid-template-columns:1fr 1fr}.nd-fact{padding:17px 10px}.nd-fact:nth-child(2){border-right:0}.nd-fact:nth-child(-n+2){border-bottom:1px solid var(--nd-line)}
        .nd-nav .nd-wrap{justify-content:flex-start;gap:20px}
        .nd-highlights,.nd-photo-grid{grid-template-columns:1fr}
        .nd-day-head,.nd-day-body{padding:20px}.nd-day-stats{padding:16px 20px}.nd-card{padding:22px}
        .nd-day-head{gap:12px}.nd-day-head h3{font-size:20px}.nd-day-number{width:42px;height:42px;flex-basis:42px}
    }
    @media(max-width:480px){
        .nd-page .hero-altoo h1{font-size:30px;line-height:1.2}
        .nd-page .hero-altoo p.hero-subtitle{font-size:16px;line-height:1.6;margin-bottom:18px}
    }

    /* Use the same inclusion/exclusion cards as the other safari packages. */
    .nd-page #included>.nd-wrap{max-width:1200px}
    .nd-page #included .section-title{max-width:800px;margin:0 auto 30px;text-align:center}
    .nd-page #included .inclusion-exclusion-container{grid-template-columns:repeat(2,minmax(0,1fr));max-width:none;align-items:start}
    .nd-page #included .ie-content{grid-template-columns:repeat(2,minmax(0,1fr))}
    .nd-page #included .ie-header p{margin-bottom:0}
    .nd-page #included .ie-text{min-width:0}
    .nd-page #included .ie-text h4{font-size:16px;line-height:1.4}
    .nd-page #included .ie-text p{font-size:15px;line-height:1.65;margin-bottom:0}
    .nd-page #included .ie-note p:last-of-type{margin-bottom:0}
    .nd-page #included .nd-actions{justify-content:center}
    @media(max-width:992px){.nd-page #included .inclusion-exclusion-container{grid-template-columns:1fr}}
    @media(max-width:600px){.nd-page #included .ie-content{grid-template-columns:1fr}}
    </style>
</head>
<body>
<?= $navigationBody ?>
<main class="nd-page">
    <section class="hero-altoo" id="home-altoo" aria-labelledby="nd-page-title">
        <div class="hero-altoo-background">
            <img src="../img/Ndutu-and-Southern-Serengeti.jpg" alt="The open Ndutu and southern Serengeti plains" width="1600" height="900" fetchpriority="high">
            <div class="hero-altoo-overlay"></div>
        </div>
        <div class="container">
            <div class="hero-altoo-content">
                <h1 id="nd-page-title">3 Days Ndutu Safari from Zanzibar</h1>
                <p class="hero-subtitle">Fly into the southern migration plains, spend two nights at Tanzania Bush Camps and explore Ngorongoro Crater before continuing your Zanzibar holiday.</p>
                <div class="hero-altoo-btns">
                    <a class="safari-hero-btn safari-hero-btn--light" href="#itinerary">View the Itinerary</a>
                    <a class="safari-hero-btn safari-hero-btn--dark" href="../contact-us.php" data-ndutu-enquiry>Request Your Safari Quote</a>
                </div>
            </div>
        </div>
    </section>
    <div class="nd-facts"><div class="nd-wrap">
        <div class="nd-fact"><strong>3 days / 2 nights</strong><span>Short safari from Zanzibar</span></div>
        <div class="nd-fact"><strong>Ndutu + Ngorongoro</strong><span>Southern plains and crater</span></div>
        <div class="nd-fact"><strong>Tanzania Bush Camps</strong><span>Two nights in Ndutu</span></div>
        <div class="nd-fact"><strong>Mid-December–March</strong><span>Southern migration season</span></div>
    </div></div>
    <nav class="nd-nav" aria-label="Package sections"><div class="nd-wrap"><a href="#overview">Overview</a><a href="#itinerary">Itinerary</a><a href="#flights">Flights</a><a href="#accommodation">Accommodation</a><a href="#included">Inclusions</a><a href="#faqs">FAQs</a><a href="../contact-us.php" data-ndutu-enquiry>Enquire</a></div></nav>

    <section class="nd-section" id="overview"><div class="nd-wrap">
        <div class="nd-grid"><div>
            <span class="nd-eyebrow">A few days away from the beach</span>
            <h2>A short safari with time to enjoy Ndutu</h2>
            <p>You do not need a long mainland holiday to experience Tanzania’s wildlife. This three-day fly-in safari connects your Zanzibar stay with the short-grass plains of Ndutu, where the southern Serengeti ecosystem comes alive during the migration’s calving season.</p>
            <p>Travel from your Zanzibar hotel to Abeid Amani Karume International Airport (ZNZ), fly to Ndutu Airstrip and meet your safari guide on arrival. Your first two days focus on Ndutu, giving you time to follow the herds, look for big cats and enjoy the open landscapes without adding a long drive to Central Serengeti. Two nights at Tanzania Bush Camps keep you close to the game-drive area.</p>
            <p>On the third day, an early departure takes you to Ngorongoro Crater for a contrasting morning of wildlife viewing. Continue by road to Arusha for a suitably timed Zanzibar flight, or choose an extra night in Arusha before your onward travel.</p>
            <div class="nd-note"><p><strong>Is Ndutu enough on its own?</strong> Yes. In the southern migration season, the Ndutu area can fill several rewarding game drives. This itinerary concentrates on Ndutu first, then adds Ngorongoro Crater as a different final-day experience.</p></div>
        </div><aside class="nd-card" aria-label="Trip planning summary">
            <h3>Your safari at a glance</h3>
            <ul><li><strong>Starts:</strong> your Zanzibar hotel or agreed pickup point.</li><li><strong>Safari route:</strong> Ndutu Airstrip → Ndutu plains → Ngorongoro Crater → Arusha.</li><li><strong>Camp:</strong> Tanzania Bush Camps – Ndutu Mobile Camp, two nights.</li><li><strong>Ends:</strong> Zanzibar hotel transfer after your flight, or optional Arusha hotel.</li><li><strong>Suitable for:</strong> couples, honeymooners, friends and families with children.</li></ul>
            <p><strong>Price on request.</strong> Share your dates, group size and preferred finish for an itemised quotation, including the applicable flights and room arrangements.</p>
            <a class="nd-btn" href="../contact-us.php" data-ndutu-enquiry>Check My Travel Dates</a>
        </aside></div>
        <div class="nd-highlights"><div class="nd-highlight"><strong>Fly into the wildlife area</strong><p>Land at Ndutu rather than starting with a long overland drive from Arusha.</p></div><div class="nd-highlight"><strong>Stay close to the plains</strong><p>Two camp nights leave a full day for exploring Ndutu with your guide.</p></div><div class="nd-highlight"><strong>Combine safari and beach</strong><p>Return to your Zanzibar holiday or finish on the mainland for your next flight.</p></div></div>
    </div></section>

    <section class="nd-section nd-section-soft" id="season"><div class="nd-wrap nd-grid"><div>
        <span class="nd-eyebrow">Why travel between December and March?</span>
        <h2>Fresh short grass, growing herds and the calving season</h2>
        <p>After the seasonal rains, fresh, nutritious short grass attracts wildebeest and other grazing animals to the southern plains. These open feeding grounds help support the herds and their young. Lions, cheetahs, hyenas and other predators may be seen in the wider area.</p>
        <p>This package is planned for <strong>mid-December to the end of March</strong>. Mid-December often brings the arrival of herds following the rains; the main calving period generally falls between January and March, with February often the peak. Conditions vary each year, and the guide adjusts game-drive routes to recent sightings and the areas your permits cover.</p>
        <p>Wildebeest births, predator encounters and particular species are wildlife possibilities rather than guaranteed activities. Ndutu is also a rewarding setting for scenery, birds, photography and observing the behaviour of the herds.</p>
    </div><figure><img class="nd-photo" src="../img/ndutu-wildbeest.jpg" alt="Wildebeest on the Ndutu plains during the southern migration season" loading="lazy" width="1000" height="650"><figcaption class="nd-photo-caption">The herds follow the rains and fresh grazing across the southern plains.</figcaption></figure></div></section>

    <section class="nd-section" id="itinerary"><div class="nd-wrap">
        <span class="nd-eyebrow">Your journey day by day</span>
        <h2>Zanzibar → Ndutu → Ngorongoro → Zanzibar</h2>
        <p>Game-drive times and transfers are adjusted to the actual flight schedule, your camp’s location and the road conditions. Here is the intended three-day programme.</p>
        <article class="nd-day">
            <div class="nd-day-head"><span class="nd-day-number">01</span><h3>Day 1: Morning flight from Zanzibar to Ndutu</h3></div>
            <div class="nd-day-body"><div>
                <p>Your safari begins at your Zanzibar hotel, or another pickup point agreed in advance. Our driver greets you and transfers you to <strong>Abeid Amani Karume International Airport (ZNZ)</strong> for your morning safari flight.</p>
                <p>We aim for a morning departure around <strong>8:00–9:00 am</strong>, subject to the airline operating on your date. Allow roughly <strong>2.5–3 hours</strong> for the scheduled journey, depending on intermediate stops. Arrival at Ndutu is normally planned for late morning, approximately 11:00 am–noon, with the exact time confirmed on your ticket.</p>
                <p>At Ndutu Airstrip, your guide welcomes you, briefs you about the safari and introduces you to your vehicle. Begin exploring the plains, following current wildlife movements and looking for wildebeest herds, newborn calves and predators. Pause for lunch during the day and continue your game drive as time allows.</p>
                <p>An on-time arrival can allow around five hours of game viewing, depending on flight routing, park hours and your camp transfer. Towards evening, drive to <strong>Tanzania Bush Camps – Ndutu Mobile Camp</strong>, meet the camp team, receive a short orientation and settle in for dinner and your first night in the bush.</p>
            </div><img src="../img/ndutu.jpg" alt="Ndutu landscapes explored on the first game drive after the flight from Zanzibar" loading="lazy" width="1000" height="750"></div>
            <div class="nd-day-stats"><span><strong>Meals:</strong> lunch and dinner</span><span><strong>Overnight:</strong> Tanzania Bush Camps, Ndutu</span><span><strong>Activity:</strong> flight and Ndutu game drive</span></div>
        </article>
        <article class="nd-day">
            <div class="nd-day-head"><span class="nd-day-number">02</span><h3>Day 2: A full day exploring Ndutu</h3></div>
            <div class="nd-day-body"><div>
                <p>After an early breakfast, meet your guide and set out around <strong>7:00 am</strong>. This is your full Ndutu day: time to explore further, follow fresh sightings and enjoy the variety of the southern plains.</p>
                <p>Search the grasslands and woodland edges for lions, cheetahs and other wildlife, pausing to observe the herds and take photographs. Your guide chooses the day’s route according to recent animal movements, your interests and the areas open to visitors.</p>
                <p>In authorised parts of the Ndutu conservation area, permitted off-road driving can help your guide find suitable wildlife-viewing positions. Your guide follows local restrictions, protects sensitive ground and keeps a respectful distance from the animals; this does not extend to unrestricted off-road driving in Serengeti National Park.</p>
                <p>Around <strong>1:00 pm</strong>, stop for your picnic lunch at a suitable location before continuing the afternoon game drive. Depending on where the day takes you, your guide plans the return journey to camp in time for dinner and a second overnight at Tanzania Bush Camps.</p>
            </div><img src="../img/ndutu-and-pradator-actions.jpg" alt="Wildlife viewing in the Ndutu migration area" loading="lazy" width="1000" height="750"></div>
            <div class="nd-day-stats"><span><strong>Meals:</strong> breakfast, picnic lunch and dinner</span><span><strong>Overnight:</strong> Tanzania Bush Camps, Ndutu</span><span><strong>Activity:</strong> full-day Ndutu game drive</span></div>
        </article>
        <article class="nd-day">
            <div class="nd-day-head"><span class="nd-day-number">03</span><h3>Day 3: Ngorongoro Crater, then onward to Zanzibar or Arusha</h3></div>
            <div class="nd-day-body"><div>
                <p>Take an early breakfast, or a packed breakfast arranged with camp, and leave Ndutu at approximately <strong>6:00–6:30 am</strong>. Allow around <strong>2.5–3.5 hours</strong> to reach the crater access area, depending on your camp, road conditions and entry formalities. Plan for a mid-morning descent rather than an 8:00 am arrival after a 6:30 am departure.</p>
                <p>Descend into <strong>Ngorongoro Crater</strong> for a morning game drive. This large volcanic caldera offers a different landscape from Ndutu: open grasslands, wetlands and woodland within the crater walls. Look for buffaloes, zebras, wildebeest, hippos and lions, with the possibility of seeing black rhino. The crater is part of the UNESCO-listed Ngorongoro Conservation Area.</p>
                <p>Enjoy your packed lunch when the day’s timing allows, then leave the crater area around midday at the deadline agreed with your guide. Continue towards <strong>Arusha Airport (ARK)</strong>, allowing approximately <strong>3–4 hours</strong> for the road transfer, plus the airline’s required check-in time.</p>
                <p><strong>Return to Zanzibar:</strong> when a sufficiently late flight is available, fly from Arusha to Zanzibar. The flight is often around <strong>1.5 hours</strong>, with the exact duration depending on the service. Our driver meets you in Zanzibar and transfers you back to your hotel to continue your beach holiday.</p>
                <p><strong>Finish in Arusha:</strong> choose an overnight hotel stay if you prefer more relaxed onward travel or if the available Zanzibar flight is too early. For a later international departure, a transfer from Arusha to <strong>Kilimanjaro International Airport (JRO)</strong> generally needs around <strong>1.5–2 hours</strong>, depending on your hotel and traffic. Extra hotel nights and alternative onward arrangements are quoted separately.</p>
            </div><img src="../img/ngorongoro-crater.jpg" alt="Ngorongoro Crater, the final wildlife destination on the three-day Ndutu safari" loading="lazy" width="1000" height="750"></div>
            <div class="nd-day-stats"><span><strong>Meals:</strong> breakfast and picnic lunch</span><span><strong>Finish:</strong> Zanzibar hotel or optional Arusha overnight</span><span><strong>Activity:</strong> morning crater game drive and onward travel</span></div>
        </article>
        <div class="nd-note"><p><strong>Plan the flight around the safari:</strong> the final day includes a long road transfer. We check the actual flight and check-in deadline before confirming the itinerary. A same-day Zanzibar return requires a compatible late service; an Arusha overnight is the alternative when it does not fit. Staying in the crater until 2:00–3:00 pm would usually leave too little time for an Arusha connection.</p></div>
    </div></section>

    <section class="nd-section nd-section-soft" id="flights"><div class="nd-wrap">
        <span class="nd-eyebrow">Your mainland safari connections</span>
        <h2>Flights from Zanzibar to Ndutu and back</h2>
        <p>The fly-in arrival is what makes this short trip practical. We coordinate your Zanzibar pickup, the flight to Ndutu Airstrip, the guide’s airstrip meeting and the onward travel arrangements as one itinerary.</p>
        <div class="nd-two nd-photo-grid"><img class="nd-photo" src="../img/flight-link.jpg" alt="Safari aircraft used for scheduled flights within Tanzania" loading="lazy" width="1000" height="650"><img class="nd-photo" src="../img/Auric-Air-Safarisoko.jpg" alt="Aircraft serving Tanzania safari destinations" loading="lazy" width="1000" height="650"></div>
        <div class="nd-table-wrap"><table class="nd-table"><caption class="nd-small">Indicative planning guide. Your dated flight confirmation sets the actual schedule.</caption><thead><tr><th scope="col">Journey</th><th scope="col">Planning window</th><th scope="col">How it works</th></tr></thead><tbody>
            <tr><td>Zanzibar (ZNZ) → Ndutu Airstrip</td><td>Morning departure; late-morning arrival. Allow approximately 2.5–3 hours, depending on routing.</td><td>A through safari-flight booking to Ndutu. Intermediate stops may include Arusha or Manyara; a nonstop service is not guaranteed.</td></tr>
            <tr><td>Arusha (ARK) → Zanzibar (ZNZ)</td><td>A compatible late flight after the crater visit and road transfer; approximately 1.5 hours in flight on many services.</td><td>The crater departure and transfer are planned against the confirmed flight. If the available service is too early, choose an Arusha overnight and fly the next day.</td></tr>
            <tr><td>Arusha hotel → Kilimanjaro Airport (JRO)</td><td>Approximately 1.5–2 hours by road, plus airport check-in.</td><td>An optional mainland finish for travellers continuing on an international flight. This is a separate airport from Arusha Airport.</td></tr>
        </tbody></table></div>
        <div class="nd-two"><div class="nd-card"><h3>Airlines, routing and fares</h3><p>We check suitable services with safari airlines such as Coastal Aviation, Auric Air and Flightlink, according to your travel date and destination. Scheduled aircraft may combine several airstrip stops.</p><p>Flight fares depend on availability, date, airline, taxes and routing. Your quotation itemises the outbound Ndutu flight and the selected return or onward arrangement; there is no fixed flight fare advertised on this page.</p></div><div class="nd-card"><h3>Luggage and travel details</h3><p>Pack a compact safari bag and check your ticket’s total allowance before travelling. Airline limits differ and can include hand luggage and camera equipment. For example, Auric Air currently publishes a 20 kg total allowance; another operator may apply a different limit.</p><p>Tell us about extra camera equipment, larger luggage and the ages of children when you enquire. We confirm baggage arrangements and the required check-in time with your flight booking.</p></div></div>
        <p class="nd-small" style="margin-top:20px">For reference: <a href="https://coastal.co.tz/wp-content/uploads/2026/11/Coastal_Schedule_2023-2027-updated-September-2026.pdf" target="_blank" rel="noopener noreferrer">Coastal Aviation’s published schedule</a> and <a href="https://auricair.com/general/baggage_policy" target="_blank" rel="noopener noreferrer">Auric Air’s baggage policy</a>. Airline schedules and conditions can change.</p>
    </div></section>

    <section class="nd-section" id="accommodation"><div class="nd-wrap nd-grid"><div>
        <span class="nd-eyebrow">Two nights in the Ndutu area</span>
        <h2>Tanzania Bush Camps – Ndutu Mobile Camp</h2>
        <p>Your planned accommodation for both safari nights is <strong>Tanzania Bush Camps – Ndutu Mobile Camp</strong>. A seasonal tented camp in the Ndutu area keeps you close to the southern plains and leaves more of your short stay available for game viewing.</p>
        <p>The camp offers tented accommodation with private en-suite bathroom facilities, a dining area and a safari-camp atmosphere. Return after your game drives for dinner, a comfortable night and an early start the following morning.</p>
        <ul><li><strong>Night 1:</strong> dinner and overnight after the Ndutu arrival-day game drive.</li><li><strong>Night 2:</strong> dinner and overnight after your full Ndutu day.</li><li><strong>Room planning:</strong> tell us whether you need a double, twin or family arrangement and the ages of any children.</li><li><strong>Meals:</strong> lunch and dinner on Day 1; breakfast, picnic lunch and dinner on Day 2; breakfast and picnic lunch on Day 3.</li></ul>
        <p>We confirm availability, seasonal camp location and the exact room arrangement before booking. Any alternative camp or optional Arusha hotel is discussed with you and priced in your quotation.</p>
        <div class="nd-actions"><a class="nd-btn" href="../contact-us.php" data-ndutu-enquiry>Check Camp Availability</a><a class="nd-btn nd-btn-outline" href="https://tanzaniabushcamps.com/ndutu-mobile-camp/" target="_blank" rel="noopener noreferrer">About Ndutu Mobile Camp</a></div>
    </div><figure><img class="nd-photo" src="../img/ndutu.jpg" alt="Ndutu scenery in the area explored from Tanzania Bush Camps" loading="lazy" width="1000" height="650"><figcaption class="nd-photo-caption">The Ndutu landscape. This photograph illustrates the safari area rather than a specific tent or room.</figcaption></figure></div></section>

    <section class="nd-section nd-section-soft inclusion-exclusion-section" id="included">
        <div class="nd-wrap">
            <div class="section-title">
                <span class="nd-eyebrow">Package Details</span>
                <h2>What’s Included &amp; Excluded in Your Ndutu Safari</h2>
                <p>Your confirmed quotation itemises the services for your chosen travel dates and finish.</p>
            </div>
            <div class="inclusion-exclusion-container">
                <div class="inclusion-box">
                    <div class="ie-header">
                        <div class="ie-icon include"><i class="fas fa-check-circle" aria-hidden="true"></i></div>
                        <h3>Inclusions</h3>
                        <p>Services planned in your safari package</p>
                    </div>
                    <div class="ie-content">
                        <div class="ie-column">
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-check" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Zanzibar Hotel Pickup</h4><p>Zanzibar hotel pickup and transfer to ZNZ for the safari departure.</p></div>
                            </div>
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-check" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Flight to Ndutu</h4><p>Morning flight from Zanzibar to Ndutu on the confirmed service.</p></div>
                            </div>
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-check" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Safari Vehicle &amp; Guide</h4><p>Guide meeting at Ndutu Airstrip and safari transport with an English-speaking driver-guide.</p></div>
                            </div>
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-check" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Game Drives</h4><p>Ndutu game drives on Days 1 and 2, plus the morning Ngorongoro Crater visit on Day 3.</p></div>
                            </div>
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-check" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Tanzania Bush Camps</h4><p>Two nights at Tanzania Bush Camps – Ndutu Mobile Camp.</p></div>
                            </div>
                        </div>
                        <div class="ie-column">
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-check" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Safari Meals &amp; Water</h4><p>Meals listed in the itinerary and drinking water during the safari.</p></div>
                            </div>
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-check" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Park &amp; Crater Fees</h4><p>Applicable conservation-area entry and crater vehicle fees for the confirmed itinerary.</p></div>
                            </div>
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-check" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Arusha Transfer</h4><p>Road transfer to Arusha for your agreed onward arrangement.</p></div>
                            </div>
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-check" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Zanzibar Return Arrangement</h4><p>For the Zanzibar-return version: the confirmed Arusha–Zanzibar flight and transfer to your Zanzibar hotel.</p></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="exclusion-box">
                    <div class="ie-header">
                        <div class="ie-icon exclude"><i class="fas fa-times-circle" aria-hidden="true"></i></div>
                        <h3>Exclusions</h3>
                        <p>Additional costs and optional arrangements</p>
                    </div>
                    <div class="ie-content">
                        <div class="ie-column">
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-times" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>International Flights &amp; Visas</h4><p>International flights and visa costs.</p></div>
                            </div>
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-times" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Zanzibar Accommodation</h4><p>Your Zanzibar accommodation before and after the safari.</p></div>
                            </div>
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-times" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Optional Arusha Stay &amp; Transfer</h4><p>An optional Arusha overnight hotel, extra meals and Kilimanjaro Airport transfer.</p></div>
                            </div>
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-times" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Alternative Onward Flights</h4><p>Alternative or next-day flights when choosing a different finish.</p></div>
                            </div>
                        </div>
                        <div class="ie-column">
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-times" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Personal Travel Costs</h4><p>Travel insurance, personal purchases, gratuities and drinks outside the agreed meal plan.</p></div>
                            </div>
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-times" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Excess Baggage</h4><p>Excess baggage and airline charges outside the ticket allowance.</p></div>
                            </div>
                            <div class="ie-item">
                                <div class="ie-bullet"><i class="fas fa-times" aria-hidden="true"></i></div>
                                <div class="ie-text"><h4>Extra Activities</h4><p>Optional activities or additional safari days.</p></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ie-note">
                <p>Your final quotation specifies the flight routes, room arrangements and services included for your dates.</p>
                <p>Ask for the <strong>Zanzibar-return version</strong> or the <strong>Arusha-overnight version</strong> when you enquire. We will itemise the costs of your chosen arrangement.</p>
                <div class="nd-actions"><a class="nd-btn" href="../contact-us.php" data-ndutu-enquiry>Request an Itemised Quote</a></div>
            </div>
        </div>
    </section>

    <section class="nd-section" id="faqs"><div class="nd-wrap">
        <span class="nd-eyebrow">Before you book</span><h2>Your Ndutu safari questions</h2>
        <div class="nd-faq"><?php foreach ($faqs as $faq): ?>
            <details><summary><?= ndEscape($faq['question']) ?></summary><p><?= ndEscape($faq['answer']) ?></p></details>
        <?php endforeach; ?></div>
    </div></section>

    <section class="nd-section nd-section-soft" id="booking"><div class="nd-wrap nd-grid"><div>
        <span class="nd-eyebrow">Tell us when you would like to travel</span><h2>Plan your 3 Days Ndutu Safari from Zanzibar</h2>
        <p>Share your preferred dates, number of travellers and whether you want to return to Zanzibar or spend a night in Arusha. Our team will check the flight connection and Tanzania Bush Camps availability before preparing your quotation.</p>
        <p>If you are travelling with children, include their ages and your preferred room arrangements. For a honeymoon or special occasion, tell us what would make your stay memorable.</p>
        <p><strong>Prefer to speak with us?</strong><br><a href="tel:+255655147108">+255 655 147 108</a><br><a href="mailto:info@deeptanzaniatours.com">info@deeptanzaniatours.com</a></p>
        <a class="nd-btn nd-btn-outline" href="https://wa.me/255655147108?text=Hello%20Deep%20Tanzania%20Tours%2C%20I%20am%20interested%20in%20the%203%20Days%20Ndutu%20Safari%20from%20Zanzibar%20with%20Tanzania%20Bush%20Camps." target="_blank" rel="noopener noreferrer">Ask Our Team on WhatsApp</a>
    </div><div class="nd-card">
        <h3>Request your safari quotation</h3>
        <p>Open our booking enquiry form to share your travel dates and preferred finish. We will check the Ndutu flights and Tanzania Bush Camps availability for you.</p>
        <a class="nd-btn" href="../contact-us.php" data-ndutu-enquiry>Request My Safari Quote</a>
        <p class="nd-small" style="margin-top:16px">Submitting an enquiry does not confirm a booking or take payment.</p>
    </div></div></section>
    <section class="nd-section"><div class="nd-wrap"><span class="nd-eyebrow">Keep exploring</span><h2>More ways to combine safari and Zanzibar</h2><div class="nd-actions"><a class="nd-btn nd-btn-outline" href="../zanzibar-packages.php">All Zanzibar Safari Packages</a><a class="nd-btn nd-btn-outline" href="../migrational-seasonal/4-day-ndutu-calving-season-safari.php">4-Day Ndutu Calving Safari</a><a class="nd-btn nd-btn-outline" href="../contact-us.php">Contact Deep Tanzania Tours</a></div></div></section>
</main>
<?php
// Keep the established site footer, with its moved page destinations corrected here.
ob_start();
require $siteRoot . '/plugins-folder/footer.php';
$footerMarkup = ob_get_clean();
echo str_replace(
    ['../daytrips.php', '../joining%20group%20safaris/joining-groups.php', '../migrational-seasonal/7-days-dry-season.php'],
    ['../day-trips.php', '../joining-group-safaris/joining-groups.php', '../migrational-seasonal/7-day-mara-river-crossing-safari.php'],
    $footerMarkup
);
?>
<?php
// Use the same booking popup as the other packages, with the existing contact handler.
ob_start();
require $siteRoot . '/plugins-folder/booking-form.php';
$bookingPopupMarkup = ob_get_clean();
$bookingPopupMarkup = str_replace(
    ['method="POST" action=""', '<a href="#">Terms & Conditions</a>', '<a href="#">Privacy Policy</a>'],
    ['method="POST" action="../contact-us.php#booking-form"', '<a href="../terms-and-condition.php">Terms &amp; Conditions</a>', '<a href="../contact-us.php">Privacy Policy</a>'],
    $bookingPopupMarkup
);
echo $bookingPopupMarkup;
?>
<script>
(function () {
    document.querySelectorAll('[data-ndutu-enquiry]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            if (typeof window.openBookingPopup !== 'function') return;
            event.preventDefault();
            var packageType = document.getElementById('popup-package-type');
            var message = document.getElementById('popup-special-requests');
            if (packageType && !packageType.value) packageType.value = 'Safari + Zanzibar';
            var trip = '3 Days Ndutu Safari from Zanzibar';
            var context = 'I am interested in the ' + trip + ' with two nights at Tanzania Bush Camps. Please confirm my travel dates, flights and the Zanzibar-return or Arusha-overnight option.';
            if (message && message.value.indexOf(trip) === -1) {
                message.value = context + (message.value.trim() ? '\n\n' + message.value : '');
            }
            window.openBookingPopup();
            var name = document.getElementById('popup-full-name');
            if (name) name.focus();
        });
    });
})();
</script>
</body>
</html>

<?php
// EDIT SAFARI DETAILS HERE. Prices are in Tanzanian shillings per person.
$residentSafari = [
    'name' => '2-Day Tarangire & Ngorongoro Safari',
    'start' => '2026-12-20',
    'end' => '2026-12-21',
    'whatsapp' => '255655147108',
    'remaining_seats' => 4, // Update manually when availability changes.
    'prices' => ['Dar es Salaam' => 650000, 'Arusha' => 470000, 'Moshi' => 500000],
    'departure_times' => ['Dar es Salaam' => '07:00', 'Arusha' => '08:30', 'Moshi' => '05:30'],
    'meeting_points' => ['Arusha' => 'Arusha Shoppers', 'Moshi' => 'NSSF Complex'],
    // Add the real lodge photos at these paths. Missing files become labelled placeholders.
    'lodges' => [
        ['name' => 'Kiteme Comfort Lodge', 'location' => 'Arusha', 'date' => 'arrival', 'note' => 'For customers travelling from Dar es Salaam only.', 'photos' => ['img/kiteme3.jpg', 'img/kiteme4.jpg', 'img/kiteme2.jpg', 'img/kiteme1.jpg']],
        ['name' => 'Cajanus Inn', 'location' => 'Karatu', 'date' => 'start', 'note' => 'Included in all packages. Stay here after your Tarangire game drive.', 'photos' => ['img/kajanus2.jpg', 'img/kajanus1.jpg', 'img/kajanus3.jpg']],
    ],
    'gallery' => [
        ['img/tarangire-elephant-safari-group.jpg', 'Elephants in Tarangire'],
        ['img/ngorongoro-crater-landscape.jpg', 'Ngorongoro Crater'],
        ['img/4x4-safari-land-cruiser.jpg', 'A 4x4 safari vehicle'],
        ['img/wildlife-in-ngorongoro.jpg', 'Wildlife in Ngorongoro'],
        ['img/tanzania-safari-experience.jpg', 'Safari experiences in Tanzania'],
        ['img/baobab-tree-tarangire.jpg', 'Baobab trees in Tarangire'],
    ],
];
function rsEscape($value) { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function rsMoney($value) { return 'TSh ' . number_format($value); }
$rsStart = new DateTimeImmutable($residentSafari['start']);
$rsEnd = new DateTimeImmutable($residentSafari['end']);
$rsArrival = $rsStart->modify('-1 day');
$rsDates = $rsStart->format('j F') . '–' . $rsEnd->format('j F Y');
if ($rsStart->format('F Y') === $rsEnd->format('F Y')) {
    $rsDates = $rsStart->format('j') . '–' . $rsEnd->format('j F Y');
}
$rsSwTimeLabels = ['07:00' => 'Saa moja asubuhi', '08:30' => 'Saa mbili na nusu asubuhi', '05:30' => 'Saa kumi na moja na nusu alfajiri'];
$rsDepartures = [];
foreach ($residentSafari['departure_times'] as $location => $time) {
    $departureDate = $location === 'Dar es Salaam' ? $rsArrival : $rsStart;
    $rsDepartures[$location] = [
        'label' => $departureDate->format('j F Y') . ' at ' . DateTimeImmutable::createFromFormat('!H:i', $time)->format('g:i a'),
        'meetingPoint' => $residentSafari['meeting_points'][$location] ?? '',
        'sw' => $departureDate->format('d/m/Y') . ', ' . DateTimeImmutable::createFromFormat('!H:i', $time)->format('h:ia') . ' (' . ($rsSwTimeLabels[$time] ?? 'Muda wa Tanzania') . ')',
    ];
}
$rsCanonical = 'https://deeptanzaniatours.com/2-day-tarangire-ngorongoro-residents.php';
$rsDescription = 'Join our 2-day Tarangire and Ngorongoro safari on ' . $rsDates . '. Per person: Dar es Salaam ' . rsMoney($residentSafari['prices']['Dar es Salaam']) . ', Arusha ' . rsMoney($residentSafari['prices']['Arusha']) . ', Moshi ' . rsMoney($residentSafari['prices']['Moshi']) . '.';
$rsIncluded = ['One night at Cajanus Inn, Karatu', 'Park entrance fees', 'Breakfast, lunch and dinner during safari days', 'Photography', 'Ngorongoro Crater service fee', '4x4 safari vehicle', 'Professional safari guide'];
$rsFaqs = [
    ['When is the safari?', 'The safari runs on ' . $rsDates . '. Customers from Dar es Salaam travel to Arusha on ' . $rsArrival->format('j F') . '.'],
    ['Where does the safari start?', 'The game drives start from Arusha. Choose the Moshi or Dar es Salaam package for transport to Arusha.'],
    ['How much does the safari cost?', 'Per person: ' . rsMoney($residentSafari['prices']['Arusha']) . ' from Arusha, ' . rsMoney($residentSafari['prices']['Moshi']) . ' from Moshi and ' . rsMoney($residentSafari['prices']['Dar es Salaam']) . ' from Dar es Salaam.'],
    ['Is accommodation included?', 'Yes. All packages include one night at Cajanus Inn in Karatu. The Dar es Salaam package also includes one night at Kiteme Comfort Lodge in Arusha before the safari.'],
    ['Are meals included?', 'Breakfast, lunch and dinner during the safari days are included. Ask us about meals during travel to and from Arusha.'],
    ['Is photography included?', 'Yes. Photography is included in all three packages.'],
    ['Can I join from another region?', 'Yes. Select Other Location in Tanzania in the form. Tell us your city or region and whether you need transport assistance. We will share a custom price.'],
    ['Can I travel alone?', 'Yes. You can enquire for one traveler on this group safari. Ask us to confirm the room arrangement.'],
    ['How do I book?', 'Select your package, enter your details and check your total. Continue to WhatsApp to ask us for the next steps. Sending the message does not confirm your booking.'],
    ['Can children join?', 'Please tell us the children’s ages on WhatsApp. We will confirm suitability and any child prices before you book.'],
];
// Reuse the home page header, including its existing single Google Tag Manager loader.
// Extract its fragments to keep one valid HTML document; shared components stay untouched.
ob_start();
require __DIR__ . '/plugins/header.php';
$rsHeader = ob_get_clean();
preg_match('/<head\b[^>]*>(.*?)<\/head>/is', $rsHeader, $rsHeadMatch);
preg_match('/<body\b[^>]*>(.*?)<\/body>/is', $rsHeader, $rsBodyMatch);
$rsHeaderHead = preg_replace('/<title\b[^>]*>.*?<\/title>|<meta\b[^>]*>/is', '', $rsHeadMatch[1] ?? '');
// This landing page owns its inline Pixel code. Omit the shared Meta script
// from the captured header while preserving Google tracking and all header styles.
$rsHeaderHead = preg_replace_callback('/<script\b[^>]*>.*?<\/script>/is', static function ($match) {
    return strpos($match[0], 'window.dttMetaPixel') !== false
        && strpos($match[0], '1667955438455288') !== false ? '' : $match[0];
}, $rsHeaderHead);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<!-- Meta Pixel Code: inline on this landing page; Pixel ID 1667955438455288 -->
<script>
(function (window, document) {
    'use strict';
    if (window.dttMetaPixel) return;

    const pixelId = '1667955438455288';
    const safariId = 'resident_tarangire_ngorongoro';
    const residentPage = /\/2-day-tarangire-ngorongoro-residents(?:\.php)?\/?$/.test(window.location.pathname);
    const packages = ['Arusha', 'Moshi', 'Dar es Salaam'];
    const consent = {};
    const sentOnce = new Set();
    let initialized = false;
    let sdkLoadFailed = false;
    let ready = document.readyState !== 'loading';

    function blockedReasons() {
        const reasons = [];
        const dnt = window.navigator.doNotTrack || window.doNotTrack;
        if (window.navigator.globalPrivacyControl === true) reasons.push('global_privacy_control');
        if (dnt === '1' || dnt === 'yes') reasons.push('do_not_track');
        if (window.dttMarketingConsent === false) reasons.push('marketing_consent_denied');
        Object.keys(consent).forEach(key => { if (consent[key] === 'denied') reasons.push(key + '_denied'); });
        return reasons;
    }

    function allowed() { return blockedReasons().length === 0; }

    function send(method, event, data) {
        if (!allowed() || !initialized) return false;
        try {
            window.fbq(method, pixelId, event, data);
            return true;
        } catch (_) {
            // Analytics must never prevent browsing or submitting the booking form.
            return false;
        }
    }

    function once(event, data) {
        if (!sentOnce.has(event) && send('trackSingle', event, data)) sentOnce.add(event);
    }

    function syncConsent() {
        if (!allowed()) {
            if (initialized && window.fbq) window.fbq('consent', 'revoke');
            return;
        }
        if (!ready) return;
        if (!initialized) {
            // Reuse the standard queue if another integration already loaded the SDK.
            if (!window.fbq) {
                const fbq = window.fbq = function () {
                    if (fbq.callMethod) fbq.callMethod.apply(fbq, arguments);
                    else fbq.queue.push(arguments);
                };
                if (!window._fbq) window._fbq = fbq;
                fbq.push = fbq; fbq.loaded = true; fbq.version = '2.0'; fbq.queue = [];
            }
            // This is a PHP multi-page site. In-page anchor navigation must not
            // generate additional automatic PageViews from Meta's SPA observer.
            window.fbq.disablePushState = true;
            window.fbq('consent', 'grant');
            // Manual events only. Never enable automatic advanced matching or pass user data.
            window.fbq('set', 'autoConfig', false, pixelId);
            let alreadyInitialized = false;
            let alreadyTracked = false;
            if (typeof window.fbq.getState === 'function') {
                const state = window.fbq.getState();
                const pixels = state && Array.isArray(state.pixels) ? state.pixels : [];
                const pixel = pixels.find(pixel => String(pixel.id) === pixelId);
                alreadyInitialized = !!pixel;
                alreadyTracked = !!pixel && pixel.eventCount > 0;
            }
            if (window.fbq.queue) {
                alreadyInitialized = alreadyInitialized || window.fbq.queue.some(command => command[0] === 'init' && String(command[1]) === pixelId);
                alreadyTracked = alreadyTracked || window.fbq.queue.some(command => (command[0] === 'track' && command[1] === 'PageView') || (command[0] === 'trackSingle' && String(command[1]) === pixelId && command[2] === 'PageView'));
            }
            if (!alreadyInitialized) window.fbq('init', pixelId);
            initialized = true;
            if (!document.querySelector('script[src*="connect.facebook.net"][src*="fbevents.js"]')) {
                const script = document.createElement('script');
                script.async = true;
                script.src = 'https://connect.facebook.net/en_US/fbevents.js';
                script.addEventListener('error', function () { sdkLoadFailed = true; }, {once: true});
                document.head.appendChild(script);
            }
            // An initialized Pixel alone does not mean a PageView has been queued.
            if (alreadyTracked) sentOnce.add('PageView');
        } else {
            window.fbq('consent', 'grant');
        }
        once('PageView', {});
        if (residentPage) once('ViewContent', {content_ids: [safariId], content_type: 'product'});
    }

    // Follow any existing Google Consent Mode defaults/updates without changing them.
    function readConsent(command) {
        if (!command || command[0] !== 'consent' || !['default', 'update'].includes(command[1]) || !command[2]) return false;
        ['ad_storage', 'ad_user_data', 'ad_personalization'].forEach(key => {
            const value = command[2][key];
            if (['granted', 'denied'].includes(value) && (command[1] === 'update' || !(key in consent))) consent[key] = value;
        });
        return true;
    }
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.forEach(readConsent);
    const originalPush = window.dataLayer.push;
    window.dataLayer.push = function () {
        let changed = false;
        Array.from(arguments).forEach(command => { if (readConsent(command)) changed = true; });
        const result = originalPush.apply(this, arguments);
        if (changed) syncConsent();
        return result;
    };

    window.dttMetaPixel = {
        // Queuing an event is not confirmation that Meta received it.
        getStatus: function () {
            return {
                pixelId: pixelId,
                consentAllowed: allowed(),
                blockedReasons: blockedReasons(),
                initialized: initialized,
                sdkReady: typeof window.fbq === 'function' && typeof window.fbq.callMethod === 'function',
                sdkLoadFailed: sdkLoadFailed,
                queuedOnceEvents: Array.from(sentOnce)
            };
        },
        // Give the SDK a bounded opportunity to flush before leaving for WhatsApp.
        // No extra beacons, consent bypasses or retries of qualified Lead events.
        waitForPendingEvents: function () {
            if (!allowed() || sdkLoadFailed) return Promise.resolve();
            return new Promise(resolve => {
                const started = Date.now();
                function check() {
                    if (!allowed() || sdkLoadFailed) { resolve(); return; }
                    if (typeof window.fbq === 'function' && typeof window.fbq.callMethod === 'function') {
                        setTimeout(resolve, Math.min(500, Math.max(0, 1500 - (Date.now() - started))));
                    } else if (Date.now() - started >= 1500) resolve();
                    else setTimeout(check, 50);
                }
                check();
            });
        },
        // A future/custom consent manager can set window.dttMarketingConsent before
        // this script and call setConsent(true/false) when the visitor changes it.
        setConsent: function (granted) {
            if (typeof granted !== 'boolean') return;
            window.dttMarketingConsent = granted;
            syncConsent();
        },
        trackResidentEvent: function (event, packageName) {
            if (!residentPage || !allowed()) return;
            syncConsent();
            const data = {safari_id: safariId};
            if (packages.includes(packageName)) data.departure_package = packageName;
            if (event === 'resident_package_selected' && packages.includes(packageName)) {
                send('trackSingleCustom', 'SelectPackage', data);
            } else if (event === 'resident_booking_form_started' && !sentOnce.has('BookingFormStart')) {
                if (send('trackSingleCustom', 'BookingFormStart', data)) sentOnce.add('BookingFormStart');
            } else if (event === 'resident_qualified_whatsapp_click') {
                once('Lead', data);
            }
        }
    };
    // No banner/consent manager exists in the checked-in site. Do not add a new UI.
    // If Google Consent Mode or an explicit marketing opt-out exists, honor it.
    if (!ready) document.addEventListener('DOMContentLoaded', function () { ready = true; syncConsent(); }, {once: true});
    else syncConsent();
})(window, document);
</script>
<!-- End Meta Pixel Code -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>2-Day Tarangire &amp; Ngorongoro Safari | Deep Tanzania Tours</title>
<meta name="description" content="<?= rsEscape($rsDescription) ?>">
<link rel="canonical" href="<?= rsEscape($rsCanonical) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= rsEscape($residentSafari['name']) ?> | Deep Tanzania Tours">
<meta property="og:description" content="<?= rsEscape($rsDescription) ?>">
<meta property="og:url" content="<?= rsEscape($rsCanonical) ?>">
<meta property="og:image" content="https://deeptanzaniatours.com/img/tarangire-elephant-safari-group.jpg">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="img/favicon-icon.png" type="image/png">
<?= $rsHeaderHead ?>
<style>
/* Styles apply only to this page. Header, footer and Mazzard come from existing components. */
.resident-landing{--rs-header:140px;background:#fff;font-size:16px;line-height:1.65;padding-bottom:0}
.resident-landing .container{width:100%;max-width:1200px;margin:0 auto;padding:0 24px}
.rs-main{max-width:1200px;margin:auto;padding:calc(var(--rs-header) + 28px) 24px 64px;color:#444}
.rs-main h1,.rs-main h2,.rs-main h3{color:#2b211d;line-height:1.25;margin:0 0 16px;font-weight:700}
.rs-main h1{font-size:clamp(1.8rem,4vw,2.65rem);max-width:850px;letter-spacing:-.025em}
.rs-heading-prices{display:flex;flex-wrap:wrap;gap:8px 28px;margin:0 0 20px;padding:0;list-style:none}.rs-heading-prices li{font-size:1rem}.rs-heading-prices a{display:inline-block;padding:8px 0}.rs-package[id]{scroll-margin-top:calc(var(--rs-header) + 20px)}.rs-heading-prices strong{white-space:nowrap}
.rs-main h2{font-size:clamp(1.5rem,3vw,2rem)}.rs-main h3{font-size:1.25rem}
.rs-main strong,.rs-main b,.rs-bookbar strong{font-weight:600;color:#5e5147}
.rs-main p{margin:0 0 16px}.rs-main a{color:#654a16;text-decoration:underline;text-underline-offset:4px}
.rs-main .rs-eyebrow{color:#72541e;text-transform:uppercase;letter-spacing:.08em;font-size:.875rem;font-weight:600;margin-bottom:12px}
.rs-lead{max-width:760px;font-size:1.125rem}.rs-date{font-weight:600;color:#2b211d}
.rs-links{display:flex;flex-wrap:wrap;gap:12px 24px;margin:24px 0 0;padding:16px 0;border-top:1px solid #e5ddd0;border-bottom:1px solid #e5ddd0}
.rs-links a{font-size:.9375rem;font-weight:600;padding:4px 0}
.rs-section{padding-top:48px;scroll-margin-top:calc(var(--rs-header) + 20px)}
.rs-muted{color:#645b55;font-size:.9375rem}.rs-package-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px;margin:24px 0}
.rs-package{display:flex;flex-direction:column;border:1px solid #dfd6c8;padding:24px;border-radius:6px;background:#fff}
.rs-package .rs-price{font-size:1.8rem;color:#2b211d;font-weight:700;line-height:1.2;margin:0 0 4px}.rs-package ul{margin:16px 0 24px;padding-left:20px;font-size:.9375rem}.rs-package li{margin:0 0 9px}.rs-package .rs-btn{margin-top:auto}
.rs-main .rs-btn,.rs-bookbar .rs-btn{display:inline-flex;justify-content:center;align-items:center;min-height:48px;padding:12px 22px;background:#c89b3c;border:1px solid #c89b3c;border-radius:4px;color:#211a15;text-decoration:none;font-family:inherit;font-size:1rem;font-weight:700;cursor:pointer;line-height:1.35;text-align:center}
.rs-main .rs-btn:hover,.rs-bookbar .rs-btn:hover{background:#dbb254;border-color:#dbb254}
.rs-note{padding:20px 24px;background:#f7f1e8;margin:20px 0}.rs-note p:last-child{margin-bottom:0}
.rs-facts{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px 32px;margin:24px 0}.rs-facts dt{font-size:.875rem;color:#645b55}.rs-facts dd{margin:3px 0 0;font-weight:600;color:#2b211d}
.rs-day{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,1fr);gap:32px;align-items:center;padding:28px 0;border-top:1px solid #e5ddd0}
.rs-day img{width:100%;aspect-ratio:16/10;object-fit:cover;border-radius:4px}.rs-day .rs-day-label{font-size:.9375rem;font-weight:600;color:#72541e;margin:0 0 10px}.rs-day.rs-arrival{display:block;max-width:760px}
.rs-lodges{display:grid;grid-template-columns:1fr 1fr;gap:32px;margin-top:24px}.rs-lodge-gallery{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin:16px 0}.rs-lodge-gallery>:first-child{grid-column:1/-1}.rs-lodge-gallery>:last-child:nth-child(4){grid-column:1/-1}
.rs-image-btn{display:block;border:0;padding:0;background:#f7f1e8;cursor:zoom-in;width:100%;text-align:left;font:inherit;color:inherit;border-radius:4px;overflow:hidden}
.rs-image-btn img{width:100%;aspect-ratio:16/10;object-fit:cover}.rs-image-btn span{display:block;padding:8px 12px;font-size:.875rem}
.rs-placeholder{display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;padding:16px;background:#f7f1e8;aspect-ratio:16/10;border-radius:4px;color:#665c51;gap:6px;font-size:.875rem;min-width:0}.rs-placeholder strong{font-size:1rem}.rs-placeholder small{font-size:.875rem}
.rs-gallery{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-top:24px}
.rs-book-layout{display:grid;grid-template-columns:minmax(0,1fr);gap:40px;align-items:start;background:#f7f1e8;padding:32px;border-radius:6px;margin-top:24px}
.rs-field{margin-bottom:20px}.rs-field label,.rs-field legend{display:block;font-weight:600;margin:0 0 8px;color:#2b211d}.rs-field input:not([type=radio]),.rs-field select{display:block;width:100%;min-height:50px;border:1px solid #a99e8d;border-radius:4px;padding:12px;background:#fff;color:#2b211d;font:inherit;font-size:1rem}
.rs-field select{appearance:none;padding-right:40px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='12' viewBox='0 0 16 12'%3E%3Cpath d='m2 3 6 6 6-6' fill='none' stroke='%232b211d' stroke-width='2'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center}
.rs-field fieldset{border:0;min-width:0}.rs-radio{display:flex!important;align-items:flex-start;gap:10px;font-weight:400!important;margin:10px 0!important}.rs-radio input,.rs-check input{width:20px;height:20px;flex-shrink:0;margin-top:4px;accent-color:#72541e}
.rs-availability{color:#b42318;font-weight:600;margin:0 0 16px}
.rs-check{display:flex;align-items:flex-start;gap:12px;margin:24px 0;font-size:.9375rem}.rs-check label{cursor:pointer}.rs-submit{width:100%}.rs-error{color:#9a2424;font-size:.9375rem;font-weight:600;margin:12px 0}.rs-field [aria-invalid=true]{border-color:#9a2424!important}
.rs-summary{background:#fff;padding:24px;border-radius:4px}.rs-summary dl{margin:0}.rs-summary dl>div{padding:12px 0;border-bottom:1px solid #e5ddd0;display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap}.rs-summary dt{color:#645b55}.rs-summary dd{margin:0;font-weight:600;color:#2b211d}.rs-summary .rs-total{font-size:1.3rem;border-bottom:0}.rs-summary p{margin-top:16px;font-size:.9375rem}
.rs-faq details{border-bottom:1px solid #e5ddd0;padding:20px 0}.rs-faq summary{font-size:1.0625rem;font-weight:600;color:#2b211d;cursor:pointer;padding-right:20px}.rs-faq details p{margin:16px 0 0;max-width:820px}
.rs-reviews{border-top:1px solid #e5ddd0;margin-top:48px;padding-top:32px}.rs-reviews-links{display:flex;flex-wrap:wrap;gap:20px}
.rs-bookbar{display:none}.rs-main :focus-visible,.rs-bookbar :focus-visible,.rs-dialog :focus-visible{outline:3px solid #72541e;outline-offset:4px}.rs-main [hidden],.rs-bookbar[hidden]{display:none!important}
.rs-dialog{margin:auto;border:0;padding:20px;max-width:min(960px,95vw);max-height:95dvh;border-radius:4px;background:#fff}.rs-dialog::backdrop{background:rgba(27,23,21,.8)}.rs-dialog img{max-height:75dvh;object-fit:contain;margin:auto}.rs-dialog button{display:block;margin-left:auto;padding:10px 16px;font:inherit;cursor:pointer;background:#f7f1e8;border:1px solid #a99e8d}.rs-dialog p{margin:12px 0 0}
@media(max-width:900px){.rs-package-grid{gap:16px}.rs-package{padding:20px}.rs-package .rs-price{font-size:1.5rem}.rs-book-layout{gap:24px;padding:24px}.rs-day{gap:24px}}
@media(max-width:700px){.resident-landing{--rs-header:122px;padding-bottom:calc(82px + env(safe-area-inset-bottom))}.rs-main{padding-left:20px;padding-right:20px;padding-top:calc(var(--rs-header) + 24px)}.rs-section{padding-top:36px}.rs-package-grid,.rs-lodges,.rs-book-layout,.rs-day{grid-template-columns:1fr}.rs-package-grid{gap:16px}.rs-package{padding:22px}.rs-package .rs-price{font-size:1.75rem}.rs-facts{grid-template-columns:1fr 1fr;gap:20px}.rs-gallery{grid-template-columns:1fr 1fr;gap:12px}.rs-book-layout{padding:20px;gap:24px;margin-left:-4px;margin-right:-4px}.rs-summary{padding:20px}.rs-bookbar{display:flex;justify-content:space-between;align-items:center;gap:12px;position:fixed;bottom:0;left:0;right:0;z-index:990;background:#fff;border-top:1px solid #dfd6c8;padding:12px 20px calc(12px + env(safe-area-inset-bottom));font-size:.9375rem;color:#2b211d}.rs-bookbar strong{display:block;font-size:1.0625rem}.rs-bookbar .rs-btn{min-width:120px}.rs-lodges{gap:28px}.rs-day{padding:24px 0}.rs-links{gap:10px 20px}.rs-main h1{font-size:1.9rem}.rs-lead{font-size:1rem}}
@media(prefers-reduced-motion:reduce){.resident-landing *{scroll-behavior:auto!important;transition:none!important}}
</style>
</head>
<body class="resident-landing">
<?= $rsBodyMatch[1] ?? '' ?>
<main class="rs-main" id="safari-details">
    <p class="rs-eyebrow">Special safari for Tanzania residents</p>
    <h1><?= rsEscape($residentSafari['name']) ?></h1>
    <ul class="rs-heading-prices" aria-label="Safari prices per person">
        <?php foreach ($residentSafari['prices'] as $location => $price): ?>
        <li><a href="#inclusions-<?= rsEscape(strtolower(str_replace(' ', '-', $location))) ?>" aria-label="View inclusions for the package from <?= rsEscape($location) ?>">From <?= rsEscape($location) ?>: <strong><?= rsEscape(rsMoney($price)) ?></strong> per person · View inclusions</a></li>
        <?php endforeach; ?>
    </ul>
    <p class="rs-date"><?= rsEscape($rsDates) ?> · 2 Days / 1 Night · Group Safari</p>
    <p class="rs-lead">Two days of wildlife in Tarangire and Ngorongoro. One night in Karatu. Choose where you will join us, see your price and plan your safari with Deep Tanzania Tours.</p>
    <p>Accommodation, safari meals, park fees and photography included. See your departure package below.</p>
    <nav class="rs-links" aria-label="On this page"><a href="#prices">View Prices</a><a href="#itinerary">View Itinerary</a><a href="#accommodation">Where You Stay</a><a href="#booking">Book Your Safari</a></nav>

    <section id="prices" class="rs-section" aria-labelledby="prices-title">
        <h2 id="prices-title">Choose your departure location</h2>
        <p>All three packages include the same two-day safari. The difference is your transport and your stay before the safari.</p>
        <div class="rs-package-grid">
        <?php foreach ($residentSafari['prices'] as $location => $price): ?>
            <article class="rs-package" id="inclusions-<?= rsEscape(strtolower(str_replace(' ', '-', $location))) ?>">
                <h3>From <?= rsEscape($location) ?></h3>
                <p class="rs-price"><?= rsEscape(rsMoney($price)) ?></p><span class="rs-muted">per person</span>
                <ul>
                <?php if ($location === 'Moshi'): ?><li>Return transport between Moshi and Arusha</li><?php endif; ?>
                <?php if ($location === 'Dar es Salaam'): ?>
                    <li>Transport to Arusha on <?= rsEscape($rsArrival->format('j F')) ?></li>
                    <li>One night at Kiteme Comfort Lodge, Arusha, on <?= rsEscape($rsArrival->format('j F')) ?></li>
                    <li>Return transport to Dar es Salaam on the evening of <?= rsEscape($rsEnd->format('j F')) ?></li>
                <?php endif; ?>
                <?php foreach ($rsIncluded as $item): ?><li><?= rsEscape($item) ?><?= $item === $rsIncluded[0] ? ' on ' . rsEscape($rsStart->format('j F')) : '' ?></li><?php endforeach; ?>
                </ul>
                <a class="rs-btn" href="#booking" data-rs-package="<?= rsEscape($location) ?>" aria-label="Select package from <?= rsEscape($location) ?>">Select Package</a>
            </article>
        <?php endforeach; ?>
        </div>
        <p>Travelling from another region in Tanzania? You can also join this safari. Select your location in the booking form.</p>
    </section>

    <section class="rs-section" aria-labelledby="overview-title">
        <h2 id="overview-title">Your safari at a glance</h2>
        <p>Join us for a two-day safari to Tarangire National Park and Ngorongoro Crater. Enjoy wildlife, beautiful landscapes and time with friends and family.</p>
        <dl class="rs-facts">
            <div><dt>Duration</dt><dd>2 Days / 1 Night</dd></div><div><dt>Safari dates</dt><dd><?= rsEscape($rsDates) ?></dd></div>
            <div><dt>Destinations</dt><dd>Tarangire &amp; Ngorongoro</dd></div><div><dt>Departure options</dt><dd>Arusha, Moshi &amp; Dar es Salaam</dd></div>
            <div><dt>Tour type</dt><dd>Group Safari</dd></div><div><dt>Photography</dt><dd>Included</dd></div>
        </dl>
        <div class="rs-note"><p><strong>Joining from Dar es Salaam?</strong> Travel to Arusha on <?= rsEscape($rsArrival->format('j F')) ?>. Your package includes an extra night in Arusha before the safari. Your return journey starts on the evening of <?= rsEscape($rsEnd->format('j F')) ?>.</p></div>
    </section>

    <section id="itinerary" class="rs-section" aria-labelledby="itinerary-title">
        <h2 id="itinerary-title">Your itinerary</h2>
        <p class="rs-muted">All times are approximate and shown in Tanzania local time.</p>
        <article class="rs-day rs-arrival"><p class="rs-day-label"><?= rsEscape($rsArrival->format('j F')) ?> · Dar es Salaam customers only</p><h3>Dar es Salaam to Arusha</h3><p>Leave Dar es Salaam at around <strong>7:00 am</strong> and arrive in Arusha at around <strong>6:00 pm</strong>. Check in at Kiteme Comfort Lodge and relax before your safari begins the following day.</p><p class="rs-muted">Accommodation: Kiteme Comfort Lodge, Arusha.</p></article>
        <article class="rs-day"><div><p class="rs-day-label">Day 1 · <?= rsEscape($rsStart->format('j F')) ?></p><h3>Arusha – Tarangire – Karatu</h3><p>Joining from Moshi? Depart from <strong>NSSF Complex</strong> at around <strong>5:30 am</strong> and travel to Arusha.</p><p>Leave <strong>Arusha Shoppers</strong> at around <strong>8:30 am</strong> and arrive at Tarangire National Park at around <strong>10:30 am</strong>. Begin your game drive and look for elephants, giraffes and zebras among the baobab trees.</p><p>At around <strong>4:00 pm</strong>, leave Tarangire and drive to Karatu for dinner and your overnight stay.</p><p class="rs-muted">Accommodation: Cajanus Inn, Karatu.</p></div><img src="img/tarangire-elephant-safari-group.jpg" alt="Elephants in Tarangire National Park" width="720" height="450" loading="lazy" decoding="async"></article>
        <article class="rs-day"><div><p class="rs-day-label">Day 2 · <?= rsEscape($rsEnd->format('j F')) ?></p><h3>Karatu – Ngorongoro Crater – Arusha</h3><p>Have breakfast at around <strong>6:00 am</strong>, then travel to Ngorongoro. Arrive at around <strong>7:30 am</strong> for your crater game drive. Take in the landscape and look for wildlife on the crater floor.</p><p>At around <strong>4:00 pm</strong>, begin the drive back to Arusha, arriving at around <strong>6:30 pm</strong>.</p><p>Customers returning to Moshi will be dropped off at around <strong>9:00 pm</strong>. The return journey to Dar es Salaam starts at around <strong>10:00 pm</strong>.</p></div><img src="img/ngorongoro-crater-landscape.jpg" alt="View of Ngorongoro Crater" width="720" height="450" loading="lazy" decoding="async"></article>
        <a href="#booking" class="rs-btn">Choose Your Package</a>
    </section>

    <section id="accommodation" class="rs-section" aria-labelledby="accommodation-title">
        <h2 id="accommodation-title">Where you will stay</h2>
        <div class="rs-lodges">
        <?php foreach ($residentSafari['lodges'] as $lodge): $stayDate = $lodge['date'] === 'arrival' ? $rsArrival : $rsStart; ?>
            <article><h3><?= rsEscape($lodge['name']) ?></h3><p class="rs-muted"><?= rsEscape($lodge['location']) ?> · <?= rsEscape($stayDate->format('j F Y')) ?></p><p><?= rsEscape($lodge['note']) ?></p>
                <div class="rs-lodge-gallery">
                <?php foreach ($lodge['photos'] as $index => $photo): ?>
                    <?php if (is_file(__DIR__ . '/' . $photo)): ?><button type="button" class="rs-image-btn" data-rs-image="<?= rsEscape($photo) ?>" data-rs-caption="<?= rsEscape($lodge['name']) ?> · Photo <?= $index + 1 ?>" aria-label="Enlarge <?= rsEscape($lodge['name']) ?> photo <?= $index + 1 ?>"><img src="<?= rsEscape($photo) ?>" alt="<?= rsEscape($lodge['name']) ?>, photo <?= $index + 1 ?>" width="720" height="450" loading="lazy" decoding="async"></button>
                    <?php else: ?><div class="rs-placeholder"><strong><?= rsEscape($lodge['name']) ?></strong><span>Photo <?= $index + 1 ?> coming soon</span><?php if ($index === 0): ?><small>Actual accommodation photos will be added here.</small><?php endif; ?></div><?php endif; ?>
                <?php endforeach; ?>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
    </section>

    <section class="rs-section" aria-labelledby="photos-title">
        <h2 id="photos-title">A look at the safari</h2><p>Photos from our website. Wildlife sightings vary on each trip.</p>
        <div class="rs-gallery"><?php foreach ($residentSafari['gallery'] as [$photo, $caption]): ?>
            <?php if (is_file(__DIR__ . '/' . $photo)): ?><button type="button" class="rs-image-btn" data-rs-image="<?= rsEscape($photo) ?>" data-rs-caption="<?= rsEscape($caption) ?>" aria-label="Enlarge photo: <?= rsEscape($caption) ?>"><img src="<?= rsEscape($photo) ?>" alt="<?= rsEscape($caption) ?>" width="600" height="375" loading="lazy" decoding="async"><span><?= rsEscape($caption) ?></span></button><?php else: ?><div class="rs-placeholder"><strong><?= rsEscape($caption) ?></strong><span>Photo coming soon</span></div><?php endif; ?>
        <?php endforeach; ?></div>
    </section>

    <section id="booking" class="rs-section" aria-labelledby="booking-title">
        <h2 id="booking-title">Book Your Safari</h2>
        <p class="rs-availability">Only <?= (int) $residentSafari['remaining_seats'] ?> seats remaining.</p>
        <p>Select your departure location and number of travelers to see your total safari cost.</p>
        <noscript><div class="rs-note">Please enable JavaScript to calculate your total and prepare your WhatsApp enquiry. You can also call +255 655 147 108.</div></noscript>
        <div class="rs-book-layout">
            <form id="rs-booking-form" novalidate>
                <div class="rs-field"><label for="rs-name">Full Name <span aria-hidden="true">*</span></label><input id="rs-name" name="full_name" autocomplete="name" required maxlength="100" aria-describedby="rs-form-error"></div>
                <div class="rs-field"><label for="rs-location">Departure Location <span aria-hidden="true">*</span></label><select id="rs-location" name="departure" required><option value="">Select your departure location</option><?php foreach ($residentSafari['prices'] as $location => $price): ?><option value="<?= rsEscape($location) ?>"><?= rsEscape($location) ?></option><?php endforeach; ?><option value="Other">Other Location in Tanzania</option></select></div>
                <div id="rs-other-fields" hidden>
                    <div class="rs-field"><label for="rs-region">Your region or city <span aria-hidden="true">*</span></label><input id="rs-region" name="region" autocomplete="address-level1" maxlength="100" disabled></div>
                    <div class="rs-field"><fieldset><legend>Transport to Arusha <span aria-hidden="true">*</span></legend><label class="rs-radio"><input type="radio" name="transport" value="I will arrange my own transport to Arusha" disabled> I will arrange my own transport to Arusha</label><label class="rs-radio"><input type="radio" name="transport" value="I need transport assistance to Arusha" disabled> I need transport assistance to Arusha</label></fieldset></div>
                </div>
                <div class="rs-field"><label for="rs-travelers">Number of Travelers <span aria-hidden="true">*</span></label><input type="number" id="rs-travelers" name="travelers" value="1" min="1" step="1" inputmode="numeric" required aria-describedby="rs-travelers-help"><p class="rs-muted" id="rs-travelers-help">Travelling with children? Ask us to confirm child prices on WhatsApp.</p></div>
            <aside class="rs-summary" aria-labelledby="summary-title"><h3 id="summary-title">Your booking summary</h3><div aria-live="polite" aria-atomic="true"><dl>
                <div><dt>Departure</dt><dd id="rs-summary-location">Choose a location</dd></div><div><dt>Trip starts</dt><dd id="rs-summary-start">Choose a location</dd></div><div><dt>Meeting point</dt><dd id="rs-summary-meeting">Choose a location</dd></div><div><dt>Safari dates</dt><dd><?= rsEscape($rsDates) ?></dd></div><div><dt>Travelers</dt><dd id="rs-summary-travelers">1</dd></div><div><dt>Price per person</dt><dd id="rs-summary-price">Choose a location</dd></div><div class="rs-total"><dt>Total price</dt><dd id="rs-summary-total">Choose a location</dd></div>
                </dl><p id="rs-summary-note">Select a package to see your total.</p></div></aside>
                <div class="rs-check"><input type="checkbox" id="rs-consent" name="consent" required><label for="rs-consent">I have read the safari details, understood the price and would like to book.</label></div>
                <p class="rs-muted" id="rs-custom-consent" hidden>For other locations, the price will be shared after we review your travel needs.</p>
                <p class="rs-error" id="rs-form-error" role="alert" hidden></p>
                <button class="rs-btn rs-submit" type="submit" disabled>Continue to WhatsApp</button>
                <p class="rs-muted" style="margin-top:12px">Your details will be added to a WhatsApp message. Review and send it to us to ask for the next steps. This does not confirm a booking.</p>
            </form>

        </div>
    </section>

    <section class="rs-section rs-faq" aria-labelledby="faq-title"><h2 id="faq-title">Frequently asked questions</h2><?php foreach ($rsFaqs as [$question, $answer]): ?><details><summary><?= rsEscape($question) ?></summary><p><?= rsEscape($answer) ?></p></details><?php endforeach; ?></section>
    <section class="rs-reviews" aria-labelledby="reviews-title"><h2 id="reviews-title">Get to know Deep Tanzania Tours</h2><p>Read guest reviews before you enquire.</p><div class="rs-reviews-links"><a href="https://www.tripadvisor.com.sg/Attraction_Review-g317084-d34166119-Reviews-Deep_Tanzania_Tours-Moshi_Kilimanjaro_Region.html" target="_blank" rel="noopener">Read reviews on Tripadvisor</a><a href="https://share.google/mC1Bc2n8hcHFs0iCq" target="_blank" rel="noopener">Read reviews on Google</a></div></section>
</main>
<?php require __DIR__ . '/plugins/footer.php'; ?>
<div class="rs-bookbar" aria-label="Safari booking"><div>Choose your<strong>departure location</strong></div><a class="rs-btn" href="#booking">Book Now</a></div>
<dialog class="rs-dialog" id="rs-photo-dialog" aria-label="Safari photo viewer"><button type="button" id="rs-close-photo">Close photo</button><img id="rs-full-photo" alt=""><p id="rs-photo-caption"></p></dialog>
<script id="rs-config" type="application/json"><?= json_encode(['prices' => $residentSafari['prices'], 'dates' => $rsDates, 'datesSw' => $rsStart->format('d/m/Y') . '–' . $rsEnd->format('d/m/Y'), 'departures' => $rsDepartures, 'whatsapp' => $residentSafari['whatsapp']], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<script>
(() => {
    'use strict';
    const config = JSON.parse(document.getElementById('rs-config').textContent);
    const form = document.getElementById('rs-booking-form');
    const bookingBar = document.querySelector('.rs-bookbar');
    let bookingSubmitted = false;
    let whatsappRedirectPending = false;
    window.addEventListener('pageshow', () => { whatsappRedirectPending = false; });
    function updateBookingBar() {
        const bounds = document.getElementById('booking').getBoundingClientRect();
        bookingBar.hidden = bookingSubmitted || (bounds.top < window.innerHeight && bounds.bottom > 0);
    }
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(updateBookingBar).observe(document.getElementById('booking'));
    } else {
        window.addEventListener('scroll', updateBookingBar, {passive: true});
    }
    window.addEventListener('resize', updateBookingBar);
    window.addEventListener('pageshow', updateBookingBar);
    updateBookingBar();
    const name = document.getElementById('rs-name');
    const location = document.getElementById('rs-location');
    const travelers = document.getElementById('rs-travelers');
    const region = document.getElementById('rs-region');
    const otherFields = document.getElementById('rs-other-fields');
    const consent = document.getElementById('rs-consent');
    const error = document.getElementById('rs-form-error');
    // Keep the form from submitting personal details in a GET URL when scripts are unavailable.
    form.querySelector('button[type="submit"]').disabled = false;
    const money = value => 'TSh ' + new Intl.NumberFormat('en-TZ').format(value);
    const text = (id, value) => { document.getElementById(id).textContent = value; };
    const count = () => { const n = Number(travelers.value); return travelers.value.trim() !== '' && Number.isSafeInteger(n) && n >= 1 && Number.isSafeInteger(n * Math.max(...Object.values(config.prices))) ? n : null; };
    // Only explicit, non-personal fields enter the shared data layer. No names, cities,
    // form values, WhatsApp messages or destination URLs are sent to analytics here.
    // Preserve the existing Google events; Meta receives only the explicit events below.
    function track(event, packageName = '') {
        const payload = {event, safari_id: 'resident_tarangire_ngorongoro'};
        if (Object.prototype.hasOwnProperty.call(config.prices, packageName)) payload.departure_package = packageName;
        else if (packageName === 'Other') payload.departure_package = 'Other';
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push(payload);
        if (window.dttMetaPixel) window.dttMetaPixel.trackResidentEvent(event, packageName);
    }
    function update() {
        const other = location.value === 'Other';
        otherFields.hidden = !other;
        otherFields.querySelectorAll('input').forEach(input => { input.disabled = !other; input.required = other; });
        document.getElementById('rs-custom-consent').hidden = !other;
        const n = count();
        text('rs-summary-location', other ? 'Other Location in Tanzania' : location.value || 'Choose a location');
        text('rs-summary-start', config.departures[location.value]?.label || (other ? 'To be confirmed' : 'Choose a location'));
        text('rs-summary-meeting', config.departures[location.value]?.meetingPoint || (location.value ? 'To be confirmed' : 'Choose a location'));
        text('rs-summary-travelers', n === null ? 'Enter a whole number of 1 or more' : String(n));
        if (other) {
            text('rs-summary-price', 'Custom quote'); text('rs-summary-total', 'Custom quote');
            text('rs-summary-note', 'Please contact us for a custom price based on your location.');
        } else if (Object.prototype.hasOwnProperty.call(config.prices, location.value)) {
            const price = config.prices[location.value];
            text('rs-summary-price', money(price)); text('rs-summary-total', n === null ? 'Enter travelers' : money(price * n));
            text('rs-summary-note', location.value === 'Dar es Salaam' ? 'Includes your extra night in Arusha before the safari and return transport.' : 'Includes one night in Karatu and the safari services listed above.');
        } else {
            text('rs-summary-price', 'Choose a location'); text('rs-summary-total', 'Choose a location');
            text('rs-summary-note', 'Select a package to see your total.');
        }
    }
    let started = false;
    function start() { if (!started) { started = true; track('resident_booking_form_started'); } }
    form.addEventListener('input', () => { start(); update(); });
    form.addEventListener('change', () => { start(); update(); });
    location.addEventListener('change', () => { if (location.value) track('resident_package_selected', location.value); });
    form.addEventListener('focusin', start, {once:true});
    document.querySelectorAll('[data-rs-package]').forEach(button => button.addEventListener('click', () => {
        location.value = button.dataset.rsPackage; update();
        track('resident_package_selected', location.value);
    }));
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (whatsappRedirectPending) return;
        form.querySelectorAll('[aria-invalid]').forEach(el => el.removeAttribute('aria-invalid'));
        name.setCustomValidity(name.value.trim() ? '' : 'Please enter your full name.');
        region.setCustomValidity(location.value === 'Other' && !region.value.trim() ? 'Please enter your region or city.' : '');
        travelers.setCustomValidity(count() === null ? 'Please enter a whole number of travelers, starting from 1.' : '');
        const invalid = Array.from(form.elements).find(el => el.willValidate && !el.validity.valid);
        if (invalid) {
            const errors = {'rs-name':'Please enter your full name.', 'rs-location':'Please select your departure location.', 'rs-region':'Please enter your region or city.', 'rs-travelers':'Please enter a whole number of travelers, starting from 1.', 'rs-consent':'Please read and accept the booking checkbox.'};
            error.textContent = errors[invalid.id] || 'Please choose whether you will arrange transport or need assistance.';
            error.hidden = false; invalid.setAttribute('aria-invalid', 'true'); invalid.focus(); return;
        }
        error.hidden = true;
        whatsappRedirectPending = true;
        const n = count();
        const other = location.value === 'Other';
        const lines = ['Habari Deep Tanzania Tours,', '', other ? 'Nimesoma maelezo ya safari ya siku 2 ya Tarangire na Ngorongoro. Naomba bei ya safari kulingana na eneo ninalotoka.' : 'Nimesoma maelezo ya safari ya siku 2 ya Tarangire na Ngorongoro na ningependa kufanya booking', 'Jina: ' + name.value.trim(), '', 'Ninapoanzia safari: ' + (other ? region.value.trim() + ' (eneo lingine Tanzania)' : location.value)];
        if (!other) {
            lines.push('', 'Safari inaanza: ' + config.departures[location.value].sw);
            if (config.departures[location.value].meetingPoint) lines.push('', 'Mahali pa kukutana: ' + config.departures[location.value].meetingPoint);
        }
        lines.push('', 'Idadi : ' + n);
        if (other) {
            const transport = form.querySelector('input[name="transport"]:checked').value;
            lines.push('', 'Usafiri: ' + (transport === 'I will arrange my own transport to Arusha' ? 'Nitajipangia usafiri wangu kwenda Arusha.' : 'Nahitaji msaada wa usafiri kwenda Arusha.'), '', 'Tafadhali nitumie bei kulingana na eneo ninalotoka na hatua zinazofuata za kuweka nafasi.');
        } else {
            lines.push('', 'Bei kwa kila mtu: ' + money(config.prices[location.value]), '', 'Jumla : ' + money(config.prices[location.value] * n), '', 'Tafadhali naomba kujua hatua inayofuata ili kushikilia ' + (n === 1 ? 'seat yangu' : 'seats zangu'));
        }
        const url = 'https://wa.me/' + config.whatsapp + '?text=' + encodeURIComponent(lines.join('\n'));
        track('resident_booking_form_completed', location.value);
        track('resident_qualified_whatsapp_click', location.value);
        bookingSubmitted = true;
        updateBookingBar();
        try {
            if (window.dttMetaPixel) await window.dttMetaPixel.waitForPendingEvents();
        } catch (_) {
            // A blocked tracker must not prevent the WhatsApp enquiry.
        }
        window.location.assign(url);
    });
    // Clear custom errors while editing, so corrected inputs can be submitted.
    [name, region, travelers].forEach(input => input.addEventListener('input', () => input.setCustomValidity('')));
    const header = document.querySelector('.Travolo-header');
    const sizeHeader = () => { if (header) document.body.style.setProperty('--rs-header', Math.ceil(header.getBoundingClientRect().height) + 'px'); };
    sizeHeader();
    if (window.ResizeObserver && header) new ResizeObserver(sizeHeader).observe(header);
    window.addEventListener('resize', sizeHeader);
    const dialog = document.getElementById('rs-photo-dialog');
    document.querySelectorAll('[data-rs-image]').forEach(button => button.addEventListener('click', () => {
        const image = document.getElementById('rs-full-photo'); image.src = button.dataset.rsImage; image.alt = button.dataset.rsCaption;
        text('rs-photo-caption', button.dataset.rsCaption);
        if (typeof dialog.showModal === 'function') dialog.showModal();
    }));
    document.getElementById('rs-close-photo').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => { if (event.target === dialog) { const r = dialog.getBoundingClientRect(); if (event.clientX < r.left || event.clientX > r.right || event.clientY < r.top || event.clientY > r.bottom) dialog.close(); } });
    update(); track('resident_landing_page_view');
})();
</script>
</body>
</html>

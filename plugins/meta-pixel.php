<?php
// Included once by google-tag.php for root pages and pages in subdirectories.
// No noscript beacon: it would bypass the JavaScript consent and privacy checks.
?>
<!-- Deep Tanzania Tours: consent-aware Meta Pixel -->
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

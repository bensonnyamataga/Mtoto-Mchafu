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
    let ready = document.readyState !== 'loading';

    function allowed() {
        const dnt = window.navigator.doNotTrack || window.doNotTrack;
        return window.navigator.globalPrivacyControl !== true && dnt !== '1' && dnt !== 'yes'
            && window.dttMarketingConsent !== false
            && !Object.values(consent).includes('denied');
    }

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
            window.fbq('consent', 'grant');
            // Manual events only. Never enable automatic advanced matching or pass user data.
            window.fbq('set', 'autoConfig', false, pixelId);
            let alreadyInitialized = false;
            if (typeof window.fbq.getState === 'function') {
                const state = window.fbq.getState();
                alreadyInitialized = !!(state && state.pixels && state.pixels.some(pixel => String(pixel.id) === pixelId));
            }
            if (window.fbq.queue) {
                alreadyInitialized = alreadyInitialized || window.fbq.queue.some(command => command[0] === 'init' && String(command[1]) === pixelId);
            }
            if (!alreadyInitialized) window.fbq('init', pixelId);
            initialized = true;
            if (!document.querySelector('script[src*="connect.facebook.net"][src*="fbevents.js"]')) {
                const script = document.createElement('script');
                script.async = true;
                script.src = 'https://connect.facebook.net/en_US/fbevents.js';
                document.head.appendChild(script);
            }
            // A pre-existing initialization is owned by its original PageView integration.
            if (alreadyInitialized) sentOnce.add('PageView');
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

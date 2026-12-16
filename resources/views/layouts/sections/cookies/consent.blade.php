{{-- Green Media Africa - consentement cookies V1.0
     Inclure UNE SEULE FOIS dans layouts/guestLayout.blade.php avant </body>.
     IMPORTANT : supprimer les balises Google Analytics / AdSense chargées dans <head>.
     Les autres intégrations tierces (YouTube, Facebook, etc.) doivent être auditées séparément.
--}}
<style>
    .gm-cookie-area, .gm-cookie-area * { box-sizing: border-box; }
    .gm-cookie-area { font-family: Montserrat, Arial, sans-serif; }
    .gm-cookie-banner {
        position: fixed; bottom: 12px; left: 12px; right: 12px; z-index: 2147483000;
        width: min(920px, calc(100% - 24px)); margin: 0 auto;
        padding: 19px 21px; border-radius: 17px; background: #fff;
        color: #14241d; border: 1px solid #dfebdf;
        box-shadow: 0 16px 48px rgba(0, 0, 0, .24);
    }
    .gm-cookie-banner[hidden], .gm-cookie-launcher[hidden] { display: none !important; }
    .gm-cookie-title { display: flex; align-items: center; gap: 8px; font-size: 16px; font-weight: 900; margin: 0 0 7px; color: #0c5c29; text-transform: none; }
    .gm-cookie-title svg { flex: none; width: 20px; height: 20px; }
    .gm-cookie-desc { margin: 0; font-size: 13px; line-height: 1.55; color: #3d5043; }
    .gm-cookie-desc a, .gm-cookie-policy-link { color: #0d672e !important; text-decoration: underline !important; font-weight: 700; }
    .gm-cookie-actions { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 14px; }
    .gm-cookie-btn {
        min-height: 41px; padding: 9px 15px; border-radius: 9px; cursor: pointer;
        border: 1px solid #0d672e; font-size: 12px; font-weight: 800;
        transition: filter .2s ease; font-family: inherit;
    }
    .gm-cookie-btn:hover { filter: brightness(.94); }
    .gm-cookie-btn:focus-visible, .gm-cookie-launcher:focus-visible { outline: 3px solid #ffa000; outline-offset: 3px; }
    .gm-cookie-accept { background: #106e31; color: #fff; }
    .gm-cookie-reject { background: #26352c; color: #fff; border-color: #26352c; }
    .gm-cookie-settings-btn { background: #fff; color: #154c2a; border-color: #b6ccbc; }
    .gm-cookie-launcher {
        position: fixed; left: 12px; bottom: 10px; z-index: 2147482999;
        background: #fff; color: #165c2e; border: 1px solid #c6d8c9;
        padding: 7px 12px; border-radius: 999px; font: 700 11px Montserrat, Arial, sans-serif;
        cursor: pointer; box-shadow: 0 3px 16px rgba(0, 0, 0, .14);
    }
    .gm-cookie-dialog {
        border: 0; border-radius: 18px; padding: 0; width: min(510px, calc(100% - 28px));
        max-height: min(90vh, 750px); overflow-y: auto; color: #14241d;
        box-shadow: 0 22px 68px rgba(0, 0, 0, .28); font-family: Montserrat, Arial, sans-serif;
    }
    .gm-cookie-dialog::backdrop { background: rgba(8, 20, 11, .65); }
    .gm-cookie-modal-head { padding: 22px 24px 11px; border-bottom: 1px solid #ebf1ec; }
    .gm-cookie-modal-head h2 { color: #104c2a; margin: 0 0 5px; font-size: 19px; font-weight: 900; text-transform: none; }
    .gm-cookie-modal-head p { color: #526257; margin: 0 0 13px; font-size: 12px; line-height: 1.5; }
    .gm-cookie-options { padding: 12px 24px 3px; }
    .gm-cookie-option { display: flex; align-items: center; justify-content: space-between; gap: 15px; padding: 15px 0; border-bottom: 1px solid #ebf1ec; }
    .gm-cookie-option strong { font-size: 13px; color: #173f27; display: block; }
    .gm-cookie-option p { color: #526257; margin: 4px 0 0; font-size: 11px; line-height: 1.45; }
    .gm-cookie-option input[type=checkbox] { width: 20px; height: 20px; accent-color: #127319; flex: 0 0 20px; cursor: pointer; }
    .gm-cookie-status { font-size: 11px; font-weight: 800; color: #0e6a2e; white-space: nowrap; }
    .gm-cookie-modal-actions { padding: 16px 24px 23px; display: flex; flex-wrap: wrap; gap: 9px; align-items: center; }
    .gm-cookie-modal-actions .gm-cookie-policy-link { font-size: 12px; }
    @media (max-width: 600px) {
        .gm-cookie-banner { bottom: 7px; left: 7px; right: 7px; width: calc(100% - 14px); border-radius: 13px; padding: 13px; }
        .gm-cookie-title { font-size: 14px; }
        .gm-cookie-desc { font-size: 11.5px; }
        .gm-cookie-actions { gap: 7px; }
        .gm-cookie-actions .gm-cookie-btn { flex: 1 1 135px; padding: 8px; font-size: 11px; }
        .gm-cookie-modal-head, .gm-cookie-options { padding-left: 16px; padding-right: 16px; }
        .gm-cookie-modal-actions { padding-left: 16px; padding-right: 16px; }
    }
    @media (prefers-reduced-motion: reduce) { .gm-cookie-btn { transition: none; } }
</style>
<div class="gm-cookie-area">
    <section id="gm-cookie-banner" class="gm-cookie-banner" aria-label="Choix relatifs aux cookies" hidden>
        <h2 class="gm-cookie-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="8" cy="9" r="1" fill="currentColor"/><circle cx="14.5" cy="8" r="1" fill="currentColor"/><circle cx="15.8" cy="15" r="1" fill="currentColor"/><circle cx="9.5" cy="16" r="1" fill="currentColor"/></svg>
            Respect de votre vie privée
        </h2>
        <p class="gm-cookie-desc">Green Media Africa utilise des cookies nécessaires au site. Avec votre accord, nous utilisons aussi Google Analytics pour les statistiques et Google AdSense pour la publicité. Vous pouvez accepter, refuser ou personnaliser ces usages. <a href="{{ url('/politique-cookies') }}">Politique des cookies</a>.</p>
        <div class="gm-cookie-actions">
            <button class="gm-cookie-btn gm-cookie-reject" type="button" id="gm-cookie-reject">Tout refuser</button>
            <button class="gm-cookie-btn gm-cookie-accept" type="button" id="gm-cookie-accept">Tout accepter</button>
            <button class="gm-cookie-btn gm-cookie-settings-btn" type="button" id="gm-cookie-customize">Personnaliser</button>
        </div>
    </section>
    <button id="gm-cookie-launcher" class="gm-cookie-launcher" type="button" hidden>Gérer les cookies</button>
</div>
<dialog id="gm-cookie-dialog" class="gm-cookie-dialog" aria-labelledby="gm-cookie-dialog-title" aria-describedby="gm-cookie-dialog-description">
    <div class="gm-cookie-modal-head">
        <h2 id="gm-cookie-dialog-title">Personnaliser les cookies</h2>
        <p id="gm-cookie-dialog-description">Les catégories facultatives sont désactivées tant que vous ne les autorisez pas. Vous pourrez changer d'avis à tout moment.</p>
    </div>
    <div class="gm-cookie-options">
        <div class="gm-cookie-option">
            <div><strong>Cookies nécessaires</strong><p>Session, sécurité et mémorisation de votre choix.</p></div>
            <span class="gm-cookie-status">Toujours actifs</span>
        </div>
        <label class="gm-cookie-option" for="gm-cookie-statistics">
            <span><strong>Statistiques</strong><p>Google Analytics : mesure de fréquentation et amélioration du site.</p></span>
            <input id="gm-cookie-statistics" type="checkbox">
        </label>
        <label class="gm-cookie-option" for="gm-cookie-advertising">
            <span><strong>Publicité</strong><p>Google AdSense : diffusion publicitaire et traitements associés.</p></span>
            <input id="gm-cookie-advertising" type="checkbox">
        </label>
    </div>
    <div class="gm-cookie-modal-actions">
        <button type="button" class="gm-cookie-btn gm-cookie-accept" id="gm-cookie-save">Enregistrer mes choix</button>
        <button type="button" class="gm-cookie-btn gm-cookie-settings-btn" id="gm-cookie-close">Retour</button>
        <a class="gm-cookie-policy-link" href="{{ url('/politique-cookies') }}">En savoir plus</a>
    </div>
</dialog>
<script>
(function () {
    'use strict';
    // Ce cookie n'enregistre que les préférences, jamais l'identité du visiteur.
    const NAME = 'gm_cookie_choice_v1';
    const DAYS = 180;
    const ANALYTICS_ID = 'G-KQY6RQ8D7P'; // ID déjà présent dans le layout du site.
    const ADS_CLIENT = 'ca-pub-5336231094781905'; // Identifiant déjà présent dans le layout.
    const banner = document.getElementById('gm-cookie-banner');
    const launcher = document.getElementById('gm-cookie-launcher');
    const dialog = document.getElementById('gm-cookie-dialog');
    const statistics = document.getElementById('gm-cookie-statistics');
    const advertising = document.getElementById('gm-cookie-advertising');
    let analyticsStarted = false;
    let adsStarted = false;
    let temporaryChoice = null; // Secours si le navigateur interdit le stockage des cookies.

    function readChoice() {
        try {
            const prefix = NAME + '=';
            const pair = document.cookie.split(';').map(function (item) { return item.trim(); })
                .find(function (item) { return item.startsWith(prefix); });
            if (!pair) return temporaryChoice;
            const obj = JSON.parse(decodeURIComponent(pair.slice(prefix.length)));
            if (obj.version !== 1 || typeof obj.statistics !== 'boolean' || typeof obj.advertising !== 'boolean') return temporaryChoice;
            return obj;
        } catch (_) { return temporaryChoice; }
    }

    function storeChoice(choice) {
        temporaryChoice = { version: 1, statistics: !!choice.statistics, advertising: !!choice.advertising };
        const value = encodeURIComponent(JSON.stringify({
            version: 1, statistics: !!choice.statistics, advertising: !!choice.advertising,
            savedAt: new Date().toISOString()
        }));
        try {
            document.cookie = NAME + '=' + value + '; Path=/; Max-Age=' + (DAYS * 86400)
                + '; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
        } catch (_) { /* Fonctionnement temporaire sans conservation persistante. */ }
    }

    // Mode consentement Google : refus par défaut. Aucun script Google n'est lancé par ce fichier avant accord.
    window.dataLayer = window.dataLayer || [];
    window.gtag = window.gtag || function () { window.dataLayer.push(arguments); };
    window.gtag('consent', 'default', {
        analytics_storage: 'denied', ad_storage: 'denied',
        ad_user_data: 'denied', ad_personalization: 'denied'
    });

    function scriptOnce(identifier, url, attrs) {
        if (document.getElementById(identifier)) return;
        const script = document.createElement('script');
        script.id = identifier;
        script.src = url;
        script.async = true;
        if (attrs) Object.keys(attrs).forEach(function (key) { script.setAttribute(key, attrs[key]); });
        document.head.appendChild(script);
    }

    function applyChoice(choice) {
        window.gtag('consent', 'update', {
            analytics_storage: choice.statistics ? 'granted' : 'denied',
            ad_storage: choice.advertising ? 'granted' : 'denied',
            ad_user_data: choice.advertising ? 'granted' : 'denied',
            ad_personalization: choice.advertising ? 'granted' : 'denied'
        });
        if (choice.statistics && !analyticsStarted) {
            analyticsStarted = true;
            window.gtag('js', new Date());
            window.gtag('config', ANALYTICS_ID);
            scriptOnce('gm-consent-analytics', 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(ANALYTICS_ID));
        }
        if (choice.advertising && !adsStarted) {
            adsStarted = true;
            scriptOnce('gm-consent-adsense',
                'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' + encodeURIComponent(ADS_CLIENT),
                { crossorigin: 'anonymous' });
        }
    }

    function setPanels(showBanner) {
        banner.hidden = !showBanner;
        launcher.hidden = showBanner;
    }

    function makeChoice(choice) {
        const previous = readChoice();
        storeChoice(choice);
        if (dialog.open) dialog.close();
        setPanels(false);
        // Après retrait d'un accord, recharger permet d'arrêter les scripts déjà chargés.
        if (previous && ((previous.statistics && !choice.statistics) || (previous.advertising && !choice.advertising))) {
            location.reload();
            return;
        }
        applyChoice(choice);
    }

    function openSettings() {
        const previous = readChoice();
        statistics.checked = !!(previous && previous.statistics);
        advertising.checked = !!(previous && previous.advertising);
        if (typeof dialog.showModal === 'function') dialog.showModal();
        else { dialog.setAttribute('open', ''); }
    }
    function closeSettings() {
        if (typeof dialog.close === 'function') dialog.close();
        else dialog.removeAttribute('open');
    }

    document.getElementById('gm-cookie-accept').addEventListener('click', function () {
        makeChoice({ statistics: true, advertising: true });
    });
    document.getElementById('gm-cookie-reject').addEventListener('click', function () {
        makeChoice({ statistics: false, advertising: false });
    });
    document.getElementById('gm-cookie-customize').addEventListener('click', openSettings);
    document.getElementById('gm-cookie-close').addEventListener('click', closeSettings);
    document.getElementById('gm-cookie-save').addEventListener('click', function () {
        makeChoice({ statistics: statistics.checked, advertising: advertising.checked });
    });
    launcher.addEventListener('click', openSettings);
    dialog.addEventListener('click', function (event) { if (event.target === dialog) closeSettings(); });

    const initial = readChoice();
    if (initial) { setPanels(false); applyChoice(initial); }
    else { setPanels(true); }
    // Intégration pour les composants/scripts supplémentaires du site.
    window.GMCookieConsent = {
        read: readChoice,
        openPreferences: openSettings,
        hasStatistics: function () { const c = readChoice(); return !!(c && c.statistics); },
        hasAdvertising: function () { const c = readChoice(); return !!(c && c.advertising); }
    };
})();
</script>

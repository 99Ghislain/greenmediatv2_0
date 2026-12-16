<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <title>Politique des cookies | Green Media Africa</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html { color-scheme: light; }
        body { margin: 0; background: #f4f7f4; color: #26352c; font-family: Arial, sans-serif; line-height: 1.7; }
        .gm-policy-top { padding: 14px 20px; border-bottom: 3px solid #127319; background: #fff; }
        .gm-policy-top-inner { max-width: 900px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .gm-policy-brand { font-weight: 900; color: #127319; text-decoration: none; font-size: 16px; }
        .gm-policy-home { color: #0e692c; font-size: 13px; font-weight: 700; }
        .gm-policy-shell { max-width: 900px; margin: 28px auto; padding: clamp(18px, 4vw, 36px); background: #fff; border: 1px solid #e4eee5; border-radius: 16px; box-shadow: 0 9px 26px rgba(14, 50, 28, .045); }
        .gm-policy-shell h1 { font-size: clamp(22px, 3vw, 32px); color: #127319; text-transform: none; line-height: 1.24; margin: 0 0 14px; }
        .gm-policy-shell h2 { font-size: 19px; color: #127319; margin-top: 25px; line-height: 1.3; }
        .gm-policy-shell p { font-size: 14px; }
        .gm-policy-shell a { color: #0e692c; text-decoration: underline; }
        .gm-policy-shell code { padding: 2px 4px; border-radius: 4px; background: #e8efe9; }
        .gm-policy-foot { max-width: 900px; margin: 20px auto 45px; padding: 0 14px; color: #516659; font-size: 12px; }
        @media (max-width: 600px) { .gm-policy-shell { margin: 14px 9px; border-radius: 12px; } }
    </style>
</head>
<body>
    <header class="gm-policy-top">
        <div class="gm-policy-top-inner">
            <a href="{{ url('/') }}" class="gm-policy-brand">GREEN MEDIA AFRICA</a>
            <a href="{{ url('/') }}" class="gm-policy-home">Retour au site</a>
        </div>
    </header>
    <main class="gm-policy-shell">
        <h1>Politique des cookies — Green Media Africa</h1>
        <p>Cette page présente les cookies et autres traceurs utilisés sur Green Media Africa. Mise à jour : 11 décembre 2026.</p>
        <h2>Pourquoi utilisons-nous des cookies ?</h2>
        <p>Les cookies nécessaires permettent le fonctionnement normal du site, notamment la session et la sécurité. Un cookie de consentement (<code>gm_cookie_choice_v1</code>) conserve vos préférences pendant 180 jours.</p>
        <h2>Statistiques de fréquentation</h2>
        <p>Avec votre accord, nous activons Google Analytics pour comprendre la fréquentation du site et améliorer nos contenus.</p>
        <h2>Publicité</h2>
        <p>Avec votre accord, nous activons le script Google AdSense susceptible d'utiliser des cookies et des technologies similaires pour la publicité. Les publicités directement administrées par Green Media Africa peuvent avoir d'autres modalités.</p>
        <h2>Contenus externes</h2>
        <p>Certains reportages et directs peuvent s'appuyer sur YouTube et certaines fonctionnalités sociales sur Facebook. Ces fournisseurs peuvent traiter des données selon leurs propres politiques. Leur intégration technique doit être contrôlée séparément du présent module.</p>
        <h2>Faire ou modifier vos choix</h2>
        <p>Le bandeau permet d'accepter ou de refuser les catégories facultatives. Le bouton « Gérer les cookies », également disponible sur cette page, permet de modifier vos préférences.</p>
        <h2>Vos droits</h2>
        <p>Pour toute question relative à vos données personnelles, contactez l'éditeur du site à travers ses coordonnées officielles. La réglementation ivoirienne comprend notamment la loi n° 2013-450 du 19 juin 2013 relative à la protection des données à caractère personnel.</p>
        <p><a href="{{ url('/') }}">Retour à l'accueil</a></p>
    </main>
    <p class="gm-policy-foot">Green Media Africa — Informations relatives aux cookies et aux préférences des visiteurs.</p>
    {{-- Cette page est autonome : le layout de la presse attend des variables de contrôleur ($hrbprins, etc.). --}}
    @include('layouts.sections.cookies.consent')
</body>
</html>

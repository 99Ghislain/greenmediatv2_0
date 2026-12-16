
<style>
    /* Conteneur principal */
    .gm-weather-horizontal {
        position: relative;
        display: flex;
        flex-wrap: wrap;
        background-color: #ffffff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        font-family: 'Roboto', sans-serif;
        color: #333;
        width: 100%;
        margin: 20px 0;
        overflow: hidden;
        transition: background 1s ease-in-out;
    }

    /* --- FONDS DYNAMIQUES --- */
    .gm-bg-sunny {
        background-color: #fff9f0;
        background-image: radial-gradient(circle at 85% 15%, rgba(255, 180, 0, 0.25) 0%, transparent 45%), 
                          linear-gradient(120deg, #fdfbfb 0%, #ebedee 100%);
    }
    .gm-bg-cloudy {
        background-color: #f5f7fa;
        background-image: radial-gradient(circle at 20% 80%, rgba(180, 195, 210, 0.3) 0%, transparent 50%), 
                          linear-gradient(to top, #cfd9df 0%, #e2ebf0 100%);
    }
    .gm-bg-rainy {
        background-color: #8fa3b3;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' opacity='0.3'%3E%3Cpath d='M10 0 L5 15' stroke='%23ffffff' stroke-width='1.2' stroke-linecap='round'/%3E%3Cpath d='M25 15 L20 30' stroke='%23ffffff' stroke-width='1.2' stroke-linecap='round'/%3E%3C/svg%3E"), 
                          linear-gradient(to bottom, #6b8c9e 0%, #90a4ae 100%);
    }

    /* Filtre de lisibilité du texte */
    .gm-weather-horizontal::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(255, 255, 255, 0.72);
        z-index: 0;
    }

    /* Sections internes */
    .gm-wh-section {
        position: relative;
        z-index: 1; 
        padding: 15px 20px;
        border-right: 1px solid rgba(0,0,0,0.06);
        display: flex;
        flex-direction: column;
        justify-content: center;
        flex: 1;
        min-width: 220px; 
    }
    .gm-wh-section:last-child {
        border-right: none;
    }

    /* Styles textuels & Météo Actuelle */
    .gm-wh-current { display: flex; flex-direction: row; align-items: center; gap: 15px; flex: 1.2; }
    
    /* AFFICHAGE DE LA VILLE ET DU BOUTON GPS */
    .gm-wh-city-wrap { 
        display: flex; 
        align-items: center; 
        gap: 6px; 
        margin-bottom: 5px; 
        color: #127319; 
    }
    .gm-city-name {
        font-family: 'Montserrat', sans-serif;
        font-size: 15px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    /* LE NOUVEAU BOUTON GPS AVEC TEXTE */
    .gm-btn-gps {
        background: #127319; 
        color: #ffffff;
        border: none;
        border-radius: 20px; 
        padding: 6px 14px;
        font-family: 'Montserrat', sans-serif;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px; 
        cursor: pointer;
        transition: all 0.3s ease;
        margin-left: auto; 
        box-shadow: 0 2px 8px rgba(18, 115, 25, 0.3);
    }
    .gm-btn-gps:hover {
        background: #0e5a13; 
        transform: translateY(-2px); 
        box-shadow: 0 4px 12px rgba(18, 115, 25, 0.4);
    }
    .gm-btn-gps:active {
        transform: translateY(0);
    }

    .gm-wh-temp { font-size: 42px; font-weight: 900; font-family: 'Montserrat', sans-serif; line-height: 1; color: #111; }
    .gm-wh-desc { font-size: 13px; font-weight: 600; color: #444; margin-top: 4px; }
    .gm-wh-feels { font-size: 11px; color: #666; margin-top: 2px; }
    .gm-wh-icon-main { font-size: 45px; }

    .gm-wh-title { font-size: 10px; font-weight: 700; color: #777; text-transform: uppercase; margin-bottom: 12px; letter-spacing: 0.5px;}
    .gm-wh-list { display: flex; gap: 12px; justify-content: space-between; align-items: center; width: 100%; }
    .gm-wh-item { text-align: center; display: flex; flex-direction: column; gap: 6px; }
    .gm-wh-label { font-size: 11px; color: #555; font-weight: 500; text-transform: capitalize; }
    .gm-wh-icon { font-size: 18px; }
    .gm-wh-val { font-size: 12px; font-weight: 700; color: #111; }
    .gm-wh-val span { color: #888; font-weight: 400; font-size: 11px; }

    .gm-wh-details { display: flex; flex-direction: column; gap: 10px; flex: 0.8; background-color: rgba(255,255,255,0.4); }
    .gm-wh-detail-row { display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 500; color: #333; }
    .gm-wh-detail-row i { color: #64b802; font-size: 14px; width: 16px; text-align: center; }
    .gm-wh-detail-val { font-weight: 700; color: #111; margin-left: auto; }

    /* ADAPTATION MOBILE */
    @media (max-width: 768px) {
        .gm-weather-horizontal {
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .gm-weather-horizontal::-webkit-scrollbar {
            display: none;
        }
        .gm-wh-section {
            flex: 0 0 auto !important;
            min-width: 230px !important;
            border-bottom: none !important;
            border-right: 1px solid rgba(0,0,0,0.08) !important;
        }
    }
</style>

<div class="gm-weather-horizontal container" id="gm-weather-box">
    
    <div class="gm-wh-section gm-wh-current">
        <div class="gm-wh-icon-main" id="gwh-icon">⏳</div>
        <div>
            <div class="gm-wh-city-wrap">
                <i class="fa-solid fa-location-dot"></i>
                <span id="gwh-city-name" class="gm-city-name">Recherche...</span>
                <button id="btn-gps" class="gm-btn-gps" title="Obtenir la météo de ma position exacte">
                    <i class="fa-solid fa-crosshairs"></i> <span>Me Localiser</span>
                </button>
            </div>
            <div class="gm-wh-temp" id="gwh-temp">--°</div>
            <div class="gm-wh-desc" id="gwh-desc">Détection en cours...</div>
            <div class="gm-wh-feels" id="gwh-feels">Ressenti : --°</div>
        </div>
    </div>

    <div class="gm-wh-section">
        <div class="gm-wh-title">Prochaines heures</div>
        <div class="gm-wh-list" id="gwh-hourly"></div>
    </div>

    <div class="gm-wh-section">
        <div class="gm-wh-title">Jours à venir</div>
        <div class="gm-wh-list" id="gwh-daily"></div>
    </div>

    <div class="gm-wh-section gm-wh-details">
        <div class="gm-wh-title" style="margin-bottom: 2px;">Détails météo</div>
        <div class="gm-wh-detail-row">
            <i class="fa-solid fa-droplet"></i> Humidité <span class="gm-wh-detail-val" id="gwh-hum">--%</span>
        </div>
        <div class="gm-wh-detail-row">
            <i class="fa-solid fa-wind"></i> Vent <span class="gm-wh-detail-val" id="gwh-wind">-- km/h</span>
        </div>
        <div class="gm-wh-detail-row">
            <i class="fa-solid fa-cloud-showers-heavy"></i> Précipitations <span class="gm-wh-detail-val" id="gwh-precip">-- mm</span>
        </div>
    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        function getWeatherInfo(code) {
            const map = {
                0: { t: 'Ciel dégagé', i: '☀️' }, 1: { t: 'Plutôt dégagé', i: '🌤️' },
                2: { t: 'Partiel. nuageux', i: '⛅' }, 3: { t: 'Nuageux', i: '☁️' },
                45: { t: 'Brouillard', i: '🌫️' }, 48: { t: 'Brouill. givrant', i: '🌫️' },
                51: { t: 'Bruine légère', i: '🌧️' }, 53: { t: 'Bruine modérée', i: '🌧️' }, 55: { t: 'Bruine dense', i: '🌧️' },
                61: { t: 'Pluie faible', i: '🌦️' }, 63: { t: 'Pluie modérée', i: '🌧️' }, 65: { t: 'Pluie forte', i: '🌧️' },
                71: { t: 'Neige légère', i: '🌨️' },
                80: { t: 'Averses', i: '🌦️' }, 81: { t: 'Averses fortes', i: '🌧️' },
                95: { t: 'Orage', i: '⛈️' }
            };
            return map[code] || { t: 'Inconnu', i: '🌡️' };
        }

        // Fonction pour charger la météo depuis Open-Meteo
        function loadWeather(lat, lng, cityName) {
            document.getElementById('gwh-city-name').innerText = cityName;
            
            fetch(`https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lng}&current=temperature_2m,relative_humidity_2m,apparent_temperature,precipitation,weather_code,wind_speed_10m&hourly=temperature_2m,weather_code&daily=weather_code,temperature_2m_max,temperature_2m_min&timezone=auto`)
                .then(res => res.json())
                .then(data => {
                    const current = data.current;
                    const code = current.weather_code;
                    const info = getWeatherInfo(code);
                    
                    const widgetBox = document.getElementById('gm-weather-box');
                    widgetBox.classList.remove('gm-bg-sunny', 'gm-bg-cloudy', 'gm-bg-rainy');

                    if (code === 0 || code === 1) {
                        widgetBox.classList.add('gm-bg-sunny');
                    } else if ((code >= 51 && code <= 65) || (code >= 80 && code <= 95)) {
                        widgetBox.classList.add('gm-bg-rainy');
                    } else {
                        widgetBox.classList.add('gm-bg-cloudy');
                    }

                    document.getElementById('gwh-temp').innerText = Math.round(current.temperature_2m) + '°';
                    document.getElementById('gwh-desc').innerText = info.t;
                    document.getElementById('gwh-feels').innerText = 'Ressenti : ' + Math.round(current.apparent_temperature) + '°';
                    document.getElementById('gwh-icon').innerText = info.i;
                    document.getElementById('gwh-hum').innerText = current.relative_humidity_2m + '%';
                    document.getElementById('gwh-wind').innerText = Math.round(current.wind_speed_10m) + ' km/h';
                    document.getElementById('gwh-precip').innerText = current.precipitation + ' mm';

                    let hourlyHTML = '';
                    for(let i=0; i<5; i++) {
                        const dateObj = new Date(data.hourly.time[i]);
                        let hourLabel = i === 0 ? 'Maint.' : dateObj.getHours() + 'h';
                        let hInfo = getWeatherInfo(data.hourly.weather_code[i]);
                        hourlyHTML += `
                            <div class="gm-wh-item">
                                <div class="gm-wh-label">${hourLabel}</div>
                                <div class="gm-wh-icon">${hInfo.i}</div>
                                <div class="gm-wh-val">${Math.round(data.hourly.temperature_2m[i])}°</div>
                            </div>`;
                    }
                    document.getElementById('gwh-hourly').innerHTML = hourlyHTML;

                    let dailyHTML = '';
                    const days = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];
                    for(let i=1; i<=5; i++) {
                        let dateObj = new Date(data.daily.time[i]);
                        let dInfo = getWeatherInfo(data.daily.weather_code[i]);
                        dailyHTML += `
                            <div class="gm-wh-item">
                                <div class="gm-wh-label">${days[dateObj.getDay()]}</div>
                                <div class="gm-wh-icon">${dInfo.i}</div>
                                <div class="gm-wh-val">${Math.round(data.daily.temperature_2m_max[i])}°<br><span>${Math.round(data.daily.temperature_2m_min[i])}°</span></div>
                            </div>`;
                    }
                    document.getElementById('gwh-daily').innerHTML = dailyHTML;

                })
                .catch(err => {
                    console.log("Erreur Open-Meteo:", err);
                });
        }

        // =========================================================
        // ÉTAPE 1 : Géolocalisation Silencieuse (par IP) au démarrage
        // =========================================================
        let isLoaded = false;
        fetch('http://ip-api.com/json/')
            .then(res => res.json())
            .then(geoData => {
                if (geoData.status === "success") {
                    loadWeather(geoData.lat, geoData.lon, geoData.city);
                    isLoaded = true;
                }
            })
            .catch(() => {
                if(!isLoaded) { loadWeather(5.3364, -4.0267, 'Abidjan'); isLoaded = true; }
            });

        setTimeout(() => {
            if (!isLoaded) { loadWeather(5.3364, -4.0267, 'Abidjan'); isLoaded = true; }
        }, 4000);

        // =========================================================
        // ÉTAPE 2 : Géolocalisation Ultra-Précise (GPS) au Clic 🎯
        // =========================================================
        const btnGps = document.getElementById('btn-gps');
        
        btnGps.addEventListener('click', function() {
            // Effet visuel pendant la recherche
            const originalIcon = btnGps.innerHTML;
            btnGps.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Recherche...</span>';
            document.getElementById('gwh-desc').innerText = "Localisation GPS...";

            // Vérifier si le navigateur supporte le GPS
            if (navigator.geolocation) {
                // Demander la position
                navigator.geolocation.getCurrentPosition(
                    // SUCCÈS
                    function(position) {
                        const exactLat = position.coords.latitude;
                        const exactLng = position.coords.longitude;
                        
                        // L'API Météo ne nous donne pas le nom de la ville, 
                        // donc on utilise une API gratuite pour transformer les coordonnées en nom de ville (Reverse Geocoding)
                        fetch(`https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=${exactLat}&longitude=${exactLng}&localityLanguage=fr`)
                            .then(res => res.json())
                            .then(data => {
                                // On récupère la ville, la commune, ou à défaut "Position Exacte"
                                const exactCity = data.city || data.locality || "Votre Position";
                                loadWeather(exactLat, exactLng, exactCity);
                                btnGps.innerHTML = originalIcon; // Remettre l'icône originale
                            })
                            .catch(() => {
                                loadWeather(exactLat, exactLng, "Position exacte");
                                btnGps.innerHTML = originalIcon;
                            });
                    },
                    // ERREUR (L'utilisateur a refusé ou le GPS est éteint)
                    function(error) {
                        console.warn("Erreur GPS : ", error.message);
                        alert("Impossible d'obtenir votre position exacte. Veuillez autoriser l'accès à la localisation de votre navigateur.");
                        btnGps.innerHTML = originalIcon;
                        document.getElementById('gwh-desc').innerText = "Géolocalisation refusée";
                    },
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                );
            } else {
                alert("Votre navigateur ne supporte pas la géolocalisation.");
                btnGps.innerHTML = originalIcon;
            }
        });

    });
</script>
{{-- EN-TÊTE TÉLÉPHONE GREEN MEDIA AFRICA : VERSION AUTONOME --}}
{{-- Ce bloc est entièrement contenu dans guestnavheader.blade.php. Aucun autre fichier n'est requis. --}}
<style>
/* GREEN MEDIA AFRICA — En-tête premium smartphone v2.
   CSS volontairement isolé : la navigation ordinateur reste intacte. */
.gm-telephone-header { display: none !important; }

@media screen and (max-width: 767px) {
    .gm-weather-horizontal, header.primary { display: none !important; }

    header.gm-telephone-header {
        --gm-forest: #0a6425;
        --gm-green: #127319;
        --gm-ink: #153c24;
        --gm-orange: #f59f00;
        --gm-border: #e3eee6;
        --gm-surface: #f6faf6;
        display: block !important;
        position: relative;
        z-index: 1100;
        width: 100%;
        padding: 0 !important;
        margin: 0 !important;
        background: #fff;
        color: var(--gm-ink);
        font-family: 'Montserrat', 'Poppins', Arial, sans-serif;
        border-bottom: 1px solid var(--gm-border);
        box-shadow: 0 6px 22px rgba(9, 68, 31, .08);
        isolation: isolate;
    }
    .gm-telephone-header *, .gm-telephone-header *::before, .gm-telephone-header *::after {
        box-sizing: border-box;
    }
    .gm-telephone-header button,
    .gm-telephone-header input { font-family: inherit; }
    .gm-telephone-header a:focus-visible,
    .gm-telephone-header button:focus-visible,
    .gm-telephone-header input:focus-visible,
    .gm-tel-categories-track:focus-visible {
        outline: 3px solid var(--gm-orange);
        outline-offset: 2px;
    }

    /* 1. Météo très compacte : Abidjan reste fixe, Bouaké est remplaçable via GPS */
    .gm-tel-weather-strip {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 9px;
        min-height: 59px;
        padding: 7px 11px;
        background: linear-gradient(108deg, #f2f9f1 0%, #edf7f0 62%, #e8f4eb 100%);
        border-top: 3px solid var(--gm-green);
        border-bottom: 1px solid #dceade;
    }
    .gm-tel-weather-places {
        display: flex;
        flex: 1 1 auto;
        align-items: center;
        min-width: 0;
        gap: 2px;
    }
    .gm-tel-weather-place {
        display: flex;
        align-items: center;
        flex: 1 1 50%;
        gap: 7px;
        min-width: 0;
        padding: 2px 5px 2px 0;
    }
    .gm-tel-weather-place + .gm-tel-weather-place {
        border-left: 1px solid #cfe3d3;
        padding-left: 9px;
    }
    .gm-tel-weather-icon {
        flex: 0 0 30px;
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        color: #e39a00;
        background: rgba(248, 185, 40, .13);
        font-size: 15px;
    }
    .gm-tel-weather-icon.gm-sky-cloud,
    .gm-tel-weather-icon.gm-sky-fog { color: #558275; background: #e3eeea; }
    .gm-tel-weather-icon.gm-sky-rain,
    .gm-tel-weather-icon.gm-sky-snow { color: #4483a3; background: #deedf4; }
    .gm-tel-weather-icon.gm-sky-storm { color: #7c71b3; background: #eae6f4; }
    .gm-tel-weather-icon.gm-sky-loading { color: #6c9775; background: #e2eee5; }
    .gm-tel-weather-data {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }
    .gm-tel-weather-label {
        display: block;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #4b7659;
        font-weight: 800;
        font-size: 10px;
        line-height: 1.2;
        letter-spacing: .015em;
    }
    .gm-tel-weather-temp {
        display: block;
        white-space: nowrap;
        font-size: 18px;
        line-height: 1.1;
        font-weight: 900;
        color: #104b25;
        font-variant-numeric: tabular-nums;
        letter-spacing: -.035em;
    }
    .gm-tel-weather-locate {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        gap: 5px;
        min-height: 37px;
        max-width: 111px;
        white-space: nowrap;
        padding: 7px 10px;
        border-radius: 11px;
        border: 1px solid #0f7229;
        background: linear-gradient(145deg, #178638, #096824);
        box-shadow: 0 3px 9px rgba(16, 110, 43, .17);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.2;
        cursor: pointer;
        transition: transform .18s ease, box-shadow .18s ease;
        text-align: center;
    }
    .gm-tel-weather-locate i { font-size: 13px; }
    .gm-tel-weather-locate:active { transform: translateY(1px); }
    .gm-tel-weather-locate:disabled { opacity: .65; cursor: progress; }
    .gm-tel-weather-status {
        margin: 0;
        padding: 7px 13px;
        font-size: 11px;
        color: #76552b;
        background: #fff9eb;
        border-bottom: 1px solid #f4e7c7;
        line-height: 1.4;
    }
    .gm-tel-weather-status[hidden] { display: none !important; }

    /* 2. Signature de marque et actions */
    .gm-tel-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        min-height: 66px;
        padding: 10px 14px;
        background: #fff;
    }
    .gm-tel-logo {
        position: relative;
        display: flex;
        align-items: center;
        flex: 1 1 auto;
        min-width: 0;
        padding-left: 10px;
        text-decoration: none !important;
    }
    .gm-tel-logo::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 3px;
        height: 36px;
        background: linear-gradient(180deg, #f9bc3a, #ea9400);
        border-radius: 6px;
    }
    .gm-tel-logo img {
        display: block;
        width: auto;
        max-width: 100%;
        height: 40px;
        max-height: 40px;
        object-fit: contain;
        object-position: left center;
    }
    .gm-tel-actions {
        display: flex;
        align-items: center;
        flex: 0 0 auto;
        gap: 8px;
    }
    .gm-tel-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        padding: 0;
        border-radius: 13px;
        line-height: 1;
        font-size: 19px;
        cursor: pointer;
        transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
    }
    .gm-tel-btn:active { transform: translateY(1px); }
    .gm-tel-search-btn {
        background: #f0f8f2;
        color: #0c6f2b;
        border: 1px solid #d3e8d8;
    }
    .gm-tel-search-btn[aria-expanded="true"],
    .gm-tel-search-btn:hover { background: #e0f1e5; }
    /* Accès administration : icône visible exclusivement sur téléphone. */
    .gm-tel-admin-btn {
        flex: 0 0 auto;
        background: #fff7e8;
        color: #926015 !important;
        border: 1px solid #f3dfb6;
        text-decoration: none !important;
    }
    .gm-tel-admin-btn:hover {
        background: #ffedc8;
        color: #754a0b !important;
        box-shadow: 0 3px 10px rgba(146, 96, 21, .12);
    }
    .gm-tel-menu-btn {
        position: relative;
        background: linear-gradient(140deg, #178538, #086626);
        color: #fff;
        border: 1px solid #126d2e;
        box-shadow: 0 5px 11px rgba(12, 112, 43, .18);
    }
    .gm-tel-menu-btn::after {
        content: '';
        position: absolute;
        width: 6px;
        height: 6px;
        top: 7px;
        right: 7px;
        border-radius: 50%;
        background: #ffc14a;
    }
    .gm-tel-menu-btn[aria-expanded="true"] { background: #075321; }

    /* 3. Navigation éditoriale : visible immédiatement et balayable */
    .gm-tel-categories {
        position: relative;
        width: 100%;
        overflow: hidden;
        border-top: 1px solid #f0f4f0;
        border-bottom: 1px solid #dcebdd;
        background: linear-gradient(180deg, #fff 0%, #f9fcfa 100%);
    }
    .gm-tel-categories::after {
        content: '';
        position: absolute;
        pointer-events: none;
        top: 0;
        right: 0;
        bottom: 0;
        width: 25px;
        background: linear-gradient(90deg, rgba(255,255,255,0), #fbfdfb);
    }
    .gm-tel-categories-track {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        margin: 0;
        padding: 8px 14px 9px;
        overflow-x: auto;
        overflow-y: hidden;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        scroll-snap-type: x proximity;
    }
    .gm-tel-categories-track::-webkit-scrollbar { display: none; }
    .gm-tel-category {
        display: inline-flex;
        align-items: center;
        flex: 0 0 auto;
        gap: 7px;
        min-height: 36px;
        padding: 9px 12px;
        border: 1px solid #e0ece3;
        border-radius: 12px;
        background: #fff;
        color: #285c39 !important;
        box-shadow: 0 2px 5px rgba(12, 61, 26, .025);
        font-weight: 800;
        font-size: 11.5px;
        line-height: 1.15;
        text-decoration: none !important;
        white-space: nowrap;
        scroll-snap-align: start;
        transition: background .18s ease, border-color .18s ease, transform .18s ease;
    }
    .gm-tel-category i {
        flex: 0 0 auto;
        color: #168139;
        font-size: 13px;
    }
    .gm-tel-category:hover { background: #edf8f0; border-color: #b8d8c0; }
    .gm-tel-category.is-current,
    .gm-tel-category.is-current:hover {
        color: #fff !important;
        border-color: #0d6628;
        background: linear-gradient(120deg, #157d32, #0c6128);
        box-shadow: inset 0 -3px 0 #f6aa1f, 0 3px 8px rgba(18, 115, 25, .13);
    }
    .gm-tel-category.is-current i { color: #fff; }

    /* 4. Flash Info — design validé : rouge, noir et blanc.
       Uniquement sur téléphone ; aucun style desktop modifié. */
    .gm-tel-flash-banner {
        display: flex;
        align-items: stretch;
        width: calc(100% - 24px);
        min-width: 0;
        /* Empêche le CSS global de donner du padding au <section>. */
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        padding: 0 !important;
        margin: 6px 12px 8px;
        overflow: hidden;
        background: #090909;
        border: 1px solid #e4e5e8;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, .16);
    }
    .gm-tel-flash-tag {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        gap: 5px;
        min-width: 104px;
        height: 100%;
        padding: 0 10px 0 8px;
        margin-right: 10px;
        color: #fff;
        background: linear-gradient(110deg, #f10a16 0%, #ca0011 100%);
        font-size: 10px;
        line-height: 1.15;
        font-weight: 900;
        letter-spacing: .02em;
        white-space: nowrap;
        text-shadow: 0 1px 1px rgba(0,0,0,.08);
    }
    /* Coupe biseautée rouge / filet blanc, comme sur la référence. */
    .gm-tel-flash-tag::after {
        content: '';
        position: absolute;
        top: 0;
        right: -7px;
        width: 15px;
        height: 100%;
        background: #ca0011;
        transform: skewX(-20deg);
        border-right: 3px solid #fff;
        pointer-events: none;
    }
    .gm-tel-flash-tag i {
        flex: 0 0 auto;
        color: #fff;
        font-size: 15px;
    }
    .gm-tel-flash-tag > span {
        position: relative;
        z-index: 1;
    }
    .gm-tel-flash-viewport {
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        align-items: center;
        height: 100%;
        min-height: 0;
        padding: 0 !important;
        overflow: hidden;
        background: #090909;
    }
    .gm-tel-flash-track {
        display: flex;
        align-items: center;
        flex: 0 0 auto;
        width: max-content;
        min-width: max-content;
        height: 100%;
        animation: gm-tel-flash-move 42s linear infinite;
        will-change: transform;
    }
    .gm-tel-flash-group {
        display: inline-flex;
        align-items: center;
        flex: 0 0 auto;
        gap: 23px;
        padding: 0 23px 0 10px;
        min-width: max-content;
        height: 100%;
    }
    .gm-tel-flash-item {
        display: inline-flex;
        align-items: center;
        flex: 0 0 auto;
        gap: 10px;
        height: 100%;
        padding: 0 !important;
        color: #fff;
        font-size: 10px;
        line-height: 1.2;
        font-family: 'Arial Black', Arial, sans-serif !important;
    font-weight: 900 !important;
        white-space: nowrap;
    }
    .gm-tel-flash-item::before {
        content: '';
        display: block;
        width: 7px;
        height: 7px;
        flex: 0 0 7px;
        border-radius: 50%;
        background: #ff1223;
    }
    .gm-tel-flash-empty {
        display: flex;
        align-items: center;
        flex: 1 1 auto;
        min-width: 0;
        height: 100%;
        padding: 0 13px 0 17px !important;
        margin: 0;
        color: #fff;
        font-size: 11px;
        line-height: 1.35;
        font-weight: 600;
    }
    .gm-tel-flash-pause {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 36px;
        width: 36px;
        height: 32px;
        min-height: 0;
        max-height: 32px;
        margin: 2px 2px 2px 0;
        padding: 0 !important;
        border: 1px solid #e2e6eb;
        border-radius: 8px;
        background: #fff;
        color: #db0719;
        font-size: 12px;
        box-shadow: 0 1px 4px rgba(0,0,0,.08);
        cursor: pointer;
    }
    .gm-tel-flash-pause:hover { background: #fff5f5; }
    .gm-tel-flash-pause:focus-visible {
        outline: 3px solid #e22a32;
        outline-offset: -3px;
    }
    .gm-tel-flash-banner.is-paused .gm-tel-flash-track {
        animation-play-state: paused;
    }
    @media (hover: hover) {
        .gm-tel-flash-viewport:hover .gm-tel-flash-track {
            animation-play-state: paused;
        }
    }
    @keyframes gm-tel-flash-move {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); }
    }

    /* 5. Recherche et volet complet, mêmes icônes et mêmes couleurs */
    .gm-tel-search-row {
        position: relative;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 2px 14px 12px;
        background: #fff;
    }
    .gm-tel-search-row[hidden] { display: none !important; }
    .gm-tel-search-prefix {
        position: absolute;
        left: 28px;
        color: #278342;
        font-size: 14px;
        pointer-events: none;
    }
    .gm-tel-search-row input {
        flex: 1 1 auto;
        min-width: 0;
        width: 100%;
        min-height: 44px;
        padding: 10px 13px 10px 37px;
        border: 1px solid #cfe3d5;
        border-radius: 12px;
        background: #f7fbf8;
        color: #163d25;
        font-size: 13px;
    }
    .gm-tel-panel {
        position: absolute;
        z-index: 1101;
        top: 100%;
        right: 0;
        left: 0;
        width: 100%;
        max-height: calc(100vh - 84px);
        max-height: calc(100dvh - 84px);
        padding: 11px 12px 16px;
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
        background: #fff;
        border-top: 1px solid #dfeae2;
        border-radius: 0 0 18px 18px;
        box-shadow: 0 17px 31px rgba(7, 57, 23, .20);
    }
    .gm-tel-panel[hidden] { display: none !important; }
    .gm-tel-list {
        display: flex;
        flex-direction: column;
        gap: 3px;
        padding: 0;
        margin: 0;
        list-style: none;
    }
    .gm-tel-list > li { list-style: none; padding: 0; margin: 0; }
    .gm-tel-list > li[hidden] { display: none !important; }
    .gm-tel-link {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 54px;
        width: 100%;
        padding: 9px 11px;
        color: #193b25 !important;
        background: #fff;
        border: 1px solid transparent;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 800;
        line-height: 1.3;
        text-decoration: none !important;
    }
    .gm-tel-link:hover { background: #f2f9f4; border-color: #e0ede3; }
    .gm-tel-link.is-current {
        background: linear-gradient(112deg, #0e702e, #0a5824);
        border-color: #0e692b;
        color: #fff !important;
        box-shadow: inset 0 -3px 0 var(--gm-orange);
    }
    .gm-tel-link.is-current:hover { color: #fff !important; }
    .gm-tel-link-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        border-radius: 10px;
        color: #167e37;
        background: #edf7f0;
        font-size: 15px;
    }
    .gm-tel-link.is-current .gm-tel-link-icon {
        color: #fff;
        background: rgba(255,255,255,.15);
    }
    .gm-tel-link-text { flex: 1 1 auto; min-width: 0; }
    .gm-tel-chevron { color: #66a478; font-size: 11px; }
    .gm-tel-link.is-current .gm-tel-chevron { color: #fff; }
    .gm-tel-section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 12px 10px 8px;
        padding: 0;
        font-size: 11px;
        line-height: 1.2;
        color: #305d3e;
        font-weight: 900;
        letter-spacing: .08em;
        text-transform: uppercase;
    }
    .gm-tel-section-title::before {
        content: '';
        display: block;
        width: 4px;
        height: 14px;
        border-radius: 5px;
        background: #f59f00;
    }
    .gm-tel-divider { height: 1px; margin: 11px 7px; background: #e6eee8; }
    .gm-tel-no-match { padding: 14px; margin: 0; font-size: 12px; color: #607768; }
    .gm-tel-no-match[hidden] { display: none !important; }
}
@media screen and (max-width: 359px) {
    .gm-tel-weather-strip { gap: 5px; padding: 7px 8px; }
    .gm-tel-weather-place { gap: 4px; padding-right: 3px; }
    .gm-tel-weather-place + .gm-tel-weather-place { padding-left: 5px; }
    .gm-tel-weather-icon { width: 25px; height: 25px; flex-basis: 25px; font-size: 13px; }
    .gm-tel-weather-temp { font-size: 16px; }
    .gm-tel-weather-label { font-size: 9px; }
    .gm-tel-weather-locate { padding: 6px 7px; font-size: 9px; max-width: 91px; }
    .gm-tel-bar { padding: 9px 11px; }
    .gm-tel-logo img { height: 39px; max-height: 39px; }
    .gm-tel-actions { gap: 6px; }
    .gm-tel-btn { width: 40px; height: 40px; }
    .gm-tel-category { padding: 8px 10px; font-size: 11px; }
    .gm-tel-flash-banner { width: calc(100% - 16px); margin: 6px 8px 8px; }
    .gm-tel-flash-tag { min-width: 95px; padding: 0 8px 0 6px; gap: 4px; font-size: 9px; }
    .gm-tel-flash-tag i { font-size: 14px; }
    .gm-tel-flash-pause { flex-basis: 34px; width: 34px; }
    .gm-tel-flash-item { font-size: 10px; }
}
@media screen and (max-width: 767px) and (prefers-reduced-motion: reduce) {
    .gm-tel-flash-viewport { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .gm-tel-flash-track { animation: none !important; transform: none !important; }
    .gm-tel-flash-group[aria-hidden="true"] { display: none; }
    .gm-tel-flash-pause { display: none; }
}
@media (prefers-reduced-motion: reduce) {
    .gm-telephone-header .gm-tel-btn,
    .gm-telephone-header .gm-tel-category,
    .gm-telephone-header .gm-tel-weather-locate { transition: none; }
}
</style>

@php
    // Reprendre les rubriques réelles du site : aucun lien fictif.
    $gmPhoneOrder = [
        ['keyword' => 'agricultur', 'icon' => 'fa-seedling'],
        ['keyword' => 'environnement', 'icon' => 'fa-leaf'],
        ['keyword' => 'ressources', 'icon' => 'fa-fish'],
        ['keyword' => 'hydraulique', 'icon' => 'fa-droplet'],
        ['keyword' => 'energie', 'icon' => 'fa-bolt'],
        ['keyword' => 'securite-alimentaire', 'icon' => 'fa-wheat-awn'],
        ['keyword' => 'eaux-et-forets', 'icon' => 'fa-tree'],
    ];
    $gmPhoneRubriques = collect($hrbprins ?? [])
        ->filter(fn ($rub) => filled(data_get($rub, 'slug_prinrub')) && filled(data_get($rub, 'desig_prinrub')))
        ->map(function ($rub) use ($gmPhoneOrder) {
            $search = \Illuminate\Support\Str::slug(data_get($rub, 'desig_prinrub'));
            $sort = 100;
            $icon = 'fa-newspaper';
            foreach ($gmPhoneOrder as $index => $entry) {
                if (str_contains($search, $entry['keyword'])) {
                    $sort = $index;
                    $icon = $entry['icon'];
                    break;
                }
            }
            return [
                'label' => (string) data_get($rub, 'desig_prinrub'),
                'slug' => (string) data_get($rub, 'slug_prinrub'),
                'icon' => $icon,
                'sort' => $sort,
            ];
        })
        ->unique('slug')
        ->sortBy([['sort', 'asc'], ['label', 'asc']])
        ->values();
    // Le bandeau horizontal privilégie les sept rubriques classées plus haut.
    // Aucun intitulé ni URL inventé : seuls les enregistrements réels sont utilisés.
    $gmPhoneMainRubriques = $gmPhoneRubriques->take(7)->values();

    // Flashs : la table actuelle "flashs" utilise fhstatutid_flash = 2 pour les publications.
    // Le composant reste autonome : aucune modification de route ni de contrôleur.
    $gmPhoneFlashRows = collect($fhs ?? []);
    if ($gmPhoneFlashRows->isEmpty()) {
        try {
            $gmPhoneFlashRows = \Illuminate\Support\Facades\DB::table('flashs')
                ->where('fhstatutid_flash', 2)
                ->whereNotNull('desig_flash')
                ->where('desig_flash', '!=', '')
                ->orderByDesc('id_flash')
                ->limit(8)
                ->get();
        } catch (\Throwable $exception) {
            // Un problème ponctuel de base ne doit jamais masquer l'en-tête du site.
            $gmPhoneFlashRows = collect();
        }
    }
    $gmPhoneFlashMessages = $gmPhoneFlashRows
        ->filter(fn ($flash) => (int) data_get($flash, 'fhstatutid_flash', 2) === 2)
        ->map(fn ($flash) => trim(strip_tags((string) data_get($flash, 'desig_flash', ''))))
        ->filter(fn ($message) => $message !== '')
        ->take(8)
        ->values();
@endphp

<header class="gm-telephone-header" id="gm-telephone-header" aria-label="Navigation téléphonique Green Media Africa">
    {{-- Météo mobile : Abidjan est une ville fixe ; Bouaké devient la ville GPS après clic. --}}
    <section class="gm-tel-weather-strip" aria-label="Températures actuelles">
        <div class="gm-tel-weather-places">
            <div class="gm-tel-weather-place">
                <span class="gm-tel-weather-icon gm-sky-loading" id="gm-tel-abidjan-icon" aria-hidden="true">
                    <i class="fa-solid fa-temperature-half"></i>
                </span>
                <div class="gm-tel-weather-data">
                    <span class="gm-tel-weather-label">Abidjan</span>
                    <strong class="gm-tel-weather-temp" id="gm-tel-abidjan-temp" aria-label="Température actuelle à Abidjan">--°C</strong>
                </div>
            </div>
            <div class="gm-tel-weather-place">
                <span class="gm-tel-weather-icon gm-sky-loading" id="gm-tel-local-icon" aria-hidden="true">
                    <i class="fa-solid fa-temperature-half"></i>
                </span>
                <div class="gm-tel-weather-data">
                    <span class="gm-tel-weather-label" id="gm-tel-local-city">Bouaké</span>
                    <strong class="gm-tel-weather-temp" id="gm-tel-local-temp" aria-label="Température actuelle à Bouaké">--°C</strong>
                </div>
            </div>
        </div>
        <button type="button" class="gm-tel-weather-locate" id="gm-tel-weather-locate"
                title="Afficher la température de ma position"
                aria-label="Me localiser pour afficher la température de ma ville">
            <i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i>
            <span id="gm-tel-locate-label">Me localiser</span>
        </button>
    </section>
    <p class="gm-tel-weather-status" id="gm-tel-weather-status" role="status" hidden></p>
    <div class="gm-tel-bar">
        <a class="gm-tel-logo" href="{{ url('/') }}" aria-label="Green Media Africa, Accueil TV">
            <img src="{{ url('hphx/img/logo 3_0.PNG') }}" alt="Green Media Africa">
        </a>
        <div class="gm-tel-actions">
            <button type="button" class="gm-tel-btn gm-tel-search-btn" id="gm-tel-search-toggle"
                    aria-label="Rechercher une rubrique" aria-controls="gm-tel-search-row" aria-expanded="false">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            </button>
            <a class="gm-tel-btn gm-tel-admin-btn"
               href="{{ url('/2phx-login-greenmedia-2025') }}"
               target="_blank" rel="noopener noreferrer"
               aria-label="Accéder à l'administration Green Media"
               title="Administration">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
            </a>
            <button type="button" class="gm-tel-btn gm-tel-menu-btn" id="gm-tel-menu-toggle"
                    aria-label="Ouvrir le menu complet" aria-controls="gm-tel-panel" aria-expanded="false">
                <i class="fa-solid fa-bars" id="gm-tel-menu-icon" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    {{-- Navigation principale visible sans ouvrir le menu. Les routes du projet sont inversées :
         / (TV) et /green-media-africa-tv (Articles). --}}
    <nav class="gm-tel-categories" aria-label="Navigation et rubriques principales, défilement horizontal">
        <div class="gm-tel-categories-track" id="gm-tel-categories-track" tabindex="0">
            <a class="gm-tel-category {{ (request()->is('/') || request()->is('home')) ? 'is-current' : '' }}"
               href="{{ url('/') }}"
               @if(request()->is('/') || request()->is('home')) aria-current="page" @endif><i class="fa-solid fa-tv" aria-hidden="true"></i><span>Accueil TV</span></a>
            <a class="gm-tel-category {{ request()->is('green-media-africa-tv') ? 'is-current' : '' }}"
               href="{{ route('visitors.allvideos') }}"
               @if(request()->is('green-media-africa-tv')) aria-current="page" @endif><i class="fa-solid fa-feather-pointed" aria-hidden="true"></i><span>Articles</span></a>
            @foreach($gmPhoneMainRubriques as $gmRubrique)
                @php $gmActiveCategory = request()->route('rub') === $gmRubrique['slug']; @endphp
                <a class="gm-tel-category {{ $gmActiveCategory ? 'is-current' : '' }}"
                   href="{{ route('visitors.allactus', ['rub' => $gmRubrique['slug']]) }}"
                   @if($gmActiveCategory) aria-current="page" @endif><i class="fa-solid {{ $gmRubrique['icon'] }}" aria-hidden="true"></i><span>{{ $gmRubrique['label'] }}</span></a>
            @endforeach
        </div>
    </nav>
    {{-- Flash Info publié : s'affiche directement après les rubriques sur téléphone. --}}
    <section class="gm-tel-flash-banner" id="gm-tel-flash-banner" aria-label="Flash Info Green Media">
        <span class="gm-tel-flash-tag"><i class="fa-solid fa-bolt" aria-hidden="true"></i><span>FLASH INFO</span></span>
        @if($gmPhoneFlashMessages->isNotEmpty())
            <div class="gm-tel-flash-viewport" aria-label="Derniers flashs publiés">
                <div class="gm-tel-flash-track">
                    <div class="gm-tel-flash-group">
                        @foreach($gmPhoneFlashMessages as $gmPhoneFlashMessage)
                            <span class="gm-tel-flash-item">{{ $gmPhoneFlashMessage }}</span>
                        @endforeach
                    </div>
                    {{-- Copie purement visuelle pour un défilement continu. --}}
                    <div class="gm-tel-flash-group" aria-hidden="true">
                        @foreach($gmPhoneFlashMessages as $gmPhoneFlashMessage)
                            <span class="gm-tel-flash-item">{{ $gmPhoneFlashMessage }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            <button type="button" class="gm-tel-flash-pause" id="gm-tel-flash-pause"
                    aria-label="Mettre en pause le Flash Info" aria-pressed="false"
                    title="Mettre en pause le défilement">
                <i class="fa-solid fa-pause" aria-hidden="true"></i>
            </button>
        @else
            <p class="gm-tel-flash-empty">Aucun flash publié pour le moment.</p>
        @endif
    </section>
    <div class="gm-tel-search-row" id="gm-tel-search-row" hidden>
        <label for="gm-tel-search-input" class="sr-only">Rechercher une rubrique</label>
        <i class="fa-solid fa-magnifying-glass gm-tel-search-prefix" aria-hidden="true"></i>
        <input id="gm-tel-search-input" type="search" autocomplete="off" placeholder="Rechercher une rubrique…">
    </div>
    <nav class="gm-tel-panel" id="gm-tel-panel" aria-label="Rubriques de Green Media Africa" hidden>
        <ul class="gm-tel-list" id="gm-tel-main-list">
            <li>
                <a class="gm-tel-link {{ (request()->is('/') || request()->is('home')) ? 'is-current' : '' }}"
                   href="{{ url('/') }}"
                   @if(request()->is('/') || request()->is('home')) aria-current="page" @endif>
                    <span class="gm-tel-link-icon"><i class="fa-solid fa-tv" aria-hidden="true"></i></span>
                    <span class="gm-tel-link-text">Accueil TV</span>
                    <i class="fa-solid fa-chevron-right gm-tel-chevron" aria-hidden="true"></i>
                </a>
            </li>
            <li>
                <a class="gm-tel-link {{ request()->is('green-media-africa-tv') ? 'is-current' : '' }}"
                   href="{{ route('visitors.allvideos') }}"
                   @if(request()->is('green-media-africa-tv')) aria-current="page" @endif>
                    <span class="gm-tel-link-icon"><img src="{{ url('hphx/img/plume_2.png') }}" alt="" style="width:26px;height:26px;object-fit:contain;"></span>
                    <span class="gm-tel-link-text">Articles</span>
                    <i class="fa-solid fa-chevron-right gm-tel-chevron" aria-hidden="true"></i>
                </a>
            </li>
        </ul>
        <div class="gm-tel-divider" role="separator"></div>
        <p class="gm-tel-section-title">Les rubriques</p>
        <ul class="gm-tel-list" id="gm-tel-rubriques-list">
            @foreach($gmPhoneRubriques as $gmRubrique)
                @php $gmCurrentRubrique = request()->route('rub') === $gmRubrique['slug']; @endphp
                <li data-gm-telephone-rubrique="{{ $gmRubrique['label'] }}">
                    <a class="gm-tel-link {{ $gmCurrentRubrique ? 'is-current' : '' }}"
                       href="{{ route('visitors.allactus', ['rub' => $gmRubrique['slug']]) }}"
                       @if($gmCurrentRubrique) aria-current="page" @endif>
                        <span class="gm-tel-link-icon"><i class="fa-solid {{ $gmRubrique['icon'] }}" aria-hidden="true"></i></span>
                        <span class="gm-tel-link-text">{{ $gmRubrique['label'] }}</span>
                        <i class="fa-solid fa-chevron-right gm-tel-chevron" aria-hidden="true"></i>
                    </a>
                </li>
            @endforeach
        </ul>
        <p class="gm-tel-no-match" id="gm-tel-no-match" hidden>Aucune rubrique correspondante.</p>
        <div class="gm-tel-divider" role="separator"></div>
        <ul class="gm-tel-list">
            <li>
                <a class="gm-tel-link"
                   href="{{ url('/2phx-login-greenmedia-2025') }}"
                   target="_blank" rel="noopener noreferrer"
                   aria-label="Accéder à l'administration Green Media">
                    <span class="gm-tel-link-icon"><i class="fa-solid fa-lock" aria-hidden="true"></i></span>
                    <span class="gm-tel-link-text">Administration</span>
                    <i class="fa-solid fa-chevron-right gm-tel-chevron" aria-hidden="true"></i>
                </a>
            </li>
        </ul>
    </nav>
</header>
<script>
(function () {
    function initGmFlashPause() {
        const root = document.getElementById('gm-tel-flash-banner');
        const button = document.getElementById('gm-tel-flash-pause');
        if (!root || !button) return;
        button.addEventListener('click', function () {
            const paused = root.classList.toggle('is-paused');
            button.setAttribute('aria-pressed', paused ? 'true' : 'false');
            button.setAttribute('aria-label', paused ? 'Reprendre le Flash Info' : 'Mettre en pause le Flash Info');
            button.title = paused ? 'Reprendre le défilement' : 'Mettre en pause le défilement';
            const icon = button.querySelector('i');
            if (icon) icon.className = paused ? 'fa-solid fa-play' : 'fa-solid fa-pause';
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGmFlashPause);
    } else {
        initGmFlashPause();
    }
})();
</script>
<script>
(function () {
    function initGMPhoneHeader() {
        const header = document.getElementById('gm-telephone-header');
        if (!header) return;

        const menuBtn = document.getElementById('gm-tel-menu-toggle');
        const icon = document.getElementById('gm-tel-menu-icon');
        const panel = document.getElementById('gm-tel-panel');
        const searchBtn = document.getElementById('gm-tel-search-toggle');
        const searchRow = document.getElementById('gm-tel-search-row');
        const searchInput = document.getElementById('gm-tel-search-input');
        const rubriqueItems = Array.from(document.querySelectorAll('#gm-tel-rubriques-list > li'));
        const emptyMessage = document.getElementById('gm-tel-no-match');
        const categoriesTrack = document.getElementById('gm-tel-categories-track');
        if (categoriesTrack) {
            const current = categoriesTrack.querySelector('.gm-tel-category.is-current');
            if (current) {
                // scrollLeft agit uniquement sur les onglets, pas sur toute la page.
                categoriesTrack.scrollLeft = Math.max(0, current.offsetLeft - categoriesTrack.offsetLeft - 14);
            }
        }

        function closeMenu() {
            panel.hidden = true;
            menuBtn.setAttribute('aria-expanded', 'false');
            menuBtn.setAttribute('aria-label', 'Ouvrir le menu complet');
            icon.className = 'fa-solid fa-bars';
        }
        function openMenu() {
            panel.hidden = false;
            menuBtn.setAttribute('aria-expanded', 'true');
            menuBtn.setAttribute('aria-label', 'Fermer le menu complet');
            icon.className = 'fa-solid fa-xmark';
        }
        function hideSearch() {
            searchRow.hidden = true;
            searchBtn.setAttribute('aria-expanded', 'false');
            searchInput.value = '';
            filterRubriques();
        }
        function filterRubriques() {
            const normalize = s => (s || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
            const query = normalize(searchInput.value.trim());
            let visibleCount = 0;
            rubriqueItems.forEach(function (item) {
                const match = !query || normalize(item.dataset.gmTelephoneRubrique).includes(query);
                item.hidden = !match;
                if (match) visibleCount++;
            });
            emptyMessage.hidden = !query || visibleCount > 0;
        }
        menuBtn.addEventListener('click', function () {
            if (panel.hidden) openMenu();
            else { closeMenu(); hideSearch(); }
        });
        searchBtn.addEventListener('click', function () {
            if (!searchRow.hidden) { hideSearch(); return; }
            searchRow.hidden = false;
            searchBtn.setAttribute('aria-expanded', 'true');
            openMenu();
            searchInput.focus();
        });
        searchInput.addEventListener('input', filterRubriques);
        document.addEventListener('click', function (event) {
            if (!header.contains(event.target)) { closeMenu(); hideSearch(); }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && (!panel.hidden || !searchRow.hidden)) {
                const hadSearch = !searchRow.hidden;
                closeMenu();
                hideSearch();
                (hadSearch ? searchBtn : menuBtn).focus();
            }
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth > 767) { closeMenu(); hideSearch(); }
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGMPhoneHeader);
    } else {
        initGMPhoneHeader();
    }
})();
</script>

<script>
(function () {
    // Le GPS n'est jamais activé automatiquement : il demande un clic et
    // l'autorisation explicite du navigateur. Abidjan reste toujours affichée.
    function initGmMobileWeather() {
        const header = document.getElementById('gm-telephone-header');
        if (!header) return;
        const abidjanTemp = document.getElementById('gm-tel-abidjan-temp');
        const localTemp = document.getElementById('gm-tel-local-temp');
        const localCity = document.getElementById('gm-tel-local-city');
        const locateBtn = document.getElementById('gm-tel-weather-locate');
        const locateLabel = document.getElementById('gm-tel-locate-label');
        const status = document.getElementById('gm-tel-weather-status');
        const phoneMedia = window.matchMedia('(max-width: 767px)');
        let loaded = false;

        function message(text) {
            status.textContent = text;
            status.hidden = !text;
        }
        function degrees(value) {
            return Math.round(value) + '°C';
        }
        function updateWeatherIcon(element, code) {
            if (!element) return;
            const n = Number(code);
            let group = 'sun';
            let symbol = 'fa-sun';
            if (n >= 95) { group = 'storm'; symbol = 'fa-cloud-bolt'; }
            else if (n >= 71 && n <= 77) { group = 'snow'; symbol = 'fa-snowflake'; }
            else if ((n >= 51 && n <= 67) || (n >= 80 && n <= 86)) { group = 'rain'; symbol = 'fa-cloud-rain'; }
            else if (n === 45 || n === 48) { group = 'fog'; symbol = 'fa-smog'; }
            else if (n === 3) { group = 'cloud'; symbol = 'fa-cloud'; }
            else if (n === 2) { group = 'sun'; symbol = 'fa-cloud-sun'; }
            element.className = 'gm-tel-weather-icon gm-sky-' + group;
            const icon = element.querySelector('i');
            if (icon) icon.className = 'fa-solid ' + symbol;
        }

        async function temperature(latitude, longitude) {
            const url = 'https://api.open-meteo.com/v1/forecast?latitude=' + encodeURIComponent(latitude)
                + '&longitude=' + encodeURIComponent(longitude)
                + '&current=temperature_2m,weather_code&temperature_unit=celsius&timezone=auto';
            const response = await fetch(url);
            if (!response.ok) throw new Error('weather-http');
            const data = await response.json();
            const value = Number(data && data.current && data.current.temperature_2m);
            if (!data || !data.current || data.current.temperature_2m === null || !Number.isFinite(value)) {
                throw new Error('weather-empty');
            }
            return { value: value, weatherCode: data.current.weather_code };
        }

        async function displayTemperature(element, latitude, longitude) {
            try {
                const result = await temperature(latitude, longitude);
                element.textContent = degrees(result.value);
                const iconElement = document.getElementById(
                    element.id === 'gm-tel-abidjan-temp' ? 'gm-tel-abidjan-icon' : 'gm-tel-local-icon'
                );
                updateWeatherIcon(iconElement, result.weatherCode);
                return true;
            } catch (_) {
                element.textContent = '--°C';
                return false;
            }
        }
        function initFixedCities() {
            if (!phoneMedia.matches || loaded) return;
            loaded = true;
            // Abidjan est fixe quelle que soit la ville du visiteur.
            displayTemperature(abidjanTemp, 5.347, -4.027);
            // Bouaké est le second emplacement tant que l'utilisateur ne se localise pas.
            displayTemperature(localTemp, 7.689, -5.031);
        }
        initFixedCities();
        if (phoneMedia.addEventListener) phoneMedia.addEventListener('change', initFixedCities);

        locateBtn.addEventListener('click', function () {
            if (!navigator.geolocation) {
                message('La localisation n’est pas disponible sur cet appareil.');
                return;
            }
            if (!window.isSecureContext) {
                message('Pour vous localiser, ouvrez le site en HTTPS.');
                return;
            }
            message('');
            locateBtn.disabled = true;
            locateLabel.textContent = 'Localisation…';

            navigator.geolocation.getCurrentPosition(async function (position) {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;
                try {
                    // La température et le nom de la ville sont deux requêtes indépendantes.
                    // Si le nom échoue, on montre honnêtement « Ma position ».
                    const [weatherResult, cityResult] = await Promise.allSettled([
                        temperature(lat, lon),
                        fetch('https://api.bigdatacloud.net/data/reverse-geocode-client?latitude='
                            + encodeURIComponent(lat) + '&longitude=' + encodeURIComponent(lon)
                            + '&localityLanguage=fr')
                            .then(function (res) {
                                if (!res.ok) throw new Error('reverse-http');
                                return res.json();
                            })
                    ]);
                    const foundCity = cityResult.status === 'fulfilled' && cityResult.value
                        ? (cityResult.value.city || cityResult.value.locality || cityResult.value.principalSubdivision)
                        : null;
                    const name = foundCity ? String(foundCity) : 'Ma position';
                    localCity.textContent = name;
                    if (weatherResult.status === 'fulfilled') {
                        localTemp.textContent = degrees(weatherResult.value.value);
                        updateWeatherIcon(document.getElementById('gm-tel-local-icon'), weatherResult.value.weatherCode);
                        localTemp.setAttribute('aria-label', 'Température actuelle à ' + name);
                    } else {
                        localTemp.textContent = '--°C';
                        message('La météo de votre position est temporairement indisponible.');
                    }
                } finally {
                    locateBtn.disabled = false;
                    locateLabel.textContent = 'Me localiser';
                }
            }, function (error) {
                locateBtn.disabled = false;
                locateLabel.textContent = 'Me localiser';
                if (error && error.code === 1) {
                    message('Localisation refusée. La météo actuelle reste affichée.');
                } else {
                    message('Position introuvable. Réessayez avec la localisation activée.');
                }
            }, {
                enableHighAccuracy: false,
                timeout: 12000,
                maximumAge: 120000
            });
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGmMobileWeather);
    } else {
        initGmMobileWeather();
    }
})();
</script>

<header class="primary" style="position: relative !important; z-index: 999; margin-bottom: 0 !important;">
    <div class="d-sm-none firstbar" style="margin: 0;  padding: 0; padding-top: 10px; padding-bottom: 10px; background-image: url({{url('hphx/img/cacao-banniere-3.jpg')}}) !important; background-size: cover; background-repeat: no-repeat;">
        <div class="container" style="">
            <div class="row m-0 p-0" style="overflow: hidden; max-height: 100px; margin: 0; padding: 0;">
                
                <div class="col-md-3 col-sm-12" style=" margin: 0; padding: 0;">
                    <div class="brand" style=" margin: 0; padding: 0;">
                        <a href="{{url('/')}}">
                            <img src="{{url('hphx/img/logo 3_0.PNG')}}" alt="Green Media Africa" style="width: 70%; margin: 0; padding: 0;">
                        </a>
                    </div>                     
                </div>

            </div>
        </div>
    </div>

    <nav class="menu" style="position: relative !important; width: 100%;">
        <div class="container">
            
            <div class="brand">
                <a href="{{url('/')}}" style="display: inline-block; vertical-align: middle;">
                    <img src="{{url('hphx/img/logo 3_0.PNG')}}" alt="Green Media Africa" style="max-height: 40px; width: auto;">
                </a>
                
            </div>

            <div class="mobile-toggle">
                <a href="#" data-toggle="menu" data-target="#menu-list"><i class="ion-navicon-round"></i></a>
            </div>
            <div class="mobile-toggle">
                <a href="#" data-toggle="sidebar" data-target="#sidebar"><i class="ion-ios-arrow-left"></i></a>
            </div>
            <div id="menu-list">
                <ul class="nav-list">
                    <li class="dropdown magz-dropdown" style="">
                        <a href="{{ url('/home') }}">Accueil <i class="ion-ios-arrow-down"></i></a>
                        <ul class="dropdown-menu">
                            <li class="<?= (request()->is('/') || request()->is('home')) ? 'active' : ''; ?> bg-success"><a href="{{ url('/') }}"> La Une</a></li>
                            <li class="<?=(isset($hpage)&&($hpage==$hrbprins[17]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[17]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[17]->slug_prinrub]);?>">Evènements</a></li>
                            <li class="<?=(isset($hpage)&&($hpage==$hrbprins[16]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[16]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[16]->slug_prinrub]);?>">Entretien / Interview</a></li>
                            <li class="<?=(isset($hpage)&&($hpage==$hrbprins[7]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[7]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[7]->slug_prinrub]);?>">Enquetes</a></li>
                            <li class="<?=(isset($hpage)&&($hpage==$hrbprins[18]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[18]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[18]->slug_prinrub]);?>">Foire / Salon</a></li>
                        </ul>
                    </li>
                    <li class="<?=(isset($hpage)&&($hpage==$hrbprins[21]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[21]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[21]->slug_prinrub]);?>">English Articles</a></li>
                    <li class="<?=(isset($hpage)&&($hpage==$hrbprins[8]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[8]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[8]->slug_prinrub]);?>">Agriculture</a></li>
                    <li class="<?=(isset($hpage)&&($hpage==$hrbprins[3]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[3]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[3]->slug_prinrub]);?>">Environnement</a></li>
                    <li class="<?=(isset($hpage)&&($hpage==$hrbprins[1]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[1]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[1]->slug_prinrub]);?>">Ressources Ani et Halieu</a></li>
                    <li class="dropdown magz-dropdown" style="">
                        <a href="#">Plus <i class="ion-ios-arrow-down"></i></a>
                        <ul class="dropdown-menu">
                            <li class="<?=(isset($hpage)&&($hpage==$hrbprins[12]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[12]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[12]->slug_prinrub]);?>">Hydraulique</a></li>
                            <li class="<?=(isset($hpage)&&($hpage==$hrbprins[9]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[9]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[9]->slug_prinrub]);?>">Eco-Tourisme</a></li>
                            <li class="<?=(isset($hpage)&&($hpage==$hrbprins[13]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[13]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[13]->slug_prinrub]);?>">Pétrole et Gaz</a></li>
                            <li class="<?=(isset($hpage)&&($hpage==$hrbprins[14]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[14]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[14]->slug_prinrub]);?>">Energie et Mines</a></li>
                            <li class="<?=(isset($hpage)&&($hpage==$hrbprins[15]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[15]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[15]->slug_prinrub]);?>">Sécurité Alimentaire</a></li>
                            
                            <li class="<?=(isset($hpage)&&($hpage==$hrbprins[19]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[19]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[19]->slug_prinrub]);?>">Eaux et Forêts</a></li>
                            <li class="<?=(isset($hpage)&&($hpage==$hrbprins[20]->slug_prinrub))?'active':false;?>"><a href="<?=(isset($hpage)&&(!isset($slgsgpost))&&($hpage==$hrbprins[20]->slug_prinrub))?'#':route('visitors.allactus',['rub' => $hrbprins[20]->slug_prinrub]);?>">Commerces</a></li>
                        </ul>
                    </li>
                                        
                    <li class="<?= request()->is('green-media-africa-tv') ? 'active' : ''; ?> bg-warning-green" ><a href="{{ route('visitors.allvideos') }}" class="text-white" style="width: 100%;"><img src="{{url('hphx/img/plume_2.png')}}" alt="Green Media Africa" style="width: 30px; height: 30px; object-fit: contain;"> Articles</a></li>
                    <li class="<?=(isset($hpage)&&($hpage=='Green Media Africa - TV'))? false:false;?>" style="" ><a href="{{url('/2phx-login-greenmedia-2025')}}" target="_blank" class="text-white btn btn-danger btn-xs" style="width: 100%; padding: 0 auto !important;"><i class="ion-locked" style=""></i></a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

{{-- Exemple pour exclure plusieurs pages --}}
@if (!in_array(request()->route()->getName(), ['visitors.showvideo', 'visitors.sgactu']))
    @include('contents.guests.templates.livestreaming')
@endif

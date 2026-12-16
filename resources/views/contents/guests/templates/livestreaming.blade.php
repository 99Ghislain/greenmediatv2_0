@php
    $mainVideo = null;
    $sortedVideos = [];

    if(isset($hlastvd) && count($hlastvd) > 0) {
        
        // On filtre pour ne garder STRICTEMENT que les vidéos "Live Streaming" (type 2)
        $liveVideos = $hlastvd->where('typevideo_id', '2')->values();

        // Si on a trouvé au moins une vidéo Live, on construit la liste
        if(count($liveVideos) > 0) {
            
            $mainVideo = $liveVideos[0];

            $tempMain = clone $mainVideo;
            $tempMain->formatted_title = formatTitle($mainVideo->title_video);
            $tempMain->formatted_date = phxdtformat(date_create($mainVideo->datepub_video));
            $sortedVideos[] = $tempMain;
            
            foreach($liveVideos as $vd) {
                if($vd->id_video != $mainVideo->id_video) {
                    $temp = clone $vd;
                    $temp->formatted_title = formatTitle($vd->title_video);
                    $temp->formatted_date = phxdtformat(date_create($vd->datepub_video));
                    $sortedVideos[] = $temp;
                }
            }
        }
    }
@endphp

{{-- La section s'affiche TOUT LE TEMPS, même si $mainVideo est null --}}
<section class="home gm-streaming-section">
    <div class="container-fluid px-0">
        
        <!-- Titre LIVE STREAMING : bandeau rouge biseauté et trois barres diagonales -->
        <div class="gm-live-heading-container">
            <h2 class="gm-live-heading" aria-label="LIVE STREAMING">
                <span class="gm-live-heading-main">
                    <svg class="gm-live-heading-icon" viewBox="0 0 52 44" aria-hidden="true" focusable="false">
                        <circle cx="26" cy="22" r="5" fill="currentColor" />
                        <path d="M18 14 C12 19 12 25 18 30 M34 14 C40 19 40 25 34 30
                                 M12 7 C2 16 2 28 12 37 M40 7 C50 16 50 28 40 37"
                              fill="none" stroke="currentColor" stroke-width="4.2" stroke-linecap="round" />
                    </svg>
                    <span class="gm-live-heading-text">LIVE STREAMING</span>
                </span>
                {{-- <span class="gm-live-heading-slashes" aria-hidden="true">
                    <span></span><span></span><span></span>
                </span> --}}
            </h2>
        </div>
        
        <div class="row">
            <div class="col-md-12" style="padding-bottom: 10px; margin-bottom: 5px;">
                
                <style>
                    /* Titre LIVE STREAMING : design de la référence, indépendant du header. */
                    .gm-live-heading-container {
                        display: flex;
                        align-items: center;
                        width: 100%;
                        min-width: 0;
                        margin-bottom: 25px;
                    }
                    .gm-live-heading {
                        display: inline-flex;
                        align-items: center;
                        gap: 9px;
                        width: max-content;
                        max-width: 100%;
                        margin: 0;
                        padding: 0;
                        font-family: 'Montserrat', 'Poppins', Arial, sans-serif;
                        line-height: 1;
                    }
                    .gm-live-heading-main {
                        display: inline-flex;
                        flex: 0 1 auto;
                        align-items: center;
                        gap: 12px;
                        height: 60px;
                        min-width: 0;
                        padding: 0 43px 0 34px;
                        color: #ffffff;
                        background: linear-gradient(112deg, #f8070b 0%, #e00000 54%, #c90000 100%);
                        clip-path: polygon(19px 0, 100% 0, calc(100% - 19px) 100%, 0 100%);
                        border-radius: 7px;
                    }
                    .gm-live-heading-icon {
                        display: block;
                        flex: 0 0 auto;
                        width: 38px;
                        height: 38px;
                        color: #ffffff;
                    }
                    .gm-live-heading-text {
                        display: block;
                        min-width: 0;
                        color: #ffffff;
                        font-size: 18px;
                        font-weight: 900;
                        letter-spacing: .012em;
                        white-space: nowrap;
                    }
                    .gm-live-heading-slashes {
                        display: inline-flex;
                        flex: 0 0 auto;
                        align-items: center;
                        gap: 6px;
                        height: 60px;
                        padding-right: 7px;
                    }
                    .gm-live-heading-slashes > span {
                        display: block;
                        width: 9px;
                        height: 58px;
                        transform: skewX(-18deg);
                        background: #ec070b;
                    }
                    @media (max-width: 480px) {
                        .gm-live-heading-container { margin-bottom: 18px; }
                        .gm-live-heading { gap: 6px; }
                        .gm-live-heading-main {
                            height: 44px;
                            gap: 7px;
                            padding: 0 27px 0 18px;
                            clip-path: polygon(13px 0, 100% 0, calc(100% - 13px) 100%, 0 100%);
                            border-radius: 5px;
                        }
                        .gm-live-heading-icon { width: 26px; height: 26px; }
                        .gm-live-heading-text { font-size: clamp(14px, 4.5vw, 19px); }
                        .gm-live-heading-slashes { height: 44px; gap: 4px; padding-right: 4px; }
                        .gm-live-heading-slashes > span { width: 6px; height: 42px; }
                    }
                    .video-card-modern {
                        border-radius: 12px;
                        overflow: hidden;
                        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
                        background: linear-gradient(135deg, #e0ebe0 0%, #c1c4c2 100%); 
                        margin-bottom: 20px;
                    }
                    .video-info-classy {
                        padding: 22px 25px;
                    }
                    .video-meta {
                        display: flex; align-items: center; gap: 15px; margin-bottom: 12px; flex-wrap: wrap;
                    }
                    .live-badge-modern {
                        background-color: #e53935; color: #ffffff !important; padding: 6px 16px;
                        border-radius: 30px; font-size: 0.85rem; font-weight: 700; text-transform: uppercase;
                        text-decoration: none; display: flex; align-items: center; gap: 8px;
                        box-shadow: 0 4px 10px rgba(229, 57, 53, 0.4);
                        transition: transform 0.2s ease;
                    }
                    .live-badge-modern:hover {
                        transform: translateY(-2px); color: #ffffff; text-decoration: none;
                    }
                    .live-badge-offline {
                        background-color: #555555 !important;
                        box-shadow: none !important;
                    }
                    .live-dot {
                        width: 8px; height: 8px; background-color: #ffffff; border-radius: 50%;
                        display: inline-block; animation: pulse-live 1.5s infinite;
                    }
                    @keyframes pulse-live {
                        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7); }
                        70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(255, 255, 255, 0); }
                        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
                    }
                    .video-date-modern {
                        color: rgba(12, 5, 5, 0.85); font-size: 0.95rem; font-weight: 500;
                    }
                    .empty-live-container {
                        display: flex; 
                        flex-direction: column; 
                        align-items: center; 
                        justify-content: center;
                        width: 100%; 
                        height: 100%; 
                        position: absolute; 
                        top: 0; 
                        left: 0;
                        text-align: center; /* Centre le texte s'il passe sur 2 lignes sur mobile */
                    }
                    /* Affichage ordinateur : marge conservée comme dans le code fourni. */
                    .gm-streaming-section {
                        margin-top: 20px !important;
                        padding: 0;
                    }

                    /* Affichage téléphone : marge conservée comme dans le code fourni. */
                    @media (max-width: 768px) {
                        .gm-streaming-section {
                            margin-top: 10px !important;
                        }
                    }
                    /* Ordinateur */
.gm-live-heading-text {
    font-size: 14px !important;
}

/* Téléphone */
@media (max-width: 767px) {
    .gm-live-heading-text {
        font-size: 14px !important;
    }
}
                </style>

                <div class="video-card-modern">
                   <article style="position: relative; overflow: hidden; padding: 0 !important; margin: 0 auto; aspect-ratio: 16/9; background-color: #000;">
    
                        @if($mainVideo != null)
                            <!-- Affichage du lecteur YouTube s'il y a un live -->
                            <div id="youtube-player" style="width:100%; height:100%;"></div>
                        @else
                            <!-- Écran de remplacement (Bloc vide) s'il n'y a pas de live -->
                            <div class="empty-live-container">
                                <i class="ion-ios-videocam" style="font-size: 4.5rem; color: #555;"></i>
                                <h4 style="color: #888; margin: 15px 0 0 0; font-weight: 600; text-align: center; width: 100%;">
                                    Aucun direct pour le moment
                                </h4>
                            </div>
                        @endif
                        
                    </article>

                    <div class="video-info-classy">
                        <div class="video-meta">
                            
                            @if($mainVideo != null)
                                <!-- Badge Live Rouge -->
                                <a href="{{route('visitors.allvideos')}}" class="live-badge-modern">
                                    <span class="live-dot"></span> EN DIRECT
                                </a>
                                <span id="video-date" class="video-date-modern">
                                    {{ phxdtformat(date_create($mainVideo->datepub_video)) }}
                                </span>
                            @else
                                <!-- Badge Hors Ligne Gris -->
                                <a href="{{route('visitors.allvideos')}}" class="live-badge-modern live-badge-offline">
                                    <i class="ion-ios-videocam"></i> HORS LIGNE
                                </a>
                                <span class="video-date-modern" style="color: #888;">
                                    Revenez plus tard
                                </span>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 

    {{-- On ne charge le script YouTube QUE s'il y a une vidéo à jouer --}}
    @if($mainVideo != null)
        <script src="https://www.youtube.com/iframe_api"></script>
        <script>
            let videos = @json($sortedVideos);
            
            let playlist = [
                @foreach($sortedVideos as $video)
                    "{{ getYoutubeId($video->linkyoutube_video) }}",
                @endforeach
            ];
            
            let currentIndex = 0;
            let player;

            function onYouTubeIframeAPIReady(){
                if(playlist.length > 0) {
                    player = new YT.Player('youtube-player', {
                        height: '100%', 
                        width: '100%',
                        videoId: playlist[0], 
                        playerVars : {
                            autoplay: 1,
                            mute: 1, // Lancement automatique sans son
                            rel: 0,
                            modestbranding: 1
                        },
                        events : {
                            'onStateChange': onPlayerStateChange
                        }
                    });
                }
            }

            function onPlayerStateChange(event){
                if(event.data == YT.PlayerState.ENDED){
                    currentIndex++;
                    if(currentIndex >= playlist.length){
                        currentIndex = 0;
                    }
                    player.loadVideoById(playlist[currentIndex]);
                    document.getElementById('video-date').innerText = videos[currentIndex].formatted_date;
                }
            }
        </script>
    @endif
</section>

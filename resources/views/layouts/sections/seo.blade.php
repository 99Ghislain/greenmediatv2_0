@php
    $seoPlain = static function ($value) {
        return trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8'))) ?? '');
    };
    $seoBrand = 'Green Media Africa';
    $seoDefault = "L’actualité agricole, environnementale et les reportages en Afrique.";
    $seoHeadline = $seoBrand;
    $seoDescription = $seoDefault;
    $seoImage = asset('assets/img/short-logo-green-media-white.png');
    $seoType = 'website';
    $seoPath = trim(request()->path(), '/');
    $seoIsSearch = request()->has('q') || $seoPath === 'recherche';
    if (isset($hcart) && count($hcart) > 0) {
        $seoArticle = $hcart[0];
        $seoHeadline = $seoPlain($seoArticle->title_article ?? '') ?: $seoBrand;
        $seoDescription = $seoPlain($seoArticle->desc_article ?? '') ?: $seoDefault;
        $seoType = 'article';
        $seoPath = trim(route('visitors.sgactu', [
            'rub' => $seoArticle->slug_prinrub,
            'slug' => $seoArticle->slug_article,
            'ip' => $seoArticle->id_article,
        ], false), '/');
        if (!empty($seoArticle->image_article)) {
            $seoImage = asset('hphx/img/'.$seoArticle->image_article);
        }
    } elseif (isset($video)) {
        $seoHeadline = $seoPlain($video->title_video ?? '') ?: $seoBrand;
        $seoDescription = $seoPlain($video->desc_video ?? '') ?: 'Découvrez ce reportage sur Green Media Africa.';
        $seoType = 'video.other';
        $seoPath = trim(route('visitors.showvideo', ['id' => $video->id_video], false), '/');
        if (!empty($video->image_video)) {
            $seoImage = asset('hphx/img/'.$video->image_video);
        }
    } elseif (in_array($seoPath, ['', 'home'], true)) {
        $seoHeadline = 'Reportages vidéo et actualités';
    } elseif (in_array($seoPath, ['green-media-africa-tv', 'category'], true)) {
        $seoHeadline = 'Articles et actualités';
    } elseif ($seoPath === 'politique-cookies') {
        $seoHeadline = 'Politique des cookies';
    } elseif (isset($elmshared[0]) && !empty($elmshared[0])) {
        $seoHeadline = $seoPlain($elmshared[0]) ?: $seoBrand;
        $seoDescription = $seoPlain($elmshared[1] ?? '') ?: $seoDefault;
        if (!empty($elmshared[2])) {
            $seoImage = asset('hphx/img/'.$elmshared[2]);
        }
    } elseif (!in_array($seoPath, ['', 'home', 'category'], true) && !empty($onglet)) {
        $seoHeadline = $seoPlain($onglet) ?: $seoBrand;
    }
    if ($seoPath === 'home') {
        $seoPath = '';
    } elseif ($seoPath === 'category') {
        $seoPath = 'green-media-africa-tv';
    }
    $seoCanonical = rtrim(config('seo.canonical_origin', config('app.url')), '/').'/'.$seoPath;
    $seoPage = request()->query('page');
    if ($seoType === 'website' && is_scalar($seoPage) && ctype_digit((string) $seoPage) && (int) $seoPage > 1) {
        $seoCanonical .= '?page='.(int) $seoPage;
    }
    $seoTitle = $seoHeadline === $seoBrand ? $seoBrand.' | Actualités et reportages' : $seoHeadline.' | '.$seoBrand;
    $seoDescription = \Illuminate\Support\Str::limit($seoDescription, 160, '…');
@endphp
<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
@if($seoIsSearch && $seoType === 'website')
    <meta name="robots" content="noindex,follow">
@else
    <link rel="canonical" href="{{ $seoCanonical }}">
@endif
<meta property="og:site_name" content="{{ $seoBrand }}">
<meta property="og:url" content="{{ $seoCanonical }}">
<meta property="og:type" content="{{ $seoType }}">
<meta property="og:title" content="{{ $seoHeadline }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoHeadline }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoImage }}">

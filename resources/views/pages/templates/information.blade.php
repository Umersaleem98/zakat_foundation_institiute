@include('layouts.home.head', ['metaDescription' => $intro])
<title>{{ $title }} | Zakat Foundation Institute</title>
</head>
<body class="zfi-site">
@include('layouts.home.header')
<main id="main-content" class="zfi-info-page">
    @php($infoBanner = str_contains(request()->path(), 'library') || str_contains(request()->path(), 'review') || str_contains(request()->path(), 'blogs') ? 'resources-research' : 'about-whoweare')
    @include('layouts.home.page-header', ['page' => $infoBanner, 'overrideTitle' => $title, 'overrideDescription' => $intro, 'overrideEyebrow' => $eyebrow])
    <div class="container zfi-info-content">
        <div class="zfi-info-grid">@foreach($cards as [$heading, $description])<article class="zfi-info-card"><h2>{{ $heading }}</h2><p>{{ $description }}</p></article>@endforeach</div>
        <p class="zfi-info-notice">{{ $notice }}</p>
        <a class="zfi-button" href="{{ $destination ?? route('contact.us') }}" @if($destination && str_starts_with($destination, 'https://') && !str_starts_with($destination, url('/'))) target="_blank" rel="noopener noreferrer" @endif>{{ $action }} ↗</a>
    </div>
</main>
@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')

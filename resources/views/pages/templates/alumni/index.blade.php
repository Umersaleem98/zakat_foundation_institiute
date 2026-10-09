@include('layouts.home.head', ['pageStyle' => 'pages-templates-alumni-index.css'])
<title>Alumni | Zakat Foundation Institute</title>
</head>
<body class="zfi-site">
@include('layouts.home.header')
<main id="main-content">
@include('layouts.home.page-header', ['page' => 'alumni-index'])
<section class="zfi-alumni-showcase" aria-labelledby="alumni-stories-title">
    <div class="container">
        <div class="zfi-alumni-heading"><div><h2 id="alumni-stories-title">Alumni perspectives. Lasting impact.</h2><p>Perspectives on learning, leadership, and professional life.</p></div></div>
        @if($alumni->isNotEmpty())
        <div class="zfi-alumni-carousel" role="region" aria-roledescription="carousel" aria-label="Alumni stories">
            <div class="zfi-alumni-track" id="alumni-story-track" tabindex="0" aria-label="Scroll through alumni stories">
                @foreach($alumni as $item)
                <article class="zfi-alumni-slide" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $alumni->count() }}">
                    <div class="zfi-alumni-portrait"><img src="{{ $item->image_url ?: asset('templates/images/profile-placeholder.svg') }}" alt="{{ $item->name }}" width="560" height="620" loading="{{ $loop->first ? 'eager' : 'lazy' }}" decoding="async"></div>
                    <div class="zfi-alumni-story-copy">
                        @if($item->quote)<blockquote class="zfi-alumni-description">{{ $item->quote }}</blockquote>@else<p class="zfi-alumni-description">{{ \Illuminate\Support\Str::limit(strip_tags($item->short_description ?: $item->story ?: ''), 650) }}</p>@endif
                        <div class="zfi-alumni-identity">
                            <h3>{{ $item->name }}</h3>
                            @if($item->job_title)<p class="zfi-alumni-designation">{{ $item->job_title }}</p>@endif
                            @if($item->company)<p>{{ $item->company }}</p>@endif
                            @if($item->location)<p class="zfi-alumni-location">{{ $item->location }}</p>@endif
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
            <div class="zfi-alumni-controls">
                <p class="zfi-alumni-progress" aria-live="polite" aria-atomic="true"><span id="alumni-current">1</span> / {{ $alumni->count() }}</p>
                @if($alumni->count() > 1)
                <div class="zfi-alumni-arrows"><button type="button" id="alumni-prev" aria-label="Previous alumni story" aria-controls="alumni-story-track" disabled>←</button><button type="button" id="alumni-next" aria-label="Next alumni story" aria-controls="alumni-story-track">→</button></div>
                @endif
            </div>
        </div>
        @else
        <p class="zfi-alumni-empty">Alumni stories will appear here when published.</p>
        @endif
    </div>
</section>
</main>
@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')
@include('layouts.home.page-scripts.pages-templates-alumni-index-0')
</body>
</html>

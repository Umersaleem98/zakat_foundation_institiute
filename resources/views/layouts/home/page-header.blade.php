@php
$pageHeader = config('page_headers.'.$page);
$pageHeader['title'] = $overrideTitle ?? $pageHeader['title'];
$pageHeader['description'] = $overrideDescription ?? $pageHeader['description'];
$pageLabel = $overrideEyebrow ?? $pageHeader['title'];
@endphp
<section class="zfi-page-header" aria-labelledby="page-title">
    <img class="zfi-page-banner" src="{{ asset($pageHeader['banner'][1]) }}" srcset="{{ asset($pageHeader['banner'][0]) }} 960w, {{ asset($pageHeader['banner'][1]) }} 1920w" sizes="100vw" width="1920" height="400" alt="" decoding="async" fetchpriority="high">
    <div class="container zfi-page-header-content">
        <nav class="zfi-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span>{{ $pageLabel }}</span></nav>
        @isset($overrideEyebrow)<span class="zfi-eyebrow">{{ $overrideEyebrow }}</span>@endisset
        <h1 id="page-title">{{ $pageHeader['title'] }}</h1>
        <p>{{ $pageHeader['description'] }}</p>
    </div>
</section>

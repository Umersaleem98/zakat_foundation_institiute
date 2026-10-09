@include('layouts.home.head', ['metaDescription' => $studentStory->short_description])
<title>{{ $studentStory->story_title }} | Zakat Foundation Institute</title>
</head><body class="zfi-site">
@include('layouts.home.header')
<main id="main-content">
<section class="zfi-student-editorial-header"><div class="container">
 <nav class="zfi-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ route('student-stories.index') }}">Student Stories</a></nav>
 <p class="zfi-story-kicker">Student Success Story</p><h1>{{ $studentStory->story_title }}</h1>
 @if($studentStory->short_description)<p class="zfi-story-introduction">{{ $studentStory->short_description }}</p>@endif
</div></section>
@php($imageUrl = $studentStory->image_url ?: asset('templates/images/profile-placeholder.svg'))
@php($videoUrl = $studentStory->display_video_url ?: $studentStory->video_file_url ?: $studentStory->video_url)
<section class="zfi-student-editorial-section"><div class="container">
 <div class="zfi-student-editorial-layout">
  <aside class="zfi-student-profile" aria-label="About the student">
   <img src="{{ $imageUrl }}" alt="{{ $studentStory->name }}" width="420" height="460" decoding="async" fetchpriority="high">
   <div class="zfi-student-profile-copy"><h2>{{ $studentStory->name }}</h2><p class="zfi-student-program">{{ $studentStory->program ?: 'ZFI Student' }}</p>
   @if($studentStory->graduation_year)<p>Class of {{ $studentStory->graduation_year }}</p>@endif
   @if($studentStory->job_title)<p>{{ $studentStory->job_title }}</p>@endif
   @if($studentStory->company)<p>{{ $studentStory->company }}</p>@endif
   @if($studentStory->location)<p>{{ $studentStory->location }}</p>@endif
   </div>
  </aside>
  <article class="zfi-student-article" aria-label="{{ $studentStory->name }}'s story">
   @if($videoUrl)<video class="zfi-student-video" controls playsinline preload="metadata" poster="{{ $imageUrl }}"><source src="{{ $videoUrl }}" type="video/mp4">Your browser does not support video playback.</video>@endif
   <h2>A journey of learning and purpose</h2>
   <div class="zfi-student-article-body">{!! nl2br(e($studentStory->story)) !!}</div>
   @if($studentStory->quote)<blockquote class="zfi-student-quote"><p>{{ $studentStory->quote }}</p><cite>{{ $studentStory->name }}</cite></blockquote>@endif
   @if($studentStory->professional_url || $studentStory->social_post_url)<div class="zfi-student-profile-links">
    @if($studentStory->professional_url)<a href="{{ $studentStory->professional_url }}" target="_blank" rel="noopener noreferrer">Professional profile ↗</a>@endif
    @if($studentStory->social_post_url)<a href="{{ $studentStory->social_post_url }}" target="_blank" rel="noopener noreferrer">Original story ↗</a>@endif
   </div>@endif
   <a class="zfi-story-back" href="{{ route('student-stories.index') }}">← All student stories</a>
  </article>
 </div>
 @if($relatedStories->isNotEmpty())<section class="zfi-student-related" aria-labelledby="related-heading"><h2 id="related-heading">More student perspectives</h2><div class="row g-4 zfi-success-grid">@foreach($relatedStories as $story)@include('pages.templates.student_stories._card', ['story' => $story])@endforeach</div></section>@endif
</div></section>
@include('pages.templates.student_stories._styles')
</main>
@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')
</body></html>

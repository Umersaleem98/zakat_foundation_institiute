@include('layouts.home.head')

<title>
    {{ $studentStory->story_title }}
    | Zakat Foundation Institute
</title>

<body>

@include('layouts.home.header')
@include('layouts.home.preloader')


@php
    $videoUrl =
        $studentStory->display_video_url
        ?? (
            $studentStory->video_file_url
            ?: $studentStory->video_url
        );

    $imageUrl =
        $studentStory->image_url;

    $storyType =
        !empty($videoUrl)
            ? 'video'
            : 'image';
@endphp


<section class="zfi-story-detail-section">

    <div class="container">


        {{-- =====================================================
             BREADCRUMB
        ====================================================== --}}
        <div class="zfi-story-breadcrumb">

            <a href="{{ route('home') }}">
                Home
            </a>

            <span>/</span>

            <a href="{{ route('student-stories.index') }}">
                Student Stories
            </a>

            <span>/</span>

            {{ $studentStory->name }}

        </div>


        {{-- =====================================================
             STORY DETAIL
        ====================================================== --}}
        <article class="zfi-story-detail-card">


            {{-- =================================================
                 STORY MEDIA
            ================================================== --}}
            <div class="zfi-story-detail-media">

                @if ($storyType === 'video')

                    <video
                        controls
                        playsinline
                        @if ($imageUrl)
                            poster="{{ $imageUrl }}"
                        @endif
                    >
                        <source
                            src="{{ $videoUrl }}"
                            type="video/mp4"
                        >
                    </video>

                @elseif ($imageUrl)

                    <img
                        src="{{ $imageUrl }}"
                        alt="{{ $studentStory->name }} - {{ $studentStory->story_title }}"
                    >

                @else

                    <div
                        class="zfi-success-media-placeholder"
                        style="min-height: 420px;"
                    >
                        <i
                            class="fa fa-user-circle"
                            aria-hidden="true"
                        ></i>
                    </div>

                @endif

            </div>


            {{-- =================================================
                 STORY CONTENT
            ================================================== --}}
            <div class="zfi-story-detail-content">


                <span class="zfi-story-detail-badge">

                    @if ($storyType === 'video')

                        <i class="fa fa-video-camera"></i>
                        Video Story

                    @else

                        <i class="fa fa-graduation-cap"></i>
                        Student Success Story

                    @endif

                </span>


                <h1 class="zfi-story-detail-title">
                    {{ $studentStory->story_title }}
                </h1>


                @if ($studentStory->short_description)

                    <p class="zfi-story-detail-summary">
                        {{ $studentStory->short_description }}
                    </p>

                @endif


                {{-- =============================================
                     STUDENT INFORMATION
                ============================================== --}}
                <div class="zfi-story-person">


                    <div class="zfi-story-person-avatar">

                        @if ($imageUrl)

                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $studentStory->name }}"
                            >

                        @else

                            <div
                                class="zfi-success-avatar-placeholder"
                                style="
                                    width: 100%;
                                    height: 100%;
                                "
                            >
                                <i class="fa fa-user"></i>
                            </div>

                        @endif

                    </div>


                    <div>

                        <h4>
                            {{ $studentStory->name }}
                        </h4>


                        <p>

                            {{ $studentStory->program ?: 'ZFI Student' }}

                            @if ($studentStory->graduation_year)

                                · Class of
                                {{ $studentStory->graduation_year }}

                            @endif

                        </p>

                    </div>

                </div>


                {{-- =============================================
                     META INFORMATION
                ============================================== --}}
                <div class="zfi-story-meta">

                    @if ($studentStory->department)

                        <span>
                            <i class="fa fa-university"></i>
                            {{ $studentStory->department }}
                        </span>

                    @endif


                    @if ($studentStory->job_title)

                        <span>
                            <i class="fa fa-briefcase"></i>
                            {{ $studentStory->job_title }}
                        </span>

                    @endif


                    @if ($studentStory->company)

                        <span>
                            <i class="fa fa-building"></i>
                            {{ $studentStory->company }}
                        </span>

                    @endif


                    @if ($studentStory->location)

                        <span>
                            <i class="fa fa-map-marker"></i>
                            {{ $studentStory->location }}
                        </span>

                    @endif

                </div>


                {{-- =============================================
                     FULL STORY
                ============================================== --}}
                <div class="zfi-story-body">

                    {!! nl2br(
                        e(
                            $studentStory->story
                        )
                    ) !!}

                </div>


                {{-- =============================================
                     QUOTE
                ============================================== --}}
                @if ($studentStory->quote)

                    <blockquote class="zfi-story-quote">

                        <i class="fa fa-quote-left"></i>

                        {{ $studentStory->quote }}

                    </blockquote>

                @endif


                {{-- =============================================
                     EXTERNAL LINKS
                ============================================== --}}
                @if (
                    $studentStory->social_post_url ||
                    $studentStory->professional_url
                )

                    <div class="zfi-story-links">


                        @if ($studentStory->professional_url)

                            <a
                                href="{{ $studentStory->professional_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <i class="fa fa-linkedin"></i>

                                Professional Profile
                            </a>

                        @endif


                        @if ($studentStory->social_post_url)

                            <a
                                href="{{ $studentStory->social_post_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <i class="fa fa-share-alt"></i>

                                Social Post
                            </a>

                        @endif


                    </div>

                @endif


            </div>

        </article>


        {{-- =====================================================
             RELATED STORIES
        ====================================================== --}}
        @if ($relatedStories->isNotEmpty())

            <div class="zfi-related-header">

                <span>
                    Continue Exploring
                </span>

                <h2>
                    Related Student Stories
                </h2>

            </div>


            <div class="row g-4 zfi-success-grid">

                @foreach ($relatedStories as $story)

                    @include(
                        'pages.templates.student_stories._card',
                        [
                            'story' => $story
                        ]
                    )

                @endforeach

            </div>


            <div class="text-center mt-5">

                <a
                    href="{{ route('student-stories.index') }}"
                    class="zfi-success-bottom-button"
                >
                    View All Stories

                    <i class="fa fa-arrow-right"></i>
                </a>

            </div>

        @endif


    </div>

</section>


@include(
    'pages.templates.student_stories._styles'
)


@include('layouts.home.bot')
@include('layouts.home.footer')
@include('layouts.home.script')

</body>
</html>

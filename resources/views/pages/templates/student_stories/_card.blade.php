@php
    $videoUrl =
        $story->display_video_url
        ?? ($story->video_file_url ?: $story->video_url);

    $imageUrl = $story->image_url;

    $storyType = !empty($videoUrl)
        ? 'video'
        : 'image';
@endphp

<div
    class="col-xl-4 col-md-6 zfi-success-item"
    data-type="{{ $storyType }}"
>
    <article class="zfi-success-card">

        {{-- =====================================================
             MEDIA
        ====================================================== --}}
        <a
            href="{{ route('student-stories.show', $story) }}"
            class="zfi-success-media"
            aria-label="Open {{ $story->story_title }}"
        >

            @if ($storyType === 'video')

                <video
                    muted
                    playsinline
                    preload="metadata"
                    @if ($imageUrl)
                        poster="{{ $imageUrl }}"
                    @endif
                >
                    <source
                        src="{{ $videoUrl }}"
                        type="video/mp4"
                    >
                </video>

            @else

                @if ($imageUrl)

                    <img
                        src="{{ $imageUrl }}"
                        alt="{{ $story->name }} - {{ $story->story_title }}"
                        loading="lazy"
                     decoding="async">

                @else

                    <div class="zfi-success-media-placeholder">
                        <i
                            class="fa fa-user-circle"
                            aria-hidden="true"
                        ></i>
                    </div>

                @endif

            @endif


            <div class="zfi-success-media-gradient"></div>


            <span class="zfi-success-type">

                @if ($storyType === 'video')

                    <i class="fa fa-video-camera"></i>
                    Video Story

                @else

                    <i class="fa fa-picture-o"></i>
                    Student Story

                @endif

            </span>


            <span
                class="zfi-success-media-button"
                aria-hidden="true"
            >
                <span>
                    <i
                        class="fa {{ $storyType === 'video'
                            ? 'fa-play'
                            : 'fa-arrow-right' }}"
                    ></i>
                </span>
            </span>


            <div class="zfi-success-media-name">

                <small>
                    Student Success Story
                </small>

                <strong>
                    {{ $story->name }}
                </strong>

            </div>

        </a>


        {{-- =====================================================
             CARD CONTENT
        ====================================================== --}}
        <div class="zfi-success-card-body">


            {{-- Profile --}}
            <div class="zfi-success-profile">

                <div class="zfi-success-avatar">

                    @if ($imageUrl)

                        <img
                            src="{{ $imageUrl }}"
                            alt="{{ $story->name }}"
                         loading="lazy" decoding="async">

                    @else

                        <span class="zfi-success-avatar-placeholder">
                            <i class="fa fa-user"></i>
                        </span>

                    @endif

                </div>


                <div class="zfi-success-profile-info">

                    <h4>
                        {{ $story->name }}
                    </h4>

                    <span>
                        {{ $story->program ?: 'ZFI Student' }}
                    </span>

                </div>

            </div>


            {{-- Story Title --}}
            <h3 class="zfi-success-story-title">
                {{ $story->story_title }}
            </h3>


            {{-- Description --}}
            <p class="zfi-success-description">
                {{
                    $story->short_description
                    ?: \Illuminate\Support\Str::limit(
                        strip_tags($story->story ?? ''),
                        180
                    )
                }}
            </p>


            {{-- Footer --}}
            <div class="zfi-success-card-footer">

                <a
                    href="{{ route('student-stories.show', $story) }}"
                    class="zfi-success-read-story"
                >
                    {{ $storyType === 'video'
                        ? 'Watch Full Story'
                        : 'Read Full Story' }}

                    <i class="fa fa-long-arrow-right"></i>
                </a>


                <span class="zfi-success-quote-icon">
                    <i class="fa fa-quote-right"></i>
                </span>

            </div>

        </div>

    </article>
</div>

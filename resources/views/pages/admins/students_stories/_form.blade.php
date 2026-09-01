@php
    $studentStory = $studentStory ?? null;
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please correct the following errors:</strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Student information -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h2 class="h5 mb-0">
            <i class="bi bi-person me-2 text-primary"></i>
            Student Information
        </h2>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-12 col-md-6">
                <label for="name" class="form-label fw-semibold">
                    Full Name <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $studentStory?->name) }}"
                    required
                >

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="email" class="form-label fw-semibold">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $studentStory?->email) }}"
                >

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="program" class="form-label fw-semibold">
                    Program
                </label>

                <input
                    type="text"
                    name="program"
                    id="program"
                    class="form-control"
                    value="{{ old('program', $studentStory?->program) }}"
                    placeholder="BS Computer Science"
                >
            </div>

            <div class="col-12 col-md-6">
                <label for="department" class="form-label fw-semibold">
                    Department
                </label>

                <input
                    type="text"
                    name="department"
                    id="department"
                    class="form-control"
                    value="{{ old(
                        'department',
                        $studentStory?->department
                    ) }}"
                >
            </div>

            <div class="col-12 col-md-4">
                <label
                    for="graduation_year"
                    class="form-label fw-semibold"
                >
                    Graduation Year
                </label>

                <input
                    type="number"
                    name="graduation_year"
                    id="graduation_year"
                    class="form-control"
                    value="{{ old(
                        'graduation_year',
                        $studentStory?->graduation_year
                    ) }}"
                    min="1950"
                    max="{{ now()->addYear()->year }}"
                >
            </div>

            <div class="col-12 col-md-4">
                <label for="job_title" class="form-label fw-semibold">
                    Job Title
                </label>

                <input
                    type="text"
                    name="job_title"
                    id="job_title"
                    class="form-control"
                    value="{{ old(
                        'job_title',
                        $studentStory?->job_title
                    ) }}"
                >
            </div>

            <div class="col-12 col-md-4">
                <label for="company" class="form-label fw-semibold">
                    Company
                </label>

                <input
                    type="text"
                    name="company"
                    id="company"
                    class="form-control"
                    value="{{ old('company', $studentStory?->company) }}"
                >
            </div>

            <div class="col-12">
                <label for="location" class="form-label fw-semibold">
                    Location
                </label>

                <input
                    type="text"
                    name="location"
                    id="location"
                    class="form-control"
                    value="{{ old('location', $studentStory?->location) }}"
                    placeholder="City, Country"
                >
            </div>

        </div>
    </div>
</div>

<!-- Story information -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h2 class="h5 mb-0">
            <i class="bi bi-journal-text me-2 text-primary"></i>
            Story Information
        </h2>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-12">
                <label for="story_title" class="form-label fw-semibold">
                    Story Title <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="story_title"
                    id="story_title"
                    class="form-control
                        @error('story_title') is-invalid @enderror"
                    value="{{ old(
                        'story_title',
                        $studentStory?->story_title
                    ) }}"
                    required
                >

                @error('story_title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label
                    for="short_description"
                    class="form-label fw-semibold"
                >
                    Short Description
                    <span class="text-danger">*</span>
                </label>

                <textarea
                    name="short_description"
                    id="short_description"
                    rows="3"
                    maxlength="1000"
                    class="form-control
                        @error('short_description') is-invalid @enderror"
                    required
                >{{ old(
                    'short_description',
                    $studentStory?->short_description
                ) }}</textarea>

                @error('short_description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="story" class="form-label fw-semibold">
                    Full Story <span class="text-danger">*</span>
                </label>

                <textarea
                    name="story"
                    id="story"
                    rows="9"
                    class="form-control
                        @error('story') is-invalid @enderror"
                    required
                >{{ old('story', $studentStory?->story) }}</textarea>

                @error('story')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="quote" class="form-label fw-semibold">
                    Student Quote
                </label>

                <textarea
                    name="quote"
                    id="quote"
                    rows="3"
                    maxlength="1000"
                    class="form-control"
                >{{ old('quote', $studentStory?->quote) }}</textarea>
            </div>

        </div>
    </div>
</div>

<!-- Media -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h2 class="h5 mb-0">
            <i class="bi bi-camera-reels me-2 text-primary"></i>
            Story Media
        </h2>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-12">
                <label for="media_type" class="form-label fw-semibold">
                    Media Type <span class="text-danger">*</span>
                </label>

                <select
                    name="media_type"
                    id="media_type"
                    class="form-select"
                    required
                >
                    <option
                        value="image"
                        @selected(
                            old(
                                'media_type',
                                $studentStory?->media_type ?? 'image'
                            ) === 'image'
                        )
                    >
                        Image Story
                    </option>

                    <option
                        value="video"
                        @selected(
                            old(
                                'media_type',
                                $studentStory?->media_type
                            ) === 'video'
                        )
                    >
                        Video Story
                    </option>
                </select>
            </div>

            <div class="col-12" id="imageFields">
                <label for="image" class="form-label fw-semibold">
                    Story Image
                </label>

                <input
                    type="file"
                    name="image"
                    id="image"
                    class="form-control @error('image') is-invalid @enderror"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <div class="form-text">
                    JPG, PNG or WEBP. Maximum size: 4 MB.
                </div>

                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if ($studentStory?->image_url)
                    <div class="mt-3">
                        <p class="small fw-semibold mb-2">
                            Current image
                        </p>

                        <img
                            src="{{ $studentStory->image_url }}"
                            alt="{{ $studentStory->name }}"
                            class="img-thumbnail object-fit-cover"
                            width="160"
                            height="110"
                        >
                    </div>
                @endif
            </div>

            <div class="col-12" id="videoFields">
                <div class="row g-3">

                    <div class="col-12 col-md-6">
                        <label for="video" class="form-label fw-semibold">
                            Upload Video
                        </label>

                        <input
                            type="file"
                            name="video"
                            id="video"
                            class="form-control
                                @error('video') is-invalid @enderror"
                            accept=".mp4,.webm,.mov"
                        >

                        <div class="form-text">
                            MP4, WEBM or MOV. Maximum size: 50 MB.
                        </div>

                        @error('video')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        @if ($studentStory?->video_file_url)
                            <video
                                class="mt-3 rounded"
                                width="260"
                                controls
                            >
                                <source
                                    src="{{ $studentStory->video_file_url }}"
                                >
                            </video>
                        @endif
                    </div>

                    <div class="col-12 col-md-6">
                        <label
                            for="video_url"
                            class="form-label fw-semibold"
                        >
                            External Video URL
                        </label>

                        <input
                            type="url"
                            name="video_url"
                            id="video_url"
                            class="form-control
                                @error('video_url') is-invalid @enderror"
                            value="{{ old(
                                'video_url',
                                $studentStory?->video_url
                            ) }}"
                            placeholder="YouTube or Vimeo URL"
                        >

                        @error('video_url')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Links -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h2 class="h5 mb-0">
            <i class="bi bi-link-45deg me-2 text-primary"></i>
            Social and Professional Links
        </h2>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-12 col-md-6">
                <label
                    for="social_post_url"
                    class="form-label fw-semibold"
                >
                    Social Media Post Link
                </label>

                <input
                    type="url"
                    name="social_post_url"
                    id="social_post_url"
                    class="form-control"
                    value="{{ old(
                        'social_post_url',
                        $studentStory?->social_post_url
                    ) }}"
                    placeholder="Instagram, Facebook or another post"
                >
            </div>

            <div class="col-12 col-md-6">
                <label
                    for="professional_url"
                    class="form-label fw-semibold"
                >
                    Professional Profile Link
                </label>

                <input
                    type="url"
                    name="professional_url"
                    id="professional_url"
                    class="form-control"
                    value="{{ old(
                        'professional_url',
                        $studentStory?->professional_url
                    ) }}"
                    placeholder="LinkedIn or portfolio URL"
                >
            </div>

        </div>
    </div>
</div>

<!-- Publishing -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h2 class="h5 mb-0">
            <i class="bi bi-gear me-2 text-primary"></i>
            Publishing Settings
        </h2>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-12 col-md-4">
                <label for="sort_order" class="form-label fw-semibold">
                    Sort Order
                </label>

                <input
                    type="number"
                    name="sort_order"
                    id="sort_order"
                    min="0"
                    class="form-control"
                    value="{{ old(
                        'sort_order',
                        $studentStory?->sort_order ?? 0
                    ) }}"
                >
            </div>

            <div class="col-12 col-md-4">
                <label
                    for="published_at"
                    class="form-label fw-semibold"
                >
                    Publish Date
                </label>

                <input
                    type="datetime-local"
                    name="published_at"
                    id="published_at"
                    class="form-control"
                    value="{{ old(
                        'published_at',
                        $studentStory?->published_at
                            ?->format('Y-m-d\TH:i')
                    ) }}"
                >
            </div>

            <div class="col-12 col-md-2 d-flex align-items-end">
                <div class="form-check form-switch mb-2">
                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        class="form-check-input"
                        @checked(
                            (bool) old(
                                'is_active',
                                $studentStory?->is_active ?? true
                            )
                        )
                    >

                    <label
                        for="is_active"
                        class="form-check-label"
                    >
                        Active
                    </label>
                </div>
            </div>

            <div class="col-12 col-md-2 d-flex align-items-end">
                <div class="form-check form-switch mb-2">
                    <input
                        type="checkbox"
                        name="is_featured"
                        id="is_featured"
                        value="1"
                        class="form-check-input"
                        @checked(
                            (bool) old(
                                'is_featured',
                                $studentStory?->is_featured ?? false
                            )
                        )
                    >

                    <label
                        for="is_featured"
                        class="form-check-label"
                    >
                        Featured
                    </label>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="d-flex justify-content-between mb-4">
    <a
        href="{{ route('admin.student-stories.index') }}"
        class="btn btn-outline-secondary"
    >
        <i class="bi bi-arrow-left me-1"></i>
        Cancel
    </a>

    <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-check-circle me-1"></i>
        {{ $submitButtonText }}
    </button>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mediaType = document.getElementById('media_type');
            const imageFields = document.getElementById('imageFields');
            const videoFields = document.getElementById('videoFields');

            function toggleMediaFields() {
                const isImage = mediaType.value === 'image';

                imageFields.classList.toggle('d-none', !isImage);
                videoFields.classList.toggle('d-none', isImage);
            }

            mediaType.addEventListener('change', toggleMediaFields);

            toggleMediaFields();
        });
    </script>
@endpush
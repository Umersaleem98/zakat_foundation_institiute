@php
    $alumni = $alumni ?? null;
@endphp

<!-- Validation errors -->
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center mb-2">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Please correct the following errors:</strong>
        </div>

        <ul class="mb-0 ps-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Close"
        ></button>
    </div>
@endif

<!-- Personal information -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h2 class="h5 fw-bold mb-1">
            <i class="bi bi-person-circle text-primary me-2"></i>
            Personal Information
        </h2>

        <p class="small text-muted mb-0">
            Enter the alumnus's basic personal details.
        </p>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <!-- Name -->
            <div class="col-12 col-md-6">
                <label for="name" class="form-label fw-semibold">
                    Full Name <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $alumni?->name) }}"
                    placeholder="Enter full name"
                    maxlength="255"
                    required
                >

                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Email -->
            <div class="col-12 col-md-6">
                <label for="email" class="form-label fw-semibold">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $alumni?->email) }}"
                    placeholder="example@email.com"
                    maxlength="255"
                >

                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Phone -->
            <div class="col-12 col-md-6">
                <label for="phone" class="form-label fw-semibold">
                    Phone Number
                </label>

                <input
                    type="text"
                    name="phone"
                    id="phone"
                    class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone', $alumni?->phone) }}"
                    placeholder="+92 300 1234567"
                    maxlength="30"
                >

                @error('phone')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Location -->
            <div class="col-12 col-md-6">
                <label for="location" class="form-label fw-semibold">
                    Current Location
                </label>

                <input
                    type="text"
                    name="location"
                    id="location"
                    class="form-control @error('location') is-invalid @enderror"
                    value="{{ old('location', $alumni?->location) }}"
                    placeholder="City, Country"
                    maxlength="255"
                >

                @error('location')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Profile image -->
            <div class="col-12">
                <label for="image" class="form-label fw-semibold">
                    Profile Image
                </label>

                <input
                    type="file"
                    name="image"
                    id="image"
                    class="form-control @error('image') is-invalid @enderror"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                >

                <div class="form-text">
                    Accepted formats: JPG, JPEG, PNG and WEBP. Maximum size: 2 MB.
                </div>

                @error('image')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <!-- Current image -->
                @if ($alumni?->image)
                    <div class="mt-3" id="currentImageContainer">
                        <p class="small fw-semibold mb-2">
                            Current image:
                        </p>

                        <img
                            src="{{ asset(
                                'templates/images/alumni/' . $alumni->image
                            ) }}"
                            alt="{{ $alumni->name }}"
                            class="img-thumbnail object-fit-cover"
                            width="130"
                            height="130"
                        >

                        <p class="small text-muted mt-1 mb-0">
                            {{ $alumni->image }}
                        </p>
                    </div>
                @endif

                <!-- New image preview -->
                <div class="mt-3 d-none" id="imagePreviewContainer">
                    <p class="small fw-semibold mb-2">
                        New image preview:
                    </p>

                    <img
                        src=""
                        alt="Image preview"
                        id="imagePreview"
                        class="img-thumbnail object-fit-cover"
                        width="130"
                        height="130"
                    >
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Academic information -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h2 class="h5 fw-bold mb-1">
            <i class="bi bi-mortarboard-fill text-primary me-2"></i>
            Academic Information
        </h2>

        <p class="small text-muted mb-0">
            Add the alumnus's program and graduation details.
        </p>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <!-- Program -->
            <div class="col-12 col-md-6">
                <label for="program" class="form-label fw-semibold">
                    Program
                </label>

                <input
                    type="text"
                    name="program"
                    id="program"
                    class="form-control @error('program') is-invalid @enderror"
                    value="{{ old('program', $alumni?->program) }}"
                    placeholder="For example: BS Computer Science"
                    maxlength="255"
                >

                @error('program')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Department -->
            <div class="col-12 col-md-6">
                <label for="department" class="form-label fw-semibold">
                    Department
                </label>

                <input
                    type="text"
                    name="department"
                    id="department"
                    class="form-control @error('department') is-invalid @enderror"
                    value="{{ old('department', $alumni?->department) }}"
                    placeholder="Enter department"
                    maxlength="255"
                >

                @error('department')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Graduation year -->
            <div class="col-12 col-md-6">
                <label for="graduation_year" class="form-label fw-semibold">
                    Graduation Year
                </label>

                <input
                    type="number"
                    name="graduation_year"
                    id="graduation_year"
                    class="form-control
                        @error('graduation_year') is-invalid @enderror"
                    value="{{ old(
                        'graduation_year',
                        $alumni?->graduation_year
                    ) }}"
                    placeholder="For example: 2024"
                    min="1950"
                    max="{{ now()->addYear()->year }}"
                >

                @error('graduation_year')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>
    </div>
</div>

<!-- Professional information -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h2 class="h5 fw-bold mb-1">
            <i class="bi bi-briefcase-fill text-primary me-2"></i>
            Professional Information
        </h2>

        <p class="small text-muted mb-0">
            Enter the alumnus's current professional details.
        </p>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <!-- Job title -->
            <div class="col-12 col-md-6">
                <label for="job_title" class="form-label fw-semibold">
                    Job Title
                </label>

                <input
                    type="text"
                    name="job_title"
                    id="job_title"
                    class="form-control @error('job_title') is-invalid @enderror"
                    value="{{ old('job_title', $alumni?->job_title) }}"
                    placeholder="For example: Software Engineer"
                    maxlength="255"
                >

                @error('job_title')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Company -->
            <div class="col-12 col-md-6">
                <label for="company" class="form-label fw-semibold">
                    Company or Organization
                </label>

                <input
                    type="text"
                    name="company"
                    id="company"
                    class="form-control @error('company') is-invalid @enderror"
                    value="{{ old('company', $alumni?->company) }}"
                    placeholder="Enter company or organization"
                    maxlength="255"
                >

                @error('company')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>
    </div>
</div>

<!-- Alumni story -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h2 class="h5 fw-bold mb-1">
            <i class="bi bi-book-fill text-primary me-2"></i>
            Alumni Story
        </h2>

        <p class="small text-muted mb-0">
            Add the title, summary and complete alumni success story.
        </p>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <!-- Story title -->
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
                    value="{{ old('story_title', $alumni?->story_title) }}"
                    placeholder="Enter an attractive story title"
                    maxlength="255"
                    required
                >

                @error('story_title')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Short description -->
            <div class="col-12">
                <label
                    for="short_description"
                    class="form-label fw-semibold"
                >
                    Short Description <span class="text-danger">*</span>
                </label>

                <textarea
                    name="short_description"
                    id="short_description"
                    rows="3"
                    maxlength="1000"
                    class="form-control
                        @error('short_description') is-invalid @enderror"
                    placeholder="Write a short introduction for the alumni card"
                    required
                >{{ old(
                    'short_description',
                    $alumni?->short_description
                ) }}</textarea>

                <div class="form-text">
                    Maximum 1,000 characters.
                </div>

                @error('short_description')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Full story -->
            <div class="col-12">
                <label for="story" class="form-label fw-semibold">
                    Full Story <span class="text-danger">*</span>
                </label>

                <textarea
                    name="story"
                    id="story"
                    rows="10"
                    class="form-control @error('story') is-invalid @enderror"
                    placeholder="Write the complete alumni success story"
                    required
                >{{ old('story', $alumni?->story) }}</textarea>

                @error('story')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Quote -->
            <div class="col-12">
                <label for="quote" class="form-label fw-semibold">
                    Alumni Quote
                </label>

                <textarea
                    name="quote"
                    id="quote"
                    rows="3"
                    maxlength="1000"
                    class="form-control @error('quote') is-invalid @enderror"
                    placeholder="Enter an inspirational quotation from the alumnus"
                >{{ old('quote', $alumni?->quote) }}</textarea>

                @error('quote')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>
    </div>
</div>

<!-- Social media links -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h2 class="h5 fw-bold mb-1">
            <i class="bi bi-share-fill text-primary me-2"></i>
            Social Links
        </h2>

        <p class="small text-muted mb-0">
            Add complete URLs, including https://
        </p>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <!-- LinkedIn -->
            <div class="col-12 col-md-6">
                <label for="linkedin_url" class="form-label fw-semibold">
                    <i class="bi bi-linkedin text-primary me-1"></i>
                    LinkedIn URL
                </label>

                <input
                    type="url"
                    name="linkedin_url"
                    id="linkedin_url"
                    class="form-control
                        @error('linkedin_url') is-invalid @enderror"
                    value="{{ old('linkedin_url', $alumni?->linkedin_url) }}"
                    placeholder="https://linkedin.com/in/username"
                    maxlength="500"
                >

                @error('linkedin_url')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Facebook -->
            <div class="col-12 col-md-6">
                <label for="facebook_url" class="form-label fw-semibold">
                    <i class="bi bi-facebook text-primary me-1"></i>
                    Facebook URL
                </label>

                <input
                    type="url"
                    name="facebook_url"
                    id="facebook_url"
                    class="form-control
                        @error('facebook_url') is-invalid @enderror"
                    value="{{ old('facebook_url', $alumni?->facebook_url) }}"
                    placeholder="https://facebook.com/username"
                    maxlength="500"
                >

                @error('facebook_url')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Instagram -->
            <div class="col-12 col-md-6">
                <label for="instagram_url" class="form-label fw-semibold">
                    <i class="bi bi-instagram text-danger me-1"></i>
                    Instagram URL
                </label>

                <input
                    type="url"
                    name="instagram_url"
                    id="instagram_url"
                    class="form-control
                        @error('instagram_url') is-invalid @enderror"
                    value="{{ old('instagram_url', $alumni?->instagram_url) }}"
                    placeholder="https://instagram.com/username"
                    maxlength="500"
                >

                @error('instagram_url')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Website -->
            <div class="col-12 col-md-6">
                <label for="website_url" class="form-label fw-semibold">
                    <i class="bi bi-globe me-1"></i>
                    Website URL
                </label>

                <input
                    type="url"
                    name="website_url"
                    id="website_url"
                    class="form-control
                        @error('website_url') is-invalid @enderror"
                    value="{{ old('website_url', $alumni?->website_url) }}"
                    placeholder="https://example.com"
                    maxlength="500"
                >

                @error('website_url')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>
    </div>
</div>

<!-- Publishing settings -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h2 class="h5 fw-bold mb-1">
            <i class="bi bi-gear-fill text-primary me-2"></i>
            Publishing Settings
        </h2>

        <p class="small text-muted mb-0">
            Control where and when the alumni story is displayed.
        </p>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <!-- Sort order -->
            <div class="col-12 col-md-6">
                <label for="sort_order" class="form-label fw-semibold">
                    Sort Order
                </label>

                <input
                    type="number"
                    name="sort_order"
                    id="sort_order"
                    class="form-control
                        @error('sort_order') is-invalid @enderror"
                    value="{{ old('sort_order', $alumni?->sort_order ?? 0) }}"
                    min="0"
                >

                <div class="form-text">
                    Smaller numbers appear first.
                </div>

                @error('sort_order')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Published date -->
            <div class="col-12 col-md-6">
                <label for="published_at" class="form-label fw-semibold">
                    Publish Date and Time
                </label>

                <input
                    type="datetime-local"
                    name="published_at"
                    id="published_at"
                    class="form-control
                        @error('published_at') is-invalid @enderror"
                    value="{{ old(
                        'published_at',
                        $alumni?->published_at?->format('Y-m-d\TH:i')
                    ) }}"
                >

                <div class="form-text">
                    Leave empty to make it available immediately.
                </div>

                @error('published_at')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Active -->
            <div class="col-12 col-md-6">
                <div class="form-check form-switch border rounded p-3 ps-5">
                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        class="form-check-input"
                        @checked(
                            (bool) old(
                                'is_active',
                                $alumni?->is_active ?? true
                            )
                        )
                    >

                    <label
                        for="is_active"
                        class="form-check-label fw-semibold"
                    >
                        Active Story
                    </label>

                    <div class="small text-muted">
                        Display this story on the public website.
                    </div>
                </div>
            </div>

            <!-- Featured -->
            <div class="col-12 col-md-6">
                <div class="form-check form-switch border rounded p-3 ps-5">
                    <input
                        type="checkbox"
                        name="is_featured"
                        id="is_featured"
                        value="1"
                        class="form-check-input"
                        @checked(
                            (bool) old(
                                'is_featured',
                                $alumni?->is_featured ?? false
                            )
                        )
                    >

                    <label
                        for="is_featured"
                        class="form-check-label fw-semibold"
                    >
                        Featured Story
                    </label>

                    <div class="small text-muted">
                        Highlight this story in the featured section.
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Form actions -->
<div
    class="card border-0 shadow-sm sticky-bottom mb-4"
    style="z-index: 10;"
>
    <div class="card-body bg-white">
        <div
            class="d-flex flex-column flex-sm-row
                justify-content-between align-items-sm-center gap-3"
        >
            <a
                href="{{ route('admin.alumni.index') }}"
                class="btn btn-outline-secondary"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Cancel
            </a>

            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-circle-fill me-1"></i>

                {{ $submitButtonText }}
            </button>
        </div>
    </div>
</div>
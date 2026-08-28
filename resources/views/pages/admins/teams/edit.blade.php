@include('layouts.admin.head')

<title>Edit Team Member | ZFI Admin</title>

<body>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="app-wrapper">

    @include('layouts.admin.sidebar')

    <div class="main-wrapper">

        @include('layouts.admin.header')

        <main class="content">

            <!-- Page heading -->
            <div class="page-head fade-in mb-4">
                <div>
                    <h2 class="mb-1">Edit Team Member</h2>

                    <p class="text-muted mb-0">
                        Update {{ $team->name }}'s information.
                    </p>
                </div>

                <a
                    href="{{ route('admin.teams.index') }}"
                    class="btn btn-outline-secondary"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </a>
            </div>

            <!-- Errors -->
            @if ($errors->any())
                <div
                    class="alert alert-danger alert-dismissible fade show"
                    role="alert"
                >
                    <strong>Please correct these errors:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>
                </div>
            @endif

            <form
                action="{{ route('admin.teams.update', $team->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div class="row g-4">

                    <!-- Main form -->
                    <div class="col-lg-8">

                        <!-- Basic information -->
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white py-3">
                                <h5 class="mb-0">
                                    <i class="bi bi-person-vcard text-primary me-2"></i>
                                    Basic Information
                                </h5>
                            </div>

                            <div class="card-body">
                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label for="name" class="form-label">
                                            Full Name
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            name="name"
                                            id="name"
                                            value="{{ old('name', $team->name) }}"
                                            class="form-control
                                                @error('name') is-invalid @enderror"
                                            required
                                        >

                                        @error('name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="category" class="form-label">
                                            Category
                                            <span class="text-danger">*</span>
                                        </label>

                                        <select
                                            name="category"
                                            id="category"
                                            class="form-select
                                                @error('category') is-invalid @enderror"
                                            required
                                        >
                                            <option value="">Select category</option>

                                            @foreach ($categories as $value => $label)
                                                <option
                                                    value="{{ $value }}"
                                                    @selected(
                                                        old(
                                                            'category',
                                                            $team->category
                                                        ) === $value
                                                    )
                                                >
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('category')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="designation" class="form-label">
                                            Designation
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            name="designation"
                                            id="designation"
                                            value="{{ old(
                                                'designation',
                                                $team->designation
                                            ) }}"
                                            class="form-control
                                                @error('designation') is-invalid @enderror"
                                            required
                                        >

                                        @error('designation')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="department" class="form-label">
                                            Department
                                        </label>

                                        <input
                                            type="text"
                                            name="department"
                                            id="department"
                                            value="{{ old(
                                                'department',
                                                $team->department
                                            ) }}"
                                            class="form-control
                                                @error('department') is-invalid @enderror"
                                        >

                                        @error('department')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="qualification" class="form-label">
                                            Qualification
                                        </label>

                                        <input
                                            type="text"
                                            name="qualification"
                                            id="qualification"
                                            value="{{ old(
                                                'qualification',
                                                $team->qualification
                                            ) }}"
                                            class="form-control
                                                @error('qualification') is-invalid @enderror"
                                        >

                                        @error('qualification')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="specialization" class="form-label">
                                            Specialization
                                        </label>

                                        <input
                                            type="text"
                                            name="specialization"
                                            id="specialization"
                                            value="{{ old(
                                                'specialization',
                                                $team->specialization
                                            ) }}"
                                            class="form-control
                                                @error('specialization') is-invalid @enderror"
                                        >

                                        @error('specialization')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="experience" class="form-label">
                                            Experience
                                        </label>

                                        <div class="input-group">
                                            <input
                                                type="number"
                                                name="experience"
                                                id="experience"
                                                value="{{ old(
                                                    'experience',
                                                    $team->experience
                                                ) }}"
                                                class="form-control
                                                    @error('experience') is-invalid @enderror"
                                                min="0"
                                                max="80"
                                            >

                                            <span class="input-group-text">
                                                Years
                                            </span>

                                            @error('experience')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="display_order" class="form-label">
                                            Display Order
                                        </label>

                                        <input
                                            type="number"
                                            name="display_order"
                                            id="display_order"
                                            value="{{ old(
                                                'display_order',
                                                $team->display_order
                                            ) }}"
                                            class="form-control
                                                @error('display_order') is-invalid @enderror"
                                            min="0"
                                        >

                                        @error('display_order')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="bio" class="form-label">
                                            Biography
                                        </label>

                                        <textarea
                                            name="bio"
                                            id="bio"
                                            rows="6"
                                            maxlength="5000"
                                            class="form-control
                                                @error('bio') is-invalid @enderror"
                                        >{{ old('bio', $team->bio) }}</textarea>

                                        @error('bio')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Contact information -->
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white py-3">
                                <h5 class="mb-0">
                                    <i class="bi bi-envelope text-primary me-2"></i>
                                    Contact Information
                                </h5>
                            </div>

                            <div class="card-body">
                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Email Address
                                        </label>

                                        <input
                                            type="email"
                                            name="email"
                                            value="{{ old('email', $team->email) }}"
                                            class="form-control
                                                @error('email') is-invalid @enderror"
                                        >

                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Phone Number
                                        </label>

                                        <input
                                            type="text"
                                            name="phone"
                                            value="{{ old('phone', $team->phone) }}"
                                            class="form-control
                                                @error('phone') is-invalid @enderror"
                                        >

                                        @error('phone')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Social links -->
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white py-3">
                                <h5 class="mb-0">
                                    <i class="bi bi-share text-primary me-2"></i>
                                    Social and Website Links
                                </h5>
                            </div>

                            <div class="card-body">
                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            LinkedIn URL
                                        </label>

                                        <input
                                            type="url"
                                            name="linkedin_url"
                                            value="{{ old(
                                                'linkedin_url',
                                                $team->linkedin_url
                                            ) }}"
                                            class="form-control
                                                @error('linkedin_url') is-invalid @enderror"
                                        >

                                        @error('linkedin_url')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Facebook URL
                                        </label>

                                        <input
                                            type="url"
                                            name="facebook_url"
                                            value="{{ old(
                                                'facebook_url',
                                                $team->facebook_url
                                            ) }}"
                                            class="form-control
                                                @error('facebook_url') is-invalid @enderror"
                                        >

                                        @error('facebook_url')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Twitter/X URL
                                        </label>

                                        <input
                                            type="url"
                                            name="twitter_url"
                                            value="{{ old(
                                                'twitter_url',
                                                $team->twitter_url
                                            ) }}"
                                            class="form-control
                                                @error('twitter_url') is-invalid @enderror"
                                        >

                                        @error('twitter_url')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Website URL
                                        </label>

                                        <input
                                            type="url"
                                            name="website_url"
                                            value="{{ old(
                                                'website_url',
                                                $team->website_url
                                            ) }}"
                                            class="form-control
                                                @error('website_url') is-invalid @enderror"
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

                    </div>

                    <!-- Right side -->
                    <div class="col-lg-4">

                        <!-- Current image -->
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white py-3">
                                <h5 class="mb-0">
                                    <i class="bi bi-image text-primary me-2"></i>
                                    Profile Image
                                </h5>
                            </div>

                            <div class="card-body text-center">

                                @if ($team->image)
                                    <img
                                        src="{{ asset(
                                            'template/images/teams/' .
                                            $team->image
                                        ) }}"
                                        alt="{{ $team->name }}"
                                        id="imagePreview"
                                        class="rounded-circle border
                                            mx-auto mb-3"
                                        width="160"
                                        height="160"
                                        style="object-fit: cover;"
                                    >

                                    <div
                                        id="imagePlaceholder"
                                        class="d-none"
                                    ></div>
                                @else
                                    <div
                                        id="imagePlaceholder"
                                        class="rounded-circle bg-light border
                                            d-flex align-items-center
                                            justify-content-center
                                            mx-auto mb-3"
                                        style="width: 160px; height: 160px;"
                                    >
                                        <i
                                            class="bi bi-person text-muted"
                                            style="font-size: 70px;"
                                        ></i>
                                    </div>

                                    <img
                                        src=""
                                        alt="Image preview"
                                        id="imagePreview"
                                        class="rounded-circle border
                                            mx-auto mb-3 d-none"
                                        width="160"
                                        height="160"
                                        style="object-fit: cover;"
                                    >
                                @endif

                                <input
                                    type="file"
                                    name="image"
                                    id="image"
                                    class="form-control
                                        @error('image') is-invalid @enderror"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >

                                <small class="text-muted d-block mt-2">
                                    Leave empty to keep the current image.
                                </small>

                                @error('image')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white py-3">
                                <h5 class="mb-0">Status</h5>
                            </div>

                            <div class="card-body">
                                <input
                                    type="hidden"
                                    name="is_active"
                                    value="0"
                                >

                                <div class="form-check form-switch">
                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        id="is_active"
                                        value="1"
                                        class="form-check-input"
                                        @checked(
                                            old(
                                                'is_active',
                                                $team->is_active
                                            ) == 1
                                        )
                                    >

                                    <label
                                        for="is_active"
                                        class="form-check-label"
                                    >
                                        Active Member
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <button
                                    type="submit"
                                    class="btn btn-primary w-100 mb-2"
                                >
                                    <i class="bi bi-check-circle me-1"></i>
                                    Update Team Member
                                </button>

                                <a
                                    href="{{ route('admin.teams.index') }}"
                                    class="btn btn-outline-secondary w-100"
                                >
                                    Cancel
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </form>

        </main>
    </div>
</div>

@include('layouts.admin.themecustomize')
@include('layouts.admin.script')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');
        const imagePlaceholder =
            document.getElementById('imagePlaceholder');

        imageInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                imagePreview.src = event.target.result;
                imagePreview.classList.remove('d-none');

                if (imagePlaceholder) {
                    imagePlaceholder.classList.add('d-none');
                }
            };

            reader.readAsDataURL(file);
        });
    });
</script>

</body>
</html>
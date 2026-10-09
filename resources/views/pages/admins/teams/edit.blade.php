@include('layouts.admin.head')

<title>Edit Team Member | ZFI Admin</title>

<body>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="app-wrapper">

    @include('layouts.admin.sidebar')

    <div class="main-wrapper">

        @include('layouts.admin.header')

        <main class="content">

            {{-- =========================================================
                 PAGE HEADING
            ========================================================== --}}

            <div class="page-head fade-in mb-4">

                <div>

                    <h2 class="mb-1">
                        Edit Team Member
                    </h2>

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



            {{-- =========================================================
                 VALIDATION ERRORS
            ========================================================== --}}

            @if ($errors->any())

                <div
                    class="alert alert-danger alert-dismissible fade show"
                    role="alert"
                >

                    <strong>
                        Please correct the following errors:
                    </strong>


                    <ul class="mb-0 mt-2">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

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



            {{-- =========================================================
                 EDIT FORM
            ========================================================== --}}

            <form
                action="{{ route('admin.teams.update', $team->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')


                <div class="row g-4">


                    {{-- =================================================
                         LEFT COLUMN
                    ================================================== --}}

                    <div class="col-lg-8">


                        {{-- =============================================
                             BASIC INFORMATION
                        ============================================== --}}

                        <div class="card border-0 shadow-sm mb-4">

                            <div class="card-header bg-white py-3">

                                <h5 class="mb-0">

                                    <i class="bi bi-person-vcard text-primary me-2"></i>

                                    Basic Information

                                </h5>

                            </div>


                            <div class="card-body">

                                <div class="row g-3">


                                    {{-- FULL NAME --}}

                                    <div class="col-md-6">

                                        <label
                                            for="name"
                                            class="form-label"
                                        >
                                            Full Name

                                            <span class="text-danger">*</span>
                                        </label>


                                        <input
                                            type="text"
                                            name="name"
                                            id="name"
                                            value="{{ old('name', $team->name) }}"
                                            class="form-control @error('name') is-invalid @enderror"
                                            placeholder="Enter full name"
                                            maxlength="150"
                                            required
                                        >


                                        @error('name')

                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>

                                        @enderror

                                    </div>



                                    {{-- CATEGORY --}}

                                    <div class="col-md-6">

                                        <label
                                            for="category"
                                            class="form-label"
                                        >
                                            Category

                                            <span class="text-danger">*</span>
                                        </label>


                                        <select
                                            name="category"
                                            id="category"
                                            class="form-select @error('category') is-invalid @enderror"
                                            required
                                        >

                                            <option value="">
                                                Select category
                                            </option>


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



                                    {{-- DESIGNATION --}}

                                    <div class="col-md-8">

                                        <label
                                            for="designation"
                                            class="form-label"
                                        >
                                            Designation

                                            <span class="text-danger">*</span>
                                        </label>


                                        <input
                                            type="text"
                                            name="designation"
                                            id="designation"
                                            value="{{ old('designation', $team->designation) }}"
                                            class="form-control @error('designation') is-invalid @enderror"
                                            placeholder="e.g. Executive Director, Assistant Professor"
                                            maxlength="150"
                                            required
                                        >


                                        @error('designation')

                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>

                                        @enderror

                                    </div>



                                    {{-- DISPLAY ORDER --}}

                                    <div class="col-md-4">

                                        <label
                                            for="display_order"
                                            class="form-label"
                                        >
                                            Display Order
                                        </label>


                                        <input
                                            type="number"
                                            name="display_order"
                                            id="display_order"
                                            value="{{ old('display_order', $team->display_order) }}"
                                            class="form-control @error('display_order') is-invalid @enderror"
                                            min="0"
                                        >


                                        <small class="text-muted">
                                            Lower numbers appear first.
                                        </small>


                                        @error('display_order')

                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>

                                        @enderror

                                    </div>



                                    {{-- BIOGRAPHY --}}

                                    <div class="col-12">

                                        <label
                                            for="bio"
                                            class="form-label"
                                        >
                                            Biography
                                        </label>


                                        <textarea
                                            name="bio"
                                            id="bio"
                                            rows="8"
                                            maxlength="5000"
                                            class="form-control @error('bio') is-invalid @enderror"
                                            placeholder="Enter professional biography..."
                                        >{{ old('bio', $team->bio) }}</textarea>


                                        <div class="d-flex justify-content-between mt-1">

                                            <small class="text-muted">
                                                Maximum 5,000 characters.
                                            </small>

                                            <small
                                                class="text-muted"
                                                id="bioCounter"
                                            >
                                                0 / 5000
                                            </small>

                                        </div>


                                        @error('bio')

                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>

                                        @enderror

                                    </div>

                                </div>

                            </div>

                        </div>



                        {{-- =============================================
                             CONTACT INFORMATION
                        ============================================== --}}

                        <div class="card border-0 shadow-sm mb-4">

                            <div class="card-header bg-white py-3">

                                <h5 class="mb-0">

                                    <i class="bi bi-envelope text-primary me-2"></i>

                                    Contact Information

                                </h5>

                            </div>


                            <div class="card-body">

                                <div class="row g-3">


                                    {{-- EMAIL --}}

                                    <div class="col-md-6">

                                        <label
                                            for="email"
                                            class="form-label"
                                        >
                                            Email Address
                                        </label>


                                        <input
                                            type="email"
                                            name="email"
                                            id="email"
                                            value="{{ old('email', $team->email) }}"
                                            class="form-control @error('email') is-invalid @enderror"
                                            placeholder="name@example.com"
                                            maxlength="255"
                                        >


                                        @error('email')

                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>

                                        @enderror

                                    </div>



                                    {{-- PHONE --}}

                                    <div class="col-md-6">

                                        <label
                                            for="phone"
                                            class="form-label"
                                        >
                                            Phone Number
                                        </label>


                                        <input
                                            type="text"
                                            name="phone"
                                            id="phone"
                                            value="{{ old('phone', $team->phone) }}"
                                            class="form-control @error('phone') is-invalid @enderror"
                                            placeholder="+1 000 000 0000"
                                            maxlength="30"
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



                        {{-- =============================================
                             PROFESSIONAL NETWORKS
                        ============================================== --}}

                        <div class="card border-0 shadow-sm">

                            <div class="card-header bg-white py-3">

                                <h5 class="mb-0">

                                    <i class="bi bi-share text-primary me-2"></i>

                                    Professional Networks

                                </h5>

                            </div>


                            <div class="card-body">

                                <div class="row g-3">


                                    {{-- LINKEDIN --}}

                                    <div class="col-md-6">

                                        <label
                                            for="linkedin_url"
                                            class="form-label"
                                        >
                                            LinkedIn URL
                                        </label>


                                        <input
                                            type="url"
                                            name="linkedin_url"
                                            id="linkedin_url"
                                            value="{{ old('linkedin_url', $team->linkedin_url) }}"
                                            class="form-control @error('linkedin_url') is-invalid @enderror"
                                            placeholder="https://linkedin.com/in/username"
                                            maxlength="255"
                                        >


                                        @error('linkedin_url')

                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>

                                        @enderror

                                    </div>



                                    {{-- FACEBOOK --}}

                                    <div class="col-md-6">

                                        <label
                                            for="facebook_url"
                                            class="form-label"
                                        >
                                            Facebook URL
                                        </label>


                                        <input
                                            type="url"
                                            name="facebook_url"
                                            id="facebook_url"
                                            value="{{ old('facebook_url', $team->facebook_url) }}"
                                            class="form-control @error('facebook_url') is-invalid @enderror"
                                            placeholder="https://facebook.com/username"
                                            maxlength="255"
                                        >


                                        @error('facebook_url')

                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>

                                        @enderror

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- =================================================
                         RIGHT COLUMN
                    ================================================== --}}

                    <div class="col-lg-4">


                        {{-- =============================================
                             PROFILE IMAGE
                        ============================================== --}}

                        <div class="card border-0 shadow-sm mb-4">

                            <div class="card-header bg-white py-3">

                                <h5 class="mb-0">

                                    <i class="bi bi-image text-primary me-2"></i>

                                    Profile Image

                                </h5>

                            </div>


                            <div class="card-body text-center">


                                @if ($team->image)

                                    {{-- CURRENT IMAGE --}}

                                    <img
                                        src="{{ \App\Support\SiteAsset::url('templates/images/teams/' . $team->image) }}"
                                        alt="{{ $team->name }}"
                                        id="imagePreview"
                                        class="
                                            rounded-circle
                                            border
                                            mx-auto
                                            mb-3
                                        "
                                        width="160"
                                        height="160"
                                        style="object-fit: cover;"
                                    >


                                    <div
                                        id="imagePlaceholder"
                                        class="
                                            rounded-circle
                                            bg-light
                                            border
                                            align-items-center
                                            justify-content-center
                                            mx-auto
                                            mb-3
                                            d-none
                                        "
                                        style="
                                            width: 160px;
                                            height: 160px;
                                        "
                                    >

                                        <i
                                            class="bi bi-person text-muted"
                                            style="font-size: 70px;"
                                        ></i>

                                    </div>

                                @else

                                    {{-- PLACEHOLDER --}}

                                    <div
                                        id="imagePlaceholder"
                                        class="
                                            rounded-circle
                                            bg-light
                                            border
                                            d-flex
                                            align-items-center
                                            justify-content-center
                                            mx-auto
                                            mb-3
                                        "
                                        style="
                                            width: 160px;
                                            height: 160px;
                                        "
                                    >

                                        <i
                                            class="bi bi-person text-muted"
                                            style="font-size: 70px;"
                                        ></i>

                                    </div>


                                    <img
                                        src=""
                                        alt="Profile image preview"
                                        id="imagePreview"
                                        class="
                                            rounded-circle
                                            border
                                            mx-auto
                                            mb-3
                                            d-none
                                        "
                                        width="160"
                                        height="160"
                                        style="object-fit: cover;"
                                    >

                                @endif



                                {{-- IMAGE INPUT --}}

                                <input
                                    type="file"
                                    name="image"
                                    id="image"
                                    class="form-control @error('image') is-invalid @enderror"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >


                                <small class="text-muted d-block mt-2">
                                    Leave empty to keep the current image.
                                    JPG, JPEG, PNG or WEBP. Maximum 2 MB.
                                </small>


                                @error('image')

                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>



                        {{-- =============================================
                             STATUS
                        ============================================== --}}

                        <div class="card border-0 shadow-sm mb-4">

                            <div class="card-header bg-white py-3">

                                <h5 class="mb-0">

                                    <i class="bi bi-toggle-on text-primary me-2"></i>

                                    Status

                                </h5>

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


                                <small class="text-muted d-block mt-2">
                                    Active members can be displayed on the
                                    public management or faculty pages.
                                </small>


                                @error('is_active')

                                    <div class="text-danger small mt-2">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>



                        {{-- =============================================
                             MEMBER INFORMATION
                        ============================================== --}}

                        <div class="card border-0 shadow-sm mb-4">

                            <div class="card-header bg-white py-3">

                                <h5 class="mb-0">

                                    <i class="bi bi-info-circle text-primary me-2"></i>

                                    Member Information

                                </h5>

                            </div>


                            <div class="card-body">

                                <div class="mb-3">

                                    <small class="text-muted d-block">
                                        Member ID
                                    </small>

                                    <strong>
                                        #{{ $team->id }}
                                    </strong>

                                </div>


                                <div class="mb-3">

                                    <small class="text-muted d-block">
                                        Current Category
                                    </small>

                                    <strong class="text-capitalize">
                                        {{ $team->category }}
                                    </strong>

                                </div>


                                <div>

                                    <small class="text-muted d-block">
                                        Created
                                    </small>

                                    <strong>
                                        {{ optional($team->created_at)->format('M d, Y') ?? 'N/A' }}
                                    </strong>

                                </div>

                            </div>

                        </div>



                        {{-- =============================================
                             ACTION BUTTONS
                        ============================================== --}}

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

document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
        |--------------------------------------------------------------------------
        | IMAGE PREVIEW
        |--------------------------------------------------------------------------
        */

        const imageInput =
            document.getElementById('image');

        const imagePreview =
            document.getElementById('imagePreview');

        const imagePlaceholder =
            document.getElementById('imagePlaceholder');


        if (
            imageInput &&
            imagePreview
        ) {

            imageInput.addEventListener(
                'change',
                function () {

                    const file =
                        this.files[0];


                    if (!file) {
                        return;
                    }


                    const allowedTypes = [
                        'image/jpeg',
                        'image/png',
                        'image/webp'
                    ];


                    /*
                    |--------------------------------------------------------------------------
                    | Validate File Type
                    |--------------------------------------------------------------------------
                    */

                    if (
                        !allowedTypes.includes(
                            file.type
                        )
                    ) {

                        this.value = '';


                        alert(
                            'Please select a JPG, JPEG, PNG or WEBP image.'
                        );


                        return;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Validate File Size
                    |--------------------------------------------------------------------------
                    |
                    | 2 MB = 2 * 1024 * 1024 bytes
                    |
                    */

                    const maxSize =
                        2 * 1024 * 1024;


                    if (
                        file.size > maxSize
                    ) {

                        this.value = '';


                        alert(
                            'The profile image must not be larger than 2 MB.'
                        );


                        return;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Preview New Image
                    |--------------------------------------------------------------------------
                    */

                    const reader =
                        new FileReader();


                    reader.onload =
                        function (event) {

                            imagePreview.src =
                                event.target.result;


                            imagePreview.classList.remove(
                                'd-none'
                            );


                            if (imagePlaceholder) {

                                imagePlaceholder.classList.add(
                                    'd-none'
                                );

                                imagePlaceholder.classList.remove(
                                    'd-flex'
                                );

                            }

                        };


                    reader.readAsDataURL(
                        file
                    );

                }
            );

        }



        /*
        |--------------------------------------------------------------------------
        | BIO CHARACTER COUNTER
        |--------------------------------------------------------------------------
        */

        const bio =
            document.getElementById('bio');

        const bioCounter =
            document.getElementById('bioCounter');


        function updateBioCounter() {

            if (
                !bio ||
                !bioCounter
            ) {
                return;
            }


            bioCounter.textContent =
                bio.value.length +
                ' / 5000';

        }


        if (
            bio &&
            bioCounter
        ) {

            updateBioCounter();


            bio.addEventListener(
                'input',
                updateBioCounter
            );

        }

    }
);

</script>

</body>
</html>
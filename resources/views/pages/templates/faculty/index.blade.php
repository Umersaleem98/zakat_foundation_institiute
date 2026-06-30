@include('layouts.templates.head')

<style>
.team-image {
    height: 300px;
    object-fit: cover;
    transition: 0.4s ease;
}

.team-card {
    transition: 0.3s ease;
    border-radius: 18px;
    overflow: hidden;
}

.team-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

.team-card:hover .team-image {
    transform: scale(1.05);
}

/* Modal */
.modal-content {
    border-radius: 20px;
}

#modalDescription {
    font-size: 14.5px;
}
</style>

<body class="index-page">

@include('layouts.templates.header')

<main class="main">

<!-- PAGE HEADER -->
<section class="position-relative d-flex align-items-center justify-content-center text-center text-white"
    style="background: url('{{ asset('templates/img/banners/about us.jpeg') }}') center/cover no-repeat; height: 300px;">
</section>

<!-- EXECUTIVE DIRECTOR -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-md-4">
                <div class="rounded-4 overflow-hidden shadow">
                    <img src="{{ asset('templates/assets/img/teams/abdullah-erol-aydin.jpg') }}"
                         class="img-fluid w-100"
                         style="height:420px; object-fit:cover;">
                </div>
            </div>

            <div class="col-md-8">
                <span class="badge bg-primary px-3 py-2 mb-3">Leadership</span>

                <h2 class="fw-bold text-primary">Abdullah Erol Aydin</h2>
                <h5 class="text-success mb-3">Interim Executive Director</h5>

                <p class="text-muted">
                    Abdullah Erol Aydin is a distinguished leader with over 25 years of experience...
                </p>
            </div>

        </div>
    </div>
</section>

<!-- TEAM SECTION -->
<section class="py-5">
<div class="container">

<!-- FILTER BUTTONS -->
<div class="row mb-5">
    <div class="col-lg-8 mx-auto text-center">

        <div class="d-flex justify-content-center gap-2 flex-wrap">

            <button class="filter-btn btn btn-primary rounded-pill px-4 active" data-filter="faculty">
                Faculty
            </button>

            <button class="filter-btn btn btn-outline-primary rounded-pill px-4" data-filter="management">
                Management
            </button>

        </div>

    </div>
</div>

<!-- GRID -->
<div class="row g-4">

@foreach ($teams as $team)

@php
    $profileImage = $team->profile_photo
        ? asset('templates/assets/img/teams/' . $team->profile_photo)
        : asset('templates/assets/img/profiles/dummy.png');

    // IMPORTANT: normalize status
    $status = strtolower(trim($team->status));
@endphp

<div class="col-lg-3 col-md-6 col-sm-6 team-item"
     data-category="{{ $status }}">

    <div class="card border-0 shadow-sm rounded-4 h-100 team-card">

        <img src="{{ $profileImage }}"
             class="card-img-top team-image"
             alt="{{ $team->name }}"
             onerror="this.src='{{ asset('templates/img/teams/default.jpg') }}'">

        <div class="card-body text-center d-flex flex-column">

            <h5 class="fw-bold text-primary">{{ $team->name }}</h5>
            <p class="text-primary">{{ $team->designation }}</p>

            <button type="button"
                class="btn btn-primary rounded-pill px-4 mt-auto view-profile-btn"
                data-bs-toggle="modal"
                data-bs-target="#teamModal"

                data-name="{{ $team->name }}"
                data-designation="{{ $team->designation }}"
                data-description="{{ $team->description }}"
                data-email="{{ $team->email }}"
                data-phone="{{ $team->phone }}"
                data-linkedin="{{ $team->linkedin }}"
                data-photo="{{ $profileImage }}">
                View Profile
            </button>

        </div>

    </div>

</div>

@endforeach

</div>

</div>
</section>

<!-- MODAL -->
<div class="modal fade" id="teamModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-lg modal-dialog-centered">

<div class="modal-content shadow-lg">

<div class="modal-header bg-primary text-white">
    <h4 class="modal-title fw-bold" id="modalName"></h4>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body p-4">

<div class="row g-4 align-items-center">

<!-- IMAGE FIXED -->
<div class="col-md-4 text-center">
    <img id="modalPhoto"
         src=""
         class="img-fluid rounded-4 shadow"
         style="height:280px; width:100%; object-fit:cover;">
</div>

<!-- CONTENT -->
<div class="col-md-8">

    <h5 id="modalDesignation" class="text-success fw-bold mb-3"></h5>

    <p id="modalDescription" class="text-muted"></p>

    <div class="bg-light p-3 rounded-4">

        <p><strong>Email:</strong> <a id="modalEmail"></a></p>
        <p><strong>Phone:</strong> <span id="modalPhone"></span></p>
        <p><strong>LinkedIn:</strong>
            <a id="modalLinkedin" target="_blank">View Profile</a>
        </p>

    </div>

</div>

</div>

</div>

</div>
</div>
</div>

@include('layouts.templates.footer')
@include('layouts.templates.script')

<!-- FILTER + MODAL JS -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    /* =========================
        FILTER TABS
    ========================== */
    const buttons = document.querySelectorAll(".filter-btn");
    const items = document.querySelectorAll(".team-item");

    buttons.forEach(btn => {
        btn.addEventListener("click", function () {

            const filter = this.dataset.filter;

            buttons.forEach(b => {
                b.classList.remove("btn-primary", "active");
                b.classList.add("btn-outline-primary");
            });

            this.classList.add("btn-primary", "active");
            this.classList.remove("btn-outline-primary");

            items.forEach(item => {
                const category = item.dataset.category;
                item.style.display = (category === filter) ? "block" : "none";
            });

        });
    });

    /* =========================
        MODAL DATA
    ========================== */
    document.querySelectorAll(".view-profile-btn").forEach(btn => {
        btn.addEventListener("click", function () {

            document.getElementById("modalName").innerText = this.dataset.name;
            document.getElementById("modalDesignation").innerText = this.dataset.designation;
            document.getElementById("modalDescription").innerText = this.dataset.description;

            document.getElementById("modalEmail").innerText = this.dataset.email;
            document.getElementById("modalEmail").href = "mailto:" + this.dataset.email;

            document.getElementById("modalPhone").innerText = this.dataset.phone;

            document.getElementById("modalLinkedin").href = this.dataset.linkedin;

            // FIX IMAGE
            document.getElementById("modalPhoto").src = this.dataset.photo;

        });
    });

});
</script>

</body>

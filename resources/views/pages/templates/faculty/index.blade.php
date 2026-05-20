@include('layouts.templates.head')

<body class="index-page">

    @include('layouts.templates.header')

    <main class="main">

        <!-- PAGE HEADER BANNER -->
        <section class="position-relative d-flex align-items-center justify-content-center text-center text-white"
            style="
                background: url('{{ asset('templates/img/banners/about us.jpeg') }}') center center/cover no-repeat;
                height: 300px;
            ">

            <div class="position-absolute top-0 start-0 w-100 h-100"
                style="background: rgba(0,0,0,0.4);">
            </div>

        </section>



        <!-- FACULTY SECTION -->
        <section class="py-5">

            <div class="container">

                <!-- FILTER BUTTONS -->
                <div class="row mb-5">

                    <div class="col-lg-8 mx-auto text-center">

                        <div class="d-flex justify-content-center flex-wrap gap-2">

                            <button class="filter-btn btn btn-primary rounded-pill px-4 active"
                                data-filter="faculty">
                                Faculty
                            </button>

                            <button class="filter-btn btn btn-outline-primary rounded-pill px-4"
                                data-filter="management">
                                Management
                            </button>

                        </div>

                    </div>

                </div>



                <!-- TEAM GRID -->
                <div class="row g-4">

                    @foreach ($teams as $team)

                        @php
                            $profileImage = $team->profile_photo
                                ? asset('templates/assets/img/teams/' . $team->profile_photo)
                                : asset('templates/assets/img/profiles/dummy.png');
                        @endphp

                        <div class="col-lg-4 col-md-6 team-item"
                            data-category="{{ strtolower($team->status) }}">

                            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden team-card">

                                <!-- IMAGE -->
                                <div class="overflow-hidden">

                                    <img
                                        src="{{ $profileImage }}"
                                        alt="{{ $team->name }}"
                                        class="card-img-top img-fluid team-image"
                                        onerror="this.onerror=null;this.src='{{ asset('templates/img/teams/default.jpg') }}';"
                                    >

                                </div>



                                <!-- BODY -->
                                <div class="card-body text-center d-flex flex-column">

                                    <h4 class="text-primary mb-2">
                                        {{ $team->name }}
                                    </h4>

                                    <p class="text-primary fw-semibold mb-4">
                                        {{ $team->designation }}
                                    </p>



                                    <!-- BUTTON -->
                                    <div class="mt-auto">

                                        <button class="btn btn-primary rounded-pill px-4 view-profile-btn"

                                            data-name="{{ $team->name }}"
                                            data-designation="{{ $team->designation }}"
                                            data-description="{{ $team->description }}"
                                            data-email="{{ $team->email }}"
                                            data-phone="{{ $team->phone }}"
                                            data-linkedin="{{ $team->linkedin }}"

                                            data-photo="{{ $profileImage }}"

                                            data-bs-toggle="modal"
                                            data-bs-target="#teamModal">

                                            View Profile

                                        </button>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </section>

    </main>



    <!-- PROFILE MODAL -->
    <div class="modal fade" id="teamModal" tabindex="-1">

        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content border-0 rounded-4 shadow">

                <div class="modal-header border-0 pb-0">

                    <h3 class="modal-title text-primary" id="modalName"></h3>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>



                <div class="modal-body p-4">

                    <div class="row align-items-center g-4">

                        <div class="col-md-4 text-center">

                            <img id="modalPhoto"
                                class="img-fluid rounded-4 shadow-sm modal-image"
                                onerror="this.onerror=null;this.src='{{ asset('templates/img/teams/default.jpg') }}';">

                        </div>



                        <div class="col-md-8">

                            <h4 id="modalDesignation" class="text-primary mb-3"></h4>

                            <p id="modalDescription" class="text-muted mb-4"></p>

                            <div class="border-top pt-3">

                                <p class="mb-3">
                                    <strong>Email:</strong><br>
                                    <a id="modalEmail" class="text-decoration-none"></a>
                                </p>

                                <p class="mb-3">
                                    <strong>Phone:</strong><br>
                                    <span id="modalPhone"></span>
                                </p>

                                <p class="mb-0">
                                    <strong>LinkedIn:</strong><br>
                                    <a id="modalLinkedin" target="_blank" class="text-decoration-none">
                                        View Profile
                                    </a>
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



    <!-- CSS -->
    <style>
        .team-image {
            height: 320px;
            object-fit: cover;
            transition: 0.4s ease;
        }

        .team-card {
            transition: 0.3s ease;
        }

        .team-card:hover {
            transform: translateY(-8px);
        }

        .team-card:hover .team-image {
            transform: scale(1.05);
        }

        .modal-image {
            height: 320px;
            width: 100%;
            object-fit: cover;
        }
    </style>



    <!-- FILTER SCRIPT -->
    <script>
        const filterButtons = document.querySelectorAll('.filter-btn');
        const items = document.querySelectorAll('.team-item');

        filterButtons.forEach(button => {

            button.addEventListener('click', () => {

                filterButtons.forEach(btn => {
                    btn.classList.remove('btn-primary', 'active');
                    btn.classList.add('btn-outline-primary');
                });

                button.classList.add('btn-primary', 'active');
                button.classList.remove('btn-outline-primary');

                const filter = button.getAttribute('data-filter');

                items.forEach(item => {
                    item.style.display = (item.dataset.category === filter) ? 'block' : 'none';
                });

            });

        });
    </script>



    <!-- MODAL SCRIPT -->
    <script>
        const profileButtons = document.querySelectorAll('.view-profile-btn');

        profileButtons.forEach(button => {

            button.addEventListener('click', function() {

                document.getElementById('modalName').innerText = this.dataset.name;
                document.getElementById('modalDesignation').innerText = this.dataset.designation;
                document.getElementById('modalDescription').innerText = this.dataset.description;
                document.getElementById('modalPhoto').src = this.dataset.photo;

                document.getElementById('modalEmail').innerText = this.dataset.email;
                document.getElementById('modalEmail').href = 'mailto:' + this.dataset.email;

                document.getElementById('modalPhone').innerText = this.dataset.phone;
                document.getElementById('modalLinkedin').href = this.dataset.linkedin;

            });

        });
    </script>

</body>
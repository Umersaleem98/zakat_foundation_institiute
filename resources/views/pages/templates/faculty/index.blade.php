@include('layouts.templates.head')

<body class="index-page">

    @include('layouts.templates.header')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Faculty Staff</h1>

                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="current">Faculty Staff</li>
                    </ol>
                </nav>

            </div>
        </div>


        <!-- Faculty Section -->
        <section id="faculty--staff" class="faculty--staff section">

            <div class="container">

                <!-- FILTER TABS -->
                <div class="row mb-5">
                    <div class="col-lg-8 mx-auto">

                        <div class="faculty-search">

                            <div class="search-filters mt-3 d-flex justify-content-center flex-wrap gap-2">

                                <button class="filter-btn active btn btn-outline-primary btn-sm" data-filter="all">
                                    All
                                </button>

                                <button class="filter-btn btn btn-outline-primary btn-sm" data-filter="faculty">
                                    Faculty
                                </button>

                                <button class="filter-btn btn btn-outline-primary btn-sm" data-filter="management">
                                    Management
                                </button>

                            </div>

                        </div>
                    </div>
                </div>


                <!-- GRID -->
                <div class="faculty-grid">
                    <div class="row g-4">

                        @foreach ($teams as $team)
                            <div class="col-lg-4 col-md-6 team-item" data-category="{{ $team->status }}">

                                <div class="faculty-card team-popup" data-name="{{ $team->name }}"
                                    data-designation="{{ $team->designation }}"
                                    data-description="{{ $team->description }}" data-email="{{ $team->email }}"
                                    data-phone="{{ $team->phone }}" data-linkedin="{{ $team->linkedin }}"
                                    data-photo="{{ asset('storage/' . $team->profile_photo) }}" data-bs-toggle="modal"
                                    data-bs-target="#teamModal">

                                    <div class="faculty-image">

                                        <img src="{{ asset('storage/' . $team->profile_photo) }}" class="img-fluid"
                                            alt="{{ $team->name }}">

                                    </div>

                                    <div class="faculty-info">

                                        <h3>{{ $team->name }}</h3>

                                        <p class="position">
                                            {{ $team->designation }}
                                        </p>

                                        <div class="department">
                                            {{ Str::limit($team->description, 80) }}
                                        </div>

                                    </div>

                                </div>

                            </div>
                        @endforeach

                    </div>
                </div>

            </div>

        </section>

    </main>


    <!-- PROFILE MODAL -->

    <div class="modal fade" id="teamModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalName"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-4 text-center">
                            <img id="modalPhoto" class="img-fluid rounded mb-3">
                        </div>

                        <div class="col-md-8">

                            <h5 id="modalDesignation"></h5>

                            <p id="modalDescription"></p>

                            <hr>

                            <p>
                                <strong>Email:</strong>
                                <a id="modalEmail"></a>
                            </p>

                            <p>
                                <strong>Phone:</strong>
                                <span id="modalPhone"></span>
                            </p>

                            <p>
                                <strong>LinkedIn:</strong>
                                <a id="modalLinkedin" target="_blank">View Profile</a>
                            </p>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>


    @include('layouts.templates.footer')
    @include('layouts.templates.script')


    <!-- FILTER SCRIPT -->

    <script>
        const filterButtons = document.querySelectorAll('.filter-btn');
        const items = document.querySelectorAll('.team-item');

        filterButtons.forEach(button => {

            button.addEventListener('click', () => {

                filterButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');

                let filter = button.getAttribute('data-filter');

                items.forEach(item => {

                    if (filter === 'all' || item.dataset.category === filter) {
                        item.style.display = "block";
                    } else {
                        item.style.display = "none";
                    }

                });

            });

        });
    </script>


    <!-- MODAL SCRIPT -->

    <script>
        const teamCards = document.querySelectorAll('.team-popup');

        teamCards.forEach(card => {

            card.addEventListener('click', function() {

                document.getElementById('modalName').innerText = this.dataset.name;
                document.getElementById('modalDesignation').innerText = this.dataset.designation;
                document.getElementById('modalDescription').innerText = this.dataset.description;

                document.getElementById('modalPhoto').src = this.dataset.photo;

                document.getElementById('modalEmail').innerText = this.dataset.email;
                document.getElementById('modalEmail').href = "mailto:" + this.dataset.email;

                document.getElementById('modalPhone').innerText = this.dataset.phone;

                document.getElementById('modalLinkedin').href = this.dataset.linkedin;

            });

        });
    </script>

</body>

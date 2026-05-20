@include('layouts.templates.head')


<body class="index-page">

    @include('layouts.templates.header')



    <main class="main">

         <!-- PAGE HEADER BANNER -->
        <section class="position-relative d-flex align-items-center justify-content-center text-center text-white overflow-hidden"
            style="
                background: linear-gradient(rgba(0,96,140,0.75), rgba(0,96,140,0.75)),
                url('{{ asset('templates/img/banners/about us.jpeg') }}') center center/cover no-repeat;
                height: 320px;
            ">

            <div class="container position-relative z-2">

                <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown">
                    About ZFI
                </h1>

                <p class="lead animate__animated animate__fadeInUp">
                    Empowering Future Leaders in Philanthropy & Social Impact
                </p>

            </div>

        </section>

    </main>



    @include('layouts.templates.footer')
    @include('layouts.templates.script')

</body>
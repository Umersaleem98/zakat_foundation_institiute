@include('layouts.admin.head')

<title>Dashboard</title>

<body>

   

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="app-wrapper">
        @include('layouts.admin.sidebar')

        <!-- ================= MAIN ================= -->
        <div class="main-wrapper">
            @include('layouts.admin.header')

            <!-- ================= CONTENT ================= -->
            <main class="content">
                <div class="page-head fade-in">
                    <div>
                       
                    </div>

                  
                </div>

               
            </main>
        </div>
    </div>


    @include('layouts.admin.themecustomize')
    @include('layouts.admin.script')

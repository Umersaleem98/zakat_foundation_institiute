@include('layouts.admin.head')

<body>
  <div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>

   @include('layouts.admin.sidebar')
    <div class="admin-main">
    @include('layouts.admin.header')

      <main class="dashboard-content">

      </main>


    </div>
  </div>

@include('layouts.admin.script')


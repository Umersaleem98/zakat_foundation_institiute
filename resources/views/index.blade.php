
@include('layouts.templates.head')
<body class="index-page">
    @include('layouts.templates.header')


  <main class="main">
    @include('layouts.templates.hero')
    @include('layouts.templates.about')
    @include('layouts.templates.count')
    @include('layouts.templates.partner')
    @include('layouts.templates.explore_program ')
    @include('layouts.templates.cards ')

    {{-- @include('layouts.templates.content ') --}}
   

  </main>

 

@include('layouts.templates.footer')
@include('layouts.templates.script')
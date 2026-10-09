<section class="zfi-home-programs" id="apply" aria-labelledby="programs-heading">
    <div class="container">
        <div class="zfi-section-intro"><span class="zfi-eyebrow">Find your pathway</span><h2 id="programs-heading">Learning for every stage<br>of your leadership journey.</h2><p>Explore the curriculum, entry requirements, and next steps for each program.</p></div>
        @php
            $programs = [
                ['Foundation', 'Graduate Certificate', 'Build a foundation in ethical leadership, philanthropy, and humanitarian practice.', 'graducate.certificate'],
                ['Advanced study', 'Master of Arts', 'Deepen your knowledge and strengthen your capacity to lead across the humanitarian sector.', 'master.of.arts'],
                ['Professional research', 'Professional Doctorate', 'Connect rigorous research with practical responses to complex leadership challenges.', 'doctorate.program'],
                ['Community & scholarship', 'Fellowship', 'Explore Muslim philanthropy and humanitarian studies through scholarship and collaboration.', 'fellowship.program'],
            ];
        @endphp
        <div class="zfi-pathway-grid">
            @foreach($programs as [$label, $title, $description, $route])
                <article class="zfi-pathway-card"><div class="zfi-pathway-top"><span>{{ $label }}</span></div><h3>{{ $title }}</h3><p>{{ $description }}</p><a href="{{ route($route) }}">Explore program <span aria-hidden="true">↗</span></a></article>
            @endforeach
        </div>
        <div class="zfi-section-link"><a href="{{ route('programs.index') }}">Compare all programs →</a><a href="{{ route('training.program') }}">Explore professional training →</a></div>
    </div>
</section>

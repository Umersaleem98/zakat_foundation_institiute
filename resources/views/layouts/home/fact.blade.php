<section class="zfi-footprint-section zfi-footprint-reference" id="global-footprint" aria-labelledby="footprint-heading">
 <img class="zfi-footprint-background" src="{{ \App\Support\SiteAsset::url('templates/assets/images/global facts.jpg') }}" alt="" width="1600" height="972" loading="lazy" decoding="async">
 <div class="container">
  <div class="zfi-footprint-heading"><h2 id="footprint-heading">ZFI Global Footprint</h2><p>From every corner of the globe, ZFI alumni and current enrolled students unite in diversity. See where they're all from in this vibrant infographic!</p></div>
  <div class="zfi-footprint-statistics">
   @foreach([['countries', 'Countries'], ['enrolled', 'Current Enrolled'], ['alumni', 'Alumni']] as [$key, $label])
   <div class="zfi-footprint-stat"><div><strong>{{ number_format(config('site.footprint.'.$key, 0)) }}<sup>+</sup></strong><p>{{ $label }}</p></div></div>
   @endforeach
  </div>
 </div>
</section>

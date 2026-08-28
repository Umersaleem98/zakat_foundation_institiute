<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.4/chart.umd.min.js"></script>

<script>
$(function(){

  /* ---------- Restore saved preferences ---------- */
  const savedTheme   = localStorage.getItem('zfi-theme') || 'light';
  const savedAccent  = localStorage.getItem('zfi-accent') || 'gold';
  const savedCollapsed = localStorage.getItem('zfi-sidebar-collapsed') === 'true';

  document.documentElement.setAttribute('data-theme', savedTheme);
  document.documentElement.setAttribute('data-accent', savedAccent);
  $('.mode-opt').removeClass('active').filter('[data-mode="'+savedTheme+'"]').addClass('active');
  $('.swatch').removeClass('active').filter('[data-accent="'+savedAccent+'"]').addClass('active');
  $('#darkModeBtn i').attr('class', savedTheme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars');
  if(savedCollapsed){ $('body').addClass('sidebar-collapsed'); }

  /* ---------- Sidebar collapse (desktop) ---------- */
  function toggleCollapse(){
    $('body').toggleClass('sidebar-collapsed');
    localStorage.setItem('zfi-sidebar-collapsed', $('body').hasClass('sidebar-collapsed'));
  }
  $('#collapseBtn, #collapseBtnTop').on('click', toggleCollapse);

  /* ---------- Sidebar (mobile) ---------- */
  $('#mobileToggle').on('click', function(){ $('body').addClass('sidebar-mobile-open'); });
  $('#sidebarBackdrop').on('click', function(){ $('body').removeClass('sidebar-mobile-open'); });

  /* ---------- Submenus ---------- */
  $('.nav-item.has-sub').on('click', function(){
    $(this).toggleClass('open');
    $(this).next('.submenu').toggleClass('show');
  });

  /* ---------- Nav active state ---------- */
  $('.nav-item:not(.has-sub)').on('click', function(){
    $('.nav-item').removeClass('active');
    $(this).addClass('active');
  });

  /* ---------- Dark mode ---------- */
  function setTheme(mode){
    document.documentElement.setAttribute('data-theme', mode);
    localStorage.setItem('zfi-theme', mode);
    $('.mode-opt').removeClass('active').filter('[data-mode="'+mode+'"]').addClass('active');
    $('#darkModeBtn i').attr('class', mode === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars');
  }
  $('#darkModeBtn').on('click', function(){
    setTheme(document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
  });
  $('.mode-opt').on('click', function(){ setTheme($(this).data('mode')); });

  /* ---------- Accent color ---------- */
  $('.swatch').on('click', function(){
    const accent = $(this).data('accent');
    document.documentElement.setAttribute('data-accent', accent);
    localStorage.setItem('zfi-accent', accent);
    $('.swatch').removeClass('active');
    $(this).addClass('active');
  });

  $('#resetTheme').on('click', function(){
    localStorage.removeItem('zfi-theme');
    localStorage.removeItem('zfi-accent');
    localStorage.removeItem('zfi-sidebar-collapsed');
    location.reload();
  });

  /* ---------- Customizer offcanvas ---------- */
  const customizer = new bootstrap.Offcanvas('#customizerPanel');
  $('#customizerBtn').on('click', function(){ customizer.show(); });

  /* ---------- Range toggle buttons (generic) ---------- */
  $('.range-toggle').on('click', 'button', function(){
    $(this).addClass('active').siblings().removeClass('active');
  });

  /* ---------- Table status filter ---------- */
  $('#statusFilter').on('change', function(){
    const val = $(this).val();
    $('#appTable tbody tr').each(function(){
      const show = (val === 'all') || ($(this).data('status') === val);
      $(this).toggle(show);
    });
  });

});

/* ---------- Chart.js setup ---------- */
const cssVar = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();

let trendChart, donutChart;

function chartTextColor(){ return cssVar('--text-muted') || '#657066'; }
function chartGridColor(){ return document.documentElement.getAttribute('data-theme') === 'dark' ? 'rgba(255,255,255,.06)' : 'rgba(0,0,0,.05)'; }

function renderTrendChart(range){
  $('#trendChart').closest('.card-head').find('button').removeClass('active');
  const labelsTerm = ['Apr','May','Jun','Jul','Aug','Sep'];
  const labelsYear = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
  const dataEnrollTerm = [980,1020,1080,1140,1190,1248];
  const dataApplyTerm  = [140,165,190,210,240,270];
  const dataEnrollYear = [820,840,865,900,940,980,1020,1080,1140,1190,1230,1248];
  const dataApplyYear  = [90,100,115,120,135,140,165,190,210,240,255,270];

  const labels = range === 'year' ? labelsYear : labelsTerm;
  const enroll = range === 'year' ? dataEnrollYear : dataEnrollTerm;
  const apply  = range === 'year' ? dataApplyYear  : dataApplyTerm;

  if(trendChart) trendChart.destroy();
  trendChart = new Chart(document.getElementById('trendChart'), {
    type:'line',
    data:{
      labels: labels,
      datasets:[
        {
          label:'Enrolled Students',
          data: enroll,
          borderColor: cssVar('--accent') || '#C79A3B',
          backgroundColor: (ctx) => {
            const g = ctx.chart.ctx.createLinearGradient(0,0,0,220);
            g.addColorStop(0, 'rgba(199,154,59,.28)');
            g.addColorStop(1, 'rgba(199,154,59,0)');
            return g;
          },
          fill:true, tension:.4, pointRadius:0, borderWidth:2.5
        },
        {
          label:'New Applications',
          data: apply,
          borderColor:'#146B4F',
          backgroundColor:'rgba(20,107,79,0)',
          fill:false, tension:.4, pointRadius:0, borderWidth:2.5, borderDash:[5,4]
        }
      ]
    },
    options:{
      responsive:true, maintainAspectRatio:false,
      interaction:{ mode:'index', intersect:false },
      plugins:{
        legend:{ position:'top', align:'end', labels:{ boxWidth:10, boxHeight:10, usePointStyle:true, pointStyle:'circle', color: chartTextColor(), font:{ size:12 } } },
        tooltip:{ backgroundColor:'#1B231F', padding:10, cornerRadius:8, titleFont:{size:12}, bodyFont:{size:12} }
      },
      scales:{
        x:{ grid:{ display:false }, ticks:{ color: chartTextColor(), font:{size:11.5} } },
        y:{ grid:{ color: chartGridColor() }, ticks:{ color: chartTextColor(), font:{size:11.5} } }
      }
    }
  });
}
renderTrendChart('term');

donutChart = new Chart(document.getElementById('donutChart'), {
  type:'doughnut',
  data:{
    labels:['Graduate Certificate','Masters of Arts','Professional Doctorate','Fellowship'],
    datasets:[{
      data:[38,31,14,17],
      backgroundColor:['#C79A3B','#146B4F','#2E7DA6','#9AA39C'],
      borderWidth:0,
      hoverOffset:6
    }]
  },
  options:{
    responsive:true, maintainAspectRatio:false, cutout:'72%',
    plugins:{ legend:{ display:false }, tooltip:{ backgroundColor:'#1B231F', padding:10, cornerRadius:8 } }
  }
});

/* Re-theme charts when dark mode / accent changes */
$(document).on('click', '#darkModeBtn, .mode-opt, .swatch', function(){
  setTimeout(function(){
    renderTrendChart($('.range-toggle button.active').text().trim() === 'Full Year' ? 'year' : 'term');
    donutChart.data.datasets[0].backgroundColor = [cssVar('--accent') || '#C79A3B','#146B4F','#2E7DA6','#9AA39C'];
    donutChart.update();
  }, 60);
});
</script>
</body>
</html>

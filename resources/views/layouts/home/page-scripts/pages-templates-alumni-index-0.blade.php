<script>
(function(){
 const track=document.getElementById('alumni-story-track');if(!track)return;
 const slides=Array.from(track.children),prev=document.getElementById('alumni-prev'),next=document.getElementById('alumni-next'),current=document.getElementById('alumni-current');
 const reduced=window.matchMedia('(prefers-reduced-motion: reduce)');let index=0,frame=0;
 function update(){index=Math.max(0,Math.min(slides.length-1,Math.round(track.scrollLeft/Math.max(1,track.clientWidth))));current.textContent=String(index+1);if(prev)prev.disabled=index===0;if(next)next.disabled=index===slides.length-1;}
 function move(delta){const target=Math.max(0,Math.min(slides.length-1,index+delta));track.scrollTo({left:target*track.clientWidth,behavior:reduced.matches?'instant':'smooth'});}
 if(prev)prev.addEventListener('click',()=>move(-1));if(next)next.addEventListener('click',()=>move(1));
 track.addEventListener('scroll',()=>{cancelAnimationFrame(frame);frame=requestAnimationFrame(update);},{passive:true});
 track.addEventListener('keydown',event=>{if(event.key==='ArrowRight'||event.key==='ArrowLeft'){event.preventDefault();move(event.key==='ArrowRight'?1:-1);}});
 new ResizeObserver(()=>{track.scrollTo({left:index*track.clientWidth,behavior:'instant'});update();}).observe(track);update();
})();
</script>

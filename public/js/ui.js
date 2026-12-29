(function(){
var reduce=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches;
function ease(t){return 1-Math.pow(1-t,3)}
function anim(dur,fn){if(reduce){fn(1);return}var s=null;function step(t){if(s===null)s=t;var p=Math.min(1,(t-s)/dur);fn(ease(p));if(p<1)requestAnimationFrame(step)}requestAnimationFrame(step)}
document.addEventListener('DOMContentLoaded',function(){
 /* circles: start at 0 when the portal opens, sweep up and stop at the real percentage */
 document.querySelectorAll('.donut[data-p]').forEach(function(d){var v=+d.dataset.p||0,b=d.querySelector('b');d.style.setProperty('--p',0);if(b)b.textContent='0%';
  anim(1800,function(k){var x=v*k;d.style.setProperty('--p',x);if(b)b.textContent=Math.round(x)+'%'})});
 document.querySelectorAll('[data-w]').forEach(function(e){var w=+e.dataset.w||0;e.style.width='0%';anim(1400,function(k){e.style.width=(w*k)+'%'})});
 document.querySelectorAll('[data-h]').forEach(function(e){var h=+e.dataset.h||0;e.style.height='0%';anim(1400,function(k){e.style.height=(h*k)+'%'})});
 /* portal sidebar (phones / tablets) */
 var bg=document.querySelector('.burger'),sh=document.querySelector('.shade');
 if(bg)bg.onclick=function(){document.body.classList.toggle('nav-open')};
 if(sh)sh.onclick=function(){document.body.classList.remove('nav-open')};
 document.querySelectorAll('aside a').forEach(function(a){a.addEventListener('click',function(){document.body.classList.remove('nav-open')})});
 /* website menu (phones / tablets) */
 var t=document.getElementById('snavToggle'),n=document.getElementById('snav');
 if(t&&n){t.onclick=function(){n.classList.toggle('open')};n.querySelectorAll('nav a').forEach(function(a){a.addEventListener('click',function(){n.classList.remove('open')})})}
});})();

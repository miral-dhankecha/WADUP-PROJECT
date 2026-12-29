(function(){var d=document.documentElement;
function mode(){return localStorage.getItem('theme')||d.getAttribute('data-def')||'light'}
function apply(){var m=mode();d.setAttribute('data-mode',m);d.setAttribute('data-theme',m=='system'?(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'):m);d.setAttribute('data-accent',localStorage.getItem('accent')||'orange')}
apply();
document.addEventListener('DOMContentLoaded',function(){
 document.querySelectorAll('.ddb').forEach(function(b){b.onclick=function(e){e.stopPropagation();b.parentNode.classList.toggle('open')}});
 document.addEventListener('click',function(e){document.querySelectorAll('.dd.open').forEach(function(x){if(!x.contains(e.target))x.classList.remove('open')})});
 document.querySelectorAll('[data-set]').forEach(function(b){b.onclick=function(){localStorage.setItem('theme',b.dataset.set);apply()}});
 document.querySelectorAll('[data-acc]').forEach(function(i){i.onclick=function(){localStorage.setItem('accent',i.dataset.acc);apply()}});
 var bg=document.querySelector('.burger');if(bg)bg.onclick=function(){document.body.classList.toggle('nav-open')};
});})();

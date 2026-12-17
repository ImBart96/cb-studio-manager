(()=>{'use strict';
const grid=document.querySelector('#cb-works-grid');if(!grid)return;
const cards=[...grid.querySelectorAll('.cb-works-card')],filters=[...document.querySelectorAll('.cb-works-filter')],empty=document.querySelector('.cb-works-empty');
const fine=matchMedia('(hover:hover) and (pointer:fine)'),reduce=matchMedia('(prefers-reduced-motion:reduce)');
let active=null;
function prepare(card,fetchFrame=false){
 const v=card.querySelector('video');if(!v)return null;
 if(!v.getAttribute('src')){
  const src=(!fine.matches&&v.dataset.mobileSrc)||v.dataset.src;if(!src)return null;
  v.muted=true;v.defaultMuted=true;v.playsInline=true;v.preload='metadata';v.src=src;
  v.load();
 }return v;
}
function stop(card){if(!card)return;const v=card.querySelector('video');if(v){v.pause();card.querySelector('.cb-works-media').classList.remove('is-playing');}if(active===card)active=null;}
function start(card){
 if(!fine.matches||reduce.matches||card.hidden||document.hidden||document.body.classList.contains('cb-menu-open'))return;
 if(active&&active!==card)stop(active);
 const v=prepare(card);if(!v)return;active=card;v.muted=true;v.defaultMuted=true;
 v.play().then(()=>{if(active!==card)v.pause();}).catch(()=>{if(active===card)stop(card);});
}
let observer=null;if('IntersectionObserver'in window)observer=new IntersectionObserver(entries=>{for(const entry of entries){if(entry.isIntersecting&&!entry.target.hidden&&!entry.target.querySelector('.cb-works-media').classList.contains('has-poster'))prepare(entry.target,true);else if(!entry.isIntersecting&&active===entry.target)stop(active);}},{rootMargin:'150px'});
for(const card of cards){
 const v=card.querySelector('video'),media=card.querySelector('.cb-works-media');
 if(v){
  v.addEventListener('loadeddata',()=>media.classList.add('has-frame'));
  v.addEventListener('playing',()=>{if(active===card)media.classList.add('is-playing');else v.pause();});
  v.addEventListener('pause',()=>media.classList.remove('is-playing'));
  v.addEventListener('error',()=>{if(active===card)stop(card);});
  if(observer)observer.observe(card);else if(!media.classList.contains('has-poster'))prepare(card,true);
 }
 card.addEventListener('pointerenter',e=>{if(e.pointerType==='mouse'||e.pointerType==='pen')start(card);});
 card.addEventListener('pointerleave',()=>stop(card));
 card.addEventListener('focusin',()=>{if(card.matches(':focus-visible'))start(card);});
 card.addEventListener('focusout',()=>stop(card));
}
function select(key){
 stop(active);let count=0;for(const f of filters){const selected=f.dataset.filter===key;f.classList.toggle('is-active',selected);f.setAttribute('aria-pressed',String(selected));}
 for(const card of cards){card.hidden=key!=='all'&&!card.dataset.categories.split(' ').includes(key);if(!card.hidden)count++;}
 if(empty)empty.hidden=count!==0;
}
for(const f of filters)f.addEventListener('click',()=>select(f.dataset.filter));
window.addEventListener('blur',()=>stop(active));document.addEventListener('visibilitychange',()=>{if(document.hidden)stop(active);});
new MutationObserver(()=>{if(document.body.classList.contains('cb-menu-open'))stop(active);}).observe(document.body,{attributes:true,attributeFilter:['class']});
fine.addEventListener?.('change',()=>stop(active));reduce.addEventListener?.('change',()=>stop(active));
})();
(()=>{if(!window.CBSM_WORKS_PREVIEW||window.parent===window)return;
const bounds={card_width:[280,900],card_gap:[8,64],row_gap:[16,120],filter_gap:[4,50],heading_size:[28,84],project_size:[12,30],category_size:[10,24],filter_size:[10,24]};
window.addEventListener('message',e=>{if(e.origin!==location.origin||e.source!==parent||e.data?.type!=='cbsm-preview'||!e.data.settings)return;const s=e.data.settings;
 for(const [key,[min,max]] of Object.entries(bounds)){const n=Number(s['works_'+key]);if(Number.isFinite(n))document.body.style.setProperty('--works-'+key.replaceAll('_','-'),Math.max(min,Math.min(max,n))+'px');}
});
parent.postMessage({type:'cbsm-ready'},location.origin);
})();

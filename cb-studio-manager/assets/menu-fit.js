(()=>{'use strict';let frame=0;function fit(){frame=0;document.querySelectorAll('.cb-menu-projects .cb-menu-link-row:not(.cb-menu-all-works):not(.cb-menu-legal) a').forEach(a=>{if(a.closest('[hidden]'))return;a.style.removeProperty('font-size');if(!a.clientWidth)return;const base=parseFloat(getComputedStyle(a).fontSize);if(a.scrollWidth>a.clientWidth+1){a.style.fontSize=Math.max(9,Math.floor(base*a.clientWidth/a.scrollWidth*10)/10)+'px';}});}function schedule(){if(!frame)frame=requestAnimationFrame(fit);}
function legalLinks(){
 const legal=window.CBSM_LEGAL||{};
 const url=legal.cookie||legal.privacy;
 if(!url)return;
 document.querySelectorAll('.cb-menu-panel').forEach(panel=>{
  const projects=panel.querySelector('.cb-menu-projects');
  if(!projects||projects.querySelector('.cb-menu-legal'))return;
  const row=document.createElement('div');row.className='cb-menu-link-row cb-menu-reveal cb-menu-legal';
  row.style.setProperty('--cb-reveal-index',String(panel.querySelectorAll('.cb-menu-reveal').length));
  const a=document.createElement('a');a.textContent='Privacy e Policy';a.href=url;
  row.append(a);
  const others=projects.querySelector('.cb-menu-all-works');
  if(others)others.after(row);else projects.append(row);
  // Cookie preferences remain available from the Complianz policy document.
  if(legal.cookie)document.body.classList.add('cbsm-cookie-menu');
 });
}
function start(){legalLinks();const legalObserver=new MutationObserver(legalLinks);legalObserver.observe(document.body,{childList:true,subtree:true});if(window.ResizeObserver){const ro=new ResizeObserver(schedule);let seen=new WeakSet();function watch(){document.querySelectorAll('.cb-menu-panel').forEach(p=>{if(!seen.has(p)){seen.add(p);ro.observe(p);new MutationObserver(schedule).observe(p,{childList:true,subtree:true,attributes:true,attributeFilter:['hidden']});}});schedule();}new MutationObserver(watch).observe(document.body,{childList:true,attributes:true,attributeFilter:['class']});watch();}else schedule();window.addEventListener('resize',schedule,{passive:true});window.addEventListener('message',e=>{if(e.origin===location.origin&&e.source===parent&&e.data?.type==='cbsm-preview')schedule();});document.fonts?.ready.then(schedule);}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start);else start();})();
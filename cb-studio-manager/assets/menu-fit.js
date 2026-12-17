(()=>{'use strict';let frame=0;function fit(){frame=0;document.querySelectorAll('.cb-menu-projects .cb-menu-link-row:not(.cb-menu-all-works) a').forEach(a=>{if(a.closest('[hidden]'))return;a.style.removeProperty('font-size');if(!a.clientWidth)return;const base=parseFloat(getComputedStyle(a).fontSize);if(a.scrollWidth>a.clientWidth+1){a.style.fontSize=Math.max(9,Math.floor(base*a.clientWidth/a.scrollWidth*10)/10)+'px';}});}function schedule(){if(!frame)frame=requestAnimationFrame(fit);}
function legalLinks(){
 const legal=window.CBSM_LEGAL||{};
 if(!legal.cookie&&!legal.privacy)return;
 document.querySelectorAll('.cb-menu-panel').forEach(panel=>{
  const pages=panel.querySelector('.cb-menu-pages');
  if(!pages||pages.querySelector('.cb-menu-legal'))return;
  const section=document.createElement('div');section.className='cb-menu-legal';
  const add=(label,url,manage=false)=>{
   if(!url)return;
   const row=document.createElement('div');row.className='cb-menu-link-row cb-menu-reveal';
   row.style.setProperty('--cb-reveal-index',String(panel.querySelectorAll('.cb-menu-reveal').length+section.children.length));
   const a=document.createElement('a');a.textContent=label;a.href=url;
   if(manage)a.addEventListener('click',e=>{
    if(e.defaultPrevented||e.button!==0||e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;
    const native=document.querySelector('#cmplz-manage-consent button.cmplz-manage-consent');
    const banner=document.querySelector('.cmplz-cookiebanner');
    if(!native||!banner)return;
    e.preventDefault();
    const trigger=Array.from(document.querySelectorAll('.cb-menu-trigger')).find(t=>t.getAttribute('aria-controls')===panel.id);
    if(trigger?.getAttribute('aria-expanded')==='true')trigger.click();
    native.click();
    // If the consent manager is unavailable, the policy provides accessible preference controls.
    setTimeout(()=>{if(banner.classList.contains('cmplz-hidden')||getComputedStyle(banner).display==='none'||getComputedStyle(banner).visibility==='hidden')location.assign(url);},550);
   });
   row.append(a);section.append(row);
  };
  add('Privacy Policy',legal.privacy);
  add('Cookie Policy',legal.cookie);
  if(legal.cookie)add('Cookie preferences',legal.cookie+'#cmplz-manage-consent-container',true);
  pages.append(section);
  if(legal.cookie)document.body.classList.add('cbsm-cookie-menu');
 });
}
function start(){legalLinks();const legalObserver=new MutationObserver(legalLinks);legalObserver.observe(document.body,{childList:true,subtree:true});if(window.ResizeObserver){const ro=new ResizeObserver(schedule);let seen=new WeakSet();function watch(){document.querySelectorAll('.cb-menu-panel').forEach(p=>{if(!seen.has(p)){seen.add(p);ro.observe(p);new MutationObserver(schedule).observe(p,{childList:true,subtree:true,attributes:true,attributeFilter:['hidden']});}});schedule();}new MutationObserver(watch).observe(document.body,{childList:true,attributes:true,attributeFilter:['class']});watch();}else schedule();window.addEventListener('resize',schedule,{passive:true});window.addEventListener('message',e=>{if(e.origin===location.origin&&e.source===parent&&e.data?.type==='cbsm-preview')schedule();});document.fonts?.ready.then(schedule);}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start);else start();})();
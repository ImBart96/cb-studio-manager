(()=>{'use strict';let frame=0;function fit(){frame=0;document.querySelectorAll('.cb-menu-projects .cb-menu-link-row:not(.cb-menu-all-works):not(.cb-menu-legal) a').forEach(a=>{if(a.closest('[hidden]'))return;a.style.removeProperty('font-size');if(!a.clientWidth)return;const base=parseFloat(getComputedStyle(a).fontSize);if(a.scrollWidth>a.clientWidth+1){a.style.fontSize=Math.max(9,Math.floor(base*a.clientWidth/a.scrollWidth*10)/10)+'px';}});}function schedule(){if(!frame)frame=requestAnimationFrame(fit);}
function consentControls(){
 const buttons=Array.from(document.querySelectorAll('#cmplz-manage-consent button.cmplz-manage-consent'));
 const c=window.complianz;
 const expected=c&&'cmplz-cookiebanner-'+c.user_banner_id+'-'+c.consenttype;
 const native=buttons.find(b=>expected&&b.getAttribute('aria-controls')===expected)||buttons.find(b=>!b.classList.contains('cmplz-hidden'))||buttons[0];
 const banner=native&&(document.getElementById(native.getAttribute('aria-controls')||'')||document.querySelector('.cmplz-cookiebanner'));
 return {native,banner};
}
function closeNavigation(panel){
 const trigger=Array.from(document.querySelectorAll('.cb-menu-trigger')).find(t=>t.getAttribute('aria-controls')===panel.id&&t.getAttribute('aria-expanded')==='true');
 if(trigger)trigger.click();
}
function legalLinks(){
 const legal=window.CBSM_LEGAL||{};
 const url=legal.cookie||legal.privacy;
 if(!url)return;
 document.querySelectorAll('.cb-menu-panel').forEach(panel=>{
  if(panel.querySelector('.cb-menu-legal'))return;
  const row=document.createElement('div');row.className='cb-menu-legal cb-menu-reveal';
  row.style.setProperty('--cb-reveal-index',String(panel.querySelectorAll('.cb-menu-reveal').length));
  const a=document.createElement('a');a.textContent='PRIVACY E POLICY';a.href=url;row.append(a);
  if(legal.cookie){
   const b=document.createElement('button');b.type='button';b.className='cb-menu-gear';b.setAttribute('aria-label','Preferenze cookie');b.title='Preferenze cookie';
   const ns='http://www.w3.org/2000/svg',svg=document.createElementNS(ns,'svg');svg.setAttribute('viewBox','0 0 24 24');svg.setAttribute('aria-hidden','true');svg.setAttribute('fill','none');svg.setAttribute('stroke','currentColor');svg.setAttribute('stroke-width','1.75');svg.setAttribute('stroke-linecap','round');svg.setAttribute('stroke-linejoin','round');
   const path=document.createElementNS(ns,'path');path.setAttribute('d','M12 2h2l.6 2.5a8 8 0 0 1 1.8 1l2.5-.8 2 3.5-1.9 1.7a8 8 0 0 1 0 2.2l1.9 1.7-2 3.5-2.5-.8a8 8 0 0 1-1.8 1L14 20h-4l-.6-2.5a8 8 0 0 1-1.8-1l-2.5.8-2-3.5L5 12.1a8 8 0 0 1 0-2.2L3.1 8.2l2-3.5 2.5.8a8 8 0 0 1 1.8-1L10 2h2Z');const circle=document.createElementNS(ns,'circle');circle.setAttribute('cx','12');circle.setAttribute('cy','11');circle.setAttribute('r','3');svg.append(path,circle);b.append(svg);row.append(b);
   b.addEventListener('click',()=>{
    const fallback=legal.cookie+'#cmplz-manage-consent-container';
    const {native,banner}=consentControls();closeNavigation(panel);
    if(!native||!banner){location.assign(fallback);return;}
    native.click();
    setTimeout(()=>{
     const style=getComputedStyle(banner);
     if(!banner.classList.contains('cmplz-show')||banner.classList.contains('cmplz-hidden')||banner.classList.contains('cmplz-dismissed')||style.display==='none'||style.visibility==='hidden'){
      location.assign(fallback);
      document.getElementById('cmplz-manage-consent-container')?.scrollIntoView();
     }
    },650);
   });
  }
  panel.append(row);
 });
 const {native,banner}=consentControls();
 const ready=!!(legal.cookie&&native&&banner&&document.querySelector('.cb-menu-panel .cb-menu-gear'));
 document.body.classList.toggle('cbsm-cookie-menu',ready);
 // Keep the generated controls intact for a direct link, an unavailable banner or no menu.
 const inline=document.querySelector('.cbsm-legal-page #cmplz-manage-consent-container');
 if(inline&&!inline.nextElementSibling?.classList.contains('cbl-consent-hint')){
  const hint=document.createElement('p');hint.className='cbl-consent-hint';hint.textContent='Puoi modificare le preferenze in qualsiasi momento dal menu, tramite l’icona delle impostazioni.';inline.after(hint);
 }
}
function start(){legalLinks();window.addEventListener('load',legalLinks,{once:true});document.addEventListener('cmplz_manage_consent_container_loaded',legalLinks);const legalObserver=new MutationObserver(legalLinks);legalObserver.observe(document.body,{childList:true,subtree:true});if(window.ResizeObserver){const ro=new ResizeObserver(schedule);let seen=new WeakSet();function watch(){document.querySelectorAll('.cb-menu-panel').forEach(p=>{if(!seen.has(p)){seen.add(p);ro.observe(p);new MutationObserver(schedule).observe(p,{childList:true,subtree:true,attributes:true,attributeFilter:['hidden']});}});schedule();}new MutationObserver(watch).observe(document.body,{childList:true,attributes:true,attributeFilter:['class']});watch();}else schedule();window.addEventListener('resize',schedule,{passive:true});window.addEventListener('message',e=>{if(e.origin===location.origin&&e.source===parent&&e.data?.type==='cbsm-preview')schedule();});document.fonts?.ready.then(schedule);}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',start);else start();})();
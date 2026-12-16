/* Keep the actual homepage video mounted during the project reveal. */
(()=>{'use strict';
window.CBSM_PROJECT_TRANSITION=function({home,current,prepare,restore,canOpen}){
 const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches,homeUrl=location.href,homeTitle=document.title,cache=new Map();
 let layer=null,opening=false,closing=false,targetUrl='',cleanup=null,serial=0;
 const canonical=url=>{const u=new URL(url,location.href);return u.origin+u.pathname.replace(/\/+$/,'');};
 function same(a,b){try{return canonical(a)===canonical(b);}catch{return false;}}
 function load(url){const u=new URL(url,location.href);if(u.origin!==location.origin)return Promise.reject(Error('External project'));const key=u.href;if(cache.has(key))return cache.get(key);const task=fetch(key,{credentials:'same-origin',headers:{'Accept':'text/html'}}).then(r=>{if(!r.ok)throw Error('Project unavailable');return r.text();}).then(html=>{if(!html.includes('cbw-sheet'))throw Error('Project template unavailable');return html;});cache.set(key,task);task.catch(()=>{if(cache.get(key)===task)cache.delete(key);});while(cache.size>3)cache.delete(cache.keys().next().value);return task;}
 function prefetch(url){if(!url||opening||layer||document.hidden||navigator.connection?.saveData)return;const net=navigator.connection?.effectiveType||'';if(/2g/.test(net))return;load(url).catch(()=>{});}
 function close(){if(!layer||closing)return;closing=true;const el=layer;el.scrollTop=0;home.style.removeProperty('--cbw-scroll-offset');el.classList.remove('cbw-revealed');document.body.classList.remove('cbw-live-scrolled');function done(){if(layer!==el)return;cleanup?.();cleanup=null;el.remove();layer=null;closing=false;document.body.classList.remove('cbsm-work','cbw-live');home.style.removeProperty('--cbw-scroll-offset');document.title=homeTitle;restore();}if(reduced)done();else setTimeout(done,420);}
 async function open(url,push=true,fromMenu=false){if(!canOpen()||closing||(!fromMenu&&(opening||layer)))return;const replace=fromMenu&&(!!layer||history.state?.cbsmProject===true);if(fromMenu){serial++;opening=false;if(layer){cleanup?.();cleanup=null;layer.remove();layer=null;document.body.classList.remove('cbsm-work','cbw-live','cbw-live-scrolled');home.style.removeProperty('--cbw-scroll-offset');}}const p=current();if(!p||!same(p.url,url)){location.assign(url);return;}opening=true;const token=++serial;targetUrl=new URL(url,location.href).href;prepare();try{
 let timer;const html=await Promise.race([load(targetUrl),new Promise((_,reject)=>{timer=setTimeout(()=>reject(Error('Project request timed out')),10000);})]).finally(()=>clearTimeout(timer));if(token!==serial)return;
 const page=new DOMParser().parseFromString(html,'text/html'),main=page.querySelector('.cbw-main'),hero=main?.querySelector('.cbw-hero'),footer=page.querySelector('.cbw-footer'),header=page.querySelector('.cbw-header');if(!main||!hero||!main.querySelector('.cbw-sheet'))throw Error('Invalid project markup');
 // Strip the fetched hero media before insertion: the already-playing homepage video remains the only hero.
 hero.querySelectorAll('video,img,.cbw-hero-shade').forEach(e=>e.remove());hero.classList.add('cbw-live-hero');
 const el=document.createElement('div');el.className='cbw-live-layer';el.setAttribute('role','region');el.setAttribute('aria-label',p.title);
 for(let i=0;i<page.body.style.length;i++){const key=page.body.style.item(i);if(key.startsWith('--work-'))el.style.setProperty(key,page.body.style.getPropertyValue(key));}
 if(header){const logo=header.querySelector('.cbw-logo');if(logo)el.append(document.importNode(logo,true));}
 main.querySelectorAll('script').forEach(x=>x.remove());el.append(document.importNode(main,true));if(footer)el.append(document.importNode(footer,true));
 if(push)history[replace?'replaceState':'pushState']({cbsmProject:true,url:targetUrl},'',targetUrl);
 document.title=page.title||p.title;document.body.classList.add('cbsm-work','cbw-live');document.body.append(el);layer=el;opening=false;el.scrollTop=0;
 el.addEventListener('scroll',()=>{if(layer!==el)return;const h=el.querySelector('.cbw-live-hero').offsetHeight;home.style.setProperty('--cbw-scroll-offset',Math.min(el.scrollTop,h)+'px');document.body.classList.toggle('cbw-live-scrolled',el.scrollTop>Math.max(0,h-70));},{passive:true});
 el.addEventListener('click',e=>{const a=e.target.closest('a');if(a&&same(a.href,homeUrl)&&!e.metaKey&&!e.ctrlKey&&!e.shiftKey&&!e.altKey){e.preventDefault();history.back();}});
 cleanup=window.CBSM_INIT_WORK_CAROUSELS?.(el,el)||null;
 requestAnimationFrame(()=>requestAnimationFrame(()=>{if(layer===el){el.classList.add('cbw-revealed');const heading=el.querySelector('h1');if(heading){heading.tabIndex=-1;heading.focus({preventScroll:true});}}}));
 }catch(error){if(token!==serial)return;opening=false;restore();console.warn('CB Studio project transition:',error);location.assign(url);}
 }
 window.addEventListener('popstate',()=>{if(same(location.href,homeUrl)){serial++;if(opening){opening=false;restore();}close();}else if(history.state?.cbsmProject&&same(location.href,current()?.url||'')){if(!layer)open(location.href,false);}else if(layer||opening){location.reload();}});
 document.addEventListener('click',e=>{if(!layer||e.defaultPrevented||e.metaKey||e.ctrlKey||e.shiftKey||e.altKey)return;const a=e.target.closest?.('.cb-menu a');if(a&&same(a.href,homeUrl)){e.preventDefault();history.back();}});
 return {open,prefetch,isActive:()=>opening||!!layer||closing};
};
})();
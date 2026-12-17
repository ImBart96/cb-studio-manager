(()=>{'use strict';if(parent===window)return;const b=document.body,img=document.querySelector('.cb-error-bg img');
window.addEventListener('message',e=>{if(e.origin!==location.origin||e.source!==parent||e.data?.type!=='cbsm-preview'||!e.data.settings)return;const s=e.data.settings;
for(const [key,min,max,unit] of [['error_dim',0,85,''],['error_code_size',90,320,'px'],['error_message_size',14,44,'px']]){let n=Number(s[key]);if(Number.isFinite(n))b.style.setProperty('--'+key.replaceAll('_','-'),(key==='error_dim'?Math.max(min,Math.min(max,n))/100:Math.max(min,Math.min(max,n)))+unit);}
if(img){if(typeof s.error_image_preview==='string'&&/^https?:\/\//i.test(s.error_image_preview)){if(img.src!==s.error_image_preview)img.src=s.error_image_preview;}else if(Number(s.error_image_id)===0&&img.src!==img.dataset.defaultSrc)img.src=img.dataset.defaultSrc;}
});parent.postMessage({type:'cbsm-ready'},location.origin);
})();
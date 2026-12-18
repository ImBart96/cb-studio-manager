<?php
if(!defined('ABSPATH'))exit;
/* Single schema drives validation and the dashboard. */
function cbsm_schema(){return [
 'general'=>['Generali',[
 'enabled'=>['Attiva il nuovo motore', 'checkbox',0],
 'responsive_auto'=>['Adatta automaticamente testi e layout allo schermo','checkbox',1],
 'favicon_id'=>['Favicon modalità chiara','image',0],
 'favicon_dark_id'=>['Favicon modalità scura','image',0],
 'font'=>['Font (già installato nel tema)','text','Space Grotesk'],
 'white'=>['Colore testi','color','#ffffff'], 'black'=>['Sfondo','color','#111111'], 'button_bg'=>['Sfondo pulsante contatto','color','#171717'], 'accent'=>['Colore hover menu','color','#a74c12'],
 'margin_desktop'=>['Margine desktop (px)','range',22,0,100,1], 'margin_mobile'=>['Margine smartphone (px)','range',12,0,50,1], 'button_radius'=>['Raggio pulsanti (px)','range',5,0,30,1],
 ]],
 'home'=>['Homepage',[
 'logo_width'=>['Larghezza logo (px)','range',29,12,100,1], 'logo_top'=>['Logo: margine superiore desktop (px)','range',20,0,100,1], 'contact_top'=>['Menu e contatto: margine superiore desktop (px)','range',26,0,100,1], 'contact_width'=>['Larghezza contatto desktop (px)','range',108,75,220,1], 'contact_mobile_width'=>['Larghezza contatto smartphone (px)','range',100,70,180,1], 'logo_top_mobile'=>['Logo: margine superiore smartphone (px)','range',14,0,70,1], 'contact_top_mobile'=>['Menu e contatto: margine superiore smartphone (px)','range',20,0,70,1], 'contact_label'=>['Testo contatto','text','CONTACT ME'], 'contact_url'=>['Link contatto (vuoto = /contact/)','url',''], 'title_size'=>['Titolo desktop max (px)','range',20,12,48,1], 'title_mobile'=>['Titolo smartphone (px)','range',14,10,30,1], 'year_size'=>['Anno desktop max (px)','range',17,10,32,1], 'year_mobile'=>['Anno smartphone (px)','range',13,10,24,1], 'title_right'=>['Distanza titolo dal bordo (%)','range',12,2,35,0.5], 'footer_bottom'=>['Distanza footer dal basso (px)','range',16,0,60,1], 'footer_mobile_bottom'=>['Distanza footer smartphone (px)','range',14,0,50,1], 'footer_size'=>['Dimensione footer (px)','range',13,9,24,1], 'domain_label'=>['Testo footer sinistro','text','christianbartolone.it'], 'copyright'=>['Testo footer destro','text','© 2026'],
 ]],
 'slider'=>['Slider',[
 'slider_enabled'=>['Slider attivo','checkbox',1], 'scale'=>['Dimensione durante transizione (%)','range',94,65,100,1], 'slide_radius'=>['Angoli durante transizione (px)','range',12,0,60,1], 'gap'=>['Distanza tra video (px)','range',24,0,80,1], 'shrink_ms'=>['Riduzione (ms)','range',240,0,1200,10], 'swipe_ms'=>['Scorrimento (ms)','range',480,100,1500,10], 'expand_ms'=>['Espansione (ms)','range',280,0,1200,10], 'wheel_threshold'=>['Soglia scroll (px): più bassa = più sensibile','range',30,5,160,1], 'wheel_quiet'=>['Pausa fra gesti scroll (ms)','range',160,60,600,10], 'touch_threshold'=>['Soglia swipe touch (px)','range',45,15,150,1], 'loop'=>['Navigazione circolare','checkbox',1], 'preload'=>['Precarica video successivo','checkbox',1], 'indicator'=>['Mostra indicatore scroll','checkbox',1], 'indicator_label'=>['Testo indicatore','text','SCROLL TO SWIPE'],
 ]],
 'grain'=>['Film grain',[
 'grain_enabled'=>['Grana attiva','checkbox',1], 'grain_opacity'=>['Intensità (%)','range',60,0,100,1], 'grain_size'=>['Dimensione texture (px)','range',220,60,600,5], 'grain_contrast'=>['Contrasto','range',1.8,0.5,4,0.1],
 ]],
 'cursor'=>['Cursore',[
 'cursor_enabled'=>['Cursore personalizzato','checkbox',1], 'cursor_size'=>['Diametro (px)','range',10,3,40,1], 'cursor_color'=>['Colore cursore','color','#ffffff'], 'cursor_label'=>['Etichetta','text','VIEW WORK'], 'cursor_label_size'=>['Dimensione etichetta (px)','range',12,8,24,1], 'cursor_smooth'=>['Velocità inseguimento etichetta (%)','range',8,2,100,1], 'cursor_x'=>['Distanza orizzontale (px)','range',20,0,80,1], 'cursor_y'=>['Distanza verticale (px)','range',18,0,80,1],
 ]],
 'menu'=>['Navigazione',[
 'menu_enabled'=>['Menu personalizzato','checkbox',1], 'menu_project_limit'=>['Numero massimo di progetti visibili (0 = nessuno)','range',6,0,30,1], 'menu_label'=>['Testo pulsante','text','MENU'], 'close_label'=>['Testo chiusura','text','CLOSE'], 'menu_bg'=>['Sfondo pannello','color','#e8e8e8'], 'menu_text'=>['Testo pannello','color','#171717'], 'menu_width'=>['Larghezza desktop (px)','range',428,260,650,1], 'menu_radius'=>['Raggio pannello (px)','range',7,0,40,1], 'menu_ms'=>['Durata animazione (ms)','range',350,0,1000,10], 'menu_dim'=>['Oscuramento sfondo (%)','range',25,0,80,1], 'menu_pages_size'=>['Pages: dimensione testo desktop (px)','range',18,12,32,1],
 'menu_pages_size_mobile'=>['Pages: dimensione testo smartphone (px)','range',18,12,32,1],
 'menu_pages_line'=>['Pages: altezza riga desktop (px)','range',22,14,48,1],
 'menu_pages_line_mobile'=>['Pages: altezza riga smartphone (px)','range',24,14,48,1],
 'menu_projects_size'=>['Projects: dimensione testo desktop (px)','range',14,10,28,1],
 'menu_projects_size_mobile'=>['Projects: dimensione testo smartphone (px)','range',14,10,28,1],
 'menu_projects_line'=>['Projects: altezza riga desktop (px)','range',19,12,44,1],
 'menu_projects_line_mobile'=>['Projects: altezza riga smartphone (px)','range',24,12,44,1],
 'menu_socials_size'=>['Socials: dimensione testo desktop (px)','range',11,10,24,1],
 'menu_socials_size_mobile'=>['Socials: dimensione testo smartphone (px)','range',11,10,24,1],
 'menu_socials_line'=>['Socials: altezza riga desktop (px)','range',16,12,40,1],
 'menu_socials_line_mobile'=>['Socials: altezza riga smartphone (px)','range',24,12,40,1],
 'menu_heading_size'=>['Intestazioni: dimensione testo desktop (px)','range',12,10,24,1],
 'menu_heading_size_mobile'=>['Intestazioni: dimensione testo smartphone (px)','range',12,10,24,1],
 'menu_heading_line'=>['Intestazioni: altezza riga desktop (px)','range',16,12,36,1],
 'menu_heading_line_mobile'=>['Intestazioni: altezza riga smartphone (px)','range',16,12,36,1],
 'menu_heading_pad'=>['Distanza intestazione dalla linea desktop (px)','range',8,0,30,1],
 'menu_heading_pad_mobile'=>['Distanza intestazione dalla linea smartphone (px)','range',8,0,30,1],
 'menu_heading_gap'=>['Distanza linea dalle voci desktop (px)','range',8,0,30,1],
 'menu_heading_gap_mobile'=>['Distanza linea dalle voci smartphone (px)','range',8,0,30,1],
 'menu_column_gap'=>['Distanza colonne / sezioni desktop (px)','range',20,0,60,1],
 'menu_column_gap_mobile'=>['Distanza colonne / sezioni smartphone (px)','range',20,0,60,1],
 'menu_social_gap'=>['Distanza Projects e Socials desktop (px)','range',20,0,60,1],
 'menu_social_gap_mobile'=>['Distanza Projects e Socials smartphone (px)','range',20,0,60,1],
 'menu_pad_top'=>['Margine interno superiore desktop (px)','range',34,32,80,1],
 'menu_pad_top_mobile'=>['Margine interno superiore smartphone (px)','range',34,32,80,1],
 'menu_pad_x'=>['Margine interno laterale desktop (px)','range',20,8,50,1],
 'menu_pad_x_mobile'=>['Margine interno laterale smartphone (px)','range',20,8,50,1],
 'menu_pad_bottom'=>['Margine interno inferiore desktop (px)','range',20,0,60,1],
 'menu_pad_bottom_mobile'=>['Margine interno inferiore smartphone (px)','range',20,0,60,1],
 'menu_reveal_ms'=>['Durata comparsa voci (ms)','range',400,0,1200,1],
 'menu_reveal_start'=>['Ritardo iniziale (ms)','range',80,0,500,1],
 'menu_reveal_step'=>['Ritardo tra voci (ms)','range',40,0,200,1],
 'instagram'=>['URL Instagram','url',''], 'linkedin'=>['URL LinkedIn','url',''], 'youtube'=>['URL YouTube','url',''],
 ]],
 'works'=>['Pagina Works',[
 'works_card_width'=>['Larghezza massima schede (px)','range',720,280,900,10],
 'works_card_gap'=>['Spazio orizzontale tra schede (px)','range',30,8,64,1],
 'works_row_gap'=>['Spazio verticale tra schede (px)','range',82,16,120,1],
 'works_filter_gap'=>['Spazio tra filtri (px)','range',29,4,50,1],
 'works_heading_size'=>['Titolo introduttivo max (px)','range',60,28,84,1],
 'works_project_size'=>['Titoli progetti max (px)','range',19,12,30,1],
 'works_category_size'=>['Categorie max (px)','range',15,10,24,1],
 'works_filter_size'=>['Testo filtri max (px)','range',15,10,24,1],
 ]],
 'work'=>['Pagine progetto',[
 'work_logo'=>['Logo (URL, vuoto = logo attuale)','url',''],
 'work_bg'=>['Sfondo scheda','color','#ffffff'],'work_text'=>['Colore testi','color','#111111'],
 'work_hero'=>['Altezza video desktop (% schermo)','range',76,35,100,1],'work_hero_mobile'=>['Altezza video mobile (% schermo)','range',65,30,100,1],'work_dim'=>['Oscuramento video (%)','range',12,0,85,1],
 'work_radius'=>['Raggio scheda bianca (px)','range',24,0,80,1],'work_width'=>['Larghezza massima contenuto (px)','range',1200,600,1800,20],
 'work_gutter'=>['Margine contenuto desktop (%)','range',9.5,2,20,0.5],'work_gutter_mobile'=>['Margine contenuto mobile (%)','range',6,2,15,0.5],
 'work_pad'=>['Spazio verticale desktop (px)','range',70,12,150,2],'work_pad_mobile'=>['Spazio verticale mobile (px)','range',32,12,100,2],
 'work_title'=>['Dimensione massima titolo (px)','range',84,30,140,2],'work_body'=>['Dimensione testo desktop (px)','range',25,14,40,1],'work_body_mobile'=>['Dimensione testo mobile (px)','range',16,12,28,1],
 'work_gap'=>['Spazio tra immagini desktop (px)','range',28,0,80,2],'work_gap_mobile'=>['Spazio tra immagini mobile (px)','range',12,0,50,1],
 'work_post_height'=>['Post: altezza massima (px)','range',280,100,560,10],
 'work_post_gap'=>['Post: distanza tra immagini (px)','range',16,0,50,1],
 'work_card'=>['Larghezza reel desktop (%)','range',29,15,80,1],'work_card_mobile'=>['Larghezza reel mobile (%)','range',65,35,95,1],'work_card_radius'=>['Raggio reel (px)','range',24,0,60,1],
 'work_post_radius'=>['Post: angoli arrotondati (px)','range',12,0,40,1],
 'work_reel_gap'=>['Reel: distanza tra video (px)','range',28,0,80,2],
 ]],
 'contact'=>['Contatti',[
 'contact_image_id'=>['Immagine header','image',0],
 'contact_video_url'=>['Video header (URL, facoltativo)','url',''],
 'contact_email'=>['Email pubblica','email','info@christianbartolone.it'],
 'contact_phone'=>['Telefono','text','+39 379 1475 704'],
 'contact_vat'=>['Partita IVA','text','04541340982'],
 'contact_intro'=>['Sottotitolo','text','NEED A VIDEO, A PHOTO SHOOT, OR A FRESH LOOK FOR YOUR SOCIALS?'],
 'contact_heading'=>['Titolo','text','TELL ME ABOUT IT'],
 'contact_heading_size'=>['Titolo (px)','range',76,26,100,1],
 'contact_intro_size'=>['Sottotitolo (px)','range',24,12,40,1],
 'contact_details_size'=>['Recapiti (px)','range',24,14,40,1],
 'contact_label_size'=>['Etichette e pulsante (px)','range',19,12,28,1],
 'contact_field_size'=>['Campi del modulo (px)','range',25,16,40,1],
 'contact_form_id'=>['ID modulo Fluent Forms (0 = modulo interno)','number',0],
 'contact_recipient'=>['Destinatario email (vuoto = email pubblica)','email',''],
 'contact_turnstile_enabled'=>['Protezione Cloudflare Turnstile','checkbox',0],
 'contact_turnstile_sitekey'=>['Site key','text',''],
 'contact_turnstile_secret'=>['Secret key','secret',''],
 ]],
 'error_page'=>['Pagina 404',[
 'error_image_id'=>['Immagine di sfondo (facoltativa)','image',0],
 'error_dim'=>['Oscuramento sfondo (%)','range',32,0,85,1],
 'error_code_size'=>['Numero 404 max (px)','range',260,90,320,5],
 'error_message_size'=>['Testo PAGE NOT FOUND max (px)','range',28,14,44,1],
 ]],
 'work_footer'=>['Footer progetti',[
 'work_footer_size'=>['Dimensione testo footer (px)','range',13,10,26,1],
 'work_footer_weight'=>['Peso testo footer','weight',500],
 'work_footer_text'=>['Colore testo footer','color','#111111'],
 'work_footer_bg'=>['Sfondo footer','color','#ffffff'],
 'work_footer_spacing'=>['Spazio interno footer (px)','range',30,12,80,2],
 'work_nav_size'=>['Dimensione titolo progetto (px)','range',30,14,40,1],
 'work_nav_weight'=>['Peso titolo progetto','weight',700],
 'work_nav_text'=>['Colore testo box','color','#111111'],
 'work_nav_bg'=>['Sfondo box','color','#f4f4f4'],
 ]],
 'updates'=>['Aggiornamenti',[
 'github_repo'=>['Repository GitHub pubblico (proprietario/repository)','repo',''],
 'github_auto_update'=>['Aggiorna automaticamente da GitHub (ogni 15 minuti)','checkbox',1],
 ]],
 ];}
function cbsm_defaults(){ $out=[]; foreach(cbsm_schema() as $section)foreach($section[1] as $k=>$f)$out[$k]=$f[2];return $out;}
function cbsm_get(){return array_replace(cbsm_defaults(),(array)get_option('cbsm_settings',[]));}
function cbsm_clean($input){$out=cbsm_defaults();if(!is_array($input))return $out;foreach(cbsm_schema() as $section)foreach($section[1] as $k=>$f){if(!array_key_exists($k,$input)||!is_scalar($input[$k]))continue;$v=$input[$k];switch($f[1]){case 'secret':break;case 'number':$out[$k]=min(999999999,absint($v));break;case 'checkbox':$out[$k]=empty($v)?0:1;break;case 'range':$out[$k]=is_numeric($v)?max($f[3],min($f[4],(float)$v)):$f[2];break;case 'weight':$out[$k]=in_array((int)$v,[400,500,600,700],true)?(int)$v:$f[2];break;case 'color':$out[$k]=sanitize_hex_color($v)?:$f[2];break;case 'email':$out[$k]=sanitize_email($v)?:$f[2];break;case 'url':$out[$k]=esc_url_raw($v,['http','https']);break;case 'image':$id=absint($v);$out[$k]=$id&&wp_attachment_is_image($id)?$id:0;break;case 'repo':$out[$k]=preg_match('~^[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+$~',(string)$v)?(string)$v:'';break;default:$out[$k]=sanitize_text_field($v);}}
 // The secret is kept separately from exported/preview settings.
 if(current_user_can('manage_options')){
  if(!empty($input['contact_turnstile_secret_clear']))delete_option('cbsm_turnstile_secret');
  elseif(isset($input['contact_turnstile_secret'])&&is_string($input['contact_turnstile_secret'])&&trim($input['contact_turnstile_secret'])!==''){
   $secret=trim($input['contact_turnstile_secret']);
   if(preg_match('/^[A-Za-z0-9_-]{1,512}$/D',$secret))update_option('cbsm_turnstile_secret',$secret,false);
   else add_settings_error('cbsm_settings','cbsm_secret_invalid','Secret key non valida: la chiave precedente è stata conservata.');
  }
 }
 unset($out['contact_turnstile_secret']);
 // Fonts are used inside a CSS string, not arbitrary CSS.
 $out['font']=preg_replace('/[^\p{L}\p{N} _-]/u','',$out['font'])?:'Space Grotesk';return $out;}
function cbsm_css_vars($s){$v=['font'=>'"'.$s['font'].'",sans-serif','white'=>$s['white'],'black'=>$s['black'],'button-bg'=>$s['button_bg'],'menu-accent'=>$s['accent'],'menu-bg'=>$s['menu_bg'],'menu-text'=>$s['menu_text'],'cursor-color'=>$s['cursor_color'],'grain-opacity'=>$s['grain_enabled']?$s['grain_opacity']/100:0,'grain-contrast'=>$s['grain_contrast'],'menu-dim'=>$s['menu_dim']/100,'menu-ms'=>$s['menu_ms'].'ms','title-right'=>$s['title_right'].'%'];foreach(['margin_desktop','margin_mobile','button_radius','logo_width','logo_top','contact_top','contact_width','contact_mobile_width','logo_top_mobile','contact_top_mobile','title_size','title_mobile','year_size','year_mobile','footer_bottom','footer_mobile_bottom','footer_size','grain_size','cursor_size','cursor_label_size','menu_width','menu_radius','menu_pages_size','menu_pages_size_mobile','menu_pages_line','menu_pages_line_mobile','menu_projects_size','menu_projects_size_mobile','menu_projects_line','menu_projects_line_mobile','menu_socials_size','menu_socials_size_mobile','menu_socials_line','menu_socials_line_mobile','menu_heading_size','menu_heading_size_mobile','menu_heading_line','menu_heading_line_mobile','menu_heading_pad','menu_heading_pad_mobile','menu_heading_gap','menu_heading_gap_mobile','menu_column_gap','menu_column_gap_mobile','menu_social_gap','menu_social_gap_mobile','menu_pad_top','menu_pad_top_mobile','menu_pad_x','menu_pad_x_mobile','menu_pad_bottom','menu_pad_bottom_mobile'] as $k)$v[str_replace('_','-',$k)]=$s[$k].'px';foreach(['menu_reveal_ms','menu_reveal_start','menu_reveal_step'] as $k)$v[str_replace('_','-',$k)]=$s[$k].'ms';foreach(['menu_pages_size','menu_projects_size','menu_socials_size','menu_heading_size','menu_pages_line','menu_projects_line','menu_socials_line','menu_heading_line','menu_column_gap','menu_social_gap','menu_pad_x','menu_pad_top','menu_pad_bottom','menu_heading_pad','menu_heading_gap'] as $k)$v['desktop-'.str_replace('_','-',$k)]=$s[$k].'px';$css=':root{';foreach($v as $k=>$val)$css.='--cb-'.$k.':'.$val.';';return $css.'}';}
add_action('admin_menu',function(){add_menu_page('CB Studio Manager','CB Studio','manage_options','cb-studio-manager','cbsm_admin','dashicons-admin-customizer',3);});
add_action('admin_init',function(){register_setting('cbsm_group','cbsm_settings',['type'=>'array','sanitize_callback'=>'cbsm_clean','default'=>cbsm_defaults()]);});
add_action('admin_enqueue_scripts',function($hook){if($hook!=='toplevel_page_cb-studio-manager')return;wp_enqueue_media();wp_enqueue_style('cbsm-admin',plugins_url('assets/admin.css',CBSM_FILE),[],CBSM_VERSION);wp_enqueue_script('cbsm-admin',plugins_url('assets/admin.js',CBSM_FILE),[],CBSM_VERSION,true);wp_localize_script('cbsm-admin','CBSM_ADMIN',['defaults'=>cbsm_defaults()]);});
add_action('admin_post_cbsm_check_updates',function(){
 if(!current_user_can('manage_options')||!current_user_can('update_plugins'))wp_die('Accesso non autorizzato.', '', ['response'=>403]);
 check_admin_referer('cbsm_check_updates');
 $repo=cbsm_get()['github_repo'];
 if($repo)delete_site_transient('cbsm_release_'.md5($repo));
 delete_site_transient('update_plugins');
 wp_update_plugins();
 wp_safe_redirect(add_query_arg('cbsm_checked','1',admin_url('admin.php?page=cb-studio-manager')));
 exit;
});
/* Manual privacy-retention review: site-wide reminder only; never deletes entries. */
add_action('admin_notices',function(){
 if(!current_user_can('manage_options'))return;
 $screen=get_current_screen();
 if(!$screen||!in_array($screen->id,['dashboard','toplevel_page_cb-studio-manager'],true))return;
 $settings=cbsm_get();
 $form_id=absint($settings['contact_form_id']??0);
 if(!$form_id)return;
 $now=time();
 $last=(int)get_option('cbsm_contact_retention_reviewed_at',0);
 if($last>0&&$last<=$now&&($now-$last)<30*DAY_IN_SECONDS)return;
 $entries=add_query_arg(['page'=>'fluent_forms','route'=>'entries','form_id'=>$form_id],admin_url('admin.php'));
 ?>
 <div class="notice notice-info">
  <p><strong>CB Studio — Promemoria privacy</strong></p>
  <p>Controlla le richieste di contatto concluse senza un rapporto professionale: cancella quelle chiuse da almeno 12 mesi, salvo obblighi di conservazione o esigenze documentate di tutela dei diritti. Verifica anche le copie nelle email e la gestione dei backup.</p>
  <form method="post" action="<?php echo esc_url(admin_url('admin-post.php'));?>">
   <input type="hidden" name="action" value="cbsm_contact_retention_reviewed">
   <?php wp_nonce_field('cbsm_contact_retention_reviewed');?>
   <p><a class="button button-primary" href="<?php echo esc_url($entries);?>">Apri richieste di contatto</a> <button type="submit" class="button">Controllo effettuato</button></p>
  </form>
 </div>
 <?php
});
add_action('admin_post_cbsm_contact_retention_reviewed',function(){
 if(!current_user_can('manage_options'))wp_die('Accesso non autorizzato.', '', ['response'=>403]);
 if(($_SERVER['REQUEST_METHOD']??'')!=='POST')wp_die('Metodo non consentito.', '', ['response'=>405]);
 check_admin_referer('cbsm_contact_retention_reviewed');
 update_option('cbsm_contact_retention_reviewed_at',time(),false);
 wp_safe_redirect(wp_get_referer()?:admin_url('admin.php?page=cb-studio-manager'));
 exit;
});

function cbsm_admin(){if(!current_user_can('manage_options'))return;$s=cbsm_get();$preview=add_query_arg(['cbsm_preview'=>wp_create_nonce('cbsm_preview'),'cbsm_t'=>time()],home_url('/'));$work_preview='';$error_preview=add_query_arg(['cbsm_preview'=>wp_create_nonce('cbsm_preview'),'cbsm_t'=>time()],home_url('/cbsm-missing-page-preview-9e6d4/'));$works_preview=add_query_arg(['cbsm_preview'=>wp_create_nonce('cbsm_preview'),'cbsm_t'=>time()],get_post_type_archive_link('cb_project')?:home_url('/works/'));$contact_preview='';$contact_page=get_page_by_path('contact',OBJECT,'page');if($contact_page&&current_user_can('edit_post',$contact_page->ID))$contact_preview=add_query_arg(['cbsm_preview'=>wp_create_nonce('cbsm_preview'),'cbsm_t'=>time()],get_preview_post_link($contact_page));$sample=get_page_by_path('sofar-sound-brescia',OBJECT,'cb_project');if(!$sample){$samples=get_posts(['post_type'=>'cb_project','numberposts'=>1,'post_status'=>'publish']);$sample=$samples[0]??null;}if($sample&&current_user_can('edit_post',$sample->ID)){$work_preview=add_query_arg(['cbsm_preview'=>wp_create_nonce('cbsm_preview'),'cbsm_t'=>time()],get_preview_post_link($sample));}?>
<div class="wrap cbsm-admin"><header class="cbsm-head"><div class="cbsm-brand"><span class="cbsm-mark" aria-hidden="true">CB</span><div><h1>CB Studio <small>v<?php echo esc_html(CBSM_VERSION); ?></small></h1><p>Gestione del sito</p></div></div><div class="cbsm-head-actions"><span class="cbsm-badge <?php echo $s['enabled']?'on':'';?>"><?php echo $s['enabled']?'Motore attivo':'Modalità sicura';?></span><a class="button" href="<?php echo esc_url(home_url('/'));?>" target="_blank" rel="noopener">Visita il sito <span aria-hidden="true">↗</span></a><button type="submit" form="cbsm-form" class="button button-primary">Salva impostazioni</button></div></header>
<nav class="cbsm-topnav" aria-label="CB Studio"><a class="active" aria-current="page" href="<?php echo esc_url(admin_url('admin.php?page=cb-studio-manager'));?>"><span class="dashicons dashicons-admin-settings" aria-hidden="true"></span> Impostazioni</a><a href="<?php echo esc_url(admin_url('admin.php?page=cbsm-portfolio'));?>"><span class="dashicons dashicons-portfolio" aria-hidden="true"></span> Portfolio</a></nav>
<?php if(current_user_can('update_plugins')):
$updates=get_site_transient('update_plugins');
$available=$updates->response[plugin_basename(CBSM_FILE)]??null;
$has_update=is_object($available)&&!empty($available->new_version)&&version_compare($available->new_version,CBSM_VERSION,'>');
?>
<details class="cbsm-update-card" <?php if($has_update||isset($_GET['cbsm_checked']))echo 'open';?>><summary><span class="dashicons dashicons-update" aria-hidden="true"></span> Aggiornamenti <small><?php echo $has_update?'Nuova versione disponibile':'Versione '.esc_html(CBSM_VERSION);?></small></summary>
<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="cbsm-update-form">
<input type="hidden" name="action" value="cbsm_check_updates">
<?php wp_nonce_field('cbsm_check_updates'); ?>
<button type="submit" class="button button-secondary">Svuota cache e cerca aggiornamenti</button>
<?php if($has_update):?>
<button type="button" class="button button-primary" id="cbsm-update-now" data-nonce="<?php echo esc_attr(wp_create_nonce('updates'));?>" data-plugin="<?php echo esc_attr(plugin_basename(CBSM_FILE));?>">Aggiorna alla <?php echo esc_html($available->new_version);?></button>
<?php elseif(isset($_GET['cbsm_checked'])):?>
<span> Nessun aggiornamento disponibile.</span>
<?php endif;?>
<span id="cbsm-update-status" role="status" aria-live="polite"></span>
<a id="cbsm-update-fallback" href="<?php echo esc_url(admin_url('plugins.php'));?>" hidden>Apri aggiornamenti WordPress</a>
</form>
<div class="notice notice-info inline"><p><strong>Aggiornamenti automatici: <?php echo cbsm_auto_on()?'attivi':(get_option('cbsm_auto_paused')?'in pausa':'disattivati'); ?></strong> · Controllo ogni 15 minuti circa. <?php $checked=get_option('cbsm_auto_checked');if($checked):?> Ultimo controllo: <?php echo esc_html(wp_date('d/m/Y H:i',(int)$checked));?>.<?php endif;?> <?php echo esc_html(get_option('cbsm_auto_status',''));?></p>
<?php if(cbsm_trusted_repo()&&(cbsm_previous_release()||get_option('cbsm_auto_paused')||get_option('cbsm_auto_failed'))):?>
<form method="post" action="<?php echo esc_url(admin_url('admin-post.php'));?>" style="padding-bottom:10px">
<input type="hidden" name="action" value="cbsm_update_control"><?php wp_nonce_field('cbsm_update_control');?>
<?php if(get_option('cbsm_auto_paused')||get_option('cbsm_auto_failed')):?><button name="cbsm_mode" value="resume" class="button">Riattiva aggiornamenti</button><?php endif;?>
<?php if(cbsm_previous_release()):?><button name="cbsm_mode" value="rollback" class="button" onclick="return confirm('Ripristinare la release precedente? Gli aggiornamenti automatici verranno sospesi. Le impostazioni rimarranno intatte.')">Ripristina release <?php echo esc_html(cbsm_previous_release());?></button><?php endif;?>
</form><?php endif;?></div></details>
<?php endif; ?>
<?php settings_errors(); ?>
<?php if(!$s['enabled']):?><div class="notice notice-info inline"><p><strong>Prima installazione:</strong> il plugin non cambia il sito finché non attivi il motore. Prima della migrazione disattiva gli snippet CB in WPCode (senza cancellarli), poi attiva il motore e salva. I progetti esistenti vengono riutilizzati.</p></div><?php endif;?>
<form method="post" action="options.php" id="cbsm-form"><?php settings_fields('cbsm_group');?>
<div class="cbsm-layout"><aside class="cbsm-nav" aria-label="Sezioni impostazioni"><?php $icons=['general'=>'admin-settings','home'=>'admin-home','slider'=>'slides','grain'=>'format-image','cursor'=>'marker','menu'=>'menu','works'=>'screenoptions','work'=>'portfolio','contact'=>'email-alt','error_page'=>'warning','work_footer'=>'align-wide','updates'=>'update'];$groups=['general'=>'Sito','home'=>'Aspetto','works'=>'Pagine','updates'=>'Sistema'];foreach(cbsm_schema() as $key=>$section):if(isset($groups[$key])):?><h3><?php echo esc_html($groups[$key]);?></h3><?php endif;?><button type="button" data-tab="<?php echo esc_attr($key);?>"><span class="dashicons dashicons-<?php echo esc_attr($icons[$key]??'admin-generic');?>" aria-hidden="true"></span><span><?php echo esc_html($section[0]);?></span></button><?php endforeach;?></aside>
<div class="cbsm-controls"><?php foreach(cbsm_schema() as $key=>$section):?><section data-panel="<?php echo esc_attr($key);?>" hidden><h2><?php echo esc_html($section[0]);?></h2><?php if($key==='updates'):?><p>Il plugin controlla GitHub ogni 15 minuti circa, quando WordPress esegue le attività pianificate. Le release precedenti restano disponibili per il ripristino. Le impostazioni del portfolio non vengono modificate. L'aggiornamento automatico è riservato al repository originale di CB Studio.</p><?php endif;?><?php
$primary=[
 'general'=>['enabled','responsive_auto','favicon_id','favicon_dark_id','font','white','black','accent','margin_desktop'],
 'home'=>['logo_width','contact_label','contact_url','title_size','year_size','domain_label','copyright'],
 'slider'=>['slider_enabled','scale','slide_radius','swipe_ms','preload','indicator_label'],
 'grain'=>['grain_enabled','grain_opacity','grain_size'],
 'cursor'=>['cursor_enabled','cursor_size','cursor_label','cursor_smooth'],
 'menu'=>['menu_enabled','menu_project_limit','menu_label','close_label','menu_bg','menu_text','menu_projects_size','menu_projects_line','menu_ms','instagram','linkedin','youtube'],
 'works'=>array_keys(cbsm_schema()['works'][1]),
 'work'=>['work_logo','work_bg','work_text','work_hero','work_width','work_title','work_body','work_gap','work_post_height','work_post_gap','work_post_radius','work_card','work_reel_gap','work_card_radius'],
 'contact'=>array_keys(cbsm_schema()['contact'][1]),
 'error_page'=>array_keys(cbsm_schema()['error_page'][1]),
 'work_footer'=>array_keys(cbsm_schema()['work_footer'][1]),
 'updates'=>['github_auto_update'],
];
$all_fields=$section[1];$main=array_values(array_intersect($primary[$key]??[],array_keys($all_fields)));$advanced=array_values(array_diff(array_keys($all_fields),$main));
$groups=[''=>$main];if($advanced)$groups['Impostazioni avanzate']=$advanced;
foreach($groups as $group=>$group_keys):
if($group!==''):?><details class="cbsm-menu-group cbsm-advanced"><summary><?php echo esc_html($group);?></summary><p class="description">Le regolazioni specifiche per smartphone sono usate quando l'adattamento automatico è disattivato.</p><?php endif;
foreach($group_keys as $k):$f=$all_fields[$k];if($key==='work'){if($k==='work_logo')echo '<h3>Generali</h3>';if($k==='work_hero')echo '<h3>Header</h3>';if($k==='work_width')echo '<h3>Contenuto</h3>';if($k==='work_post_height')echo '<h3>Carosello post</h3>';if($k==='work_card')echo '<h3>Carosello reel</h3>';}if($key==='work_footer'&&$k==='work_footer_size')echo '<h3>Footer</h3>';if($key==='work_footer'&&$k==='work_nav_size')echo '<h3>Navigazione progetti</h3>';if($key==='contact'){if($k==='contact_image_id')echo '<h3>Header e contenuti</h3>';if($k==='contact_heading_size')echo '<h3>Tipografia responsive</h3>';if($k==='contact_form_id')echo '<h3>Modulo di contatto</h3><p class="description">Inserisci il numero ID dal shortcode di Fluent Forms. Email, conferme e antispam del modulo esterno si configurano in Fluent Forms.</p>';if($k==='contact_recipient')echo '<h3>Modulo interno (solo con ID 0)</h3>';if($k==='contact_turnstile_enabled')echo '<h3>Sicurezza Cloudflare</h3><p class="description">Crea un widget Managed in Cloudflare Turnstile per il tuo dominio e inserisci le due chiavi. Attiva la protezione solo dopo averle salvate.</p>';} ?>
<div class="cbsm-field cbsm-type-<?php echo esc_attr($f[1]);?>"><label for="cbsm-<?php echo esc_attr($k);?>"><?php echo esc_html($key==='menu'?str_replace([' desktop (px)',' smartphone (px)'],' (px)',$f[0]):$f[0]);?></label><div class="cbsm-input"><?php $name='cbsm_settings['.$k.']';$id='cbsm-'.$k;if($f[1]==='secret'):?><input type="password" id="<?php echo esc_attr($id);?>" name="<?php echo esc_attr($name);?>" value="" autocomplete="new-password" placeholder="<?php echo esc_attr(cbsm_turnstile_secret()?'Chiave salvata':'Inserisci chiave segreta'); ?>"><p class="description">Lascia vuoto per mantenere la chiave salvata.</p><label><input type="checkbox" name="cbsm_settings[contact_turnstile_secret_clear]" value="1"> Rimuovi chiave salvata</label><?php elseif($f[1]==='checkbox'):?><input type="hidden" name="<?php echo esc_attr($name);?>" value="0"><input type="checkbox" id="<?php echo esc_attr($id);?>" name="<?php echo esc_attr($name);?>" value="1" <?php checked($s[$k],1);?> data-setting="<?php echo esc_attr($k);?>"><?php elseif($f[1]==='image'):?><div class="cbsm-media-field"><input type="hidden" id="<?php echo esc_attr($id);?>" name="<?php echo esc_attr($name);?>" value="<?php echo esc_attr($s[$k]);?>" data-setting="<?php echo esc_attr($k);?>"><img class="cbsm-icon-preview" alt="Anteprima immagine" src="<?php echo esc_url($s[$k]?wp_get_attachment_image_url($s[$k],'thumbnail'):($k==='favicon_id'?get_site_icon_url(64):''));?>" <?php if(!$s[$k]&&($k!=='favicon_id'||!get_site_icon_url(64)))echo 'hidden';?>><button type="button" class="button cbsm-select-icon">Scegli immagine</button><button type="button" class="button cbsm-clear-icon">Rimuovi immagine</button></div><p class="description"><?php echo in_array($k,['contact_image_id','error_image_id'],true)?'Consigliata una foto orizzontale ad alta risoluzione.':'Consigliata un’immagine quadrata da 512 × 512 px.'; ?></p><?php elseif($f[1]==='weight'):?><select id="<?php echo esc_attr($id);?>" name="<?php echo esc_attr($name);?>" data-setting="<?php echo esc_attr($k);?>"><?php foreach([400=>'Normale',500=>'Medium',600=>'Semibold',700=>'Bold'] as $weight=>$label):?><option value="<?php echo esc_attr($weight);?>" <?php selected($s[$k],$weight);?>><?php echo esc_html($label);?></option><?php endforeach;?></select><?php elseif($f[1]==='range'):?><input type="range" id="<?php echo esc_attr($id);?>" name="<?php echo esc_attr($name);?>" value="<?php echo esc_attr($s[$k]);?>" min="<?php echo esc_attr($f[3]);?>" max="<?php echo esc_attr($f[4]);?>" step="<?php echo esc_attr($f[5]);?>" data-setting="<?php echo esc_attr($k);?>"><output><?php echo esc_html($s[$k]);?></output><?php else:?><input type="<?php echo esc_attr($f[1]==='repo'?'text':$f[1]);?>" id="<?php echo esc_attr($id);?>" name="<?php echo esc_attr($name);?>" value="<?php echo esc_attr($s[$k]);?>" <?php if($f[1]==='number')echo 'min="0" max="999999999" step="1"';?> <?php if($k!=='contact_recipient'):?>data-setting="<?php echo esc_attr($k);?>"<?php endif;?>><?php if($k==='contact_recipient'):?><p class="description">Salva le impostazioni prima di inviare una prova.</p><button class="button" type="submit" form="cbsm-contact-test">Invia email di test</button><?php $test=isset($_GET['cbsm_contact_test'])&&is_string($_GET['cbsm_contact_test'])?sanitize_key(wp_unslash($_GET['cbsm_contact_test'])):'';if($test==='accepted'||$test==='error'):?><p role="status"><?php echo esc_html($test==='accepted'?'Email accettata da WordPress. Controlla la casella e lo spam.':'Invio non riuscito. Controlla il destinatario e la configurazione email.'); ?></p><?php endif;endif;?><?php endif;?></div></div><?php endforeach;if($group!==''):?></details><?php endif;endforeach;?></section><?php endforeach;?><div class="cbsm-actions"><?php submit_button('Salva impostazioni','primary','submit',false);?><button type="button" class="button" id="cbsm-reset">Ripristina valori</button><button type="button" class="button" id="cbsm-export">Esporta JSON</button><label class="button cbsm-import">Importa JSON<input type="file" id="cbsm-import" accept="application/json,.json" hidden></label></div><p id="cbsm-status" role="status"></p></div>
<div class="cbsm-preview"><div class="cbsm-previewbar"><strong>Anteprima</strong><div><button type="button" data-device="desktop">Desktop</button><button type="button" data-device="tablet">Tablet</button><button type="button" data-device="mobile">Mobile</button></div><a target="_blank" rel="noopener" href="<?php echo esc_url(home_url('/'));?>">Apri ↗</a></div><?php if($s['enabled']):?><div class="cbsm-frame-wrap"><iframe id="cbsm-preview" title="Anteprima sito" data-home-preview="<?php echo esc_url($preview);?>" data-work-preview="<?php echo esc_url($work_preview);?>" data-works-preview="<?php echo esc_url($works_preview);?>" data-contact-preview="<?php echo esc_url($contact_preview);?>" data-error-preview="<?php echo esc_url($error_preview);?>" src="<?php echo esc_url($preview);?>"></iframe></div><p class="description">L'anteprima aggiorna i controlli visivi senza salvare. Le dimensioni sono simulate nella finestra.</p><?php else:?><div class="cbsm-preview-off">L'anteprima del nuovo motore sarà disponibile dopo l'attivazione.</div><?php endif;?></div></div></form><form id="cbsm-contact-test" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cbsm_contact_test"><?php wp_nonce_field('cbsm_contact_test'); ?></form></div><?php }

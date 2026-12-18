<?php
if (!defined('ABSPATH')) exit;
function cbsm_pf_url($args=[]) { return add_query_arg(array_merge(['page'=>'cbsm-portfolio'],$args),admin_url('admin.php')); }
add_action('init',function(){
 if(post_type_exists('cb_project')) register_taxonomy('cb_portfolio_category',['cb_project'],['label'=>'Categorie portfolio','public'=>false,'show_ui'=>true,'show_in_rest'=>true,'hierarchical'=>false]);
},40);
add_action('admin_menu',function(){add_submenu_page('cb-studio-manager','Portfolio','Portfolio','manage_options','cbsm-portfolio','cbsm_pf_admin');},20);
function cbsm_pf_check(){if(!current_user_can('manage_options'))wp_die('Accesso non autorizzato.');}
function cbsm_pf_meta($id,$key){return $id?get_post_meta($id,$key,true):'';}
function cbsm_pf_fields(){return [
 'Dati progetto'=>[
 'cb_menu_order'=>['Ordine menù','number'],'cb_show_menu'=>['Mostra nel menù','checkbox'],'cb_accent'=>['Colore','color'],'cb_date_label'=>['Data (anche intervallo)','text'],'cb_artist'=>['Artista','text'],'cb_director'=>['Regista','text'],'cb_client'=>['Cliente','text'],'cb_category'=>['Categoria descrizione','text'],'cb_role'=>['Ruolo','text']],
 'Video e homepage'=>[
 'cb_home_video'=>['Video URL','video'],'cb_video_enabled'=>['Mostra video nella pagina progetto','checkbox'],'cb_full_video'=>['Video completo (opzionale)','video'],'cb_home_video_mobile'=>['Video mobile (opzionale)','video'],'cb_home_poster'=>['Poster homepage','image'],'cb_show_homepage'=>['Mostra nello slider homepage (automatico se pubblicato e con video o immagine)','checkbox'],'cb_slider_order'=>['Ordine slider homepage','number']],
 'Media del progetto'=>[
 'cb_carousel_image_urls'=>['Carosello post','images'],'cb_carousel_video_urls'=>['Video carosello','videos'],'cb_gallery_urls'=>['Galleria','images'],'cb_image_alt'=>['Testi alternativi immagini','altmap'],'cb_cover_url'=>['Copertina Work','image'],'cb_youtube'=>['Link YouTube','url']]
 ];}
function cbsm_pf_raw($key){return isset($_POST[$key])&&is_string($_POST[$key])?wp_unslash($_POST[$key]):'';}
function cbsm_pf_clean($v,$type){
 if($type==='checkbox')return $v==='1'?'1':'0';
 if($type==='number')return $v===''?'':(string)absint($v);
 if($type==='color')return sanitize_hex_color($v)?:'';
 if(in_array($type,['video','image','url'],true))return esc_url_raw(trim($v),['http','https']);
 if(in_array($type,['images','videos'],true))return implode("\n",cbsm_media_urls($v));
 if($type==='altmap'){$rows=[];foreach(cbsm_image_alt_map($v) as $url=>$alt)$rows[]=$url.' | '.$alt;return implode("\n",$rows);}
 return sanitize_text_field($v);
}
add_action('admin_post_cbsm_pf_save',function(){
 cbsm_pf_check();check_admin_referer('cbsm_pf_save');$id=absint($_POST['project_id']??0);
 if(!post_type_exists('cb_project'))wp_die('Attiva prima CB Studio.');
 if($id&&(get_post_type($id)!=='cb_project'||!current_user_can('edit_post',$id)))wp_die('Progetto non valido.');
 if(!$id&&!current_user_can('edit_posts'))wp_die('Accesso non autorizzato.');
 $title=sanitize_text_field(cbsm_pf_raw('post_title'));if($title==='')wp_die('Il titolo è obbligatorio.');
 $statuses=['draft','publish','private','pending'];$status=cbsm_pf_raw('post_status');if(!in_array($status,$statuses,true))$status=$id?get_post_status($id):'draft';
 if($status==='publish'&&!current_user_can('publish_posts'))wp_die('Non puoi pubblicare.');
 $data=['post_type'=>'cb_project','post_title'=>$title,'post_status'=>$status,'post_content'=>wp_kses_post(cbsm_pf_raw('post_content'))];
 if($id)$data['ID']=$id;
 $slug=sanitize_title(cbsm_pf_raw('post_name'));if($slug!=='')$data['post_name']=$slug;
 $result=$id?wp_update_post(wp_slash($data),true):wp_insert_post(wp_slash($data),true);
 if(is_wp_error($result)||!$result)wp_die('Impossibile salvare il progetto.');
 $id=(int)$result;
 foreach(cbsm_pf_fields() as $section){foreach($section as $key=>$f){$value=cbsm_pf_clean(cbsm_pf_raw($key),$f[1]);update_post_meta($id,$key,wp_slash($value));}}
 update_post_meta($id,'cb_extra_content',wp_slash(wp_kses_post(cbsm_pf_raw('cb_extra_content'))));
 update_post_meta($id,'cb_year',sanitize_text_field(cbsm_pf_raw('cb_date_label')));
 $terms=array_values(array_filter(array_map('sanitize_text_field',explode(',',cbsm_pf_raw('cb_categories')))));
 if(taxonomy_exists('cb_portfolio_category'))wp_set_object_terms($id,$terms,'cb_portfolio_category');
 wp_safe_redirect(cbsm_pf_url(['project_id'=>$id,'saved'=>1]));exit;
});
add_action('admin_post_cbsm_pf_order',function(){
 cbsm_pf_check();check_admin_referer('cbsm_pf_order');
 if(isset($_POST['publish_project'])){
  $id=absint($_POST['publish_project']);$post=get_post($id);
  if(!$post||$post->post_type!=='cb_project'||!in_array($post->post_status,['draft','pending','private','future'],true)||!current_user_can('edit_post',$id)||!current_user_can('publish_posts'))wp_die('Non puoi pubblicare questo progetto.');
  $result=wp_update_post(['ID'=>$id,'post_status'=>'publish'],true);
  if(is_wp_error($result)||!$result)wp_die('Impossibile pubblicare il progetto.');
  wp_safe_redirect(cbsm_pf_url(['saved'=>1]));exit;
 }
 $ids=isset($_POST['order_ids'])&&is_array($_POST['order_ids'])?array_unique(array_map('absint',$_POST['order_ids'])):[];
 $slider=isset($_POST['save_slider']);$n=1;
 foreach($ids as $id){if(get_post_type($id)!=='cb_project'||!current_user_can('edit_post',$id)||get_post_status($id)==='trash')continue;if($slider&&!cbsm_project_in_slider($id))continue;update_post_meta($id,$slider?'cb_slider_order':'cb_menu_order',$n++);}
 wp_safe_redirect(cbsm_pf_url(['saved'=>1]));exit;
});
add_action('admin_post_cbsm_pf_trash',function(){
 cbsm_pf_check();$id=absint($_POST['project_id']??0);check_admin_referer('cbsm_pf_trash_'.$id);
 if(get_post_type($id)!=='cb_project'||!current_user_can('delete_post',$id))wp_die('Accesso non autorizzato.');
 wp_trash_post($id);wp_safe_redirect(cbsm_pf_url(['saved'=>1]));exit;
});
add_action('admin_enqueue_scripts',function(){
 if(($_GET['page']??'')!=='cbsm-portfolio')return;
 wp_enqueue_media();
 wp_enqueue_style('cbsm-admin',plugins_url('assets/admin.css',CBSM_FILE),[],CBSM_VERSION);wp_enqueue_style('cbsm-pf-admin',plugins_url('assets/portfolio-admin.css',CBSM_FILE),['cbsm-admin'],CBSM_VERSION);
 wp_enqueue_script('cbsm-pf-admin',plugins_url('assets/portfolio-admin.js',CBSM_FILE),['jquery'],CBSM_VERSION,true);
});
function cbsm_pf_field($id,$key,$f){
 [$label,$type]=$f;$value=cbsm_pf_meta($id,$key);if($key==='cb_show_homepage')$value=cbsm_project_in_slider($id)?'1':'0';if($key==='cb_show_menu')$value=$value==='0'?'0':'1';if($key==='cb_date_label'&&$value==='')$value=cbsm_pf_meta($id,'cb_year');
 echo '<div class="cbpf-field">';
 if($type==='checkbox'){printf('<label><input type="checkbox" name="%s" value="1" %s> %s</label>',esc_attr($key),checked($value,'1',false),esc_html($label));}
 else{
 printf('<label for="%s">%s</label>',esc_attr($key),esc_html($label));
 if($type==='altmap'){
  $map=cbsm_image_alt_map($value);$urls=array_unique(array_merge(cbsm_media_urls(cbsm_pf_meta($id,'cb_gallery_urls')),cbsm_media_urls(cbsm_pf_meta($id,'cb_carousel_image_urls'))));
  $rows=[];foreach($urls as $url)$rows[]=$url.' | '.($map[$url]??'');
  foreach($map as $url=>$alt)if(!in_array($url,$urls,true))$rows[]=$url.' | '.$alt;
  printf('<textarea rows="8" name="%1$s" id="%1$s" class="widefat" placeholder="URL | Descrizione dell’immagine">%2$s</textarea><p class="description">Scrivi una breve descrizione reale dopo il separatore |. Salva il progetto per vedere qui anche le nuove immagini. Lascia vuoto se non hai ancora una descrizione.</p>',esc_attr($key),esc_textarea(implode("\n",$rows)));
 }
 else if(in_array($type,['images','videos'],true)){printf('<textarea rows="4" name="%1$s" id="%1$s" class="widefat" placeholder="Un URL per riga">%2$s</textarea>',esc_attr($key),esc_textarea($value));}
 else{ $input=in_array($type,['image','video','url'],true)?'url':($type==='color'?'text':$type);printf('<input class="widefat" id="%1$s" name="%1$s" type="%2$s" value="%3$s" %4$s>',esc_attr($key),esc_attr($input),esc_attr($value),$type==='number'?'min="0" step="1"':($type==='color'?'placeholder="#a74c12" pattern="#[0-9a-fA-F]{3}([0-9a-fA-F]{3})?"':''));if($type==='color')printf('<input type="color" class="cbpf-color" data-target="%s" value="%s" aria-label="Seleziona colore">',esc_attr($key),esc_attr(sanitize_hex_color($value)&&strlen($value)===7?$value:'#a74c12'));}
 if(in_array($type,['images','videos','image','video'],true))printf('<button type="button" class="button cbpf-media" data-target="%s" data-kind="%s" data-multiple="%s">Scegli dalla libreria</button>',esc_attr($key),strpos($type,'image')===0?'image':'video',in_array($type,['images','videos'],true)?'1':'0');
 }
 echo '</div>';
}
function cbsm_pf_admin(){
 cbsm_pf_check();echo '<div class="wrap cbsm-admin cbpf"><header class="cbsm-head"><div class="cbsm-brand"><span class="cbsm-mark" aria-hidden="true">CB</span><div><h1>CB Studio <small>v'.esc_html(CBSM_VERSION).'</small></h1><p>Gestione del portfolio</p></div></div><div class="cbsm-head-actions"><a class="button" href="'.esc_url(home_url('/')).'" target="_blank" rel="noopener">Visita il sito ↗</a></div></header><nav class="cbsm-topnav" aria-label="CB Studio"><a href="'.esc_url(admin_url('admin.php?page=cb-studio-manager')).'"><span class="dashicons dashicons-admin-settings" aria-hidden="true"></span> Impostazioni</a><a class="active" aria-current="page" href="'.esc_url(cbsm_pf_url()).'"><span class="dashicons dashicons-portfolio" aria-hidden="true"></span> Portfolio</a></nav>';
 if(isset($_GET['saved']))echo '<div class="notice notice-success is-dismissible"><p>Modifiche salvate.</p></div>';
 if(!post_type_exists('cb_project')){echo '<p>Attiva il frontend di CB Studio per gestire i progetti.</p></div>';return;}
 $id=absint($_GET['project_id']??0);
 if($id||isset($_GET['new'])){cbsm_pf_edit($id);echo '</div>';return;}
 $posts=get_posts(['post_type'=>'cb_project','post_status'=>['publish','draft','private','pending','future'],'numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
 usort($posts,function($a,$b){$x=cbsm_pf_meta($a->ID,'cb_menu_order');$y=cbsm_pf_meta($b->ID,'cb_menu_order');return (($x===''?PHP_INT_MAX:(int)$x)<=>($y===''?PHP_INT_MAX:(int)$y))?:($a->ID<=>$b->ID);});
 echo '<div class="cbpf-toolbar"><h2>Progetti</h2><a class="button button-primary" href="'.esc_url(cbsm_pf_url(['new'=>1])).'">+ Nuovo progetto</a><input type="search" id="cbpf-search" placeholder="Cerca progetto" aria-label="Cerca progetto"><span>'.count($posts).' progetti</span></div>';
 echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="cbsm_pf_order">';wp_nonce_field('cbsm_pf_order');
 echo '<table class="widefat striped cbpf-table"><thead><tr><th>Ordine</th><th>Progetto</th><th>Stato</th><th>Homepage</th><th>Menù</th><th>Azioni</th></tr></thead><tbody id="cbpf-list">';
 foreach($posts as $p){$pid=$p->ID;$cover=cbsm_pf_meta($pid,'cb_cover_url')?:cbsm_project_poster($pid,cbsm_pf_meta($pid,'cb_home_video'));$source=cbsm_pf_meta($pid,'cb_source_status');$status=get_post_status_object($p->post_status);$home=cbsm_project_in_slider($pid)&&$p->post_status==='publish'&&empty($p->post_password)&&(cbsm_project_hero_media($pid)['video']||cbsm_project_hero_media($pid)['poster']);echo '<tr draggable="true" data-search="'.esc_attr(strtolower($p->post_title)).'"><td><input type="hidden" name="order_ids[]" value="'.esc_attr($pid).'"><span class="cbpf-grip" title="Trascina">⋮⋮</span> <button type="button" class="button cbpf-up" aria-label="Sposta su">↑</button> <button type="button" class="button cbpf-down" aria-label="Sposta giù">↓</button></td><td><a class="cbpf-project" href="'.esc_url(cbsm_pf_url(['project_id'=>$pid])).'">'.($cover?'<img loading="lazy" src="'.esc_url($cover).'" alt="">':'<span class="cbpf-placeholder"></span>').'<strong>'.esc_html($p->post_title).'</strong></a></td><td>'.esc_html($status?$status->label:$p->post_status).($source?' <small>Framer: '.esc_html($source).'</small>':'').'</td><td>'.($home?'Sì · '.esc_html(cbsm_pf_meta($pid,'cb_slider_order')):'—').'</td><td>'.(cbsm_pf_meta($pid,'cb_show_menu')!=='0'?'Attivo':'Escluso').'</td><td><a class="button" href="'.esc_url(cbsm_pf_url(['project_id'=>$pid])).'">Modifica</a>'.($p->post_status!=='publish'&&current_user_can('publish_posts')&&current_user_can('edit_post',$pid)?' <button class="button button-primary" type="submit" name="publish_project" value="'.esc_attr($pid).'" onclick="return confirm(\'Pubblicare questo progetto?\')">Pubblica</button>':'').'</td></tr>';}
 echo '</tbody></table><p><button class="button button-primary" name="save_menu" value="1">Salva ordine menù</button> <button class="button" name="save_slider" value="1">Applica ordine allo slider</button></p><p class="description">Trascina le righe o usa le frecce. I progetti pubblicati con video o immagine entrano automaticamente nello slider, salvo disattivazione esplicita. Usa il pulsante Applica ordine allo slider per modificarne la sequenza. Per scegliere i progetti del menù modifica il campo Mostra nel menù di ogni progetto; il limite si regola in Navigazione.</p></form></div>';
}
function cbsm_pf_edit($id){
 $p=$id?get_post($id):null;if($id&&(!$p||$p->post_type!=='cb_project'||!current_user_can('edit_post',$id)))wp_die('Progetto non valido.');
 echo '<p><a href="'.esc_url(cbsm_pf_url()).'">← Tutti i progetti</a></p><form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="cbsm_pf_save"><input type="hidden" name="project_id" value="'.esc_attr($id).'">';wp_nonce_field('cbsm_pf_save');
 echo '<section class="cbpf-card"><h2>Informazioni</h2><div class="cbpf-grid"><div class="cbpf-field"><label for="post_title">Titolo</label><input required class="widefat" name="post_title" id="post_title" value="'.esc_attr($p?$p->post_title:'').'"></div><div class="cbpf-field"><label for="post_status">Stato</label><select name="post_status" id="post_status">';
 $status=$p?$p->post_status:'draft';$choices=['draft'=>'Bozza','publish'=>'Pubblicato','private'=>'Privato','pending'=>'In revisione'];if(!isset($choices[$status]))$choices[$status]=$status;
 foreach($choices as $k=>$label)echo '<option value="'.esc_attr($k).'" '.selected($status,$k,false).'>'.esc_html($label).'</option>';
 echo '</select></div><div class="cbpf-field"><label for="post_name">Slug</label><input class="widefat" id="post_name" name="post_name" value="'.esc_attr($p?$p->post_name:'').'"></div>';
 $terms=$id?wp_get_object_terms($id,'cb_portfolio_category',['fields'=>'names']):[];if(is_wp_error($terms))$terms=[];
 echo '<div class="cbpf-field"><label for="cb_categories">Categoria (tag)</label><input class="widefat" id="cb_categories" name="cb_categories" value="'.esc_attr(implode(', ',$terms)).'" placeholder="Categorie separate da virgola"></div></div></section>';
 foreach(cbsm_pf_fields() as $heading=>$fields){echo '<section class="cbpf-card"><h2>'.esc_html($heading).'</h2><div class="cbpf-grid">';foreach($fields as $key=>$f)cbsm_pf_field($id,$key,$f);echo '</div></section>';}
 echo '<section class="cbpf-card"><h2>Descrizione</h2>';wp_editor($p?$p->post_content:'','cbpf_description',['textarea_name'=>'post_content','textarea_rows'=>8,'media_buttons'=>true]);echo '<h2>Contenuto</h2>';wp_editor(cbsm_pf_meta($id,'cb_extra_content'),'cbpf_content',['textarea_name'=>'cb_extra_content','textarea_rows'=>8,'media_buttons'=>true]);echo '</section><div class="cbpf-save"><button class="button button-primary button-large">Salva progetto</button></div></form>';
 if($id){$link=$status==='publish'?get_permalink($id):get_preview_post_link($id);if($link){echo '<section class="cbpf-card"><h2>Anteprima pagina salvata</h2><p><button type="button" class="button cbpf-view" data-width="100%">Desktop</button> <button type="button" class="button cbpf-view" data-width="390px">Mobile</button> <a href="'.esc_url($link).'" target="_blank" rel="noopener">Apri anteprima ↗</a></p><iframe title="Anteprima progetto" id="cbpf-preview" loading="lazy" src="'.esc_url($link).'"></iframe></section>';}
 echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" onsubmit="return confirm(\'Spostare il progetto nel cestino?\')"><input type="hidden" name="action" value="cbsm_pf_trash"><input type="hidden" name="project_id" value="'.esc_attr($id).'">';wp_nonce_field('cbsm_pf_trash_'.$id);echo '<button class="button">Sposta nel cestino</button></form>';}
}

<?php
if(!defined('ABSPATH'))exit;
function cbsm_register_projects(){register_post_type('cb_project',['labels'=>['name'=>'Projects','singular_name'=>'Project','add_new_item'=>'Add New Project','edit_item'=>'Edit Project'],'public'=>true,'has_archive'=>true,'show_in_rest'=>true,'menu_icon'=>'dashicons-portfolio','menu_position'=>5,'rewrite'=>['slug'=>'works','with_front'=>false],'supports'=>['title','editor','thumbnail','excerpt','custom-fields','page-attributes','revisions']]);}

/* Split media lists on newlines or legacy URL separators, preserving encoded spaces inside URLs. */
function cbsm_media_urls($raw){
 return array_values(array_filter(array_map(static function($url){return esc_url_raw(trim($url),['http','https']);},preg_split('/\\r\\n|\\r|\\n|(?:%20|[ \\t]+)(?=https?:\\/\\/)/i',(string)$raw))));
}
/* Alternative texts are keyed by URL, so reordering images does not change their descriptions. */
function cbsm_image_alt_map($raw){
 $map=[];
 foreach(preg_split('/\\r\\n|\\r|\\n/',(string)$raw) as $line){
  $parts=explode('|',$line,2);if(count($parts)!==2)continue;
  $url=esc_url_raw(trim($parts[0]),['http','https']);$alt=sanitize_text_field(trim($parts[1]));
  if($url&&$alt!=='')$map[$url]=$alt;
 }
 return $map;
}
function cbsm_project_fields(){return ['cb_year'=>['Anno','number'],'cb_client'=>['Cliente','text'],'cb_category'=>['Categoria','text'],'cb_role'=>['Ruolo','text'],'cb_home_video'=>['Video homepage (URL)','url'],'cb_home_video_mobile'=>['Video homepage mobile (MP4 H.264, facoltativo)','url'],'cb_home_poster'=>['Poster homepage (URL, facoltativo)','url'],'cb_full_video'=>['Video completo (URL)','url'],'cb_slider_order'=>['Ordine slider','number']];}
function cbsm_project_in_slider($id){return !$id||get_post_meta($id,'cb_show_homepage',true)!=='0';}
function cbsm_project_box(){add_meta_box('cbsm_details','Dati progetto','cbsm_render_project','cb_project','normal','high');}
function cbsm_render_project($p){wp_nonce_field('cbsm_save_project','cbsm_nonce');foreach(cbsm_project_fields() as $key=>$f){printf('<p><label for="%1$s"><strong>%2$s</strong></label><br><input class="widefat" id="%1$s" name="%1$s" type="%3$s" value="%4$s"></p>',esc_attr($key),esc_html($f[0]),esc_attr($f[1]),esc_attr(get_post_meta($p->ID,$key,true)));}echo '<p><label><input type="checkbox" name="cb_show_homepage" value="1" '.checked(cbsm_project_in_slider($p->ID),true,false).'> Mostra nello slider</label></p>';}
function cbsm_save_project($id){if(!isset($_POST['cbsm_nonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['cbsm_nonce'])),'cbsm_save_project')||wp_is_post_autosave($id)||wp_is_post_revision($id)||!current_user_can('edit_post',$id))return;foreach(cbsm_project_fields() as $key=>$f){if(!isset($_POST[$key])||!is_scalar($_POST[$key]))continue;$v=wp_unslash($_POST[$key]);if($f[1]==='number'&&$v===''){delete_post_meta($id,$key);continue;}$v=$f[1]==='url'?esc_url_raw($v,['http','https']):($f[1]==='number'?absint($v):sanitize_text_field($v));update_post_meta($id,$key,$v);}update_post_meta($id,'cb_show_homepage',isset($_POST['cb_show_homepage'])?'1':'0');}
function cbsm_projects(){ $posts=get_posts(['post_type'=>'cb_project','post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);$out=[];foreach($posts as $p){$id=$p->ID;if(!cbsm_project_in_slider($id)||!empty($p->post_password))continue;$media=cbsm_project_hero_media($id);$video=$media['video'];if(!$video&&!$media['poster'])continue;$order=get_post_meta($id,'cb_slider_order',true);$out[]=['id'=>$id,'title'=>get_the_title($id),'year'=>get_post_meta($id,'cb_year',true),'video'=>$video,'mobile_video'=>$media['mobile_video'],'poster'=>$media['poster'],'url'=>get_permalink($id),'order'=>$order===''?PHP_INT_MAX:(int)$order];}usort($out,function($a,$b){return ($a['order']<=>$b['order'])?:($a['id']<=>$b['id']);});return $out;}

/* Explicit poster, then featured image, then bundled frames from the original homepage videos. */
function cbsm_project_poster($id,$video){
 $poster=esc_url_raw(get_post_meta($id,'cb_home_poster',true),['http','https']);if($poster)return $poster;
 $featured=get_the_post_thumbnail_url($id,'full');if($featured)return $featured;
 $file=rawurldecode(wp_basename((string)wp_parse_url($video,PHP_URL_PATH)));
 $frames=['BERLINO - NOISY and BW Footage Edit - Lumix S5IIX.mp4'=>'berlin.jpg','master off skalia youtube.mp4'=>'skalia.jpg'];
 if(isset($frames[$file]))return plugins_url('assets/posters/'.$frames[$file],CBSM_FILE);
 $cover=esc_url_raw(get_post_meta($id,'cb_cover_url',true),['http','https']);if($cover)return $cover;
 foreach(['cb_gallery_urls','cb_carousel_image_urls'] as $key){
  $raw=(string)get_post_meta($id,$key,true);
  foreach(preg_split('/\s+(?=https?:\/\/)/i',trim($raw)) as $image){$image=esc_url_raw(trim($image),['http','https']);if($image)return $image;}
 }
 return '';
}

/* Shared project header: the portfolio's configured video, or the cover/gallery image. */
function cbsm_project_hero_media($id){
 $url=static function($key)use($id){return esc_url_raw(get_post_meta($id,$key,true),['http','https']);};
 $home=$url('cb_home_video');$mobile=$url('cb_home_video_mobile');$full=$url('cb_full_video');
 $video=$home?:($full?:$mobile);
 $poster=$url('cb_home_poster')?:($url('cb_cover_url')?:cbsm_project_poster($id,$video));
 return ['video'=>$video,'mobile_video'=>$mobile,'poster'=>$poster];
}
/* Whitelist YouTube URL formats; never render arbitrary supplied iframe URLs. */
function cbsm_youtube_embed($link){
 if(!$link)return '';
 $parts=wp_parse_url($link);if(!is_array($parts))return '';
 $host=strtolower($parts['host']??'');$path=trim($parts['path']??'','/');$parts_path=explode('/',$path);$id='';
 if($host==='youtu.be')$id=$parts_path[0]??'';
 elseif(in_array($host,['youtube.com','www.youtube.com','m.youtube.com','youtube-nocookie.com','www.youtube-nocookie.com'],true)){
  if($path==='watch'){parse_str($parts['query']??'',$args);$id=is_string($args['v']??null)?$args['v']:'';}
  elseif(in_array($parts_path[0]??'',['embed','shorts','live'],true))$id=$parts_path[1]??'';
 }
 return preg_match('/^[A-Za-z0-9_-]{11}$/',$id)?'https://www.youtube-nocookie.com/embed/'.$id:'';
}

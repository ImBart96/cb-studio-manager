<?php
/**
 * Plugin Name: CB Studio Manager
 * Description: Controlli visivi e portfolio per il sito di Christian Bartolone. Migrazione opt-in dagli snippet WPCode.
 * Version: 1.4.16
 * Author: Christian Bartolone
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Update URI: https://github.com/cb-studio-manager/private-distribution
 */
if (!defined('ABSPATH')) exit;
define('CBSM_VERSION','1.4.16');
define('CBSM_FILE',__FILE__);
require_once __DIR__.'/settings.php';
require_once __DIR__.'/portfolio.php';
require_once __DIR__.'/portfolio-admin.php';
require_once __DIR__.'/updates.php';
require_once __DIR__.'/contact.php';
/* This inline script contains only portfolio configuration and ordinary navigation URLs.
 * Complianz must not mistake the YouTube social-link URL inside this JSON for an embed.
 * The actual player iframes and all third-party script rules remain under Complianz control. */
add_filter('cmplz_whitelisted_script_tags',function($tags){
 $tags[]='window.CBSM_CONFIG=';
 return $tags;
},9999);
function cbsm_enabled(){return (bool) cbsm_get()['enabled'];}
function cbsm_is_legal_page(){return is_page('cookie-policy')||is_page('privacy-policy')||is_privacy_policy();}
add_filter('body_class',function($classes){if(cbsm_enabled()){$classes[]='cbsm-enabled';if(!empty(cbsm_get()['responsive_auto']))$classes[]='cbsm-responsive';}return $classes;});
add_filter('get_site_icon_url',function($url,$size,$blog_id){if(is_multisite()&&$blog_id&&get_current_blog_id()!==(int)$blog_id)return $url;$id=absint(cbsm_get()['favicon_id']);if(!$id||!wp_attachment_is_image($id))return $url;$icon=wp_get_attachment_image_url($id,$size>=512?'full':[(int)$size,(int)$size]);return $icon?:$url;},10,3);
add_action('wp_head',function(){if(!cbsm_enabled())return;$s=cbsm_get();$dark=absint($s['favicon_dark_id']);if(!$dark||!wp_attachment_is_image($dark))return;$url=wp_get_attachment_image_url($dark,[32,32]);if($url)echo '<link rel="icon" href="'.esc_url($url).'" media="(prefers-color-scheme: dark)">'.PHP_EOL;},100);
add_action('init',function(){if(cbsm_enabled() && !post_type_exists('cb_project')) cbsm_register_projects();},30);
add_action('add_meta_boxes',function(){if(cbsm_enabled() && !function_exists('cb_project_fields')) cbsm_project_box();});
add_action('save_post_cb_project','cbsm_save_project');
register_deactivation_hook(__FILE__,function(){flush_rewrite_rules();});
add_action('update_option_cbsm_settings',function($old,$new){if(empty($old['enabled'])!==empty($new['enabled'])){if(!empty($new['enabled'])&&!post_type_exists('cb_project'))cbsm_register_projects();flush_rewrite_rules(false);}},10,2);
add_action('wp_enqueue_scripts',function(){
 if(!cbsm_enabled()) return;
 $s=cbsm_get();
 wp_enqueue_style('cbsm-front',plugins_url('assets/front.css',__FILE__),[],CBSM_VERSION);
 wp_add_inline_style('cbsm-front',cbsm_css_vars($s));
 wp_enqueue_script('cbsm-menu-fit',plugins_url('assets/menu-fit.js',__FILE__),[],CBSM_VERSION,true);
 // Link only to published legal documents, respecting subdirectory installations.
 $cookie_page=get_page_by_path('cookie-policy');
 $cookie_url=$cookie_page&&$cookie_page->post_status==='publish'?get_permalink($cookie_page):'';
 $privacy_url=get_privacy_policy_url();
 wp_add_inline_script('cbsm-menu-fit','window.CBSM_LEGAL='.wp_json_encode(['cookie'=>$cookie_url,'privacy'=>$privacy_url],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).';','before');
 wp_enqueue_script('cbsm-logo',plugins_url('assets/logo.js',__FILE__),[],CBSM_VERSION,true);
 wp_add_inline_script('cbsm-logo','window.CBSM_HOME_URL='.wp_json_encode(home_url('/'),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).';','before');
 $cursor=array_intersect_key($s,array_flip(['cursor_enabled','cursor_size','cursor_color','cursor_label','cursor_label_size','cursor_x','cursor_y','cursor_smooth']));
 $cursor['preview']=isset($_GET['cbsm_preview'])&&current_user_can('manage_options')&&wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['cbsm_preview'])),'cbsm_preview');
 wp_enqueue_script('cbsm-cursor',plugins_url('assets/cursor.js',__FILE__),[],CBSM_VERSION,true);
 wp_add_inline_script('cbsm-cursor','window.CBSM_CURSOR_CONFIG='.wp_json_encode($cursor,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).';','before');
 if(is_404()){
  wp_enqueue_style('cbsm-error',plugins_url('assets/error.css',__FILE__),['cbsm-front'],CBSM_VERSION);
  if($cursor['preview']){
   wp_enqueue_script('cbsm-error',plugins_url('assets/error.js',__FILE__),[],CBSM_VERSION,true);
  }
  return;
 }
 if(cbsm_is_legal_page()){
  wp_enqueue_style('cbsm-work',plugins_url('assets/work.css',__FILE__),['cbsm-front'],CBSM_VERSION);
  wp_enqueue_style('cbsm-works',plugins_url('assets/works.css',__FILE__),['cbsm-work'],CBSM_VERSION);
  wp_enqueue_style('cbsm-legal',plugins_url('assets/legal.css',__FILE__),['cbsm-works'],CBSM_VERSION);
  wp_enqueue_script('cbsm-work',plugins_url('assets/work.js',__FILE__),[],CBSM_VERSION,true);
  return;
 }
 if(is_post_type_archive('cb_project')){
  wp_enqueue_style('cbsm-work',plugins_url('assets/work.css',__FILE__),['cbsm-front'],CBSM_VERSION);
  wp_enqueue_style('cbsm-works',plugins_url('assets/works.css',__FILE__),['cbsm-work'],CBSM_VERSION);
  wp_enqueue_script('cbsm-work',plugins_url('assets/work.js',__FILE__),[],CBSM_VERSION,true);
  wp_enqueue_script('cbsm-works',plugins_url('assets/works.js',__FILE__),['cbsm-work'],CBSM_VERSION,true);
  if($cursor['preview'])wp_add_inline_script('cbsm-works','window.CBSM_WORKS_PREVIEW=true;','before');
  return;
 }
 if(is_page('contact')){
  wp_enqueue_style('cbsm-work',plugins_url('assets/work.css',__FILE__),['cbsm-front'],CBSM_VERSION);
  wp_enqueue_style('cbsm-contact',plugins_url('assets/contact.css',__FILE__),['cbsm-work'],CBSM_VERSION);
  wp_enqueue_script('cbsm-work',plugins_url('assets/work.js',__FILE__),[],CBSM_VERSION,true);
  wp_enqueue_script('cbsm-contact',plugins_url('assets/contact.js',__FILE__),['cbsm-work'],CBSM_VERSION,true);
  if(!$cursor['preview']&&!absint($s['contact_form_id'])&&!empty($s['contact_turnstile_enabled'])&&cbsm_turnstile_ready($s))wp_enqueue_script('cbsm-turnstile','https://challenges.cloudflare.com/turnstile/v0/api.js',[],null,['strategy'=>'defer','in_footer'=>true]);
  if($cursor['preview'])wp_add_inline_script('cbsm-contact','window.CBSM_CONTACT_PREVIEW=true;','before');
  return;
 }
 if(is_singular('cb_project')){
  wp_enqueue_style('cbsm-work',plugins_url('assets/work.css',__FILE__),['cbsm-front'],CBSM_VERSION);
  wp_enqueue_script('cbsm-work',plugins_url('assets/work.js',__FILE__),[],CBSM_VERSION,true);
  if(isset($_GET['cbsm_preview'])&&current_user_can('manage_options')&&wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['cbsm_preview'])),'cbsm_preview'))wp_add_inline_script('cbsm-work','window.CBSM_WORK_PREVIEW=true;','before');
  return;
 }
 if(!is_front_page()&&!is_home()) return;
 wp_enqueue_style('cbsm-work',plugins_url('assets/work.css',__FILE__),['cbsm-front'],CBSM_VERSION);
 wp_enqueue_script('cbsm-work',plugins_url('assets/work.js',__FILE__),[],CBSM_VERSION,true);
 wp_enqueue_script('cbsm-transition',plugins_url('assets/transition.js',__FILE__),['cbsm-work'],CBSM_VERSION,true);
 wp_enqueue_script('cbsm-front',plugins_url('assets/front.js',__FILE__),['cbsm-transition'],CBSM_VERSION,true);
 $projects=cbsm_home_projects();
 $preview=isset($_GET['cbsm_preview'])&&current_user_can('manage_options')&&wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['cbsm_preview'])),'cbsm_preview');
 $config=['version'=>CBSM_VERSION,'settings'=>$s,'projects'=>$projects,'menu_projects'=>cbsm_navigation_projects(false),'home'=>home_url('/'),'works'=>get_post_type_archive_link('cb_project')?:home_url('/works/'),'contact'=>home_url('/contact/'),'preview'=>(bool)$preview];
 unset($config['settings']['github_repo'],$config['settings']['github_auto_update'],$config['settings']['favicon_id'],$config['settings']['favicon_dark_id'],$config['settings']['contact_image_id'],$config['settings']['contact_video_url'],$config['settings']['contact_email'],$config['settings']['contact_phone'],$config['settings']['contact_vat'],$config['settings']['contact_intro'],$config['settings']['contact_heading']);
 unset($config['settings']['contact_form_id'],$config['settings']['contact_recipient'],$config['settings']['contact_turnstile_secret'],$config['settings']['contact_turnstile_sitekey'],$config['settings']['contact_turnstile_enabled']);
 wp_add_inline_script('cbsm-front','window.CBSM_CONFIG='.wp_json_encode($config,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).';','before');
});
add_filter('render_block_data',function($block){if(cbsm_enabled()&&($block['blockName']??'')==='core/site-logo'){$block['attrs']['isLink']=true;$block['attrs']['linkTarget']='';}return $block;});
add_action('template_redirect',function(){if((isset($_GET['cbsm_preview'])&&current_user_can('manage_options'))||(is_singular('cb_project')&&get_post_field('post_password',get_queried_object_id())!==''))nocache_headers();});

/* Start the first project directly from server-rendered markup, before slider JS. */
function cbsm_home_projects(){static $projects=null;if($projects===null)$projects=cbsm_projects();return $projects;}
add_filter('wp_resource_hints',function($urls,$relation){
 if($relation!=='preconnect'||!cbsm_enabled()||(!is_front_page()&&!is_home()))return $urls;
 $p=cbsm_home_projects();if(!$p)return $urls;
 $src=wp_is_mobile()&&!empty($p[0]['mobile_video'])?$p[0]['mobile_video']:$p[0]['video'];
 $u=wp_parse_url($src);if(!empty($u['host'])&&!empty($u['scheme'])){$origin=$u['scheme'].'://'.$u['host'].(isset($u['port'])?':'.$u['port']:'');if(!in_array($origin,$urls,true))$urls[]=$origin;}
 return $urls;
},10,2);
add_filter('render_block_core/video',function($html,$block){
 if(!cbsm_enabled()||(!is_front_page()&&!is_home())||!preg_match('/(?:^|\\s)cb-video(?:\\s|$)/',$block['attrs']['className']??''))return $html;
 $p=cbsm_home_projects();if(!$p)return $html;
 $tag=new WP_HTML_Tag_Processor($html);if(!$tag->next_tag('VIDEO'))return $html;
 $src=wp_is_mobile()&&!empty($p[0]['mobile_video'])?$p[0]['mobile_video']:$p[0]['video'];
 if(!$src){$tag->remove_attribute('src');$tag->remove_attribute('autoplay');$tag->remove_attribute('controls');$tag->set_attribute('poster',$p[0]['poster']);$tag->set_attribute('preload','none');return $tag->get_updated_html();}
 $tag->set_attribute('src',$src);
 foreach(['autoplay','muted','loop','playsinline','webkit-playsinline'] as $attr)$tag->set_attribute($attr,true);
 $tag->set_attribute('preload','auto');
 $tag->remove_attribute('data-wp-init');$tag->remove_attribute('data-wp-interactive');$tag->remove_attribute('controls');$tag->remove_attribute('loading');
 if($p[0]['poster'])$tag->set_attribute('poster',$p[0]['poster']);
 return $tag->get_updated_html();
},10,2);

/* Keep the static homepage links correct before the slideshow JavaScript starts. */
add_filter('render_block',function($html,$block){
 if(!cbsm_enabled()||(!is_front_page()&&!is_home()))return $html;
 $name=$block['blockName']??'';if(!in_array($name,['core/paragraph','core/image'],true))return $html;
 $classes=preg_split('/\\s+/',trim((string)($block['attrs']['className']??'')));
 $settings=cbsm_get();$href='';$label=null;
 if($name==='core/image'&&in_array('cb-logo',$classes,true))$href=home_url('/');
 elseif($name==='core/paragraph'&&in_array('cb-contact',$classes,true)){$href=$settings['contact_url']?:home_url('/contact/');$label=$settings['contact_label'];}
 elseif($name==='core/paragraph'&&in_array('cb-title',$classes,true)){
  $projects=cbsm_home_projects();if(!$projects)return $html;
  $href=$projects[0]['url'];$label=$projects[0]['title'];
 }elseif($name==='core/paragraph'&&in_array('cb-year',$classes,true)){
  $projects=cbsm_home_projects();if(!$projects)return $html;
  return preg_replace_callback('~(<p\\b[^>]*>)[^<]*(</p>)~i',static function($m)use($projects){return $m[1].esc_html($projects[0]['year']).$m[2];},$html,1)??$html;
 }else return $html;
 $tag=new WP_HTML_Tag_Processor($html);if(!$tag->next_tag('A'))return $html;
 $tag->set_attribute('href',$href);$html=$tag->get_updated_html();
 if($label!==null)$html=preg_replace_callback('~(<a\\b[^>]*>)[^<]*(</a>)~i',static function($m)use($label){return $m[1].esc_html($label).$m[2];},$html,1)??$html;
 return $html;
},10,2);

/* Published project links are independent of the homepage slideshow. */
function cbsm_menu_projects(){
 $posts=get_posts(['post_type'=>'cb_project','post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
 $out=[];foreach($posts as $p){if(!empty($p->post_password))continue;$order=get_post_meta($p->ID,'cb_menu_order',true);if($order==='')$order=get_post_meta($p->ID,'cb_slider_order',true);$media=cbsm_project_hero_media($p->ID);$out[]=['id'=>$p->ID,'title'=>get_the_title($p->ID),'url'=>get_permalink($p->ID),'video'=>$media['video'],'mobile_video'=>$media['mobile_video'],'poster'=>$media['poster'],'year'=>get_post_meta($p->ID,'cb_year',true),'order'=>$order===''?PHP_INT_MAX:(int)$order];}
 usort($out,function($a,$b){return ($a['order']<=>$b['order'])?:($a['id']<=>$b['id']);});return $out;
}

/* Menu visibility never changes slider membership or previous/next navigation. */
function cbsm_navigation_projects($limit=true,$projects=null){
 $projects=$projects===null?cbsm_menu_projects():$projects;
 $list=array_values(array_filter($projects,static function($p){return get_post_meta($p['id'],'cb_show_menu',true)!=='0';}));
 return $limit?array_slice($list,0,max(0,min(30,(int)cbsm_get()['menu_project_limit']))):$list;
}

/* The shared project template is scoped to the portfolio post type. */
add_filter('template_include',function($template){
 if(cbsm_enabled()&&is_404()&&!is_feed()&&!is_embed())return __DIR__.'/templates/404.php';
 if(cbsm_enabled()&&cbsm_is_legal_page()&&!is_feed()&&!is_embed()&&!post_password_required())return __DIR__.'/templates/legal.php';
 if(cbsm_enabled()&&is_post_type_archive('cb_project')&&!is_feed()&&!is_embed())return __DIR__.'/templates/archive-project.php';
 if(cbsm_enabled()&&is_page('contact')&&!is_feed()&&!is_embed()&&!post_password_required())return __DIR__.'/templates/contact.php';
 if(cbsm_enabled()&&is_singular('cb_project')&&!is_feed()&&!is_embed())return __DIR__.'/templates/single-project.php';
 return $template;
},99);
function cbsm_work_vars($s){
 $units=['hero'=>'vh','hero_mobile'=>'vh','radius'=>'px','width'=>'px','gutter'=>'%','gutter_mobile'=>'%','pad'=>'px','pad_mobile'=>'px','title'=>'px','body'=>'px','body_mobile'=>'px','gap'=>'px','gap_mobile'=>'px','card'=>'%','card_mobile'=>'%','card_radius'=>'px','footer_size'=>'px','footer_spacing'=>'px','nav_size'=>'px','post_height'=>'px','post_gap'=>'px','post_radius'=>'px','reel_gap'=>'px'];
 $css='';foreach($units as $k=>$unit)$css.='--work-'.str_replace('_','-',$k).':'.(float)$s['work_'.$k].$unit.';';
 $css.='--work-bg:'.(sanitize_hex_color($s['work_bg'])?:'#fff').';--work-text:'.(sanitize_hex_color($s['work_text'])?:'#111').';--work-dim:'.max(0,min(1,(float)$s['work_dim']/100)).';';
 foreach(['footer_weight','nav_weight'] as $k)$css.='--work-'.str_replace('_','-',$k).':'.(int)$s['work_'.$k].';';
 foreach(['footer_bg','footer_text','nav_bg','nav_text'] as $k)$css.='--work-'.str_replace('_','-',$k).':'.(sanitize_hex_color($s['work_'.$k])?:cbsm_defaults()['work_'.$k]).';';
 return $css;
}

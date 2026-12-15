<?php
/**
 * Plugin Name: CB Studio Manager
 * Description: Controlli visivi e portfolio per il sito di Christian Bartolone. Migrazione opt-in dagli snippet WPCode.
 * Version: 1.1.0
 * Author: Christian Bartolone
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Update URI: https://github.com/cb-studio-manager/private-distribution
 */
if (!defined('ABSPATH')) exit;
define('CBSM_VERSION','1.1.0');
define('CBSM_FILE',__FILE__);
require_once __DIR__.'/settings.php';
require_once __DIR__.'/portfolio.php';
require_once __DIR__.'/portfolio-admin.php';
require_once __DIR__.'/updates.php';
function cbsm_enabled(){return (bool) cbsm_get()['enabled'];}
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
 if(!is_front_page()&&!is_home()) return;
 wp_enqueue_script('cbsm-front',plugins_url('assets/front.js',__FILE__),[],CBSM_VERSION,true);
 $projects=cbsm_home_projects();
 $preview=isset($_GET['cbsm_preview'])&&current_user_can('manage_options')&&wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['cbsm_preview'])),'cbsm_preview');
 $config=['settings'=>$s,'projects'=>$projects,'menu_projects'=>cbsm_menu_projects(),'home'=>home_url('/'),'works'=>get_post_type_archive_link('cb_project')?:home_url('/works/'),'contact'=>home_url('/contact/'),'preview'=>(bool)$preview];
 unset($config['settings']['github_repo']);
 wp_add_inline_script('cbsm-front','window.CBSM_CONFIG='.wp_json_encode($config,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).';','before');
});
add_action('template_redirect',function(){if(isset($_GET['cbsm_preview'])&&current_user_can('manage_options'))nocache_headers();});

/* Start the first project directly from server-rendered markup, before slider JS. */
function cbsm_home_projects(){static $projects=null;if($projects===null)$projects=cbsm_projects();return $projects;}
add_filter('wp_resource_hints',function($urls,$relation){
 if($relation!=='preconnect'||!cbsm_enabled()||(!is_front_page()&&!is_home()))return $urls;
 $p=cbsm_home_projects();if(!$p)return $urls;
 $u=wp_parse_url($p[0]['video']);if(!empty($u['host'])&&!empty($u['scheme']))$urls[]=$u['scheme'].'://'.$u['host'].(isset($u['port'])?':'.$u['port']:'');
 return $urls;
},10,2);
add_filter('render_block_core/video',function($html,$block){
 if(!cbsm_enabled()||(!is_front_page()&&!is_home())||!preg_match('/(?:^|\\s)cb-video(?:\\s|$)/',$block['attrs']['className']??''))return $html;
 $p=cbsm_home_projects();if(!$p)return $html;
 $tag=new WP_HTML_Tag_Processor($html);if(!$tag->next_tag('VIDEO'))return $html;
 $src=wp_is_mobile()&&!empty($p[0]['mobile_video'])?$p[0]['mobile_video']:$p[0]['video'];
 $tag->set_attribute('src',$src);
 foreach(['autoplay','muted','loop','playsinline','webkit-playsinline'] as $attr)$tag->set_attribute($attr,true);
 $tag->set_attribute('preload','auto');
 $tag->remove_attribute('data-wp-init');$tag->remove_attribute('data-wp-interactive');
 if($p[0]['poster'])$tag->set_attribute('poster',$p[0]['poster']);
 return $tag->get_updated_html();
},10,2);

/* Published project links are independent of the homepage slideshow. */
function cbsm_menu_projects(){
 $posts=get_posts(['post_type'=>'cb_project','post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
 $out=[];foreach($posts as $p){$order=get_post_meta($p->ID,'cb_menu_order',true);if($order==='')$order=get_post_meta($p->ID,'cb_slider_order',true);$out[]=['id'=>$p->ID,'title'=>get_the_title($p->ID),'url'=>get_permalink($p->ID),'order'=>$order===''?PHP_INT_MAX:(int)$order];}
 usort($out,function($a,$b){return ($a['order']<=>$b['order'])?:($a['id']<=>$b['id']);});return $out;
}

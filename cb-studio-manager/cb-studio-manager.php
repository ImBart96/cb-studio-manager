<?php
/**
 * Plugin Name: CB Studio Manager
 * Description: Controlli visivi e portfolio per il sito di Christian Bartolone. Migrazione opt-in dagli snippet WPCode.
 * Version: 1.0.10
 * Author: Christian Bartolone
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Update URI: https://github.com/cb-studio-manager/private-distribution
 */
if (!defined('ABSPATH')) exit;
define('CBSM_VERSION','1.0.10');
define('CBSM_FILE',__FILE__);
require_once __DIR__.'/settings.php';
require_once __DIR__.'/portfolio.php';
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
 $projects=cbsm_projects();
 $preview=isset($_GET['cbsm_preview'])&&current_user_can('manage_options')&&wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['cbsm_preview'])),'cbsm_preview');
 $config=['settings'=>$s,'projects'=>$projects,'home'=>home_url('/'),'works'=>get_post_type_archive_link('cb_project')?:home_url('/works/'),'contact'=>home_url('/contact/'),'preview'=>(bool)$preview];
 unset($config['settings']['github_repo']);
 wp_add_inline_script('cbsm-front','window.CBSM_CONFIG='.wp_json_encode($config,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).';','before');
});
add_action('template_redirect',function(){if(isset($_GET['cbsm_preview'])&&current_user_can('manage_options'))nocache_headers();});

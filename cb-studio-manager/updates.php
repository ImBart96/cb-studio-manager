<?php
if(!defined('ABSPATH'))exit;
/* Use WordPress's updater; only the configured, trusted CB repository is auto-installed. */
function cbsm_update_repo(){ $repo=cbsm_get()['github_repo'];return preg_match('~^[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+$~',(string)$repo)?$repo:''; }
function cbsm_trusted_repo(){return strcasecmp(cbsm_update_repo(),'ImBart96/cb-studio-manager')===0;}
function cbsm_auto_on(){return cbsm_trusted_repo()&&!empty(cbsm_get()['github_auto_update'])&&!get_option('cbsm_auto_paused',false);}
function cbsm_release_offer($version=''){
 $repo=cbsm_update_repo();if(!$repo||!cbsm_trusted_repo())return new WP_Error('cbsm_repo','Repository CB Studio non autorizzato.');
 if($version!==''&&!preg_match('/^\d+\.\d+\.\d+$/',$version))return new WP_Error('cbsm_version','Versione non valida.');
 $key='cbsm_release_'.md5($repo.($version?'/v'.$version:''));
 $release=get_site_transient($key);
 if($release===false){
  $endpoint=$version?'tags/v'.$version:'latest';
  $res=wp_safe_remote_get('https://api.github.com/repos/'.$repo.'/releases/'.$endpoint,['timeout'=>8,'headers'=>['Accept'=>'application/vnd.github+json','User-Agent'=>'CB-Studio-Manager']]);
  if(is_wp_error($res)||wp_remote_retrieve_response_code($res)!==200)return new WP_Error('cbsm_github','GitHub non raggiungibile o release non disponibile.');
  $release=json_decode(wp_remote_retrieve_body($res),true);
  if(!is_array($release)||!empty($release['draft'])||!empty($release['prerelease']))return new WP_Error('cbsm_release','Release non valida.');
  set_site_transient($key,$release,15*MINUTE_IN_SECONDS);
 }
 $v=ltrim((string)($release['tag_name']??''),'vV');
 if(!preg_match('/^\d+\.\d+\.\d+$/',$v)||($version&&$v!==$version))return new WP_Error('cbsm_version','Versione non valida.');
 $manifest='';foreach(($release['assets']??[]) as $a){
  $expected_manifest='https://github.com/'.$repo.'/releases/download/v'.$v.'/cb-studio-manager.zip.sha256';
  if(($a['name']??'')==='cb-studio-manager.zip.sha256'&&strcasecmp($a['browser_download_url']??'',$expected_manifest)===0)$manifest=$expected_manifest;
 }
 foreach(($release['assets']??[]) as $a){
  $url=$a['browser_download_url']??'';$expected='https://github.com/'.$repo.'/releases/download/v'.$v.'/cb-studio-manager.zip';
  if(($a['name']??'')==='cb-studio-manager.zip'&&strcasecmp($url,$expected)===0)return ['slug'=>'cb-studio-manager','version'=>$v,'url'=>'https://github.com/'.$repo,'package'=>$url,'requires_php'=>'7.4','sha256'=>preg_match('/^sha256:([a-f0-9]{64})$/i',(string)($a['digest']??''),$digest)?strtolower($digest[1]):'','manifest'=>$manifest];
 }
 return new WP_Error('cbsm_asset','Pacchetto della release non disponibile.');
}
/* Check the exact release and its SHA-256 before handing a package to WordPress. */
add_filter('upgrader_pre_download',function($reply,$package,$upgrader,$extra){
 if(($extra['plugin']??'')!==plugin_basename(CBSM_FILE))return $reply;
 if(is_wp_error($reply))return $reply;
 if(!preg_match('~^https://github\.com/ImBart96/cb-studio-manager/releases/download/v(\d+\.\d+\.\d+)/cb-studio-manager\.zip$~i',$package,$match))return new WP_Error('cbsm_package','Pacchetto CB Studio non autorizzato.');
 $offer=cbsm_release_offer($match[1]);if(is_wp_error($offer))return $offer;
 $hash=$offer['sha256'];
 if(!$hash&&$offer['manifest']){
  $response=wp_safe_remote_get($offer['manifest'],['timeout'=>15,'limit_response_size'=>512]);
  if(!is_wp_error($response)&&wp_remote_retrieve_response_code($response)===200&&preg_match('/^([a-f0-9]{64})\s+\*?cb-studio-manager\.zip\s*$/i',trim(wp_remote_retrieve_body($response)),$m))$hash=strtolower($m[1]);
 }
 // Historical versions predate checksums; permit an explicit rollback to them.
 if(!$hash&&version_compare($match[1],'1.4.1','<'))return $reply;
 if(!$hash)return new WP_Error('cbsm_checksum','Checksum CB Studio non disponibile: installazione annullata.');
 $file=is_string($reply)&&is_file($reply)?$reply:download_url($offer['package'],300);
 if(is_wp_error($file))return $file;
 $actual=hash_file('sha256',$file);
 if(!$actual||!hash_equals($hash,$actual)){if($file!==$reply)@unlink($file);return new WP_Error('cbsm_checksum','Pacchetto CB Studio non integro: installazione annullata.');}
 return $file;
},20,4);
add_filter('update_plugins_github.com',function($update,$plugin_data,$plugin_file,$locales){
 if($plugin_file!==plugin_basename(CBSM_FILE))return $update;
 $offer=cbsm_release_offer();
 return !is_wp_error($offer)&&version_compare($offer['version'],CBSM_VERSION,'>')?$offer:false;
},10,4);
add_filter('auto_update_plugin',function($update,$item){
 if(($item->plugin??'')!==plugin_basename(CBSM_FILE))return $update;
 return cbsm_auto_on()&&($item->new_version??'')!==get_option('cbsm_auto_failed','');
},20,2);
add_filter('cron_schedules',function($schedules){$schedules['cbsm_quarter_hour']=['interval'=>15*MINUTE_IN_SECONDS,'display'=>'CB Studio: ogni 15 minuti'];return $schedules;});
add_action('init',function(){
 if(is_multisite()&&!is_main_site())return;
 if(cbsm_auto_on()){if(!wp_next_scheduled('cbsm_auto_check'))wp_schedule_event(time()+60,'cbsm_quarter_hour','cbsm_auto_check');}
 elseif(wp_next_scheduled('cbsm_auto_check'))wp_clear_scheduled_hook('cbsm_auto_check');
});
register_deactivation_hook(CBSM_FILE,function(){wp_clear_scheduled_hook('cbsm_auto_check');});
function cbsm_cache_after_update(){
 wp_clean_plugins_cache(true);
 if(!is_multisite()&&wp_using_ext_object_cache())wp_cache_flush();
 if(function_exists('rocket_clean_domain'))rocket_clean_domain();
 if(function_exists('w3tc_flush_all'))w3tc_flush_all();
 if(function_exists('wp_cache_clear_cache')&&!is_multisite())wp_cache_clear_cache();
 if(has_action('litespeed_purge_all'))do_action('litespeed_purge_all');
}
function cbsm_update_transient_offer($offer){
 $file=plugin_basename(CBSM_FILE);$item=(object)array_merge($offer,['plugin'=>$file,'new_version'=>$offer['version'],'id'=>'https://github.com/'.cbsm_update_repo()]);
 $current=get_site_transient('update_plugins');if(!is_object($current))$current=(object)['last_checked'=>0,'checked'=>[],'response'=>[],'no_update'=>[]];
 if(!isset($current->response)||!is_array($current->response))$current->response=[];
 $current->response[$file]=$item;
 if(isset($current->no_update[$file]))unset($current->no_update[$file]);
 set_site_transient('update_plugins',$current);
 return $item;
}
function cbsm_upgrade_load(){require_once ABSPATH.'wp-admin/includes/admin.php';require_once ABSPATH.'wp-admin/includes/class-wp-upgrader.php';require_once ABSPATH.'wp-admin/includes/class-wp-automatic-updater.php';}
add_action('cbsm_auto_check',function(){
 if(!cbsm_auto_on()||!is_main_site()||!is_main_network())return;
 $offer=cbsm_release_offer();update_option('cbsm_auto_checked',time(),false);
 if(is_wp_error($offer)){update_option('cbsm_auto_status',$offer->get_error_message(),false);return;}
 if(version_compare($offer['version'],CBSM_VERSION,'<=')){update_option('cbsm_auto_status','Plugin aggiornato.',false);return;}
 if($offer['version']===get_option('cbsm_auto_failed',''))return;
 cbsm_upgrade_load();$updater=new WP_Automatic_Updater();
 if($updater->is_disabled()){update_option('cbsm_auto_status','Aggiornamenti automatici bloccati dal server o da WordPress.',false);return;}
 if(!WP_Upgrader::create_lock('auto_updater'))return;
 try{
  // Use native background upgrade and its fatal-error rollback; don't update other plugins.
  $item=cbsm_update_transient_offer($offer);
  $result=$updater->update('plugin',$item);
  if($result===true){update_option('cbsm_previous_version',CBSM_VERSION,false);delete_option('cbsm_auto_failed');update_option('cbsm_auto_status','Installata la versione '.$offer['version'].'.',false);cbsm_cache_after_update();}
  elseif($result===false){update_option('cbsm_auto_status','Aggiornamento automatico non consentito dal server. Disponibile quello manuale.',false);}
  else{update_option('cbsm_auto_failed',$offer['version'],false);update_option('cbsm_auto_status',is_wp_error($result)?$result->get_error_message():'Aggiornamento non completato. Riprova manualmente.',false);}
 }finally{WP_Upgrader::release_lock('auto_updater');}
});
add_action('upgrader_process_complete',function($upgrader,$options){
 if(($options['type']??'')!=='plugin'||($options['action']??'')!=='update')return;
 $plugins=$options['plugins']??(isset($options['plugin'])?[$options['plugin']]:[]);
 if(!in_array(plugin_basename(CBSM_FILE),$plugins,true))return;
 update_option('cbsm_previous_version',CBSM_VERSION,false);cbsm_cache_after_update();
},20,2);
function cbsm_previous_release(){
 $v=(string)get_option('cbsm_previous_version','1.3.5');
 return preg_match('/^\d+\.\d+\.\d+$/',$v)&&version_compare($v,CBSM_VERSION,'<')?$v:'';
}
add_action('admin_post_cbsm_update_control',function(){
 if(!current_user_can('manage_options')||!current_user_can('update_plugins'))wp_die('Accesso non autorizzato.', '', ['response'=>403]);
 check_admin_referer('cbsm_update_control');
 $action=isset($_POST['cbsm_mode'])&&is_string($_POST['cbsm_mode'])?sanitize_key(wp_unslash($_POST['cbsm_mode'])):'';
 if($action==='resume'){delete_option('cbsm_auto_paused');delete_option('cbsm_auto_failed');update_option('cbsm_auto_status','Aggiornamenti automatici riattivati.',false);}
 elseif($action==='rollback'){
  $previous=cbsm_previous_release();
  if(!cbsm_trusted_repo()||!$previous)wp_die('Nessuna versione precedente disponibile.');
  $offer=cbsm_release_offer($previous);if(is_wp_error($offer))wp_die(esc_html($offer->get_error_message()));
  cbsm_upgrade_load();if(!WP_Upgrader::create_lock('auto_updater'))wp_die('Un aggiornamento è già in corso. Riprova.');
  try{
   update_option('cbsm_auto_paused',1,false);wp_clear_scheduled_hook('cbsm_auto_check');
   $auto=(array)get_site_option('auto_update_plugins',[]);update_site_option('auto_update_plugins',array_values(array_diff($auto,[plugin_basename(CBSM_FILE)])));
   cbsm_update_transient_offer($offer);
   $upgrader=new Plugin_Upgrader(new Automatic_Upgrader_Skin());
   $result=$upgrader->upgrade(plugin_basename(CBSM_FILE));
   if($result===true){cbsm_cache_after_update();update_option('cbsm_auto_status','Ripristinata la versione '.$previous.'. Aggiornamenti automatici sospesi.',false);}
   else{update_option('cbsm_auto_status',is_wp_error($result)?$result->get_error_message():'Ripristino non completato.',false);}
  }finally{WP_Upgrader::release_lock('auto_updater');}
 }
 wp_safe_redirect(admin_url('admin.php?page=cb-studio-manager'));exit;
});

<?php
if(!defined('ABSPATH'))exit;
/* Opt-in public GitHub releases. WordPress owns installation and scheduling. */
add_filter('update_plugins_github.com',function($update,$plugin_data,$plugin_file,$locales){
 if($plugin_file!==plugin_basename(CBSM_FILE))return $update;
 $repo=cbsm_get()['github_repo'];if(!$repo||!preg_match('~^[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+$~',$repo))return false;
 $key='cbsm_release_'.md5($repo);$release=get_site_transient($key);
 if($release===false){$res=wp_safe_remote_get('https://api.github.com/repos/'.$repo.'/releases/latest',['timeout'=>8,'headers'=>['Accept'=>'application/vnd.github+json','User-Agent'=>'CB-Studio-Manager']]);if(is_wp_error($res)||wp_remote_retrieve_response_code($res)!==200)return false;$release=json_decode(wp_remote_retrieve_body($res),true);if(!is_array($release))return false;set_site_transient($key,$release,HOUR_IN_SECONDS);}
 $version=ltrim((string)($release['tag_name']??''),'vV');if(!preg_match('/^\d+\.\d+\.\d+$/',$version)||version_compare($version,CBSM_VERSION,'<='))return false;
 foreach(($release['assets']??[]) as $a){$url=$a['browser_download_url']??'';$expected='https://github.com/'.$repo.'/releases/download/';if(($a['name']??'')==='cb-studio-manager.zip'&&strpos($url,$expected)===0){return ['slug'=>'cb-studio-manager','version'=>$version,'url'=>'https://github.com/'.$repo,'package'=>$url,'requires_php'=>'7.4'];}}return false;
},10,4);

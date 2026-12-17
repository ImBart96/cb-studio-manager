<?php
if(!defined('ABSPATH'))exit;
function cbsm_contact_page(){return get_page_by_path('contact',OBJECT,'page');}
function cbsm_contact_scopes(){return ['Commercial','Photography','Social media','Live streaming','Other'];}
function cbsm_contact_redirect($status){
 $page=cbsm_contact_page();$url=$page?get_permalink($page):home_url('/contact/');
 wp_safe_redirect(add_query_arg('cbsm_contact_result',$status,$url).'#contact-form');exit;
}
function cbsm_contact_recipient($s){return sanitize_email($s['contact_recipient']?:$s['contact_email']);}
function cbsm_turnstile_secret(){return (string)get_option('cbsm_turnstile_secret','');}
function cbsm_turnstile_ready($s){return preg_match('/^[A-Za-z0-9_-]{1,512}$/D',(string)$s['contact_turnstile_sitekey'])&&cbsm_turnstile_secret()!=='';}
function cbsm_turnstile_verify($s,$token){
 if(!cbsm_turnstile_ready($s)||$token===''||strlen($token)>2048)return false;
 $response=wp_remote_post('https://challenges.cloudflare.com/turnstile/v0/siteverify',['timeout'=>8,'redirection'=>0,'body'=>['secret'=>cbsm_turnstile_secret(),'response'=>$token]]);
 if(is_wp_error($response)||(int)wp_remote_retrieve_response_code($response)!==200)return false;
 $result=json_decode(wp_remote_retrieve_body($response),true);
 $normal=static function($host){return preg_replace('/^www\\./','',strtolower((string)$host));};
 return is_array($result)&&($result['success']??false)===true&&($result['action']??'')==='contact'&&is_string($result['hostname']??null)&&$normal($result['hostname'])===$normal(wp_parse_url(home_url('/'),PHP_URL_HOST));
}
function cbsm_contact_vars($s){
 $css='';foreach(['heading','intro','details','label','field'] as $k)$css.='--cbc-'.$k.'-size:'.(float)$s['contact_'.$k.'_size'].'px;';
 return $css;
}
function cbsm_contact_test(){
 if(!current_user_can('manage_options'))wp_die('Forbidden','',['response'=>403]);
 if($_SERVER['REQUEST_METHOD']!=='POST')wp_die('Invalid request','',['response'=>405]);
 check_admin_referer('cbsm_contact_test');
 $recipient=cbsm_contact_recipient(cbsm_get());
 $sent=is_email($recipient)&&wp_mail($recipient,'CB Studio – Test modulo contatti','Questo è un messaggio di prova inviato dal tuo sito WordPress.');
 wp_safe_redirect(add_query_arg(['page'=>'cb-studio-manager','cbsm_contact_test'=>$sent?'accepted':'error'],admin_url('admin.php')));exit;
}
add_action('admin_post_cbsm_contact_test','cbsm_contact_test');
function cbsm_contact_submit(){
 $page=cbsm_contact_page();if(!cbsm_enabled()||!$page||$page->post_status!=='publish'||!empty($page->post_password))wp_die('Contact form unavailable.', '', ['response'=>403]);
 if(absint(cbsm_get()['contact_form_id']))wp_die('Contact form unavailable.', '', ['response'=>403]);
 if($_SERVER['REQUEST_METHOD']!=='POST')wp_die('Invalid request.', '', ['response'=>405]);
 $raw=static function($key){return isset($_POST[$key])&&is_string($_POST[$key])?wp_unslash($_POST[$key]):'';};
 if(!wp_verify_nonce($raw('cbsm_contact_nonce'),'cbsm_contact_send'))cbsm_contact_redirect('expired');
 if($raw('website')!=='')cbsm_contact_redirect('sent');
 $name=sanitize_text_field($raw('name'));$email=sanitize_email($raw('email'));$scope=sanitize_text_field($raw('scope'));$message=sanitize_textarea_field($raw('message'));
 if(!$name||strlen($name)>200||!is_email($email)||strlen($email)>254||!in_array($scope,cbsm_contact_scopes(),true)||strlen($message)<2||strlen($message)>10000||$raw('consent')!=='1')cbsm_contact_redirect('invalid');
 $ip=isset($_SERVER['REMOTE_ADDR'])?sanitize_text_field($_SERVER['REMOTE_ADDR']):'unknown';
 $key='cbsm_contact_'.substr(hash_hmac('sha256',$ip,wp_salt('nonce')),0,32);$count=(int)get_transient($key);
 if($count>=5)cbsm_contact_redirect('limit');set_transient($key,$count+1,10*MINUTE_IN_SECONDS);
 $s=cbsm_get();if(!empty($s['contact_turnstile_enabled'])&&!cbsm_turnstile_verify($s,$raw('cf-turnstile-response')))cbsm_contact_redirect('turnstile');
 $recipient=cbsm_contact_recipient($s);if(!is_email($recipient))cbsm_contact_redirect('error');
 $body="Name: ".$name."\nEmail: ".$email."\nProject scope: ".$scope."\n\n".$message;
 $sent=wp_mail($recipient,'New website enquiry — '.$scope,$body,['Content-Type: text/plain; charset=UTF-8','Reply-To: '.$email]);
 cbsm_contact_redirect($sent?'sent':'error');
}
add_action('admin_post_cbsm_contact_send','cbsm_contact_submit');
add_action('admin_post_nopriv_cbsm_contact_send','cbsm_contact_submit');
add_action('template_redirect',function(){if(cbsm_enabled()&&is_page('contact'))nocache_headers();});

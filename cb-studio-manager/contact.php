<?php
if(!defined('ABSPATH'))exit;
function cbsm_contact_page(){return get_page_by_path('contact',OBJECT,'page');}
function cbsm_contact_scopes(){return ['Commercial','Photography','Social media','Live streaming','Other'];}
function cbsm_contact_redirect($status){
 $page=cbsm_contact_page();$url=$page?get_permalink($page):home_url('/contact/');
 wp_safe_redirect(add_query_arg('cbsm_contact_result',$status,$url).'#contact-form');exit;
}
function cbsm_contact_submit(){
 $page=cbsm_contact_page();if(!cbsm_enabled()||!$page||$page->post_status!=='publish'||!empty($page->post_password))wp_die('Contact form unavailable.', '', ['response'=>403]);
 if($_SERVER['REQUEST_METHOD']!=='POST')wp_die('Invalid request.', '', ['response'=>405]);
 $raw=static function($key){return isset($_POST[$key])&&is_string($_POST[$key])?wp_unslash($_POST[$key]):'';};
 if(!wp_verify_nonce($raw('cbsm_contact_nonce'),'cbsm_contact_send'))cbsm_contact_redirect('expired');
 if($raw('website')!=='')cbsm_contact_redirect('sent');
 $name=sanitize_text_field($raw('name'));$email=sanitize_email($raw('email'));$scope=sanitize_text_field($raw('scope'));$message=sanitize_textarea_field($raw('message'));
 if(!$name||strlen($name)>200||!is_email($email)||strlen($email)>254||!in_array($scope,cbsm_contact_scopes(),true)||strlen($message)<2||strlen($message)>10000||$raw('consent')!=='1')cbsm_contact_redirect('invalid');
 $ip=isset($_SERVER['REMOTE_ADDR'])?sanitize_text_field($_SERVER['REMOTE_ADDR']):'unknown';
 $key='cbsm_contact_'.substr(hash_hmac('sha256',$ip,wp_salt('nonce')),0,32);$count=(int)get_transient($key);
 if($count>=5)cbsm_contact_redirect('limit');set_transient($key,$count+1,10*MINUTE_IN_SECONDS);
 $recipient=sanitize_email(cbsm_get()['contact_email']);if(!is_email($recipient))cbsm_contact_redirect('error');
 $body="Name: ".$name."\nEmail: ".$email."\nProject scope: ".$scope."\n\n".$message;
 $sent=wp_mail($recipient,'New website enquiry — '.$scope,$body,['Content-Type: text/plain; charset=UTF-8','Reply-To: '.$email]);
 cbsm_contact_redirect($sent?'sent':'error');
}
add_action('admin_post_cbsm_contact_send','cbsm_contact_submit');
add_action('admin_post_nopriv_cbsm_contact_send','cbsm_contact_submit');
add_action('template_redirect',function(){if(cbsm_enabled()&&is_page('contact'))nocache_headers();});

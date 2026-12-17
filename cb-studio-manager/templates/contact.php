<?php
if(!defined('ABSPATH'))exit;
if(!have_posts())return;the_post();$id=get_the_ID();$s=cbsm_get();
$logo=$s['work_logo']?:'https://framerusercontent.com/images/lK6Lq7SjQCqrOKHWAwsCHXGFmJQ.png?scale-down-to=1024';
$menu_projects=cbsm_navigation_projects();$poster=wp_get_attachment_image_url(absint($s['contact_image_id']),'full');$video=esc_url($s['contact_video_url'],['http','https']);
$phone=preg_replace('/[^+0-9]/','',$s['contact_phone']);$email=sanitize_email($s['contact_email']);$privacy=get_privacy_policy_url();
$messages=['sent'=>'Thank you! Your enquiry has been submitted.','error'=>'We could not submit your message. Please email me directly.','expired'=>'The form expired. Please reload and try again.','invalid'=>'Please complete all fields correctly.','limit'=>'Too many attempts. Please try again later.','turnstile'=>'Security verification failed. Please try again.'];
$result=isset($_GET['cbsm_contact_result'])&&is_string($_GET['cbsm_contact_result'])?sanitize_key(wp_unslash($_GET['cbsm_contact_result'])):'';
$preview=get_post_status($id)!=='publish'||(isset($_GET['cbsm_preview'])&&is_string($_GET['cbsm_preview'])&&current_user_can('manage_options')&&wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['cbsm_preview'])),'cbsm_preview'));
$turnstile=!empty($s['contact_turnstile_enabled']);$ready=cbsm_turnstile_ready($s);
$external_id=absint($s['contact_form_id']);$external_html='';
if($external_id&&shortcode_exists('fluentform'))$external_html=do_shortcode('[fluentform id="'.$external_id.'"]');
?><!doctype html><html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class('cbsm-work cbsm-contact'); ?> style="<?php echo esc_attr(cbsm_work_vars($s).cbsm_contact_vars($s)); ?>"><?php wp_body_open(); ?>
<header class="cbw-header">
<a class="cbw-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Homepage"><img src="<?php echo esc_url($logo); ?>" alt="Christian Bartolone"></a>
<a class="cbc-contact-button" href="#contact-form"><?php echo esc_html($s['contact_label']); ?></a>
<?php if($s['menu_enabled']):?><button type="button" class="cb-menu-trigger cb-menu" aria-expanded="false" aria-controls="cbw-navigation" data-close="<?php echo esc_attr($s['close_label']); ?>"><span><?php echo esc_html($s['menu_label']); ?></span></button><?php endif;?>
</header>
<?php if($s['menu_enabled']):?><div class="cb-menu-backdrop"></div><nav class="cb-menu-panel cb-menu" id="cbw-navigation" aria-label="Main navigation" inert>
<div class="cb-menu-grid"><div class="cb-menu-pages"><div class="cb-menu-heading">PAGES</div>
<?php foreach(['HOME'=>home_url('/'),'WORKS'=>get_post_type_archive_link('cb_project'),'CONTACT ME'=>$s['contact_url']?:home_url('/contact/')] as $name=>$link):?><div class="cb-menu-link-row"><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($name); ?></a></div><?php endforeach;?>
</div><div class="cb-menu-right"><div class="cb-menu-projects"><div class="cb-menu-heading">PROJECTS</div>
<?php foreach($menu_projects as $p):?><div class="cb-menu-link-row"><a href="<?php echo esc_url($p['url']); ?>" <?php if($p['id']===$id)echo 'aria-current="page"'; ?>><?php echo esc_html($p['title']); ?></a></div><?php endforeach;?>
<div class="cb-menu-link-row cb-menu-all-works"><a href="<?php echo esc_url(get_post_type_archive_link('cb_project')?:home_url('/works/')); ?>">others ..</a></div>
</div><div class="cb-menu-socials"><?php $social=array_filter(['INSTAGRAM'=>$s['instagram'],'LINKEDIN'=>$s['linkedin'],'YOUTUBE'=>$s['youtube']]);if($social):?><div class="cb-menu-heading">SOCIALS</div><?php foreach($social as $name=>$link):?><div class="cb-menu-link-row"><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($name); ?></a></div><?php endforeach;endif;?></div></div></div></nav><?php endif;?>

<main class="cbw-main cbc-main">
<section class="cbw-hero cbc-hero" aria-label="Christian Bartolone">
<?php if($poster):?><img class="cbw-hero-poster" src="<?php echo esc_url($poster); ?>" alt="Christian Bartolone" fetchpriority="high"><?php endif;?>
<?php if($video):?><video class="cbw-hero-video" src="<?php echo esc_url($video); ?>" muted autoplay loop playsinline preload="auto" <?php if($poster)echo 'poster="'.esc_url($poster).'"'; ?> aria-hidden="true"></video><?php endif;?>
<div class="cbw-hero-shade"></div></section>
<article class="cbw-sheet cbc-sheet"><div class="cbw-inner cbc-grid">
<aside class="cbc-details"><h2>CONTACT</h2><dl>
<?php if($email):?><div><dt>EMAIL</dt><dd><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></dd></div><?php endif;?>
<?php if($phone):?><div><dt>PHONE</dt><dd><a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($s['contact_phone']); ?></a></dd></div><?php endif;?>
<?php if($s['contact_vat']):?><div><dt>P.IVA</dt><dd><?php echo esc_html($s['contact_vat']); ?></dd></div><?php endif;?>
<?php $social=array_filter(['Instagram'=>$s['instagram'],'YouTube'=>$s['youtube'],'LinkedIn'=>$s['linkedin']]);if($social):?><div><dt>SOCIALS</dt><dd><?php foreach($social as $name=>$url):?><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($name); ?></a><?php endforeach;?></dd></div><?php endif;?>
</dl></aside>
<div class="cbc-formarea" id="contact-form"><p class="cbc-intro"><?php echo esc_html($s['contact_intro']); ?></p><h1><?php echo esc_html($s['contact_heading']); ?></h1>
<?php if($external_id):?>
<?php if($external_html!==''):?><div class="cbc-external-form" <?php if($preview)echo 'inert';?>><?php echo $external_html; // Trusted output of the registered Fluent Forms shortcode. ?></div><?php if($preview):?><p class="cbc-preview-note">Form inactive in preview.</p><?php endif;?>
<?php else:?><p class="cbc-result" role="status">The contact form is temporarily unavailable. Please email me directly.</p><?php endif;?>
<?php else:?>
<?php if(isset($messages[$result])):?><p class="cbc-result" role="status"><?php echo esc_html($messages[$result]); ?></p><?php endif;?>
<form class="cbc-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
<input type="hidden" name="action" value="cbsm_contact_send"><?php wp_nonce_field('cbsm_contact_send','cbsm_contact_nonce',false); ?>
<div class="cbc-honeypot" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
<label>NAME<input name="name" type="text" placeholder="Your name" autocomplete="name" required maxlength="200"></label>
<label>EMAIL<input name="email" type="email" placeholder="you@studio.com" autocomplete="email" required maxlength="254"></label>
<label>PROJECT SCOPE<select name="scope"><?php foreach(cbsm_contact_scopes() as $scope):?><option value="<?php echo esc_attr($scope); ?>"><?php echo esc_html($scope); ?></option><?php endforeach;?></select></label>
<label>MESSAGE<textarea name="message" rows="5" required maxlength="5000" placeholder="Tell me about your project, timeline and approximate budget."></textarea></label>
<label class="cbc-consent"><input name="consent" type="checkbox" value="1" required><span>I agree to being contacted about my enquiry.<?php if($privacy):?> <a href="<?php echo esc_url($privacy); ?>">Privacy policy</a>.<?php endif;?></span></label>
<?php if($turnstile&&!$preview):if($ready):?><div class="cf-turnstile" data-sitekey="<?php echo esc_attr($s['contact_turnstile_sitekey']); ?>" data-action="contact" data-theme="auto" data-size="flexible" data-appearance="interaction-only"></div><?php else:?><p class="cbc-result" role="status">The contact form is temporarily unavailable. Please email me directly.</p><?php endif;endif;?>
<button type="submit" <?php disabled($preview||($turnstile&&!$ready)); ?>>SEND</button>
<?php if($preview):?><p class="cbc-preview-note">Form inactive in preview.</p><?php endif;?>
</form><?php endif;?></div></div></article></main>
<footer class="cbw-footer"><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html($s['domain_label']); ?></a><span><?php echo esc_html($s['copyright']); ?></span></footer>
<?php wp_footer(); ?></body></html>
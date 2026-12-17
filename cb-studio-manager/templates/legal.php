<?php
if(!defined('ABSPATH'))exit;
if(!have_posts())return;the_post();
$s=cbsm_get();
$logo=$s['work_logo']?:'https://framerusercontent.com/images/lK6Lq7SjQCqrOKHWAwsCHXGFmJQ.png?scale-down-to=1024';
$menu_projects=cbsm_navigation_projects();
$is_cookie=is_page('cookie-policy');
$cookie_page=get_page_by_path('cookie-policy');
$cookie_url=$cookie_page&&$cookie_page->post_status==='publish'?get_permalink($cookie_page):'';
$privacy_url=get_privacy_policy_url();
?><!doctype html><html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class('cbsm-work cbsm-works cbsm-legal-page'); ?> style="<?php echo esc_attr(cbsm_work_vars($s)); ?>"><?php wp_body_open(); ?>
<a class="cbl-skip" href="#legal-content">Vai al contenuto</a>
<header class="cbw-header">
<a class="cbw-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Homepage"><img src="<?php echo esc_url($logo); ?>" alt="Christian Bartolone"></a>
<a class="cb-works-contact" href="<?php echo esc_url($s['contact_url']?:home_url('/contact/')); ?>"><?php echo esc_html($s['contact_label']); ?></a>
<?php if($s['menu_enabled']):?><button type="button" class="cb-menu-trigger cb-menu" aria-expanded="false" aria-controls="cbw-navigation" data-close="<?php echo esc_attr($s['close_label']); ?>"><span><?php echo esc_html($s['menu_label']); ?></span></button><?php endif;?>
</header>
<?php if($s['menu_enabled']):?><div class="cb-menu-backdrop"></div><nav class="cb-menu-panel cb-menu" id="cbw-navigation" aria-label="Main navigation" inert>
<div class="cb-menu-grid"><div class="cb-menu-pages"><div class="cb-menu-heading">PAGES</div>
<?php foreach(['HOME'=>home_url('/'),'WORKS'=>get_post_type_archive_link('cb_project'),'CONTACT ME'=>$s['contact_url']?:home_url('/contact/')] as $name=>$link):?><div class="cb-menu-link-row"><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($name); ?></a></div><?php endforeach;?>
</div><div class="cb-menu-right"><div class="cb-menu-projects"><div class="cb-menu-heading">PROJECTS</div>
<?php foreach($menu_projects as $p):?><div class="cb-menu-link-row"><a href="<?php echo esc_url($p['url']); ?>" ><?php echo esc_html($p['title']); ?></a></div><?php endforeach;?>
<div class="cb-menu-link-row cb-menu-all-works"><a href="<?php echo esc_url(get_post_type_archive_link('cb_project')?:home_url('/works/')); ?>">others ..</a></div>
</div><div class="cb-menu-socials"><?php $social=array_filter(['INSTAGRAM'=>$s['instagram'],'LINKEDIN'=>$s['linkedin'],'YOUTUBE'=>$s['youtube']]);if($social):?><div class="cb-menu-heading">SOCIALS</div><?php foreach($social as $name=>$link):?><div class="cb-menu-link-row"><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($name); ?></a></div><?php endforeach;endif;?></div></div></div></nav><?php endif;?>


<main class="cb-works-main cbl-main" id="legal-content">
 <div class="cb-works-intro cbl-intro"><p>PRIVACY &amp; COOKIE</p><h1><?php the_title(); ?></h1></div>
 <div class="cb-works-layout">
  <aside class="cbl-links" aria-label="Documenti e preferenze privacy">
   <?php if($cookie_url):?><a href="<?php echo esc_url($cookie_url); ?>" <?php if($is_cookie)echo 'aria-current="page"';?>>Cookie Policy</a><?php endif;?>
   <?php if($privacy_url):?><a href="<?php echo esc_url($privacy_url); ?>" <?php if(!$is_cookie)echo 'aria-current="page"';?>>Privacy Policy</a><?php endif;?>
   <?php if($cookie_url):?><a class="cbl-preferences" href="<?php echo esc_url(($is_cookie?'':$cookie_url).'#cmplz-manage-consent-container'); ?>">Gestisci preferenze</a><?php endif;?>
  </aside>
  <article class="cbl-document"><?php the_content(); ?></article>
 </div>
</main>
<footer class="cbw-footer"><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html($s['domain_label']); ?></a><span><?php echo esc_html($s['copyright']); ?></span></footer>
<?php wp_footer(); ?></body></html>

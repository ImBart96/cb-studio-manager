<?php
if(!defined('ABSPATH'))exit;
$s=cbsm_get();
$fallback=plugins_url('assets/posters/berlin.jpg',CBSM_FILE);
$poster=wp_get_attachment_image_url(absint($s['error_image_id']),'full')?:$fallback;
$logo=$s['work_logo']?:'https://framerusercontent.com/images/lK6Lq7SjQCqrOKHWAwsCHXGFmJQ.png?scale-down-to=1024';
$vars='--error-dim:'.max(0,min(.85,(float)$s['error_dim']/100)).';--error-code-size:'.max(90,min(320,(float)$s['error_code_size'])).'px;--error-message-size:'.max(14,min(44,(float)$s['error_message_size'])).'px;';
status_header(404);nocache_headers();
?><!doctype html><html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class('cbsm-error'); ?> style="<?php echo esc_attr($vars); ?>"><?php wp_body_open(); ?>
<div class="cb-error-page">
 <div class="cb-error-bg" aria-hidden="true"><img src="<?php echo esc_url($poster); ?>" data-default-src="<?php echo esc_url($fallback); ?>" alt="" fetchpriority="high"><div class="cb-error-shade"></div></div>
 <header class="cb-error-header"><a class="cb-error-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Homepage"><img src="<?php echo esc_url($logo); ?>" alt="Christian Bartolone"></a><a class="cb-error-back" href="<?php echo esc_url(home_url('/')); ?>"><span>BACK TO HOME</span></a></header>
 <main class="cb-error-content"><h1>404 <span>PAGE NOT FOUND</span></h1></main>
 <footer class="cb-error-footer"><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html($s['domain_label']); ?></a><span><?php echo esc_html($s['copyright']); ?></span></footer>
</div>
<?php wp_footer(); ?></body></html>

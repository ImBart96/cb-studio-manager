<?php
if (!defined('ABSPATH')) exit;
if (!have_posts()) return;
the_post();
$id=get_the_ID();$s=cbsm_get();
if(post_password_required($id)){
 ?><!doctype html><html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head><body <?php body_class('cbsm-work'); ?>><?php wp_body_open(); ?><main class="cbw-inner" style="padding-block:3rem"><a href="<?php echo esc_url(home_url('/')); ?>">← BACK</a><h1><?php the_title(); ?></h1><?php echo get_the_password_form($id); ?></main><?php wp_footer(); ?></body></html><?php
 return;
}
$meta=function($key)use($id){return (string)get_post_meta($id,$key,true);};
$url=function($key)use($meta){return esc_url($meta($key),['http','https']);};
$list=function($key)use($meta){return cbsm_media_urls($meta($key));};
$alt_map=cbsm_image_alt_map($meta('cb_image_alt'));
$image_alt=static function($image,$index)use($alt_map){return $alt_map[$image]??(get_the_title().' – immagine '.($index+1));};
$gallery=$list('cb_gallery_urls');$images=$list('cb_carousel_image_urls');$videos=$list('cb_carousel_video_urls');
$media=cbsm_project_hero_media($id);$video=$media['video'];$mobile=$media['mobile_video'];$full=$url('cb_full_video')?:$url('cb_home_video');
$poster=$media['poster']?:($gallery[0]??($images[0]??''));$youtube=cbsm_youtube_embed($url('cb_youtube'));
$logo=$s['work_logo']?:'https://framerusercontent.com/images/lK6Lq7SjQCqrOKHWAwsCHXGFmJQ.png?scale-down-to=1024';
$accent=sanitize_hex_color($meta('cb_accent'))?:$s['accent'];
$details=['Client'=>$meta('cb_client'),'Director'=>$meta('cb_director'),'Artist'=>$meta('cb_artist'),'Year'=>$meta('cb_date_label')?:$meta('cb_year'),'Category'=>$meta('cb_category'),'Role'=>$meta('cb_role')];
$terms=get_the_terms($id,'cb_portfolio_category');if(!$details['Category']&&is_array($terms))$details['Category']=implode(', ',wp_list_pluck($terms,'name'));
$projects=cbsm_menu_projects();$menu_projects=cbsm_navigation_projects(true,$projects);$prev=$next=null;$index=array_search($id,array_column($projects,'id'),true);
if($index!==false){$prev=$projects[$index-1]??null;$next=$projects[$index+1]??null;}
$extra=$meta('cb_extra_content');$has_extra=trim(wp_strip_all_tags($extra))!==''||preg_match('/<(img|video|iframe|audio|figure)\b/i',$extra);
$vars='--work-accent:'.$accent.';'.cbsm_work_vars($s);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class('cbsm-work'); ?> style="<?php echo esc_attr($vars); ?>">
<?php wp_body_open(); ?>
<header class="cbw-header">
<a class="cbw-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Homepage"><img src="<?php echo esc_url($logo); ?>" alt="Christian Bartolone"></a>
<?php if($s['menu_enabled']):?><button type="button" class="cb-menu-trigger cb-menu" aria-expanded="false" aria-controls="cbw-navigation" data-close="<?php echo esc_attr($s['close_label']); ?>"><span><?php echo esc_html($s['menu_label']); ?></span></button><?php endif;?>
</header>
<?php if($s['menu_enabled']):?><div class="cb-menu-backdrop"></div><nav class="cb-menu-panel cb-menu" id="cbw-navigation" aria-label="Main navigation" inert>
<div class="cb-menu-grid"><div class="cb-menu-pages"><div class="cb-menu-heading">PAGES</div>
<?php foreach(['HOME'=>home_url('/'),'WORKS'=>get_post_type_archive_link('cb_project'),'CONTACT ME'=>$s['contact_url']?:home_url('/contact/')] as $name=>$link):?><div class="cb-menu-link-row"><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($name); ?></a></div><?php endforeach;?>
</div><div class="cb-menu-right"><div class="cb-menu-projects"><div class="cb-menu-heading">PROJECTS</div>
<?php foreach($menu_projects as $p):?><div class="cb-menu-link-row"><a href="<?php echo esc_url($p['url']); ?>" <?php if($p['id']===$id)echo 'aria-current="page"'; ?>><?php echo esc_html($p['title']); ?></a></div><?php endforeach;?>
<div class="cb-menu-link-row cb-menu-all-works"><a href="<?php echo esc_url(get_post_type_archive_link('cb_project')?:home_url('/works/')); ?>">others ..</a></div>
</div><div class="cb-menu-socials"><?php $social=array_filter(['INSTAGRAM'=>$s['instagram'],'LINKEDIN'=>$s['linkedin'],'YOUTUBE'=>$s['youtube']]);if($social):?><div class="cb-menu-heading">SOCIALS</div><?php foreach($social as $name=>$link):?><div class="cb-menu-link-row"><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($name); ?></a></div><?php endforeach;endif;?></div></div></div></nav><?php endif;?>
<main class="cbw-main">
<section class="cbw-hero" aria-label="<?php echo esc_attr(get_the_title()); ?>">
<?php if($poster):?><img class="cbw-hero-poster" src="<?php echo esc_url($poster); ?>" alt="" fetchpriority="high"><?php endif;?>
<?php if($video):?><video class="cbw-hero-video" src="<?php echo esc_url(wp_is_mobile()&&$mobile?$mobile:$video);?>" autoplay muted loop playsinline webkit-playsinline preload="auto" <?php if($poster)echo 'poster="'.esc_url($poster).'"'; ?> aria-hidden="true"></video><?php endif;?>
<div class="cbw-hero-shade"></div>
</section>
<a class="cbw-back" href="<?php echo esc_url(home_url('/')); ?>"><span>BACK</span></a>
<article class="cbw-sheet">
<div class="cbw-inner">
<h1><?php the_title(); ?></h1>
<?php if(array_filter($details)):?><dl class="cbw-details"><?php foreach($details as $name=>$value):if(trim($value)==='')continue;?><div><dt><?php echo esc_html($name); ?></dt><dd><?php echo esc_html($value); ?></dd></div><?php endforeach;?></dl><?php endif;?>
<?php if(trim(get_the_content())!==''):?><div class="cbw-description"><?php the_content(); ?></div><?php endif;?>
<?php if($has_extra):?><div class="cbw-content"><?php echo wp_kses_post(wpautop($extra)); ?></div><?php endif;?>
<?php if($meta('cb_video_enabled')==='1'&&$full):?><div class="cbw-full"><video controls playsinline preload="none" src="<?php echo esc_url($full); ?>" <?php if($poster)echo 'poster="'.esc_url($poster).'"'; ?>></video></div><?php endif;?>
<?php if($gallery):?><div class="cbw-gallery"><?php foreach($gallery as $i=>$image):?><img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($image_alt($image,$i)); ?>" loading="lazy" decoding="async"><?php endforeach;?></div><?php endif;?>
<?php if($youtube):?><div class="cbw-youtube-player"><iframe src="<?php echo esc_url($youtube);?>" title="<?php echo esc_attr('Video YouTube – '.get_the_title());?>" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; web-share; fullscreen" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div><?php endif;?>
</div>
<?php if($images):?><section class="cbw-carousel cbw-carousel-posts" aria-label="Carosello post"><div class="cbw-track" tabindex="0" aria-label="Scorri le immagini del progetto">
<?php foreach($images as $i=>$image):?><div class="cbw-card cbw-post-card"><img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($image_alt($image,$i)); ?>" loading="lazy" decoding="async"></div><?php endforeach;?>
</div><button class="cbw-arrow cbw-prev" type="button" aria-label="Post precedente">←</button><button class="cbw-arrow cbw-next" type="button" aria-label="Post successivo">→</button></section><?php endif;?>
<?php if($videos):?><section class="cbw-carousel cbw-carousel-reels" aria-label="Carosello reel"><div class="cbw-track" tabindex="0" aria-label="Scorri i reel del progetto">
<?php foreach($videos as $v):?><div class="cbw-card"><video muted loop playsinline webkit-playsinline preload="none" data-src="<?php echo esc_url($v); ?>" tabindex="0" role="button" aria-label="Attiva audio clip" aria-pressed="false"></video><button class="cbw-play" type="button" hidden aria-label="Riproduci clip">▶</button></div><?php endforeach;?>
</div><button class="cbw-arrow cbw-prev" type="button" aria-label="Clip precedente">←</button><button class="cbw-arrow cbw-next" type="button" aria-label="Clip successiva">→</button></section><?php endif;?>
</article>
<?php if($prev||$next):?><nav class="cbw-adjacent" aria-label="Altri progetti"><?php foreach([[$prev,'← Progetto precedente'],[$next,'Progetto successivo →']] as [$p,$label]):?><div><?php if($p):?><a href="<?php echo esc_url($p['url']); ?>"><?php if($p['video']||$p['poster']):?><span class="cbw-nav-media" aria-hidden="true"><?php if($p['poster']):?><img alt="" data-src="<?php echo esc_url($p['poster']); ?>"><?php endif;?><?php if($p['video']):?><video muted loop playsinline preload="none" data-src="<?php echo esc_url($p['video']); ?>"></video><?php endif;?></span><?php endif;?><small><?php echo esc_html($label); ?></small><strong><?php echo esc_html($p['title']); ?></strong></a><?php endif;?></div><?php endforeach;?></nav><?php endif;?>
</main>
<footer class="cbw-footer"><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html($s['domain_label']); ?></a><span><?php echo esc_html($s['copyright']); ?></span></footer>
<?php wp_footer(); ?>
</body></html>
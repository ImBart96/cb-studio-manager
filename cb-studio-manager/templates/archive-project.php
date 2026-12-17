<?php
if(!defined('ABSPATH'))exit;
$s=cbsm_get();$works_vars='';
foreach(cbsm_schema()['works'][1] as $k=>$f){$value=max($f[3],min($f[4],(float)$s[$k]));$works_vars.='--'.str_replace('_','-',$k).':'.$value.'px;';}
$logo=$s['work_logo']?:'https://framerusercontent.com/images/lK6Lq7SjQCqrOKHWAwsCHXGFmJQ.png?scale-down-to=1024';
$projects=cbsm_menu_projects();$menu_projects=cbsm_navigation_projects(true,$projects);
$filters=['experimental-video'=>'Experimental Video','music-video'=>'Music Video','streaming'=>'Streaming','documentary'=>'Documentary','social-content'=>'Social Content','photography'=>'Photography','live-video'=>'Live Video','social-media-management'=>'Social Media Management'];
$category_key=static function($name){$key=sanitize_title($name);return in_array($key,['videoclip','video-clip','music-video'],true)?'music-video':$key;};
foreach($projects as &$project){
 $id=$project['id'];$label=trim((string)get_post_meta($id,'cb_category',true));
 $terms=get_the_terms($id,'cb_portfolio_category');$names=is_array($terms)?wp_list_pluck($terms,'name'):[];
 if($label!=='')$names[]=$label;else $label=implode(', ',$names);
 $keys=[];foreach($names as $name){$key=$category_key($name);if(!$key)continue;$keys[]=$key;if(!isset($filters[$key]))$filters[$key]=$name;}
 $project['category']=$label;$project['filters']=array_unique($keys);
}
unset($project);
?><!doctype html><html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class('cbsm-work cbsm-works'); ?> style="<?php echo esc_attr(cbsm_work_vars($s).$works_vars); ?>"><?php wp_body_open(); ?>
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

<main class="cb-works-main">
 <div class="cb-works-intro"><p>WORKS</p><h1>Selected work across video and photography.</h1></div>
 <div class="cb-works-layout">
  <aside class="cb-works-filters" aria-label="Filter projects">
   <button type="button" class="cb-works-filter is-active" data-filter="all" aria-pressed="true" aria-controls="cb-works-grid">All</button>
   <?php foreach($filters as $key=>$name):?><button type="button" class="cb-works-filter" data-filter="<?php echo esc_attr($key); ?>" aria-pressed="false" aria-controls="cb-works-grid"><?php echo esc_html($name); ?></button><?php endforeach;?>
  </aside>
  <div class="cb-works-results">
   <div id="cb-works-grid" class="cb-works-grid">
   <?php foreach($projects as $i=>$p):
    $poster=$p['poster'];$video=$p['video'];$mobile=$p['mobile_video'];
   ?>
    <a class="cb-works-card" href="<?php echo esc_url($p['url']); ?>" data-categories="<?php echo esc_attr(implode(' ',$p['filters'])); ?>">
     <div class="cb-works-media<?php echo $poster?' has-poster':''; ?>">
      <?php if($poster):?><img src="<?php echo esc_url($poster); ?>" alt="" loading="<?php echo $i<2?'eager':'lazy'; ?>" decoding="async" width="640" height="360"><?php endif;?>
      <?php if($video):?><video muted playsinline loop preload="none" data-src="<?php echo esc_url($video); ?>" <?php if($mobile):?>data-mobile-src="<?php echo esc_url($mobile); ?>"<?php endif;?> aria-hidden="true" tabindex="-1"></video><?php endif;?>
      <?php if(!$poster):?><span class="cb-works-placeholder" aria-hidden="true"><?php echo esc_html($p['title']); ?></span><?php endif;?>
     </div>
     <div class="cb-works-caption"><h2><?php echo esc_html($p['title']); ?></h2><?php if($p['category']):?><span><?php echo esc_html($p['category']); ?></span><?php endif;?></div>
    </a>
   <?php endforeach;?>
   </div>
   <p class="cb-works-empty" role="status" <?php if($projects)echo 'hidden';?>>No projects in this category.</p>
  </div>
 </div>
</main>
<footer class="cbw-footer"><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html($s['domain_label']); ?></a><span><?php echo esc_html($s['copyright']); ?></span></footer>
<?php wp_footer(); ?></body></html>

<?php if (!defined('ABSPATH')) { exit; } ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="topbar"><div class="container"><span><?php esc_html_e('24/7 Fuel, LPG Cylinder & Convenience Store Services', 'gas-station-pro'); ?></span><span><?php esc_html_e('Call: +1 234 567 890 | Same-day delivery available', 'gas-station-pro'); ?></span></div></div>
<header class="site-header">
  <div class="container nav">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
      <span class="brand-mark">⛽</span>
      <span><?php bloginfo('name'); ?></span>
    </a>
    <nav class="menu" aria-label="<?php esc_attr_e('Primary Menu', 'gas-station-pro'); ?>">
      <?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'fallback_cb'=>'gsp_fallback_menu','items_wrap'=>'%3$s')); ?>
    </nav>
    <a class="btn dark" href="<?php echo esc_url(home_url('/shop')); ?>"><?php esc_html_e('Order Now', 'gas-station-pro'); ?></a>
  </div>
</header>
<?php
function gsp_fallback_menu(){
    echo '<a href="'.esc_url(home_url('/')).'">Home</a><a href="'.esc_url(home_url('/shop')).'">Shop</a><a href="'.esc_url(home_url('/contact')).'">Contact</a>';
}
?>

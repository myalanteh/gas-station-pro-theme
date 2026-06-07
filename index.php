<?php get_header(); ?>
<main class="content-area"><div class="container">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<article <?php post_class('post-card'); ?>><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?><a class="btn dark" href="<?php the_permalink(); ?>">Read More</a></article>
<?php endwhile; the_posts_navigation(); else : ?><p><?php esc_html_e('No content found.', 'gas-station-pro'); ?></p><?php endif; ?>
</div></main>
<?php get_footer(); ?>

<?php get_header(); ?>
<main id="main-content" class="section">
  <div class="container">
    <header class="section-heading">
      <p class="eyebrow">BREWCRAFT</p>
      <h1><?php the_archive_title(); ?></h1>
    </header>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article <?php post_class(); ?>>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <?php the_excerpt(); ?>
      </article>
    <?php endwhile; the_posts_pagination(); else : ?>
      <p><?php esc_html_e('No posts found.','brewcraft-coffee'); ?></p>
    <?php endif; ?>
  </div>
</main>
<?php get_footer(); ?>

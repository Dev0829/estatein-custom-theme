<?php
/**
 * The main template file.
 */
get_header();
?>
<main>
  <section class="hero">
    <div class="hero-inner">
      <div class="hero-copy">
        <h1><?php bloginfo( 'name' ); ?></h1>
        <p><?php bloginfo( 'description' ); ?></p>
      </div>
    </div>
  </section>
</main>
<?php get_footer();

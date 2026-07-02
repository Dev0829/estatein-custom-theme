<?php
/**
 * Front page template.
 */
get_header(); 

$hero_section = get_field('hero_section');
$stats_section = get_field('stats_section');
$trusted_section = get_field('trusted_section');
$properties_section = get_field('properties_section');

?>

<main>
  <section class="hero">    
    <div class="hero-inner">
        <div class="hero-copy">     
            <div class="hero-inner-copy">     
              <h1><?php echo $hero_section['hero_heading']; ?></h1>
              <p><?php echo $hero_section['hero_subheading']; ?></p>
              <div class="hero-actions">
                <?php 
                
                ?>
                  <a class="btn-secondary" href="<?php echo esc_url($hero_section['hero_button_1']['url']); ?>">
                    <?php echo esc_html($hero_section['hero_button_1']['title']); ?></a>
                  <a class="btn-primary" href="<?php echo esc_url($hero_section['hero_button_2']['url']); ?>">
                    <?php echo esc_html($hero_section['hero_button_2']['title']); ?></a>            
              </div>
              
              <?php if (!empty($stats_section)) : ?>
                <div class="three-wrapper">

                  <?php foreach ($stats_section as $item) : ?>
                    <div class="three-inner-wrapper">
                      <h2><?php echo esc_html($item['stats_number']); ?></h2>
                      <p><?php echo esc_html($item['stats_label']); ?></p>
                    </div>
                  <?php endforeach; ?>

                </div>
              <?php endif; ?>
            </div>
        </div>
        <div class="hero-visual">            
            <img src="<?php echo $hero_section['hero_image']['url']; ?>" alt="Luxury interior" />
        </div>

    </div>
  </section>

  <section class="highlights" aria-label="Property highlights">
    
    
    <?php if (!empty($trusted_section)) : ?>
                <div class="highlights-inner">

                  <?php foreach ($trusted_section as $item) : ?>
                    <div class="highlight-card">
                      <img class="arrow-image" src="http://localhost/wp-content/uploads/2026/06/icon-arrow.png" alt="" />
                      <a href="<?php echo($item['trusted_link'])?>">
                      <img class="main-icon" src="http://localhost/wp-content/uploads/2026/06/Icon-Container-1.png" alt="" />
                      </a>
                      <span><?php echo esc_html($item['trusted_label']); ?></span>
                
                    </div>
                  <?php endforeach; ?>

                </div>
              <?php endif; ?>

  </section>

  <section id="featured-properties" class="properties">
    <div class="section-heading">
      <div class="left-wrapper">
        <h2><?php echo esc_html($properties_section['properties_heading']) ?></h2>
        <p><?php echo esc_html($properties_section['properties_description']) ?></p>
      </div>
    
    </div>

    <div class="featured-slider-wrapper">
      <?php 
      $properties = get_properties() ; 
      if ( $properties instanceof WP_Query ) : ?>

        <?php while ( $properties->have_posts() ) : $properties->the_post(); ?>

          <?php render_property_card( get_post() ); ?>

        <?php endwhile; wp_reset_postdata(); ?>

      <?php else : ?>

        <?php foreach ( $properties as $property ) : ?>

          <?php render_property_card( $property ); ?>

        <?php endforeach; ?>

      <?php endif; ?>

    </div>
    
  </section>

  <section id="testimonials" class="testimonials">
    <img class="services-background" src="http://localhost/wp-content/uploads/2026/07/abstract_design.png" alt="" />
    <div class="section-heading">
      <div class="left-wrapper">
        <h2>What Our Clients Say</h2>
        <p class="section-kicker">Read the success stories and heartfelt testimonials from our valued clients. Discover why they chose Estatein for their real estate needs.</p>
      </div>
      <p class="btn-link">View All Testimonials</p>
    </div>
    
    <div class="testimonial-slider-wrapper">

      <?php 
      $testimonials = get_testimonials() ; 
      if ( $testimonials instanceof WP_Query ) : ?>

        <?php while ( $testimonials->have_posts() ) : $testimonials->the_post(); ?>

          <?php render_testimonial_card( get_post() ); ?>

        <?php endwhile; wp_reset_postdata(); ?>

      <?php else : ?>

        <?php foreach ( $testimonials as $testimonial ) : ?>

          <?php render_testimonial_card( $testimonial ); ?>

        <?php endforeach; ?>

      <?php endif; ?>

    </div>


  </section>


</main>

<?php get_footer(); ?>

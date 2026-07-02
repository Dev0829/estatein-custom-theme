<?php
/**
 * estatein-custom functions and definitions.
 */

if ( ! function_exists( 'estatein_custom_setup' ) ) {
  function estatein_custom_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'script', 'style' ) );
    add_theme_support( 'custom-logo', array(
      'height'      => 70,
      'width'       => 240,
      'flex-height' => true,
      'flex-width'  => true,
    ) );

    register_nav_menus( array(
      'primary' => __( 'Primary Menu', 'estatein-custom' ),
    ) );
  }
}
add_action( 'after_setup_theme', 'estatein_custom_setup' );
/**
 *Create the property cpt  
*/

if ( ! function_exists( 'create_properties_cpt' ) ) {
  function create_properties_cpt() {
    $labels = array(
      'name'                  => _x( 'Properties', 'Post type general name', 'estatein-custom' ),
      'singular_name'         => _x( 'Property', 'Post type singular name', 'estatein-custom' ),
      'menu_name'             => _x( 'Properties', 'Admin Menu text', 'estatein-custom' ),
      'name_admin_bar'        => _x( 'Property', 'Add New on Toolbar', 'estatein-custom' ),
      'add_new_item'          => __( 'Add New Property', 'estatein-custom' ),
      'edit_item'             => __( 'Edit Property', 'estatein-custom' ),
      'new_item'              => __( 'New Property', 'estatein-custom' ),
      'view_item'             => __( 'View Property', 'estatein-custom' ),
      'search_items'          => __( 'Search Properties', 'estatein-custom' ),
      'not_found'             => __( 'No properties found.', 'estatein-custom' ),
      'not_found_in_trash'    => __( 'No properties found in Trash.', 'estatein-custom' ),
      'all_items'             => __( 'All Properties', 'estatein-custom' ),
      'archives'              => __( 'Property Archives', 'estatein-custom' ),
      'attributes'            => __( 'Property Attributes', 'estatein-custom' ),
      'insert_into_item'      => __( 'Insert into property', 'estatein-custom' ),
      'uploaded_to_this_item' => __( 'Uploaded to this property', 'estatein-custom' ),
      'filter_items_list'     => __( 'Filter properties list', 'estatein-custom' ),
      'items_list_navigation' => __( 'Properties list navigation', 'estatein-custom' ),
      'items_list'            => __( 'Properties list', 'estatein-custom' ),
    );

    $args = array(
      'labels'             => $labels,
      'public'             => true,
      'show_ui'            => true,
      'show_in_menu'       => true,
      'menu_position'      => 20,
      'menu_icon'          => 'dashicons-building',
      'supports'           => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
      'has_archive'        => true,
      'rewrite'            => array( 'slug' => 'properties' ),
      'show_in_rest'       => true,
      'capability_type'    => 'post',
      'hierarchical'       => false,
    );

    register_post_type( 'property', $args );
  }
}
add_action( 'init', 'create_properties_cpt' );

/**
 *Create the testimonial cpt  
*/

if ( ! function_exists( 'create_testimonials_cpt' ) ) {
  function create_testimonials_cpt() {
    $labels = array(
      'name'                  => _x( 'Testimonials', 'Post type general name', 'estatein-custom' ),
      'singular_name'         => _x( 'Testimonial', 'Post type singular name', 'estatein-custom' ),
      'menu_name'             => _x( 'Testimonials', 'Admin Menu text', 'estatein-custom' ),
      'name_admin_bar'        => _x( 'Testimonial', 'Add New on Toolbar', 'estatein-custom' ),
      'add_new_item'          => __( 'Add New Testimonial', 'estatein-custom' ),
      'edit_item'             => __( 'Edit Testimonial', 'estatein-custom' ),
      'new_item'              => __( 'New Testimonial', 'estatein-custom' ),
      'view_item'             => __( 'View Testimonial', 'estatein-custom' ),
      'search_items'          => __( 'Search Testimonials', 'estatein-custom' ),
      'not_found'             => __( 'No testimonials found.', 'estatein-custom' ),
      'not_found_in_trash'    => __( 'No testimonials found in Trash.', 'estatein-custom' ),
      'all_items'             => __( 'All Testimonials', 'estatein-custom' ),
      'archives'              => __( 'Testimonial Archives', 'estatein-custom' ),
      'attributes'            => __( 'Testimonial Attributes', 'estatein-custom' ),
      'insert_into_item'      => __( 'Insert into testimonial', 'estatein-custom' ),
      'uploaded_to_this_item' => __( 'Uploaded to this testimonial', 'estatein-custom' ),
      'filter_items_list'     => __( 'Filter testimonials list', 'estatein-custom' ),
      'items_list_navigation' => __( 'Testimonials list navigation', 'estatein-custom' ),
      'items_list'            => __( 'Testimonials list', 'estatein-custom' ),
    );

    $args = array(
      'labels'             => $labels,
      'public'             => true,
      'show_ui'            => true,
      'show_in_menu'       => true,
      'menu_position'      => 20,
      'menu_icon'          => 'dashicons-building',
      'supports'           => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
      'has_archive'        => true,
      'rewrite'            => array( 'slug' => 'testominals' ),
      'show_in_rest'       => true,
      'capability_type'    => 'post',
      'hierarchical'       => false,
    );

    register_post_type( 'testimonial', $args );
  }
}
add_action( 'init', 'create_testimonials_cpt' );

/**
 *Scripts setting  
*/

if ( ! function_exists( 'estatein_custom_scripts' ) ) {
  function estatein_custom_scripts() {
    wp_enqueue_style( 'estatein-custom-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
    wp_enqueue_script( 'estatein-custom-script', get_template_directory_uri() . '/assets/js/theme.js', array(), wp_get_theme()->get( 'Version' ), true );
  }
}
add_action( 'wp_enqueue_scripts', 'estatein_custom_scripts' );

// ACF helper: if ACF is installed, load flexible content support.

if ( function_exists( 'acf_add_options_page' ) ) {
  add_action( 'acf/init', function() {
    acf_add_options_page( array(
      'page_title'  => __( 'Estatein Options', 'estatein-custom' ),
      'menu_title'  => __( 'Estatein Options', 'estatein-custom' ),
      'menu_slug'   => 'estatein-options',
      'capability'  => 'edit_posts',
      'redirect'    => false,
    ) );
  } );
}

/**
 * Get the property posts with dynamic 
 */

function get_properties() {
  return new WP_Query( array(
    'post_type'      => 'property',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
  ) );

}

/**
 * Get the testimonial posts with dynamic 
 */

function get_testimonials() {
  return new WP_Query( array(
    'post_type'      => 'testimonial',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
  ) );

  
}

/**
 * Render a property card with dynamic 
 */
function render_property_card( $property ) {
  if ( $property instanceof WP_Post ) {
    $image = get_the_post_thumbnail_url( $property, 'large' ) ? get_the_post_thumbnail_url( $property, 'large' ) : get_template_directory_uri() . '/assets/images/property-placeholder.jpg';
    
    $title = get_the_title( $property->ID );
    $content = wp_strip_all_tags( get_post_field( 'post_content', $property->ID ) );
    
    $beds  = get_field('number_of_bedrooms', $property->ID);
    $baths = get_field('number_of_bathrooms', $property->ID);
    $type  = get_field('housing_type', $property->ID);
    $price = get_field('price', $property->ID);
    $link  = get_field('view_button', $property->ID);
    
  }

  get_template_part( 'template-parts/property-card', null, array(
    'image'    => esc_url( $image ),
    'title'    => esc_html( $title ),
    'content'    => esc_html( $content ),
    'beds'     => esc_html( $beds ),
    'baths'    => esc_html( $baths ),
    'type'    => esc_html( $type ),
    'price'    => esc_html( $price ),
    'link'     => esc_url( $link ),
  ) );
}

/**
 * Render a testimonial card with dynamic 
 */
function render_testimonial_card( $testimonial ) {
  if ( $testimonial instanceof WP_Post ) {
    $image = get_the_post_thumbnail_url( $testimonial, 'large' ) ? get_the_post_thumbnail_url( $testimonial, 'large' ) : get_template_directory_uri() . '/assets/images/testimonial-placeholder.jpg';
    
    $title = get_the_title( $testimonial->ID );
    $content = wp_strip_all_tags( get_post_field( 'post_content', $testimonial->ID ) );
    
    $name  = get_field('name', $testimonial->ID);
    $location = get_field('location', $testimonial->ID);
    $stars  = get_field('number_of_stars', $testimonial->ID);
    



  get_template_part( 'template-parts/testimonial-card', null, array(
    'image'    => esc_url( $image ),
    'title'    => esc_html( $title ),
    'content'    => esc_html( $content ),
    'name'     => esc_html( $name ),
    'location'    => esc_html( $location ),
    'stars'    => esc_html( $stars ),
  ) );
}
}

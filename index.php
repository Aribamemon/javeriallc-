 <?php get_header(); ?>


<div class="farmish-slider swiper mySwiper">
  <div class="swiper-wrapper">

    <div class="swiper-slide">
      <img src="<?php echo get_template_directory_uri(); ?>/images/hero.png" alt="">
    </div>

    <div class="swiper-slide">
      <img src="<?php echo get_template_directory_uri(); ?>/images/hero1.jpeg" alt="">
    </div>

  </div>
  <div class="swiper-pagination"></div>
</div>


<!-- LATEST PRODUCTS SECTION -->
<section class="latest-section">
  <div class="section-header">
    <h2>Latest Products</h2>
  </div>

  <div class="product-grid">

  <?php
  if ( class_exists( 'WooCommerce' ) ) :

    $args = array(
      'post_type'      => 'product',
      'posts_per_page' => 4,
      'post_status'    => 'publish'
    );

    $loop = new WP_Query( $args );

    if ( $loop->have_posts() ) :
      while ( $loop->have_posts() ) : $loop->the_post();
        global $product;
  ?>

        <div class="product-card">
          <a href="<?php the_permalink(); ?>">
            <?php echo woocommerce_get_product_thumbnail(); ?>
            <h3><?php the_title(); ?></h3>
          </a>

          <p class="price">
            <?php echo $product->get_price_html(); ?>
          </p>

          <?php woocommerce_template_loop_add_to_cart(); ?>
        </div>

  <?php
      endwhile;
      wp_reset_postdata();
    else :
      echo "<p style='color:white;'>No products found.</p>";
    endif;

  else :
    echo "<p style='color:white;'>WooCommerce is not installed.</p>";
  endif;
  ?>

  </div>
</section>

<?php get_footer(); ?>

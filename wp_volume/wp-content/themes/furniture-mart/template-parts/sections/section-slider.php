<section id="slider-section" class="slider-area home-slider">
  <div class="<?php if(esc_attr(get_theme_mod('slider_section_width','Box Width')) == 'Box Width'){ ?> container pd-0 <?php } elseif(esc_attr(get_theme_mod('slider_section_width','Box Width')) == 'Full Width'){ ?> container-fluid <?php }?>">
        <section class="hero-slider hero-style">
        <div class="furniture_martswiper-container">
            <div class="swiper-wrapper">
              <?php for($p=1; $p<6; $p++) { ?>
              <?php if( get_theme_mod('slider'.$p,false)) { ?>
              <?php $querycolumns = new WP_query('page_id='.get_theme_mod('slider'.$p,true)); ?>
              <?php while( $querycolumns->have_posts() ) : $querycolumns->the_post(); 
                $image = wp_get_attachment_image_src(get_post_thumbnail_id() , true); ?>
              <?php 
                if(has_post_thumbnail()){
                  $img = esc_url($image[0]);
                }
                if(empty($image)){
                  $img = get_template_directory_uri().'/assets/images/default.png';
                }

              ?>
                  <div class="furniture_martswiper-slide">
                      <div class="furniture_martslide-inner slide-bg-image">
                          <div class="sliderimg">
                              <img class="slide-mainimg slidershape1" src="<?php echo esc_url($img); ?>" alt="<?php the_title_attribute(); ?>">
                              <div class="sliderinn-img"></div>
                          </div>                           
                          <div class="slidercontent">
                              <div class="slide-title">
                                  <h2><?php the_title_attribute(); ?></h2>   
                              </div>        
                              <div class="slide-btns">
                                  <a class="ReadMore" href="<?php echo esc_url( get_permalink() ); ?>">
                                    <?php esc_html_e('SHOP NOW','furniture-mart'); ?>
                                  </a>
                              </div>
                          </div>
                      </div>
                  </div>
              <?php endwhile;
                 wp_reset_postdata(); ?>
              <?php } } ?>
              <div class="clear"></div> 
            </div>
           <!-- swipper controls -->
            <div class="furniture_martswiper-pagination"></div>
            <div class="furniture_martswiper-button-next">
               <i class="fa fa-chevron-right" aria-hidden="true"></i>
            </div>
            <div class="furniture_martswiper-button-prev">
                <i class="fa fa-chevron-left" aria-hidden="true"></i>
            </div>
        </div>
    </section>
  </div>
</section>



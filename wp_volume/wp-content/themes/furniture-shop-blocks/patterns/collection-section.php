<?php
/**
 * Category Section
 * 
 * slug: furniture-shop-blocks/collection-section
 * title: Therapists Section
 * categories: furniture-shop-blocks
 */

return array(
    'title'      =>__( 'Collection Section', 'furniture-shop-blocks' ),
    'categories' => array( 'furniture-shop-blocks' ),
    'content'    => '<!-- wp:spacer {"height":"50px"} -->
    <div style="height:50px" aria-hidden="true" class="wp-block-spacer"></div>
    <!-- /wp:spacer -->
    
    <!-- wp:group {"className":"services-box","layout":{"type":"constrained","contentSize":"80%"}} -->
    <div class="wp-block-group services-box"><!-- wp:group {"className":"service-group","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"100%"}} -->
    <div class="wp-block-group service-group"><!-- wp:heading {"level":1,"style":{"typography":{"fontStyle":"normal","fontWeight":"700","fontSize":"28px"},"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"textColor":"primary","fontFamily":"rubik"} -->
    <h1 class="wp-block-heading has-primary-color has-text-color has-link-color has-rubik-font-family" style="font-size:28px;font-style:normal;font-weight:700">'. esc_html__('Furniture Collections','furniture-shop-blocks').'</h1>
    <!-- /wp:heading -->
    
    <!-- wp:paragraph {"className":"banner-text","style":{"typography":{"fontStyle":"normal","fontWeight":"400","lineHeight":"1"},"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"#141414"}}},"color":{"text":"#141414"}},"fontSize":"small","fontFamily":"rubik"} -->
    <p class="banner-text has-text-color has-link-color has-rubik-font-family has-small-font-size" style="color:#141414;padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);font-style:normal;font-weight:400;line-height:1">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry.','furniture-shop-blocks').'</p>
    <!-- /wp:paragraph -->
    
    <!-- wp:paragraph {"className":"banner-text","style":{"typography":{"fontStyle":"normal","fontWeight":"400","lineHeight":"1"},"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"#141414"}}},"color":{"text":"#141414"}},"fontSize":"small","fontFamily":"rubik"} -->
    <p class="banner-text has-text-color has-link-color has-rubik-font-family has-small-font-size" style="color:#141414;padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);font-style:normal;font-weight:400;line-height:1">'. esc_html__('Lorem Ipsum has been the industry','furniture-shop-blocks').'</p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->
    
    <!-- wp:columns {"align":"wide","className":"main-service-box"} -->
    <div class="wp-block-columns alignwide main-service-box"><!-- wp:column {"width":"33.3%","className":"wow pulse","style":{"color":{"background":"#3e4144"},"spacing":{"padding":{"right":"var:preset|spacing|60","left":"var:preset|spacing|60","top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
    <div class="wp-block-column wow pulse has-white-color has-text-color has-background has-link-color" style="background-color:#3e4144;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--60);flex-basis:33.3%"><!-- wp:heading {"textAlign":"center","fontSize":"normal","fontFamily":"rubik"} -->
    <h2 class="wp-block-heading has-text-align-center has-rubik-font-family has-normal-font-size">'. esc_html__('Dinning Table','furniture-shop-blocks').'</h2>
    <!-- /wp:heading -->
    
    <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"fontFamily":"poppins"} -->
    <p class="has-text-align-center has-poppins-font-family" style="margin-bottom:var(--wp--preset--spacing--50)">'. esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor ','furniture-shop-blocks').'</p>
    <!-- /wp:paragraph -->
    
    <!-- wp:image {"id":204,"sizeSlug":"full","linkDestination":"none","align":"center"} -->
    <figure class="wp-block-image aligncenter size-full"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/image01.png" alt="" class="wp-image-204"/></figure>
    <!-- /wp:image --></div>
    <!-- /wp:column -->
    
    <!-- wp:column {"width":"33.3%","className":"wow pulse","style":{"color":{"background":"#3e4144"},"spacing":{"padding":{"right":"var:preset|spacing|60","left":"var:preset|spacing|60","top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
    <div class="wp-block-column wow pulse has-white-color has-text-color has-background has-link-color" style="background-color:#3e4144;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--60);flex-basis:33.3%"><!-- wp:heading {"textAlign":"center","fontSize":"normal","fontFamily":"rubik"} -->
    <h2 class="wp-block-heading has-text-align-center has-rubik-font-family has-normal-font-size">'. esc_html__('Recliner Chair','furniture-shop-blocks').'</h2>
    <!-- /wp:heading -->
    
    <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"fontFamily":"poppins"} -->
    <p class="has-text-align-center has-poppins-font-family" style="margin-bottom:var(--wp--preset--spacing--50)">'. esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor ','furniture-shop-blocks').'</p>
    <!-- /wp:paragraph -->
    
    <!-- wp:image {"id":203,"sizeSlug":"full","linkDestination":"none","align":"center"} -->
    <figure class="wp-block-image aligncenter size-full"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/image02.png" alt="" class="wp-image-203"/></figure>
    <!-- /wp:image --></div>
    <!-- /wp:column -->
    
    <!-- wp:column {"width":"33.3%","className":"wow pulse","style":{"color":{"background":"#3e4144"},"spacing":{"padding":{"right":"var:preset|spacing|60","left":"var:preset|spacing|60","top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
    <div class="wp-block-column wow pulse has-white-color has-text-color has-background has-link-color" style="background-color:#3e4144;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--60);flex-basis:33.3%"><!-- wp:heading {"textAlign":"center","fontSize":"normal","fontFamily":"rubik"} -->
    <h2 class="wp-block-heading has-text-align-center has-rubik-font-family has-normal-font-size">'. esc_html__('Out Door Chair','furniture-shop-blocks').'</h2>
    <!-- /wp:heading -->
    
    <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"fontFamily":"poppins"} -->
    <p class="has-text-align-center has-poppins-font-family" style="margin-bottom:var(--wp--preset--spacing--50)">'. esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor ','furniture-shop-blocks').'</p>
    <!-- /wp:paragraph -->
    
    <!-- wp:image {"id":202,"sizeSlug":"full","linkDestination":"none","align":"center"} -->
    <figure class="wp-block-image aligncenter size-full"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/image03.png" alt="" class="wp-image-202"/></figure>
    <!-- /wp:image --></div>
    <!-- /wp:column --></div>
    <!-- /wp:columns --></div>
    <!-- /wp:group -->
    
    <!-- wp:spacer {"height":"50px"} -->
    <div style="height:50px" aria-hidden="true" class="wp-block-spacer"></div>
    <!-- /wp:spacer -->',
);

<?php
/**
 * Banner Section
 * 
 * slug: furniture-shop-blocks/banner
 * title: Banner
 * categories: furniture-shop-blocks
 */

 $furniture_shop_blocks_plugins_list = get_option( 'active_plugins' );
 $furniture_shop_blocks_plugin = 'woocommerce/woocommerce.php';
 $furniture_shop_blocks_results = in_array( $furniture_shop_blocks_plugin , $furniture_shop_blocks_plugins_list);
 if ( $furniture_shop_blocks_results )  {

return array(
    'title'      =>__( 'Banner', 'furniture-shop-blocks' ),
    'categories' => array( 'furniture-shop-blocks' ),
    'content'    => '<!-- wp:group {"className":"slider-main-box","style":{"color":{"background":"var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dsecaccent)"},"spacing":{"blockGap":"0","padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"layout":{"type":"constrained","contentSize":"100%","wideSize":"100%"}} -->
    <div class="wp-block-group slider-main-box has-background" style="background-color:var(--wp--preset--color--secaccent);padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:cover {"useFeaturedImage":true,"dimRatio":0,"isUserOverlayColor":true,"minHeight":700,"minHeightUnit":"px","contentPosition":"center center","isDark":false,"tagName":"main","className":"banner-section wow bounceInDown center","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"blockGap":"0","margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"80%","wideSize":"80%"}} -->
    <main class="wp-block-cover is-light banner-section wow bounceInDown center" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;min-height:700px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"padding":{"top":"0","bottom":"0"},"blockGap":{"top":"0"},"margin":{"top":"0","bottom":"0"}}}} -->
    <div class="wp-block-columns are-vertically-aligned-center" style="margin-top:0;margin-bottom:0;padding-top:0;padding-bottom:0"><!-- wp:column {"verticalAlignment":"center","width":"50%","style":{"spacing":{"blockGap":"0"}}} -->
    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:columns {"verticalAlignment":"center","className":"banner-col01","style":{"layout":{"selfStretch":"fit","flexSize":null},"spacing":{"margin":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}},"border":{"radius":"0px"}}} -->
    <div class="wp-block-columns are-vertically-aligned-center banner-col01" style="border-radius:0px;margin-top:var(--wp--preset--spacing--80);margin-bottom:var(--wp--preset--spacing--80);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--60)"><!-- wp:column {"verticalAlignment":"center"} -->
    <div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"extra-large","fontFamily":"rubik"} -->
    <h2 class="wp-block-heading has-rubik-font-family has-extra-large-font-size" style="font-style:normal;font-weight:600">'. esc_html__('Stylish Premium Quality Furniture In Furniture.','furniture-shop-blocks').'</h2>
    <!-- /wp:heading -->
    
    <!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"400","lineHeight":"1.5"}},"fontSize":"small","fontFamily":"rubik"} -->
    <p class="has-rubik-font-family has-small-font-size" style="font-style:normal;font-weight:400;line-height:1.5">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text.','furniture-shop-blocks').'</p>
    <!-- /wp:paragraph -->
    
    <!-- wp:buttons {"style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"fontSize":"medium","fontFamily":"rubik"} -->
    <div class="wp-block-buttons has-custom-font-size has-rubik-font-family has-medium-font-size" style="font-style:normal;font-weight:500"><!-- wp:button {"textColor":"white","className":"is-style-fill","style":{"color":{"background":"var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002daccent)"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"spacing":{"padding":{"left":"var:preset|spacing|60","right":"var:preset|spacing|60","top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}}} -->
    <div class="wp-block-button is-style-fill"><a class="wp-block-button__link has-white-color has-text-color has-background has-link-color wp-element-button" style="background-color:var(--wp--preset--color--accent);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--60)">'. esc_html__('Explore More','furniture-shop-blocks').'</a></div>
    <!-- /wp:button --></div>
    <!-- /wp:buttons --></div>
    <!-- /wp:column --></div>
    <!-- /wp:columns -->
    
    <!-- wp:columns {"verticalAlignment":"center","className":"banner-col12","style":{"layout":{"selfStretch":"fit","flexSize":null},"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"blockGap":{"top":"0","left":"0"}},"border":{"radius":"0px"},"color":{"background":"#3e4144"}}} -->
    <div class="wp-block-columns are-vertically-aligned-center banner-col12 has-background" style="border-radius:0px;background-color:#3e4144;margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40);padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:column {"verticalAlignment":"center"} -->
    <div class="wp-block-column is-vertically-aligned-center"><!-- wp:woocommerce/product-collection {"queryId":0,"query":{"perPage":1,"pages":0,"offset":1,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":true},"tagName":"div","displayLayout":{"type":"list","columns":2,"shrinkColumns":true},"queryContextIncludes":["collection"],"layout":{"type":"constrained","contentSize":"95%","justifyContent":"center"}} -->
    <div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-template {"className":"banner-product"} -->
    <!-- wp:columns {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40"}}}} -->
    <div class="wp-block-columns" style="padding-top:var(--wp--preset--spacing--40)"><!-- wp:column {"verticalAlignment":"center","className":"product-col01"} -->
    <div class="wp-block-column is-vertically-aligned-center product-col01"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"saleBadgeAlign":"left","imageSizing":"thumbnail","isDescendentOfQueryLoop":true,"width":"230px","height":"200px","scale":"contain","className":"product-image"} /--></div>
    <!-- /wp:column -->
    
    <!-- wp:column {"className":"product-col02","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"},"blockGap":"var:preset|spacing|20"}}} -->
    <div class="wp-block-column product-col02" style="padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"textAlign":"left","className":"product-price","textColor":"white","fontFamily":"rubik","fontSize":"upper-heading","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"typography":{"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}}} /-->
    
    <!-- wp:post-title {"level":3,"isLink":true,"className":"product-title","style":{"spacing":{"margin":{"top":"0","bottom":"0px","right":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"typography":{"fontStyle":"normal","fontWeight":"500","textTransform":"capitalize"}},"textColor":"white","fontSize":"upper-heading","fontFamily":"rubik","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->
    
    <!-- wp:post-content {"className":"product-text","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"spacing":{"blockGap":"0"}},"textColor":"white","fontSize":"small","fontFamily":"rubik"} /--></div>
    <!-- /wp:column --></div>
    <!-- /wp:columns -->
    <!-- /wp:woocommerce/product-template --></div>
    <!-- /wp:woocommerce/product-collection --></div>
    <!-- /wp:column --></div>
    <!-- /wp:columns --></div>
    <!-- /wp:column -->
    
    <!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:columns {"className":"banner-right-col01"} -->
    <div class="wp-block-columns banner-right-col01"><!-- wp:column {"verticalAlignment":"bottom","width":"80%","className":"image-column"} -->
    <div class="wp-block-column is-vertically-aligned-bottom image-column" style="flex-basis:80%"><!-- wp:image {"id":207,"width":"500px","height":"600px","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
    <figure class="wp-block-image size-full is-resized"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/banner01.png" alt="" class="wp-image-207" style="object-fit:cover;width:500px;height:600px"/></figure>
    <!-- /wp:image --></div>
    <!-- /wp:column -->
    
    <!-- wp:column {"verticalAlignment":"center","width":"","className":"social-icon-column","style":{"spacing":{"blockGap":"0","padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
    <div class="wp-block-column is-vertically-aligned-center social-icon-column" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|20","right":"var:preset|spacing|20"}}},"layout":{"type":"constrained","justifyContent":"center"}} -->
    <div class="wp-block-group" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"typography":{"fontStyle":"normal","fontWeight":"500"},"spacing":{"padding":{"top":"0"}}},"textColor":"white","fontFamily":"rubik"} -->
    <p class="has-text-align-center has-white-color has-text-color has-link-color has-rubik-font-family" style="padding-top:0;font-style:normal;font-weight:500">'. esc_html__('Follow Us','furniture-shop-blocks').'</p>
    <!-- /wp:paragraph -->
    
    <!-- wp:social-links {"iconColor":"primary","iconColorValue":"#000000","iconBackgroundColor":"white","iconBackgroundColorValue":"#ffffff","openInNewTab":true,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
    <ul class="wp-block-social-links has-icon-color has-icon-background-color"><!-- wp:social-link {"url":"www.facebook.com","service":"facebook"} /-->
    
    <!-- wp:social-link {"url":"www.twiter.com","service":"x"} /-->
    
    <!-- wp:social-link {"url":"www.instagam.com","service":"instagram"} /-->
    
    <!-- wp:social-link {"url":"www.dribble.com","service":"dribbble"} /-->
    
    <!-- wp:social-link {"url":"www.youtube.com","service":"youtube"} /--></ul>
    <!-- /wp:social-links --></div>
    <!-- /wp:group --></div>
    <!-- /wp:column --></div>
    <!-- /wp:columns -->
    
    <!-- wp:columns {"className":"banner-right-col02"} -->
    <div class="wp-block-columns banner-right-col02"><!-- wp:column {"layout":{"type":"default"}} -->
    <div class="wp-block-column"><!-- wp:columns {"className":"review-col01","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}}} -->
    <div class="wp-block-columns review-col01"><!-- wp:column {"width":"50px"} -->
    <div class="wp-block-column" style="flex-basis:50px"><!-- wp:image {"id":201,"width":"40px","height":"40px","scale":"contain","sizeSlug":"full","linkDestination":"none","align":"left"} -->
    <figure class="wp-block-image alignleft size-full is-resized"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/medal.png" alt="" class="wp-image-201" style="object-fit:contain;width:40px;height:40px"/></figure>
    <!-- /wp:image --></div>
    <!-- /wp:column -->
    
    <!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"right":"0","left":"0"}}}} -->
    <div class="wp-block-column" style="padding-right:0;padding-left:0"><!-- wp:heading -->
    <h2 class="wp-block-heading">'. esc_html__('Quality Assurance','furniture-shop-blocks').'</h2>
    <!-- /wp:heading -->
    
    <!-- wp:paragraph {"fontSize":"tiny","fontFamily":"rubik"} -->
    <p class="has-rubik-font-family has-tiny-font-size">'. esc_html__('Quality checked by our team','furniture-shop-blocks').'</p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:column --></div>
    <!-- /wp:columns --></div>
    <!-- /wp:column -->
    
    <!-- wp:column {"layout":{"type":"default"}} -->
    <div class="wp-block-column"><!-- wp:columns {"className":"review-col01","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}}} -->
    <div class="wp-block-columns review-col01"><!-- wp:column {"width":"50px"} -->
    <div class="wp-block-column" style="flex-basis:50px"><!-- wp:image {"id":208,"width":"40px","height":"40px","scale":"contain","sizeSlug":"full","linkDestination":"none","align":"left"} -->
    <figure class="wp-block-image alignleft size-full is-resized"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/truck.png" alt="" class="wp-image-208" style="object-fit:contain;width:40px;height:40px"/></figure>
    <!-- /wp:image --></div>
    <!-- /wp:column -->
    
    <!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"right":"0","left":"0"}}}} -->
    <div class="wp-block-column" style="padding-right:0;padding-left:0"><!-- wp:heading -->
    <h2 class="wp-block-heading">'. esc_html__('Free Shipping','furniture-shop-blocks').'</h2>
    <!-- /wp:heading -->
    
    <!-- wp:paragraph {"fontSize":"tiny","fontFamily":"rubik"} -->
    <p class="has-rubik-font-family has-tiny-font-size">'. esc_html__('Deliver within 24 hours','furniture-shop-blocks').'</p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:column --></div>
    <!-- /wp:columns --></div>
    <!-- /wp:column --></div>
    <!-- /wp:columns --></div>
    <!-- /wp:column --></div>
    <!-- /wp:columns --></div></main>
    <!-- /wp:cover --></div>
    <!-- /wp:group -->',
);

} else {

    return array(
        'title'      =>__( 'Banner', 'furniture-shop-blocks' ),
        'categories' => array( 'furniture-shop-blocks' ),
        'content'    => '<!-- wp:group {"className":"slider-main-box","style":{"color":{"background":"var(--wp--preset--color--secaccent)"},"spacing":{"blockGap":"0","padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"layout":{"type":"constrained","contentSize":"100%","wideSize":"100%"}} -->
        <div class="wp-block-group slider-main-box has-background" style="background-color:var(--wp--preset--color--secaccent);padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:cover {"useFeaturedImage":true,"dimRatio":0,"isUserOverlayColor":true,"minHeight":700,"minHeightUnit":"px","contentPosition":"center center","isDark":false,"tagName":"main","className":"banner-section wow bounceInDown center","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"blockGap":"0","margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"80%","wideSize":"80%"}} -->
        <main class="wp-block-cover is-light banner-section wow bounceInDown center" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;min-height:700px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"padding":{"top":"0","bottom":"0"},"blockGap":{"top":"0"},"margin":{"top":"0","bottom":"0"}}}} -->
        <div class="wp-block-columns are-vertically-aligned-center" style="margin-top:0;margin-bottom:0;padding-top:0;padding-bottom:0"><!-- wp:column {"verticalAlignment":"center","width":"50%","style":{"spacing":{"blockGap":"0"}}} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:columns {"verticalAlignment":"center","className":"banner-col01","style":{"layout":{"selfStretch":"fit","flexSize":null},"spacing":{"margin":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}},"border":{"radius":"0px"}}} -->
        <div class="wp-block-columns are-vertically-aligned-center banner-col01" style="border-radius:0px;margin-top:var(--wp--preset--spacing--80);margin-bottom:var(--wp--preset--spacing--80);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--60)"><!-- wp:column {"verticalAlignment":"center"} -->
        <div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"extra-large","fontFamily":"rubik"} -->
        <h2 class="wp-block-heading has-rubik-font-family has-extra-large-font-size" style="font-style:normal;font-weight:600">'. esc_html__('Stylish Premium Quality Furniture In Furniture.','furniture-shop-blocks').'</h2>
        <!-- /wp:heading -->
        
        <!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"400","lineHeight":"1.5"}},"fontSize":"small","fontFamily":"rubik"} -->
        <p class="has-rubik-font-family has-small-font-size" style="font-style:normal;font-weight:400;line-height:1.5">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text.','furniture-shop-blocks').'</p>
        <!-- /wp:paragraph -->
        
        <!-- wp:buttons {"style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"fontSize":"medium","fontFamily":"rubik"} -->
        <div class="wp-block-buttons has-custom-font-size has-rubik-font-family has-medium-font-size" style="font-style:normal;font-weight:500"><!-- wp:button {"textColor":"white","className":"is-style-fill","style":{"color":{"background":"var(--wp--preset--color--accent)"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"spacing":{"padding":{"left":"var:preset|spacing|60","right":"var:preset|spacing|60","top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}}} -->
        <div class="wp-block-button is-style-fill"><a class="wp-block-button__link has-white-color has-text-color has-background has-link-color wp-element-button" style="background-color:var(--wp--preset--color--accent);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--60)">'. esc_html__('Explore More','furniture-shop-blocks').'</a></div>
        <!-- /wp:button --></div>
        <!-- /wp:buttons --></div>
        <!-- /wp:column --></div>
        <!-- /wp:columns -->
        
        <!-- wp:columns {"verticalAlignment":"bottom","className":"banner-col12","style":{"layout":{"selfStretch":"fit","flexSize":null},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"blockGap":{"top":"0","left":"0"}},"border":{"radius":"0px"},"color":{"background":"#3e4144"}}} -->
        <div class="wp-block-columns are-vertically-aligned-bottom banner-col12 has-background" style="border-radius:0px;background-color:#3e4144;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:column {"verticalAlignment":"bottom","width":"40%","className":"product-column01"} -->
        <div class="wp-block-column is-vertically-aligned-bottom product-column01" style="flex-basis:40%"><!-- wp:image {"id":206,"scale":"cover","sizeSlug":"full","linkDestination":"none","align":"center"} -->
        <figure class="wp-block-image aligncenter size-full"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/banner02.png" alt="" class="wp-image-206" style="object-fit:cover"/></figure>
        <!-- /wp:image --></div>
        <!-- /wp:column -->
        
        <!-- wp:column {"verticalAlignment":"bottom","className":"product-column02","style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"top":"0","bottom":"0","left":"0","right":"0"}}}} -->
        <div class="wp-block-column is-vertically-aligned-bottom product-column02" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:paragraph {"className":"product-price","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"typography":{"fontStyle":"normal","fontWeight":"600"}},"textColor":"white","fontSize":"content-heading","fontFamily":"rubik"} -->
        <p class="product-price has-white-color has-text-color has-link-color has-rubik-font-family has-content-heading-font-size" style="font-style:normal;font-weight:600">'. esc_html__('$239.00','furniture-shop-blocks').'</p>
        <!-- /wp:paragraph -->
        
        <!-- wp:heading {"style":{"typography":{"fontStyle":"normal","fontWeight":"500"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","fontSize":"upper-heading","fontFamily":"rubik"} -->
        <h2 class="wp-block-heading has-white-color has-text-color has-link-color has-rubik-font-family has-upper-heading-font-size" style="font-style:normal;font-weight:500">'. esc_html__('Luxury Lounge Chair','furniture-shop-blocks').'</h2>
        <!-- /wp:heading -->
        
        <!-- wp:paragraph {"className":"product-text","style":{"typography":{"fontStyle":"normal","fontWeight":"400","lineHeight":"1.5"},"elements":{"link":{"color":{"text":"#ffffffcc"}}},"color":{"text":"#ffffffcc"}},"fontSize":"small","fontFamily":"rubik"} -->
        <p class="product-text has-text-color has-link-color has-rubik-font-family has-small-font-size" style="color:#ffffffcc;font-style:normal;font-weight:400;line-height:1.5">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has','furniture-shop-blocks').'</p>
        <!-- /wp:paragraph --></div>
        <!-- /wp:column --></div>
        <!-- /wp:columns --></div>
        <!-- /wp:column -->
        
        <!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:columns {"className":"banner-right-col01"} -->
        <div class="wp-block-columns banner-right-col01"><!-- wp:column {"verticalAlignment":"bottom","width":"80%","className":"image-column"} -->
        <div class="wp-block-column is-vertically-aligned-bottom image-column" style="flex-basis:80%"><!-- wp:image {"id":207,"width":"500px","height":"600px","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
        <figure class="wp-block-image size-full is-resized"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/banner01.png" alt="" class="wp-image-207" style="object-fit:cover;width:500px;height:600px"/></figure>
        <!-- /wp:image --></div>
        <!-- /wp:column -->
        
        <!-- wp:column {"verticalAlignment":"center","width":"","className":"social-icon-column","style":{"spacing":{"blockGap":"0","padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
        <div class="wp-block-column is-vertically-aligned-center social-icon-column" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|20","right":"var:preset|spacing|20"}}},"layout":{"type":"constrained","justifyContent":"center"}} -->
        <div class="wp-block-group" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"typography":{"fontStyle":"normal","fontWeight":"500"},"spacing":{"padding":{"top":"0"}}},"textColor":"white","fontFamily":"rubik"} -->
        <p class="has-text-align-center has-white-color has-text-color has-link-color has-rubik-font-family" style="padding-top:0;font-style:normal;font-weight:500">'. esc_html__('Follow Us','furniture-shop-blocks').'</p>
        <!-- /wp:paragraph -->
        
        <!-- wp:social-links {"iconColor":"primary","iconColorValue":"#000000","iconBackgroundColor":"white","iconBackgroundColorValue":"#ffffff","openInNewTab":true,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
        <ul class="wp-block-social-links has-icon-color has-icon-background-color"><!-- wp:social-link {"url":"www.facebook.com","service":"facebook"} /-->
        
        <!-- wp:social-link {"url":"www.twiter.com","service":"x"} /-->
        
        <!-- wp:social-link {"url":"www.instagam.com","service":"instagram"} /-->
        
        <!-- wp:social-link {"url":"www.dribble.com","service":"dribbble"} /-->
        
        <!-- wp:social-link {"url":"www.youtube.com","service":"youtube"} /--></ul>
        <!-- /wp:social-links --></div>
        <!-- /wp:group --></div>
        <!-- /wp:column --></div>
        <!-- /wp:columns -->
        
        <!-- wp:columns {"className":"banner-right-col02"} -->
        <div class="wp-block-columns banner-right-col02"><!-- wp:column {"layout":{"type":"default"}} -->
        <div class="wp-block-column"><!-- wp:columns {"className":"review-col01","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}}} -->
        <div class="wp-block-columns review-col01"><!-- wp:column {"width":"50px"} -->
        <div class="wp-block-column" style="flex-basis:50px"><!-- wp:image {"id":201,"width":"40px","height":"40px","scale":"contain","sizeSlug":"full","linkDestination":"none","align":"left"} -->
        <figure class="wp-block-image alignleft size-full is-resized"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/medal.png" alt="" class="wp-image-201" style="object-fit:contain;width:40px;height:40px"/></figure>
        <!-- /wp:image --></div>
        <!-- /wp:column -->
        
        <!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"right":"0","left":"0"}}}} -->
        <div class="wp-block-column" style="padding-right:0;padding-left:0"><!-- wp:heading -->
        <h2 class="wp-block-heading">'. esc_html__('Quality Assurance','furniture-shop-blocks').'</h2>
        <!-- /wp:heading -->
        
        <!-- wp:paragraph {"fontSize":"tiny","fontFamily":"rubik"} -->
        <p class="has-rubik-font-family has-tiny-font-size">'. esc_html__('Quality checked by our team','furniture-shop-blocks').'</p>
        <!-- /wp:paragraph --></div>
        <!-- /wp:column --></div>
        <!-- /wp:columns --></div>
        <!-- /wp:column -->
        
        <!-- wp:column {"layout":{"type":"default"}} -->
        <div class="wp-block-column"><!-- wp:columns {"className":"review-col01","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}}} -->
        <div class="wp-block-columns review-col01"><!-- wp:column {"width":"50px"} -->
        <div class="wp-block-column" style="flex-basis:50px"><!-- wp:image {"id":208,"width":"40px","height":"40px","scale":"contain","sizeSlug":"full","linkDestination":"none","align":"left"} -->
        <figure class="wp-block-image alignleft size-full is-resized"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/truck.png" alt="" class="wp-image-208" style="object-fit:contain;width:40px;height:40px"/></figure>
        <!-- /wp:image --></div>
        <!-- /wp:column -->
        
        <!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"right":"0","left":"0"}}}} -->
        <div class="wp-block-column" style="padding-right:0;padding-left:0"><!-- wp:heading -->
        <h2 class="wp-block-heading">'. esc_html__('Free Shipping','furniture-shop-blocks').'</h2>
        <!-- /wp:heading -->
        
        <!-- wp:paragraph {"fontSize":"tiny","fontFamily":"rubik"} -->
        <p class="has-rubik-font-family has-tiny-font-size">'. esc_html__('Deliver within 24 hours','furniture-shop-blocks').'</p>
        <!-- /wp:paragraph --></div>
        <!-- /wp:column --></div>
        <!-- /wp:columns --></div>
        <!-- /wp:column --></div>
        <!-- /wp:columns --></div>
        <!-- /wp:column --></div>
        <!-- /wp:columns --></div></main>
        <!-- /wp:cover --></div>
        <!-- /wp:group -->',
    );

}
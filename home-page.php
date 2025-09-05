<?php 
/*
    Template Name: Home Page
*/
?>

<?php get_header(); ?>

        <!-- Slider Start -->
        <div class="slider_wrapper">
            <section class="slider">
                <div class="slider_content">

                    <?php
                        $args = array( 'post_type' => 'slider', 'posts_per_page' => -1 );
                        $the_query = new WP_Query( $args ); 

                        if ( $the_query->have_posts() ) : while ( $the_query->have_posts() ) : $the_query->the_post();
                    ?> 
                    <div>
                        <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_slider-image', true ); ?>" alt="Window" title="Window">
                        <div class="ns_slideContent">
                            <div class="container">
                                <div class="slide_text wow slideInDown">
                                    <p class="heading"><?php echo get_post_meta( get_the_ID(), '_myprefix_slider-heading', true ); ?></p>
                                    <p class="description"><?php echo get_post_meta( get_the_ID(), '_myprefix_slider-description', true ); ?></p>
                                    <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_slider-link', true ); ?>" class="a_button">
                                        <?php echo get_post_meta( get_the_ID(), '_myprefix_slider-btn-text', true ); ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; endif; wp_reset_postdata(); ?>

                </div>
            </section>
        </div>
        <!-- Slider End -->
        
        <!-- The HomeTowne Difference Start -->
        <section class="HomeTowne_Difference">
            <div class="container">
                
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?> 
                
                <div class="row">
                    <div class="col-xs-12">
                        <p class="heading"><?php echo get_post_meta( get_the_ID(), '_myprefix_hometowne-heading', true ); ?></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12">
                        <p class="description"><?php echo get_post_meta( get_the_ID(), '_myprefix_hometowne-description', true ); ?></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 HomeTowne_Difference_btn">
                        <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_hometowne-link1', true ); ?>" class="meet_team">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_hometowne-btn-text1', true ); ?>
                        </a>
                        <a href="tel:<?php echo get_post_meta( get_the_ID(), '_myprefix_hometowne-link2', true ); ?>" class="call">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_hometowne-btn-text2', true ); ?>
                        </a>
                    </div>
                </div>
                
                <?php endwhile; endif; ?>
                
            </div>
        </section>
        <!-- The HomeTowne Difference End -->
        
        <!-- OUR BRANDS Start -->
        <section class="brands_section" style="<?php $p_id = $post->ID; $a = get_post_meta( $p_id, '_myprefix_our_brands_hb-image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-size: cover; background-position: center top;"; } ?>">
            
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <div class="our_brands">
                <?php echo get_post_meta( get_the_ID(), '_myprefix_our_brands_hb-heading', true ); ?>
            </div>
            <?php endwhile; endif; ?>
            
            <div class="brands_container">
                <div class="hmt_carousel_brands">
                    
                    <?php
                        $args = array( 'post_type' => 'brands', 'posts_per_page' => -1 );
                        $the_query = new WP_Query( $args ); 

                        if ( $the_query->have_posts() ) : while ( $the_query->have_posts() ) : $the_query->the_post();
                        
                        $brand_logo = get_post_meta( get_the_ID(), '_myprefix_our_brands-image', true );
                        if( isset($brand_logo) && !empty($brand_logo) ){
                    ?>
                    <div class="item">
                        <div class="brands_tbl">
                            <div class="brands_tbl_cell">
                                <a href="<?php the_permalink(); ?>">
                                    <img src="<?php echo $brand_logo; ?>" alt="Brands" title="">
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php } endwhile; endif; wp_reset_postdata(); ?>
                    
                </div>
            </div>
        </section>
        <!-- OUR BRANDS End -->
        
        <!-- Photos Start -->
        <section class="hmt_wde_photos">
            <div class="container">
                <div class="row hmt_wde_photos_wrapper">
                    
                    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                    
                    <div class="col-md-8 hmt_wde_photos_layoutBox1 wow slideInLeft">
                        <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_homepage_gallery-image1', true ); ?>" alt="WINDOWS-IAMGE" title="WINDOWS-IAMGE">
                        <div class="hmt_white_bg_overlay"></div>
                        <div class="hmt_black_bg_overlay"></div>
                        <div class="hmt_text_overlay">
                            <div class="box_tbl">
                                <div class="box_tbl_cell">
                                    <div class="text">
                                        <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_homepage_gallery-link1', true ); ?>" target="_self">
                                            <?php echo get_post_meta( get_the_ID(), '_myprefix_homepage_gallery-text1', true ); ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 hmt_wde_photos_layoutBox2 wow slideInRight">
                        <div class="inner1">
                            <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_homepage_gallery-image2', true ); ?>" alt="DOORS-IAMGE" title="DOORS-IAMGE">
                            <div class="hmt_white_bg_overlay"></div>
                            <div class="hmt_black_bg_overlay"></div>
                            <div class="hmt_text_overlay">
                                <div class="box_tbl">
                                    <div class="box_tbl_cell">
                                        <div class="text">
                                            <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_homepage_gallery-link2', true ); ?>" target="_self">
                                                <?php echo get_post_meta( get_the_ID(), '_myprefix_homepage_gallery-text2', true ); ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="inner2">
                            <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_homepage_gallery-image3', true ); ?>" alt="EXTERIORS-IAMGE" title="EXTERIORS-IAMGE">
                            <div class="hmt_white_bg_overlay"></div>
                            <div class="hmt_black_bg_overlay"></div>
                            <div class="hmt_text_overlay">
                                <div class="box_tbl">
                                    <div class="box_tbl_cell">
                                        <div class="text">
                                            <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_homepage_gallery-link3', true ); ?>" target="_self">
                                                <?php echo get_post_meta( get_the_ID(), '_myprefix_homepage_gallery-text3', true ); ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php endwhile; endif; ?>
                    
                </div>
            </div>
        </section>
        <!-- Photos End -->
        
        <!-- Testimonials Start -->
        <section class="Testimonials_section" style="<?php $p_id = $post->ID; $a = get_post_meta( $p_id, '_myprefix_testimonial_hm-image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-size:100% 100%; background-position: center;"; } ?>">
            <div class="testimonials_wrapper">
                <div class="container">
                    <div class="Testimonials_container">
                        
                        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                        <div class="Testimonials_title">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_testimonial_hm-heading', true ); ?>
                        </div>
                        <?php endwhile; endif; ?>
                        
                        <div class="hmt_carousel_testimonials wow zoomIn">
                            
                            <?php
                                $args = array( 'post_type' => 'testimonial' );
                                $the_query = new WP_Query( $args ); 

                                if ( $the_query->have_posts() ) : while ( $the_query->have_posts() ) : $the_query->the_post();
                            ?>
                            <div class="item">
                                <div class="all_testimonials">
                                    <?php echo get_post_meta( get_the_ID(), '_myprefix_testimonial_cs-description', true ); ?>
                                </div>
                            </div>
                            <?php endwhile; endif; wp_reset_postdata(); ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Testimonials End -->
        
        <!-- Address Start -->
        <section class="hmt_g_map">
            <div id="hmt_map"></div>
            
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            
            <div class="hmt_address_section">
                <?php echo get_post_meta( get_the_ID(), '_myprefix_address-text', true ); ?>
            </div>
            
            <?php endwhile; endif; ?>
                
            
        </section>
        <!-- Address End -->
        
<?php get_footer(); ?>
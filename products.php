<?php 
/*
    Template Name: Products
*/
?>

<?php get_header('two'); ?>

       <!-- Window Style Start -->

        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?> 

        <section class="hmt_window_style_wrapper" style="<?php $a = get_post_meta( get_the_ID(), '_myprefix_products_windows-bg_image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-size: cover; background-position: center top;"; } ?>">
            <div class="hmt_window_style_overlay">
                <div class="container">
                    <div class="row wow bounce">
                        <p class="window_style_heading">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-heading', true ); ?>
                        </p>
                        <p class="window_style_des">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-description', true ); ?>
                        </p>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="window_style lg_ws_adjust">
                                <p>
                                    <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-Image1_Heading_URL', true ); ?>">
                                        <?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-Image1_heading', true ); ?>
                                    </a>
                                </p>
                                <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-image1', true ); ?>" alt="Double Hung Window" title="Double Hung Window">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row w_s1">
                                <div class="col-xs-12">
                                    <div class="window_style">
                                        <p>
                                            <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-Image2_Heading_URL', true ); ?>">
                                                <?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-Image2_heading', true ); ?>
                                            </a>
                                        </p>
                                        <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-image2', true ); ?>" alt="Bay/Bow Window" title="Bay/Bow Window">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="window_style w_s2">
                                        <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-image3', true ); ?>" alt="Bay SLider Glider" title="Bay SLider Glider">
                                        <p>
                                            <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-Image3_Heading_URL', true ); ?>">
                                                <?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-Image3_heading', true ); ?>
                                            </a>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="window_style w_s2">
                                        <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-image4', true ); ?>" alt="Custom Window" title="Custom Window">
                                        <p>
                                            <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-Image4_Heading_URL', true ); ?>">
                                                <?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-Image4_heading', true ); ?>
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="window_style lg_ws_adjust">
                                <p>
                                    <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-Image5_Heading_URL', true ); ?>">
                                        <?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-Image5_heading', true ); ?>
                                    </a>
                                </p>
                                <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows-image5', true ); ?>" width="117" height="242" alt="Casement Window" title="Casement Window">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Window Style End -->
        
        <!-- Choose Your Frame Material Start -->
        <section class="Frame_Material_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 wow fadeInLeft">
                        
                        <?php
                            if ( function_exists('yoast_breadcrumb') ) {
                            yoast_breadcrumb('
                            <p id="hmt_breadcrumbs_two">','</p>
                            ');
                            }
                        ?>
                        
                        <p class="frame_material">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows1-heading', true ); ?>
                        </p>
                        <div class="row wood_btn_box">
                            <div class="col-sm-4">
                                <div class="Wood_button_img_wrapper">
                                    <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows1-image1', true ); ?>" width="148" height="193" alt="Wood" title="Wood">
                                    <div class="Wood_button_overlay">
                                        <div class="Wood_button_tbl">
                                            <div class="Wood_button_tbl_cell">
                                                <div class="Wood_button_txt">
                                                    <?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows1-Image1_text', true ); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="Wood_button_img_wrapper">
                                    <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows1-image2', true ); ?>" width="148" height="193" alt="Vinyl" title="Vinyl">
                                    <div class="Wood_button_overlay">
                                        <div class="Wood_button_tbl">
                                            <div class="Wood_button_tbl_cell">
                                                <div class="Wood_button_txt">
                                                    <?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows1-Image2_text', true ); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="Wood_button_img_wrapper">
                                    <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows1-image3', true ); ?>" width="148" height="193" alt="Fiberglass" title="Fiberglass">
                                    <div class="Wood_button_overlay">
                                        <div class="Wood_button_tbl">
                                            <div class="Wood_button_tbl_cell">
                                                <div class="Wood_button_txt">
                                                    <?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows1-Image3_text', true ); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-md-offset-2 choose_brand wow fadeInRight">
                        <p class="choose_brand_title">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows2-heading', true ); ?>
                        </p>
                        <div class="brand_logos">
                            <div class="brand_col_1">
                                <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows2-Image1_URL', true ); ?>">
                                    <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows2-image1', true ); ?>" alt="Pella" title="Pella">
                                </a>
                                <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows2-Image2_URL', true ); ?>">
                                    <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows2-image2', true ); ?>" alt="Andersen" title="Andersen">
                                </a>
                            </div>
                            <div class="brand_col_2">
                                <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows2-Image3_URL', true ); ?>">
                                    <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows2-image3', true ); ?>" alt="Marvin" title="Marvin">
                                </a>
                                <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows2-Image4_URL', true ); ?>">
                                    <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows2-image4', true ); ?>" alt="Vista" title="Vista">
                                </a>
                                <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows2-Image5_URL', true ); ?>">
                                    <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows2-image5', true ); ?>" alt="SoftLite" title="SoftLite">
                                </a>
                            </div>
                        </div>
                        <p class="MoreBrands_link">
                            <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows2-ViewMore_URL', true ); ?>" target="_blank">
                                <?php echo get_post_meta( get_the_ID(), '_myprefix_products_windows2-ViewMoreTxt', true ); ?>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <?php endwhile; endif; ?>

        <!-- Choose Your Frame Material End -->
        
        <!-- Testimonials Start -->
        <section class="Testimonials_section" style="<?php $p_id = $post->ID; $a = get_post_meta( $p_id, '_myprefix_testimonial_products-image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-size: cover; background-position: center top;"; } ?>">
            <div class="testimonials_wrapper">
                <div class="container">
                    <div class="Testimonials_container">
                        
                        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                        <div class="Testimonials_title">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_testimonial_products-heading', true ); ?>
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
        
<?php get_footer(); ?>
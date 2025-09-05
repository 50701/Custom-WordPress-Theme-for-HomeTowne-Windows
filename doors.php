<?php 
/*
    Template Name: Doors
*/
?>

<?php get_header('two'); ?>

       
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?> 

        <!-- Door Style Start -->
        <section class="hmt_Door_style_wrapper" style="<?php $a = get_post_meta( get_the_ID(), '_myprefix_products_doors-bg_image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-size: cover; background-position: center top;"; } ?>">
            <div class="hmt_Door_style_overlay">
                <div class="container">
                    <div class="row wow bounce">
                        <p class="Door_style_heading">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors-heading', true ); ?>
                        </p>
                        <p class="Door_style_des">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors-description', true ); ?>
                        </p>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="Door_style">
                                <p>
                                    <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors-Image1_Heading_URL', true ); ?>">
                                        <?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors-Image1_heading', true ); ?>
                                    </a>
                                </p>
                                <div class="door_image_container">
                                    <div class="door_image_inner_wrapper">
                                        <div class="door_image_type">
                                            <div class="dr_img">
                                                <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors-image1', true ); ?>" alt="Entry Doors" title="Entry Doors">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="Door_style">
                                <p>
                                    <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors-Image2_Heading_URL', true ); ?>">
                                        <?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors-Image2_heading', true ); ?>
                                    </a>
                                </p>
                                <div class="door_image_container">
                                    <div class="door_image_inner_wrapper">
                                        <div class="door_image_type">
                                            <div class="dr_img">
                                                <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors-image2', true ); ?>" alt="Patio Doors" title="Patio Doors">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="Door_style">
                                <p>
                                    <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors-Image3_Heading_URL', true ); ?>">
                                        <?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors-Image3_heading', true ); ?>
                                    </a>
                                </p>
                                <div class="door_image_container">
                                    <div class="door_image_inner_wrapper">
                                        <div class="door_image_type">
                                            <div class="dr_img">
                                                <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors-image3', true ); ?>" alt="Storm Doors" title="Storm Doors">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Door Style End -->
        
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
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors1-heading', true ); ?>
                        </p>
                        <div class="row wood_btn_box">
                            <div class="col-sm-3">
                                <div class="Wood_button_img_wrapper">
                                    <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors1-image1', true ); ?>" alt="Wood" title="Wood">
                                    <div class="Wood_button_overlay">
                                        <div class="Wood_button_tbl">
                                            <div class="Wood_button_tbl_cell">
                                                <div class="door_button_txt">
                                                    <?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors1-Image1_text', true ); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="Wood_button_img_wrapper">
                                    <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors1-image2', true ); ?>" alt="Vinyl" title="Vinyl">
                                    <div class="Wood_button_overlay">
                                        <div class="Wood_button_tbl">
                                            <div class="Wood_button_tbl_cell">
                                                <div class="door_button_txt">
                                                    <?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors1-Image2_text', true ); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="Wood_button_img_wrapper">
                                    <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors1-image3', true ); ?>" alt="Fiberglass" title="Fiberglass">
                                    <div class="Wood_button_overlay">
                                        <div class="Wood_button_tbl">
                                            <div class="Wood_button_tbl_cell">
                                                <div class="door_button_txt">
                                                    <?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors1-Image3_text', true ); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="Wood_button_img_wrapper">
                                    <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors1-image4', true ); ?>" alt="Steel" title="Steel">
                                    <div class="Wood_button_overlay">
                                        <div class="Wood_button_tbl">
                                            <div class="Wood_button_tbl_cell">
                                                <div class="door_button_txt">
                                                    <?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors1-Image4_text', true ); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-md-offset-1 col-lg-offset-2 choose_brand cDoor_brnd wow fadeInRight">
                        <p class="choose_brand_title">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-heading', true ); ?>
                        </p>
                        <div class="brand_logos">
                            <div class="brand_col_1 door_brnd_c1">
                                <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-Image1_URL', true ); ?>">
                                    <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-image1', true ); ?>" alt="Pella" title="Pella">
                                </a>
                                <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-Image2_URL', true ); ?>">
                                    <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-image2', true ); ?>" alt="Andersen" title="Andersen">
                                </a>
                            </div>
                            <div class="brand_col_2">
                                <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-Image3_URL', true ); ?>">
                                    <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-image3', true ); ?>" alt="Marvin" title="Marvin">
                                </a>
                                <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-Image4_URL', true ); ?>">
                                    <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-image4', true ); ?>" alt="Simpson" title="Simpson">
                                </a>
                                <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-Image5_URL', true ); ?>">
                                    <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-image5', true ); ?>" alt="Waudena" title="Waudena">
                                </a>
                                <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-Image6_URL', true ); ?>">
                                    <img src="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-image6', true ); ?>" alt="ProVio" title="ProVio">
                                </a>
                            </div>
                        </div>
                        <p class="MoreBrands_link">
                            <a href="<?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-ViewMore_URL', true ); ?>" target="_blank">
                                <?php echo get_post_meta( get_the_ID(), '_myprefix_products_doors2-ViewMoreTxt', true ); ?>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Choose Your Frame Material End -->
        
        <?php endwhile; endif; ?>

        
        
        <!-- Testimonials Start -->
        <section class="Testimonials_section" style="<?php $p_id = $post->ID; $a = get_post_meta( $p_id, '_myprefix_testimonial_doors-image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-size: cover; background-position: center top;"; } ?>">
            <div class="testimonials_wrapper">
                <div class="container">
                    <div class="Testimonials_container">
                        
                        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                        <div class="Testimonials_title">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_testimonial_doors-heading', true ); ?>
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
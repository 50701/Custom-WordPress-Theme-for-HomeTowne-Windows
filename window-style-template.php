<?php 
/*
    Template Name: Window Style Template
*/
?>

        <?php get_header(); ?>

        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

        <!-- Double Hung Windows Start -->
        <section class="hmt_DH_Windows_wrapper" style="<?php $a = get_post_meta( get_the_ID(), '_myprefix_window_style_1st_bg_image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-size: cover; background-position: center center;"; } ?>">
            <div class="hmt_DH_Windows_overlay">
                <div class="container">
                    <div class="row">
                        <div class="DH_Windows_heading">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_window_style_1st_heading', true ); ?>
                        </div>
                        <p class="DH_Windows_des">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_window_style_1st_description', true ); ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Double Hung Windows End -->

        <!-- Breadcrumb Start -->
        <section class="window_patio_breadcrumb_section">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">

                        <?php
                            if ( function_exists('yoast_breadcrumb') ) {
                            yoast_breadcrumb('
                            <p id="hmt_breadcrumbs_two">','</p>
                            ');
                            }
                        ?>

                    </div>
                </div>
            </div>
        </section>
        <!-- Breadcrumb End -->
        
        <!-- Wood_Vinyl_Fiberglass Start -->
        <section class="hmt_WVF_section">
            <div class="hmt_WVF_wrapper">
                <div class="container">
                    <div class="row">
                        
                        <?php
                            $type1 = get_post_meta( get_the_ID(), 'window_style_2nd_btn1_type', true );
                            $type2 = get_post_meta( get_the_ID(), 'window_style_2nd_btn2_type', true );
                            $type3 = get_post_meta( get_the_ID(), 'window_style_2nd_btn3_type', true );
                        ?>
                        
                        <div class="col-md-2">
                            <a class="WVF_btn" href="#<?php echo $type1; ?>">
                                <?php echo get_post_meta( get_the_ID(), '_myprefix_window_style_2nd_btn1_text', true ); ?>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a class="WVF_btn" href="#<?php echo $type2; ?>">
                                <?php echo get_post_meta( get_the_ID(), '_myprefix_window_style_2nd_btn2_text', true ); ?>
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a class="WVF_btn" href="#<?php echo $type3; ?>">
                                <?php echo get_post_meta( get_the_ID(), '_myprefix_window_style_2nd_btn3_text', true ); ?>
                            </a>
                        </div>
                        <div class="col-md-4 col-md-offset-2 Double-Hung-img">
                            <img class="img-responsive wow fadeInRight" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_window_style_2nd_right_image', true ); ?>" alt="Image" title="Image" />
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Wood_Vinyl_Fiberglass End -->


        <!-- Tab Section1 Start -->
        <section id="<?php echo $type1; ?>" class="smooth-scroll-gap">&nbsp;</section>

        <?php if( $type1 == get_post_meta( get_the_ID(), '_myprefix_tab_section_wood', true ) ) : ?>
        
            <?php get_template_part('tab', 'section1'); ?>

        <?php elseif( $type1 == get_post_meta( get_the_ID(), '_myprefix_tab_section_vinyl', true ) ) : ?>

            <?php get_template_part('tab', 'section2'); ?>

        <?php else: ?>

            <?php get_template_part('tab', 'section3'); ?>

        <?php endif; ?>
        <!-- Tab Section1 End -->
        

        <!-- Tab Section2 Start -->
        <section id="<?php echo $type2; ?>" class="smooth-scroll-gap">&nbsp;</section>

        <?php if( $type2 == get_post_meta( get_the_ID(), '_myprefix_tab_section_wood', true ) ) : ?>
        
            <?php get_template_part('tab', 'section1'); ?>

        <?php elseif( $type2 == get_post_meta( get_the_ID(), '_myprefix_tab_section_vinyl', true ) ) : ?>

            <?php get_template_part('tab', 'section2'); ?>

        <?php else: ?>

            <?php get_template_part('tab', 'section3'); ?>

        <?php endif; ?>
        <!-- Tab Section2 End -->
        
        
        <!-- Tab Section3 Start -->
        <section id="<?php echo $type3; ?>" class="smooth-scroll-gap">&nbsp;</section>

        <?php if( $type3 == get_post_meta( get_the_ID(), '_myprefix_tab_section_wood', true ) ) : ?>
        
            <?php get_template_part('tab', 'section1'); ?>

        <?php elseif( $type3 == get_post_meta( get_the_ID(), '_myprefix_tab_section_vinyl', true ) ) : ?>

            <?php get_template_part('tab', 'section2'); ?>

        <?php else: ?>

            <?php get_template_part('tab', 'section3'); ?>

        <?php endif; ?>
        <!-- Tab Section3 End -->
        
        
        <!-- REQUEST A FREE IN-HOME ESTIMATE Start -->
        <section class="request_form_section">
            <div class="container">
                <div class="request_form_wrapper wow fadeInLeft">
                    <div class="request_form_text">
                        <hr>
                        <h3><?php echo get_post_meta( get_the_ID(), '_myprefix_window_style_6th_header', true ); ?></h3>
                        <hr>
                        <p>
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_window_style_6th_des', true ); ?>
                        </p>
                    </div>
                    
                        <?php echo do_shortcode(get_post_meta( get_the_ID(), '_myprefix_window_style_6th_shortcode', true )); ?>
                    
                </div>
            </div>
        </section>
        <!-- REQUEST A FREE IN-HOME ESTIMATE End -->

        <?php endwhile; endif; ?>

        <?php get_footer(); ?>
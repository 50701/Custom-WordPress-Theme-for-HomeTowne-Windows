<?php 
/*
    Template Name: Patio Doors
*/
?>

        <?php get_header(); ?>

        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

        <!-- Double Hung Windows Start -->
        <section class="hmt_patio_top_wrapper" style="<?php $a = get_post_meta( get_the_ID(), '_myprefix_patio_doors_1st_bg_image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-size: cover; background-position: center center;"; } ?>">
            <div class="hmt_DH_Windows_overlay">
                <div class="container">
                    <div class="row">
                        <div class="DH_Windows_heading patio_hdn">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_patio_doors_1st_heading', true ); ?>
                        </div>
                        <p class="DH_Windows_des patio_des">
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_patio_doors_1st_description', true ); ?>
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
                            $type1 = get_post_meta( get_the_ID(), 'patio_doors_2nd_btn1_type', true );
                            $type2 = get_post_meta( get_the_ID(), 'patio_doors_2nd_btn2_type', true );
                        ?>
                        
                        <div class="col-md-6 patio_btn_wrapper">
                            <a class="patio_btn" href="#<?php echo $type1; ?>">
                                <?php echo get_post_meta( get_the_ID(), '_myprefix_patio_doors_2nd_btn1_text', true ); ?>
                            </a>
                        </div>
                        <div class="col-md-6 patio_btn_wrapper">
                            <a class="patio_btn" href="#<?php echo $type2; ?>">
                                <?php echo get_post_meta( get_the_ID(), '_myprefix_patio_doors_2nd_btn2_text', true ); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Wood_Vinyl_Fiberglass End -->


        <!-- Tab Section1 Start -->
        <section id="<?php echo $type1; ?>" class="smooth-scroll-gap">&nbsp;</section>

        <?php if( $type1 == get_post_meta( get_the_ID(), '_myprefix_tab_section_hinged', true ) ) : ?>
        
            <?php get_template_part('tab', 'section4'); ?>

        <?php else: ?>

            <?php get_template_part('tab', 'section5'); ?>

        <?php endif; ?>
        <!-- Tab Section1 End -->
        

        <!-- Tab Section2 Start -->
        <section id="<?php echo $type2; ?>" class="smooth-scroll-gap">&nbsp;</section>

        <?php if( $type2 == get_post_meta( get_the_ID(), '_myprefix_tab_section_hinged', true ) ) : ?>
        
            <?php get_template_part('tab', 'section4'); ?>

        <?php else: ?>

            <?php get_template_part('tab', 'section5'); ?>

        <?php endif; ?>
        <!-- Tab Section2 End -->

        
        <!-- REQUEST A FREE IN-HOME ESTIMATE Start -->
        <section class="request_form_section">
            <div class="container">
                <div class="request_form_wrapper wow fadeInLeft">
                    <div class="request_form_text">
                        <hr>
                        <h3><?php echo get_post_meta( get_the_ID(), '_myprefix_patio_doors_6th_header', true ); ?></h3>
                        <hr>
                        <p>
                            <?php echo get_post_meta( get_the_ID(), '_myprefix_patio_doors_6th_des', true ); ?>
                        </p>
                    </div>
                    
                        <?php echo do_shortcode(get_post_meta( get_the_ID(), '_myprefix_patio_doors_6th_shortcode', true )); ?>
                    
                </div>
            </div>
        </section>
        <!-- REQUEST A FREE IN-HOME ESTIMATE End -->

        <?php endwhile; endif; ?>

        <?php get_footer(); ?>
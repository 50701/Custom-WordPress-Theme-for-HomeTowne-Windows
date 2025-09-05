<?php 
/*
    Template Name: Entry Doors
*/
?>

<?php get_header(); ?>


        <!-- Top Part Start -->
        <section class="Entry_Doors_Top_wrapper" style="<?php $a = get_post_meta( get_the_ID(), 'entry_metabox1_background_image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-size: cover; background-position: center center;"; } ?>">
            <div class="Entry_Doors_Top_overlay">
                <div class="container">
                    <div class="row">
                        <div class="Entry_Doors_Top_heading">
                            <?php echo get_post_meta( get_the_ID(), 'entry_metabox1_headin', true ); ?>
                        </div>
                        <p class="Entry_Doors_Top_des">
                            <?php echo get_post_meta( get_the_ID(), 'entry_metabox1_des', true ); ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Top Part End -->
        
        <!-- Heading Part Start -->
        <section class="entry_doors_heading_wrapper">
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
                        
                        <h2 class="WDHW_title entDr_main"><?php echo get_post_meta( get_the_ID(), 'entry_metabox1_post_heading', true ); ?></h2>
                        <p class="entDr_sub"><?php echo get_post_meta( get_the_ID(), 'entry_metabox1_post_sub_headin', true ); ?></p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Heading Part End -->
        
        <!-- sec1 Start -->
        <section class="entry_waudena_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 hmt_TabInnerleft entry_left_image_wrapper">
                        <div class="enBxwrp">
                            <img src="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable1_image', true ); ?>" alt="Image" title="Image">
                            <div class="entry_left_image_overlay">
                                <div class="entry_left_image_tbl">
                                    <div class="entry_left_image_cell">
                                        <a href="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable1_overlay_link', true ); ?>" target="_blank"><?php echo get_post_meta( get_the_ID(), 'entry_repeatable1_overlay_text', true ); ?></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <a href="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable1_logo_link', true ); ?>" target="_blank">
                            <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable1_logo', true ); ?>" alt="Image" title="Image">
                        </a>
                        <p class="entry_right_box">
                            <?php echo get_post_meta( get_the_ID(), 'entry_repeatable1_des', true ); ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- sec1 End -->
        
        <!-- sec2 Start -->
        <section class="entry_waudena_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 col-md-push-8 hmt_TabInnerleft entry_left_image_wrapper">
                        <div class="enBxwrp">
                            <img src="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable2_image', true ); ?>" alt="Image" title="Image">
                            <div class="entry_left_image_overlay">
                                <div class="entry_left_image_tbl">
                                    <div class="entry_left_image_cell">
                                        <a href="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable2_overlay_link', true ); ?>" target="_blank"><?php echo get_post_meta( get_the_ID(), 'entry_repeatable2_overlay_text', true ); ?></a>
                                    </div>
                                </div>
                            </div>
                            <div class="entry_pella_logo">
                                <a href="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable2_logo_link', true ); ?>" target="_blank">
                                    <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable2_logo', true ); ?>" alt="Image" title="Image">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 col-md-pull-4">
                        <p class="entry_pella_hdin">
                            <?php echo get_post_meta( get_the_ID(), 'entry_repeatable2_title', true ); ?>
                        </p>
                        <p class="entry_right_box">
                            <?php echo get_post_meta( get_the_ID(), 'entry_repeatable2_des', true ); ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- sec2 End -->
        
        <!-- sec3 Start -->
        <section class="entry_waudena_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 hmt_TabInnerleft entry_left_image_wrapper">
                        <div class="enBxwrp">
                            <img src="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable3_image', true ); ?>" alt="Image" title="Image">
                            <div class="entry_left_image_overlay">
                                <div class="entry_left_image_tbl">
                                    <div class="entry_left_image_cell">
                                        <a href="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable3_overlay_link', true ); ?>" target="_blank"><?php echo get_post_meta( get_the_ID(), 'entry_repeatable3_overlay_text', true ); ?></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <a href="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable3_logo_link', true ); ?>" target="_blank">
                            <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable3_logo', true ); ?>" alt="Image" title="Image">
                        </a>
                        <p class="entry_right_box">
                            <?php echo get_post_meta( get_the_ID(), 'entry_repeatable3_des', true ); ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- sec3 End -->
        
        <!-- sec4 Start -->
        <section class="entry_waudena_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 col-md-push-8 hmt_TabInnerleft entry_left_image_wrapper">
                        <div class="enBxwrp">
                            <img src="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable4_image', true ); ?>" alt="Image" title="Image">
                            <div class="entry_left_image_overlay">
                                <div class="entry_left_image_tbl">
                                    <div class="entry_left_image_cell">
                                        <a href="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable4_overlay_link', true ); ?>" target="_blank"><?php echo get_post_meta( get_the_ID(), 'entry_repeatable4_overlay_text', true ); ?></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 col-md-pull-4">
                        <a href="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable4_logo_link', true ); ?>" target="_blank">
                            <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), 'entry_repeatable4_logo', true ); ?>" alt="Image" title="Image">
                        </a>
                        <p class="entry_right_box">
                            <?php echo get_post_meta( get_the_ID(), 'entry_repeatable4_des', true ); ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- sec4 End -->
        
        <!-- REQUEST A FREE IN-HOME ESTIMATE Start -->
        <section class="request_form_section entry_frm_sec">
            <div class="container">
                <div class="request_form_wrapper wow fadeInLeft">
                    <div class="request_form_text">
                        <hr>
                        <h3><?php echo get_post_meta( get_the_ID(), 'entry_metabox6_header', true ); ?></h3>
                        <hr>
                        <p>
                            <?php echo get_post_meta( get_the_ID(), 'entry_metabox6_des', true ); ?>
                        </p>
                    </div>
                    
                        <?php echo do_shortcode(get_post_meta( get_the_ID(), 'entry_metabox6_shortcode', true )); ?>
                    
                </div>
            </div>
        </section>
        <!-- REQUEST A FREE IN-HOME ESTIMATE End -->


<?php get_footer(); ?>
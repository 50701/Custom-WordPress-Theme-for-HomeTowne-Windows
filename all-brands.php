<?php 
/*
    Template Name: All Brands
*/
?>

<?php get_header(); ?>


        <!-- Top Part Start -->
        <section class="Entry_Doors_Top_wrapper" style="<?php $a = get_post_meta( get_the_ID(), 'all_brands_metabox1_background_image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-size: cover; background-position: center center;"; } ?>">
            <div class="Entry_Doors_Top_overlay">
                <div class="container">
                    <div class="row">
                        <div class="Entry_Doors_Top_heading">
                            <?php echo get_post_meta( get_the_ID(), 'all_brands_metabox1_headin', true ); ?>
                        </div>
                        <p class="Entry_Doors_Top_des">
                            <?php echo get_post_meta( get_the_ID(), 'all_brands_metabox1_des', true ); ?>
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
                        
                        <h2 class="WDHW_title entDr_main"><?php echo get_post_meta( get_the_ID(), 'all_brands_metabox1_post_heading', true ); ?></h2>
                        <p class="entDr_sub"><?php echo get_post_meta( get_the_ID(), 'all_brands_metabox1_post_sub_headin', true ); ?></p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Heading Part End -->

        <?php 
            $brands_meta = get_post_meta( get_the_ID(), '_cmb2_repeat_group_all_brands', true );
            
            $v = 'left';
            $layout = 'left';
            
            if($brands_meta){
            foreach( $brands_meta as $all_brands ){
                if( $v == $layout ){
        ?>
        
        <!-- Left Logo Start -->
        <section class="entry_waudena_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 entry_left_image_wrapper">
                        <div class="brand_enBxwrp">
                            <a href="<?php echo $all_brands['all_brands_metabox2_logo_link']; ?>" target="_blank">
                                <img class="img-responsive all_brand_img" src="<?php echo $all_brands['all_brands_metabox2_logo']; ?>" alt="Image" title="Image">
                            </a>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <p class="brnd_title_hdin">
                            <?php echo $all_brands['all_brands_metabox2_text']; ?>
                        </p>
                        <p class="brnd_des_box">
                            <?php echo $all_brands['all_brands_metabox2_des']; ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Left Logo End -->

        <?php $layout = 'right'; } else{ ?>

        <!-- Right Logo Start -->
        <section class="entry_waudena_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 col-md-push-9 entry_left_image_wrapper">
                        <div class="brand_enBxwrp">
                            <a href="<?php echo $all_brands['all_brands_metabox2_logo_link']; ?>" target="_blank">
                                <img class="img-responsive all_brand_img" src="<?php echo $all_brands['all_brands_metabox2_logo']; ?>" alt="Image" title="Image">
                            </a>
                        </div>
                    </div>
                    <div class="col-md-9 col-md-pull-3">
                        <p class="brnd_title_hdin">
                            <?php echo $all_brands['all_brands_metabox2_text']; ?>
                        </p>
                        <p class="brnd_des_box">
                            <?php echo $all_brands['all_brands_metabox2_des']; ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Right Logo End -->

        <?php $layout = 'left'; } } } ?>
        
        <!-- REQUEST A FREE IN-HOME ESTIMATE Start -->
        <section class="request_form_section entry_frm_sec">
            <div class="container">
                <div class="request_form_wrapper wow fadeInLeft">
                    <div class="request_form_text">
                        <hr>
                        <h3><?php echo get_post_meta( get_the_ID(), 'all_brands_metabox3_header', true ); ?></h3>
                        <hr>
                        <p>
                            <?php echo get_post_meta( get_the_ID(), 'all_brands_metabox3_des', true ); ?>
                        </p>
                    </div>
                    
                        <?php echo do_shortcode(get_post_meta( get_the_ID(), 'all_brands_metabox3_shortcode', true )); ?>
                    
                </div>
            </div>
        </section>
        <!-- REQUEST A FREE IN-HOME ESTIMATE End -->


<?php get_footer(); ?>
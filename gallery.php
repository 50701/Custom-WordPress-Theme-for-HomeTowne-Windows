<?php 
/*
    Template Name: Gallery Page
*/
?>

<?php get_header(); ?>

        <!-- First Part Start -->
        <section class="subHeader_part" style="<?php $a = get_post_meta( get_the_ID(), 'gallery_background_image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-attachment: fixed; background-size:100% auto; background-position: center;"; } ?>">
            <div class="subHeader_overlay">
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12">
                            <h1><?php the_title(); ?></h1>
                            
                            <?php
                                if ( function_exists('yoast_breadcrumb') ) {
                                yoast_breadcrumb('
                                <p id="hmt_breadcrumbs">','</p>
                                ');
                                }
                            ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- First Part End -->

        <!-- Second Part Start -->
        <section class="gallery2nd_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="opg_hedin">
                            <h2 class="WDHW_title"><?php echo get_post_meta( get_the_ID(), 'gallery_heading', true ); ?></h2>
                        </div>
                        <ul class="sorting_btns">
                            <li data-filter="*" class="current">ALL</li>
                            <?php 
                                $btns = get_post_meta( get_the_ID(), 'gallery_repeat_group_button', true );
                                
                                if($btns){
                                foreach($btns as $gallery_btn){
                                    if( isset($gallery_btn['gallery_button']) && !empty($gallery_btn['gallery_button']) ){
                                        $btn_id = strtolower(trim($gallery_btn['gallery_button_id']));
                            ?>
                            
                            <li data-filter=".<?php echo $btn_id; ?>"><?php echo $gallery_btn['gallery_button']; ?></li>
                            
                            <?php } } } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!-- Second Part End -->
        
        <!-- Third Part Start -->
        <section class="gallery3rd_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 wow zoomIn">
                        <div class="grid sorting_elements_wrapper">
                            <div class="grid-sizer"></div>
                            
                            <?php 
                                $images_data = get_post_meta( get_the_ID(), 'gallery_repeat_group_image', true );
                            
                                if($images_data){
                                foreach($images_data as $gallery_images){
                                    if( isset($gallery_images['gallery_all_images']) && !empty($gallery_images['gallery_all_images']) ){
                                        $img_id = strtolower(trim($gallery_images['gallery_image_id']));
                                        $x = explode(",", $img_id);
                                        $y = implode(" ", $x);
                            ?>
                            
                            <div class="grid-item <?php echo $y; ?>">
                                <div class="filter_wsx">
                                    <a class="fancybox pointerFix" href="<?php echo $gallery_images['gallery_all_images']; ?>" title="<?php echo $gallery_images['gallery_image_caption']; ?>">
                                        <img src="<?php echo $gallery_images['gallery_all_images']; ?>" alt="Image" title="Image">
                                    </a>
                                    <div class="filter_element_overly">
                                        <div class="filter_element_ft">
                                            <div class="filter_element_vof">
                                                <div class="fev_elmnt">
                                                    <a class="fancybox" href="<?php echo $gallery_images['gallery_all_images']; ?>" title="<?php echo $gallery_images['gallery_image_caption']; ?>">
                                                        <span class="fltr_elmnt_txt"><?php echo $gallery_images['gallery_image_caption']; ?></span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <?php } } } ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Third Part End -->
        

<?php get_footer(); ?>
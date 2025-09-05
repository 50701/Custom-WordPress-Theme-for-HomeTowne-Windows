<?php 
/*
    Template Name: Contact Page
*/
?>

<?php get_header(); ?>

        <!-- First Part Start -->
        <section class="subHeader_part" style="<?php $a = get_post_meta( get_the_ID(), 'contact_page_background_image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-attachment: fixed; background-size:100% auto; background-position: center;"; } ?>">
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
        <section class="contact_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-md-5">
                        
                        <div class="send_us_msg">
                            <?php echo get_post_meta( get_the_ID(), 'contact_page_heading', true ); ?>
                        </div>
                        
                        <?php echo do_shortcode(get_post_meta( get_the_ID(), 'contact_page_shortcode', true )); ?>
                        
                    </div>
                </div>
            </div>
            <div class="contact_map">
                <div id="hmt_map"></div>
                <div class="contact_address_section">
                    <?php echo get_post_meta( get_the_ID(), 'contact-address-text', true ); ?>
                </div>
            </div>
        </section>
        <!-- Second Part End -->
        
        


<?php get_footer(); ?>
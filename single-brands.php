<?php get_header(); ?>

        <!-- First Part Start -->
        <section class="subHeader_part" style="<?php $a = get_post_meta( get_the_ID(), 'hometowne-difference_background_image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-attachment: fixed; background-size:100% auto; background-position: center;"; } ?>">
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
        <section class="about_2ndSection">
            <div class="container">
                <div class="row">
                    <div class="col-md-9 about_2ndSection_des single_brand">
                        <h2>
                            <img class="img-responsive" src="<?php echo get_post_meta( get_the_ID(), '_myprefix_our_brands-image', true ); ?>" alt="LOGO" title="<?php the_title(); ?>">
                        </h2>
                        <p>
                            <?php the_content(); ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Second Part End -->


<?php get_footer(); ?>
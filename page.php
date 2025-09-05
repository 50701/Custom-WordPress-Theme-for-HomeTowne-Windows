<?php get_header(); ?>

<div class="container">
    <div class="row">
        <div class="col-xs-12">
            <div class="main_body_content">
                
            <?php while ( have_posts() ) : the_post(); ?>
                
                <?php
                    if ( function_exists('yoast_breadcrumb') ) {
                    yoast_breadcrumb('
                    <p id="hmt_breadcrumbs_two">','</p>
                    ');
                    }
                ?>
            
                <h1 class="title"><?php the_title(); ?></h1>
                
                
                <?php if( get_the_post_thumbnail() ) : ?>
                <?php 
                    $thumbnail_meta = get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); 
                    $img_title = get_post( get_post_thumbnail_id() )->post_title;
                ?>
                    <div class="featured_img">
                        <img src="<?php the_post_thumbnail_url(); ?>" alt="<?php echo $thumbnail_meta; ?>" title="<?php echo $img_title; ?>" />
                    </div>
                <?php endif; ?>
                    
                
                <div class="content"><?php the_content(); ?></div>
            
            <?php endwhile; ?>
                
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
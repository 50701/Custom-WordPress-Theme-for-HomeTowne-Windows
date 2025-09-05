<?php get_header(); ?>

<div class="container">
    <div class="row">
        <div class="col-xs-12">
            <div class="main_body_content">
                
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            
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
            
            <?php endwhile; else: ?>
                <h1 class="er_title">It seems we can&rsquo;t find what you&rsquo;re looking for.</h1>
                <p class="er_msg">
                    Perhaps you can return <a href="<?php bloginfo('url'); ?>">back</a> to the sites homepage see you can find what you are looking for
                </p>
            <?php endif; ?>
                
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
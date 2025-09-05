<?php get_header(); ?>

<div class="container">
    <div class="row single_content_wrapper">
        <div class="col-md-9">
            <div class="single_content_left">
                
            <?php while ( have_posts() ) : the_post(); ?>
                
                <?php
                    if ( function_exists('yoast_breadcrumb') ) {
                    yoast_breadcrumb('
                    <p id="hmt_breadcrumbs_three">','</p>
                    ');
                    }
                ?>
                
                <?php if( get_the_post_thumbnail() ) : ?>
                <?php 
                    $thumbnail_meta = get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); 
                    $img_title = get_post( get_post_thumbnail_id() )->post_title;
                ?>
                    <div class="featured_img">
                        <img src="<?php the_post_thumbnail_url(); ?>" alt="<?php echo $thumbnail_meta; ?>" title="<?php echo $img_title; ?>" />
                    </div>
                <?php endif; ?>
            
                <h1 class="title">
                    <?php the_title(); ?>
                </h1>
                <div class="post_info">
                    Posted at <?php the_time(); ?> <?php echo date('Y'); ?> in <?php the_category( ', ' ); ?> by <?php the_author_posts_link(); ?> <a href="<?php comments_link(); ?>"><?php comments_number(); ?></a>                       
                </div>
                <div class="content"><?php the_content(); ?></div>
            
            <?php endwhile; ?>
                
            <div class="tags"><?php the_tags( 'Tags: ', ', ', '' ); ?></div>
                
            <?php 
                // If comments are open or we have at least one comment, load up the comment template.
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;
            ?>
                
            </div>
        </div>
        
        <?php get_sidebar(); ?>
        
    </div>
</div>

<?php get_footer(); ?>
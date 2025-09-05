<?php get_header(); ?>

<section class="blog_post_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <div class="blog_body_content"> 
                    
                    <h1 class="arch_titl_al"><?php the_archive_title(); ?></h1>
                    <?php
                        if ( function_exists('yoast_breadcrumb') ) {
                        yoast_breadcrumb('
                        <p id="hmt_breadcrumbs_three">','</p>
                        ');
                        }
                    ?>

                    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                        <!-- Checking is there any featured image -->
                        <?php if( get_the_post_thumbnail() ) : ?>
                        <?php 
                            $thumbnail_meta = get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); 
                            $img_title = get_post( get_post_thumbnail_id() )->post_title;
                        ?>
                        <div class="row blog_post_cnt">
                            <div class="col-md-6 left">
                                <div class="featured_img">
                                    <img src="<?php the_post_thumbnail_url(); ?>" alt="<?php echo $thumbnail_meta; ?>" title="<?php echo $img_title; ?>" />
                                </div>
                            </div>
                            <div class="col-md-6 right">
                                <div class="f_cont">
                                    <h2>
                                        <a href="<?php the_permalink(); ?>" class="title">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>
                                    <div class="post_info">
                                        Posted at <?php the_time(); ?> <?php echo date('Y'); ?> in <?php the_category( ', ' ); ?> by <?php the_author_posts_link(); ?> <a href="<?php comments_link(); ?>"><?php comments_number(); ?></a>                       
                                    </div>
                                    <div class="content"><?php the_excerpt(); ?></div>
                                    <a class="read_more" href="<?php the_permalink(); ?>">Read More</a>
                                </div>
                            </div>
                        </div>
                    
                        <?php else: ?>
                    
                        <div class="row blog_post_cnt blog_post_without_F_image">
                            <div class="col-xs-12 wf_pad">
                                <div class="inner_wf_img">
                                    <h2>
                                        <a href="<?php the_permalink(); ?>" class="title">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>
                                    <div class="post_info">
                                        Posted at <?php the_time(); ?> <?php echo date('Y'); ?> in <?php the_category( ', ' ); ?> by <?php the_author_posts_link(); ?> <a href="<?php comments_link(); ?>"><?php comments_number(); ?></a>                       
                                    </div>
                                    <div class="content"><?php the_excerpt(); ?></div>
                                    <a class="read_more" href="<?php the_permalink(); ?>">Read More</a>
                                </div>
                            </div>
                        </div>
                    
                        <?php endif; ?>



                    <?php endwhile; ?>
                    
                    <!-- Pagination -->
                    <?php
                        global $wp_query;
                        $big = 999999999; // need an unlikely integer
                        echo paginate_links( array(
                            'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
                            'format' => '?paged=%#%',
                            'current' => max( 1, get_query_var('paged') ),
                            'total' => $wp_query->max_num_pages,
                            'show_all' => false,
                            'end_size' => 2,
                            'mid_size' => 3,
                            'prev_next' => true,
                            'prev_text' => 'Prev',
                            'next_text' => 'Next',
                            'type' => 'list'
                        ) );
                    ?>

                    <?php else: ?>
                        <h1>No Posts Found...</h1>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
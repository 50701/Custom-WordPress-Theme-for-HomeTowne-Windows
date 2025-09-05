        <!-- Fiberglass Double Hung Windows Start -->
        <section class="hmt_WDHW_section">
            <div class="hmt_WDHW_wrapper">
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12">
                            <h2 class="WDHW_title">
                                <?php echo get_post_meta( get_the_ID(), '_myprefix_window_style_5th_header', true ); ?>
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12">
                            <div>
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs hmt_WDHW_tabs3" role="tablist">
                                    <?php echo do_shortcode(get_post_meta( get_the_ID(), '_myprefix_window_style_5th_tabs', true )); ?>
                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content">
                                    
                                    <?php
                                        //accesing variable values from shortcode
                                        global $hmt_x, $hmt_y;
                                    
                                        if( isset($hmt_x) && isset($hmt_y) ){
                                            $hmt_z = array_combine($hmt_x, $hmt_y);
                                            $hmt_active_tab = array_search("active", $hmt_z);
                                        }
                                   
                                        unset($GLOBALS['hmt_x'], $GLOBALS['hmt_y']);
                                    
                                        $args = array( 'post_type' => 'tabs', 'category_name' => 'fiberglass-material', 'posts_per_page' => -1 );
                                        $the_query = new WP_Query( $args ); 

                                        if ( $the_query->have_posts() ) : while ( $the_query->have_posts() ) : $the_query->the_post();
                                    ?>
                                    <div role="tabpanel" class="tab-pane fade <?php if( $hmt_active_tab == get_post_meta( get_the_ID(), '_myprefix_tab_id', true ) ){ echo "active in"; } ?>" id="<?php echo get_post_meta( get_the_ID(), '_myprefix_tab_id', true ); ?>">
                                        <div class="row">
                                            <div class="col-md-4 hmt_TabInnerleft <?php if( $hmt_active_tab == get_post_meta( get_the_ID(), '_myprefix_tab_id', true ) ){ echo "wow fadeInLeft"; } ?>">
                                                <img src="<?php the_post_thumbnail_url(); ?>" alt="Image" title="Image" />
                                            </div>
                                            <div class="col-md-8 hmt_TabInnerRight <?php if( $hmt_active_tab == get_post_meta( get_the_ID(), '_myprefix_tab_id', true ) ){ echo "wow fadeInRight"; } ?>">
                                                <h3>
                                                    <?php the_title(); ?>
                                                </h3>
                                                <p>
                                                    <?php the_content(); ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; endif; wp_reset_postdata(); ?>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Fiberglass Double Hung Windows End -->
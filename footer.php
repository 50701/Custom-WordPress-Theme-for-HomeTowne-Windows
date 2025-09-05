        <!-- Footer Start -->
        <section class="hmt_footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="footer_box_one">
                            <?php if( dynamic_sidebar('footer-1') ); ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="footer_box_two">
                            <?php if( dynamic_sidebar('footer-2') ); ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="footer_box_three">
                            <?php if( dynamic_sidebar('footer-3') ); ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Footer End -->
        
        <!-- Copyright Start -->
        <section class="hmt_Copyright_section">
            <div class="container">
                <p class="All_Rights_Reserved">
                    <?php echo get_theme_mod('copyright-text-setting'); ?> | Website Created by <a href="#" target="_blank" class="Stiltz_Media_Management">Stiltz Media Management</a>
                </p>
            </div>
        </section>
        <!-- Copyright End -->
        
        <a href="#0" class="cd-top">Top</a>

        <?php wp_footer(); ?>

    </body>
</html>
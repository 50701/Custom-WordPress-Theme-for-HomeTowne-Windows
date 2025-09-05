<!doctype html>
<html class="no-js" lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>
            <?php wp_title( '|', true, 'right' ) ?>
            <?php bloginfo('name'); ?>
        </title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="apple-touch-icon" href="apple-touch-icon.png">
        <!-- Place favicon.ico in the root directory -->

        <?php wp_head(); ?>
        
    </head>
    <body>
        <!--[if lt IE 8]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
        <![endif]-->

        <!-- Site Content here -->
        
        <!-- REQUEST AN IN-HOME CONSULTATION Start -->
        <section class="Top_Header">
            <div class="container">
                <p class="consultation_number">
                    <?php echo get_theme_mod('top-bar-setting'); ?>
                </p>
            </div>
        </section>
        <!-- REQUEST AN IN-HOME CONSULTATION End -->

        <!-- Navigation Start -->
        <section class="hmt_navigation">
            <nav class="navbar navbar-default">
                <div class="container">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <a class="navbar-brand" href="<?php bloginfo('url'); ?>">
                            <?php 
                                $custom_logo_id = get_theme_mod( 'custom_logo' );
                                $image = wp_get_attachment_image_src( $custom_logo_id , 'full' );
                            
                                if(isset($image[0])):
                            ?>
                            
                            <img src="<?php echo $image[0]; ?>" alt="HomeTowne" title="HomeTowne Windows and Doors, INC">
                            
                            <?php else: ?>
                            
                            <p class="Site-Title"><?php bloginfo('name'); ?></p>
                            <p class="Site-Tagline"><?php bloginfo('description'); ?></p>
                            
                            <?php endif; ?>
                        </a>
                    </div>

                    <!-- nav links -->
                    <?php
                        wp_nav_menu( array(
                            'menu'              => 'primary',
                            'theme_location'    => 'primary',
                            'depth'             => 2,
                            'container'         => 'div',
                            'container_class'   => 'collapse navbar-collapse hmt_nav',
                            'container_id'      => 'bs-example-navbar-collapse-1',
                            'menu_class'        => 'nav navbar-nav navbar-left hmt_nav_2_link',
                            'fallback_cb'       => 'wp_bootstrap_navwalker::fallback',
                            'walker'            => new wp_bootstrap_navwalker())
                        );
                    ?>
                    <!-- /.navbar-collapse -->
                </div><!-- /.container-fluid -->
            </nav>
        </section>
        <!-- Navigation End -->
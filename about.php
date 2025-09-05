<?php 
/*
    Template Name: About Page
*/
?>

<?php get_header(); ?>

        <!-- First Part Start -->
        <section class="subHeader_part" style="<?php $a = get_post_meta( get_the_ID(), 'about_background_image', true ); if(!empty($a)){ echo "background: url($a); background-repeat: no-repeat; background-attachment: fixed; background-size:100% auto; background-position: center;"; } ?>">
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
            <div class="about_2ndSection_img_wrapper wow slideInLeft" style="<?php $b = get_post_meta( get_the_ID(), 'about_image', true ); if(!empty($b)){ echo "background: url($b); background-repeat: no-repeat; background-size: cover; background-position: left;"; } ?>"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-md-offset-6 about_2ndSection_des wow slideInRight">
                        <h2><?php echo get_post_meta( get_the_ID(), 'about_heading', true ); ?></h2>
                        <p>
                            <?php echo get_post_meta( get_the_ID(), 'about_des', true ); ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Second Part End -->
        
        <!-- Third Part Start -->
        <section class="about_3rdSection">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 employee_headin">
                        <h3><?php echo get_post_meta( get_the_ID(), 'about_employee_heading', true ); ?></h3>
                        <p><?php echo get_post_meta( get_the_ID(), 'about_employee_sub_heading', true ); ?></p>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row wow zoomIn">
                    <div class="col-xs-12 all_empl">
                        
                            <?php 
                                $employeeData = get_post_meta( get_the_ID(), '_cmb2_repeat_group_about', true );
                                
                                if($employeeData){
                                foreach($employeeData as $employee){
                                    
                                    if( isset($employee['about_employee_image']) && !empty($employee['about_employee_image']) ){
                            ?>
                            
                            <div class="individual_empl">
                                <div class="emp_wrp">
                                    <div class="employee_pic">
                                        <img class="img-responsive" src="<?php echo $employee['about_employee_image']; ?>" alt="Image" title="Image">
                                    </div>
                                    <div class="employee_des">
                                        <h3><?php echo $employee['about_employee_name']; ?></h3>
                                        <p class="lead"><?php echo $employee['about_employee_lead']; ?></h3></p>
                                        <div class="small-border"></div>
                                        <p class="bio"><?php echo $employee['about_employee_bio']; ?></h3></p>
                                        <div class="social">
                                            
                                            <?php if( isset($employee['about_employee_facebook']) && !empty($employee['about_employee_facebook']) ){ ?>
                                            <a href="<?php echo $employee['about_employee_facebook']; ?>" target="_blank">
                                                <i class="fa fa-facebook" aria-hidden="true"></i>
                                            </a>
                                            <?php } ?>
                                            
                                            <?php if( isset($employee['about_employee_twitter']) && !empty($employee['about_employee_twitter']) ){ ?>
                                            <a href="<?php echo $employee['about_employee_twitter']; ?>" target="_blank">
                                                <i class="fa fa-twitter" aria-hidden="true"></i>
                                            </a>
                                            <?php } ?>
                                            
                                            <?php if( isset($employee['about_employee_googlePlus']) && !empty($employee['about_employee_googlePlus']) ){ ?>
                                            <a href="<?php echo $employee['about_employee_googlePlus']; ?>" target="_blank">
                                                <i class="fa fa-google-plus" aria-hidden="true"></i>
                                            </a>
                                            <?php } ?>
                                            
                                            <?php if( isset($employee['about_employee_skype']) && !empty($employee['about_employee_skype']) ){ ?>
                                            <a href="<?php echo $employee['about_employee_skype']; ?>" target="_blank">
                                                <i class="fa fa-skype" aria-hidden="true"></i>
                                            </a>
                                            <?php } ?>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <?php } } } ?>
                            
                            
                        
                    </div>
                </div>
            </div>
        </section>
        <!-- Third Part End -->

<?php get_footer(); ?>
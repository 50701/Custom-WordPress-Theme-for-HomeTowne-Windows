<?php 
//ShortCode for Left Start 
function widgets_content_left() { ob_start(); ?>

<a href="<?php echo get_theme_mod('footer1_link-setting'); ?>" class="hm_consultation_cntct_btn">
<?php echo get_theme_mod('footer1_text-setting'); ?>
</a>

<?php $cont = ob_get_clean(); return $cont; }

add_shortcode('contact', 'widgets_content_left');
//ShortCode for Left End

//Short Code for Right Start
function widgets_content_right() { ob_start();
                                  
?>

<a href="<?php echo get_theme_mod('footer3-facebook-setting'); ?>" class="hmt_social_icon">
    <i class="fa fa-facebook" aria-hidden="true"></i>
</a>
<a href="<?php echo get_theme_mod('footer3-twitter-setting'); ?>" class="hmt_social_icon">
    <i class="fa fa-twitter" aria-hidden="true"></i>
</a>
<a href="<?php echo get_theme_mod('footer3-gplus-setting'); ?>" class="hmt_social_icon">
    <i class="fa fa-google-plus" aria-hidden="true"></i>
</a>
<a href="<?php echo get_theme_mod('footer3-youtube-setting'); ?>" class="hmt_social_icon">
    <i class="fa fa-youtube-play" aria-hidden="true"></i>
</a>

<?php $social = ob_get_clean(); return $social; }

add_shortcode('social', 'widgets_content_right');
//Short Code for Right End


//Tab Button Start
function tab_button($atts, $content) {
    
    $tab_act = shortcode_atts(array(
        'id' => '',
        'class' => '',
    ), $atts);
    
    global $hmt_x, $hmt_y;
    $hmt_x[] = $tab_act['id'];
    $hmt_y[] = strtolower( $tab_act['class'] );
    
    ob_start();
?>

<li role="presentation" class="<?php echo $tab_act['class']; ?>">
    <a href="#<?php echo $tab_act['id']; ?>" aria-controls="<?php echo $tab_act['id']; ?>" role="tab" data-toggle="tab">
        <?php echo $content; ?>
    </a>
</li>

<?php
    $tab_btn = ob_get_clean(); 
    return $tab_btn;
}
echo add_shortcode('tab', 'tab_button');
//Tab Button End
?>
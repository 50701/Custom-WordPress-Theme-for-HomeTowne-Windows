<?php

function mytheme_customize_register( $wp_customize )
{
    //Top Bar Text
   $wp_customize->add_section('top-bar', array(
        'title'    => 'Top Bar Text',
        'priority' => 20,
    ));
    
    $wp_customize->add_setting('top-bar-setting', array(
        'default'     => '',
        'transport'   => 'refresh',
    ));
 
    $wp_customize->add_control('top-bar-control', array(
        'label'      => 'Update Top Bar Text',
        'description' => 'example: REQUEST AN IN-HOME CONSULTATION! (414) 329 1200',
        'section'    => 'top-bar',
        'settings'   => 'top-bar-setting',
        'type'       => 'text',
    ));
    
    //Copyright Text
    $wp_customize->add_section('copyright-text', array(
        'title'    => 'Copyright',
        'priority' => 170,
    ));
    
    $wp_customize->add_setting('copyright-text-setting', array(
        'default'     => '',
        'transport'   => 'refresh',
    ));
 
    $wp_customize->add_control('copyright-text-control', array(
        'label'      => 'Update Copyright Text',
        'description' => 'example: © 2016 HomeTowne Windows and Doors. All Rights Reserved',
        'section'    => 'copyright-text',
        'settings'   => 'copyright-text-setting',
        'type'       => 'text',
    ));
    
    //Adding Panel for Footer Section
    $wp_customize->add_panel( 'footer-panel', array(
        'title' => __( 'Footer' ),
        'priority' => 160, // Mixed with top-level-section hierarchy.
    ) );
    
    //Footer1
    $wp_customize->add_section('footer1-section', array(
        'title'    => 'Footer Left',
        'panel' => 'footer-panel',
        'priority' => 50,
    ));
    
    $wp_customize->add_setting('footer1_text-setting', array(
        'default'     => '',
        'transport'   => 'refresh',
    ));
 
    $wp_customize->add_control('footer1_text-control', array(
        'label'      => 'Button Text',
        'description' => 'example: CONTACT',
        'section'    => 'footer1-section',
        'settings'   => 'footer1_text-setting',
        'type'       => 'text',
    ));
    
    $wp_customize->add_setting('footer1_link-setting', array(
        'default'     => '',
        'transport'   => 'refresh',
    ));
 
    $wp_customize->add_control('footer1_link-control', array(
        'label'      => 'Link',
        'section'    => 'footer1-section',
        'settings'   => 'footer1_link-setting',
        'type'       => 'url',
    ));
    
    
    
    //Footer3
    $wp_customize->add_section('footer3-section', array(
        'title'    => 'Footer Right',
        'panel' => 'footer-panel',
        'priority' => 70,
    ));
    
    $wp_customize->add_setting('footer3-facebook-setting', array(
        'default'     => '',
        'transport'   => 'refresh',
    ));
    
    $wp_customize->add_control('footer3-facebook-control', array(
        'label'      => 'Facebook Url',
        'section'    => 'footer3-section',
        'settings'   => 'footer3-facebook-setting',
        'type'       => 'url',
    ));
    
    $wp_customize->add_setting('footer3-twitter-setting', array(
        'default'     => '',
        'transport'   => 'refresh',
    ));
    
    $wp_customize->add_control('footer3-twitter-control', array(
        'label'      => 'Twitter Url',
        'section'    => 'footer3-section',
        'settings'   => 'footer3-twitter-setting',
        'type'       => 'url',
    ));
    
    $wp_customize->add_setting('footer3-gplus-setting', array(
        'default'     => '',
        'transport'   => 'refresh',
    ));
    
    $wp_customize->add_control('footer3-gplus-control', array(
        'label'      => 'Google+ Url',
        'section'    => 'footer3-section',
        'settings'   => 'footer3-gplus-setting',
        'type'       => 'url',
    ));
    
    $wp_customize->add_setting('footer3-youtube-setting', array(
        'default'     => '',
        'transport'   => 'refresh',
    ));
    
    $wp_customize->add_control('footer3-youtube-control', array(
        'label'      => 'Youtube Url',
        'section'    => 'footer3-section',
        'settings'   => 'footer3-youtube-setting',
        'type'       => 'url',
    ));
    
    
    //Adding Panel for Google Map
    $wp_customize->add_panel( 'gmap-panel', array(
        'title' => __( 'Google Map' ),
        'priority' => 150, // Mixed with top-level-section hierarchy.
    ) );
    
    //Latitude and Longitude
    $wp_customize->add_section('latitude-longitude-section', array(
        'title'    => 'Latitude & Longitude',
        'panel' => 'gmap-panel',
        'priority' => 50,
    ));
    
    $wp_customize->add_setting('latitude-setting', array(
        'default'     => '42.992005',
        'transport'   => 'refresh',
    ));
 
    $wp_customize->add_control('latitude-control', array(
        'label'      => 'latitude',
        'description' => '',
        'section'    => 'latitude-longitude-section',
        'settings'   => 'latitude-setting',
        'type'       => 'number',
    ));
    
    $wp_customize->add_setting('longitude-setting', array(
        'default'     => '-88.114611',
        'transport'   => 'refresh',
    ));
 
    $wp_customize->add_control('longitude-control', array(
        'label'      => 'longitude',
        'section'    => 'latitude-longitude-section',
        'settings'   => 'longitude-setting',
        'type'       => 'number',
    ));


    //Map Pointer Text
    $wp_customize->add_section('map-pointer-section', array(
        'title'    => 'Pointer Text',
        'panel' => 'gmap-panel',
        'priority' => 60,
    ));
    
    $wp_customize->add_setting('pointer-heading-setting', array(
        'default'     => '',
        'transport'   => 'refresh',
    ));
 
    $wp_customize->add_control('pointer-heading-control', array(
        'label'      => 'Header',
        'description' => '',
        'section'    => 'map-pointer-section',
        'settings'   => 'pointer-heading-setting',
        'type'       => 'text',
    ));
    
    $wp_customize->add_setting('pointer-info-setting', array(
        'default'     => '',
        'transport'   => 'refresh',
    ));
 
    $wp_customize->add_control('pointer-info-control', array(
        'label'      => 'Text',
        'section'    => 'map-pointer-section',
        'settings'   => 'pointer-info-setting',
        'type'       => 'textarea',
    ));
    
}
add_action( 'customize_register', 'mytheme_customize_register' );






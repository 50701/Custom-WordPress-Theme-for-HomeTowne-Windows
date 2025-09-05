<?php

add_action( 'cmb2_admin_init', 'cmb2_metaboxes' );
/**
 * Define the metabox and field configurations.
 */
function cmb2_metaboxes() {

    // Start with an underscore to hide fields from custom fields list
    $prefix = '_myprefix_';

    /************************************
     * Slider metabox (Custom Post Type)
     ***********************************/
    $slider = new_cmb2_box( array(
        'id'            => 'slider_metabox',
        'title'         => __( 'Sliders', 'cmb2' ),
        'object_types'  => array( 'slider', ), // Post type
        'context'       => 'normal',
        'priority'      => 'high',
        'show_names'    => true, // Show field names on the left
        // 'cmb_styles' => false, // false to disable the CMB stylesheet
        // 'closed'     => true, // Keep the metabox closed by default
    ) );

    // Image 
    $slider->add_field( array(
        'name'       => __( 'Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(height 510px)</b>', 'cmb2' ),
        'id'         => $prefix . 'slider-image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats', 
    ) );

    // Heading
    $slider->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'slider-heading',
        'type' => 'text',
    ) );
    
    // Description
    $slider->add_field( array(
        'name' => __( 'Short Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'slider-description',
        'type' => 'wysiwyg',
    ) );
    
    // Button Text
    $slider->add_field( array(
        'name' => __( 'Button Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Read More, Learn More)</b>', 'cmb2' ),
        'id'   => $prefix . 'slider-btn-text',
        'default' => '',
        'type' => 'text',
    ) );

    // Button Link
    $slider->add_field( array(
        'name' => __( 'Button Link', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'slider-link',
        'type' => 'text_url',
    ) );

    /**********************************
     * Home Page metabox
     *********************************/
    $hometowne = new_cmb2_box( array(
        'id'           => 'hometowne-metabox',
        'title'        => 'The HomeTowne Difference',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'home-page.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Heading
    $hometowne->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'hometowne-heading',
        'type' => 'text',
    ) );
    
    // Description
    $hometowne->add_field( array(
        'name' => __( 'Short Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'hometowne-description',
        'type' => 'wysiwyg',
    ) );
    
    // Button Text1
    $hometowne->add_field( array(
        'name' => __( 'Button1 Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: MEET OUR TEAM)</b>', 'cmb2' ),
        'id'   => $prefix . 'hometowne-btn-text1',
        'default' => '',
        'type' => 'text',
    ) );

    // Button Link1
    $hometowne->add_field( array(
        'name' => __( 'Button1 Link', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'hometowne-link1',
        'type' => 'text_url',
    ) );
    
    // Button Text2
    $hometowne->add_field( array(
        'name' => __( 'CALL TODAY!', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: CALL TODAY! (414) 329-1200)</b>', 'cmb2' ),
        'id'   => $prefix . 'hometowne-btn-text2',
        'default' => '',
        'type' => 'text',
    ) );

    // Button Link2
    $hometowne->add_field( array(
        'name' => __( 'Phone Number', 'cmb2' ),
        'desc' => __( 'Enter a Phone Number <b>(example: 414-329-1200)</b>', 'cmb2' ),
        'id'   => $prefix . 'hometowne-link2',
        'type' => 'text',
        'attributes' => array(
            'pattern' => '\d{3}[\-]\d{3}[\-]\d{4}',
    ),
    ) );
    
    // Gallery Metabox *************************************
    $homepage_gallery = new_cmb2_box( array(
        'id'           => 'homepage_gallery-metabox',
        'title'        => 'Gallery',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'home-page.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Text1
    $homepage_gallery->add_field( array(
        'name' => __( 'Text1', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: WINDOWS)</b>', 'cmb2' ),
        'id'   => $prefix . 'homepage_gallery-text1',
        'default' => '',
        'type' => 'text',
    ) );
    
    // Text1 Link
    $homepage_gallery->add_field( array(
        'name' => __( 'Text1 Link', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'homepage_gallery-link1',
        'type' => 'text_url',
    ) );
    
    // Image1
    $homepage_gallery->add_field( array(
        'name'       => __( 'Image1', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 730px, Height 730px)</b>', 'cmb2' ),
        'id'         => $prefix . 'homepage_gallery-image1',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats', 
    ) );
    
    // Text2
    $homepage_gallery->add_field( array(
        'name' => __( 'Text2', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: DOORS)</b>', 'cmb2' ),
        'id'   => $prefix . 'homepage_gallery-text2',
        'default' => '',
        'type' => 'text',
    ) );
    
    // Text2 Link
    $homepage_gallery->add_field( array(
        'name' => __( 'Text2 Link', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'homepage_gallery-link2',
        'type' => 'text_url',
    ) );
    
    // Image2
    $homepage_gallery->add_field( array(
        'name'       => __( 'Image2', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 350px, Height 350px)</b>', 'cmb2' ),
        'id'         => $prefix . 'homepage_gallery-image2',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats', 
    ) );
    
    // Text3
    $homepage_gallery->add_field( array(
        'name' => __( 'Text3', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: EXTERIORS)</b>', 'cmb2' ),
        'id'   => $prefix . 'homepage_gallery-text3',
        'default' => '',
        'type' => 'text',
    ) );
    
    // Text3 Link
    $homepage_gallery->add_field( array(
        'name' => __( 'Text3 Link', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'homepage_gallery-link3',
        'type' => 'text_url',
    ) );
    
    // Image3
    $homepage_gallery->add_field( array(
        'name'       => __( 'Image3', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 350px, Height 350px)</b>', 'cmb2' ),
        'id'         => $prefix . 'homepage_gallery-image3',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats', 
    ) );
    
    // Our Brands (Heading + Background Image) *************************************
    $our_brands_hb = new_cmb2_box( array(
        'id'           => 'our_brands_hb-metabox',
        'title'        => 'Our Brands',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'home-page.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Heading
    $our_brands_hb->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'our_brands_hb-heading',
        'type' => 'text',
    ) );
    
    // Background Image 
    $our_brands_hb->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => $prefix . 'our_brands_hb-image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Testimonials  (Heading + Background Image) *************************************
    $testimonial_hm = new_cmb2_box( array(
        'id'           => 'testimonial_hm-metabox',
        'title'        => 'Testimonials',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'home-page.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Heading
    $testimonial_hm->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'testimonial_hm-heading',
        'type' => 'text',
    ) );
    
    // Background Image 
    $testimonial_hm->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => $prefix . 'testimonial_hm-image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Address ************************************* 
    $address = new_cmb2_box( array(
        'id'           => 'address-metabox',
        'title'        => 'Visit Our Showroom!',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'home-page.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Full Address Text
    $address->add_field( array(
        'name' => __( 'Address', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'address-text',
        'default' => '',
        'type' => 'wysiwyg',
    ) );
    
    /**********************************************
     * Our Brands metabox  (Custom Post Type)
     *********************************************/
    $our_brands = new_cmb2_box( array(
        'id'            => 'our_brands_metabox',
        'title'         => __( 'Our Brands', 'cmb2' ),
        'object_types'  => array( 'brands', ), // Post type
        'context'       => 'normal',
        'priority'      => 'high',
        'show_names'    => true, // Show field names on the left
        // 'cmb_styles' => false, // false to disable the CMB stylesheet
        // 'closed'     => true, // Keep the metabox closed by default
    ) );
    
    // Image
    $our_brands->add_field( array(
        'name'       => __( 'Brand Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 208px, Height 150px)</b>', 'cmb2' ),
        'id'         => $prefix . 'our_brands-image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    /**********************************************
     * Testimonials metabox  (Custom Post Type)
     *********************************************/
    $testimonial_cs = new_cmb2_box( array(
        'id'            => 'testimonial_cs_metabox',
        'title'         => __( 'Testimonials', 'cmb2' ),
        'object_types'  => array( 'testimonial', ), // Post type
        'context'       => 'normal',
        'priority'      => 'high',
        'show_names'    => true, // Show field names on the left
        // 'cmb_styles' => false, // false to disable the CMB stylesheet
        // 'closed'     => true, // Keep the metabox closed by default
    ) );
    
    // Testimonial Text
    $testimonial_cs->add_field( array(
        'name' => __( 'Testimonial Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'testimonial_cs-description',
        'type' => 'wysiwyg',
    ) );
    
    /**********************************
     * Products --> Windows metabox
     *********************************/
    //Top Part ***********************************
    $products_windows = new_cmb2_box( array(
        'id'           => 'products-windows-metabox',
        'title'        => 'Choose Your Window Style',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'products.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Background Image
    $products_windows->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => $prefix . 'products_windows-bg_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Heading
    $products_windows->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'products_windows-heading',
        'type' => 'text',
    ) );
    
    // Description Text
    $products_windows->add_field( array(
        'name' => __( 'Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'products_windows-description',
        'type' => 'wysiwyg',
    ) );
    
    // Image1
    $products_windows->add_field( array(
        'name'       => __( 'Image1', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 155px, Height 220px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_windows-image1',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image1 Heading
    $products_windows->add_field( array(
        'name' => __( 'Image1 Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Double Hung)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_windows-Image1_heading',
        'type' => 'text',
    ) );
    
    // Image1 Heading URL
    $products_windows->add_field( array(
        'name' => __( 'Image1 Heading URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows-Image1_Heading_URL',
        'type' => 'text_url',
    ) );
    
    // Image2
    $products_windows->add_field( array(
        'name'       => __( 'Image2', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 152px, Height 110px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_windows-image2',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image2 Heading
    $products_windows->add_field( array(
        'name' => __( 'Image2 Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Bay/Bow Windows)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_windows-Image2_heading',
        'type' => 'text',
    ) );
    
    // Image2 Heading URL
    $products_windows->add_field( array(
        'name' => __( 'Image2 Heading URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows-Image2_Heading_URL',
        'type' => 'text_url',
    ) );
    
    // Image3
    $products_windows->add_field( array(
        'name'       => __( 'Image3', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 153px, Height 101px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_windows-image3',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image3 Heading
    $products_windows->add_field( array(
        'name' => __( 'Image3 Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Sliders/Gliders)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_windows-Image3_heading',
        'type' => 'text',
    ) );
    
    // Image3 Heading URL
    $products_windows->add_field( array(
        'name' => __( 'Image3 Heading URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows-Image3_Heading_URL',
        'type' => 'text_url',
    ) );
    
    // Image4
    $products_windows->add_field( array(
        'name'       => __( 'Image4', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 151px, Height 80px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_windows-image4',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image4 Heading
    $products_windows->add_field( array(
        'name' => __( 'Image4 Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Specialty Windows)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_windows-Image4_heading',
        'type' => 'text',
    ) );
    
    // Image4 Heading URL
    $products_windows->add_field( array(
        'name' => __( 'Image4 Heading URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows-Image4_Heading_URL',
        'type' => 'text_url',
    ) );
    
    // Image5
    $products_windows->add_field( array(
        'name'       => __( 'Image5', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 117px, Height 242px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_windows-image5',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image5 Heading
    $products_windows->add_field( array(
        'name' => __( 'Image5 Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Casement/Awning)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_windows-Image5_heading',
        'type' => 'text',
    ) );
    
    // Image5 Heading URL
    $products_windows->add_field( array(
        'name' => __( 'Image5 Heading URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows-Image5_Heading_URL',
        'type' => 'text_url',
    ) );
    
    //Choose Your Frame Material  *****************************
    $products_windows1 = new_cmb2_box( array(
        'id'           => 'products-windows1-metabox',
        'title'        => 'Choose Your Frame Material',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'products.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Heading
    $products_windows1->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'products_windows1-heading',
        'type' => 'text',
    ) );
    
    // Image1
    $products_windows1->add_field( array(
        'name'       => __( 'Image1', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 148px, Height 192px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_windows1-image1',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image1 Text
    $products_windows1->add_field( array(
        'name' => __( 'Image1 Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Wood)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_windows1-Image1_text',
        'type' => 'text',
    ) );
    
    /*
    // Image1 URL
    $products_windows1->add_field( array(
        'name' => __( 'Image1 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows1-Image1_URL',
        'type' => 'text_url',
    ) );
    */
    
    // Image2
    $products_windows1->add_field( array(
        'name'       => __( 'Image2', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 148px, Height 192px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_windows1-image2',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image2 Text
    $products_windows1->add_field( array(
        'name' => __( 'Image2 Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Vinyl)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_windows1-Image2_text',
        'type' => 'text',
    ) );
    
    /*
    // Image2 URL
    $products_windows1->add_field( array(
        'name' => __( 'Image2 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows1-Image2_URL',
        'type' => 'text_url',
    ) );
    */
    
    // Image3
    $products_windows1->add_field( array(
        'name'       => __( 'Image3', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 148px, Height 192px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_windows1-image3',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image3 Text
    $products_windows1->add_field( array(
        'name' => __( 'Image3 Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Fiberglass)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_windows1-Image3_text',
        'type' => 'text',
    ) );
    
    /*
    // Image3 URL
    $products_windows1->add_field( array(
        'name' => __( 'Image3 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows1-Image3_URL',
        'type' => 'text_url',
    ) );
    */
    
    //Choose your Brand  *****************************
    $products_windows2 = new_cmb2_box( array(
        'id'           => 'products-windows2-metabox',
        'title'        => 'Choose your Brand',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'products.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Heading
    $products_windows2->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'products_windows2-heading',
        'type' => 'text',
    ) );
    
    // Image1
    $products_windows2->add_field( array(
        'name'       => __( 'Image1', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 91px, Height 109px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_windows2-image1',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image1 URL
    $products_windows2->add_field( array(
        'name' => __( 'Image1 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows2-Image1_URL',
        'type' => 'text_url',
    ) );
    
    // Image2
    $products_windows2->add_field( array(
        'name'       => __( 'Image2', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 91px, Height 91px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_windows2-image2',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image2 URL
    $products_windows2->add_field( array(
        'name' => __( 'Image2 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows2-Image2_URL',
        'type' => 'text_url',
    ) );
    
    // Image3
    $products_windows2->add_field( array(
        'name'       => __( 'Image3', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 162px, Height 54px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_windows2-image3',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image3 URL
    $products_windows2->add_field( array(
        'name' => __( 'Image3 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows2-Image3_URL',
        'type' => 'text_url',
    ) );
    
    // Image4
    $products_windows2->add_field( array(
        'name'       => __( 'Image4', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 147px, Height 63px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_windows2-image4',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image4 URL
    $products_windows2->add_field( array(
        'name' => __( 'Image4 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows2-Image4_URL',
        'type' => 'text_url',
    ) );
    
    // Image5
    $products_windows2->add_field( array(
        'name'       => __( 'Image5', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 164px, Height 63px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_windows2-image5',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image5 URL
    $products_windows2->add_field( array(
        'name' => __( 'Image5 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows2-Image5_URL',
        'type' => 'text_url',
    ) );
    
    // View More
    $products_windows2->add_field( array(
        'name' => __( 'View More Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'products_windows2-ViewMoreTxt',
        'type' => 'text',
    ) );
    
    // View More URL
    $products_windows2->add_field( array(
        'name' => __( 'View More URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_windows2-ViewMore_URL',
        'type' => 'text_url',
    ) );
    
    // Testimonials  (Heading + Background Image) *************************************
    $testimonial_products = new_cmb2_box( array(
        'id'           => 'testimonial_products-metabox',
        'title'        => 'Testimonials',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'products.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Heading
    $testimonial_products->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'testimonial_products-heading',
        'type' => 'text',
    ) );
    
    // Background Image 
    $testimonial_products->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => $prefix . 'testimonial_products-image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    /**********************************
     * window style template
     *********************************/
    // 1st part  *****************************
    $window_style_1st = new_cmb2_box( array(
        'id'           => 'window_style_1st_metabox',
        'title'        => 'Double Hung Windows',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'window-style-template.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Background Image
    $window_style_1st->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => $prefix . 'window_style_1st_bg_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Heading Text
    $window_style_1st->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'window_style_1st_heading',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // Description
    $window_style_1st->add_field( array(
        'name' => __( 'Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'window_style_1st_description',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // 2nd part  *****************************
    $window_style_2nd = new_cmb2_box( array(
        'id'           => 'window_style_2nd_metabox',
        'title'        => 'Wood / Vinyl / Fiberglass',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'window-style-template.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Button1 Text
    $window_style_2nd->add_field( array(
        'name' => __( 'Button1 Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'window_style_2nd_btn1_text',
        'type' => 'text',
    ) );
    
    // Button1 Type
    $window_style_2nd->add_field( array(
    'name'             => 'Button1 Type',
    'desc'             => 'Select an option',
    'id'               => 'window_style_2nd_btn1_type',
    'type'             => 'select',
    'default'          => '',
    'options'          => array(
        'wood' => __( 'Wood', 'cmb2' ),
        'vinyl'   => __( 'Vinyl', 'cmb2' ),
        'fiberglass'     => __( 'Fiberglass', 'cmb2' ),
    ),
    ) );
    
    // Button2 Text
    $window_style_2nd->add_field( array(
        'name' => __( 'Button2 Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'window_style_2nd_btn2_text',
        'type' => 'text',
    ) );
    
    // Button2 Type
    $window_style_2nd->add_field( array(
    'name'             => 'Button2 Type',
    'desc'             => 'Select an option',
    'id'               => 'window_style_2nd_btn2_type',
    'type'             => 'select',
    'default'          => '',
    'options'          => array(
        'wood' => __( 'Wood', 'cmb2' ),
        'vinyl'   => __( 'Vinyl', 'cmb2' ),
        'fiberglass'     => __( 'Fiberglass', 'cmb2' ),
    ),
    ) );
    
    // Button3 Text
    $window_style_2nd->add_field( array(
        'name' => __( 'Button3 Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'window_style_2nd_btn3_text',
        'type' => 'text',
    ) );
    
    // Button3 Type
    $window_style_2nd->add_field( array(
    'name'             => 'Button3 Type',
    'desc'             => 'Select an option',
    'id'               => 'window_style_2nd_btn3_type',
    'type'             => 'select',
    'default'          => '',
    'options'          => array(
        'wood' => __( 'Wood', 'cmb2' ),
        'vinyl'   => __( 'Vinyl', 'cmb2' ),
        'fiberglass'     => __( 'Fiberglass', 'cmb2' ),
    ),
    ) );
    
    // Right Side Image
    $window_style_2nd->add_field( array(
        'name'       => __( 'Right Side Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => $prefix . 'window_style_2nd_right_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // 3rd part  *****************************
    $window_style_3rd = new_cmb2_box( array(
        'id'           => 'window_style_3rd_metabox',
        'title'        => 'Tab Section - Wooden Double Hung Windows',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'window-style-template.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Tab Section
    $window_style_3rd->add_field( array(
        'name'        => 'Tab section',
        'id'          => $prefix . 'tab_section_wood',
        'type'        => 'text',
        'attributes'  => array(
            'readonly' => 'readonly',
            'value'    => 'wood',
    ),
    ) );
    
    // Header
    $window_style_3rd->add_field( array(
        'name' => __( 'Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Wooden Double Hung Windows)</b>', 'cmb2' ),
        'id'   => $prefix . 'window_style_3rd_header',
        'type' => 'text',
    ) );
    
    // Tabs
    $window_style_3rd->add_field( array(
        'name' => __( 'Tabs', 'cmb2' ),
        'desc' => __( 'Shortcode: <b>[tab id=""][/tab]</b> <br> Note: You Must Place one "Active class" to the Tab <br> <b>class="active"</b>', 'cmb2' ),
        'id'   => $prefix . 'window_style_3rd_tabs',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // 4th part  *****************************
    $window_style_4th = new_cmb2_box( array(
        'id'           => 'window_style_4th_metabox',
        'title'        => 'Tab Section - Vinyl Double Hung Windows',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'window-style-template.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Tab Section
    $window_style_4th->add_field( array(
        'name'        => 'Tab section',
        'id'          => $prefix . 'tab_section_vinyl',
        'type'        => 'text',
        'attributes'  => array(
            'readonly' => 'readonly',
            'value'    => 'vinyl',
    ),
    ) );
    
    // Header
    $window_style_4th->add_field( array(
        'name' => __( 'Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Vinyl Double Hung Windows)</b>', 'cmb2' ),
        'id'   => $prefix . 'window_style_4th_header',
        'type' => 'text',
    ) );
    
    // Tabs
    $window_style_4th->add_field( array(
        'name' => __( 'Tabs', 'cmb2' ),
        'desc' => __( 'Shortcode: <b>[tab id=""][/tab]</b> <br> Note: You Must Place one "Active class" to the Tab <br> <b>class="active"</b>', 'cmb2' ),
        'id'   => $prefix . 'window_style_4th_tabs',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // 5th part  *****************************
    $window_style_5th = new_cmb2_box( array(
        'id'           => 'window_style_5th_metabox',
        'title'        => 'Tab Section - Fiberglass Double Hung Windows',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'window-style-template.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Tab Section
    $window_style_5th->add_field( array(
        'name'        => 'Tab section',
        'id'          => $prefix . 'tab_section_fiberglass',
        'type'        => 'text',
        'attributes'  => array(
            'readonly' => 'readonly',
            'value'    => 'fiberglass',
    ),
    ) );
    
    // Header
    $window_style_5th->add_field( array(
        'name' => __( 'Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Fiberglass Double Hung Windows)</b>', 'cmb2' ),
        'id'   => $prefix . 'window_style_5th_header',
        'type' => 'text',
    ) );
    
    // Tabs
    $window_style_5th->add_field( array(
        'name' => __( 'Tabs', 'cmb2' ),
        'desc' => __( 'Shortcode: <b>[tab id=""][/tab]</b> <br> Note: You Must Place one "Active class" to the Tab <br> <b>class="active"</b>', 'cmb2' ),
        'id'   => $prefix . 'window_style_5th_tabs',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // 6th part  *****************************
    $window_style_6th = new_cmb2_box( array(
        'id'           => 'window_style_6th_metabox',
        'title'        => 'REQUEST A FREE IN-HOME ESTIMATE',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'window-style-template.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Header
    $window_style_6th->add_field( array(
        'name' => __( 'Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'window_style_6th_header',
        'type' => 'text',
    ) );
    
    // Description
    $window_style_6th->add_field( array(
        'name' => __( 'Some Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'window_style_6th_des',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // Form ShortCode
    $window_style_6th->add_field( array(
        'name' => __( 'Form Shortcode', 'cmb2' ),
        'desc' => __( 'Type your Shortcode Here', 'cmb2' ),
        'id'   => $prefix . 'window_style_6th_shortcode',
        'type' => 'text',
    ) );
    
    /**********************************************
     * Tab ID metabox  (Custom Post Type)
     *********************************************/
    $tab_id = new_cmb2_box( array(
        'id'            => 'tab_id_metabox',
        'title'         => __( 'Tab ID', 'cmb2' ),
        'object_types'  => array( 'tabs', ), // Post type
        'context'       => 'normal',
        'priority'      => 'high',
        'show_names'    => true, // Show field names on the left
        // 'cmb_styles' => false, // false to disable the CMB stylesheet
        // 'closed'     => true, // Keep the metabox closed by default
    ) );
    
    // ID
    $tab_id->add_field( array(
        'name' => __( 'ID', 'cmb2' ),
        'desc' => __( '<b>Note: An id name cannot start with a number!</b>', 'cmb2' ),
        'id'   => $prefix . 'tab_id',
        'type' => 'text',
    ) );
    

    /**********************************
     * Products --> Doors metabox
     *********************************/
    //Top Part ***********************************
    $products_doors = new_cmb2_box( array(
        'id'           => 'products-doors-metabox',
        'title'        => 'Choose Your Door Type',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'doors.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Background Image
    $products_doors->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => $prefix . 'products_doors-bg_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Heading
    $products_doors->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'products_doors-heading',
        'type' => 'text',
    ) );
    
    // Description Text
    $products_doors->add_field( array(
        'name' => __( 'Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'products_doors-description',
        'type' => 'wysiwyg',
    ) );
    
    // Image1
    $products_doors->add_field( array(
        'name'       => __( 'Image1', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 170px, Height 226px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_doors-image1',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image1 Heading
    $products_doors->add_field( array(
        'name' => __( 'Image1 Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Entry Doors)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_doors-Image1_heading',
        'type' => 'text',
    ) );
    
    // Image1 Heading URL
    $products_doors->add_field( array(
        'name' => __( 'Image1 Heading URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors-Image1_Heading_URL',
        'type' => 'text_url',
    ) );
    
    // Image2
    $products_doors->add_field( array(
        'name'       => __( 'Image2', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 263px, Height 232px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_doors-image2',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image2 Heading
    $products_doors->add_field( array(
        'name' => __( 'Image2 Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Patio Doors)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_doors-Image2_heading',
        'type' => 'text',
    ) );
    
    // Image2 Heading URL
    $products_doors->add_field( array(
        'name' => __( 'Image2 Heading URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors-Image2_Heading_URL',
        'type' => 'text_url',
    ) );
    
    // Image3
    $products_doors->add_field( array(
        'name'       => __( 'Image3', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 170px, Height 226px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_doors-image3',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image3 Heading
    $products_doors->add_field( array(
        'name' => __( 'Image3 Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Storm Doors)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_doors-Image3_heading',
        'type' => 'text',
    ) );
    
    // Image3 Heading URL
    $products_doors->add_field( array(
        'name' => __( 'Image3 Heading URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors-Image3_Heading_URL',
        'type' => 'text_url',
    ) );
    
    //Choose Your Frame Material  *****************************
    $products_doors1 = new_cmb2_box( array(
        'id'           => 'products-doors1-metabox',
        'title'        => 'Choose Your Frame Material',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'doors.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Heading
    $products_doors1->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'products_doors1-heading',
        'type' => 'text',
    ) );
    
    // Image1
    $products_doors1->add_field( array(
        'name'       => __( 'Image1', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 110px, Height 147px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_doors1-image1',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image1 Text
    $products_doors1->add_field( array(
        'name' => __( 'Image1 Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Wood)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_doors1-Image1_text',
        'type' => 'text',
    ) );
    
    /*
    // Image1 URL
    $products_doors1->add_field( array(
        'name' => __( 'Image1 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors1-Image1_URL',
        'type' => 'text_url',
    ) );
    */
    
    // Image2
    $products_doors1->add_field( array(
        'name'       => __( 'Image2', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 110px, Height 147px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_doors1-image2',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image2 Text
    $products_doors1->add_field( array(
        'name' => __( 'Image2 Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Vinyl)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_doors1-Image2_text',
        'type' => 'text',
    ) );
    
    /*
    // Image2 URL
    $products_doors1->add_field( array(
        'name' => __( 'Image2 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors1-Image2_URL',
        'type' => 'text_url',
    ) );
    */
    
    // Image3
    $products_doors1->add_field( array(
        'name'       => __( 'Image3', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 110px, Height 147px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_doors1-image3',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image3 Text
    $products_doors1->add_field( array(
        'name' => __( 'Image3 Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Fiberglass)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_doors1-Image3_text',
        'type' => 'text',
    ) );
    
    /*
    // Image3 URL
    $products_doors1->add_field( array(
        'name' => __( 'Image3 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors1-Image3_URL',
        'type' => 'text_url',
    ) );
    */
    
    // Image4
    $products_doors1->add_field( array(
        'name'       => __( 'Image4', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 110px, Height 147px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_doors1-image4',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image4 Text
    $products_doors1->add_field( array(
        'name' => __( 'Image4 Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Steel)</b>', 'cmb2' ),
        'id'   => $prefix . 'products_doors1-Image4_text',
        'type' => 'text',
    ) );
    
    /*
    // Image4 URL
    $products_doors1->add_field( array(
        'name' => __( 'Image4 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors1-Image4_URL',
        'type' => 'text_url',
    ) );
    */
    
    //Choose your Brand  *****************************
    $products_doors2 = new_cmb2_box( array(
        'id'           => 'products-doors2-metabox',
        'title'        => 'Choose your Brand',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'doors.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Heading
    $products_doors2->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'products_doors2-heading',
        'type' => 'text',
    ) );
    
    // Image1
    $products_doors2->add_field( array(
        'name'       => __( 'Image1', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 91px, Height 109px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_doors2-image1',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image1 URL
    $products_doors2->add_field( array(
        'name' => __( 'Image1 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors2-Image1_URL',
        'type' => 'text_url',
    ) );
    
    // Image2
    $products_doors2->add_field( array(
        'name'       => __( 'Image2', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 91px, Height 91px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_doors2-image2',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image2 URL
    $products_doors2->add_field( array(
        'name' => __( 'Image2 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors2-Image2_URL',
        'type' => 'text_url',
    ) );
    
    // Image3
    $products_doors2->add_field( array(
        'name'       => __( 'Image3', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 157px, Height 52px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_doors2-image3',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image3 URL
    $products_doors2->add_field( array(
        'name' => __( 'Image3 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors2-Image3_URL',
        'type' => 'text_url',
    ) );
    
    // Image4
    $products_doors2->add_field( array(
        'name'       => __( 'Image4', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 178px, Height 40px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_doors2-image4',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image4 URL
    $products_doors2->add_field( array(
        'name' => __( 'Image4 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors2-Image4_URL',
        'type' => 'text_url',
    ) );
    
    // Image5
    $products_doors2->add_field( array(
        'name'       => __( 'Image5', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 163px, Height 39px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_doors2-image5',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image5 URL
    $products_doors2->add_field( array(
        'name' => __( 'Image5 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors2-Image5_URL',
        'type' => 'text_url',
    ) );

    // Image6
    $products_doors2->add_field( array(
        'name'       => __( 'Image6', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width 152px, Height 41px)</b>', 'cmb2' ),
        'id'         => $prefix . 'products_doors2-image6',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image6 URL
    $products_doors2->add_field( array(
        'name' => __( 'Image6 URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors2-Image6_URL',
        'type' => 'text_url',
    ) );
    
    // View More
    $products_doors2->add_field( array(
        'name' => __( 'View More Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'products_doors2-ViewMoreTxt',
        'type' => 'text',
    ) );
    
    // View More URL
    $products_doors2->add_field( array(
        'name' => __( 'View More URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => $prefix . 'products_doors2-ViewMore_URL',
        'type' => 'text_url',
    ) );
    
    // Testimonials  (Heading + Background Image) *************************************
    $testimonial_doors = new_cmb2_box( array(
        'id'           => 'testimonial_doors-metabox',
        'title'        => 'Testimonials',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'doors.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Heading
    $testimonial_doors->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'testimonial_doors-heading',
        'type' => 'text',
    ) );
    
    // Background Image 
    $testimonial_doors->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => $prefix . 'testimonial_doors-image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    /**********************************
     * Gallery Page metabox
     *********************************/
    $gallery_page_metabox1 = new_cmb2_box( array(
		'id'           => 'gallery_page_metabox1',
		'title'        => __( 'Background Image + Header', 'cmb2' ),
		'object_types' => array( 'page', ),
        'show_on'      => array( 'key' => 'page-template', 'value' => 'gallery.php' ),
	) );
    
    // Background Image
    $gallery_page_metabox1->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL', 'cmb2' ),
        'id'         => 'gallery_background_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Header
    $gallery_page_metabox1->add_field( array(
        'name' => __( 'Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'gallery_heading',
        'type' => 'text',
    ) );
    
    $gallery_page_metabox2 = new_cmb2_box( array(
		'id'           => 'gallery_page_metabox2',
		'title'        => __( 'Buttons', 'cmb2' ),
		'object_types' => array( 'page', ),
        'show_on'      => array( 'key' => 'page-template', 'value' => 'gallery.php' ),
	) );
    
    // Group Fields
	$gallery_group_id = $gallery_page_metabox2->add_field( array(
		'id'          => 'gallery_repeat_group_button',
		'type'        => 'group',
		'description' => __( 'Add Buttons + ID', 'cmb2' ),
		'options'     => array(
			'group_title'   => __( 'Entry {#}', 'cmb2' ), // {#} gets replaced by row number
			'add_button'    => __( 'Add Another Entry', 'cmb2' ),
			'remove_button' => __( 'Remove Entry', 'cmb2' ),
			'sortable'      => true, // beta
		),
	) );
    
    // Button
    $gallery_page_metabox2->add_group_field( $gallery_group_id, array(
        'name' => __( 'Button Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'gallery_button',
        'type' => 'text',
    ) );
    
    // Button ID
    $gallery_page_metabox2->add_group_field( $gallery_group_id, array(
        'name' => __( 'ID', 'cmb2' ),
        'desc' => __( '<b>Note: An ID name cannot start with a number!</b>', 'cmb2' ),
        'id'   => 'gallery_button_id',
        'type' => 'text',
    ) );
    
    $gallery_page_metabox3 = new_cmb2_box( array(
		'id'           => 'gallery_page_metabox3',
		'title'        => __( 'Images', 'cmb2' ),
		'object_types' => array( 'page', ),
        'show_on'      => array( 'key' => 'page-template', 'value' => 'gallery.php' ),
	) );
    
    // Group Fields
	$gallery_image = $gallery_page_metabox3->add_field( array(
		'id'          => 'gallery_repeat_group_image',
		'type'        => 'group',
		'description' => __( 'Add Images + Captions + ID', 'cmb2' ),
		'options'     => array(
			'group_title'   => __( 'Entry {#}', 'cmb2' ), // {#} gets replaced by row number
			'add_button'    => __( 'Add Another Entry', 'cmb2' ),
			'remove_button' => __( 'Remove Entry', 'cmb2' ),
			'sortable'      => true, // beta
		),
	) );
    
    // Image
    $gallery_page_metabox3->add_group_field( $gallery_image, array(
        'name'       => __( 'Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL', 'cmb2' ),
        'id'         => 'gallery_all_images',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Caption
    $gallery_page_metabox3->add_group_field( $gallery_image, array(
        'name' => __( 'Caption', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'gallery_image_caption',
        'type' => 'text',
    ) );
    
    // Image ID
    $gallery_page_metabox3->add_group_field( $gallery_image, array(
        'name' => __( 'ID', 'cmb2' ),
        'desc' => __( '<b>Place Buttons ID Here. <br/>For Using Multiple Buttons ID Please use "," separator! (example: Red, Green, Blue)  </b>', 'cmb2' ),
        'id'   => 'gallery_image_id',
        'type' => 'text',
    ) );
    
    /**********************************
     * HomeTowne Difference Page metabox
     *********************************/
    $HomeTowne_Difference = new_cmb2_box( array(
		'id'           => 'HomeTowne_Difference_page',
		'title'        => __( 'HomeTowne Difference', 'cmb2' ),
		'object_types' => array( 'page', ),
        'show_on'      => array( 'key' => 'page-template', 'value' => 'hometowne-difference.php' ),
	) );
    
    // Background Image
    $HomeTowne_Difference->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL', 'cmb2' ),
        'id'         => 'hometowne-difference_background_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Header
    $HomeTowne_Difference->add_field( array(
        'name' => __( 'Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'hometowne-difference_heading',
        'type' => 'text',
    ) );
    
    // Description
    $HomeTowne_Difference->add_field( array(
        'name' => __( 'Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'hometowne-difference_des',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    /**********************************
     * Contact Page metabox
     *********************************/
    $contact_page = new_cmb2_box( array(
		'id'           => 'contact_page',
		'title'        => __( 'Contact Page', 'cmb2' ),
		'object_types' => array( 'page', ),
        'show_on'      => array( 'key' => 'page-template', 'value' => 'contact.php' ),
	) );
    
    // Background Image
    $contact_page->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL', 'cmb2' ),
        'id'         => 'contact_page_background_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Header
    $contact_page->add_field( array(
        'name' => __( 'Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'contact_page_heading',
        'type' => 'text',
    ) );
    
    // Contact Form ShortCode
    $contact_page->add_field( array(
        'name' => __( 'Contact Form ShortCode', 'cmb2' ),
        'desc' => __( 'Type your ShortCode Here', 'cmb2' ),
        'id'   => 'contact_page_shortcode',
        'type' => 'text',
    ) );
    
    // Full Address Text
    $contact_page->add_field( array(
        'name' => __( 'Address', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'contact-address-text',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    /**********************************
     * Entry Doors Page metabox
     *********************************/
    $entry_metabox1 = new_cmb2_box( array(
		'id'           => 'entry_metabox1',
		'title'        => __( 'Top Section', 'cmb2' ),
		'object_types' => array( 'page', ),
        'show_on'      => array( 'key' => 'page-template', 'value' => 'entry-doors.php' ),
	) );
    
    // Background Image
    $entry_metabox1->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL', 'cmb2' ),
        'id'         => 'entry_metabox1_background_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Heading
    $entry_metabox1->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_metabox1_headin',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // Description
    $entry_metabox1->add_field( array(
        'name' => __( 'Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_metabox1_des',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // Post Heading
    $entry_metabox1->add_field( array(
        'name' => __( 'Post Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_metabox1_post_heading',
        'type' => 'text',
    ) );
    
    // Post Sub Heading
    $entry_metabox1->add_field( array(
        'name' => __( 'Post Sub Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_metabox1_post_sub_headin',
        'type' => 'text',
    ) );
    
    // entry_metabox2 --------
    $entry_metabox2 = new_cmb2_box( array(
		'id'           => 'entry_metabox2',
		'title'        => __( 'Post Section1', 'cmb2' ),
		'object_types' => array( 'page', ),
        'show_on'      => array( 'key' => 'page-template', 'value' => 'entry-doors.php' ),
	) );
    
    // Image
    $entry_metabox2->add_field( array(
        'name'       => __( 'Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => 'entry_repeatable1_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    //Overlay Text
	$entry_metabox2->add_field( array(
		'name' => __( 'Overlay Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_repeatable1_overlay_text',
        'type' => 'text',
	) );
    
    // URL
    $entry_metabox2->add_field( array(
        'name' => __( 'URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => 'entry_repeatable1_overlay_link',
        'type' => 'text_url',
    ) );

    // Logo
    $entry_metabox2->add_field( array(
        'name'       => __( 'Logo', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => 'entry_repeatable1_logo',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Logo URL
    $entry_metabox2->add_field( array(
        'name' => __( 'Logo URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => 'entry_repeatable1_logo_link',
        'type' => 'text_url',
    ) );
    
    // Description
    $entry_metabox2->add_field( array(
        'name' => __( 'Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_repeatable1_des',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // entry_metabox3 --------
    $entry_metabox3 = new_cmb2_box( array(
		'id'           => 'entry_metabox3',
		'title'        => __( 'Post Section2', 'cmb2' ),
		'object_types' => array( 'page', ),
        'show_on'      => array( 'key' => 'page-template', 'value' => 'entry-doors.php' ),
	) );
    
    // Image
    $entry_metabox3->add_field( array(
        'name'       => __( 'Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => 'entry_repeatable2_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    //Overlay Text
	$entry_metabox3->add_field( array(
		'name' => __( 'Overlay Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_repeatable2_overlay_text',
        'type' => 'text',
	) );
    
    // URL
    $entry_metabox3->add_field( array(
        'name' => __( 'URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => 'entry_repeatable2_overlay_link',
        'type' => 'text_url',
    ) );

    //Title
    $entry_metabox3->add_field( array(
		'name' => __( 'Title', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_repeatable2_title',
        'type' => 'text',
	) );

    // Logo
    $entry_metabox3->add_field( array(
        'name'       => __( 'Logo', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => 'entry_repeatable2_logo',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Logo URL
    $entry_metabox3->add_field( array(
        'name' => __( 'Logo URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => 'entry_repeatable2_logo_link',
        'type' => 'text_url',
    ) );
    
    // Description
    $entry_metabox3->add_field( array(
        'name' => __( 'Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_repeatable2_des',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    	
    // entry_metabox4 --------
    $entry_metabox4 = new_cmb2_box( array(
		'id'           => 'entry_metabox4',
		'title'        => __( 'Post Section3', 'cmb2' ),
		'object_types' => array( 'page', ),
        'show_on'      => array( 'key' => 'page-template', 'value' => 'entry-doors.php' ),
	) );
    
    // Image
    $entry_metabox4->add_field( array(
        'name'       => __( 'Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => 'entry_repeatable3_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    //Overlay Text
	$entry_metabox4->add_field( array(
		'name' => __( 'Overlay Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_repeatable3_overlay_text',
        'type' => 'text',
	) );
    
    // URL
    $entry_metabox4->add_field( array(
        'name' => __( 'URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => 'entry_repeatable3_overlay_link',
        'type' => 'text_url',
    ) );

    // Logo
    $entry_metabox4->add_field( array(
        'name'       => __( 'Logo', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => 'entry_repeatable3_logo',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Logo URL
    $entry_metabox4->add_field( array(
        'name' => __( 'Logo URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => 'entry_repeatable3_logo_link',
        'type' => 'text_url',
    ) );
    
    // Description
    $entry_metabox4->add_field( array(
        'name' => __( 'Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_repeatable3_des',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // entry_metabox5 --------
    $entry_metabox5 = new_cmb2_box( array(
		'id'           => 'entry_metabox5',
		'title'        => __( 'Post Section4', 'cmb2' ),
		'object_types' => array( 'page', ),
        'show_on'      => array( 'key' => 'page-template', 'value' => 'entry-doors.php' ),
	) );
    
    // Image
    $entry_metabox5->add_field( array(
        'name'       => __( 'Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => 'entry_repeatable4_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    //Overlay Text
	$entry_metabox5->add_field( array(
		'name' => __( 'Overlay Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_repeatable4_overlay_text',
        'type' => 'text',
	) );
    
    // URL
    $entry_metabox5->add_field( array(
        'name' => __( 'URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => 'entry_repeatable4_overlay_link',
        'type' => 'text_url',
    ) );

    // Logo
    $entry_metabox5->add_field( array(
        'name'       => __( 'Logo', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => 'entry_repeatable4_logo',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Logo URL
    $entry_metabox5->add_field( array(
        'name' => __( 'Logo URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => 'entry_repeatable4_logo_link',
        'type' => 'text_url',
    ) );
    
    // Description
    $entry_metabox5->add_field( array(
        'name' => __( 'Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_repeatable4_des',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // Bottom Form part  *****************************
    $entry_metabox6 = new_cmb2_box( array(
        'id'           => 'entry_metabox6',
        'title'        => 'REQUEST A FREE IN-HOME ESTIMATE',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'entry-doors.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Header
    $entry_metabox6->add_field( array(
        'name' => __( 'Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_metabox6_header',
        'type' => 'text',
    ) );
    
    // Description
    $entry_metabox6->add_field( array(
        'name' => __( 'Some Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'entry_metabox6_des',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // Form ShortCode
    $entry_metabox6->add_field( array(
        'name' => __( 'Form Shortcode', 'cmb2' ),
        'desc' => __( 'Type your Shortcode Here', 'cmb2' ),
        'id'   => 'entry_metabox6_shortcode',
        'type' => 'text',
    ) );
    
    
    /**********************************
     * Patio Doors
     *********************************/
    // 1st part  *****************************
    $patio_doors_1st = new_cmb2_box( array(
        'id'           => 'patio_doors_1st_metabox',
        'title'        => 'Double Hung Windows',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'patio-doors.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Background Image
    $patio_doors_1st->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => $prefix . 'patio_doors_1st_bg_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Heading Text
    $patio_doors_1st->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'patio_doors_1st_heading',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // Description
    $patio_doors_1st->add_field( array(
        'name' => __( 'Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'patio_doors_1st_description',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // 2nd part  *****************************
    $patio_doors_2nd = new_cmb2_box( array(
        'id'           => 'patio_doors_2nd_metabox',
        'title'        => 'Hinged / Sliding',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'patio-doors.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Button1 Text
    $patio_doors_2nd->add_field( array(
        'name' => __( 'Button1 Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'patio_doors_2nd_btn1_text',
        'type' => 'text',
    ) );
    
    // Button1 Type
    $patio_doors_2nd->add_field( array(
    'name'             => 'Button1 Type',
    'desc'             => 'Select an option',
    'id'               => 'patio_doors_2nd_btn1_type',
    'type'             => 'select',
    'default'          => '',
    'options'          => array(
        'hinged' => __( 'Hinged', 'cmb2' ),
        'sliding'   => __( 'Sliding', 'cmb2' ),
    ),
    ) );
    
    // Button2 Text
    $patio_doors_2nd->add_field( array(
        'name' => __( 'Button2 Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'patio_doors_2nd_btn2_text',
        'type' => 'text',
    ) );
    
    // Button2 Type
    $patio_doors_2nd->add_field( array(
    'name'             => 'Button2 Type',
    'desc'             => 'Select an option',
    'id'               => 'patio_doors_2nd_btn2_type',
    'type'             => 'select',
    'default'          => '',
    'options'          => array(
        'hinged' => __( 'Hinged', 'cmb2' ),
        'sliding'   => __( 'Sliding', 'cmb2' ),
    ),
    ) );
    
    // 3rd part  *****************************
    $patio_doors_3rd = new_cmb2_box( array(
        'id'           => 'patio_doors_3rd_metabox',
        'title'        => 'Tab Section - Hinged',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'patio-doors.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Tab Section
    $patio_doors_3rd->add_field( array(
        'name'        => 'Tab section',
        'id'          => $prefix . 'tab_section_hinged',
        'type'        => 'text',
        'attributes'  => array(
            'readonly' => 'readonly',
            'value'    => 'hinged',
    ),
    ) );
    
    // Header
    $patio_doors_3rd->add_field( array(
        'name' => __( 'Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: French-Style Hinged Patio Doors)</b>', 'cmb2' ),
        'id'   => $prefix . 'patio_doors_3rd_header',
        'type' => 'text',
    ) );
    
    // Tabs
    $patio_doors_3rd->add_field( array(
        'name' => __( 'Tabs', 'cmb2' ),
        'desc' => __( 'Shortcode: <b>[tab id=""][/tab]</b> <br> Note: You Must Place one "Active class" to the Tab <br> <b>class="active"</b>', 'cmb2' ),
        'id'   => $prefix . 'patio_doors_3rd_tabs',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // 4th part  *****************************
    $patio_doors_4th = new_cmb2_box( array(
        'id'           => 'patio_doors_4th_metabox',
        'title'        => 'Tab Section - Sliding',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'patio-doors.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Tab Section
    $patio_doors_4th->add_field( array(
        'name'        => 'Tab section',
        'id'          => $prefix . 'tab_section_sliding',
        'type'        => 'text',
        'attributes'  => array(
            'readonly' => 'readonly',
            'value'    => 'sliding',
    ),
    ) );
    
    // Header
    $patio_doors_4th->add_field( array(
        'name' => __( 'Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here <b>(example: Sliding Glass Patio Doors)</b>', 'cmb2' ),
        'id'   => $prefix . 'patio_doors_4th_header',
        'type' => 'text',
    ) );
    
    // Tabs
    $patio_doors_4th->add_field( array(
        'name' => __( 'Tabs', 'cmb2' ),
        'desc' => __( 'Shortcode: <b>[tab id=""][/tab]</b> <br> Note: You Must Place one "Active class" to the Tab <br> <b>class="active"</b>', 'cmb2' ),
        'id'   => $prefix . 'patio_doors_4th_tabs',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // 6th part  *****************************
    $patio_doors_6th = new_cmb2_box( array(
        'id'           => 'patio_doors_6th_metabox',
        'title'        => 'REQUEST A FREE IN-HOME ESTIMATE',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'patio-doors.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Header
    $patio_doors_6th->add_field( array(
        'name' => __( 'Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'patio_doors_6th_header',
        'type' => 'text',
    ) );
    
    // Description
    $patio_doors_6th->add_field( array(
        'name' => __( 'Some Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => $prefix . 'patio_doors_6th_des',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // Form ShortCode
    $patio_doors_6th->add_field( array(
        'name' => __( 'Form Shortcode', 'cmb2' ),
        'desc' => __( 'Type your Shortcode Here', 'cmb2' ),
        'id'   => $prefix . 'patio_doors_6th_shortcode',
        'type' => 'text',
    ) );
    
    
    /**********************************
     * About Page metabox
     *********************************/
    $about_page = new_cmb2_box( array(
		'id'           => 'about_page',
		'title'        => __( 'ABOUT', 'cmb2' ),
		'object_types' => array( 'page', ),
        'show_on'      => array( 'key' => 'page-template', 'value' => 'about.php' ),
		'rows_limit'   => 3, // custom attribute to use in our JS
	) );
    
    // Background Image
    $about_page->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL', 'cmb2' ),
        'id'         => 'about_background_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Image
    $about_page->add_field( array(
        'name'       => __( 'Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL', 'cmb2' ),
        'id'         => 'about_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Header
    $about_page->add_field( array(
        'name' => __( 'Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'about_heading',
        'type' => 'text',
    ) );
    
    // Description
    $about_page->add_field( array(
        'name' => __( 'Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'about_des',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // Employee Header
    $about_page->add_field( array(
        'name' => __( 'Employee Installers', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'about_employee_heading',
        'type' => 'text',
    ) );
    
    // Employee Sub Header
    $about_page->add_field( array(
        'name' => __( 'Sub Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'about_employee_sub_heading',
        'type' => 'text',
    ) );
    
    // Group Fields
	$group_id = $about_page->add_field( array(
		'id'          => '_cmb2_repeat_group_about',
		'type'        => 'group',
		'description' => __( 'Add Employee', 'cmb2' ),
		'options'     => array(
			'group_title'   => __( 'Entry {#}', 'cmb2' ), // {#} gets replaced by row number
			'add_button'    => __( 'Add Another Entry', 'cmb2' ),
			'remove_button' => __( 'Remove Entry', 'cmb2' ),
			'sortable'      => true, // beta
		),
	) );
    
    // Image
    $about_page->add_group_field( $group_id, array(
        'name'       => __( 'Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL. <b>(Width: 400px, Height: 400px)</b>', 'cmb2' ),
        'id'         => 'about_employee_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    //Name
	$about_page->add_group_field( $group_id, array(
		'name' => __( 'Name', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'about_employee_name',
        'type' => 'text',
	) );
    
    //Lead
	$about_page->add_group_field( $group_id, array(
		'name' => __( 'Lead', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'about_employee_lead',
        'type' => 'text',
	) );
    
    //Bio
	$about_page->add_group_field( $group_id, array(
		'name' => 'Small Bio',
		'desc' => 'Write a short description for this entry',
		'id'   => 'about_employee_bio',
		'type' => 'textarea_small',
	) );
    
    // Facebook URL
    $about_page->add_group_field( $group_id, array(
        'name' => __( 'Facebook URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => 'about_employee_facebook',
        'type' => 'text_url',
    ) );
    
    // Twitter URL
    $about_page->add_group_field( $group_id, array(
        'name' => __( 'Twitter URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => 'about_employee_twitter',
        'type' => 'text_url',
    ) );
    
    // Google+ URL
    $about_page->add_group_field( $group_id, array(
        'name' => __( 'Google+ URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => 'about_employee_googlePlus',
        'type' => 'text_url',
    ) );
    
    // Skype URL
    $about_page->add_group_field( $group_id, array(
        'name' => __( 'Skype URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => 'about_employee_skype',
        'type' => 'text_url',
    ) );
    
    
    /**********************************
     * All Brands Page metabox
     *********************************/
    $all_brands_metabox1 = new_cmb2_box( array(
		'id'           => 'all_brands_metabox1',
		'title'        => __( 'Top Section', 'cmb2' ),
		'object_types' => array( 'page', ),
        'show_on'      => array( 'key' => 'page-template', 'value' => 'all-brands.php' ),
	) );
    
    // Background Image
    $all_brands_metabox1->add_field( array(
        'name'       => __( 'Background Image', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL', 'cmb2' ),
        'id'         => 'all_brands_metabox1_background_image',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Heading
    $all_brands_metabox1->add_field( array(
        'name' => __( 'Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'all_brands_metabox1_headin',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // Description
    $all_brands_metabox1->add_field( array(
        'name' => __( 'Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'all_brands_metabox1_des',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // Brand Heading
    $all_brands_metabox1->add_field( array(
        'name' => __( 'Brand Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'all_brands_metabox1_post_heading',
        'type' => 'text',
    ) );
    
    // Brand Sub Heading
    $all_brands_metabox1->add_field( array(
        'name' => __( 'Brand Sub Heading', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'all_brands_metabox1_post_sub_headin',
        'type' => 'text',
    ) );
    
    // all_brands_metabox2 --------
    $all_brands_metabox2 = new_cmb2_box( array(
		'id'           => 'all_brands_metabox2',
		'title'        => __( 'Brands', 'cmb2' ),
		'object_types' => array( 'page', ),
        'show_on'      => array( 'key' => 'page-template', 'value' => 'all-brands.php' ),
	) );

    // Group Fields
	$all_brand_group = $all_brands_metabox2->add_field( array(
		'id'          => '_cmb2_repeat_group_all_brands',
		'type'        => 'group',
		'description' => __( 'Add Your Brands', 'cmb2' ),
		'options'     => array(
			'group_title'   => __( 'Entry {#}', 'cmb2' ), // {#} gets replaced by row number
			'add_button'    => __( 'Add Another Entry', 'cmb2' ),
			'remove_button' => __( 'Remove Entry', 'cmb2' ),
			'sortable'      => true, // beta
		),
	) );
    
    // Logo
    $all_brands_metabox2->add_group_field( $all_brand_group, array(
        'name'       => __( 'Logo', 'cmb2' ),
        'desc'       => __( 'Upload an image or enter a URL.', 'cmb2' ),
        'id'         => 'all_brands_metabox2_logo',
        'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats',
    ) );
    
    // Logo URL
    $all_brands_metabox2->add_group_field( $all_brand_group, array(
        'name' => __( 'Logo URL', 'cmb2' ),
        'desc' => __( 'Enter a URL', 'cmb2' ),
        'id'   => 'all_brands_metabox2_logo_link',
        'type' => 'text_url',
    ) );

    //Title
	$all_brands_metabox2->add_group_field( $all_brand_group, array(
		'name' => __( 'Title', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'all_brands_metabox2_text',
        'type' => 'text',
	) );
    
    // Description
    $all_brands_metabox2->add_group_field( $all_brand_group, array(
        'name' => __( 'Description', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'all_brands_metabox2_des',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // Bottom Form part  *****************************
    $all_brands_metabox3 = new_cmb2_box( array(
        'id'           => 'all_brands_metabox3',
        'title'        => 'REQUEST A FREE IN-HOME ESTIMATE',
        'object_types' => array( 'page' ), // post type
        'show_on'      => array( 'key' => 'page-template', 'value' => 'all-brands.php' ),
        'context'      => 'normal', //  'normal', 'advanced', or 'side'
        'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
        'show_names'   => true, // Show field names on the left
    ) );
    
    // Header
    $all_brands_metabox3->add_field( array(
        'name' => __( 'Header', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'all_brands_metabox3_header',
        'type' => 'text',
    ) );
    
    // Description
    $all_brands_metabox3->add_field( array(
        'name' => __( 'Some Text', 'cmb2' ),
        'desc' => __( 'Type your Text Here', 'cmb2' ),
        'id'   => 'all_brands_metabox3_des',
        'default' => '',
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => get_option('default_post_edit_rows', 8), // rows="..."
    ),
    ) );
    
    // Form ShortCode
    $all_brands_metabox3->add_field( array(
        'name' => __( 'Form Shortcode', 'cmb2' ),
        'desc' => __( 'Type your Shortcode Here', 'cmb2' ),
        'id'   => 'all_brands_metabox3_shortcode',
        'type' => 'text',
    ) );
                  
}

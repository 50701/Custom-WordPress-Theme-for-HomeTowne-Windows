<?php

// disable content editor for Specific page template
function hmt_disable_content_editor() {

    $post_id = $_GET['post'] ? $_GET['post'] : $_POST['post_ID'] ;

    if( !isset( $post_id ) ) return;

    $template_file = get_post_meta($post_id, '_wp_page_template', true);

    if ( 
        ($template_file == 'home-page.php') || 
        ($template_file == 'products.php') || 
        ($template_file == 'window-style-template.php') || 
        ($template_file == 'doors.php') || 
        ($template_file == 'about.php') || 
        ($template_file == 'gallery.php') || 
        ($template_file == 'hometowne-difference.php') || 
        ($template_file == 'contact.php') || 
        ($template_file == 'entry-doors.php') || 
        ($template_file == 'patio-doors.php') || 
        ($template_file == 'all-brands.php')
    ) {
        remove_post_type_support( 'page', 'editor' );
    }

}
add_action( 'admin_init', 'hmt_disable_content_editor' );
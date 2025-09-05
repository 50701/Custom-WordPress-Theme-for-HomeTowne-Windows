<?php 

//Hide Visual Composer Button From Custom Page Template
function vc_hide() {
    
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
        wp_enqueue_style( 'VC-hide-custom-page', get_stylesheet_directory_uri() . '/css/VC_hide.css' );
    }
        
}
add_action('admin_enqueue_scripts', 'vc_hide');
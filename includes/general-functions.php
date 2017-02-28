<?php
/**
 *
 * 
 * @package    Auxin
 * @license    LICENSE.txt
 * @author     
 * @link       http://averta.net/phlox/
 * @copyright  (c) 2010-2017 
 */


/**
 * Get template part.
 *
 * @param mixed $slug
 * @param string $name (default: '')
 */
function auxpfo_get_template_part( $slug, $name = '' ) {
    $template = '';

    // Look in yourtheme/templates/slug-name.php
    if ( $name ) {
        $template = locate_template( array( "templates/{$slug}-{$name}.php", AUXPFO()->template_path() . "{$slug}-{$name}.php" ) );
    }

    // Get default slug-name.php
    if ( ! $template && $name && file_exists( AUXPFO()->template_path() . "{$slug}-{$name}.php" ) ) {
        $template = AUXPFO()->template_path() . "{$slug}-{$name}.php";
    }

    // If template file doesn't exist, look in yourtheme/templates/slug.php
    if ( ! $template ) {
        $template = locate_template( array( "templates/{$slug}.php", AUXPFO()->template_path() . "{$slug}.php" ) );
    }

    // Allow developers to filter template file from their plugin.
    $template = apply_filters( 'auxin_portfolio_get_template_part', $template, $slug, $name );

    if ( $template ) {
        load_template( $template, false );
    }
}


/**
 * Whether a plugin is active or not
 *
 * @param  string $plugin_basename  plugin directory name and mail file address
 * @return bool                     True if plugin is active and FALSE otherwise
 */
if( ! function_exists( 'auxin_is_plugin_active' ) ){
    function auxin_is_plugin_active( $plugin_basename ){
        include_once( ABSPATH . 'wp-admin/includes/plugin.php' );
        return is_plugin_active( $plugin_basename );
    }
}


/**
 * Generates and returns markup for like button base on features of wp_unlike plugin
 *
 * @param  array   $args            The list of setting for this element
 * @return string                   The markup for like button
 */
if( ! function_exists( 'aunin_wp_ulike_plugin_btn' ) ){

    function aunin_wp_ulike_plugin_btn( $args ){

        if( ! function_exists('wp_ulike') ){
            return;
        }

        global $post,$wp_ulike_class,$wp_user_IP;

        $get_like  = get_post_meta( $post->ID, '_liked', true );

        $defaults = array(
            'post_id'     => $post->ID,
            'get_like'    => empty( $get_like ) ? 0 : $get_like,
            'user_id'     => $wp_ulike_class->get_reutrn_id(),
            'theme_class' => wp_ulike_get_setting('wp_ulike_posts', 'theme')
        );

        $parsed_args = wp_parse_args( $args, $defaults );
        extract( $parsed_args );


        $only_registered_users = wp_ulike_get_setting( 'wp_ulike_posts', 'only_registered_users');

        if( 1 != $only_registered_users || ( 1 == $only_registered_users && is_user_logged_in() ) ){

            $data = array(
                "id"        => $post_id,                //Post ID
                "user_id"   => $user_id,          //User ID (if the user is guest, we save ip as user_id with "ip2long" function)
                "user_ip"   => $wp_user_IP,             //User IP
                "get_like"  => $get_like,               //Number Of Likes
                "method"    => 'likeThis',              //JavaScript method
                "setting"   => 'wp_ulike_posts',        //Setting Key
                "type"      => 'post',                  //Function type (post/process)
                "table"     => 'ulike',                 //posts table
                "column"    => 'post_id',               //ulike table column name
                "key"       => '_liked',                //meta key
                "cookie"    => 'liked-'                 //Cookie Name
            );

            // call wp_get_ulike function from class-ulike calss
            $counter        = $wp_ulike_class->wp_get_ulike( $data );

            $wp_ulike       = '<div id="wp-ulike-'.$post_id.'" class="wpulike '.$theme_class.'">';
            $wp_ulike       .= '<div class="counter">'.$counter.'</div>';
            $wp_ulike       .= '</div>';
            $wp_ulike       .= $wp_ulike_class->get_liked_users( $post_id,'ulike','post_id','wp_ulike_posts' );

            return $wp_ulike;
        }

    }

}

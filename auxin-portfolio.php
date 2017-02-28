<?php
/**
 * Portfolio for themes with auxin framework
 *
 * 
 * @package    Auxin
 * @license    LICENSE.txt
 * @author     
 * @link       http://averta.net/phlox/
 * @copyright  (c) 2010-2017 
 *
 * Plugin Name:       Auxin Portfolio
 * Plugin URI:        http://averta.net/phlox/
 * Description:       Showcase your works beautifully in Phlox theme
 * Version:           0.7.0
 * Author:            averta
 * Author URI:        http://averta.net
 * Text Domain:       auxin-portfolio
 * License URI:       LICENSE.txt
 * Domain Path:       /languages
 * Tested up to: 	  4.7.2
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die('No Naughty Business Please !');
}

// Abort loading if WordPress is upgrading
if ( defined( 'WP_INSTALLING' ) && WP_INSTALLING ) {
    return;
}

/*----------------------------------------------------------------------------*/


// Run the plugin only for Phlox theme
if ( ! wp_installing() || 'wp-activate.php' === $pagenow ) {
    if ( ! file_exists( get_template_directory() . '/auxin/auxin-include/auxin.php' ) ){
        return;
    }
}


// Make sure the client has PHP version 5.3 or higher, otherwise, throw a notice
function auxpfo_requirement_notice() {
    echo '<div class="error"><p>' . __( 'PHP version 5.3.0 or above is required for "Auxin Portfolio" plugin', 'auxin-portfolio' ) . '</p></div>';
}
if ( version_compare( PHP_VERSION, '5.3.0', '<' ) ) {
    add_action( 'admin_notices', 'auxpfo_requirement_notice' );
    return;
}


// Check if the theme meets the plugin requirements
function auxpfo_auxin_theme_requirement_notice() {
    if ( defined('THEME_VERSION') && version_compare( THEME_VERSION, '1.6.0', '<' ) ) {
        echo '<div class="error"><p>'.
            sprintf(
                __( 'You are using %1$s theme version %2$s. You need to update the %1$s theme to latest version in order to use %3$s plugin', 'auxin-portfolio' ),
                '<em>'. THEME_NAME_I18N .'</em>',
                '<em>'. THEME_VERSION . '</em>',
                '<em>'. __('Auxin Portfolio', 'auxin-portfolio') . '</em>'
            ).
            '</p></div>';
    }
}
add_action( 'admin_notices', 'auxpfo_auxin_theme_requirement_notice' );


/*----------------------------------------------------------------------------*/

require_once( plugin_dir_path( __FILE__ ) . 'includes/define.php' 	  );
require_once( plugin_dir_path( __FILE__ ) . 'public/class-auxpfo.php' );

// Register hooks that are fired when the plugin is activated or deactivated.
register_activation_hook  ( __FILE__, array( 'AUXPFO', 'activate'   ) );
register_deactivation_hook( __FILE__, array( 'AUXPFO', 'deactivate' ) );

/*----------------------------------------------------------------------------*/

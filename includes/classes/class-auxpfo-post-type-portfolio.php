<?php
/**
 * Add Portfolio post type and taxonomies
 *
 * 
 * @package    Auxin
 * @license    LICENSE.txt
 * @author     
 * @link       http://averta.net/phlox/
 * @copyright  (c) 2010-2017 
*/

// no direct access allowed
if ( ! defined('ABSPATH') )  exit;




/**
 * Register Portfolio post type and taxonomies
 *
 */
class Auxpfo_Post_Type_Portfolio extends Auxin_Post_Type_Base {



    function __construct() {

        $post_type = 'portfolio';

        //add_filter( 'admin_post_thumbnail_html' , array( $this, 'featured_image_instruction' ) );
        //add_filter( 'the_permalink'             , array( $this, 'posttype_permalink' ), 10, 1 );

        parent::__construct( $post_type );
    }


    /**
     * Register post type
     *
     * @return void
     */
    public function register_post_type() {

        if( ! $single_slug  = get_option( THEME_ID.'_'.$this->post_type.'_structure', '' ) )
            $single_slug    = $this->post_type; // validate single slug

        if( ! $archive_slug = get_option( THEME_ID.'_'.$this->post_type.'_archive_structure', '' ) )
            $archive_slug   = $this->post_type.'/all'; // validate archive slug


        $labels = array(
            'name'               => _x( 'Portfolios'          , '' ),
            'singular_name'      => __( 'Portfolio'           , '' ),
            'menu_name'          => _x( 'Portfolios'          , 'Admin menu name', '' ),
            'add_new'            => __( 'Add New'             , '' ),
            'all_items'          => __( 'All Portfolios'      , '' ),
            'add_new_item'       => __( 'Add New Portfolio'   , '' ),
            'edit_item'          => __( 'Edit Portfolio'      , '' ),
            'new_item'           => __( 'New Portfolio'       , '' ),
            'view_item'          => __( 'View Portfolio'      , '' ),
            'search_items'       => __( 'Search Portfolios'   , '' ),
            'parent'             => __( 'Parent Portfolio'    , '' ),
            'not_found'          => __( 'No Portfolios found' , '' ),
            'not_found_in_trash' => __( 'No Portfolios found in Trash', '' )
        );

        $args = array(
            'labels'                => $labels,
            'description'           => __( 'Here you can add new portfolio to your website.', '' ),
            'public'                => true,
            'publicly_queryable'    => true,
            'exclude_from_search'   => false,
            'show_ui'               => true,
            'query_var'             => true,
            'rewrite'               => array (
                'slug'       => $single_slug,
                'with_front' => true,
                'feeds'      => true
            ),
            'capability_type'       => $this->post_type,
            'map_meta_cap'          => true,
            'hierarchical'          => false,
            'menu_position'         => 30,
            'show_in_nav_menus'     => true,
            'menu_icon'             => 'dashicons-art',
            'supports'              => array( 'title','editor','thumbnail','excerpt','page-attributes', 'revisions' ),
            'has_archive'           => $archive_slug
        );

        return register_post_type( $this->post_type, apply_filters( "auxin_register_post_type_args_{$this->post_type}", $args ) );
    }

    /**
     * Register taxonomies
     *
     * @return void
     */
    public function register_taxonomies() {


        // labels for Category of this post type
        $cat_labels = array(
            'name'              => __( 'Portfolio Categories'        , '' ),
            'singular_name'     => __( 'Portfolio Category'        , '' ),
            'all_items'         => __( 'All Portfolio Categories'  , '' ),
            'parent_item'       => __( 'Parent Portfolio Category' , '' ),
            'parent_item_colon' => __( 'Parent Portfolio Category:', '' ),
            'edit_item'         => __( 'Edit Portfolio Category'   , '' ),
            'update_item'       => __( 'Update Portfolio Category' , '' ),
            'add_new_item'      => __( 'Add New Portfolio Category', '' ),
            'new_item_name'     => __( 'New Portfolio Category'    , '' ),
            'search_items'      => __( 'Search in Portfolio Categories', '' ),
            'menu_name'         => _x( 'Categories', 'portfolio-cat admin menu name', '' )
        );

        $tax_cat_name = 'portfolio-cat';

        register_taxonomy( $tax_cat_name,
            apply_filters( "auxin_taxonomy_post_types_for_{$tax_cat_name}" , array( $this->post_type ) ),
            apply_filters( "auxin_taxonomy_args_{$tax_cat_name}"       , array(
                'hierarchical'          => true,
                'label'                 => __( 'Portfolio Categories', '' ),
                'labels'                => $cat_labels,
                'show_ui'               => true,
                'update_count_callback' => '_update_post_term_count',
                'query_var'             => true,
                'capabilities'          => array(
                    'manage_terms'      => "manage_{$this->post_type}_terms",
                    'edit_terms'        => "edit_{$this->post_type}_terms",
                    'delete_terms'      => "delete_{$this->post_type}_terms",
                    'assign_terms'      => "assign_{$this->post_type}_terms",
                ),
                'rewrite'       => array(
                    'slug'          => _x( 'portfolio-cat', 'taxonomy slug', '' ),
                    'hierarchical'  => false
                )
            ) )
        );





        // labels for Tag/Filter of this post type
        $tag_labels = array(
            'name'                       => __( 'Portfolio Tags / Filters'         , '' ),
            'singular_name'              => __( 'Portfolio Tag/Filter'             , '' ),
            'search_items'               => __( 'Search in Portfolio Tags/filters' , '' ),
            'popular_items'              => __( 'Popular Tags/filters'             , '' ),
            'all_items'                  => __( 'All Portfolio Tags/filters'       , '' ),
            'parent_item'                => __( 'Parent Portfolio Tag'             , '' ),
            'parent_item_colon'          => __( 'Parent Portfolio Tag:'            , '' ),
            'edit_item'                  => __( 'Edit Portfolio Tag/Filter'        , '' ),
            'update_item'                => __( 'Update Portfolio Tag/Filter'      , '' ),
            'add_new_item'               => __( 'Add new Portfolio Tag/Filter'     , '' ),
            'new_item_name'              => __( 'New Portfolio Tag/Filter'         , '' ),

            'separate_items_with_commas' => __( 'Separate tags with commas'   , '' ),
            'add_or_remove_items'        => __( 'Add or remove Tag/Filter'            , '' ),
            'choose_from_most_used'      => __( 'Choose from the most used tags'      , '' ),
            'menu_name'                  => _x( 'Tags ( Filters )', 'portfolio-tag admin menu name'     , '' )
        );

        $tax_tag_name = 'portfolio-tag';

        register_taxonomy( $tax_tag_name,
            apply_filters( "auxin_taxonomy_post_types_for_{$tax_tag_name}" , array( $this->post_type ) ),
            apply_filters( "auxin_taxonomy_args_{$tax_tag_name}"       , array(
                'hierarchical'          => false,
                'label'                 => __( 'Portfolio Tags/Filters', '' ),
                'labels'                => $tag_labels,
                'show_ui'               => true,
                'update_count_callback' => '_update_post_term_count',
                'query_var'             => true,
                'capabilities'          => array(
                    'manage_terms'      => "manage_{$this->post_type}_terms",
                    'edit_terms'        => "edit_{$this->post_type}_terms",
                    'delete_terms'      => "delete_{$this->post_type}_terms",
                    'assign_terms'      => "assign_{$this->post_type}_terms",
                ),
                'rewrite'       => array(
                    'slug'          => _x( 'portfolio-tag', 'taxonomy slug', '' ),
                    'hierarchical'  => false
                )
            ) )
        );

    }


    /**
     * Customizing post type list Columns
     *
     * @param  array $column  An array of column name => label
     * @return array          List of columns shown when listing posts of the post type
     */
    public function manage_edit_columns( $columns ){
        unset( $columns['title'], $columns['date'] );

        $new_columns = array(
            "cb"                => "<input type=\"checkbox\" />",
            "portfolio_image"   => _x( 'Image'              , 'Image column at portfolio edit columns', '' ),
            "title"             => _x( 'Title'              , 'Title column at portfolio edit columns', '' ),
            "cat"               => _x( 'Category / Type'    , 'Type  column at portfolio edit columns', '' ),
            "tag"               => _x( 'Tag / Filter'       , 'Tag/Filter column at portfolio edit columns', '' ),
            "release_date"      => _x( 'Release Date'       , 'Date  column at portfolio edit columns', '' )
        );

        return array_merge( $new_columns, $columns );
    }


    /**
     * Applied to the list of columns to print on the manage posts screen for current post type
     *
     * @param  array $column  An array of column name => label
     * @return array          List of columns shown when listing posts of the post type
     */
    public function manage_posttype_custom_columns( $column ){
        global $post;

        switch ( $column ) {
            case "description":
                the_excerpt();
                break;
            case "cat":
                echo get_the_term_list( $post->ID, 'portfolio-cat', '', ', ','' );
                break;
            case "tag":
                echo get_the_term_list( $post->ID, 'portfolio-tag', '', ', ','' );
                break;
            case "portfolio_image":
                echo get_the_post_thumbnail( $post, 'thumbnail' );
                break;
            case "release_date":
                echo get_post_meta( $post->ID, "release-date", true );
                break;
        }
    }


    /**
     * Add instruction to featured post
     */
    function featured_image_instruction( $content ) {
        if( $this->post_type == get_post_type() ){
            return $content .= sprintf('<p>%s</p>', __( 'This is an image that is chosen as the representative/cover image for your project.', '' ) );
        }
        return $content;
    }


    /**
     * Redirect post type single page if redirect URL is set
     */
    function posttype_permalink( $permalink ){
        global $post;

        if ( isset( $post ) && $this->post_type == get_post_type( $post->ID ) ){
            $redirect_url = get_post_meta( $post->ID, "{$this->post_type}-redirect-url", true );
            if( ! empty( $redirect_url ) )
                  return $redirect_url;
        }
        return $permalink;
    }

}

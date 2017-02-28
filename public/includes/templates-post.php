<?php

if ( ! function_exists('auxpfo_get_portfolio_config') ) {

    function auxpfo_get_portfolio_config( $post, $settings ) {
        global $aux_content_width;

        $defaults = array(
            'request_from'       => 'archive',
            'content_width'      => '',
            'upscale_image'      => true,
            'preloadable_image'  => false,
            'media_size'         => '', // large, medium, thumbnail
            'aspect_ratio'       => 1,
            'add_image_hw'       => true, // whether to add with and height attrs to image
            'image_sizes'        => array(),
            'srcset_sizes'       => array(),
            'crop'               => true
        );

        $settings = wp_parse_args( $settings, $defaults );
        extract( $settings );

        if ( empty( $media_width ) ) {
            $media_width = $aux_content_width;
        }

        $args = array(
            'show_share_btn'    => true,
            'show_like_btn'     => true,
            'show_actions'      => true,
            'show_side'         => true,
            'show_title'        => true,
            'the_media'         => '',
            'the_attach'        => '',
            'has_attach'        => false,
            'post_class'        => '',
            'media_parent_class'=> '',
            'media_class'       => '',
            'sticky_sidebar'    => false,
            'display_cat'       => true
        );

        if( empty( $post ) ){
            return $args;
        }


        // get the post media layout
        if( 'default' == $media_layout = auxin_get_post_meta( $post->ID, '_media_layout', 'default' ) ){
            $media_layout = auxin_get_option( 'portfolio_single_media_layout' );
        }

        // get side position
        if( 'default' == $side_pos = auxin_get_post_meta( $post->ID, '_side_info_pos', 'default' ) ){
            // $side_pos = is_rtl() ? 'left' : 'right';
            $side_pos = auxin_get_option( 'portfolio_single_side_pos', 'right' );
        }

        // get display_cat
        if( 'default' == $display_cat = auxin_get_post_meta( $post->ID, '_side_info_dicplay_cat', 'default' ) ){
            $display_cat = auxin_get_option( 'portfolio_single_display_category', true );
        }
        $args['display_cat'] = ( $display_cat == "yes" || $display_cat === true )? true: false;

         // get display_tag
        if( 'default' == $display_tag = auxin_get_post_meta( $post->ID, '_side_info_dicplay_tag', 'default' ) ){
            $display_tag = auxin_get_option( 'portfolio_single_display_tag', true );
        }
        $args['display_tag'] = ($display_tag == "yes" || $display_tag === true )? true: false;

        if ( 'bottom' != $side_pos ) {
            if( 'default' == $sticky_sidebar = auxin_get_post_meta( $post->ID, '_sticky_sidebar', 'default' ) ){
                $sticky_sidebar = auxin_get_option( 'portfolio_single_stcky_sidebar', false );
            }
            // sticky sidebar
            $args['sticky_sidebar'] = ($sticky_sidebar == "yes" || $display_tag === true )? true: false;
        }

        // specify the side position
        $args['post_class']  .= 'aux-side-' . $side_pos;

        switch ( $media_layout ) {
            case 'classic':
                $args['media_parent_class'] = 'aux-stack';
                $args['media_class']        = 'aux-media-frame aux-media-image';
                break;

            case 'grid':
                $args['post_class']        .= ' portfolio-grid';
                $args['media_parent_class'] = 'aux-portolio-grid gallery-columns-2';
                $args['media_class']        = 'aux-portolio-grid-column';
                break;

            case 'masonry':
            case 'land':
            case 'tile':
            default:

                break;
        }

        if( ! empty( $media_size ) ){
            if( is_array( $media_size ) ){
                $media_size['width']  = ! empty( $media_size['width' ] ) ? $media_size['width' ] : '';
                $media_size['height'] = ! empty( $media_size['height'] ) ? $media_size['height'] : '';

                $size = array( 'width' => $media_size['width'], 'height' => $media_size['height'] );
            } else {
                $size = auxin_wp_get_image_size( $media_size );
                $size = array( 'width' => $size['width'], 'height' => $size['height'] );
            }
        } else {
            $size = array( 'width' => $media_width, 'height' => $media_width * $aspect_ratio );
        }


        if ( 'archive' == $request_from ) {
            $args['has_attach'] = has_post_thumbnail( $post->ID );

            if ( $args['has_attach'] ) {
                $args['the_attach'] = auxin_get_the_post_responsive_thumbnail(
                    $post->ID,
                    array(
                        'size'         => $size,
                        'crop'         => $crop,
                        'preloadable'  => $preloadable_image,
                        'add_hw'       => $add_image_hw,
                        'image_sizes'  => $image_sizes,
                        'srcset_sizes' => $srcset_sizes,
                        'upscale'      => $upscale_image
                    )
                );
            }

            $args['the_media'] = '<div class="aux-media-frame aux-media-image">'.
                            '<a href="'.get_permalink( $post->ID ).'">'.
                                $args['the_attach'].
                            '</a>'.
                         '</div>';
        } else {
            $args['has_attach'] = ! auxin_get_post_meta( $post->ID, '_no_feature_image_in_single', 0 );

            if( $args['has_attach'] ){
                $args['the_media']  = get_the_post_thumbnail( $post->ID, 'large' );
                $args['has_attach'] = ! empty( $args['the_media'] );
            }
        }

        // Don't display post title if title bar is enable to prevent duplicated title in single page
        if( 'archive' !== $request_from && auxin_get_post_meta( $post->ID, 'aux_title_bar_show', 0 ) ) {
           $args['show_title'] = false;
        }

        // action buttons
        $args['show_share_btn'] = ( auxin_get_option( 'show_portfolio_single_share', true ) );
        $args['show_like_btn' ] = ( auxin_get_option( 'show_portfolio_single_like', true ) );
        $args['show_actions'  ] = ( auxin_get_option( 'show_portfolio_single_share_like_section', true ) );
        if( !$args['show_share_btn']  && !$args['show_like_btn'] ) {
            $args['show_actions'  ] = false;
        }

        return $args;
    }

}

/**
 * Retrieves the markup for related portfolios
 *
 * @param  array  $args The element setting
 * @return string       The final markup
 */
function auxpfo_get_portfolio_related_posts( $args = array() ){

    if( ! function_exists('auxin_get_the_related_posts') ){
        return __( 'Please activate "Auxin Elements" plugin.' );
    }

    global $post;

    // the recent posts args
    $defaults = array(
        'title'                       => auxin_get_option('portfolio_related_posts_label', __( 'Related Projects', '' ) ),
        'taxonomy_name'               => 'portfolio-cat', // the taxonomy that we intent to display in post info
        'taxonomy'                    => array( 'portfolio-cat', 'portfolio-tag' ),
        'desktop_cnum'                => auxin_get_option('portfolio_related_posts_column_number', 3 ),
        'tablet_cnum'                 => 2,
        'phone_cnum'                  => 1,
        'display_title'               => true,
        'show_info'                   => true,
        'show_date'                   => false,
        'author_or_readmore'          => '', // readmore, author, none
        'display_categories'          => auxin_get_option('portfolio_related_posts_display_taxonomies', true ),
        'max_taxonomy_num'            => 3,
        'wp_query_args'               => array(),
        'content_layout'              => 'entry-boxed', // entry-boxed
        'post_info_position'          => 'after-title',
        'image_aspect_ratio'          => 0.75,
        'preview_mode'                => auxin_get_option( 'portfolio_related_posts_preview_mode', 'grid' ),
        'grid_table_hover'            => 'bgimage-bgcolor',
        'ignore_media'                => false, // whether to ignore media for this
        'exclude'                     => '',
        'include'                     => '',
        'order_by'                    => 'menu_order date',
        'order'                       => 'desc',
        'exclude_without_media'       => 0,
        'exclude_custom_post_formats' => 0,
        'exclude_quote_link'          => 0,
        'exclude_post_formats_in'     => array(), // the list od post formats to exclude
        'display_like'                => true,
        'extra_classes'               => auxin_get_option('portfolio_related_posts_align_center', false ) ? 'aux-text-align-center': '',
        'extra_column_classes'        => '',
        'custom_el_id'                => '',
        'carousel_space'              => 30,
        'carousel_autoplay'           => false,
        'full_width'                  => false,
        'carousel_autoplay_delay'     => '2',
        'carousel_navigation'         => 'perpage',
        'carousel_navigation_control' => 'bullets',
        'carousel_loop'               => 1,
        'base_class'                  => 'aux-widget-recent-posts aux-widget-related-posts',
        'text_alignment'              => '',
        'container_start_tag'         => '<div class="container aux-fold">',
        'container_end_tag'           => '</div>'
    );

    // get snap option
    if( 'default' == $snap_related_item = auxin_get_post_meta( $post->ID, '_related_posts_snap_items', 'default' ) ) {
        $snap_related_item = auxin_get_option( 'portfolio_related_posts_snap_items', false );
    }
    $defaults['carousel_space'] = $snap_related_item = auxin_is_true( $snap_related_item )? 0: 30;

    // whether the wapper is full width or not
    // get full width option
    if( 'default' == $full_width = auxin_get_post_meta( $post->ID, '_related_posts_full_width', 'default' ) ) {
        $full_width = auxin_get_option( 'portfolio_related_posts_full_width', false );
    }
    $full_width = auxin_is_true( $full_width )? true: false;

    if( $full_width ){
         $defaults['container_start_tag']  = '<div class="container">';
    }

    // whether to snap the items (0 space between the items)
    if( $defaults['carousel_space'] === 0 ){
        $defaults['extra_column_classes'] = 'aux-no-gutter';
    }


    $args = wp_parse_args( $args, $defaults );

    // ------------------------------------------------

    return auxin_get_the_related_posts( $args );
}










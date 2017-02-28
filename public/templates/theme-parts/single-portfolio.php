<?php

while ( have_posts() ) : the_post();

    // get the post media layout
    if( 'default' == $media_layout = auxin_get_post_meta( $post->ID, '_media_layout', 'default' ) ){
    	$media_layout = auxin_get_option( 'portfolio_single_media_layout' );
    }

    auxpfo_get_template_part( 'theme-parts/entry/single', 'portfolio');


    // load the corresponding template part
	if( $media_layout === "classic" ) {
	//auxpfo_get_template_part( 'theme-parts/entry/single', 'portfolio');
	} elseif ( in_array( $media_layout, array( 'grid', 'tile', 'masonry', 'land' ) ) ) {
	//auxpfo_get_template_part( 'theme-parts/entry/single-portfolio', $media_layout );
	}

endwhile; // end of the loop.

?>

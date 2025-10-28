<?php
/**
 * Display custom byline from a post's custom-byline custom field.
 *
 * @package cf-byline
 */

/*
Plugin Name: Custom Field Byline
Plugin URI: https://github.com/cul/cf-byline
Description: Display author bylines from a post's custom field called: custom-byline
Version: 1.0.1
Author: er2576
Author URI: https://github.com/er-k/
License:     MIT
License URI: https://opensource.org/licenses/MIT
 */

add_filter( 'the_author', 'custom_byline' );
add_filter( 'get_the_author_display_name', 'custom_byline' );

/**
 * The custom_byline
 *
 * @param string $name Name(s) to credit.
 */
function custom_byline( $name ) {
	if ( in_the_loop() ) {
		$post_id = get_the_ID();

		if ( $post_id ) {
			$author = get_post_meta( $post_id, 'custom-byline', true );

			if ( $author ) {
				return esc_html( $author );
			}
		}
	}
	return $name;
}

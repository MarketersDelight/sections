<?php

/**
 * Add Post Type Filter to the Sections elements.
 *
 * @since 1.2
 */

function md_post_type_filter_element( $elements ) {
	$elements['post_type_filter'] = array(
		'title' => __( 'Post Type Filter', 'md-sections' ),
		'placeholder' => __( 'Post Type Filter', 'md-sections' ),
		'icon' => 'filter',
		'color' => '#2271b1',
		'classes' => 'col-full',
		'callback' => 'md_post_type_filter'
	);

	return $elements;
}

add_filter( 'md_archive_sections_builder_elements', 'md_post_type_filter_element' );

/**
 * Render the post type links for the term being viewed, when its taxonomy
 * is shared by several post types.
 *
 * @since 1.2
 */

function md_post_type_filter( $fields, $args ) {
	$term = get_queried_object();

	if ( ! $term instanceof WP_Term )
		return;

	$counts = md_term_type_counts( $term );

	if ( count( $counts ) < 2 )
		return;

	$all_types = array_keys( $counts );
	$all_types = apply_filters( 'md_post_type_filter_all', $all_types );
	$all_count = 0;

	foreach ( $all_types as $type )
		$all_count += $counts[$type] ?? 0;

	$term_url = get_term_link( $term );
	$current_type = $args['main_query']->query['post_type'] ?? '';
	$current_type = is_array( $current_type ) ? '' : sanitize_key( $current_type );

	include md_template( 'dropins', 'sections/post-type-filter', true );
}

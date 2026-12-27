<?php

/**
 * Add Taxonomy Filter to the Sections elements.
 *
 * @since 1.0
 */

function md_taxonomy_filter_element( $elements ) {
	$elements['taxonomy_filter'] = array(
		'title' => __( 'Taxonomy Filter', 'md-sections' ),
		'placeholder' => __( 'Taxonomy Filter', 'md-sections' ),
		'icon' => 'filter',
		'color' => '#2271b1',
		'classes' => 'col-full',
		'fields' => 'md_taxonomy_filter_fields',
		'callback' => 'md_taxonomy_filter',
		'admin_callback' => 'md_taxonomy_filter_admin_fields'
	);

	return $elements;
}

add_filter( 'md_archive_sections_builder_elements', 'md_taxonomy_filter_element' );

/**
 * Define the fields stored by a Taxonomy Filter section.
 *
 * @since 1.0
 */

function md_taxonomy_filter_fields() {
	return array(
		'taxonomy' => array(
			'type' => 'select',
			'options' => array_values( get_taxonomies() )
		),
		'taxonomy_settings' => array(
			'type' => 'checkbox',
			'options' => array( 'hide_empty' )
		),
		'all_label' => array(
			'type' => 'text'
		),
		'orderby' => array(
			'type' => 'select',
			'options' => array( 'count', 'term_id' )
		),
		'exclude' => array(
			'type' => 'text'
		)
	);
}

/**
 * Render Taxonomy Filter controls inside a builder row.
 *
 * @since 1.0
 */

function md_taxonomy_filter_admin_fields( $group, $type, $fields ) {
	$options = array();
	$post_type = $fields->screen_post_type();
	$taxonomies = get_object_taxonomies( $post_type, 'objects' );

	foreach ( $taxonomies as $taxonomy => $object )
		if ( $object->public )
			$options[$taxonomy] = $object->labels->name;

	include md_template( 'dropins', 'sections/admin/taxonomy-filter', true );
}

/**
 * Render links to a taxonomy's terms, each with its post count, after an All
 * link. A term archive lists that term's children, or its siblings when it
 * has none. A level with a single term is skipped.
 *
 * @since 1.0
 */

function md_taxonomy_filter( $fields, $args ) {
	$post_type = $args['post_type'];
	$taxonomy = md_taxonomy_filter_taxonomy( $fields['taxonomy'] ?? '', $post_type );

	if ( ! $taxonomy )
		return;

	$excluded = md_taxonomy_filter_excluded_term_ids( $taxonomy, $args['main_query'] );
	$hidden = md_parse_term_ids( $fields['exclude'] ?? '', $taxonomy );
	$hidden = array_merge( $excluded, $hidden );
	$orderby = $fields['orderby'] ?? 'name';
	$all = get_terms( array(
		'taxonomy' => $taxonomy,
		'hide_empty' => ! empty( $fields['taxonomy_settings']['hide_empty'] ),
		'pad_counts' => true,
		'exclude' => $hidden,
		'orderby' => $orderby,
		'order' => $orderby === 'count' ? 'DESC' : 'ASC'
	) );
	$queried = get_queried_object();
	$queried_id = get_queried_object_id();
	$navigation_term = null;

	if ( $queried instanceof WP_Term && $queried->taxonomy === $taxonomy ) {
		if ( wp_list_filter( $all, array( 'parent' => $queried_id ) ) )
			$navigation_term = $queried;
		elseif ( $queried->parent )
			$navigation_term = get_term( $queried->parent, $taxonomy );
	}

	$parent_id = $navigation_term ? $navigation_term->term_id : 0;
	$children = wp_list_filter( $all, array( 'parent' => $parent_id ) );
	$terms = $children;

	while ( count( $children ) === 1 ) {
		$only_term = reset( $children );
		$children = wp_list_filter( $all, array( 'parent' => $only_term->term_id ) );

		if ( $children )
			$terms = $children;
	}

	if ( ! $terms )
		return;

	if ( $navigation_term ) {
		$archive_url = get_term_link( $navigation_term );
		$active = $parent_id === $queried_id;
	}
	else {
		$archive_url = get_post_type_archive_link( $post_type );
		$active = is_post_type_archive( $post_type ) || ( is_home() && $post_type === 'post' );
	}

	$current_ids = array( $queried_id );

	if ( is_singular() )
		$current_ids = wp_get_post_terms( $queried_id, $taxonomy, array( 'fields' => 'ids' ) );

	$total = md_taxonomy_filter_count( $post_type, $taxonomy, $navigation_term, $excluded );
	$filter_type = md_taxonomy_filter_post_type( $taxonomy, $post_type );

	include md_template( 'dropins', 'sections/taxonomy-filter', true );
}

/**
 * The taxonomy a filter lists: the one chosen in its settings, else the
 * one being viewed, else the post type's first public taxonomy.
 *
 * @since 1.0
 */

function md_taxonomy_filter_taxonomy( $taxonomy, $post_type ) {
	$taxonomies = get_object_taxonomies( $post_type, 'objects' );
	$queried = get_queried_object();

	if ( isset( $taxonomies[$taxonomy] ) )
		return $taxonomy;

	if ( $queried instanceof WP_Term && isset( $taxonomies[$queried->taxonomy] ) )
		return $queried->taxonomy;

	foreach ( $taxonomies as $name => $object )
		if ( $object->public )
			return $name;

	return '';
}

/**
 * Term IDs the main archive query leaves out of a taxonomy, so the filter
 * doesn't link to terms the Loop hides.
 *
 * @since 1.0
 */

function md_taxonomy_filter_excluded_term_ids( $taxonomy, $main_query ) {
	$excluded = array();

	foreach ( (array) $main_query->get( 'tax_query' ) as $clause )
		if ( is_array( $clause ) && ( $clause['operator'] ?? '' ) === 'NOT IN' && ( $clause['taxonomy'] ?? '' ) === $taxonomy )
			$excluded = array_merge( $excluded, (array) $clause['terms'] );

	return $excluded;
}

/**
 * Count published posts in a filter's category branch, without excluded terms.
 *
 * @since 1.0
 */

function md_taxonomy_filter_count( $post_type, $taxonomy, $navigation_term, $excluded ) {
	$tax_query = array();

	if ( $navigation_term )
		$tax_query[] = array(
			'taxonomy' => $taxonomy,
			'terms' => $navigation_term->term_id
		);

	if ( $excluded )
		$tax_query[] = array(
			'taxonomy' => $taxonomy,
			'terms' => $excluded,
			'operator' => 'NOT IN'
		);

	$query = new WP_Query( array(
		'post_type' => $post_type,
		'post_status' => 'publish',
		'posts_per_page' => 1,
		'fields' => 'ids',
		'tax_query' => $tax_query
	) );

	return (int) $query->found_posts;
}

/**
 * On a shared taxonomy, the post type a filter's term links keep: the
 * archive's, or the one a term page is filtered to. Empty otherwise.
 *
 * @since 1.2
 */

function md_taxonomy_filter_post_type( $taxonomy, $post_type ) {
	$keep = '';

	if ( md_is_shared_taxonomy( $taxonomy ) ) {
		$viewed = get_query_var( 'post_type' );

		if ( is_category() || is_tag() || is_tax() )
			$keep = is_string( $viewed ) ? $viewed : '';
		elseif ( is_post_type_archive() || ( is_home() && $post_type === 'post' ) )
			$keep = $post_type;

		if ( $keep && ! in_array( $keep, md_taxonomy_post_types( $taxonomy ), true ) )
			$keep = '';
	}

	return $keep;
}

/**
 * One link in a filter, with its post count. Singles highlight their own terms
 * without marking them as the current page.
 *
 * @since 1.2
 */

function md_filter_link( $url, $label, $count, $is_active, $classes = 'taglink' ) {
	$aria = '';

	if ( $is_active ) {
		$classes .= ' active';

		if ( ! is_singular() )
			$aria = ' aria-current="page"';
	}

	return '<a href="' . esc_url( $url ) . '" class="' . esc_attr( $classes ) . '"' . $aria . '>' . esc_html( $label ) . ' <span class="small has-muted-color">' . esc_html( number_format_i18n( $count ) ) . '</span></a>';
}

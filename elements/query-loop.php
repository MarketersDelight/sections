<?php

/**
 * Add Query Loop to the Sections elements.
 *
 * @since 1.0
 */

function md_query_loop_element( $elements ) {
	$elements['query_loop'] = array(
		'title' => __( 'Query Loop', 'md-sections' ),
		'placeholder' => __( 'Loop heading...', 'md-sections' ),
		'icon' => 'list-view',
		'color' => '#3858a4',
		'classes' => 'col-full',
		'fields' => 'md_query_loop_fields',
		'callback' => 'md_query_loop',
		'admin_callback' => 'md_query_loop_admin_fields'
	);

	return $elements;
}

add_filter( 'md_archive_sections_builder_elements', 'md_query_loop_element' );

/**
 * Field definitions for Query Loop builder items.
 *
 * @since 1.0
 */

function md_query_loop_fields() {
	$data = new md_fields_data;

	return array(
		'source' => array(
			'type' => 'checkbox',
			'options' => array_keys( md_post_type_options() )
		),
		'context' => array(
			'type' => 'select',
			'options' => array( 'current', 'latest', 'related' )
		),
		'include' => array(
			'type' => 'text'
		),
		'text' => array(
			'type' => 'textarea'
		),
		'loop_type' => array(
			'type' => 'select',
			'options' => array( 'month', 'category', 'category_posts', 'post_type' )
		),
		'inherit' => array(
			'type' => 'checkbox',
			'options' => array( 'post_type_loop' )
		),
		'items' => array(
			'type' => 'number',
			'min' => -1,
			'max' => 100
		),
		'orderby' => array(
			'type' => 'select',
			'options' => array( 'date', 'title', 'modified', 'comment_count', 'menu_order' )
		),
		'order' => array(
			'type' => 'select',
			'options' => array( 'ASC', 'DESC' )
		),
		'taxonomy' => array(
			'type' => 'text'
		),
		'terms' => array(
			'type' => 'text'
		),
		'exclude_terms' => array(
			'type' => 'text'
		),
		'category_per_page' => array(
			'type' => 'number',
			'min' => -1,
			'max' => 100
		),
		'posts_per_category' => array(
			'type' => 'number',
			'min' => -1,
			'max' => 100
		),
		'category_columns' => array(
			'type' => 'number'
		),
		'category_orderby' => array(
			'type' => 'select',
			'options' => array( 'latest', 'slug', 'term_id', 'count', 'parent', 'include' )
		),
		'category_order' => array(
			'type' => 'select',
			'options' => array( 'ASC', 'DESC' )
		),
		'category' => array(
			'type' => 'checkbox',
			'options' => array( 'show_empty', 'hide_description' )
		),
		'loop' => array(
			'type' => 'text'
		),
		'columns' => array(
			'type' => 'number'
		),
		'columns_mobile' => array(
			'type' => 'number'
		),
		'layout' => array(
			'type' => 'checkbox',
			'options' => array( 'scroll', 'featured_beside' )
		),
		'featured' => array(
			'type' => 'number'
		),
		'image_ratio' => array(
			'type' => 'select',
			'options' => array( '4-3', '16-9', '3-2', '1-1' )
		),
		'featured_image_size' => array(
			'type' => 'select',
			'options' => array_merge( array( 'full' ), get_intermediate_image_sizes() )
		),
		'content' => array(
			'type' => 'select',
			'options' => array( 'excerpt', 'full', 'hide' )
		),
		'featured_image' => array(
			'type' => 'select',
			'options' => array_keys( $data->values['featured_image'] )
		),
		'featured_image_mobile' => array(
			'type' => 'select',
			'options' => array( 'beside', 'hide' )
		),
		'byline' => array(
			'type' => 'select',
			'options' => array( 'hide' )
		),
		'pagination' => array(
			'type' => 'select',
			'options' => array( 'none', 'page_numbers', 'prev_next' )
		)
	);
}

/**
 * Render the compact controls inside any MD Builder Query Loop item.
 *
 * @since 1.0
 */

function md_query_loop_admin_fields( $group, $type, $fields, $row = array() ) {
	$sources = md_post_type_options();
	$taxonomies = md_query_loop_taxonomies();

	include md_template( 'dropins', 'sections/admin/query-loop', true );
}

/**
 * Public taxonomies used by available Query Loop sources.
 *
 * @since 1.0
 */

function md_query_loop_taxonomies() {
	$options = array();
	$sources = md_post_type_options();

	foreach ( $sources as $source => $label ) {
		$taxonomies = get_object_taxonomies( $source, 'objects' );

		foreach ( $taxonomies as $name => $taxonomy )
			if ( $taxonomy->public )
				$options[$name] = $taxonomy->labels->name;
	}

	return $options;
}

/**
 * Render one independent query through the existing MD Loop function.
 *
 * @since 1.0
 */

function md_query_loop( $fields, $args ) {
	$id = $args['id'] ?: 'query_loop';
	$query = md_query_loop_query( $fields, $id );
	$loop_type = ( $fields['loop_type'] ?? '' ) ?: 'post_listing';
	$category_loop = in_array( $loop_type, array( 'category', 'category_posts' ), true );

	if ( ! $query || ( ! $query->have_posts() && $loop_type !== 'category' ) )
		return false;

	$sources = (array) $query->query['post_type'];
	$source = reset( $sources );
	$taxonomy = $fields['taxonomy'] ?? '';
	$pagination = $fields['pagination'] ?? 'none';
	$default_items = get_option( 'posts_per_page' );
	$loop_args = array(
		'post_type' => $source,
		'query' => $query,
		'loop_defaults' => array(
			'loop' => 'article',
			'columns' => 1,
			'columns_mobile' => 1,
			'posts_per_page' => $default_items,
			'orderby' => 'date',
			'order' => 'DESC',
			'featured' => 0,
			'content' => 'excerpt',
			'excerpt_length' => 55,
			'excerpt_more' => '[...]',
			'read_more' => __( 'Continue reading &rarr;', 'md-sections' ),
			'featured_image_size' => 'full',
			'remove_byline' => array(),
			'cta_x_loop' => 0
		),
		'no_pagination' => $pagination === 'none',
		'pagination_type' => $pagination,
		'pagination_arg' => 'md_loop_' . sanitize_key( $id ),
		'has_sidebar' => md_has_sidebar(),
		'skip_subcategory' => true,
		'by_category' => $category_loop ? true : null,
		'by_date' => false,
		'loop_type' => $loop_type,
		'inherit' => $fields['inherit'] ?? array(),
		'paged' => max( 1, (int) $query->get( 'paged' ) )
	);

	if ( $taxonomy )
		$loop_args['category_taxonomy'] = $taxonomy;

	if ( $category_loop ) {
		$loop_args['category_per_page'] = md_query_loop_count( $fields['category_per_page'] ?? '', $default_items );
		$loop_args['posts_per_category'] = md_query_loop_count( $fields['posts_per_category'] ?? '', $default_items );
		$loop_args['category_columns'] = max( 1, (int) ( $fields['category_columns'] ?? 1 ) );
		$loop_args['category_orderby'] = $fields['category_orderby'] ?? 'name';
		$loop_args['category_order'] = $fields['category_order'] ?? 'ASC';
		$loop_args['category'] = $fields['category'] ?? array();
		$loop_args['category_include'] = '';
		$source_taxonomies = get_object_taxonomies( $source );
		$category_taxonomy = $taxonomy ?: ( $source_taxonomies[0] ?? '' );
		$excluded = md_parse_term_ids( $fields['exclude_terms'] ?? '', $category_taxonomy );
		$loop_args['category_exclude'] = implode( ',', $excluded );

		if ( ! empty( $fields['terms'] ) )
			$loop_args['category_terms'] = $fields['terms'];
	}

	// Display settings left blank use the Query Loop defaults above

	foreach ( array( 'loop', 'columns', 'columns_mobile', 'content', 'featured_image', 'featured_image_mobile', 'featured_image_size' ) as $key )
		if ( ( $fields[$key] ?? '' ) !== '' )
			$loop_args[$key] = $fields[$key];

	$loops = md_loops();

	if ( isset( $loop_args['loop'] ) && ! isset( $loops[$loop_args['loop']] ) )
		unset( $loop_args['loop'] );

	foreach ( array( 'content', 'featured_image', 'featured_image_mobile', 'featured_image_size' ) as $key )
		if ( isset( $loop_args[$key] ) )
			$loop_args["featured_$key"] = $loop_args[$key];

	if ( ( $fields['byline'] ?? '' ) === 'hide' )
		$loop_args['remove_byline'] = $loop_args['featured_remove_byline'] = array( 'remove' => true );

	if ( $loop_type === 'post_type' )
		$loop_args['posts_per_page'] = md_query_loop_count( $fields['items'] ?? '', $default_items );

	if ( ! empty( $fields['layout']['scroll'] ) )
		$loop_args['loop_defaults']['classes'] = array( 'scroll' );

	if ( ! is_singular() && md_loop_style() === 'plain' )
		$loop_args['style'] = 'plain';

	$featured = max( 0, (int) ( $fields['featured'] ?? 0 ) );

	if ( $featured )
		$loop_args['featured'] = $featured;

	if ( $featured && ! empty( $fields['layout']['featured_beside'] ) ) {
		$loop_args['loop_defaults']['classes'] = array( 'featured-beside' );
		$loop_args['columns'] = $loop_args['columns_mobile'] = 1;
		$loop_args['style'] = 'plain';
		$loop_args['featured_featured_image'] = 'above_headline';
		$loop_args['featured_content'] = 'excerpt';
		$loop_args['featured_image'] = 'title_left';
		$loop_args['featured_image_mobile'] = 'title_left';
	}

	if ( ! empty( $fields['image_ratio'] ) )
		$loop_args['image_ratio'] = $loop_args['featured_image_ratio'] = $fields['image_ratio'];

	// A labeled loop is a <section> with its own h2 and text, so its item headings drop a level.

	$label = trim( $fields['name'] ?? '' );
	$tag = $label ? 'section' : 'div';
	$loop_args['heading_offset'] = $label ? 1 : 0;

	echo "<$tag class=\"md-query-loop md-query-loop-" . esc_attr( $source ) . '">';

	if ( $label )
		echo '<h2 class="md-query-loop-title mb-half">' . esc_html( $label ) . '</h2>';

	if ( ! empty( $fields['text'] ) )
		echo '<div class="md-query-loop-text content-width mb-single">' . wpautop( wp_kses_post( $fields['text'] ) ) . '</div>';

	md_loop( $loop_args );

	echo "</$tag>";

	return true;
}

/**
 * Create a bounded WP_Query using the selected source and page context. The
 * viewed post is taken out of the picks, since post__in ignores post__not_in.
 *
 * @since 1.0
 */

function md_query_loop_query( $fields, $id ) {

	// Check the post type and page context, and stop if either can't be used

	$context = array();
	$sources = md_query_loop_sources( $fields );
	$taxonomy = $fields['taxonomy'] ?? '';
	$include = wp_parse_id_list( $fields['include'] ?? '' );
	$include = array_filter( $include );
	$viewed = is_singular() ? get_queried_object_id() : 0;
	$picks = array_diff( $include, array( $viewed ) );

	if ( ! $include )
		$context = md_query_loop_context( $fields['context'] ?? 'current' );

	if ( $taxonomy ) {
		$in_taxonomy = array();

		foreach ( $sources as $source )
			if ( is_object_in_taxonomy( $source, $taxonomy ) )
				$in_taxonomy[] = $source;

		$sources = $in_taxonomy;
	}

	if ( ! $sources || $context === null || ( $include && ! $picks ) )
		return null;

	// Read the display mode, pagination, and sort settings

	$loop_type = ( $fields['loop_type'] ?? '' ) ?: 'post_listing';
	$pagination = $fields['pagination'] ?? 'none';
	$page_key = 'md_loop_' . sanitize_key( $id );
	$sorts = array( 'title', 'modified', 'comment_count', 'menu_order', 'rand' );
	$orderby = $fields['orderby'] ?? '';
	$paged = 1;

	if ( ! in_array( $orderby, $sorts, true ) )
		$orderby = 'date';

	if ( $pagination !== 'none' && isset( $_GET[$page_key] ) )
		$paged = absint( $_GET[$page_key] );

	// Each display mode keeps its number of items in a different setting

	$count = 'items';
	$default_count = get_option( 'posts_per_page' );

	if ( $picks )
		$default_count = count( $picks );

	if ( $loop_type === 'category' )
		$count = 'category_per_page';
	elseif ( $loop_type === 'category_posts' )
		$count = 'posts_per_category';

	// Month groups need date order, and random order can't be paginated

	if ( $loop_type === 'month' || ( $orderby === 'rand' && $pagination !== 'none' ) )
		$orderby = 'date';

	// Build the query from the settings and the current page's context

	$query = array(
		'post_type' => $sources,
		'post_status' => 'publish',
		'posts_per_page' => md_query_loop_count( $fields[$count] ?? '', $default_count ),
		'paged' => max( 1, $paged ),
		'ignore_sticky_posts' => 1
	);
	$query = array_merge( $query, $context );

	// Search results keep relevance order unless an order is chosen

	if ( ! isset( $context['s'] ) || ! empty( $fields['orderby'] ) || $loop_type === 'month' ) {
		$query['orderby'] = $orderby;
		$query['order'] = ( $fields['order'] ?? '' ) === 'ASC' ? 'ASC' : 'DESC';
	}

	if ( $picks ) {
		$query['post__in'] = $picks;

		if ( empty( $fields['orderby'] ) && $loop_type !== 'month' )
			$query['orderby'] = 'post__in';
	}

	// Limit to chosen terms (or any term in the taxonomy), then leave out excluded terms

	if ( $taxonomy ) {
		$terms = $fields['terms'] ?? '';
		$excluded = md_parse_term_ids( $fields['exclude_terms'] ?? '', $taxonomy );

		if ( $terms )
			$query['tax_query'][] = array(
				'taxonomy' => $taxonomy,
				'field' => 'term_id',
				'terms' => md_parse_term_ids( $terms, $taxonomy )
			);
		else
			$query['tax_query'][] = array(
				'taxonomy' => $taxonomy,
				'operator' => 'EXISTS'
			);

		if ( $excluded )
			$query['tax_query'][] = array(
				'taxonomy' => $taxonomy,
				'field' => 'term_id',
				'terms' => $excluded,
				'operator' => 'NOT IN'
			);
	}

	if ( $viewed )
		$query['post__not_in'] = array( $viewed );

	return new WP_Query( $query );
}

/**
 * The post types a Query Loop lists: its checked sources, or the single
 * source saved before Sections 1.1. Unknown post types are left out.
 *
 * @since 1.2
 */

function md_query_loop_sources( $fields ) {
	$source = $fields['source'] ?? '';
	$checked = is_array( $source ) ? $source : array( $source => true );
	$options = md_post_type_options();
	$sources = array();

	foreach ( $checked as $post_type => $is_checked )
		if ( $is_checked && isset( $options[$post_type] ) )
			$sources[] = $post_type;

	return $sources;
}

/**
 * Resolve the active archive filter for one secondary query.
 *
 * @since 1.0
 */

function md_query_loop_context( $context ) {
	if ( $context === 'latest' )
		return array();

	if ( $context === 'related' && is_singular() )
		return md_query_loop_related();

	if ( ! in_array( $context, array( 'current', 'related' ), true ) )
		return null;

	if ( is_author() )
		return array( 'author' => get_queried_object_id() );

	if ( is_search() )
		return array( 's' => get_query_var( 's' ) );

	if ( is_date() ) {
		$query = array( 'year' => (int) get_query_var( 'year' ) );

		if ( is_month() || is_day() )
			$query['monthnum'] = (int) get_query_var( 'monthnum' );

		if ( is_day() )
			$query['day'] = (int) get_query_var( 'day' );

		return $query;
	}

	if ( is_category() || is_tag() || is_tax() )
		return array(
			'tax_query' => array(
				array(
					'taxonomy' => get_queried_object()->taxonomy,
					'field' => 'term_id',
					'terms' => get_queried_object_id()
				)
			)
		);

	return array();
}

/**
 * Posts sharing the viewed post's first category, or null when it has none.
 *
 * @since 1.2
 */

function md_query_loop_related() {
	$result = null;
	$post_id = get_queried_object_id();
	$post_type = get_post_type( $post_id );
	$taxonomies = get_object_taxonomies( $post_type, 'objects' );

	foreach ( $taxonomies as $name => $taxonomy ) {
		if ( $result !== null || ! $taxonomy->public || ! $taxonomy->hierarchical )
			continue;

		$terms = wp_get_post_terms( $post_id, $name );

		if ( $terms )
			$result = array(
				'tax_query' => array(
					array(
						'taxonomy' => $name,
						'field' => 'term_id',
						'terms' => $terms[0]->term_id
					)
				)
			);
	}

	return $result;
}

/**
 * Resolve a Query Loop count: -1 shows all, blank or 0 uses the default, and
 * anything else is capped at 100.
 *
 * @since 1.0
 */

function md_query_loop_count( $value, $default ) {
	$value = (int) $value;

	if ( $value < 0 )
		return -1;

	return $value ? min( 100, $value ) : (int) $default;
}

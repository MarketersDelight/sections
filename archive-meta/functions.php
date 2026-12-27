<?php

/**
 * Archive Meta items, optionally limited to those a post type can use. Drop-ins
 * add their own with the md_archive_meta_items filter.
 *
 * @since 1.0
 */

function md_archive_meta_items( $post_type = null ) {
	$count_help = __( 'Use <code>{count}</code> in the text above to insert the number. The singular text is used only when the count is one.', 'md-sections' );
	$source = array(
		'type' => 'select',
		'col' => true,
		'label' => __( 'Post Type', 'md-sections' ),
		'empty_label' => __( 'This post type', 'md-sections' ),
		'options' => md_post_type_options()
	);

	$items = array(
		'post_count' => array(
			'title' => __( 'Post Count', 'md-sections' ),
			'placeholder' => __( '{count} posts', 'md-sections' ),
			'icon' => 'admin-post',
			'meta_icon' => 'file',
			'color' => '#2271b1',
			'singles' => true,
			'fields' => array(
				'source' => $source,
				'singular_name' => array(
					'type' => 'text',
					'label' => __( 'Singular Text', 'md-sections' ),
					'placeholder' => __( '{count} post', 'md-sections' ),
					'description' => $count_help
				)
			),
			'callback' => 'md_archive_meta_post_count'
		),
		'comment_count' => array(
			'title' => __( 'Comment Count', 'md-sections' ),
			'placeholder' => __( '{count} comments', 'md-sections' ),
			'icon' => 'admin-comments',
			'meta_icon' => 'chat',
			'color' => '#ff6000',
			'fields' => array(
				'singular_name' => array(
					'type' => 'text',
					'label' => __( 'Singular Text', 'md-sections' ),
					'placeholder' => __( '{count} comment', 'md-sections' ),
					'description' => $count_help
				)
			),
			'callback' => 'md_archive_meta_comment_count'
		),
		'last_added' => array(
			'title' => __( 'Last Added', 'md-sections' ),
			'placeholder' => __( 'added', 'md-sections' ),
			'icon' => 'calendar-alt',
			'meta_icon' => 'calendar',
			'color' => '#d44c3c',
			'singles' => true,
			'fields' => array(
				'source' => $source,
				'settings' => array(
					'type' => 'checkbox',
					'label' => __( 'Settings', 'md-sections' ),
					'options' => array(
						'updated' => __( 'Use the last updated date', 'md-sections' ),
						'date' => __( 'Show the date instead of how long ago', 'md-sections' )
					)
				)
			),
			'callback' => 'md_archive_meta_last_added'
		),
		'text' => array(
			'title' => __( 'Custom Text', 'md-sections' ),
			'placeholder' => __( 'Founded 2019', 'md-sections' ),
			'icon' => 'editor-textcolor',
			'color' => '#646970',
			'singles' => true,
			'description' => __( 'Type your text in the label above. Links and basic HTML work.', 'md-sections' ),
			'callback' => 'md_archive_meta_text'
		)
	);

	$items = apply_filters( 'md_archive_meta_items', $items, $post_type );

	return $post_type === null ? $items : md_builder_items_for( $items, $post_type );
}

/**
 * Emphasize the numbers in a plain text Archive Meta value. A value with
 * markup marks its own numbers, like a link or a strong date, so it's
 * left as it is.
 *
 * @since 1.0
 */

function md_archive_meta_value( $value ) {
	$value = wp_kses_post( $value );

	return strpos( $value, '<' ) === false ? preg_replace( '/\d[\d,.]*/', '<strong>$0</strong>', $value ) : $value;
}

/**
 * Link an Archive Meta value to a page, unless it's the page being
 * viewed. Numbers inside the link are emphasized here, since values
 * only get that outside markup.
 *
 * @since 1.0
 */

function md_archive_meta_link( $text, $url ) {
	if ( ! $url || is_wp_error( $url ) )
		return $text;

	$page_url = get_pagenum_link( 1, false );
	$current = strtok( $page_url, '?#' );
	$target = strtok( $url, '?#' );

	if ( untrailingslashit( $target ) === untrailingslashit( $current ) )
		return $text;

	return '<a href="' . esc_url( $url ) . '">' . md_archive_meta_value( $text ) . '</a>';
}

/**
 * Archive Meta markup for a builder area, keyed by title position (default After
 * Title). archives measures the current archive, author pages from their own
 * settings; category_entry measures the given term.
 *
 * @since 1.0
 */

function md_get_archive_meta( $area = 'archives', $term = null, $post_type = '' ) {
	if ( $area === 'archives' && ! is_home() && ! is_archive() )
		return array();

	$is_author = $area === 'archives' && ! $post_type && is_author();

	if ( ! $post_type )
		$post_type = $is_author ? 'author' : md_get_post_type();

	$builder = md_get_post_type_builder( 'archive_meta', $post_type, $is_author );
	$items = md_archive_meta_items( $post_type );
	$positions = $meta = array();

	foreach ( $builder as $fields ) {
		if ( md_builder_row_hidden( $fields ) )
			continue;

		if ( ( $fields['builder_area'] ?? '' ) !== $area )
			continue;

		$type = $fields['builder_type'] ?? '';
		$callback = $items[$type]['callback'] ?? null;

		if ( ! is_callable( $callback ) )
			continue;

		$value = call_user_func( $callback, $fields, $post_type, $term );

		if ( ! $value )
			continue;

		$position = ! empty( $fields['position'] ) ? $fields['position'] : 'after_title';

		if ( ! isset( $positions[$position] ) )
			$positions[$position] = '';

		$icon = ! empty( $items[$type]['meta_icon'] ) ? md_icon( $items[$type]['meta_icon'] ) : '';

		$positions[$position] .= '<span class="byline-item">' . $icon . '<span class="byline-value">' . md_archive_meta_value( $value ) . '</span></span>';
	}

	foreach ( $positions as $position => $output )
		$meta[$position] = '<div class="byline ' . esc_attr( str_replace( '_', '-', $position ) ) . ' archive-meta">' . $output . '</div>';

	return $meta;
}

/**
 * Return an item's chosen post type when it isn't the archive's own.
 *
 * @since 1.0
 */

function md_archive_meta_source( $fields, $post_type ) {
	$source = $fields['source'] ?? '';

	return $source && $source !== $post_type && post_type_exists( $source ) ? $source : '';
}

/**
 * The term an item measures: the given one, or the term archive
 * being viewed.
 *
 * @since 1.0
 */

function md_archive_meta_term( $term = null ) {
	if ( $term instanceof WP_Term )
		return $term;

	$queried = get_queried_object();

	return $queried instanceof WP_Term ? $queried : null;
}

/**
 * A term's published posts in each post type that uses its taxonomy, leaving
 * out post types with none.
 *
 * @since 1.2
 */

function md_term_type_counts( $term ) {
	$counts = array();
	$types = md_taxonomy_post_types( $term->taxonomy );

	foreach ( $types as $type )
		$counts[$type] = md_term_post_count( $term, $type );

	return array_filter( $counts );
}

/**
 * Print a Custom Text item's own words.
 *
 * @since 1.0
 */

function md_archive_meta_text( $fields ) {
	return $fields['name'] ?? '';
}

/**
 * Format the approved comment count for an archive or term.
 *
 * @since 1.0
 */

function md_archive_meta_comment_count( $fields, $post_type, $term = null ) {
	$term = md_archive_meta_term( $term );
	$total = md_archive_comment_total( $post_type, $term );

	return md_count_text( $total, $fields, __( '{count} comment', 'md-sections' ), __( '{count} comments', 'md-sections' ) );
}

/**
 * Format when the newest entry of an archive or term was added, or
 * last updated.
 *
 * @since 1.0
 */

function md_archive_meta_last_added( $fields, $post_type, $term = null ) {
	$source = md_archive_meta_source( $fields, $post_type );
	$term = md_archive_meta_term( $term );
	$updated = ! empty( $fields['settings']['updated'] );
	$args = array(
		'post_type' => $source ?: $post_type,
		'post_status' => 'publish',
		'posts_per_page' => 1,
		'orderby' => $updated ? 'modified' : 'date',
		'order' => 'DESC',
		'fields' => 'ids'
	);

	if ( ! $source && $term )
		$args['tax_query'] = array(
			array(
				'taxonomy' => $term->taxonomy,
				'terms' => $term->term_id
			)
		);

	$posts = get_posts( $args );

	if ( ! $posts )
		return '';

	if ( $updated ) {
		$time = get_post_modified_time( 'U', false, $posts[0] );
		$label = __( 'updated', 'md-sections' );
	}
	else {
		$time = get_post_time( 'U', false, $posts[0] );
		$label = __( 'added', 'md-sections' );
	}

	if ( ! empty( $fields['name'] ) )
		$label = $fields['name'];

	if ( ! empty( $fields['settings']['date'] ) ) {
		$format = get_option( 'date_format' );
		$date = date_i18n( $format, $time );
	}
	else {
		$now = current_time( 'U' );
		$ago = human_time_diff( $time, $now );
		$date = sprintf( __( '%s ago', 'md-sections' ), $ago );
	}

	return esc_html( $label ) . ' <strong>' . esc_html( $date ) . '</strong>';
}

/**
 * The post type a term's count covers. A term shared by several post types
 * counts all of them, or the one a link narrows its page to (?post_type=).
 *
 * @since 1.2
 */

function md_archive_meta_term_post_type( $term, $post_type ) {
	$requested = get_query_var( 'post_type' );

	if ( ! md_is_shared_taxonomy( $term->taxonomy ) )
		$count_type = $post_type;
	elseif ( is_string( $requested ) && $requested && get_queried_object_id() === $term->term_id )
		$count_type = $requested;
	else
		$count_type = '';

	return $count_type;
}

/**
 * Counts in their post types' own labels, ex: 104 articles · 1 video.
 *
 * @since 1.2
 */

function md_archive_meta_type_counts( $counts ) {
	$parts = array();

	foreach ( $counts as $type => $count ) {
		$labels = get_post_type_object( $type )->labels;
		$singular = '{count} ' . strtolower( $labels->singular_name );
		$plural = '{count} ' . strtolower( $labels->name );
		$parts[] = md_count_text( $count, array(), $singular, $plural );
	}

	return join( ' &middot; ', $parts );
}

/**
 * An author's published posts in each post type their page lists, or in the
 * one post type an item chooses.
 *
 * @since 1.2
 */

function md_archive_meta_author_counts( $author, $source ) {
	$types = array_filter( (array) get_query_var( 'post_type' ) );
	$counts = array();

	if ( $source )
		$types = array( $source );
	elseif ( ! $types )
		$types = array( 'post' );

	foreach ( $types as $type )
		$counts[$type] = (int) count_user_posts( $author, $type, true );

	return array_filter( $counts );
}

/**
 * Format the published post count for an archive, term or author. Author pages
 * and shared terms name each post type, unless the item has its own text.
 *
 * @since 1.0
 */

function md_archive_meta_post_count( $fields, $post_type, $term = null ) {
	$source = md_archive_meta_source( $fields, $post_type );
	$term = md_archive_meta_term( $term );
	$by_type = false;

	if ( $post_type === 'author' ) {
		$author = get_queried_object_id();
		$counts = md_archive_meta_author_counts( $author, $source );
		$url = get_author_posts_url( $author );
		$by_type = empty( $fields['name'] );
	}
	elseif ( $term && ! $source ) {
		$type = md_archive_meta_term_post_type( $term, $post_type );
		$url = get_term_link( $term );
		$by_type = empty( $fields['name'] ) && md_is_shared_taxonomy( $term->taxonomy );

		if ( $by_type && ! $type ) {
			$counts = md_term_type_counts( $term );
			$url = '';
		}
		else
			$counts = array( $type => md_term_post_count( $term, $type ) );
	}
	else {
		$type = $source ?: $post_type;
		$counts = array( $type => (int) wp_count_posts( $type )->publish );
		$url = get_post_type_archive_link( $type );
	}

	if ( $by_type )
		$text = md_archive_meta_type_counts( $counts );
	else {
		$total = array_sum( $counts );
		$text = md_count_text( $total, $fields, __( '{count} post', 'md-sections' ), __( '{count} posts', 'md-sections' ) );
	}

	if ( $text )
		$text = md_archive_meta_link( $text, $url );

	return $text;
}

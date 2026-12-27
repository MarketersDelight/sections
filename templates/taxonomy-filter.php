<?php

$classes = 'taglink taglink-outline';
$label = ! empty( $fields['all_label'] ) ? $fields['all_label'] : __( 'All', 'md-sections' );
$items = array( md_filter_link( $archive_url, $label, $total, $active, $classes ) );
$taxonomy_label = get_taxonomy( $taxonomy )->labels->name;

foreach ( $terms as $term ) {
	$is_current = in_array( $term->term_id, $current_ids, true );
	$count = $filter_type ? md_term_post_count( $term, $filter_type ) : $term->count;

	if ( ! $count && ! $is_current && ! empty( $fields['taxonomy_settings']['hide_empty'] ) )
		continue;

	$url = get_term_link( $term );

	if ( $filter_type )
		$url = add_query_arg( 'post_type', $filter_type, $url ) . '#post-type-filter';

	$items[] = md_filter_link( $url, $term->name, $count, $is_current, $classes );
}

md_scroller_nav( array(
	'html' => 'nav',
	'label' => $taxonomy_label,
	'classes' => "taxonomy-filter taxonomy-filter-$taxonomy",
	'items' => $items
) );

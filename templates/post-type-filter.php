<?php

$anchor = $args['anchor'] ?: 'post-type-filter';
$is_all = ! isset( $counts[$current_type] );
$items = array( md_filter_link( $term_url, __( 'All', 'md-sections' ), $all_count, $is_all ) );

foreach ( $counts as $type => $count ) {
	$url = add_query_arg( 'post_type', $type, $term_url ) . '#' . $anchor;
	$label = get_post_type_object( $type )->labels->name;
	$is_current = $type === $current_type;
	$items[] = md_filter_link( $url, $label, $count, $is_current );
}

md_scroller_nav( array(
	'html' => 'nav',
	'id' => 'post-type-filter',
	'label' => __( 'Filter by post type', 'md-sections' ),
	'classes' => 'taxonomy-filter post-type-filter',
	'items' => $items
) );

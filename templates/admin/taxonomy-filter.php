<?php

if ( $options ) {

	$fields->field( array( 'builder', $group, 'taxonomy' ), array(
		'type' => 'select',
		'col' => true,
		'label' => __( 'Taxonomy', 'md-sections' ),
		'empty_label' => __( 'Auto-detect taxonomy', 'md-sections' ),
		'options' => $options
	) );

	$fields->field( array( 'builder', $group, 'orderby' ), array(
		'type' => 'select',
		'col' => true,
		'label' => __( 'Order', 'md-sections' ),
		'empty_label' => __( 'Name', 'md-sections' ),
		'options' => array(
			'count' => __( 'Most posts', 'md-sections' ),
			'term_id' => __( 'Order added', 'md-sections' )
		)
	) );

	$fields->field( array( 'builder', $group, 'all_label' ), array(
		'type' => 'text',
		'label' => __( 'All label', 'md-sections' ),
		'placeholder' => __( 'All', 'md-sections' )
	) );

	$fields->field( array( 'builder', $group, 'exclude' ), array(
		'type' => 'text',
		'label' => __( 'Exclude', 'md-sections' ),
		'description' => __( 'Term IDs or slugs to leave out of the filter, separated by commas. Their posts still show in the Loop.', 'md-sections' )
	) );

	$fields->field( array( 'builder', $group, 'taxonomy_settings' ), array(
		'type' => 'checkbox',
		'label' => __( 'Settings', 'md-sections' ),
		'options' => array(
			'hide_empty' => __( 'Hide empty terms', 'md-sections' )
		)
	) );

}

else echo '<p>' . __( 'No public taxonomies are registered for this post type.', 'md-sections' ) . '</p>';
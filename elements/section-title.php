<?php

/**
 * Add Section Title to the Sections elements.
 *
 * @since 1.0
 */

function md_section_title_element( $elements ) {
	$elements['section_title'] = array(
		'title' => __( 'Section Title', 'md-sections' ),
		'placeholder' => __( 'Section title...', 'md-sections' ),
		'icon' => 'heading',
		'color' => '#8a5e0e',
		'classes' => 'col-full',
		'row' => true,
		'archive_meta' => true,
		'fields' => 'md_section_title_fields',
		'callback' => 'md_section_title',
		'admin_callback' => 'md_section_title_admin_fields'
	);

	return $elements;
}

add_filter( 'md_archive_sections_builder_elements', 'md_section_title_element' );

/**
 * Row fields and their save rules.
 *
 * @since 1.0
 */

function md_section_title_fields() {
	return array(
		'section_lede' => array( 'type' => 'text' ),
		'section_title' => array( 'type' => 'text' ),
		'section_url' => array( 'type' => 'url' ),
		'section_icon' => array(
			'type' => 'select',
			'options' => md_get_icons( 'ids' )
		),
		'section_color' => array( 'type' => 'color' ),
		'section_text' => array( 'type' => 'textarea' ),
		'section_heading' => array(
			'type' => 'select',
			'options' => array( 'h2', 'h3' )
		),
		'section_display' => array(
			'type' => 'checkbox',
			'options' => array( 'archive_meta' )
		),
		'section_media' => md_featured_media_fields(),
		'section_cover' => md_page_cover_fields(),
		'section_cta' => md_page_cta_fields()
	);
}

/**
 * Render a Section Title row's controls. The element's archive_meta offers
 * Archive Meta, which only has counts to show on an archive.
 *
 * @since 1.0
 */

function md_section_title_admin_fields( $group, $type, $fields, $row = array(), $element = array() ) {
	$prefix = 'md_section_title_' . sanitize_key( $group );
	$media_fields = $fields->within( array( 'builder', $group, 'section_media' ) );
	$media_prefix = "{$prefix}_media";
	$cta_fields = $fields->within( array( 'builder', $group, 'section_cta' ) );
	$cta_prefix = "{$prefix}_cta";

	include md_template( 'dropins', 'sections/admin/section-title', true );
}

/**
 * Render a Section Title row.
 *
 * @since 1.0
 */

function md_section_title( $fields, $args ) {
	$full_width = $args['full_width'];
	$data = md_section_title_data( $fields );

	if ( ! $data['title'] && ! $data['description'] && ! $data['media'] )
		return;

	$data['has_sidebar'] = ! $full_width && md_has_sidebar();

	md_title_template( 'section', $data, array(
		'tag' => 'div',
		'id' => md_section_title_id( $fields, $args['id'] ),
		'heading' => ! empty( $fields['section_heading'] ) ? $fields['section_heading'] : 'h2',
		'inner' => $full_width
	) );
}

/**
 * Turn a row's settings into the data md_title_template() takes. A row is
 * literal: nothing inherits from the page it's shown on. An After Header
 * row's cover is a hero, so its photo can load first.
 *
 * @since 1.0
 */

function md_section_title_data( $fields ) {
	$media = $fields['section_media'] ?? array();
	$cover = $fields['section_cover'] ?? array();

	if ( ! empty( $media['image']['id'] ) ) {
		$media['media_type'] = 'image';
		$media['position'] = ! empty( $media['position'] ) ? $media['position'] : 'title_left';
	}
	else $media = array();

	if ( ! empty( $cover['bg_color'] ) || ! empty( $cover['photo']['id'] ) ) {
		$cover['position'] = 'headline_cover';
		$cover['hero'] = ( $fields['builder_area'] ?? '' ) === 'after_header';
	}
	else $cover = array();

	$title = $fields['section_title'] ?? '';

	if ( $title && ! empty( $fields['section_url'] ) )
		$title = '<a href="' . esc_url( $fields['section_url'] ) . '">' . $title . '</a>';

	$lede = esc_html( $fields['section_lede'] ?? '' );
	$identity = array();
	$icon = $fields['section_icon'] ?? '';
	$icons = md_icons();

	if ( $icon && isset( $icons[$icon] ) ) {
		if ( $lede )
			$lede = md_icon( $icon ) . ' ' . $lede;
		else {
			$color = md_color_hex( $fields['section_color'] ?? '' );
			$identity = array(
				'icon' => $icon,
				'color' => $color,
				'text' => md_contrast_text( $color )
			);
		}
	}

	return array(
		'lede' => $lede,
		'title' => $title,
		'description' => $fields['section_text'] ?? '',
		'media' => $media,
		'cover' => $cover,
		'cta' => $fields['section_cta'] ?? array(),
		'identity' => $identity,
		'archive_meta' => ! empty( $fields['section_display']['archive_meta'] ) ? md_get_archive_meta() : array(),
		'header_cover' => false,
		'has_sidebar' => false,
		'loop' => array()
	);
}

/**
 * A Section Title's HTML id: its title as a slug, or its row when it has none.
 *
 * @since 1.2
 */

function md_section_title_id( $fields, $id ) {
	$title = wp_strip_all_tags( $fields['section_title'] ?? '' );
	$slug = sanitize_title( $title );

	return $slug ?: "section-$id";
}

<?php

/**
 * Add Custom HTML to the Sections elements. The code field only saves for
 * people who can edit code.
 *
 * @since 1.2
 */

function md_custom_html_element( $elements ) {
	$elements['custom_html'] = array(
		'title' => __( 'Custom HTML', 'md-sections' ),
		'placeholder' => __( 'Custom HTML', 'md-sections' ),
		'icon' => 'editor-code',
		'color' => '#0f766e',
		'classes' => 'col-full',
		'fields' => array(
			'custom_html' => array(
				'type' => 'code',
				'label' => __( 'HTML', 'md-sections' ),
				'description' => __( 'Shortcodes work too. The label above only shows here.', 'md-sections' )
			)
		),
		'callback' => 'md_custom_html'
	);

	return $elements;
}

add_filter( 'md_archive_sections_builder_elements', 'md_custom_html_element' );

/**
 * Print the row's HTML, with its shortcodes.
 *
 * @since 1.2
 */

function md_custom_html( $fields ) {
	$html = trim( $fields['custom_html'] ?? '' );

	if ( $html )
		echo '<div class="section-html">' . do_shortcode( $html ) . '</div>';
}

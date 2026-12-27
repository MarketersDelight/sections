<?php
/**
 * Drop-in Name: Sections
 * Description: Build archives and singles from Sections: Query Loops, Taxonomy Filters, Section Titles and Archive Meta, plus a Query Loop widget for sidebars.
 * Author: Alex, Kolakube
 * Author URI: https://marketersdelight.com/
 * Drop-in URI: https://marketersdelight.com/dropins/sections/
 * Drop-in Slug: sections
 * Text Domain: md-sections
 * Version: 1.2.0
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Requires MD: 6.2.4
 * Icon: dashicons-layout
 * Colors: #3858a4
 * Load Priority: 1
 */

class md_sections extends md_api {

	/**
	 * Load the modules. Items and elements register themselves, in the
	 * order they're listed in the Archive Meta and Sections pickers, and
	 * before other Drop-ins add theirs.
	 *
	 * @since 1.0
	 */

	public function includes() {
		require_once __DIR__ . '/archive-meta/functions.php';
		require_once __DIR__ . '/elements/query-loop.php';
		require_once __DIR__ . '/elements/taxonomy-filter.php';
		require_once __DIR__ . '/elements/post-type-filter.php';
		require_once __DIR__ . '/elements/section-title.php';
		require_once __DIR__ . '/elements/custom-html.php';

		require_once __DIR__ . '/archive-meta/archive-meta.php';
		require_once __DIR__ . '/builder/archive.php';
		require_once __DIR__ . '/builder/single.php';

		add_action( 'md_load_settings', function() {
			require_once __DIR__ . '/settings.php';
		} );
	}

	/**
	 * Register the Query Loop widget.
	 *
	 * @since 1.2
	 */

	public function widgets() {
		require_once __DIR__ . '/widget.php';

		register_widget( 'md_query_loop_widget' );
	}

	/**
	 * Add Sections styles to MD's compiled stylesheet.
	 *
	 * @since 1.0
	 */

	public function css( $templates ) {
		$templates['sections'] = md_css( 'dropins', 'sections/css', true );

		return $templates;
	}
}

new md_sections;

<?php
/**
 * Run the Sections tests on the theme's inheritance test bootstrap, which
 * stubs WordPress and loads the theme code Sections builds on. Set
 * MD_THEME_DIR when the theme isn't beside md-dropins in wp-content.
 *
 * @since 1.0
 */

define( 'MD_TEST_THEME_DIR', getenv( 'MD_THEME_DIR' ) ?: dirname( __DIR__, 3 ) . '/themes/marketers-delight' );

require_once MD_TEST_THEME_DIR . '/tests/inheritance/bootstrap.php';

if ( ! defined( 'MD_DIR' ) )
	define( 'MD_DIR', MD_TEST_THEME_DIR . '/' );

// WordPress functions the theme's stubs don't cover

if ( ! function_exists( 'post_type_exists' ) ) {
	function post_type_exists( $post_type ) {
		return isset( $GLOBALS['__test_post_types'][$post_type] );
	}
}

if ( ! function_exists( 'count_user_posts' ) ) {
	function count_user_posts( $user_id, $post_type = 'post', $public_only = false ) {
		return $GLOBALS['__test_user_posts'][$user_id][$post_type] ?? 0;
	}
}

if ( ! function_exists( 'md_count_text' ) ) {
	function md_count_text( $count, $fields, $singular, $plural, $number = '' ) {
		$template = $count === 1 ? $singular : $plural;

		if ( ! empty( $fields['name'] ) )
			$template = $count === 1 && ! empty( $fields['singular_name'] ) ? $fields['singular_name'] : $fields['name'];

		if ( strpos( $template, '{count}' ) === false )
			$template = '{count} ' . $template;

		return str_replace( '{count}', $number ?: number_format_i18n( $count ), $template );
	}
}

if ( ! function_exists( 'md_term_post_count' ) ) {
	function md_term_post_count( $term, $post_type = '' ) {
		return $GLOBALS['__test_term_posts'][$term->term_id][$post_type] ?? 0;
	}
}

if ( ! function_exists( 'get_author_posts_url' ) ) {
	function get_author_posts_url( $author_id ) {
		return "https://example.com/author/$author_id/";
	}
}

if ( ! function_exists( 'get_taxonomies' ) ) {
	function get_taxonomies() {
		return array( 'category' => 'category', 'post_tag' => 'post_tag' );
	}
}


if ( ! class_exists( 'md_sanitize' ) )
	require_once MD_TEST_THEME_DIR . '/api/save/sanitize.php';

require_once dirname( __DIR__ ) . '/archive-meta/functions.php';
require_once dirname( __DIR__ ) . '/elements/query-loop.php';
require_once dirname( __DIR__ ) . '/elements/post-type-filter.php';
require_once dirname( __DIR__ ) . '/elements/taxonomy-filter.php';
require_once dirname( __DIR__ ) . '/elements/section-title.php';
require_once dirname( __DIR__ ) . '/elements/custom-html.php';
require_once dirname( __DIR__ ) . '/archive-meta/archive-meta.php';
require_once dirname( __DIR__ ) . '/builder/archive.php';

if ( ! function_exists( 'get_intermediate_image_sizes' ) ) {
	function get_intermediate_image_sizes() {
		return array( 'thumbnail', 'medium', 'medium_large', 'large' );
	}
}

if ( ! function_exists( 'get_term_by' ) ) {
	function get_term_by( $field, $value, $taxonomy = '' ) {
		foreach ( $GLOBALS['__test_terms'] ?? array() as $term )
			if ( $term->$field === $value && $term->taxonomy === $taxonomy )
				return $term;

		return false;
	}
}

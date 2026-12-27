<?php
/**
 * Taxonomy Filter links on shared taxonomies keep the post type being browsed.
 */

class TaxonomyFilterTest extends MD_InheritanceTestCase {

	protected function setUp(): void {
		parent::setUp();

		foreach ( array( 'post', 'video', 'testimonials' ) as $type )
			$GLOBALS['__test_post_types'][$type] = (object) array(
				'public' => true,
				'publicly_queryable' => true,
				'exclude_from_search' => false,
				'labels' => (object) array( 'name' => ucfirst( $type ) )
			);

		$GLOBALS['__test_filters']['md_post_type_meta'] = array( 'post', 'page', 'video', 'testimonials' );
		$GLOBALS['__test_taxonomies']['category'] = (object) array( 'name' => 'category', 'public' => true, 'hierarchical' => true, 'object_type' => array( 'post', 'video', 'testimonials' ) );
		$GLOBALS['__test_taxonomies']['video_category'] = (object) array( 'name' => 'video_category', 'public' => true, 'hierarchical' => true, 'object_type' => array( 'video' ) );
	}

	public function test_a_post_type_archive_keeps_its_post_type_on_a_shared_taxonomy() {
		md_test_set_query( array( 'is_post_type_archive' => true ) );

		$this->assertSame( 'testimonials', md_taxonomy_filter_post_type( 'category', 'testimonials' ) );
	}

	public function test_the_blog_keeps_posts() {
		md_test_set_query( array( 'is_home' => true ) );

		$this->assertSame( 'post', md_taxonomy_filter_post_type( 'category', 'post' ) );
	}

	public function test_a_term_page_keeps_the_type_it_is_filtered_to() {
		md_test_set_query( array( 'is_category' => true, 'query_var' => array( 'post_type' => 'video' ) ) );

		$this->assertSame( 'video', md_taxonomy_filter_post_type( 'category', 'post' ) );
	}

	public function test_a_filtered_term_page_wins_over_its_post_type_archive_flag() {
		md_test_set_query( array( 'is_category' => true, 'is_post_type_archive' => true, 'query_var' => array( 'post_type' => 'video' ) ) );

		$this->assertSame( 'video', md_taxonomy_filter_post_type( 'category', 'post' ) );
	}

	public function test_an_unfiltered_term_page_keeps_nothing() {
		md_test_set_query( array( 'is_category' => true ) );

		$this->assertSame( '', md_taxonomy_filter_post_type( 'category', 'post' ) );
	}

	public function test_a_taxonomy_only_one_post_type_uses_keeps_plain_links() {
		md_test_set_query( array( 'is_post_type_archive' => true ) );

		$this->assertSame( '', md_taxonomy_filter_post_type( 'video_category', 'video' ) );
	}

	public function test_a_post_type_outside_the_taxonomy_is_not_kept() {
		md_test_set_query( array( 'is_category' => true, 'query_var' => array( 'post_type' => 'page' ) ) );

		$this->assertSame( '', md_taxonomy_filter_post_type( 'category', 'post' ) );
	}
}

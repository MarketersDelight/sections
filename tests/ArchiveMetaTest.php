<?php
/**
 * Tests md_get_archive_meta() builder areas: the archive title's items and
 * Category Entry items stay apart, Category Entry items measure the term
 * they're given, and the page title gets its items by position unless
 * Meta is set to Hide in Page Title.
 *
 * @since 1.0
 */

class ArchiveMetaTest extends MD_InheritanceTestCase {

	protected function setUp(): void {
		parent::setUp();

		md_test_set_post_type_object( 'post', 'Posts' );
		$GLOBALS['__test_post_types']['post']->public = $GLOBALS['__test_post_types']['post']->publicly_queryable = true;
		md_test_set_object_taxonomies( 'post', array( 'category' ) );
		md_test_set_query( array( 'is_home' => true, 'post_type' => 'post' ) );
		md_test_set_option( 'marketers_delight', array( 'post' => array(
			'archive_meta' => array( 'builder' => array(
				'title-count' => array( 'builder_type' => 'test_term', 'builder_area' => 'archives' ),
				'entry-count' => array( 'builder_type' => 'test_term', 'builder_area' => 'category_entry', 'position' => 'inside_title' )
			) )
		) ) );
		md_test_set_filter( 'md_archive_meta_items', array(
			'test_term' => array( 'callback' => 'md_test_archive_meta_term' )
		) );
	}

	public function test_hide_in_page_title_turns_off_archive_meta() {
		md_test_set_query( array( 'is_home' => true, 'post_type' => 'post' ) );
		md_test_set_option( 'marketers_delight', array( 'post' => array(
			'archives_title' => 'Blog',
			'archive_meta' => array(
				'builder' => array( 'count' => array( 'builder_type' => 'test_posts', 'builder_area' => 'archives' ) ),
				'display' => array( 'hide_page_title' => true )
			)
		) ) );
		md_test_set_filter( 'md_archive_meta_items', array(
			'test_posts' => array( 'icon' => '', 'callback' => 'md_test_archive_meta_posts' )
		) );

		md_test_set_filter( 'md_title_archive_meta', array( new md_archive_meta, 'title_meta' ) );

		$data = md_title_data( 'page' );

		$this->assertSame( array(), $data['archive_meta'] );
	}

	public function test_archive_meta_resolves_by_position() {
		md_test_set_query( array( 'is_home' => true, 'post_type' => 'post' ) );
		md_test_set_option( 'marketers_delight', array( 'post' => array(
			'archives_title' => 'Blog',
			'archive_meta' => array( 'builder' => array(
				'count' => array( 'builder_type' => 'test_posts', 'builder_area' => 'archives' ),
				'aside' => array( 'builder_type' => 'test_posts', 'builder_area' => 'archives', 'position' => 'byline_aside' ),
				'before' => array( 'builder_type' => 'test_posts', 'builder_area' => 'archives', 'position' => 'before_title' )
			) )
		) ) );
		md_test_set_filter( 'md_archive_meta_items', array(
			'test_posts' => array( 'icon' => '', 'callback' => 'md_test_archive_meta_posts' )
		) );

		md_test_set_filter( 'md_title_archive_meta', array( new md_archive_meta, 'title_meta' ) );

		$meta = md_title_data( 'page' )['archive_meta'];

		$this->assertSame( array( 'after_title', 'byline_aside', 'before_title' ), array_keys( $meta ), 'Items without a position are After Title' );
		$this->assertStringStartsWith( '<div class="byline after-title archive-meta">', $meta['after_title'] );
		$this->assertStringContainsString( '<strong>12</strong> posts', $meta['byline_aside'] );
	}

	public function test_areas_keep_their_own_items() {
		$title = md_get_archive_meta();
		$entry = md_get_archive_meta( 'category_entry', new WP_Term( array( 'term_id' => 3, 'taxonomy' => 'category', 'name' => 'Grief' ) ), 'post' );

		$this->assertSame( array( 'after_title' ), array_keys( $title ) );
		$this->assertSame( array( 'inside_title' ), array_keys( $entry ) );
	}

	public function test_category_entry_items_measure_the_given_term() {
		$entry = md_get_archive_meta( 'category_entry', new WP_Term( array( 'term_id' => 3, 'taxonomy' => 'category', 'name' => 'Grief' ) ), 'post' );

		$this->assertStringContainsString( 'Grief', $entry['inside_title'] );
	}

	public function test_category_entry_items_show_outside_archive_pages() {
		md_test_set_query( array( 'is_home' => false, 'is_singular' => true, 'post_type' => 'post', 'queried_object_id' => 1 ) );

		$entry = md_get_archive_meta( 'category_entry', new WP_Term( array( 'term_id' => 3, 'taxonomy' => 'category', 'name' => 'Grief' ) ), 'post' );

		$this->assertSame( array(), md_get_archive_meta(), 'The archive title area only runs on archives' );
		$this->assertArrayHasKey( 'inside_title', $entry );
	}

	public function test_plain_values_get_their_numbers_emphasized() {
		$this->assertSame( '<strong>1,204</strong> books', md_archive_meta_value( '1,204 books' ) );
	}

	public function test_values_with_markup_keep_their_own_emphasis() {
		$this->assertSame( 'last added <strong>2 weeks ago</strong>', md_archive_meta_value( 'last added <strong>2 weeks ago</strong>' ) );
		$this->assertSame( '<a href="https://example.test/"><strong>3</strong> posts</a>', md_archive_meta_value( '<a href="https://example.test/"><strong>3</strong> posts</a>' ) );
	}

	public function test_meta_links_to_another_page() {
		md_test_set_query( array( 'current_url' => 'https://example.test/' ) );

		$this->assertSame( '<a href="https://example.test/bookshelf/"><strong>446</strong> books</a>', md_archive_meta_link( '446 books', 'https://example.test/bookshelf/' ) );
	}

	public function test_meta_never_links_to_the_page_being_viewed() {
		md_test_set_query( array( 'current_url' => 'https://example.test/bookshelf/' ) );

		$this->assertSame( '446 books', md_archive_meta_link( '446 books', 'https://example.test/bookshelf/' ) );
		$this->assertSame( '446 books', md_archive_meta_link( '446 books', '' ) );
	}


	public function test_author_page_reads_author_settings_and_counts_each_type() {
		$this->author_page();
		md_test_set_option( 'marketers_delight', array(
			'post' => array( 'archive_meta' => array( 'builder' => array( 'count' => array( 'builder_type' => 'test_term', 'builder_area' => 'archives' ) ) ) ),
			'author' => array( 'archive_meta' => array( 'builder' => array( 'count' => array( 'builder_type' => 'post_count', 'builder_area' => 'archives' ) ) ) )
		) );

		$meta = md_get_archive_meta();

		$this->assertSame( array( 'after_title' ), array_keys( $meta ), 'Reads the author branch, not the post type' );
		$this->assertStringContainsString( '<strong>377</strong> articles &middot; <strong>205</strong> videos', $meta['after_title'] );
		$this->assertStringContainsString( 'https://example.com/author/2/', $meta['after_title'] );
	}

	public function test_author_count_with_custom_text_counts_the_total() {
		$this->author_page();
		md_test_set_option( 'marketers_delight', array(
			'author' => array( 'archive_meta' => array( 'builder' => array( 'count' => array( 'builder_type' => 'post_count', 'builder_area' => 'archives', 'name' => '{count} pieces' ) ) ) )
		) );

		$this->assertStringContainsString( '<strong>582</strong> pieces', md_get_archive_meta()['after_title'] );
	}

	public function test_a_shared_term_counts_each_post_type_it_has() {
		$term = $this->shared_term();

		$this->assertStringContainsString( '104 articles &middot; 1 video', wp_strip_all_tags( md_archive_meta_post_count( array(), 'post', $term ) ) );
		$this->assertStringNotContainsString( 'streams', wp_strip_all_tags( md_archive_meta_post_count( array(), 'post', $term ) ) );
		$this->assertStringNotContainsString( '<a', md_archive_meta_post_count( array(), 'post', $term ) );
		$this->assertStringContainsString( '103 things', wp_strip_all_tags( md_archive_meta_post_count( array( 'name' => '{count} things' ), 'post', $term ) ) );
	}

	public function test_a_narrowed_shared_term_counts_that_post_type_even_at_zero() {
		$term = $this->shared_term();

		md_test_set_query( array( 'is_home' => false, 'is_category' => true, 'queried_object_id' => 3, 'query_var' => array( 'post_type' => 'video' ) ) );
		$this->assertStringContainsString( '1 video', wp_strip_all_tags( md_archive_meta_post_count( array(), 'post', $term ) ) );

		md_test_set_query( array( 'query_var' => array( 'post_type' => 'stream' ) ) );
		$this->assertStringContainsString( '0 streams', wp_strip_all_tags( md_archive_meta_post_count( array(), 'post', $term ) ) );
	}

	public function test_a_term_only_one_post_type_uses_says_posts() {
		$term = $this->shared_term();
		$GLOBALS['__test_taxonomies']['category']->object_type = array( 'post' );

		$this->assertStringContainsString( '104 posts', wp_strip_all_tags( md_archive_meta_post_count( array(), 'post', $term ) ) );
	}

	protected function shared_term() {
		md_test_set_post_type_object( 'post', 'Articles', true, false, 'Article' );
		$GLOBALS['__test_post_types']['post']->public = $GLOBALS['__test_post_types']['post']->publicly_queryable = true;
		md_test_set_post_type_object( 'video', 'Videos', true, false, 'Video' );
		$GLOBALS['__test_post_types']['video']->public = $GLOBALS['__test_post_types']['video']->publicly_queryable = true;
		md_test_set_post_type_object( 'stream', 'Streams', true, false, 'Stream' );
		$GLOBALS['__test_post_types']['stream']->public = $GLOBALS['__test_post_types']['stream']->publicly_queryable = true;
		$GLOBALS['__test_filters']['md_post_type_meta'] = array( 'post', 'video', 'stream' );

		foreach ( array( 'post', 'video', 'stream' ) as $type ) {
			$GLOBALS['__test_post_types'][$type]->public = true;
			$GLOBALS['__test_post_types'][$type]->publicly_queryable = true;
			$GLOBALS['__test_post_types'][$type]->exclude_from_search = false;
		}

		$GLOBALS['__test_taxonomies']['category'] = (object) array( 'name' => 'category', 'public' => true, 'hierarchical' => true, 'object_type' => array( 'post', 'video', 'stream' ) );
		$GLOBALS['__test_term_posts'] = array( 3 => array( '' => 103, 'post' => 104, 'video' => 1 ) );

		return new WP_Term( array( 'term_id' => 3, 'taxonomy' => 'category', 'name' => 'Grief' ) );
	}

	protected function author_page() {
		md_test_set_post_type_object( 'post', 'Articles', true, false, 'Article' );
		$GLOBALS['__test_post_types']['post']->public = $GLOBALS['__test_post_types']['post']->publicly_queryable = true;
		md_test_set_post_type_object( 'video', 'Videos', true, false, 'Video' );
		$GLOBALS['__test_post_types']['video']->public = $GLOBALS['__test_post_types']['video']->publicly_queryable = true;
		md_test_set_query( array( 'is_home' => false, 'is_author' => true, 'queried_object_id' => 2, 'post_type' => 'post', 'query_var' => array( 'post_type' => array( 'post', 'video' ) ) ) );
		md_test_set_filter( 'md_archive_meta_items', array(
			'post_count' => array( 'callback' => 'md_archive_meta_post_count' )
		) );
		$GLOBALS['__test_user_posts'] = array( 2 => array( 'post' => 377, 'video' => 205 ) );
	}
}


function md_test_archive_meta_term( $fields, $post_type, $term = null ) {
	return $term ? 'posts in ' . $term->name : '12 posts';
}

function md_test_archive_meta_posts() {
	return '12 posts';

}

<?php
/**
 * Tests that the built-in Sections elements and Archive Meta items register
 * themselves, in picker order, with callbacks that exist.
 *
 * @since 1.0
 */

class RegistryTest extends MD_InheritanceTestCase {

	public function test_elements_register_in_picker_order() {
		$elements = md_custom_html_element( md_section_title_element( md_taxonomy_filter_element( md_query_loop_element( array() ) ) ) );

		$this->assertSame( array( 'query_loop', 'taxonomy_filter', 'section_title', 'custom_html' ), array_keys( $elements ) );

		foreach ( $elements as $id => $element ) {
			$this->assertIsCallable( $element['callback'], "$id callback" );
			if ( isset( $element['admin_callback'] ) )
				$this->assertIsCallable( $element['admin_callback'], "$id admin callback" );
			else
				$this->assertNotEmpty( array_column( $element['fields'], 'label' ), "$id lists its settings" );

			$this->assertSame( 'col-full', $element['classes'], "$id is full width" );
		}
	}

	public function test_elements_that_share_a_field_keep_every_choice() {
		md_test_set_filter( 'md_loads_settings', true );

		$elements = md_taxonomy_filter_element( md_query_loop_element( array() ) );
		$sections = $this->getMockBuilder( 'md_archive_sections' )->disableOriginalConstructor()->onlyMethods( array( 'elements' ) )->getMock();
		$sections->method( 'elements' )->willReturn( $elements );
		$fields = $sections->fields()['builder']['fields'];

		foreach ( $elements as $id => $element )
			foreach ( call_user_func( $element['fields'] ) as $key => $field )
				if ( $field['type'] === 'select' )
					$this->assertSame( array(), array_diff( $field['options'], $fields[$key]['options'] ?? array() ), "$id $key" );
	}

	public function test_items_register_in_picker_order() {
		$items = md_archive_meta_items();

		$this->assertSame( array( 'post_count', 'comment_count', 'last_added', 'text' ), array_keys( $items ) );

		foreach ( $items as $id => $item ) {
			$this->assertIsCallable( $item['callback'], "$id callback" );

			foreach ( $item['fields'] ?? array() as $key => $field )
				$this->assertNotEmpty( $field['label'], "$id $key has a label, so it's printed" );
		}
	}

	public function test_items_print_their_fields_or_their_own_callback() {
		$own = 0;
		$printed = array();
		$fields = new class( $printed ) {
			public $printed;
			public function __construct( &$printed ) { $this->printed = &$printed; }
			public function field( $path, $args ) { $this->printed[] = join( '.', $path ); }
			public function description( $text ) { $this->printed[] = $text; }
		};
		$items = array(
			'listed' => array( 'fields' => array( 'a' => array( 'type' => 'text', 'label' => 'A' ), 'b' => array( 'type' => 'text' ) ), 'description' => 'Help' ),
			'custom' => array( 'fields' => array( 'a' => array( 'type' => 'text', 'label' => 'A' ) ), 'admin_callback' => function() use ( &$own ) { $own++; } )
		);
		md_test_set_filter( 'md_archive_meta_items', $items );

		$meta = ( new ReflectionClass( 'md_archive_meta' ) )->newInstanceWithoutConstructor();
		$meta->item_settings( 'x1', 'listed', $fields );
		$meta->item_settings( 'x2', 'custom', $fields );

		$this->assertSame( array( 'builder.x1.a', 'Help' ), $printed );
		$this->assertSame( 1, $own );
	}

	public function test_bylines_get_plain_option_lists() {
		md_test_set_filter( 'md_archive_meta_items', array( 'when' => array( 'singles' => true, 'fields' => array( 'settings' => array( 'type' => 'checkbox', 'label' => 'S', 'options' => array( 'updated' => 'Use the last updated date' ) ) ) ) ) );

		$meta = ( new ReflectionClass( 'md_archive_meta' ) )->newInstanceWithoutConstructor();
		$items = $meta->byline_items( array() );

		$this->assertSame( array( 'updated' ), $items['when']['fields']['settings']['options'] );
	}

	public function test_drop_ins_add_and_remove_items() {
		md_test_set_filter( 'md_archive_meta_items', function( $items ) {
			$items['share_like_count'] = array( 'title' => 'Total Likes' );
			unset( $items['text'] );

			return $items;
		} );

		$items = md_archive_meta_items();

		$this->assertSame( array( 'post_count', 'comment_count', 'last_added', 'share_like_count' ), array_keys( $items ) );
	}

	public function test_text_item_is_its_label() {
		$this->assertSame( 'Founded 2019', md_archive_meta_text( array( 'name' => 'Founded 2019' ) ) );
	}

	public function test_custom_html_prints_its_markup_and_nothing_when_empty() {
		$this->expectOutputString( '<div class="section-html"><form><input name="email" /></form></div>' );

		md_custom_html( array( 'custom_html' => ' <form><input name="email" /></form> ' ) );
		md_custom_html( array( 'custom_html' => " \n" ) );
		md_custom_html( array() );
	}

	public function test_item_source_is_another_existing_post_type_only() {
		md_test_set_post_type_object( 'docs', 'Docs' );
		$GLOBALS['__test_post_types']['docs']->public = $GLOBALS['__test_post_types']['docs']->publicly_queryable = true;

		$this->assertSame( 'docs', md_archive_meta_source( array( 'source' => 'docs' ), 'post' ) );
		$this->assertSame( '', md_archive_meta_source( array( 'source' => 'post' ), 'post' ), 'The archive\'s own type is the default' );
		$this->assertSame( '', md_archive_meta_source( array(), 'post' ) );
	}
}

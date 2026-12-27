<?php
/**
 * Query Loop widget: settings it hands to the shared query, and row labels.
 */

if ( ! class_exists( 'WP_Widget' ) ) {
	class WP_Widget {
		public $id = 'md_query_loop_widget-1';

		public function __construct( $id_base = '', $name = '', $options = array() ) {}
	}
}

require_once dirname( __DIR__ ) . '/widget.php';

class QueryLoopWidgetTest extends MD_InheritanceTestCase {

	public function test_blank_settings_query_the_five_latest_posts() {
		$widget = new md_query_loop_widget;
		$fields = $widget->query_fields( $widget->fields_parsed );

		$this->assertSame( array( 'post' => true ), $fields['source'] );
		$this->assertSame( 'latest', $fields['context'] );
		$this->assertSame( 5, $fields['items'] );
	}

	public function test_saved_settings_reach_the_shared_query() {
		$widget = new md_query_loop_widget;
		$val = array_merge( $widget->fields_parsed, array(
			'source' => array( 'post', 'video' ),
			'context' => 'related',
			'items' => 3,
			'orderby' => 'comment_count',
			'taxonomy' => 'category',
			'terms' => 'business'
		) );
		$fields = $widget->query_fields( $val );

		$this->assertSame( array( 'post' => true, 'video' => true ), $fields['source'] );
		$this->assertSame( 'related', $fields['context'] );
		$this->assertSame( 3, $fields['items'] );
		$this->assertSame( 'comment_count', $fields['orderby'] );
		$this->assertSame( 'business', $fields['terms'] );
	}

	public function test_rows_use_a_drop_ins_type_label_and_icon_else_the_post_type() {
		$widget = new md_query_loop_widget;
		$types = array( 'video' => array( 'label' => 'video', 'icon' => 'play' ) );
		$GLOBALS['__test_post_types']['video'] = (object) array( 'labels' => (object) array( 'singular_name' => 'Clip' ) );
		$GLOBALS['__test_post_types']['post'] = (object) array( 'labels' => (object) array( 'singular_name' => 'Post' ) );

		$this->assertSame( 'Video', $widget->label( 'video', $types ) );
		$this->assertSame( 'play', $widget->icon( 'video', $types ) );
		$this->assertSame( 'Post', $widget->label( 'post', $types ) );
		$this->assertSame( 'file', $widget->icon( 'post', $types ) );
	}
}

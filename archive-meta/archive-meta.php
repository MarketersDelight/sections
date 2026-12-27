<?php
/*
 * Archive Meta settings and output: the builder on post type and term
 * screens, Archive Meta in titles, and stats offered as byline items.
 * The items themselves are in functions.php.
 *
 * @since 1.0
 */

class md_archive_meta extends md_api {

	/**
	 * Add Archive Meta to titles and bylines.
	 *
	 * @since 1.0
	 */

	public function actions() {
		add_filter( 'md_title_archive_meta', array( $this, 'title_meta' ), 10, 4 );
		add_filter( 'md_byline', array( $this, 'byline_items' ), 20 );
	}

	/**
	 * Register Meta under the shared Archive settings group.
	 *
	 * @since 1.0
	 */

	public function register() {
		$this->name = __( 'Meta', 'md-sections' );

		$args = array(
			'name' => $this->name,
			'child_of' => array( 'archive', 'page_settings' ),
			'fields' => $this->fields()
		);

		return array(
			'admin_page' => $args,
			'term' => $args
		);
	}

	/**
	 * Build the storage schema from registered meta items.
	 *
	 * @since 1.0
	 */

	public function fields() {
		$fields = array(
			'builder_type' => array( 'type' => 'text' ),
			'builder_area' => array( 'type' => 'text' ),
			'name' => array( 'type' => 'text' ),
			'position' => array(
				'type' => 'select',
				'options' => array_keys( md_title_meta_positions() )
			),
			'scope' => array(
				'type' => 'checkbox',
				'options' => array( 'post_type_only', 'paged' )
			)
		);

		$items = md_archive_meta_items();

		foreach ( $items as $item )
			if ( ! empty( $item['fields'] ) )
				$fields = array_merge( $fields, $item['fields'] );

		return array(
			'builder' => array(
				'type' => 'builder',
				'fields' => $fields
			),
			'display' => array(
				'type' => 'checkbox',
				'options' => array( 'hide_page_title' )
			)
		);
	}

	/**
	 * Render the Archive Meta builder.
	 *
	 * @since 1.0
	 */

	public function admin_fields() {
		$post_type = $this->fields->screen_post_type();

		$scope = $this->_get_screen['is_admin'] && empty( $this->_get_screen['is_taxonomy'] ) && get_post_type_object( $post_type );

		echo '<div class="md-' . esc_attr( $this->_clean_id ) . ' md-tab-content active">';

		$this->fields->field( 'builder', array(
			'type' => 'builder',
			'title' => __( 'Add Archive Meta', 'md-sections' ),
			'description' => __( 'Choose the aggregate details shown in the archive title.', 'md-sections' ),
			'wrap_classes' => 'md-tabs',
			'active_tab' => 'archives',
			'elements' => $this->elements( $post_type ),
			'scope' => $scope,
			'tabs' => array(
				'archives' => array(
					'label' => __( 'Archive Title', 'md-sections' ),
					'context' => 'archives'
				),
				'category_entry' => array(
					'label' => __( 'Category Entry', 'md-sections' ),
					'context' => 'category_entry'
				)
			),
			'areas' => array(
				'archives' => array(
					'title' => __( 'Archive Title', 'md-sections' ),
					'description' => __( 'Drag items to reorder. Open one to set its position.', 'md-sections' ),
					'tab' => 'archives',
					'admin_callback' => array( $this, 'display_field' )
				),
				'category_entry' => array(
					'title' => __( 'Category Entry', 'md-sections' ),
					'description' => __( 'Details about each category, shown in its title when the loop lists posts by category.', 'md-sections' ),
					'tab' => 'category_entry'
				)
			)
		) );

		echo '</div>';
	}

	/**
	 * Render the option to hide the Archive Title items, under that area's heading.
	 *
	 * @since 1.2
	 */

	public function display_field() {
		$this->fields->field( 'display', array(
			'type' => 'checkbox',
			'options' => array(
				'hide_page_title' => __( 'Hide Archive Meta in Page Title', 'md-sections' )
			),
			'inherit' => array(
				'hide_page_title' => array(
					'on' => __( 'Hide in Page Title', 'md-sections' ),
					'off' => __( 'Show in Page Title', 'md-sections' )
				)
			),
			'description' => __( 'To show it further down the page, add a <b>Section Title</b> in the <b>Archives</b> tab.', 'md-sections' )
		) );
	}

	/**
	 * Prepare meta items available to the current post type.
	 *
	 * @since 1.0
	 */

	private function elements( $post_type ) {
		$elements = md_archive_meta_items( $post_type );

		foreach ( $elements as $id => $element )
			$elements[$id]['admin_callback'] = array( $this, 'item_fields' );

		return $elements;
	}

	/**
	 * Render every item's Position, then the item's own controls.
	 *
	 * @since 1.0
	 */

	public function item_fields( $group, $type, $fields, $row = array() ) {
		$fields->field( array( 'builder', $group, 'position' ), array(
			'type' => 'select',
			'col' => true,
			'label' => __( 'Position', 'md-sections' ),
			'default' => 'after_title',
			'options' => md_title_meta_positions()
		) );

		$this->item_settings( $group, $type, $fields, $row );
	}

	/**
	 * Render the fields an item lists, or its own admin_callback, then its
	 * description. Bylines use this too, so $fields is the current screen's.
	 *
	 * @since 1.2
	 */

	public function item_settings( $group, $type, $fields, $row = array() ) {
		$items = md_archive_meta_items();
		$item = $items[$type];
		$callback = $item['admin_callback'] ?? null;
		$settings = $item['fields'] ?? array();

		if ( is_callable( $callback ) )
			call_user_func( $callback, $group, $type, $fields, $row );
		else foreach ( $settings as $key => $setting )
			if ( isset( $setting['label'] ) )
				$fields->field( array( 'builder', $group, $key ), $setting );

		if ( ! empty( $item['description'] ) )
			$fields->description( $item['description'] );
	}

	/**
	 * Add Archive Meta to the page title and category entry titles, keyed
	 * by title position. The page title skips it when Meta is set to
	 * Hide in Page Title.
	 *
	 * @since 1.0
	 */

	public function title_meta( $meta, $area, $term = null, $post_type = '' ) {
		$is_hidden = $area === 'archives' && md_value( array(
			'key' => array( 'archive_meta', 'display', 'hide_page_title' ),
			'page' => true
		) );

		if ( ! $is_hidden )
			$meta = array_merge( $meta, md_get_archive_meta( $area, $term, $post_type ) );

		return $meta;
	}

	/**
	 * Offer site stats as byline items, so a single post or page can show
	 * the same counts an archive title does. Items opt in with singles.
	 * Bylines combine every item's options, so they're passed as plain lists.
	 *
	 * @since 1.0
	 */

	public function byline_items( $items ) {
		$meta_items = md_archive_meta_items();

		foreach ( $meta_items as $type => $item ) {
			if ( empty( $item['singles'] ) || isset( $items[$type] ) )
				continue;

			$settings = $item['fields'] ?? array();

			foreach ( $settings as $key => $setting )
				if ( isset( $setting['options'] ) )
					$settings[$key]['options'] = $this->sanitize()->choices( $setting['options'] );

			$item['fields'] = $settings;
			$item['template'] = array( $this, 'byline_item' );
			$item['admin_callback'] = array( $this, 'item_settings' );
			$items[$type] = $item;
		}

		return $items;
	}

	/**
	 * Render a stat as a byline item, with Archive Meta's value markup.
	 *
	 * @since 1.0
	 */

	public function byline_item( $fields ) {
		$type = $fields['builder_type'];
		$items = md_archive_meta_items();
		$item = $items[$type];
		$callback = $item['callback'] ?? null;

		if ( ! is_callable( $callback ) )
			return;

		$post_type = $fields['post_type'] ?? md_get_post_type();
		$value = call_user_func( $callback, $fields, $post_type );

		if ( ! $value )
			return;

		$icon = ! empty( $item['meta_icon'] ) ? md_icon( $item['meta_icon'] ) : '';

		echo '<span class="' . md_byline_classes( $fields, 'byline-' . str_replace( '_', '-', $type ) ) . '">' . $icon . '<span class="byline-value">' . md_archive_meta_value( $value ) . '</span></span>';
	}
}

new md_archive_meta;

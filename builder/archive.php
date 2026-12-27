<?php
/**
 * Configure and display reusable sections around archive loops.
 *
 * @since 1.0
 */

class md_archive_sections extends md_api {

	protected $main_query;
	protected $titled_entries = false;

	/**
	 * Register Archive Sections query hooks.
	 *
	 * @since 1.0
	 */

	public function actions() {
		add_filter( 'query_vars', array( $this, 'query_vars' ) );
	}

	/**
	 * Register the archive query variable available to extensions.
	 *
	 * @since 1.0
	 */

	public function query_vars( $vars ) {
		$vars[] = 'filter';

		return $vars;
	}

	/**
	 * Keep the main query available to Archive Sections without reading globals.
	 *
	 * @since 1.0
	 */

	public function pre_get_posts( $query ) {
		if ( $query->is_main_query() )
			$this->main_query = $query;
	}

	/**
	 * Register Sections under the shared Archive settings group.
	 *
	 * @since 1.0
	 */

	public function register() {
		$this->name = __( 'Archives', 'md-sections' );

		$fields = $this->fields();

		return array(
			'admin_page' => array(
				'name' => $this->name,
				'child_of' => array( 'archive', 'page_settings', 'author' ),
				'fields' => $fields
			),
			'term' => array(
				'name' => $this->name,
				'child_of' => array( 'archive', 'page_settings' ),
				'fields' => $fields
			)
		);
	}

	/**
	 * Build the storage schema from registered section elements. Elements that
	 * share a field name share its options, so each one's choices save.
	 *
	 * @since 1.0
	 */

	public function fields() {
		$fields = array(
			'name' => array( 'type' => 'text' ),
			'builder_type' => array( 'type' => 'text' ),
			'builder_area' => array( 'type' => 'text' ),
			'scope' => array(
				'type' => 'checkbox',
				'options' => array( 'post_type_only', 'paged' )
			)
		);

		$elements = $this->elements();

		foreach ( $elements as $element ) {
			$element_fields = $element['fields'] ?? array();

			if ( is_string( $element_fields ) )
				$element_fields = md_loads_settings() ? call_user_func( $element_fields ) : array();

			foreach ( $element_fields as $key => $field ) {
				if ( isset( $fields[$key]['options'], $field['options'] ) )
					$field['options'] = array_merge( $fields[$key]['options'], $field['options'] );

				$fields[$key] = $field;
			}
		}

		return array(
			'builder' => array(
				'type' => 'builder',
				'fields' => $fields
			)
		);
	}

	/**
	 * Render the before and after Loop builder areas.
	 *
	 * @since 1.0
	 */

	public function admin_fields() {
		$post_type = $this->fields->screen_post_type( true );

		echo '<div class="md-' . esc_attr( $this->_clean_id ) . ' md-tab-content">';

		$builder_args = $this->builder_args( $post_type, array(
			'title' => __( 'Add Sections', 'md-sections' ),
			'description' => __( 'Add reusable content before or after the archive entries.', 'md-sections' ),
			'before_loop' => __( 'Shown before the archive entries.', 'md-sections' ),
			'after_loop' => __( 'Shown after the archive entries and pagination.', 'md-sections' )
		) );

		if ( empty( $this->_get_screen['is_taxonomy'] ) && $post_type !== 'author' && get_post_type_object( $post_type ) )
			$builder_args['scope'] = true;

		if ( $post_type === 'author' ) {
			$builder_args['populate'] = true;
			$builder_args['save_empty'] = true;
			$builder_args['defaults'] = md_get_post_type_builder( 'archive_sections', 'author', true );
		}

		$this->fields->field( 'builder', $builder_args );

		echo '</div>';
	}

	/**
	 * Builder settings shared by every Sections screen, with the wording
	 * for its context.
	 *
	 * @since 1.0
	 */

	protected function builder_args( $post_type, $text ) {
		$builder_args = array(
			'type' => 'builder',
			'wrap_classes' => 'md-tabs',
			'title' => $text['title'],
			'description' => $text['description'],
			'active_tab' => 'before_loop',
			'elements' => $this->elements( $post_type ),
			'tabs' => array(
				'after_header' => __( 'After Header', 'md-sections' ),
				'before_loop' => __( 'Before Content', 'md-sections' ),
				'after_loop' => __( 'After Content', 'md-sections' ),
				'before_sidebar' => __( 'Before Sidebar', 'md-sections' ),
				'after_sidebar' => __( 'After Sidebar', 'md-sections' ),
				'before_footer' => __( 'Before Footer', 'md-sections' )
			),
			'areas' => array(
				'after_header' => array(
					'title' => __( 'After Header', 'md-sections' ),
					'description' => __( 'Shown full width under the header.', 'md-sections' ),
					'tab' => 'after_header'
				),
				'before_loop' => array(
					'title' => __( 'Before Content', 'md-sections' ),
					'description' => $text['before_loop'],
					'tab' => 'before_loop'
				),
				'after_loop' => array(
					'title' => __( 'After Content', 'md-sections' ),
					'description' => $text['after_loop'],
					'tab' => 'after_loop'
				),
				'before_sidebar' => array(
					'title' => __( 'Before Sidebar', 'md-sections' ),
					'description' => __( 'Shown before the sidebar widgets.', 'md-sections' ),
					'tab' => 'before_sidebar'
				),
				'after_sidebar' => array(
					'title' => __( 'After Sidebar', 'md-sections' ),
					'description' => __( 'Shown after the sidebar widgets.', 'md-sections' ),
					'tab' => 'after_sidebar'
				),
				'before_footer' => array(
					'title' => __( 'Before Footer', 'md-sections' ),
					'description' => __( 'Shown full width above the footer.', 'md-sections' ),
					'tab' => 'before_footer'
				)
			)
		);

		return $builder_args;
	}

	/**
	 * Section elements available to a post type. A callback takes ( $fields, $args )
	 * and outputs one root element. 'classes' => 'col-full' goes full width;
	 * 'fields' takes save rules or a function returning them.
	 *
	 * @since 1.0
	 */

	public function elements( $post_type = null ) {
		$elements = apply_filters( 'md_archive_sections_builder_elements', array() );

		if ( $post_type === 'author' )
			unset( $elements['taxonomy_filter'] );

		if ( $post_type )
			$elements = md_builder_items_for( $elements, $post_type );

		foreach ( $elements as $id => $element )
			if ( empty( $element['admin_callback'] ) )
				$elements[$id]['admin_callback'] = array( $this, 'element_fields' );

		return $elements;
	}

	/**
	 * Render the fields an element lists with a label, when it has no
	 * admin_callback of its own.
	 *
	 * @since 1.0
	 */

	public function element_fields( $group, $type, $fields, $row, $element ) {
		$settings = $element['fields'] ?? array();

		if ( ! is_array( $settings ) )
			return;

		foreach ( $settings as $key => $setting )
			if ( isset( $setting['label'] ) )
				$fields->field( array( 'builder', $group, $key ), $setting );
	}

	/**
	 * Attach Archive Sections to the existing Loop hooks.
	 *
	 * @since 1.0
	 */

	public function template() {
		add_action( 'md_hook_before_content_box', array( $this, 'after_header' ) );
		add_action( 'md_hook_content_box_top', array( $this, 'wide_before' ), 20 );
		add_action( 'md_hook_loop_before', array( $this, 'before_loop' ), 20 );
		add_action( 'md_hook_loop_after', array( $this, 'after_loop' ) );
		add_action( 'md_hook_content_box_bottom', array( $this, 'wide_after' ), 20 );
		add_action( 'md_hook_before_sidebar', array( $this, 'before_sidebar' ) );
		add_action( 'md_hook_after_sidebar', array( $this, 'after_sidebar' ) );
		add_action( 'md_hook_before_footer', array( $this, 'before_footer' ) );
		add_filter( 'md_loop_heading_offset', array( $this, 'heading_offset' ), 10, 2 );
	}

	/**
	 * Render sections full width under the header.
	 *
	 * @since 1.1
	 */

	public function after_header() {
		$this->html( 'after_header' );
	}

	/**
	 * Render Before Content sections full width under a Header Cover title,
	 * when the archive has no sidebar.
	 *
	 * @since 1.2
	 */

	public function wide_before() {
		if ( $this->is_wide( 'before_loop' ) )
			$this->html( 'before_loop' );
	}

	/**
	 * Render configured sections before the primary archive Loop.
	 *
	 * @since 1.0
	 */

	public function before_loop( $args = array() ) {
		if ( ! $this->is_wide( 'before_loop' ) )
			$this->html( 'before_loop', $args );
	}

	/**
	 * Render configured sections after the primary archive Loop.
	 *
	 * @since 1.0
	 */

	public function after_loop( $args = array() ) {
		if ( ! $this->is_wide( 'after_loop' ) )
			$this->html( 'after_loop', $args );
	}

	/**
	 * Render After Content sections full width under the content, when the
	 * archive has no sidebar.
	 *
	 * @since 1.2
	 */

	public function wide_after() {
		if ( $this->is_wide( 'after_loop' ) )
			$this->html( 'after_loop' );
	}

	/**
	 * Render sections before the sidebar widgets.
	 *
	 * @since 1.0
	 */

	public function before_sidebar() {
		$this->html( 'before_sidebar' );
	}

	/**
	 * Render sections after the sidebar widgets.
	 *
	 * @since 1.0
	 */

	public function after_sidebar() {
		$this->html( 'after_sidebar' );
	}

	/**
	 * Render sections full width above the footer.
	 *
	 * @since 1.1
	 */

	public function before_footer() {
		$this->html( 'before_footer' );
	}

	/**
	 * Render the elements assigned to a section area: full-width ones straight
	 * into the stack, neighbors sharing a row as grid items.
	 *
	 * @since 1.0
	 */

	protected function html( $area, $args = array() ) {
		if ( ! $this->in_context( $args ) )
			return;

		$output = $group = $anchor = '';
		$scroll = true;
		$is_row = $this->is_row( $area );
		$is_author = is_author() && empty( $args['query'] ) && empty( $args['in_loop'] );
		$post_type = $is_author ? 'author' : ( $args['loop']['post_type'] ?? md_get_post_type() );
		$builder = md_get_post_type_builder( $this->_clean_id, $post_type, $is_author );

		if ( ! $builder )
			return;

		$elements = $this->elements( $post_type );

		foreach ( $builder as $id => $fields ) {
			if ( md_builder_row_hidden( $fields ) )
				continue;

			$row_area = $fields['builder_area'] ?? '';

			if ( $row_area !== $area )
				continue;

			$type = $fields['builder_type'] ?? '';
			$callback = $elements[$type]['callback'] ?? null;

			if ( ! is_callable( $callback ) )
				continue;

			ob_start();

			$value = call_user_func( $callback, $fields, array(
				'id' => $id,
				'post_type' => $post_type,
				'main_query' => $this->main_query,
				'full_width' => $is_row,
				'anchor' => $anchor
			) );
			$html = ob_get_clean();

			if ( is_string( $value ) )
				$html .= $value;

			$html = trim( $html );

			if ( $html === '' )
				continue;

			$anchor = $type === 'section_title' ? md_section_title_id( $fields, $id ) : '';

			if ( $area === 'before_loop' && $type === 'section_title' )
				$this->titled_entries = true;

			if ( strpos( ' ' . ( $elements[$type]['classes'] ?? '' ) . ' ', ' col-full ' ) !== false ) {
				if ( $is_row && empty( $elements[$type]['row'] ) )
					$html = '<div class="section-row">' . $html . '</div>';

				$output .= $this->group( $group, $area, $scroll ) . $html;
				$group = '';
				$scroll = true;
			}
			else {
				$group .= $html;
				$scroll = $scroll && ( $elements[$type]['scroll'] ?? true );
			}
		}

		$output .= $this->group( $group, $area, $scroll );

		if ( $output && ! $is_row )
			$output = '<div class="archive-sections stack">' . $output . '</div>';

		echo $output;
	}

	/**
	 * Confirm the current Loop is the page's primary archive Loop. Date archives
	 * list posts only, so a post type's sections stay on its own archive.
	 *
	 * @since 1.0
	 */

	protected function in_context( $args ) {
		if ( ( ! is_home() && ! is_archive() ) || is_date() )
			return false;

		if ( ! empty( $args['query'] ) || ! empty( $args['in_loop'] ) )
			return false;

		return empty( $args['loop']['in_loop'] );
	}

	/**
	 * Whether an area prints full-width rows: After Header and Before Footer,
	 * unless something has already opened an .inner around it.
	 *
	 * @since 1.1
	 */

	protected function is_row( $area ) {
		$is_row = $area === 'after_header' || $area === 'before_footer' || $this->is_wide( $area );

		return $is_row && ! md_in_inner();
	}

	/**
	 * Whether the content areas print full-width rows: an archive with no
	 * sidebar, and for Before Content a Header Cover title above the content.
	 *
	 * @since 1.2
	 */

	protected function is_wide( $area ) {
		$is_wide = false;

		if ( ! md_has_sidebar() ) {
			if ( $area === 'before_loop' )
				$is_wide = (bool) md_has_header_cover( 'page' );
			elseif ( $area === 'after_loop' )
				$is_wide = true;
		}

		return $is_wide;
	}

	/**
	 * Wrap a run of neighboring sections so they share one row, which
	 * scrolls horizontally on mobile around the Loop unless one of its
	 * elements sets scroll to false.
	 *
	 * @since 1.0
	 */

	protected function group( $sections, $area, $scroll = true ) {
		if ( $sections === '' )
			return '';

		$classes = 'archive-sections-group columns-fluid-2 gap-single';

		if ( $scroll && in_array( $area, array( 'before_loop', 'after_loop' ), true ) )
			$classes .= ' scroll-mobile';

		$html = '<div class="' . esc_attr( $classes ) . '">' . $sections . '</div>';

		if ( $this->is_row( $area ) )
			$html = '<div class="section-row">' . $html . '</div>';

		return $html;
	}

	/**
	 * A Section Title before the archive's entries introduces them, so their
	 * headings drop a level under it.
	 *
	 * @since 1.2
	 */

	public function heading_offset( $offset, $loop ) {
		if ( $this->titled_entries && empty( $loop['query'] ) && empty( $loop['in_loop'] ) )
			$offset++;

		return $offset;
	}
}

new md_archive_sections;

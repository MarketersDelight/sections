<?php
/**
 * Query Loop widget: a compact list of posts from any post types, queried
 * like the Query Loop element, with rows each post type can fill in.
 *
 * @since 1.2
 */

class md_query_loop_widget extends WP_Widget {

	public $fields_parsed = array(
		'title' => '',
		'source' => array(),
		'context' => '',
		'items' => '',
		'orderby' => '',
		'order' => '',
		'taxonomy' => '',
		'terms' => '',
		'hide_images' => '',
		'link_text' => '',
		'link_url' => '',
		'empty' => ''
	);

	/**
	 * Setup Widget.
	 *
	 * @since 1.2
	 */

	public function __construct() {
		parent::__construct( 'md_query_loop_widget', __( 'MD &rarr; Query Loop', 'md-sections' ), array(
			'description' => __( 'A list of posts from any post types: the latest, related to the page, or sorted your way.', 'md-sections' ),
			'customize_selective_refresh' => true
		) );
	}

	/**
	 * Frontend widget template. With no posts, the title stays and the
	 * empty message shows in place of the list.
	 *
	 * @since 1.2
	 */

	public function widget( $args, $val ) {
		$rows = array();
		$val = wp_parse_args( (array) $val, $this->fields_parsed );
		$fields = $this->query_fields( $val );
		$query = md_query_loop_query( $fields, $this->id );
		$types = apply_filters( 'md_stream_types', array() );
		$show = array(
			'images' => empty( $val['hide_images'] ),
			'type' => count( $fields['source'] ) > 1,
			'term' => $fields['context'] !== 'related'
		);

		if ( $query ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$post_type = get_post_type();
				$rows[] = $this->row( $post_type, $types, $show );
			}

			wp_reset_postdata();
		}

		$title = apply_filters( 'widget_title', $val['title'], $val, $this->id_base );
		$empty = $val['empty'] ?: __( 'Nothing here yet.', 'md-sections' );

		include md_template( 'dropins', 'sections/widget', true );
	}

	/**
	 * Widget settings in the shape md_query_loop_query() reads.
	 *
	 * @since 1.2
	 */

	public function query_fields( $val ) {
		$source = array();

		foreach ( $val['source'] as $post_type )
			$source[$post_type] = true;

		if ( ! $source )
			$source['post'] = true;

		$fields = array(
			'source' => $source,
			'context' => 'latest',
			'items' => 5,
			'orderby' => $val['orderby'],
			'order' => $val['order'],
			'taxonomy' => $val['taxonomy'],
			'terms' => $val['terms']
		);

		if ( $val['context'] )
			$fields['context'] = $val['context'];

		if ( $val['items'] )
			$fields['items'] = $val['items'];

		return $fields;
	}

	/**
	 * One row for the current post: the Stream's default row, filled in by
	 * md_stream_row_{post_type}, then its date. $show turns off images, type and term.
	 *
	 * @since 1.2
	 */

	public function row( $post_type, $types, $show ) {
		$detail = $media = '';
		$size = 'thumbnail';
		$post_id = get_the_ID();
		$title = get_the_title();
		$link = get_permalink();
		$term = $this->term( $post_type, $post_id );

		if ( $show['type'] )
			$size = 'medium';

		$thumbnail = get_the_post_thumbnail( $post_id, $size );

		if ( $thumbnail )
			$media = '<span class="query-loop-thumb radius">' . $thumbnail . '</span>';

		if ( $term && $show['term'] )
			$detail = '<span class="byline-item">' . md_icon( 'tags' ) . esc_html( $term->name ) . '</span>';

		if ( $term && ! $media )
			$media = md_category_icon( $term );

		$row = apply_filters( "md_stream_row_{$post_type}", array(
			'post_id' => $post_id,
			'title' => $title,
			'link' => $link,
			'media' => $media,
			'detail' => $detail
		) );

		$row['media'] = apply_filters( 'md_stream_row_media', $row['media'], $post_id, $post_type );

		if ( ! $show['images'] )
			$row['media'] = '';

		$time = get_post_time( 'U', true, $post_id );
		$now = time();
		$ago = human_time_diff( $time, $now );
		$date = sprintf( __( '%s ago', 'md-sections' ), $ago );
		$row['detail'] .= '<span class="byline-item">' . esc_html( $date ) . '</span>';

		if ( $show['type'] ) {
			$icon = $this->icon( $post_type, $types );
			$label = $this->label( $post_type, $types );
			$row['detail'] = '<span class="byline-item">' . md_icon( $icon ) . esc_html( $label ) . '</span>' . $row['detail'];
		}

		return $row;
	}

	/**
	 * The post's first term from its post type's first public hierarchical
	 * taxonomy, or null.
	 *
	 * @since 1.2
	 */

	public function term( $post_type, $post_id ) {
		$term = null;
		$taxonomies = get_object_taxonomies( $post_type, 'objects' );

		foreach ( $taxonomies as $taxonomy ) {
			if ( $term !== null || ! $taxonomy->public || ! $taxonomy->hierarchical )
				continue;

			$terms = get_the_terms( $post_id, $taxonomy->name );
			$term = false;

			if ( $terms )
				$term = $terms[0];
		}

		return $term ?: null;
	}

	/**
	 * A post type's icon from md_stream_types, else a page.
	 *
	 * @since 1.2
	 */

	public function icon( $post_type, $types ) {
		$icon = 'file';

		if ( ! empty( $types[$post_type]['icon'] ) )
			$icon = $types[$post_type]['icon'];

		return $icon;
	}

	/**
	 * A post type's label: its md_stream_types label when a drop-in sets
	 * one, else its singular name.
	 *
	 * @since 1.2
	 */

	public function label( $post_type, $types ) {
		$label = get_post_type_object( $post_type )->labels->singular_name;

		if ( ! empty( $types[$post_type]['label'] ) )
			$label = ucfirst( $types[$post_type]['label'] );

		return $label;
	}

	/**
	 * Admin settings template.
	 *
	 * @since 1.2
	 */

	public function form( $val ) {
		$val = wp_parse_args( (array) $val, $this->fields_parsed );
		$sources = md_post_type_options();
		$taxonomies = md_query_loop_taxonomies();

		include md_template( 'dropins', 'sections/admin/widget', true );
	}

	/**
	 * Sanitize widget settings on save.
	 *
	 * @since 1.2
	 */

	public function update( $new, $val ) {
		$save = array();
		$sanitize = new md_sanitize;
		$new = wp_parse_args( (array) $new, $this->fields_parsed );
		$taxonomy = sanitize_key( $new['taxonomy'] );
		$taxonomies = md_query_loop_taxonomies();
		$sources = md_post_type_options();
		$source_keys = array_keys( $sources );
		$source = array_intersect( (array) $new['source'], $source_keys );

		$save['title'] = $sanitize->text( $new['title'] );
		$save['source'] = array_values( $source );
		$save['context'] = in_array( $new['context'], array( 'current', 'related' ), true ) ? $new['context'] : '';
		$save['items'] = $sanitize->number( $new['items'], array( 'min' => 1, 'max' => 20, 'step' => 1 ) );
		$save['orderby'] = in_array( $new['orderby'], array( 'title', 'modified', 'comment_count', 'menu_order', 'rand' ), true ) ? $new['orderby'] : '';
		$save['order'] = $new['order'] === 'ASC' ? 'ASC' : '';
		$save['taxonomy'] = isset( $taxonomies[$taxonomy] ) ? $taxonomy : '';
		$save['terms'] = $sanitize->text( $new['terms'] );
		$save['hide_images'] = empty( $new['hide_images'] ) ? '' : 1;
		$save['link_text'] = $sanitize->text( $new['link_text'] );
		$save['link_url'] = esc_url_raw( $new['link_url'] );
		$save['empty'] = $sanitize->text( $new['empty'] );

		return $save;
	}

}

<p>
	<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title', 'md-sections' ); ?>:</label>
	<input type="text" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" value="<?php echo esc_attr( $val['title'] ); ?>" class="widefat" placeholder="<?php esc_attr_e( 'Latest posts', 'md-sections' ); ?>" />
</p>

<p><?php esc_html_e( 'Post types', 'md-sections' ); ?>:</p>

<p>
	<?php foreach ( $sources as $post_type => $name ) : ?>
	<input type="checkbox" id="<?php echo esc_attr( $this->get_field_id( 'source' ) . '-' . $post_type ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'source' ) ); ?>[]" value="<?php echo esc_attr( $post_type ); ?>"<?php checked( in_array( $post_type, $val['source'], true ) ); ?> class="checkbox" />
	<label for="<?php echo esc_attr( $this->get_field_id( 'source' ) . '-' . $post_type ); ?>"><?php echo esc_html( $name ); ?></label><br />
	<?php endforeach; ?>
</p>

<p>
	<label for="<?php echo esc_attr( $this->get_field_id( 'context' ) ); ?>"><?php esc_html_e( 'Show', 'md-sections' ); ?>:</label>
	<select id="<?php echo esc_attr( $this->get_field_id( 'context' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'context' ) ); ?>" class="widefat">
		<option value=""<?php selected( $val['context'], '' ); ?>><?php esc_html_e( 'Latest posts', 'md-sections' ); ?></option>
		<option value="current"<?php selected( $val['context'], 'current' ); ?>><?php esc_html_e( 'Matching the current archive, author or search', 'md-sections' ); ?></option>
		<option value="related"<?php selected( $val['context'], 'related' ); ?>><?php esc_html_e( 'Related to this post (same category)', 'md-sections' ); ?></option>
	</select>
</p>

<p>
	<label for="<?php echo esc_attr( $this->get_field_id( 'items' ) ); ?>"><?php esc_html_e( 'Number of posts', 'md-sections' ); ?>:</label><br />
	<input type="number" id="<?php echo esc_attr( $this->get_field_id( 'items' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'items' ) ); ?>" value="<?php echo esc_attr( $val['items'] ); ?>" class="widefat" placeholder="5" min="1" max="20" style="width: 25%;" />
</p>

<p>
	<label for="<?php echo esc_attr( $this->get_field_id( 'orderby' ) ); ?>"><?php esc_html_e( 'Sort by', 'md-sections' ); ?>:</label>
	<select id="<?php echo esc_attr( $this->get_field_id( 'orderby' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'orderby' ) ); ?>" class="widefat">
		<option value=""<?php selected( $val['orderby'], '' ); ?>><?php esc_html_e( 'Date', 'md-sections' ); ?></option>
		<option value="modified"<?php selected( $val['orderby'], 'modified' ); ?>><?php esc_html_e( 'Last updated', 'md-sections' ); ?></option>
		<option value="comment_count"<?php selected( $val['orderby'], 'comment_count' ); ?>><?php esc_html_e( 'Most comments', 'md-sections' ); ?></option>
		<option value="title"<?php selected( $val['orderby'], 'title' ); ?>><?php esc_html_e( 'Title', 'md-sections' ); ?></option>
		<option value="menu_order"<?php selected( $val['orderby'], 'menu_order' ); ?>><?php esc_html_e( 'Menu order', 'md-sections' ); ?></option>
		<option value="rand"<?php selected( $val['orderby'], 'rand' ); ?>><?php esc_html_e( 'Random', 'md-sections' ); ?></option>
	</select>
</p>

<p>
	<label for="<?php echo esc_attr( $this->get_field_id( 'order' ) ); ?>"><?php esc_html_e( 'Order', 'md-sections' ); ?>:</label>
	<select id="<?php echo esc_attr( $this->get_field_id( 'order' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'order' ) ); ?>" class="widefat">
		<option value=""<?php selected( $val['order'], '' ); ?>><?php esc_html_e( 'Descending', 'md-sections' ); ?></option>
		<option value="ASC"<?php selected( $val['order'], 'ASC' ); ?>><?php esc_html_e( 'Ascending', 'md-sections' ); ?></option>
	</select>
</p>

<p>
	<label for="<?php echo esc_attr( $this->get_field_id( 'taxonomy' ) ); ?>"><?php esc_html_e( 'Only from', 'md-sections' ); ?>:</label>
	<select id="<?php echo esc_attr( $this->get_field_id( 'taxonomy' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'taxonomy' ) ); ?>" class="widefat">
		<option value=""<?php selected( $val['taxonomy'], '' ); ?>><?php esc_html_e( 'Any taxonomy', 'md-sections' ); ?></option>
		<?php foreach ( $taxonomies as $taxonomy => $name ) : ?>
		<option value="<?php echo esc_attr( $taxonomy ); ?>"<?php selected( $val['taxonomy'], $taxonomy ); ?>><?php echo esc_html( $name ); ?></option>
		<?php endforeach; ?>
	</select>
</p>

<p>
	<label for="<?php echo esc_attr( $this->get_field_id( 'terms' ) ); ?>"><?php esc_html_e( 'Terms', 'md-sections' ); ?>:</label>
	<input type="text" id="<?php echo esc_attr( $this->get_field_id( 'terms' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'terms' ) ); ?>" value="<?php echo esc_attr( $val['terms'] ); ?>" class="widefat" placeholder="<?php esc_attr_e( 'Slugs or IDs, comma separated', 'md-sections' ); ?>" />
</p>

<p>
	<input type="checkbox" id="<?php echo esc_attr( $this->get_field_id( 'hide_images' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'hide_images' ) ); ?>" value="1"<?php checked( ! empty( $val['hide_images'] ) ); ?> class="checkbox" />
	<label for="<?php echo esc_attr( $this->get_field_id( 'hide_images' ) ); ?>"><?php esc_html_e( 'Hide images', 'md-sections' ); ?></label>
</p>

<p>
	<label for="<?php echo esc_attr( $this->get_field_id( 'link_text' ) ); ?>"><?php esc_html_e( 'Link text', 'md-sections' ); ?>:</label>
	<input type="text" id="<?php echo esc_attr( $this->get_field_id( 'link_text' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'link_text' ) ); ?>" value="<?php echo esc_attr( $val['link_text'] ); ?>" class="widefat" placeholder="<?php esc_attr_e( 'See all →', 'md-sections' ); ?>" />
</p>

<p>
	<label for="<?php echo esc_attr( $this->get_field_id( 'link_url' ) ); ?>"><?php esc_html_e( 'Link URL', 'md-sections' ); ?>:</label>
	<input type="url" id="<?php echo esc_attr( $this->get_field_id( 'link_url' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'link_url' ) ); ?>" value="<?php echo esc_attr( $val['link_url'] ); ?>" class="widefat" />
</p>

<p>
	<label for="<?php echo esc_attr( $this->get_field_id( 'empty' ) ); ?>"><?php esc_html_e( 'Message when there are no posts', 'md-sections' ); ?>:</label>
	<input type="text" id="<?php echo esc_attr( $this->get_field_id( 'empty' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'empty' ) ); ?>" value="<?php echo esc_attr( $val['empty'] ); ?>" class="widefat" placeholder="<?php esc_attr_e( 'Nothing here yet.', 'md-sections' ); ?>" />
</p>

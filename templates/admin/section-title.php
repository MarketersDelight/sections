<div class="md-section-title md-tabs">

	<div class="nav-tab-wrapper">
		<a href="#" class="md-tab nav-tab nav-tab-active" data-md-tab="md-section-title-content"><?php echo __( 'Content', 'md-sections' ); ?></a>
		<a href="#" class="md-tab nav-tab" data-md-tab="md-section-title-image"><?php echo __( 'Image', 'md-sections' ); ?></a>
		<a href="#" class="md-tab nav-tab" data-md-tab="md-section-title-cover"><?php echo __( 'Cover', 'md-sections' ); ?></a>
		<a href="#" class="md-tab nav-tab" data-md-tab="md-section-title-cta"><?php echo __( 'Call to action', 'md-sections' ); ?></a>
	</div>

	<div class="md-section-title-content md-tab-content active">

		<div class="md-builder-fields">
			<?php $fields->field( array( 'builder', $group, 'section_lede' ), array(
				'type' => 'text',
				'label' => __( 'Lede', 'md-sections' ),
				'description' => __( 'A short label shown above the title.', 'md-sections' )
			) ); ?>

			<div class="md-section-title-field">

				<div class="md-section-title-heading">
					<?php $fields->field( array( 'builder', $group, 'section_heading' ), array(
						'type' => 'select',
						'empty_label' => __( 'H2', 'md-sections' ),
						'options' => array(
							'h3' => __( 'H3', 'md-sections' )
						)
					) ); ?>
				</div>

				<?php $fields->field( array( 'builder', $group, 'section_title' ), array(
					'type' => 'text',
					'label' => __( 'Title', 'md-sections' )
				) ); ?>

			</div>

			<?php
			$fields->field( array( 'builder', $group, 'section_icon' ), array(
				'type' => 'select',
				'col' => true,
				'label' => __( 'Icon', 'md-sections' ),
				'description' => __( 'Shows beside the title, or before the lede when there is one.', 'md-sections' ),
				'empty_label' => __( 'No icon', 'md-sections' ),
				'options' => md_get_icons( 'options' )
			) );

			$fields->field( array( 'builder', $group, 'section_color' ), array(
				'type' => 'color',
				'col' => true,
				'label' => __( 'Icon color', 'md-sections' )
			) );

			$fields->field( array( 'builder', $group, 'section_url' ), array(
				'type' => 'url',
				'label' => __( 'Title link', 'md-sections' ),
				'description' => __( 'Links the title to a page, like the archive this section lists.', 'md-sections' )
			) );

			$fields->field( array( 'builder', $group, 'section_text' ), array(
				'type' => 'textarea',
				'label' => __( 'Text', 'md-sections' ),
				'rows' => 3
			) );

			if ( ! empty( $element['archive_meta'] ) )
				$fields->field( array( 'builder', $group, 'section_display' ), array(
					'type' => 'checkbox',
					'options' => array(
						'archive_meta' => __( 'Show Archive Meta', 'md-sections' )
					),
					'description' => __( 'Set up in the <b>Meta</b> tab, where you can also hide it in the Page Title.', 'md-sections' )
				) );
			?>
		</div>

	</div>

	<div class="md-section-title-image md-tab-content">
		<?php md_featured_media_admin( $media_fields, $media_prefix, array(
			'image_only' => true,
			'position_label' => __( 'Left, beside the title (default)', 'md-sections' ),
			'remove' => false
		) ); ?>
	</div>

	<div class="md-section-title-cover md-tab-content">

		<div class="columns-2 columns-single">

			<div class="col col1">
				<?php $fields->field( array( 'builder', $group, 'section_cover', 'photo' ), array(
					'type' => 'upload',
					'label' => __( 'Background image', 'md-sections' ),
					'upload_type' => 'media'
				) ); ?>
			</div>

			<div class="col col2">

				<div class="mb-single">
					<?php $fields->field( array( 'builder', $group, 'section_cover', 'bg_color' ), array(
						'type' => 'color',
						'label' => __( 'Background color', 'md-sections' )
					) ); ?>
				</div>

				<div class="mb-single">
					<?php $fields->field( array( 'builder', $group, 'section_cover', 'display' ), array(
						'type' => 'checkbox',
						'label' => __( 'Cover settings', 'md-sections' ),
						'options' => array(
							'alternate' => __( 'Use dark text', 'md-sections' ),
							'disable_overlay' => __( 'Remove overlay', 'md-sections' )
						)
					) ); ?>
				</div>

			</div>

		</div>

	</div>

	<div class="md-section-title-cta md-tab-content">
		<?php md_page_cta_admin( $cta_fields, $cta_prefix, false ); ?>
	</div>

</div>

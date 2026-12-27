<?php echo $args['before_widget']; ?>

<?php if ( $title )
	echo $args['before_title'] . wp_kses_post( $title ) . $args['after_title']; ?>

<?php if ( $rows ) : ?>

<ol class="query-loop-list columns gap-half mb-none<?php echo $show['type'] ? ' is-mixed' : ''; ?>">

	<?php foreach ( $rows as $row ) : ?>

	<li class="query-loop-row fl items-start gap-half mb-none relative">

		<?php if ( $row['media'] ) : ?>
		<span class="query-loop-row-media shrink"><?php echo $row['media']; ?></span>
		<?php endif; ?>

		<div class="grow">

			<p class="bold has-headline-link-color mb-none"><a href="<?php echo esc_url( $row['link'] ); ?>" class="clickable"><?php echo wp_kses_post( $row['title'] ); ?></a></p>

			<div class="byline tiny"><?php echo wp_kses_post( $row['detail'] ); ?></div>

		</div>

	</li>

	<?php endforeach; ?>

</ol>

<?php else : ?>

<p class="query-loop-empty has-muted-color mb-none"><?php echo esc_html( $empty ); ?></p>

<?php endif; ?>

<?php if ( $val['link_text'] && $val['link_url'] ) : ?>

<a href="<?php echo esc_url( $val['link_url'] ); ?>" class="query-loop-more mt-half"><?php echo esc_html( $val['link_text'] ); ?></a>

<?php endif; ?>

<?php echo $args['after_widget']; ?>

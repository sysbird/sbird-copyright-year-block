<?php
/**
 * PHP file to use when rendering the block type on the server to show on the front end.
 *
 * The following variables are exposed to the file:
 *     $attributes (array): The block attributes.
 *     $content (string): The block default content.
 *     $block (WP_Block): The block instance.
 *
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */
?>
<p <?php echo get_block_wrapper_attributes(); ?>>
	<?php
	$oldest_post_ids = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'ASC',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	$current_year = wp_date( 'Y' );
	$oldest_year  = $current_year;

	if ( ! empty( $oldest_post_ids ) ) {
		$oldest_year = get_the_date( 'Y', $oldest_post_ids[0] );
	}

	echo esc_html( $oldest_year . ' - ' . $current_year );
	?>
</p>

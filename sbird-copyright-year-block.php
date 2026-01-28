<?php
/**
 * Plugin Name:       sBird Copyright Year Block
 * Description:       Example block scaffolded with Create Block tool.
 * Version:           0.1.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Author:            The WordPress Contributors
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sbird-copyright-year-block
 *
 * @package CreateBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
function sbird_copyright_year_block_block_init() {
	$build_dir = __DIR__ . '/build';
	if ( file_exists( $build_dir . '/block.json' ) ) {
		register_block_type( $build_dir );
		return;
	}

	register_block_type( __DIR__ );
}
add_action( 'init', 'sbird_copyright_year_block_block_init' );

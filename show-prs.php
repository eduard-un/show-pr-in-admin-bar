<?php
/**
 * Plugin Name: Show PRs
 * Description: Adds a menu to the admin bar to show the current PR of specified folders in the active theme.
 * Version: 1.0
 * Author: Eduard Ungureanu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

require_once plugin_dir_path( __FILE__ ) . 'get-branch.php';

add_action( 'admin_bar_menu', 'show_prs_admin_bar_menu', 999 );

function show_prs_admin_bar_menu( $wp_admin_bar ) {
	$theme_dir = get_stylesheet_directory();

	$folders = [
		'.',
		'ai-app',
		'cloud',
		'common',
		'core',
		'epanel',
		'includes/builder-5',
		'includes/builder',
	];

	$wp_admin_bar->add_node( [
		'id'    => 'show_prs',
		'title' => 'Show PRs',
		'href'  => '#',
	] );

	foreach ( $folders as $folder ) {
		$path = realpath( $theme_dir . '/' . $folder );
		$branch = 'Invalid path';

		if ( $path ) {
			$branch = get_current_branch( $path );
		}

		$wp_admin_bar->add_node( [
			'id'     => 'show_prs_' . sanitize_title( $folder ),
			'parent' => 'show_prs',
			'title'  => $folder . ' is on ' . $branch,
			'href'   => '#',
		] );
	}
}

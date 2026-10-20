<?php
/**
 * Plugin Name: Show PRs
 * Description: Adds a menu to the admin bar to show the current PR of specified folders in the active theme, and flags folders that aren't on the configured base branch.
 * Version: 1.1
 * Author: Eduard Ungureanu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

require_once plugin_dir_path( __FILE__ ) . 'get-branch.php';
require_once plugin_dir_path( __FILE__ ) . 'settings.php';

add_action( 'admin_bar_menu', 'show_prs_admin_bar_menu', 999 );
add_action( 'wp_footer', 'show_prs_render_pills' );

/**
 * Folders, relative to the active theme, whose branch is monitored.
 *
 * @return string[]
 */
function show_prs_get_folders() {
	return [
		'.',
		'ai-app',
		'cloud',
		'common',
		'core',
		'epanel',
		'includes/builder-5',
		'includes/builder',
	];
}

/**
 * Get the current branch of each monitored folder.
 *
 * @return array<string, string|WP_Error> Branch name (or WP_Error) keyed by folder.
 */
function show_prs_get_branches() {
	static $branches = null;

	if ( null !== $branches ) {
		return $branches;
	}

	$theme_dir = get_stylesheet_directory();
	$branches  = [];

	foreach ( show_prs_get_folders() as $folder ) {
		$path = realpath( $theme_dir . '/' . $folder );

		$branches[ $folder ] = $path
			? get_current_branch( $path )
			: new WP_Error( 'show_prs_invalid_path', 'Invalid path' );
	}

	return $branches;
}

/**
 * Get the monitored folders that are on a different branch than the base branch.
 *
 * Folders that don't exist or aren't in a Git repository are skipped.
 *
 * @return array<string, string> Branch name keyed by folder.
 */
function show_prs_get_mismatched_branches() {
	$base = show_prs_get_base_branch();

	if ( '' === $base ) {
		return [];
	}

	return array_filter( show_prs_get_branches(), function ( $branch ) use ( $base ) {
		return ! is_wp_error( $branch ) && $branch !== $base;
	} );
}

function show_prs_admin_bar_menu( $wp_admin_bar ) {
	$wp_admin_bar->add_node( [
		'id'    => 'show_prs',
		'title' => 'Show PRs',
		'href'  => current_user_can( 'manage_options' ) ? admin_url( 'options-general.php?page=show-prs' ) : '#',
	] );

	foreach ( show_prs_get_branches() as $folder => $branch ) {
		$wp_admin_bar->add_node( [
			'id'     => 'show_prs_' . sanitize_title( $folder ),
			'parent' => 'show_prs',
			'title'  => $folder . ' is on ' . ( is_wp_error( $branch ) ? $branch->get_error_message() : $branch ),
			'href'   => '#',
		] );
	}
}

/**
 * Whether the current request is the Visual Builder's top window.
 *
 * The VB loads the page canvas in an iframe with `app_window=1`; the pills are
 * only rendered in the top window so they don't end up inside the canvas.
 *
 * @return bool
 */
function show_prs_is_vb_top_window() {
	if ( ! function_exists( 'et_core_is_fb_enabled' ) || ! et_core_is_fb_enabled() ) {
		return false;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only check.
	return ! ( isset( $_GET['app_window'] ) && '1' === $_GET['app_window'] );
}

function show_prs_render_pills() {
	if ( ! current_user_can( 'manage_options' ) || ! show_prs_is_vb_top_window() ) {
		return;
	}

	$mismatched = show_prs_get_mismatched_branches();

	if ( empty( $mismatched ) ) {
		return;
	}

	$title = 'Expected ' . show_prs_get_base_branch();
	?>
	<?php // `et-vb-top-window-ui` opts out of the VB's rule hiding everything else in the top window. ?>
	<div id="show-prs-pills" class="et-vb-top-window-ui" role="status">
		<?php foreach ( $mismatched as $folder => $branch ) : ?>
			<span class="show-prs-pill" title="<?php echo esc_attr( $title ); ?>">
				<span class="show-prs-pill-folder"><?php echo esc_html( $folder ); ?></span>
				<?php echo esc_html( $branch ); ?>
			</span>
		<?php endforeach; ?>
		<button type="button" class="show-prs-pills-close" aria-label="Hide branch warnings" onclick="this.parentNode.remove();">&times;</button>
	</div>
	<style>
		#show-prs-pills {
			position: fixed;
			bottom: 16px;
			left: 50%;
			transform: translateX(-50%);
			z-index: 2147483647;
			display: flex;
			flex-wrap: wrap;
			justify-content: center;
			align-items: center;
			gap: 6px;
			max-width: calc(100vw - 32px);
			pointer-events: none;
			font: 15px/1.4 -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
		}
		#show-prs-pills .show-prs-pill {
			pointer-events: auto;
			padding: 12px 24px;
			border-radius: 999px;
			background: var(--app-color, #b32d2e);
			color: #fff;
			box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
			white-space: nowrap;
		}
		#show-prs-pills .show-prs-pill-folder {
			margin-right: 4px;
			font-weight: 600;
			opacity: 0.8;
		}
		#show-prs-pills .show-prs-pills-close {
			pointer-events: auto;
			width: 45px;
			height: 45px;
			padding: 0;
			border: 0;
			border-radius: 50%;
			background: #1d2327;
			color: #fff;
			font-size: 24px;
			line-height: 45px;
			box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
			cursor: pointer;
		}
	</style>
	<?php
}

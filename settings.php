<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

add_action( 'admin_menu', 'show_prs_add_settings_page' );
add_action( 'admin_init', 'show_prs_register_settings' );

/**
 * Get the base branch the monitored folders are expected to be on.
 *
 * @return string The branch name, or an empty string if not set.
 */
function show_prs_get_base_branch() {
	return trim( (string) get_option( 'show_prs_base_branch', '' ) );
}

function show_prs_add_settings_page() {
	add_options_page( 'Show PRs', 'Show PRs', 'manage_options', 'show-prs', 'show_prs_render_settings_page' );
}

function show_prs_register_settings() {
	register_setting( 'show_prs', 'show_prs_base_branch', [
		'type'              => 'string',
		'sanitize_callback' => 'show_prs_sanitize_branch',
		'default'           => '',
	] );

	add_settings_section( 'show_prs_main', '', '__return_false', 'show-prs' );

	add_settings_field(
		'show_prs_base_branch',
		'Base branch',
		'show_prs_render_base_branch_field',
		'show-prs',
		'show_prs_main',
		[ 'label_for' => 'show_prs_base_branch' ]
	);
}

function show_prs_sanitize_branch( $value ) {
	return trim( sanitize_text_field( (string) $value ) );
}

function show_prs_render_base_branch_field() {
	?>
	<input type="text" id="show_prs_base_branch" name="show_prs_base_branch" class="regular-text code" value="<?php echo esc_attr( show_prs_get_base_branch() ); ?>" placeholder="release-5.17" />
	<p class="description">Folders on a different branch are shown as pills at the bottom of every page. Leave empty to disable.</p>
	<?php
}

function show_prs_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$base = show_prs_get_base_branch();
	?>
	<div class="wrap">
		<h1>Show PRs</h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'show_prs' );
			do_settings_sections( 'show-prs' );
			submit_button();
			?>
		</form>

		<h2>Current branches</h2>
		<table class="widefat striped" style="max-width: 800px;">
			<thead>
				<tr>
					<th>Folder</th>
					<th>Branch</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( show_prs_get_branches() as $folder => $branch ) : ?>
					<?php $is_mismatch = '' !== $base && ! is_wp_error( $branch ) && $branch !== $base; ?>
					<tr>
						<td><code><?php echo esc_html( $folder ); ?></code></td>
						<td<?php echo $is_mismatch ? ' style="color: #b32d2e; font-weight: 600;"' : ''; ?>>
							<?php echo esc_html( is_wp_error( $branch ) ? $branch->get_error_message() : $branch ); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

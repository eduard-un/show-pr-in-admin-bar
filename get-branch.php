<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Get the current Git branch of a directory.
 *
 * @param string $dir The directory path.
 * @return string|WP_Error The branch name (or short commit hash when detached), or WP_Error.
 */
function get_current_branch( $dir ) {
    $original_dir = $dir;

    while ( $dir !== '/' && ! empty( $dir ) ) {
        $git_file = rtrim( $dir, '/' ) . '/.git';

        // Check if .git is a directory or a file (for worktrees/submodules).
        if ( is_dir( $git_file ) ) {
            $head_file = $git_file . '/HEAD';
        } elseif ( is_file( $git_file ) ) {
            $git_content = file_get_contents( $git_file );
            if ( $git_content !== false && preg_match( '/^gitdir: (.+)$/', $git_content, $matches ) ) {
                $git_dir_path = trim( $matches[1] );
                // If the path is relative, it's relative to the .git file's directory.
                if ( substr( $git_dir_path, 0, 1 ) !== '/' ) {
                    $git_dir_path = $dir . '/' . $git_dir_path;
                }
                $head_file = realpath( $git_dir_path ) . '/HEAD';
            } else {
                $dir = dirname( $dir );
                continue;
            }
        } else {
            $dir = dirname( $dir );
            continue;
        }

        if ( is_file( $head_file ) ) {
            $head = file_get_contents( $head_file );
            if ( $head !== false ) {
                $head = trim( $head );
                if ( preg_match( '#^ref: refs/heads/(.+)#', $head, $matches ) ) {
                    return $matches[1];
                } else {
                    // Detached HEAD or other ref, show commit hash or ref name.
                    return substr( $head, 0, 7 ); 
                }
            }
        }

        // If we found a .git but couldn't resolve the branch, stop searching upwards.
        return new WP_Error( 'show_prs_branch_not_found', 'Git repo - branch not found' );
    }

    return new WP_Error( 'show_prs_not_a_repo', 'Not a Git repository' );
}

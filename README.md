# Show PRs in Admin Bar

A simple WordPress plugin that adds a "Show PRs" menu to the admin bar. This menu displays the current Git branch for a predefined list of folders within the active theme, which is useful for developers working with multiple repositories or submodules in a theme.

## Features

- Adds a top-level menu item "Show PRs" to the WordPress admin bar.
- Displays the current Git branch for specified folders inside the active theme directory.
- Traverses parent directories to find the correct Git repository, making it compatible with sub-folder setups.
- Handles Git worktrees and submodules.

## Monitored Folders

The plugin is configured to check the following folders within the active theme (`wp-content/themes/your-theme/`):

- `.` (the theme root)
- `ai-app`
- `cloud`
- `common`
- `core`
- `epanel`
- `includes/builder-5`
- `includes/builder`

## Installation

1.  Download the plugin files.
2.  Upload the `show-prs` folder to the `/wp-content/plugins/` directory of your WordPress installation.
3.  Activate the plugin through the 'Plugins' menu in WordPress.

Once activated, the "Show PRs" menu will be visible in the admin bar.

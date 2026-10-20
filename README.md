# Show PRs in Admin Bar

A simple WordPress plugin that adds a "Show PRs" menu to the admin bar. This menu displays the current Git branch for a predefined list of folders within the active theme, which is useful for developers working with multiple repositories or submodules in a theme.

## Features

- Adds a top-level menu item "Show PRs" to the WordPress admin bar.
- Displays the current Git branch for specified folders inside the active theme directory.
- Traverses parent directories to find the correct Git repository, making it compatible with sub-folder setups.
- Handles Git worktrees and submodules.
- Base branch setting (**Settings → Show PRs**): any monitored folder on a different branch is shown as a pill fixed to the bottom of the Divi Visual Builder (administrators only; not shown on the front end or in wp-admin). Folders that don't exist or aren't in a Git repository are ignored. The settings page also lists the current branch of every folder.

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

Once activated, the "Show PRs" menu will be visible in the admin bar. Go to **Settings → Show PRs** and enter your base branch (e.g. `release-5.17`) to get the warnings in the Visual Builder.

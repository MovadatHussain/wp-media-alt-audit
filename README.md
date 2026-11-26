# media-alt-audit

Find images with missing alternative text in the media library.

## Install and try

Copy this repository into `wp-content/plugins/wp-media-alt-audit` on a WordPress test site (PHP 7.4+). Activate it in Plugins.

Run wp media-alt-audit on a WordPress site with WP-CLI. The report includes IDs and titles. Decorative images can intentionally have empty alternative text and need editorial review.

## Check

From the WordPress installation root, run:

```sh
wp plugin activate wp-media-alt-audit
wp eval-file wp-content/plugins/wp-media-alt-audit/checks/smoke.php
```

The smoke check exercises the plugin in a loaded WordPress environment. Deactivate from Plugins to disable the feature.

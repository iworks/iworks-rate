# iWorks Rate Module

A reusable WordPress module that displays dashboard notifications for your plugin:

- **"Thank you" notice** — asks the user to rate the plugin on WordPress.org,
  shown 7–14 days after the first registration (randomized).
- **Anniversary notice** — celebrates yearly milestones of plugin usage,
  with a dedicated first-year message.
- **Dismissal and snoozing** — every notice can be dismissed or snoozed
  (4–6 weeks for review-related clicks, about two months after a donation click).
- **Donation and support links** — Ko-fi links with UTM tracking, plus an
  optional "Settings" link on the Plugins screen.
- **Cross-promotion** — an optional sidebar widget promoting
  "OG — Better Share on Social Media".
- **Widgets** — the `iworks_rate_love` and `iworks_rate_assistance` filters
  render donate and support boxes inside your own settings pages.

Notices appear only on the Dashboard screen and never on mobile devices.
All data is stored in a single site option (`iworks_rates`), network-wide on multisite.

# Usage

1. Add this repository to your plugin as a **submodule**, or copy it, for example
   under `vendor/iworks/rate/`.

2. Include the `rate.php` file in your main plugin file.

3. Fire the `iworks-register-plugin` action with the parameters described below.

4. Done!

## Example

```php
<?php
// Load the iWorks Rate module.
include_once 'vendor/iworks/rate/rate.php';

// Register the current plugin.
do_action(
	'iworks-register-plugin',
	/* plugin ID    */ plugin_basename( __FILE__ ), // 1.
	/* plugin title */ esc_html__( 'iWorks PWA', 'iworks-pwa' ), // 2.
	/* plugin slug  */ 'iworks-pwa' // 3.
);
// All done!
```

1. The plugin ID — always `plugin_basename( __FILE__ )`.
2. The plugin title (translatable).
3. The plugin slug on WordPress.org.

# Filters for Developers

| Filter | Description |
| --- | --- |
| `iworks_rate_plugin_data` | Modify the data passed to notice templates (URLs, classes, logo, and so on). |
| `iworks_rate_notice_logo_style` | Provide a logo URL, rendered as a CSS background image. |
| `iworks_rate_settings_page_url_{slug}` | Provide your plugin's settings page URL to display a "Settings" link on the Plugins screen. |
| `iworks_rate_set_custom_time` | Override the current time; useful for testing. |
| `iworks_rate_love` | Render a "love" (donation) widget; receives `($content, $slug)`. |
| `iworks_rate_assistance` | Render a "support" widget; receives `($content, $slug)`. |
| `iworks_rate_advertising_og` | Register the OG plugin promotion metabox. |

# Changelog

See [CHANGELOG.md](CHANGELOG.md).

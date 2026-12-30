# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.3.4] - 2026-xx-xx

### Fixed

- The anniversary day counter is recomputed on every plugin registration
  instead of being frozen at the first registration. Previously the counter
  stayed at 0 days, which made the first-year anniversary notice unreachable.

## [2.3.3] - 2026-12-02

### Fixed

- The anniversary notice no longer appears right after activation. A brand-new
  install (day 0, `anniversary = 0`, `last_anniversary = 0`) previously
  qualified as an anniversary. A full year boundary (`>= 1`) is now required,
  and anniversaries that have already been shown or dismissed are never repeated.

### Security

- Added a `manage_options` capability check to the `iworks_rate_button` AJAX
  handler. Previously any logged-in user, regardless of role, could alter
  notice snooze and dismissal data.
- The Ko-fi URL in the donation widget is now built with `add_query_arg()`
  and escaped with `esc_url()`, consistent with the other templates.

## [2.3.2] - 2025-10-14

### Fixed

- The anniversary value was not updated correctly.
  Thanks to [Paweł Patyk](https://wordpress.org/support/users/paulmike/).

## [2.3.1] - 2025-05-29

### Fixed

- Added a missing textdomain.

## [2.3.0] - 2025-05-20

### Added

- Anniversary messages: a special notice displayed when a plugin reaches
  its first (and subsequent) yearly anniversary of installation
  ([#1](https://github.com/iworks/iworks-rate/issues/1)).

## [2.2.3] - 2025-02-12

### Changed

- Removed the custom random implementation.

## [2.2.2] - 2025-02-11

### Security

- Added `sanitize_text_field` for input data.
- Improved translators' comments.

## [2.2.1] - 2024-12-02

### Fixed

- The registered plugins array is now checked before use.

## [2.2.0] - 2024-08-20

### Security

- Added escaping to templates.

### Changed

- Added an editor config file.

## [2.1.9] - 2024-03-13

### Security

- Added escaping to templates.

### Changed

- Removed usage of the `rand()` function.

## [2.1.8] - 2024-02-16

### Fixed

- Corrected the minimum and maximum values for the random delay.

## [2.1.7] - 2024-01-16

### Fixed

- Typo fixes and version numbering corrections.

## [2.1.6] - 2023-12-18

### Changed

- Improved usage of the `wp_rand()` function.

## [2.1.5] - 2023-12-03

### Changed

- Added `index.php` guard files ("Silence is golden.").

## [2.1.4] - 2023-11-30

### Changed

- Implemented WordPress Plugin Check recommendations
  (nonce verification and related hardening).

## [2.1.3] - 2023-10-13

### Security

- Added data input sanitization.

## [2.1.2] - 2023-04-18

### Fixed

- Resolved a problem with escaping empty strings.

## [2.1.1] - 2022-09-01

### Changed

- Version preparation and minor fixes.

## [2.1.0] - 2022-02-17

### Added

- Advertising support for the "OG — Better Share on Social Media" plugin
  (a sidebar metabox with a one-click install).

## [2.0.6] - 2022-01-18

### Added

- The ability to change the slug and title during `iworks-register-plugin`.

## [2.0.5] - 2021-12-20

### Fixed

- The settings page URL now depends on the plugin slug.
- Fixed the review URL.

## [2.0.3] - 2021-06-29

### Changed

- Tweaked URLs.

## [2.0.2] - 2021-06-24

### Changed

- Version 2.0.2 preparation.

## [2.0.1] - 2021-06-23

### Added

- Donation and support widget messages.

### Fixed

- A random plugin is chosen instead of the first one.

## [2.0.0] - 2021-06-23

### Changed

- Major rewrite and version preparation.

## [1.0.3] - 2021-05-21

### Added

- Filter support.

## [1.0.2] - 2021-05-21

### Security

- Security improvements.

## [1.0.1] - 2019-11-03

### Added

- Initial release: PSR formatting, rate improvements, rate URL fix.

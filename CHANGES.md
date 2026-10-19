# Changes

Technical changes per release of `local_eledia_xmas`, newest first. User-facing release notes are kept
in the project documentation.

## Unreleased

- None.

## [0.4.3] - 2026-10-19

### Changed

- Supported versions extended to Moodle 5.3 (`supported` = [405, 503]); tested on Moodle 4.5, 5.0, 5.1, 5.2
  and 5.3 with PostgreSQL.
- English README and changelog; every shipped file carries `@copyright` and `@license`.
- The recording test also passes in a package that ships English strings only.

### Fixed

- The snow and sound switches and the celebration message overlapped Moodle's footer help button in the bottom
  right corner. They now sit in the bottom start corner and move next to the docked course index.

## [0.4.2] - 2026-10-19

### Fixed

- Plugin settings could not be saved in 0.4.1: the preview start button was a form nested inside Moodle's
  settings form. The settings page now links to a confirmation page whose POST button starts the preview.
  A regression test checks that the settings page contains no nested form.

### Changed

- Colours, shadows and radii in `styles.css` use the eLeDia `--lh-*` design tokens with their default values
  as fallbacks; discovery snowflakes show a focus ring in the accent colour.

## [0.4.1] - 2026-10-14

### Added

- Page "eLeDia | Xmas data in this browser" (`forget.php`), linked from the user's preferences while the
  plugin is enabled: removes the user's entries from the current browser.
- `configuration::storage_key()` as the single source of the browser storage key.

### Changed

- Celebration entries of earlier seasons are removed from the browser on the first visit of a new season.
- Switching jingles on no longer plays a test tone; it only unlocks audio playback.
- More natural snowbank at the bottom of the window: drift positions vary per page load, the angle of repose
  varies per column and is gentler on windward slopes, less smoothing, and a finer outline (Catmull-Rom
  interpolation in 3 px steps with depth-dependent fine noise).

### Security

- Starting and ending the preview is accepted only as a POST request with a valid sesskey.

## [0.4.0] - 2026-10-13

### Added

- Informal German language pack `de_du` for strings with direct address.
- Recorded greetings in English and formal German; a test checks that every recording exists and matches
  its language string.

### Changed

- Formal German (`de`) uses the formal address, following the Moodle convention; the informal strings moved
  to `de_du`.
- Greeting recordings are chosen by exact language, then parent language, and only when the transcript
  matches the displayed string.

## [0.3.2] - 2026-10-13

### Fixed

- Stylelint findings in `styles.css`: panel widths use a fixed maximum plus media queries instead of `min()`,
  and hidden overlay elements are hidden by an ID selector instead of `!important`.

## [0.3.1] - 2026-10-13

### Changed

- Strings, audio URLs and completion states reach the browser through a `data-pagedata` attribute instead of
  `js_call_amd` arguments.
- The grade visibility check uses the user whose data is read and runs once per course.

### Fixed

- Debugging warning "Too much data passed as arguments to js_call_amd".

## [0.3.0] - 2026-10-13

### Added

- Recorded German greetings with `audio/transcripts.json`; jingles for automatic activity and course
  completion.

### Changed

- Celebrations are stored per season instead of per calendar year.
- Snow and sound switches styled like course card actions.

### Fixed

- Successes were celebrated again after New Year within the same season.
- Open greetings closed when the page was scrolled.

## [0.2.0] - 2026-09-28

### Added

- Canvas snowfall with winter break and snow on course images, course cards and activity icons.
- Three discoveries with greetings, celebrations for activities, quizzes and courses, optional jingles.
- Yearly period in the site time zone, page selection and administrator preview.
- Output hook callback for `before_footer_html_generation` and a null privacy provider.

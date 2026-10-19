# eLeDia | Xmas

Seasonal snow, hidden winter greetings and short completion celebrations on Moodle overview pages,
switched on automatically for a yearly period.

Local plugin `local_eledia_xmas`, release 0.4.3 (beta). Requires Moodle 4.5 or later and PHP 8.1 or later.
See [Compatibility](#compatibility) for the tested versions.

## What it does

eLeDia | Xmas adds a calm seasonal touch to Moodle during a period the administrator sets, for example
from early December until after New Year. It decorates the site home, the dashboard, "My courses" and,
optionally, course pages. Activity, quiz, login and administration pages and editing mode are never
decorated.

- **Snowfall that turns into a snowstorm.** Light snowfall on the decorated pages. After a while without
  input the snowfall gets heavier and snow settles at the bottom of the window, on course images, the
  Boost Union course banner, course cards without an image and activity icons. Any mouse, keyboard,
  scroll or touch input clears the view in under a second and is never intercepted.
- **Snowed-in hint.** When the page is almost covered, a readable hint appears above the snow. It takes
  no focus and disappears with the next input.
- **Three hidden winter greetings.** During a break, three snowflakes appear at the lower edge of course
  images. Behind them Santa, a reindeer and a snowman wait with a short greeting, read aloud only when
  the user chooses "Play greeting".
- **Celebrations.** Completed activities, passed quizzes and completed courses are celebrated with a
  short message and, if wanted, a quiet jingle. Each success is celebrated once per season. No grades are
  stored, and hidden grades are never revealed.
- **Personal switches.** A snowflake switch turns the snow on or off, a music-note switch turns the
  jingles on or off. Sound is off by default; switching it on is silent.
- **Respectful by default.** Reduced motion is honoured, hidden browser tabs pause the effect, and the
  plugin is disabled after installation.
- **Administrator preview.** "Preview eLeDia | Xmas" starts a preview that applies only to the administrator's
  own session for at most one hour, also outside the period and while the plugin is disabled.

Deliberately not included: advent calendars, automatic messages and decoration in the Moodle app.

## Installation

1. Upload the ZIP under Site administration → Plugins → Install plugins, or copy the folder
   `eledia_xmas` to `local/` (Moodle 4.5) or `public/local/` (Moodle 5.1 and later).
2. Run the Moodle upgrade and purge all caches. After an update, also purge the language and JavaScript
   caches.

No further steps are needed. The plugin creates no database tables and needs no external service.

## Configuration

Site administration → Plugins → Local plugins → eLeDia | Xmas:

- **Enable eLeDia | Xmas** – off after installation.
- **Limit to the Christmas season** with start and end (day and month, repeated every year, start and end
  day included, site time zone; also across New Year).
- **Decorated pages** – site home, dashboard, "My courses" (default) and course pages (optional).
- **Start accumulating after**, **Snowfall intensity**, **Snow contrast** (subtle or pronounced), **Snow on tiles
  and activity icons**, **Allow the window to snow over completely** and **Hidden Christmas surprises**.

Choose "Preview eLeDia | Xmas" to see everything before enabling it. The preview starts after a short
confirmation; "Fast mode" and "Test winter break" let you see the build-up within seconds.

## Sound and greetings

Jingles and greetings are MP3 files shipped with the plugin and served by Moodle; no external service is
contacted at runtime. The recordings were produced once with ElevenLabs. Greetings are recorded in
English, formal German and informal German; `audio/transcripts.json` binds each recording to the exact
text of its language string. If a site changes a greeting through language customisation, or uses
another language, the browser's local device voice reads the text instead. Missing jingles are replaced by
locally generated bell tones.

Browsers only play sound after the user has clicked or pressed a key on the page. Until then a
celebration is shown without sound.

## Privacy

The plugin stores no personal data in Moodle and sends no data to external services; its privacy
provider is a null provider. The browser's local storage holds, per site and user, the snow and sound
choices and identifiers of activities, courses and discoveries that have already been celebrated, but no
grades. Entries of earlier seasons are removed automatically. Users can remove all of their entries
from the current browser under Preferences → "eLeDia | Xmas data in this browser". On a shared browser
profile, other people using the same profile could read these entries with the developer tools.

## Theme support

Snow areas are detected through `.dashboard-card`, `.coursebox`, `.activityiconcontainer` and course
images in Boost-based themes. Other themes can mark areas with `data-xmas-image` (snow inside an image
area), `data-xmas-ledge` (snow on top of an element) and `data-xmas-icon` (snow cap on an icon). Tiles
loaded later are detected, and the geometry follows scrolling and layout changes. Custom themes need a
visual check.

## Compatibility

Tested on Moodle 4.5, 5.0, 5.1, 5.2 and 5.3 with PHP 8.3 and PostgreSQL (PHPUnit and the
`moodle-plugin-ci` checks phpcs, phpdoc, validate, savepoints and mustache). The plugin creates no
database tables and only reads core tables through Moodle's database API; it has not yet been tested
on MySQL or MariaDB.

The Moodle app is not decorated. Boost-based themes are supported; other themes need a visual check
(see [Theme support](#theme-support)).

## Languages

English strings ship with the plugin. Translations are provided through Moodle's translation system
(AMOS). The repository also contains formal German (`de`) and informal German (`de_du`), which a site
can install by copying the plugin from the repository.

## Development

`amd/src/` holds the source modules, `amd/build/` the modules built with Moodle's Grunt toolchain
(`grunt amd --root=public/local/eledia_xmas` from the Moodle root; use the Node version from Moodle's
`.nvmrc`). PHPUnit covers the season across New Year, time zones, leap years, configuration bounds,
excluded pages, preview permissions, completion and quiz states, recordings and the settings page.
Browser logic: `node --test tests/js/celebrations_test.cjs`.

## Limitations

- No advent calendar, no automatic messages, no physical snow simulation; snow amounts are exaggerated
  for the visual effect (at most 1,600 flakes and 150 surfaces).
- Snow and sound choices are kept per browser, not in the Moodle user profile.
- The Moodle app is not decorated.

## Support and licence

Issues: https://github.com/jmoskaliuk/moodle-local_eledia_xmas/issues

GNU GPL v3 or later. © 2026 eLeDia GmbH.

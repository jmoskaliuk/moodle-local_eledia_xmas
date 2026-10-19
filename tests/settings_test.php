<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_eledia_xmas;

/**
 * Verify the plugin settings can be saved: Moodle renders them inside its own admin form.
 * @package local_eledia_xmas
 * @copyright 2026 eLeDia GmbH
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversNothing]
final class settings_test extends \advanced_testcase {
    /**
     * A nested form would close the admin form early, so "Save changes" would lose all settings (bug04).
     */
    public function test_settings_page_has_no_nested_form(): void {
        global $CFG;
        require_once($CFG->libdir . '/adminlib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $html = admin_get_root(true, true)->locate('local_eledia_xmas')->output_html();
        $this->assertStringNotContainsString('<form', $html);
        $this->assertStringContainsString('/local/eledia_xmas/preview.php?action=start', $html);
    }
}

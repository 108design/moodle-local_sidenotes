<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <https://www.gnu.org/licenses/>.

/**
 * Real file storage and upload boundary regressions for personal image quotas.
 * @package local_sidenotes
 * @copyright 2026 Andreas Giesen
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace local_sidenotes;

use local_sidenotes\local\screenshot_manager;

/** Native file storage regression coverage for batch screenshot access. */
#[\PHPUnit\Framework\Attributes\CoversClass(screenshot_manager::class)]
final class screenshot_batch_test extends \advanced_testcase {
    public function test_batch_files_match_single_reads_and_skip_empty_deletions(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $owner = $this->getDataGenerator()->create_user();
        $other = $this->getDataGenerator()->create_user();
        $ids = [];
        foreach (range(1, 49) as $index) {
            $ids[] = $DB->insert_record('local_sidenotes_notes', (object)[
                'userid' => $index === 49 ? $other->id : $owner->id, 'courseid' => 0,
                'content' => 'Batch regression ' . $index, 'contentformat' => FORMAT_PLAIN,
                'pagehash' => hash('sha256', (string)$index), 'url' => '', 'isglobal' => 1,
                'timecreated' => time(), 'timemodified' => time(),
            ]);
        }
        $fs = get_file_storage();
        $contextid = \context_system::instance()->id;
        foreach ([$ids[0], $ids[1], $ids[48]] as $id) {
            foreach (['b.png', 'a.png'] as $name) {
                $fs->create_file_from_string(['contextid' => $contextid, 'component' => 'local_sidenotes',
                    'filearea' => screenshot_manager::FILEAREA, 'itemid' => $id,
                    'filepath' => '/', 'filename' => $name, 'userid' => $owner->id], 'synthetic image');
            }
        }
        $alien = $fs->create_file_from_string(['contextid' => $contextid, 'component' => 'local_sidenotes',
            'filearea' => 'unrelated', 'itemid' => $ids[0], 'filepath' => '/', 'filename' => 'kept.png'], 'kept');
        $wanted = array_slice($ids, 0, 48);
        $before = $DB->perf_get_reads();
        $batch = screenshot_manager::get_for_notes($wanted);
        $this->assertSame(1, $DB->perf_get_reads() - $before);
        foreach ($wanted as $id) {
            $this->assertSame(screenshot_manager::get_for_note($id), $batch[$id] ?? []);
        }
        $this->assertArrayNotHasKey($ids[48], $batch);
        $this->assertSame([], screenshot_manager::get_for_notes([]));
        $before = $DB->perf_get_reads();
        screenshot_manager::delete_for_notes(array_slice($wanted, 2));
        $this->assertSame(1, $DB->perf_get_reads() - $before);
        screenshot_manager::delete_for_notes($wanted);
        $this->assertSame([], screenshot_manager::get_for_notes($wanted));
        $this->assertCount(2, screenshot_manager::get_for_note($ids[48]));
        $this->assertNotFalse($fs->get_file_by_id($alien->get_id()));
    }

    /** A removed image can leave only its Moodle directory record behind. */
    public function test_bulk_delete_removes_directory_only_areas(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $owner = $this->getDataGenerator()->create_user();
        $id = $DB->insert_record('local_sidenotes_notes', (object)[
            'userid' => $owner->id, 'courseid' => 0, 'content' => 'Directory regression',
            'contentformat' => FORMAT_PLAIN, 'pagehash' => hash('sha256', 'directory-regression'),
            'url' => '', 'isglobal' => 1, 'timecreated' => time(), 'timemodified' => time(),
        ]);
        $fs = get_file_storage();
        $contextid = \context_system::instance()->id;
        $dir = $fs->create_directory($contextid, 'local_sidenotes', screenshot_manager::FILEAREA, $id, '/', $owner->id);
        $unrelated = $fs->create_directory($contextid, 'local_sidenotes', 'unrelated', $id, '/', $owner->id);
        screenshot_manager::delete_for_notes([$id]);
        $this->assertFalse($DB->record_exists('files', ['id' => $dir->get_id()]));
        $this->assertTrue($DB->record_exists('files', ['id' => $unrelated->get_id()]));
    }
}

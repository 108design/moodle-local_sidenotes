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
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin strings are defined here.
 *
 * @package     local_sidenotes
 * @category    string
 * @copyright   2026 Matheus Mathias
 * @copyright   2026 Andreas Giesen (downstream changes)
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Contextual administration help.
// Administrator source-link relocation.

$string['access:denied'] = 'Side Notes is not available to you in this area.';
$string['adminhelp'] = 'Administration help';
$string['adminhelp_lists'] = 'Lists and notes per page';
$string['adminhelp_lists_article'] = '<p><strong>"Notes per page"</strong> controls how many entries appear on one page in the notes centre. Choose 12, 24 or 48, or <strong>"All"</strong> to display the full list.</p><p>The "Notes per page" setting limits only the displayed list, not the total number of stored notes. It does not delete or archive notes. <strong>"All"</strong> can create a long page when many notes exist.</p>';
$string['adminhelp_notes'] = 'Using Side Notes';
$string['adminhelp_notes_article'] = '<p>Open the notes drawer with the pen tab at the right edge. The plus tab creates a note for the current page; the folder opens notes overview. Global notes appear in the "Course-wide" or "Site-wide" tab.</p><p>The tag field suggests your existing private tags. Type a new tag and press the plus button to add it. Changes save automatically in the drawer.</p><p>Use the checkmark beside "Delete note" to archive a completed note. The drawer saves pending text first; tags and screenshots stay with the note. Open "Archive" in notes overview to restore it. If saving fails, your draft stays available.</p><p>In notes overview, use the course, tag and text filters to find your notes. Selected tags must all match. Use the pencil to edit text and "Save changes" to save it. The completion checkmark is separate from the selection checkbox used for bulk actions.</p><p>Notes without a page binding remain in the overview. "Global display" makes a note available on your own permitted pages; other people cannot see it. Archive retains completed notes. Permanent deletion and emptying the archive require confirmation. Selected notes can be exported as Markdown or PDF.</p><p>Kept course notes show their original course name. They are read-only; you can export or delete them. Keeping notes does not grant access to the course.</p><p>"This page" and "Course-wide" or "Site-wide" filter your own notes. Search text is retained between tabs; counts show matches in each scope. New notes, text selection and Alt+Q open "This page". The edge badge still counts only saved page notes. Switching to help or a Moodle drawer keeps open drafts. Help remains a separate panel.</p><p>Open "Note preferences" in the overview to choose whether to reduce new images before uploading. The setting is off initially and applies to your new images in the side panel and overview.</p>';
$string['adminhelp_overview'] = 'Making notes available';
$string['adminhelp_overview_article'] = '<p><strong>"Enable course notes"</strong> makes personal notes available in accessible courses. Course managers can disable the drawer for their course or individual activities. Turning availability off retains existing notes.</p><p><strong>"Enabled in courses by default"</strong> applies to courses without their own Side Notes setting, including existing courses. A course with an explicit setting keeps that choice.</p><p><strong>"Additionally enable sitewide use"</strong> allows notes outside courses for administrators and users who already have the system permission to use Side Notes. Enabling this switch does not grant that permission or access to another user’s notes.</p>';
$string['adminhelp_sourcemove'] = 'Source links after a site move';
$string['adminhelp_sourcemove_article'] = '<p>Open <strong>"Update source links after a site move"</strong> after moving Moodle to another domain or subdirectory. Enter the <strong>"Previous Moodle base URL"</strong>, including its old subdirectory. The <strong>"Current Moodle base URL"</strong> comes from this installation and cannot be edited here.</p><p><strong>"Create preview"</strong> checks existing notes in portions of up to 200. It shows counts for source links, quotation links and page associations without displaying private note contents or changing notes. Links on other sites or outside the previous installation path are retained.</p><p><strong>"Apply previewed mapping"</strong> confirms those two addresses and starts the update. Quotation fragments are retained. Note text, ownership, full titles, archive state, tags, attachments and timestamps stay unchanged. Approved old links remain readable while the update runs.</p><p>Keep the page visible for automatic progress. <strong>"Pause"</strong> and <strong>"Resume"</strong> use saved progress. Closing the page stops further requests; return to continue. <strong>"Stop"</strong> ends the job without undoing completed batches. Notes created after the preview are excluded; create another preview if needed. Normal new notes must still use the current Moodle address.</p>';
$string['adminhelpmore'] = 'More in the help panel';
$string['adminhelptopics'] = 'Help topics';
$string['allcourses'] = 'All courses';
$string['allpages'] = 'All pages';
$string['alltags'] = 'All tags';
$string['archive:active'] = 'Notes';
$string['archive:archived'] = 'Note archived.';
$string['archive:changed'] = 'The archive has changed. Please review the current view and confirm deletion again.';
$string['archive:clear'] = 'Empty archive';
$string['archive:clearconfirm'] = 'Permanently delete all {$a} archived notes and their images? This cannot be undone. Course, tag and search filters do not limit this action.';
$string['archive:cleared'] = 'Archive emptied.';
$string['archive:complete'] = 'Mark complete and archive';
$string['archive:delete'] = 'Delete permanently';
$string['archive:deleteconfirm'] = 'Permanently delete this note and its images? This cannot be undone.';
$string['archive:draftblocked'] = 'This note was archived. Your local text draft is preserved; copy it before closing.';
$string['archive:empty'] = 'Your archive is empty.';
$string['archive:hint'] = 'Completed notes are kept here. Uncheck the box in a note header to restore it.';
$string['archive:restore'] = 'Restore from archive';
$string['archive:restored'] = 'Note restored.';
$string['archive:title'] = 'Archive';
$string['archive:views'] = 'Notes view';
$string['bulk:action'] = 'Choose action';
$string['bulk:addtags'] = 'Add tag';
$string['bulk:apply'] = 'Apply';
$string['bulk:changed'] = 'The selection has changed. Nothing was changed by this batch; refresh and select again.';
$string['bulk:clear'] = 'Clear selection';
$string['bulk:confirm'] = 'Apply this action to {$a} selected notes? Unsaved text in selected editors is saved first.';
$string['bulk:count'] = '{$a} selected';
$string['bulk:deleteconfirm'] = 'Permanently delete {$a} selected archived notes, including their images? This cannot be undone.';
$string['bulk:done'] = 'Updated {$a} notes.';
$string['bulk:exportsaved'] = 'Save changes in selected editors before exporting. Exports use the saved notes.';
$string['bulk:filtered'] = 'Select all filtered results ({$a})';
$string['bulk:globaloff'] = 'Stop showing globally';
$string['bulk:globalon'] = 'Show globally within my scope';
$string['bulk:hint'] = 'Shift-click selects a range. Changing filters clears the selection; paging keeps it.';
$string['bulk:limit'] = 'Select at most 500 notes. Narrow the filters for larger collections.';
$string['bulk:removetags'] = 'Remove tag';
$string['bulk:select'] = 'Select notes';
$string['bulk:selectnote'] = 'Select note: {$a}';
$string['bulk:tag'] = 'Tag name';
$string['bulk:taglimit'] = 'A selected note would exceed 20 tags. No tags were changed.';
$string['bulk:visible'] = 'Select visible';
$string['center:add'] = 'New note';
$string['center:addhint'] = 'New notes stay in Notes centre until you deliberately make them global.';
$string['center:discard'] = 'Discard the unsaved text changes?';
$string['center:editorhint'] = 'Markdown shortcuts supported · Ctrl+Enter saves · Paste screenshots with Ctrl+V';
$string['center:immediatehint'] = 'Tags, global visibility and images save immediately; "Cancel" only discards text changes.';
$string['center:pendingtext'] = 'Change saved · text draft still unsaved';
$string['course:enabled'] = 'Allow course notes';
$string['course:excluded'] = 'Disable in these activities';
$string['course:help'] = 'Applies to course use only. Authorised sitewide users retain access. Existing private notes are not deleted.';
$string['course:inherit'] = 'Use site default';
$string['course:settings'] = 'Side Notes in this course';
$string['editor:bold'] = 'Bold';
$string['editor:bullet'] = 'Bullet list';
$string['editor:heading'] = 'Heading';
$string['editor:hint'] = 'Markdown shortcuts also work here. Paste screenshots with Ctrl+V.';
$string['editor:italic'] = 'Italic';
$string['editor:ordered'] = 'Numbered list';
$string['editor:paragraph'] = 'Normal text';
$string['editor:source'] = 'Markdown source';
$string['editor:task'] = 'Checklist';
$string['editor:unsupported'] = 'This content remains in Markdown source mode to avoid losing unsupported formatting.';
$string['editor:visual'] = 'Edit visually';
$string['error:busy'] = 'This note is being saved. Please try again.';
$string['error:conflict'] = 'The text has changed elsewhere. Your input has been retained. Copy it before reloading and reconcile the changes.';
$string['exportmd'] = 'Export to Markdown';
$string['exportpdf'] = 'Export to PDF';
$string['filterbycourse'] = 'Filter by course';
$string['filterbytag'] = 'Filter by tag';
$string['image:close'] = 'Close image viewer';
$string['image:error'] = 'The image could not be loaded.';
$string['image:gallery'] = 'Note screenshots';
$string['image:next'] = 'Next image';
$string['image:previous'] = 'Previous image';
$string['image:thumbnail'] = 'Show image {$a}';
$string['image:zoom'] = 'Zoom image';
$string['import:complete'] = '{$a} notes imported into Side Notes.';
$string['import:confirm'] = 'Import my notes now';
$string['import:explanation'] = 'Copy your own QuickNote notes into Side Notes. Text, quotations, page/course references and dates are retained; original notes remain unchanged. Original plain text stays plain. Enhanced-fork Markdown, tags and screenshots are retained too. Previously imported notes are skipped, even if you deleted the copy. Later source edits do not overwrite Side Notes. Source permissions and plugin settings are not imported. Imported notes from unavailable courses remain read-only.';
$string['import:offer'] = '{$a} of your QuickNote notes can be imported into Side Notes.';
$string['import:pending'] = 'New notes available: {$a}';
$string['import:title'] = 'Import from QuickNote';
$string['lists'] = 'Lists and notes per page';
$string['lists_help'] = 'This sets the number shown on one page of the notes centre. It does not limit stored notes.';
$string['markdown:preview'] = 'Formatted preview';
$string['note:add'] = 'New note';
$string['note:delete'] = 'Delete note';
$string['note:delete_confirm'] = 'Delete this note?';
$string['note:edit'] = 'Edit text';
$string['note:empty'] = 'No notes yet in this course.';
$string['note:error'] = 'Could not save this note';
$string['note:globalbadge'] = 'Global';
$string['note:globalcourses'] = 'Show in all my courses';
$string['note:isglobal'] = 'Show on every page';
$string['note:location'] = 'Page';
$string['note:placeholder'] = 'Write a private note...';
$string['note:readonly'] = 'The source area is currently not available for editing.';
$string['note:saved'] = 'Saved automatically';
$string['note:saving'] = 'Saving...';
$string['note:unbound'] = 'No page association';
$string['note:updated'] = 'Updated';
$string['note:viewintext'] = 'View in text';
$string['notescenter'] = 'Notes centre';
$string['noteshelptitle'] = 'Side Notes help';
$string['overview'] = 'Making notes available';
$string['overview_help'] = 'Course and sitewide availability are separate. Explicit course choices take precedence over the course default; disabling availability retains existing notes.';
$string['overviewshortcut'] = 'Open notes overview';
$string['perpage'] = 'Notes per page';
$string['perpage_desc'] = 'Maximum number of notes to display per page in the notes centre.';
$string['pluginname'] = 'Side Notes';
$string['privacy:metadata:files'] = 'Screenshots pasted into private Side Notes notes.';
$string['privacy:metadata:imports'] = 'Owner-private QuickNote import receipts: owner, course, original note id/creation date, destination note id and import time. Retained after individual note deletion to prevent duplicate imports.';
$string['privacy:metadata:local_sidenotes_notes'] = 'Information about private quick notes created by users in courses.';
$string['privacy:metadata:local_sidenotes_notes:archived'] = 'Whether the note was marked complete and archived.';
$string['privacy:metadata:local_sidenotes_notes:content'] = 'The text content of the note.';
$string['privacy:metadata:local_sidenotes_notes:contentformat'] = 'The Moodle text format used for the note content.';
$string['privacy:metadata:local_sidenotes_notes:courseid'] = 'The course where the note was created.';
$string['privacy:metadata:local_sidenotes_notes:isglobal'] = 'Whether the note appears on every page.';
$string['privacy:metadata:local_sidenotes_notes:pagehash'] = 'A non-reversible identity of the source page.';
$string['privacy:metadata:local_sidenotes_notes:pagetitle'] = 'The title of the source page.';
$string['privacy:metadata:local_sidenotes_notes:quote'] = 'The selected text quote that the note refers to.';
$string['privacy:metadata:local_sidenotes_notes:quoteurl'] = 'The URL of the specific section quoted.';
$string['privacy:metadata:local_sidenotes_notes:timearchived'] = 'Archive timestamp, or zero after restoration.';
$string['privacy:metadata:local_sidenotes_notes:timecreated'] = 'The time when the note was created.';
$string['privacy:metadata:local_sidenotes_notes:timemodified'] = 'The time when the note was last modified.';
$string['privacy:metadata:local_sidenotes_notes:url'] = 'The page URL where the note was created.';
$string['privacy:metadata:local_sidenotes_notes:userid'] = 'The user who created the note.';
$string['privacy:metadata:shortcut'] = 'Personal preference for the new-note keyboard shortcut.';
$string['privacy:metadata:tagcolours'] = 'Custom private Side Notes tag background colours stored as Moodle user preferences.';
$string['privacy:metadata:tags'] = 'Private categorisation tags assigned to Side Notes notes.';
$string['quote:less'] = 'Less';
$string['quote:more'] = 'More';
$string['screenshot:attachment'] = 'Screenshot';
$string['screenshot:delete'] = 'Delete screenshot';
$string['screenshot:deleteconfirm'] = 'Permanently delete this screenshot from the note?';
$string['screenshot:pastehint'] = 'Paste a screenshot here with Ctrl+V.';
$string['screenshot:uploading'] = 'Uploading screenshot...';
$string['search'] = 'Search';
$string['search:clear'] = 'Clear search';
$string['search:noresultstext'] = 'No notes found matching your search.';
$string['search:placeholder'] = 'Search in my notes...';
$string['search:removefilter'] = 'Remove filter: {$a}';
$string['select:highlightlabel'] = 'Save selection as note';
$string['settings:coursedefault'] = 'Enabled in courses by default';
$string['settings:coursedefault_desc'] = 'Default for courses without their own Side Notes setting.';
$string['settings:courseenabled'] = 'Enable course notes';
$string['settings:courseenabled_desc'] = 'Private notes for learners and teachers in accessible courses. Course managers can disable the drawer in their course or individual activities. Existing notes are retained.';
$string['settings:sitewideenabled'] = 'Additionally enable sitewide use';
$string['settings:sitewideenabled_desc'] = 'Notes on home, administration and other Moodle pages for administrators and explicitly assigned users with the system capability to use Side Notes. No access to other users\' notes.';
$string['shortcut:enabled'] = 'New note with Alt+Q';
$string['sidebar:close'] = 'Close notes';
$string['sidebar:globalcount'] = '{$a->visible} of {$a->total}';
$string['sidebar:globalnotes'] = 'Global notes';
$string['sidebar:loaderror'] = 'Could not load notes. Retry';
$string['sidebar:loading'] = 'Loading notes …';
$string['sidebar:pagecount'] = 'Notes on this page: {$a}';
$string['sidebar:pageempty'] = 'No notes for this page yet.';
$string['sidebar:title'] = 'My notes';
$string['sidebar:toggle'] = 'Open notes';
$string['sidenotes:managecourse'] = 'Configure Side Notes availability in a course';
$string['sidenotes:use'] = 'Use private Side Notes notes';
$string['sidenotes:usecourse'] = 'Use own Side Notes notes in accessible courses';
$string['sourcemove'] = 'Update source links after a site move';
$string['sourcemove_help'] = 'Preview the exact previous-to-current installation mapping before applying it. Processing is bounded and resumable; completed batches remain when stopped.';
$string['sourcemoveapply'] = 'Apply previewed mapping';
$string['sourcemovebusy'] = 'A source-link update is already in progress. Resume or stop it before starting another preview.';
$string['sourcemovechanged'] = 'Notes with changes';
$string['sourcemovecontinue'] = 'Continue processing';
$string['sourcemoveerror'] = 'The last action could not be completed. Check the current Moodle address and resume from the saved progress, or stop the job and create a new preview.';
$string['sourcemovehashes'] = 'Page associations';
$string['sourcemoveintro'] = 'After moving Moodle to another domain or subdirectory, preview and update the stored source and quotation links in Side Notes. The destination is this Moodle installation.';
$string['sourcemoveinvalidbase'] = 'Enter an absolute http:// or https:// Moodle base URL without credentials, a query or a fragment.';
$string['sourcemoveold'] = 'Previous Moodle base URL';
$string['sourcemoveold_help'] = 'Enter the previous Moodle address, including any installation subdirectory, without a query or fragment. Only links within that exact installation are matched.';
$string['sourcemovepause'] = 'Pause';
$string['sourcemovephase_apply'] = 'Update';
$string['sourcemovephase_preview'] = 'Preview';
$string['sourcemovepreview'] = 'Create preview';
$string['sourcemoveprogress'] = '{$a->scanned} of {$a->total} notes checked';
$string['sourcemovequotes'] = 'Quotation links';
$string['sourcemoveready'] = 'The preview has not changed any notes. "Apply previewed mapping" confirms the previous and current base URLs shown above. Notes added after this preview are excluded; counts can change if users edit or delete notes meanwhile.';
$string['sourcemoveresume'] = 'Resume';
$string['sourcemoverunning'] = 'Processing continues automatically while this page is visible. You can pause, close the page and return later, or use "Continue processing" without JavaScript.';
$string['sourcemoveskipped'] = 'Records that failed validation were skipped';
$string['sourcemovesources'] = 'Source links';
$string['sourcemovestatus_apply'] = 'Updating source links';
$string['sourcemovestatus_done'] = 'Update complete';
$string['sourcemovestatus_failed'] = 'Processing interrupted';
$string['sourcemovestatus_paused'] = 'Paused';
$string['sourcemovestatus_preview'] = 'Preview in progress';
$string['sourcemovestatus_ready'] = 'Preview ready';
$string['sourcemovestatus_stopped'] = 'Stopped';
$string['sourcemovestop'] = 'Stop';
$string['sourcemovestophelp'] = 'Pause or stop preserves all completed batches. Stop ends this job; it does not undo changes already applied. Note text, ownership, titles, archive state, tags, attachments and timestamps are retained.';
$string['sourcemovetarget'] = 'Current Moodle base URL';
$string['sourcemovetargetchanged'] = 'The current Moodle address has changed. Stop this job and create a new preview.';
$string['tagarea_local_sidenotes_notes'] = 'Side Notes notes';
$string['tagcollection_sidenotes_private'] = 'Private Side Notes tags';
$string['tags'] = 'Tags';
$string['tags:add'] = 'Add tag';
$string['tags:automatic'] = 'Automatic colour';
$string['tags:colour'] = 'Background';
$string['tags:delete'] = 'Remove tag from my notes';
$string['tags:deleteconfirm'] = 'Remove this tag from all your notes? The notes will be retained.';
$string['tags:empty'] = 'No tags yet. Add them directly to a note.';
$string['tags:emptyname'] = 'Enter a tag name.';
$string['tags:filteradd'] = 'Add tag …';
$string['tags:filtercount'] = '{$a} selected';
$string['tags:manage'] = 'Manage tags';
$string['tags:managerhint'] = 'Your tags only: renaming updates your notes; an existing name merges the assignments. Deleting removes the tag, not the notes. Other users are unaffected.';
$string['tags:name'] = 'Tag name';
$string['tags:notecount'] = '{$a} notes';
$string['tags:placeholder'] = 'Tags separated by commas';
$string['tags:readonly'] = 'This tag is also used by an archived or currently uneditable note. You may change its colour, but cannot rename/remove it until all affected notes are restored or available for editing.';
$string['tags:remove'] = 'Remove tag: {$a}';
$string['tags:removefilter'] = 'Remove tag filter: {$a}';
$string['tags:selectedfilters'] = 'Selected tags – all must match';
$string['taskdeletecoursenotes'] = 'Clean up notes from a deleted course';
$string['unknownpage'] = 'Moodle page';
$string['viewnotescenter'] = 'View notes centre';

$string['preserve_on_unenrol'] = 'Keep notes after unenrolment';

$string['preserve_on_unenrol_desc'] = 'Keep personal course notes when the author loses their last enrolment. Otherwise, delete the notes and their screenshots.';

$string['preserve_on_course_delete'] = 'Keep notes after course deletion';

$string['preserve_on_course_delete_desc'] = 'Keep personal notes from deleted courses. Moodle cron processes the change in batches. Otherwise, delete those notes and their screenshots.';

$string['retention:sourceunavailable'] = 'Kept from {$a}. The original course source is unavailable. You can read, export or delete this personal copy.';

$string['adminhelp_retention'] = 'Keeping notes after course access ends';

$string['retention_help'] = 'Choose separately what happens after the last enrolment ends and after a course is deleted. Kept notes remain private and read-only in the personal overview.';

$string['adminhelp_retention_article'] = '<p>Both options are off by default. When an option is off, the corresponding course notes and screenshots are deleted. Removing one enrolment does not delete notes while another enrolment remains.</p><p>When enabled, notes retain their text, quotations, screenshots, private tags and original dates. The overview shows the former course name. Kept notes are read-only and can be exported or deleted, even when the author has no active courses. Existing archived notes remain archived.</p><p>A course-wide note becomes a personal overview entry; it is not shown on other pages. Keeping a note does not restore access to its former course. Course deletion is processed by Moodle cron using the option captured when the course was deleted. Account deletion and Moodle privacy erasure also delete kept notes.</p>';

$string['privacy:metadata:retainedcourseid'] = 'The original course ID of a kept personal note.';

$string['privacy:metadata:retainedcoursename'] = 'The original course name of a kept personal note.';

$string['privacy:metadata:retentionreason'] = 'Whether a note was kept after unenrolment or course deletion.';


$string['retention'] = 'Keeping notes';
$string['retention:overviewhint'] = 'Your kept course notes are private and read-only. You can export or delete them.';
$string['taskpreservecoursenotes'] = 'Keep personal notes from a deleted course';

$string['sidebar:pagetab'] = 'This page';

$string['sidebar:coursewidetab'] = 'Course-wide';

$string['sidebar:sitewidetab'] = 'Site-wide';

$string['sidebar:globalempty'] = 'You have no notes here yet. Choose where a note appears in the overview.';

$string['settings:imagequota'] = 'Image storage per person (MiB)';

$string['settings:imagequota_desc'] = 'Total screenshot storage across a person’s active, archived and kept notes. Enter 0 for unlimited storage. Existing images remain available if the limit is reduced.';

$string['screenshot:quotaexceeded'] = 'Your Side Notes image storage limit ({$a} MiB) has been reached. Delete some images or ask an administrator to increase the limit.';

$string['screenshot:reduce'] = 'Reduce new images before uploading';


$string['images'] = 'Image storage';

$string['adminhelp_images'] = 'Personal image storage';

$string['images_help'] = 'The limit covers screenshots in all of a person’s notes, including archived and kept notes. A reduced limit blocks new images while existing images remain readable and exportable.';

$string['adminhelp_images_article'] = '<p>"Image storage per person (MiB)" applies to all screenshots belonging to that person. Enter 0 for unlimited storage. Archived and kept notes count towards the limit. Deleting a screenshot or note frees its storage.</p><p>Reducing the limit preserves existing images. New uploads and imports containing images must fit within the remaining space. Text-only notes can still be created. The existing limits of 5 MiB per image and 10 images per note also apply to pasted images.</p>';

$string['note:retry'] = 'Your draft remains open. Check your connection and edit the note again to retry saving.';

$string['preferences:title'] = 'Note preferences';

$string['imagepreferences'] = 'Image reduction';

$string['imagepreferences_help'] = 'This personal setting applies to new images in the side panel and overview. Existing images remain unchanged.';

$string['adminhelp_imagepreferences'] = 'Reducing new images';

$string['adminhelp_imagepreferences_article'] = '<p>Open "Note preferences" in the notes overview and select "Reduce new images before uploading". The setting is off initially and is saved for your account. It applies to new images pasted into the side panel and overview.</p><p>PNG, JPEG and WebP images can be resized to a maximum of 2,048 pixels on the longest side. JPEG and WebP use 85% quality. Side Notes uses the reduced image only if it takes less space. Check the readability of small text. GIFs and images already saved in your notes remain unchanged.</p>';

$string['privacy:metadata:reduceimages'] = 'Personal preference for reducing new note images before upload.';

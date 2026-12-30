/**
 * File documentation for amd/src/notes.js.
 *
 * @package   local_sidenotes
 * @copyright 2026 Matheus Mathias
 * @copyright 2026 Andreas Giesen (downstream changes)
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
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
 * @module      local_sidenotes/notes
 * @copyright   2026 Matheus Mathias
 * @copyright   2026 Andreas Giesen (downstream changes)
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define([
    'local_sidenotes/mini_editor',
    'core/ajax',
    'core/notification',
    'core/str',
    'core/user_date',
    'local_sidenotes/screenshot_gallery',
    'local_sidenotes/page_identity',
    'local_sidenotes/panel',
    'local_sidenotes/image_upload'
], function(Editor, Ajax, Notification, Str, UserDate, Gallery, PageIdentity, Panel, ImageUpload) {
    var SELECTORS = {
        root: '#local-sidenotes-root',
        panel: '[data-region="panel"]',
        list: '[data-region="notes-list"]',
        noteTemplate: '[data-region="note-template"]',
        toggle: '[data-action="toggle"]',
        close: '[data-action="close"]',
        add: '[data-action="add"]',
        search: '[data-action="search"]',
        searchwrapper: '.local-sidenotes__search',
        clearsearch: '[data-action="clear-search"]',
        deletebutton: '[data-action="delete-note"]',
        textarea: '.local-sidenotes__textarea',
        note: '.local-sidenotes__note',
        emptystate: '.local-sidenotes__empty',
        status: '[data-region="note-status"]',
        updated: '[data-region="note-updated"]',
        quotewrapper: '[data-region="note-quote-wrapper"]',
        quote: '[data-region="note-quote"]',
        quotelink: '[data-region="note-quote-link"]',
        screenshots: '[data-region="screenshots"]',
        deletescreenshot: '[data-action="delete-screenshot"]',
        tagswrapper: '[data-region="note-tags-wrapper"]',
        tagsinput: '[data-region="tag-input"]',
        previewwrapper: '[data-region="note-preview-wrapper"]',
        preview: '[data-region="note-preview"]'
    };

    var SAVE_DELAY = 500;
    var MIN_SELECTION_LENGTH = 5;
    var HIGHLIGHT_BUTTON_CLASS = 'local-sidenotes__highlight-action';
    var OPEN_DRAWER_QUERY_KEY = 'local_sidenotes_open';

    var state = null;

    var refreshTags = function() {
        if (!state.tagsenabled) {return Promise.resolve();}
        if (state.tagloading) {return state.tagloading;}
        state.tagloading = Promise.resolve(Ajax.call([{methodname: 'local_sidenotes_manage_tags',
            args: {operation: 'list'}}])[0]).then(function(response) {
            var list = state.root.querySelector('#local-sidenotes-sidebar-tags');
            list.replaceChildren();
            response.tags.forEach(function(tag) {list.appendChild(new Option(tag.name, tag.name));});
        }).catch(function() { /* Optional suggestions retry on the next opening or focus. */ })
            .finally(function() {state.tagloading = null;});
        return state.tagloading;
    };

    var renderPageCount = function(value) {
        var count = Number.isFinite(Number(value)) ? Math.max(0, Math.floor(Number(value))) : 0;
        var badge = state.root.querySelector('[data-region="page-note-count"]');
        var toggle = state.root.querySelector(SELECTORS.toggle);
        if (!badge || !toggle) {return;}
        badge.hidden = count === 0;
        badge.textContent = count > 99 ? '99+' : String(count);
        var label = state.togglelabel;
        if (count) {label += ' · ' + state.pagecountlabel.replace('__COUNT__', String(count));}
        toggle.title = label;
        toggle.setAttribute('aria-label', label);
    };

    // Only a count is requested while closed: no note text, files or mounted editors.
    var refreshPageCount = function() {
        var revision = ++state.countRevision;
        window.clearTimeout(state.countTimer);
        state.countTimer = window.setTimeout(function() {
            Promise.resolve(Ajax.call([{methodname: 'local_sidenotes_get_page_count',
                args: {courseid: state.courseid, pageurl: state.pageurl}}])[0]).then(function(count) {
                if (revision === state.countRevision) {renderPageCount(count);}
            }).catch(function() {
                // Optional indicator: hide an uncertain count; opening or the next change retries.
                if (revision === state.countRevision) {renderPageCount(0);}
            });
        }, 100);
    };

    var escapeHtml = function(value) {
        var div = document.createElement('div');
        div.textContent = String(value || '');
        return div.innerHTML.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    };

    var updateSearchVisibility = function() {
        var searchwrapper = state.root.querySelector(SELECTORS.searchwrapper);
        var searchInput = state.root.querySelector(SELECTORS.search);
        if (searchwrapper) {searchwrapper.style.display = '';}
        if (!state.notes.length) {
            if (searchInput) {
                searchInput.value = '';
            }
        }
    };

    var createDraftNote = function() {
        var now = Math.floor(Date.now() / 1000);

        return {
            id: 0,
            clientid: 'draft-' + Date.now() + '-' + Math.random().toString(16).slice(2),
            content: '',
            savedcontent: '',
            url: state.pageurl,
            pagetitle: state.pagetitle,
            courseid: state.courseid,
            isglobal: false,
            contentformat: 4,
            contenthtml: '',
            tagsenabled: state.tagsenabled,
            tags: [],
            tagschanged: false,
            screenshots: [],
            timecreated: now,
            timemodified: now,
            status: ''
        };
    };

    var normaliseSelectionText = function(text) {
        return String(text || '').replace(/\s+/g, ' ').trim();
    };

    var formatQuotedNote = function(text) {
        return '"' + normaliseSelectionText(text) + '"';
    };

    var normaliseNote = function(note) {
        var normalisednote = Object.assign({}, note, {
            clientid: note.clientid || ('note-' + note.id),
            content: note.content || '',
            savedcontent: note.content || '',
            quote: note.quote || '',
            quoteurl: note.quoteurl || '',
            url: note.url || '',
            pagetitle: note.pagetitle || '',
            isglobal: !!note.isglobal,
            contentformat: Number(note.contentformat || 0),
            contenthtml: note.contenthtml || '',
            tagsenabled: note.tagsenabled !== false,
            tags: note.tags || [],
            tagschanged: false,
            screenshots: note.screenshots || [],
            status: note.status || ''
        });

        normalisednote.hasquote = !!(normalisednote.quote && normalisednote.quote.trim() !== '');
        normalisednote.quotetext = normalisednote.quote;

        return normalisednote;
    };

    var getRoot = function() {
        return document.querySelector(SELECTORS.root);
    };

    var getList = function() {
        return state.root.querySelector(SELECTORS.list);
    };

    var getSearchTerm = function() {
        var searchInput = state.root.querySelector(SELECTORS.search);
        var value = searchInput ? searchInput.value : '';
        return String(value || '').toLowerCase();
    };

    var getNoteByKey = function(key) {
        return state.notes.find(function(note) {
            return note.clientid === key;
        }) || null;
    };

    var getNoteElementByKey = function(key) {
        return state.root.querySelector(SELECTORS.note + '[data-note-key="' + key + '"]');
    };

    var formattedDateCache = new Map();
    var pendingDates = [];
    var dateFlushScheduled = false;
    var getFormattedDate = function(timestamp) {
        if (formattedDateCache.has(timestamp)) {return formattedDateCache.get(timestamp);}
        var value = new Promise(function(resolve, reject) {
            pendingDates.push({timestamp: timestamp, resolve: resolve, reject: reject});
        });
        formattedDateCache.set(timestamp, value);
        // Bound memory during long-lived sessions without cancelling pending requests.
        if (formattedDateCache.size > 1000) {formattedDateCache.delete(formattedDateCache.keys().next().value);}
        if (!dateFlushScheduled) {
            dateFlushScheduled = true;
            Promise.resolve().then(function() {
                var batch = pendingDates;
                pendingDates = [];
                dateFlushScheduled = false;
                return Str.get_string('strftimedatetimeshort', 'langconfig').then(function(format) {
                    return UserDate.get(batch.map(function(item) {return {timestamp: item.timestamp, format: format};}));
                }).then(function(dates) {
                    batch.forEach(function(item, index) {item.resolve(dates[index]);});
                }).catch(function(error) {
                    batch.forEach(function(item) {
                        formattedDateCache.delete(item.timestamp);
                        item.reject(error);
                    });
                });
            });
        }
        return value;
    };

    var setNoteStatus = function(noteEl, text, timestamp) {
        var statusEl = noteEl.querySelector(SELECTORS.status);
        if (statusEl) {
            if (text) {
                statusEl.textContent = text;
            } else if (timestamp) {
                getFormattedDate(timestamp).then(function(date) {
                    var noteKey = noteEl.getAttribute('data-note-key');
                    var note = getNoteByKey(noteKey);
                    // Only update if the note hasn't changed its status while we were fetching the date
                    if (note && !note.status && note.timemodified === timestamp) {
                        statusEl.textContent = state.strings.updatedlabel + ': ' + date;
                    }
                    return true;
                }).catch(function() {
                    var note = getNoteByKey(noteEl.getAttribute('data-note-key'));
                    if (note && !note.status && note.timemodified === timestamp) {
                        statusEl.textContent = state.strings.updatedlabel + ': ' + new Date(timestamp * 1000).toLocaleString();
                    }
                });
            } else {
                statusEl.textContent = '';
            }
        }
    };

    var setNoteLocation = function(noteEl, url, hasquote) {
        var locationEl = noteEl.querySelector('[data-region="note-location"]');
        if (!locationEl) {
            return;
        }

        if (hasquote || !url) {
            locationEl.innerHTML = '';
            return;
        }

        locationEl.textContent = state.strings.locationlabel + ': ';
        var a = document.createElement('a');
        a.setAttribute('href', url);
        a.textContent = url;
        locationEl.appendChild(a);
    };

    var setNoteQuote = function(noteEl, note) {
        var wrapper = noteEl.querySelector(SELECTORS.quotewrapper);
        var quote = noteEl.querySelector(SELECTORS.quote);
        var link = noteEl.querySelector(SELECTORS.quotelink);

        if (!note.hasquote) {
            if (wrapper) {
                wrapper.setAttribute('hidden', 'hidden');
            }
            if (quote) {
                quote.textContent = '';
            }
            if (link) {
                link.setAttribute('href', '#');
                link.setAttribute('hidden', 'hidden');
            }
            return;
        }

        if (quote) {
            quote.textContent = note.quotetext;
        }
        if (link) {
            var safeHref = '#';
            if (note.quoteurl && /^(https?:\/\/|#)/i.test(note.quoteurl)) {
                safeHref = note.quoteurl;
            }
            link.setAttribute('href', safeHref);
            if (note.quoteurl) {
                link.removeAttribute('hidden');
            } else {
                link.setAttribute('hidden', 'hidden');
            }
        }
        if (wrapper) {
            wrapper.removeAttribute('hidden');
        }
    };

    var setNoteGlobal = function(noteEl, note) {
        var toggle = noteEl.querySelector('[data-action="toggle-global"]');
        var badge = noteEl.querySelector('[data-region="global-badge"]');
        var label = noteEl.querySelector('[data-region="global-label"]');
        var inputid = 'local-sidenotes-global-' + note.clientid;

        if (toggle) {
            toggle.id = inputid;
            toggle.checked = !!note.isglobal;
            toggle.setAttribute('data-note-key', note.clientid);
        }
        if (label) {
            label.setAttribute('for', inputid);
        }
        if (badge) {
            if (note.isglobal) {
                badge.removeAttribute('hidden');
            } else {
                badge.setAttribute('hidden', 'hidden');
            }
        }
    };

    var renderScreenshots = function(noteEl, note) {
        var container = noteEl.querySelector(SELECTORS.screenshots);
        if (!container) {
            return;
        }
        container.innerHTML = '';
        (note.screenshots || []).forEach(function(screenshot) {
            var figure = document.createElement('figure');
            figure.className = 'local-sidenotes__screenshot';

            var link = document.createElement('a');
            link.href = screenshot.url;
            link.setAttribute('data-sidenotes-image', '1');
            link.target = '_blank';
            link.rel = 'noopener';
            var image = document.createElement('img');
            image.src = screenshot.url;
            image.alt = screenshot.filename;
            image.loading = 'lazy';
            link.appendChild(image);

            var remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'btn btn-sm btn-danger local-sidenotes__screenshot-delete';
            remove.setAttribute('data-action', 'delete-screenshot');
            remove.setAttribute('data-fileid', screenshot.id);
            remove.setAttribute('title', state.strings.deleteimagelabel);
            remove.setAttribute('aria-label', state.strings.deleteimagelabel);
            remove.textContent = '×';

            figure.appendChild(link);
            figure.appendChild(remove);
            container.appendChild(figure);
        });
    };

    var parseTags = function(value) {
        var seen = {};
        return String(value || '').split(',').map(function(tag) {
            return tag.trim();
        }).filter(function(tag) {
            var key = tag.toLowerCase();
            if (!tag || seen[key]) {
                return false;
            }
            seen[key] = true;
            return true;
        }).slice(0, 20);
    };

    var autogrowTextarea = function(textarea) {
        if (!textarea || textarea.hidden) {
            return;
        }
        var configuredMaxHeight = parseFloat(window.getComputedStyle(textarea).maxHeight);
        var maxHeight = Number.isFinite(configuredMaxHeight) && configuredMaxHeight > 0
            ? configuredMaxHeight
            : Math.floor(window.innerHeight * 0.45);
        textarea.style.height = 'auto';
        var borderHeight = Math.max(0, textarea.offsetHeight - textarea.clientHeight);
        var contentHeight = textarea.scrollHeight + borderHeight;
        textarea.style.height = Math.min(contentHeight, maxHeight) + 'px';
        textarea.style.overflowY = contentHeight > maxHeight ? 'auto' : 'hidden';
    };

    var autogrowTextareas = function() {
        if (!state.root) {
            return;
        }
        var panel = state.root.querySelector(SELECTORS.panel);
        if (panel && panel.getAttribute('aria-hidden') === 'true') {return;}
        state.root.querySelectorAll(SELECTORS.quotewrapper).forEach(function(wrapper) {
            var text = wrapper.querySelector(SELECTORS.quote), button = wrapper.querySelector('[data-action="toggle-quote"]');
            if (!text || !button || !text.offsetWidth) {return;}
            var style = window.getComputedStyle(text);
            var padding = parseFloat(style.paddingTop) + parseFloat(style.paddingBottom);
            button.hidden = text.scrollHeight <= parseFloat(style.lineHeight) * 3 + padding + 1;
            wrapper.classList.toggle('local-sidenotes-center__quote--collapsible', !button.hidden);
            if (button.hidden) {
                wrapper.classList.remove('local-sidenotes-center__quote--expanded');
                button.setAttribute('aria-expanded', 'false'); button.textContent = button.dataset.more;
            }
        });
        state.root.querySelectorAll(SELECTORS.textarea).forEach(function(textarea) {
            // Closed global groups and filtered notes do not need a rich editor until they become visible.
            if (!textarea.offsetWidth) {return;}
            Editor.attach(textarea, {format: textarea.dataset.contentformat}).catch(Notification.exception);
            autogrowTextarea(textarea);
        });
    };

    var scheduleAutogrowTextareas = function() {
        window.requestAnimationFrame(function() {
            autogrowTextareas();
        });
    };

    var renderTagsAndPreview = function(noteEl, note) {
        var tagswrapper = noteEl.querySelector(SELECTORS.tagswrapper);
        var tagsinput = noteEl.querySelector(SELECTORS.tagsinput);
        var tagslist = noteEl.querySelector('[data-region="note-tags"]');
        var previewwrapper = noteEl.querySelector(SELECTORS.previewwrapper);
        var preview = noteEl.querySelector(SELECTORS.preview);

        if (tagswrapper) {
            if (note.tagsenabled) {
                tagswrapper.removeAttribute('hidden');
            } else {
                tagswrapper.setAttribute('hidden', 'hidden');
            }
        }
        if (tagsinput) {
            var tagsinputid = 'local-sidenotes-tags-' + note.clientid;
            tagsinput.id = tagsinputid;
        }
        if (tagslist) {
            tagslist.replaceChildren();
            (note.tags || []).forEach(function(tag) {
                var chip = document.createElement('span'); chip.className = 'badge local-sidenotes-center__tag';
                chip.style.setProperty('--sidenotes-tag-bg', tag.background);
                chip.style.setProperty('--sidenotes-tag-fg', tag.foreground);
                var name = document.createElement('span'); name.textContent = tag.name;
                var remove = document.createElement('button'); remove.type = 'button'; remove.textContent = '×';
                remove.dataset.action = 'remove-tag'; remove.dataset.tagname = tag.name;
                remove.setAttribute('aria-label', state.strings.removetaglabel.replace('__TAG__', tag.name));
                remove.disabled = !!note.tagpending || !!note.archiving;
                chip.append(name, remove); tagslist.appendChild(chip);
            });
        }

        if (preview) {
            preview.innerHTML = note.contenthtml || '';
        }
        if (previewwrapper) {
            if (String(note.content || '').trim()) {
                previewwrapper.removeAttribute('hidden');
            } else {
                previewwrapper.setAttribute('hidden', 'hidden');
                previewwrapper.removeAttribute('open');
            }
        }
    };

    var updateNoteElement = function(note, noteEl, preservecontent) {
        var textarea = noteEl.querySelector(SELECTORS.textarea);
        var currentcontent = preservecontent && textarea ? textarea.value : note.content;
        var textareaid = 'local-sidenotes-textarea-' + note.clientid;

        noteEl.setAttribute('data-note-key', note.clientid);

        if (textarea) {
            textarea.setAttribute('id', textareaid);
            textarea.setAttribute('data-note-key', note.clientid);
            textarea.setAttribute('placeholder', state.strings.placeholder);
            textarea.dataset.contentformat = String(note.contentformat || 4);

            if (textarea.value !== currentcontent) {
                textarea.value = currentcontent;
                var editor = Editor.get(textarea);
                if (editor && editor.reset) {editor.reset(currentcontent, note.contentformat);}
            }
            autogrowTextarea(textarea);
        }

        var deletebutton = noteEl.querySelector(SELECTORS.deletebutton);
        if (deletebutton) {
            deletebutton.setAttribute('data-noteid', note.id || 0);
        }

        setNoteStatus(noteEl, note.status, note.timemodified);
        setNoteQuote(noteEl, note);
        setNoteLocation(noteEl, note.url, note.hasquote);
        setNoteGlobal(noteEl, note);
        renderScreenshots(noteEl, note);
        renderTagsAndPreview(noteEl, note);

        var copyBtn = noteEl.querySelector('[data-action="copy-note"]');
        if (copyBtn) {
            if (currentcontent.trim().length > 0) {
                copyBtn.style.display = 'inline-flex';
            } else {
                copyBtn.style.display = 'none';
            }
        }
    };

    var createNoteElement = function(note) {
        var template = state.root.querySelector(SELECTORS.noteTemplate);
        var element = document.importNode(template.content.firstElementChild, true);

        updateNoteElement(note, element, false);

        return element;
    };

    var renderEmptyState = function() {applyFilter();};

    var noteMatchesSearch = function(note, term) {
        if (!term) {
            return true;
        }

        return String(note.content || '').toLowerCase().indexOf(term) !== -1 ||
            String(note.quote || '').toLowerCase().indexOf(term) !== -1 ||
            String(note.pagetitle || '').toLowerCase().indexOf(term) !== -1 ||
            (note.tags || []).some(function(tag) {
                return String(tag.name || '').toLowerCase().indexOf(term) !== -1;
            });
    };

    var selectTab = function(tab, focus) {
        var list = getList();
        var old = list.querySelector('[data-region="' + (state.activeTab === 'global' ? 'global-list' : 'page-group') + '"]');
        if (old) {state.tabScroll[state.activeTab] = list.scrollTop;}
        state.activeTab = tab;
        state.root.querySelectorAll('[data-action="note-tab"]').forEach(function(button) {
            var selected = button.dataset.tab === tab;
            button.setAttribute('aria-selected', String(selected));
            button.tabIndex = selected ? 0 : -1;
            button.classList.toggle('active', selected);
            if (selected && focus) {button.focus();}
        });
        applyFilter();
        list.scrollTop = state.tabScroll[tab] || 0;
        scheduleAutogrowTextareas();
    };

    var ensureGroups = function() {
        var list = getList();
        if (list.querySelector('[data-region="page-group"]')) {return;}
        list.querySelectorAll(SELECTORS.emptystate).forEach(function(node) {node.remove();});
        ['page', 'global'].forEach(function(tab) {
            var group = document.createElement('div');
            group.dataset.region = tab === 'page' ? 'page-group' : 'global-list';
            group.id = 'local-sidenotes-tabpanel-' + tab;
            group.setAttribute('role', 'tabpanel');
            group.setAttribute('aria-labelledby', 'local-sidenotes-tab-' + tab);
            list.appendChild(group);
        });
    };

    var applyFilter = function() {
        var term = getSearchTerm(), list = getList();
        ensureGroups();
        var counts = {page: 0, global: 0};
        var totals = {page: 0, global: 0};
        state.notes.forEach(function(note) {
            var tab = note.isglobal ? 'global' : 'page';
            totals[tab]++;
            if (noteMatchesSearch(note, term)) {counts[tab]++;}
        });
        list.querySelectorAll(SELECTORS.note).forEach(function(noteEl) {
            var note = getNoteByKey(noteEl.dataset.noteKey);
            var destination = list.querySelector(note && note.isglobal ? '[data-region="global-list"]' : '[data-region="page-group"]');
            if (noteEl.parentElement !== destination) {destination.appendChild(noteEl);}
            noteEl.hidden = !note || !noteMatchesSearch(note, term);
            noteEl.style.display = '';
        });
        ['page', 'global'].forEach(function(tab) {
            var button = state.root.querySelector('[data-tab="' + tab + '"]');
            button.querySelector('[data-region="tab-count"]').textContent = term ? counts[tab] + '/' + totals[tab] : totals[tab];
            var group = list.querySelector(tab === 'page' ? '[data-region="page-group"]' : '[data-region="global-list"]');
            group.hidden = state.activeTab !== tab;
            group.querySelectorAll(SELECTORS.emptystate).forEach(function(node) {node.remove();});
            if (!counts[tab]) {
                var empty = document.createElement('p'); empty.className = 'local-sidenotes__empty';
                empty.textContent = term ? state.strings.noresultstext :
                    (tab === 'page' ? state.strings.pageempty : state.strings.globalempty);
                group.appendChild(empty);
            }
        });
    };

    var renderNotes = function() {
        updateSearchVisibility();
        ensureGroups();
        state.notes.forEach(function(note) {
            if (!getNoteElementByKey(note.clientid)) {
                getList().querySelector(note.isglobal ? '[data-region="global-list"]' : '[data-region="page-group"]')
                    .appendChild(createNoteElement(note));
            }
        });
        applyFilter();
        scheduleAutogrowTextareas();
    };

    var openSidebar = function() {
        setOpenState(true);
    };

    var createHighlightButton = function() {
        var button = document.createElement('button');
        button.type = 'button';
        button.className = HIGHLIGHT_BUTTON_CLASS;
        button.setAttribute('aria-label', state.strings.highlightlabel);
        button.textContent = '+';
        button.setAttribute('hidden', 'hidden');
        document.body.appendChild(button);
        return button;
    };

    var hideHighlightButton = function(clearselection) {
        if (!state || !state.highlightbutton) {
            return;
        }

        state.highlightbutton.setAttribute('hidden', 'hidden');
        state.highlightselectiontext = '';

        if (clearselection) {
            try {
                window.getSelection().removeAllRanges();
            } catch (e) {
                // Ignore — selection API may not be available.
            }
        }
    };

    var showHighlightButton = function(rect, text) {
        var buttonwidth = 40;
        var buttonheight = 40;
        var spacing = 10;
        var top = rect.top - buttonheight - spacing;
        var left = rect.left + (rect.width / 2) - (buttonwidth / 2);
        var maxleft = Math.max(spacing, window.innerWidth - buttonwidth - spacing);

        if (top < spacing) {
            top = rect.bottom + spacing;
        }

        left = Math.max(spacing, Math.min(left, maxleft));

        state.highlightselectiontext = text;
        state.highlightbutton.style.top = top + 'px';
        state.highlightbutton.style.left = left + 'px';
        state.highlightbutton.removeAttribute('hidden');
    };

    var getValidSelection = function(targetWindow) {
        var selection;
        var text;
        var range;
        var container;
        var win = targetWindow || window;

        try {
            selection = win.getSelection();

            if (!selection || selection.rangeCount === 0 || selection.isCollapsed) {
                return null;
            }

            text = normaliseSelectionText(selection.toString());

            if (text.length <= MIN_SELECTION_LENGTH) {
                return null;
            }

            range = selection.getRangeAt(0);
            container = range.commonAncestorContainer;

            if (container && container.nodeType === Node.TEXT_NODE) {
                container = container.parentNode;
            }

            if (!container || container.closest(SELECTORS.root)) {
                return null;
            }

            if (container.closest('input, textarea, button')) {
                return null;
            }

            return {
                text: text,
                rect: range.getBoundingClientRect()
            };
        } catch (e) {
            return null;
        }
    };

    // Native messaging releases its focus trap in a promise chain. Focus the requested
    // editor after that handover and layout, only while our panel and tab remain visible.
    var focusEditor = function(textarea) {
        var revision = state.focusRevision;
        Promise.resolve(state.focusReady).then(function() {
            window.requestAnimationFrame(function() {
                if (revision === state.focusRevision && textarea.isConnected
                        && textarea.closest(SELECTORS.note)?.offsetWidth && state.root.classList.contains('is-open')) {
                    Editor.focus(textarea).catch(Notification.exception);
                }
            });
        });
    };

    var prependNote = function(note) {
        ensureGroups();
        selectTab('page', false);
        state.notes.unshift(note);
        var group = getList().querySelector('[data-region="page-group"]');
        if (group) {group.prepend(createNoteElement(note)); applyFilter(); scheduleAutogrowTextareas();}
        else {renderNotes();}
    };

    var setOpenState = function(isopen, returnFocus) {
        var revision = ++state.focusRevision;
        var panel = state.root.querySelector(SELECTORS.panel);
        var toggle = state.root.querySelector(SELECTORS.toggle);

        if (isopen) {
            state.focusReady = state.panel.show();
            panel.hidden = false;
            loadNotes().catch(function() { /* Inline retry keeps the local draft available. */ });
            state.root.classList.add('is-open');
        } else {
            if (panel.contains(document.activeElement)) {state.lastFocus = document.activeElement;}
            state.panel.release();
            panel.hidden = true;
            state.root.classList.remove('is-open');
        }

        if (panel) {
            panel.setAttribute('aria-hidden', isopen ? 'false' : 'true');
        }
        if (toggle) {
            toggle.setAttribute('aria-expanded', isopen ? 'true' : 'false');
        }

        if (isopen) {
            scheduleAutogrowTextareas();
            var closeBtn = panel ? panel.querySelector(SELECTORS.close) : null;
            Promise.resolve(state.focusReady).then(function() {
                window.requestAnimationFrame(function() {
                    if (revision !== state.focusRevision || !state.root.classList.contains('is-open')) {return;}
                    if (state.lastFocus?.isConnected && state.lastFocus.offsetWidth) {
                        state.lastFocus.focus({preventScroll: true});
                    } else if (closeBtn) {
                        closeBtn.focus();
                    }
                });
            });
        } else {
            if (toggle && returnFocus !== false) {
                toggle.focus();
            }
        }
    };

    var consumeOpenDrawerLink = function() {
        var url;

        try {
            url = new URL(window.location.href);
        } catch (e) {
            return false;
        }

        if (url.searchParams.get(OPEN_DRAWER_QUERY_KEY) !== '1') {
            return false;
        }

        url.searchParams.delete(OPEN_DRAWER_QUERY_KEY);
        if (window.history && typeof window.history.replaceState === 'function') {
            window.history.replaceState(window.history.state, document.title, url.toString());
        }
        return true;
    };

    var saveNote = function(note) {
        if (note.tagrequest) {return note.tagrequest.then(function() {return saveNote(note);});}
        if (note.saving) {return note.saving.then(function() {return saveNote(note);});}
        var request;
        var creating = !note.id;
        var noteEl = getNoteElementByKey(note.clientid);
        var submittedTags = (note.tags || []).map(function(tag) {
            return tag.name || '';
        });
        var updateTags = !!note.tagschanged;

        if (noteEl) {
            setNoteStatus(noteEl, state.strings.savingtext, note.timemodified);
        }

        var args = note.id ? {noteid: note.id, operation: 'content', content: note.content,
            expectedcontent: note.savedcontent} : {
                id: note.id || 0,
                courseid: note.courseid || 0,
                content: note.content,
                url: note.url || state.pageurl,
                pagetitle: note.pagetitle || state.pagetitle,
                isglobal: !!note.isglobal,
                quote: note.quote || '',
                quoteurl: note.quoteurl || '',
                tags: submittedTags,
                updatetags: updateTags
            };
        request = Ajax.call([{
            methodname: note.id ? 'local_sidenotes_edit_note' : 'local_sidenotes_save_note',
            args: args
        }])[0];

        note.saving = Promise.resolve(request).then(function(response) {
            var savednote = normaliseNote(response);
            var currentnoteEl = getNoteElementByKey(note.clientid);

            savednote.hasquote = !!(savednote.quote && savednote.quote.trim() !== '');
            savednote.quotetext = savednote.quote;

            note.id = savednote.id;
            note.savedcontent = savednote.content;
            note.unbound = savednote.unbound;
            note.courseid = savednote.courseid;
            note.userid = savednote.userid;
            note.url = savednote.url;
            note.pagetitle = savednote.pagetitle;
            note.isglobal = savednote.isglobal;
            note.contentformat = savednote.contentformat;
            note.contenthtml = savednote.contenthtml;
            note.tagsenabled = savednote.tagsenabled;
            if (!updateTags || submittedTags.join('\n') === (note.tags || []).map(function(tag) {
                return tag.name || '';
            }).join('\n')) {
                note.tags = savednote.tags;
                note.tagschanged = false;
            }
            note.screenshots = savednote.screenshots;
            note.quote = savednote.quote;
            note.quoteurl = savednote.quoteurl;
            note.hasquote = savednote.hasquote;
            note.quotetext = savednote.quotetext;
            note.timecreated = savednote.timecreated;
            note.timemodified = savednote.timemodified;
            note.status = state.strings.savedtext;
            if (creating) {refreshPageCount();}

            if (currentnoteEl) {
                setNoteStatus(currentnoteEl, note.status, note.timemodified);
                setNoteQuote(currentnoteEl, note);
                setNoteLocation(currentnoteEl, note.url, note.hasquote);
                setNoteGlobal(currentnoteEl, note);
                renderScreenshots(currentnoteEl, note);
                renderTagsAndPreview(currentnoteEl, note);
                if (savednote.unbound && !savednote.isglobal) {
                    state.notes = state.notes.filter(function(item) {return item.clientid !== note.clientid;});
                    currentnoteEl.remove();
                }
                applyFilter();

                setTimeout(function() {
                    if (note.status === state.strings.savedtext) {
                        note.status = '';
                        setNoteStatus(currentnoteEl, note.status, note.timemodified);
                    }
                }, 3000);
            }
            return response;
        }).catch(function(error) {
            note.status = state.strings.errortext;

            if (noteEl) {
                setNoteStatus(noteEl, note.status, note.timemodified);
            }

            if (error?.message) {Notification.exception(error);}
            else {Notification.alert(state.strings.errortext, state.strings.retrytext);}
            throw error;
        }).finally(function() {note.saving = null;});
        return note.saving;
    };

    // Categories save independently: never submit stale content or scope from the drawer.
    var saveTags = function(note, names, noteEl) {
        if (note.tagpending) {return;}
        note.tagerror = false;
        note.tagpending = true;
        var form = noteEl.querySelector('[data-region="tag-form"]');
        form.querySelectorAll('input,button').forEach(function(control) {control.disabled = true;});
        renderTagsAndPreview(noteEl, note);
        var ready = note.id ? Promise.resolve(note.saving) : saveNote(note);
        note.tagrequest = Promise.resolve(ready).then(function() {
            return Ajax.call([{methodname: 'local_sidenotes_edit_note',
                args: {noteid: note.id, operation: 'tags', tags: names}}])[0];
        }).then(function(saved) {
            note.tags = saved.tags; note.timemodified = saved.timemodified;
            refreshTags();
            noteEl.querySelector(SELECTORS.tagsinput).value = '';
            setNoteStatus(noteEl, state.strings.savedtext, note.timemodified); applyFilter();
        }).catch(function(error) {note.tagerror = true; Notification.exception(error);}).finally(function() {
            note.tagrequest = null;
            note.tagpending = false; renderTagsAndPreview(noteEl, note);
            form.querySelectorAll('input,button').forEach(function(control) {control.disabled = !!note.archiving;});
        });
    };

    var scheduleSave = function(note) {
        var existingtimer = state.timers[note.clientid];

        if (existingtimer) {
            window.clearTimeout(existingtimer);
        }

        state.timers[note.clientid] = window.setTimeout(function() {
            delete state.timers[note.clientid];
            saveNote(note).catch(function() {
                // saveNote already presents the error and updates the note status.
            });
        }, SAVE_DELAY);
    };

    // QuickNote 0.12 lazy-loading concept (Matheus Mathias). Side Notes retains mounted
    // editors and merges into current state rather than replacing drafts/focus on response.
    var loadNotes = function() {
        refreshTags();
        if (state.loaded) {return Promise.resolve();}
        if (state.loading) {return state.loading;}
        var indicator = document.createElement('p');
        indicator.className = 'local-sidenotes__loading small text-muted';
        indicator.dataset.region = 'loading'; indicator.setAttribute('role', 'status');
        indicator.textContent = state.strings.loadingtext;
        getList().querySelectorAll('[data-action="retry-load"]').forEach(function(button) {button.remove();});
        getList().appendChild(indicator);
        var request = Ajax.call([{
            methodname: 'local_sidenotes_get_notes',
            args: {
                courseid: state.courseid,
                pageurl: state.pageurl
            }
        }])[0];

        state.loading = Promise.resolve(request).then(function(response) {
            var known = new Set(state.notes.filter(function(note) {return note.id;}).map(function(note) {return note.id;}));
            var fetched = response.filter(function(note) {
                return !known.has(Number(note.id)) && !state.removedIds.has(Number(note.id));
            }).map(normaliseNote);
            state.notes = state.notes.concat(fetched);
            state.loaded = true;
            refreshPageCount();
            var list = getList(), pageGroup = list.querySelector('[data-region="page-group"]');
            if (!pageGroup) {renderNotes();}
            else {
                var globalList = list.querySelector('[data-region="global-list"]');
                fetched.forEach(function(note) {(note.isglobal ? globalList : pageGroup).appendChild(createNoteElement(note));});
                applyFilter(); scheduleAutogrowTextareas();
            }
            return response;
        }).catch(function(error) {
            var retry = document.createElement('button'); retry.type = 'button';
            retry.className = 'btn btn-link btn-sm'; retry.dataset.action = 'retry-load';
            retry.textContent = state.strings.loaderror; getList().appendChild(retry);
            throw error;
        }).finally(function() {
            indicator.remove(); state.loading = null;
        });
        return state.loading;
    };

    var archiveNote = function(note, noteEl) {
        if (note.archiving || note.archived) {return;}
        note.archiving = true;
        window.clearTimeout(state.timers[note.clientid]); delete state.timers[note.clientid];
        var disabled = Array.from(noteEl.querySelectorAll('button,input,textarea,[contenteditable="true"]'))
            .map(function(control) {return {node: control, disabled: control.disabled,
                editable: control.getAttribute('contenteditable')};});
        disabled.forEach(function(item) {item.node.disabled = true;
            if (item.editable !== null) {item.node.setAttribute('contenteditable', 'false');}});
        noteEl.setAttribute('aria-busy', 'true');
        Promise.resolve(note.mediarequest).then(function() {return note.tagrequest;}).then(function() {
            if (note.tagerror || note.mediaerror) {throw new Error(state.strings.errortext);}
            return Promise.resolve(note.saving).then(function() {
                return !note.id || note.content !== note.savedcontent || note.tagschanged ? saveNote(note) : null;
            });
        }).then(function() {
            return Ajax.call([{methodname: 'local_sidenotes_manage_archive',
                args: {operation: 'archive', noteid: note.id}}])[0];
        }).then(function(response) {
            state.notes = state.notes.filter(function(item) {return item !== note;});
            noteEl.remove();
            document.dispatchEvent(new CustomEvent('local_sidenotes:archivechanged', {detail: Object.assign({sidebar: true}, response)}));
            applyFilter();
            state.root.querySelector(SELECTORS.toggle).focus();
        }).catch(function(error) {setNoteStatus(noteEl, state.strings.errortext, note.timemodified);
            Notification.exception(error);}).finally(function() {
            note.archiving = false; noteEl.removeAttribute('aria-busy');
            disabled.forEach(function(item) {item.node.disabled = item.disabled;
                if (item.editable !== null) {item.node.setAttribute('contenteditable', item.editable);}});
            renderTagsAndPreview(noteEl, note);
            noteEl.querySelectorAll('[data-region="tag-form"] input,[data-region="tag-form"] button')
                .forEach(function(control) {control.disabled = !!note.tagpending;});
        });
    };

    var deleteNote = function(note, noteEl) {
        var request = Ajax.call([{
            methodname: 'local_sidenotes_delete_note',
            args: {
                noteid: note.id
            }
        }])[0];

        request.then(function(response) {
            if (!response.deleted) {
                return response;
            }

            state.notes = state.notes.filter(function(item) {
                return item.clientid !== note.clientid;
            });

            if (state.timers[note.clientid]) {
                window.clearTimeout(state.timers[note.clientid]);
                delete state.timers[note.clientid];
            }

            if (noteEl) {
                noteEl.remove();
            }

            if (!state.notes.length) {
                renderEmptyState();
            }
            updateSearchVisibility();

            // Return focus to a logical element to prevent focus loss
            refreshPageCount();
            var addBtn = state.root.querySelector(SELECTORS.add);
            if (addBtn) {
                addBtn.focus();
            }
            return response;
        }).catch(function(error) {
            Notification.exception(error);
        });
    };

    var createHighlightNote = function(text) {
        var note = createDraftNote();
        var quoteurl = state.pageurl + '#:~:text=' + encodeURIComponent(text);

        note.content = '';
        note.url = state.pageurl;
        note.pagetitle = state.pagetitle;
        note.quote = formatQuotedNote(text);
        note.quoteurl = quoteurl;
        note.timemodified = Math.floor(Date.now() / 1000);
        note.status = state.strings.savingtext;

        prependNote(note);
        openSidebar();

        var noteEl = getNoteElementByKey(note.clientid);
        var textarea = noteEl ? noteEl.querySelector(SELECTORS.textarea) : null;
        if (textarea) {
            focusEditor(textarea);
        }

        saveNote(note).catch(function() {
            // saveNote already presents the error and updates the note status.
        });
    };

    var uploadScreenshot = function(note, file) {
        note.mediaerror = false;
        var noteEl = getNoteElementByKey(note.clientid);
        if (state.timers[note.clientid]) {
            window.clearTimeout(state.timers[note.clientid]);
            delete state.timers[note.clientid];
        }

        var ensureSaved = note.id ? Promise.resolve() : saveNote(note);
        return ensureSaved.then(function() {
            if (noteEl) {
                setNoteStatus(noteEl, state.strings.uploadingtext, note.timemodified);
            }
            return ImageUpload.prepare(file);
        }).then(function(data) {
            return Ajax.call([{
                methodname: 'local_sidenotes_upload_screenshot',
                args: {
                    noteid: note.id,
                    filename: data.filename,
                    mimetype: data.mimetype,
                    data: data.data
                }
            }])[0];
        }).then(function(screenshot) {
            note.screenshots = note.screenshots || [];
            note.screenshots.push(screenshot);
            if (noteEl) {
                renderScreenshots(noteEl, note);
                setNoteStatus(noteEl, state.strings.savedtext, note.timemodified);
            }
            return screenshot;
        }).catch(function(error) {
            note.mediaerror = true;
            if (noteEl) {
                setNoteStatus(noteEl, state.strings.errortext, note.timemodified);
            }
            Notification.exception(error);
        });
    };

    var deleteScreenshot = function(note, fileid, noteEl) {
        if (note.archiving) {return;}
        note.mediaerror = false;
        note.mediarequest = Promise.resolve(note.mediarequest).then(function() {return Ajax.call([{
            methodname: 'local_sidenotes_delete_screenshot',
            args: {noteid: note.id, fileid: fileid}
        }])[0];}).then(function(response) {
            if (response.deleted) {
                note.screenshots = (note.screenshots || []).filter(function(screenshot) {
                    return Number(screenshot.id) !== Number(fileid);
                });
                renderScreenshots(noteEl, note);
            }
            return response;
        }).catch(function(error) {note.mediaerror = true; Notification.exception(error);});
    };

    var bindEvents = function() {
        state.root.addEventListener('focusin', function(event) {
            if (event.target.matches(SELECTORS.tagsinput)) {refreshTags();}
        });
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {refreshPageCount();}
        });
        document.addEventListener('local_sidenotes:notesupdated', function(event) {
            refreshPageCount();
            if (!state.loaded && !state.loading) {return;}
            var ids = (event.detail || {}).ids || [];
            Promise.resolve(Ajax.call([{methodname: 'local_sidenotes_get_notes',
                args: {courseid: state.courseid, pageurl: state.pageurl}}])[0]).then(function(notes) {
                var incoming = new Map(notes.map(function(note) {return [Number(note.id), note];}));
                ids.forEach(function(id) {
                    var note = state.notes.find(function(item) {return Number(item.id) === Number(id);});
                    var updated = incoming.get(Number(id));
                    if (note && updated) {
                        // Category/scope updates never overwrite a separately edited drawer text draft.
                        note.isglobal = updated.isglobal; note.tags = updated.tags;
                        var element = getNoteElementByKey(note.clientid);
                        if (element && !note.tagpending) {renderTagsAndPreview(element, note);}
                    } else if (note && !updated && !note.saving && !note.tagpending && note.content === note.savedcontent) {
                        var old = getNoteElementByKey(note.clientid); if (old) {old.remove();}
                        state.notes = state.notes.filter(function(item) {return item !== note;});
                    } else if (!note && updated) {prependNote(normaliseNote(updated));}
                });
                applyFilter(); scheduleAutogrowTextareas();
            }).catch(Notification.exception);
        });
        document.addEventListener('local_sidenotes:archivechanged', function(event) {
            var change = event.detail || {};
            if (!change.noteid) {return;}
            refreshPageCount();
            if (change.archived) {state.removedIds.add(Number(change.noteid));}
            else {state.removedIds.delete(Number(change.noteid));}
            if (!state.loaded && !state.loading) {return;}
            var note = state.notes.find(function(item) {return Number(item.id) === Number(change.noteid);});
            if (change.archived) {
                if (!note) {return;}
                window.clearTimeout(state.timers[note.clientid]); delete state.timers[note.clientid];
                var element = getNoteElementByKey(note.clientid);
                if (note.saving || note.tagpending || note.content !== note.savedcontent) {
                    // Never discard a separately edited local draft when the overview archives its record.
                    note.archived = true;
                    Str.get_string('archive:draftblocked', 'local_sidenotes').then(function(message) {
                        if (element && element.isConnected) {setNoteStatus(element, message, note.timemodified);}
                    }).catch(Notification.exception);
                    return;
                }
                state.notes = state.notes.filter(function(item) {return item !== note;});
                if (element) {element.remove();}
                updateSearchVisibility(); applyFilter();
            } else if (note) {
                note.archived = false;
            } else {
                Promise.resolve(Ajax.call([{methodname: 'local_sidenotes_get_notes',
                    args: {courseid: state.courseid, pageurl: state.pageurl}}])[0]).then(function(notes) {
                    var restored = notes.find(function(item) {return Number(item.id) === Number(change.noteid);});
                    if (!restored || state.notes.some(function(item) {return Number(item.id) === Number(restored.id);})) {return;}
                    restored = normaliseNote(restored); state.notes.unshift(restored);
                    var group = getList().querySelector(restored.isglobal ? '[data-region="global-list"]' : '[data-region="page-group"]');
                    if (!group) {renderNotes();} else {group.prepend(createNoteElement(restored)); applyFilter(); scheduleAutogrowTextareas();}
                }).catch(Notification.exception);
            }
        });
        state.highlightbutton.addEventListener('mousedown', function(e) {
            e.preventDefault();
        });

        state.highlightbutton.addEventListener('click', function() {
            var text = state.highlightselectiontext;
            hideHighlightButton(true);

            if (!text) {
                return;
            }

            createHighlightNote(text);
        });

        // Handle text selection highlight on mouseup.
        document.addEventListener('mouseup', function(e) {
            if (e.target.closest('.' + HIGHLIGHT_BUTTON_CLASS)) {
                return;
            }
            var result = getValidSelection();
            if (result && result.rect && result.rect.width) {
                showHighlightButton(result.rect, result.text);
            } else {
                hideHighlightButton(false);
            }
        });

        document.addEventListener('keyup', function(e) {
            if (Gallery.consumeEscape(e)) {return;}
            if (e.key === 'Escape' && !document.querySelector('.modal.show, dialog[open], .pswp--open')
                    && state.root.classList.contains('is-open')) {
                setOpenState(false);
            }
        });

        var handleToggleClick = function() {
            setOpenState(!state.root.classList.contains('is-open'));
        };

        var handleCloseClick = function() {
            setOpenState(false);
        };

        var handleAddClick = function() {
            var now = Date.now();
            if (now - state.lastAdd < 450) {return;}
            state.lastAdd = now;
            var search = state.root.querySelector(SELECTORS.search);
            if (search) {search.value = '';}
            var clear = state.root.querySelector(SELECTORS.clearsearch); if (clear) {clear.hidden = true;}
            setOpenState(true);
            var note = createDraftNote();
            prependNote(note);

            var noteEl = getNoteElementByKey(note.clientid);
            var textarea = noteEl ? noteEl.querySelector(SELECTORS.textarea) : null;
            if (textarea) {
                focusEditor(textarea);
            }
        };

        // Alt+Q / Alt+Shift+Q follows QuickNote 0.13 (Matheus Mathias).
        // Additional Side Notes guards: IME, repeat, existing handlers and personal opt-out.
        document.addEventListener('keydown', function(event) {
            if (!state.shortcutenabled || event.defaultPrevented || event.repeat || event.isComposing
                    || !event.altKey || event.ctrlKey || event.metaKey || event.key.toLowerCase() !== 'q') {return;}
            var target = event.target;
            if (target.closest('input, textarea, select, [contenteditable]:not([contenteditable="false"]), [role="textbox"]')) {return;}
            event.preventDefault(); handleAddClick();
        });
        state.root.addEventListener('click', function(event) {
            if (event.target.closest('[data-action="retry-load"]')) {
                loadNotes().catch(Notification.exception);
            }
        });
        var preference = state.root.querySelector('[data-action="shortcut-enabled"]');
        if (preference) {preference.addEventListener('change', function() {
            var value = preference.checked; preference.disabled = true;
            Promise.resolve(Ajax.call([{methodname: 'local_sidenotes_set_shortcut', args: {enabled: value}}])[0])
                .then(function(enabled) {
                    state.shortcutenabled = enabled;
                    var add = state.root.querySelector(SELECTORS.add);
                    if (enabled) {add.setAttribute('aria-keyshortcuts', 'Alt+Q');}
                    else {add.removeAttribute('aria-keyshortcuts');}
                    add.title = add.getAttribute('aria-label') + (enabled ? ' · Alt+Q' : '');
                }).catch(function(error) {preference.checked = !value; Notification.exception(error);})
                .finally(function() {preference.disabled = false;});
        });}

        var handleCopyClick = function(e, copyBtn) {
            e.preventDefault();
            var icon = copyBtn.querySelector('i');
            var noteEl = copyBtn.closest(SELECTORS.note);
            var textarea = noteEl ? noteEl.querySelector(SELECTORS.textarea) : null;
            if (!textarea) {
                return;
            }

            var textToCopy = textarea.value;
            if (!textToCopy) {
                return;
            }

            navigator.clipboard.writeText(textToCopy).then(function() {
                if (icon) {
                    icon.classList.remove('fa-regular', 'fa-copy');
                    icon.classList.add('fa-solid', 'fa-check');
                }
                copyBtn.style.color = '#28a745';

                setTimeout(function() {
                    if (icon) {
                        icon.classList.remove('fa-solid', 'fa-check');
                        icon.classList.add('fa-regular', 'fa-copy');
                    }
                    copyBtn.style.color = '#6c757d';
                }, 2000);

                return true;
            }).catch(function() {
                // Ignore.
            });
        };

        var handleDeleteClick = function(deleteBtn) {
            var noteEl = deleteBtn.closest(SELECTORS.note);
            var note = noteEl ? getNoteByKey(noteEl.getAttribute('data-note-key')) : null;

            if (!note) {
                return;
            }

            if (!note.id) {
                if (state.timers[note.clientid]) {
                    window.clearTimeout(state.timers[note.clientid]);
                    delete state.timers[note.clientid];
                }

                state.notes = state.notes.filter(function(item) {
                    return item.clientid !== note.clientid;
                });

                if (noteEl) {
                    noteEl.remove();
                }

                if (!state.notes.length) {
                    renderEmptyState();
                } else {
                    applyFilter();
                }
                updateSearchVisibility();

                var rootAddBtn = state.root.querySelector(SELECTORS.add);
                if (rootAddBtn) {
                    rootAddBtn.focus();
                }
                return;
            }

            Str.get_strings([
                {key: 'confirm', component: 'core'},
                {key: 'delete', component: 'core'},
                {key: 'cancel', component: 'core'}
            ]).then(function(strings) {
                Notification.confirm(
                    strings[0],
                    state.strings.deleteconfirm,
                    strings[1],
                    strings[2],
                    function() {
                        deleteNote(note, noteEl);
                    }
                );
                return true;
            }).catch(Notification.exception);
        };

        var handleQuoteClick = function(e, quoteLink) {
            var targetUrl = quoteLink.getAttribute('href');
            var currentUrl = window.location.href.split('#')[0];

            if (targetUrl && !/^(https?:\/\/|#)/i.test(targetUrl)) {
                e.preventDefault();
                return;
            }

            if (targetUrl && (PageIdentity.samePage(targetUrl, currentUrl))) {
                e.preventDefault();

                var hashIndex = targetUrl.indexOf('#');
                if (hashIndex === -1) {
                    return;
                }

                setOpenState(false);

                var noteEl = quoteLink.closest(SELECTORS.note);
                var quoteElement = noteEl ? noteEl.querySelector(SELECTORS.quote) : null;
                var originalText = quoteElement ? quoteElement.textContent : '';
                if (quoteElement) {
                    quoteElement.textContent = '';
                }

                window.setTimeout(function() {
                    window.location.hash = targetUrl.substring(hashIndex + 1);

                    window.setTimeout(function() {
                        if (quoteElement) {
                            quoteElement.textContent = originalText;
                        }
                    }, 100);
                }, 10);
            }
        };

        state.root.addEventListener('click', function(e) {
            var archiveButton = e.target.closest('[data-action="archive-note"]');
            if (archiveButton) {
                var archiveEl = archiveButton.closest(SELECTORS.note);
                archiveNote(getNoteByKey(archiveEl.getAttribute('data-note-key')), archiveEl);
                return;
            }
            var removeTag = e.target.closest('[data-action="remove-tag"]');
            if (removeTag && !removeTag.disabled) {
                var tagEl = removeTag.closest(SELECTORS.note);
                var tagNote = getNoteByKey(tagEl.getAttribute('data-note-key'));
                saveTags(tagNote, tagNote.tags.map(function(tag) {return tag.name;})
                    .filter(function(name) {return name !== removeTag.dataset.tagname;}), tagEl);
                return;
            }
            var toggleBtn = e.target.closest(SELECTORS.toggle);
            if (toggleBtn) {
                handleToggleClick();
                return;
            }

            var closeBtn = e.target.closest(SELECTORS.close);
            if (closeBtn) {
                handleCloseClick();
                return;
            }

            var addBtn = e.target.closest(SELECTORS.add);
            if (addBtn) {
                handleAddClick();
                return;
            }

            var clearSearchBtn = e.target.closest(SELECTORS.clearsearch);
            if (clearSearchBtn) {
                var searchInput = state.root.querySelector(SELECTORS.search);
                if (searchInput) {
                    searchInput.value = '';
                    handleSearchInput();
                    searchInput.focus();
                }
                return;
            }

            var copyBtn = e.target.closest('[data-action="copy-note"]');
            if (copyBtn) {
                handleCopyClick(e, copyBtn);
                return;
            }

            var deleteScreenshotBtn = e.target.closest(SELECTORS.deletescreenshot);
            if (deleteScreenshotBtn) {
                var screenshotNoteEl = deleteScreenshotBtn.closest(SELECTORS.note);
                var screenshotNote = screenshotNoteEl ?
                    getNoteByKey(screenshotNoteEl.getAttribute('data-note-key')) : null;
                if (screenshotNote && screenshotNote.id) {
                    deleteScreenshot(
                        screenshotNote,
                        Number(deleteScreenshotBtn.getAttribute('data-fileid')),
                        screenshotNoteEl
                    );
                }
                return;
            }

            var deleteBtn = e.target.closest(SELECTORS.deletebutton);
            if (deleteBtn) {
                handleDeleteClick(deleteBtn);
                return;
            }

            var quoteLink = e.target.closest(SELECTORS.quotelink);
            var quoteToggle = e.target.closest('[data-action="toggle-quote"]');
            if (quoteToggle) {
                var expanded = quoteToggle.getAttribute('aria-expanded') !== 'true';
                quoteToggle.setAttribute('aria-expanded', String(expanded));
                quoteToggle.closest(SELECTORS.quotewrapper).classList.toggle('local-sidenotes-center__quote--expanded', expanded);
                quoteToggle.textContent = expanded ? quoteToggle.dataset.less : quoteToggle.dataset.more;
                return;
            }
            if (quoteLink) {
                handleQuoteClick(e, quoteLink);
                return;
            }
        });

        state.root.addEventListener('input', function(e) {
            var textarea = e.target.closest(SELECTORS.textarea);
            if (textarea) {
                var note = getNoteByKey(textarea.getAttribute('data-note-key'));
                if (!note) {
                    return;
                }

                note.content = textarea.value;
                note.timemodified = Math.floor(Date.now() / 1000);
                autogrowTextarea(textarea);

                var noteEl = textarea.closest(SELECTORS.note);
                var cBtn = noteEl ? noteEl.querySelector('[data-action="copy-note"]') : null;

                if (cBtn) {
                    if (note.content.trim().length > 0) {
                        cBtn.style.display = 'inline-flex';
                    } else {
                        cBtn.style.display = 'none';
                    }
                }

                scheduleSave(note);
                applyFilter();
                return;
            }

            var search = e.target.closest(SELECTORS.search);
            if (search) {
                handleSearchInput();
            }
        });

        state.root.addEventListener('submit', function(e) {
            if (!e.target.matches('[data-region="tag-form"]')) {return;}
            e.preventDefault();
            var noteEl = e.target.closest(SELECTORS.note), input = noteEl.querySelector(SELECTORS.tagsinput);
            var note = getNoteByKey(noteEl.getAttribute('data-note-key'));
            var names = parseTags(input.value);
            if (names.length) {saveTags(note, note.tags.map(function(tag) {return tag.name;}).concat(names), noteEl);}
        });

        state.root.addEventListener('paste', function(e) {
            var textarea = e.target.closest(SELECTORS.textarea);
            if (!textarea || !e.clipboardData || !e.clipboardData.items) {
                return;
            }

            var images = [];
            Array.prototype.forEach.call(e.clipboardData.items, function(item) {
                if (item.kind === 'file' && /^image\/(png|jpeg|webp|gif)$/i.test(item.type)) {
                    var file = item.getAsFile();
                    if (file) {
                        images.push(file);
                    }
                }
            });
            if (!images.length) {
                return;
            }

            e.preventDefault();
            var note = getNoteByKey(textarea.getAttribute('data-note-key'));
            if (!note) {
                return;
            }
            note.mediarequest = images.reduce(function(chain, file) {
                return chain.then(function() {
                    return uploadScreenshot(note, file);
                });
            }, Promise.resolve(note.mediarequest));
        });

        var handleSearchInput = function() {
            var term = getSearchTerm();
            var clearBtn = state.root.querySelector(SELECTORS.clearsearch);

            if (clearBtn) {
                if (term) {
                    clearBtn.removeAttribute('hidden');
                } else {
                    clearBtn.setAttribute('hidden', 'hidden');
                }
            }

            if (!state.notes.length) {
                renderEmptyState();
                return;
            }

            applyFilter();

            if (!term) {
                var emptyState = getList().querySelector(SELECTORS.emptystate);
                if (emptyState) {
                    emptyState.remove();
                }

                var noteEls = getList().querySelectorAll(SELECTORS.note);
                noteEls.forEach(function(n) {
                    n.style.display = '';
                });
            }
        };

        // Listen for highlight messages triggered inside iframes.
        window.addEventListener('message', function(event) {
            if (event.origin !== window.location.origin) {
                return;
            }
            if (event.data && event.data.app === 'sidenotes' && event.data.action === 'iframe_highlight') {
                var text = event.data.text;
                if (text && text.length > MIN_SELECTION_LENGTH) {
                    createHighlightNote(text);
                }
            }
        });
    };

    return {
        init: function(config) {
            var rootEl = getRoot();

            if (!rootEl) {
                return;
            }

            ImageUpload.configure(!!config.reduceimages, true);
            state = {
                root: rootEl,
                courseid: Number(config.courseid || rootEl.getAttribute('data-courseid')),
                pageurl: config.pageurl || rootEl.getAttribute('data-pageurl') || window.location.href.split('#')[0],
                pagetitle: config.pagetitle || rootEl.getAttribute('data-pagetitle') || document.title,
                tagsenabled: rootEl.getAttribute('data-tagsenabled') === '1',
                notes: [],
                activeTab: 'page',
                focusRevision: 0,
                focusReady: Promise.resolve(),
                tabScroll: {page: 0, global: 0},
                loaded: false,
                removedIds: new Set(),
                loading: null,
                countRevision: 0,
                countTimer: null,
                togglelabel: rootEl.querySelector(SELECTORS.toggle).getAttribute('aria-label') || '',
                pagecountlabel: rootEl.getAttribute('data-pagecountlabel') || '__COUNT__',
                lastAdd: 0,
                shortcutenabled: rootEl.getAttribute('data-shortcutenabled') !== '0',
                timers: {},
                strings: {
                    placeholder: rootEl.getAttribute('data-placeholder'),
                    emptytext: rootEl.getAttribute('data-emptytext'),
                    savingtext: rootEl.getAttribute('data-savingtext'),
                    savedtext: rootEl.getAttribute('data-savedtext'),
                    errortext: rootEl.getAttribute('data-errortext'),
                    retrytext: rootEl.getAttribute('data-retrytext'),
                    updatedlabel: rootEl.getAttribute('data-updatedlabel'),
                    removetaglabel: rootEl.getAttribute('data-removetaglabel'),
                    highlightlabel: rootEl.getAttribute('data-highlightlabel'),
                    deleteconfirm: rootEl.getAttribute('data-deleteconfirm'),
                    noresultstext: rootEl.getAttribute('data-noresultstext'),
                    globalbadge: rootEl.getAttribute('data-globalbadge'),
                    globalnotes: rootEl.getAttribute('data-globalnotes'),
                    globalcount: rootEl.getAttribute('data-globalcount'),
                    pageempty: rootEl.getAttribute('data-pageempty'),
                    globalempty: rootEl.getAttribute('data-globalempty'),
                    uploadingtext: rootEl.getAttribute('data-uploadingtext'),
                    deleteimagelabel: rootEl.getAttribute('data-deleteimagelabel'),
                    loadingtext: rootEl.getAttribute('data-loadingtext'), loaderror: rootEl.getAttribute('data-loaderror')
                }
            };

            state.highlightbutton = createHighlightButton();
            state.highlightselectiontext = '';

            state.panel = Panel.create(rootEl.querySelector(SELECTORS.panel), function() {setOpenState(false, false);});
            rootEl.querySelectorAll('[data-action="note-tab"]').forEach(function(button) {
                button.addEventListener('click', function() {selectTab(button.dataset.tab, false);});
                button.addEventListener('keydown', function(event) {
                    var rtl = getComputedStyle(button).direction === 'rtl';
                    var direction = event.key === 'ArrowRight' ? (rtl ? -1 : 1) : event.key === 'ArrowLeft' ? (rtl ? 1 : -1) : 0;
                    if (!direction && event.key !== 'Home' && event.key !== 'End') {return;}
                    event.preventDefault();
                    selectTab(event.key === 'Home' ? 'page' : event.key === 'End' ? 'global' :
                        (button.dataset.tab === 'page' ? 'global' : 'page'), true);
                });
            });
            Gallery.init(rootEl);
            bindEvents();
            refreshPageCount();
            if (!state.shortcutenabled) {
                var add = rootEl.querySelector(SELECTORS.add); add.removeAttribute('aria-keyshortcuts');
                add.title = add.getAttribute('aria-label');
            }
            if (consumeOpenDrawerLink()) {
                setOpenState(true);
            }
        },

        initIframe: function(config) {
            state = {
                highlightselectiontext: '',
                timers: {},
                strings: {
                    highlightlabel: config.highlightlabel || '+'
                }
            };

            state.highlightbutton = createHighlightButton();

            // Central handler for mouseup events across contexts.
            var handleMouseUp = function(e, win) {
                if (e.target.closest('.' + HIGHLIGHT_BUTTON_CLASS)) {
                    return;
                }

                window.setTimeout(function() {
                    var result = getValidSelection(win);

                    if (result && result.rect && result.rect.width) {
                        showHighlightButton(result.rect, result.text);
                    } else {
                        hideHighlightButton(false);
                    }
                }, 10);
            };

            // Listen on the current iframe context (e.g., embed.php).
            document.addEventListener('mouseup', function(e) {
                handleMouseUp(e, window);
            }, true);

            // Attempt to locate an inner iframe (e.g., H5P) and attach the listener.
            var attachToInnerIframe = function(attempts) {
                if (attempts <= 0) {
                    return;
                }

                var h5pIframe = document.querySelector('.h5p-iframe');
                if (h5pIframe) {
                    var bindInner = function() {
                        try {
                            var innerWin = h5pIframe.contentWindow;
                            var innerDoc = h5pIframe.contentDocument;

                            if (innerDoc) {
                                innerDoc.addEventListener('mouseup', function(e) {
                                    handleMouseUp(e, innerWin);
                                }, true);
                            }
                        } catch (err) {
                            // Cross-origin boundaries may prevent attachment.
                        }
                    };

                    if (h5pIframe.contentDocument && h5pIframe.contentDocument.readyState === 'complete') {
                        bindInner();
                    } else {
                        h5pIframe.addEventListener('load', bindInner);
                    }
                } else {
                    setTimeout(function() {
                        attachToInnerIframe(attempts - 1);
                    }, 500);
                }
            };

            // Retry for up to 5 seconds (10 attempts * 500ms).
            attachToInnerIframe(10);

            state.highlightbutton.addEventListener('mousedown', function(e) {
                e.preventDefault();
            });
            state.highlightbutton.addEventListener('click', function() {
                var text = state.highlightselectiontext;
                hideHighlightButton(true);

                if (text) {
                    window.parent.postMessage({
                        app: 'sidenotes',
                        action: 'iframe_highlight',
                        text: text
                    }, window.location.origin);
                }
            });
        }
    };
});

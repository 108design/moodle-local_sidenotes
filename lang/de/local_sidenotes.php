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
 * German language strings for the personal Side Notes fork.
 *
 * @package     local_sidenotes
 * @copyright   2026 Andreas Giesen
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Contextual administration help.
// Administrator source-link relocation.

$string['access:denied'] = 'Side Notes ist für Sie in diesem Bereich nicht verfügbar.';
$string['adminhelp'] = 'Hilfe zur Verwaltung';
$string['adminhelp_lists'] = 'Übersichten und Notizen pro Seite';
$string['adminhelp_lists_article'] = '<p><strong>„Notizen pro Seite“</strong> legt fest, wie viele Einträge auf einer Seite der Notizübersicht erscheinen. Wählen Sie 12, 24 oder 48, oder <strong>„Alle“</strong> für die vollständige Liste.</p><p>Die Einstellung „Notizen pro Seite“ begrenzt nur die Anzeige, nicht die Gesamtzahl der gespeicherten Notizen. Dadurch werden keine Notizen gelöscht oder archiviert. Bei vielen Notizen kann <strong>„Alle“</strong> eine lange Seite erzeugen.</p>';
$string['adminhelp_notes'] = 'Side Notes verwenden';
$string['adminhelp_notes_article'] = '<p>Öffnen Sie die Notizleiste über den Stift am rechten Rand. Das Plus legt eine Notiz zur aktuellen Seite an, der Ordner öffnet die Notizübersicht. Globale Notizen stehen im Tab „Kursweit“ oder „Websiteweit“.</p><p>Das Tag-Feld schlägt Ihre vorhandenen privaten Tags vor. Einen neuen Tag geben Sie ein und fügen ihn mit dem Plus hinzu. Änderungen in der Seitenleiste werden automatisch gespeichert.</p><p>Mit dem Häkchen neben „Notiz löschen“ archivieren Sie eine erledigte Notiz. Die Seitenleiste speichert offenen Text vorher; Tags und Screenshots bleiben erhalten. Im „Archiv“ der Notizübersicht können Sie die Notiz wiederherstellen. Schlägt das Speichern fehl, bleibt Ihr Entwurf erhalten.</p><p>In der Notizübersicht finden Sie Notizen über Kurs-, Tag- und Textfilter. Ausgewählte Tags müssen alle zutreffen. Mit dem Stift bearbeiten Sie Text, mit „Änderungen speichern“ sichern Sie ihn. Das Erledigt-Häkchen ist von der Auswahl für Sammelaktionen getrennt.</p><p>Notizen ohne Seitenbindung bleiben in der Übersicht. „Globale Anzeige“ zeigt eine Notiz auf Ihren erlaubten Seiten; andere Personen können sie nicht sehen. Das Archiv bewahrt erledigte Notizen auf. Endgültiges Löschen und Leeren des Archivs verlangen eine Bestätigung. Ausgewählte Notizen können Sie als Markdown oder PDF exportieren.</p><p>Behaltene Kursnotizen zeigen den ursprünglichen Kursnamen. Sie sind schreibgeschützt und können exportiert oder gelöscht werden. Das Behalten einer Notiz erteilt keine Kursrechte.</p><p>„Diese Seite“ und „Kursweit“ bzw. „Websiteweit“ filtern Ihre eigenen Notizen. Die Suche bleibt beim Tabwechsel erhalten; die Zahlen zeigen Treffer je Bereich. Neue Notizen, Textauswahl und Alt+Q öffnen „Diese Seite“. Der Zähler an der Randlasche zählt weiterhin nur gespeicherte Seitennotizen. Beim Wechsel zur Hilfe oder zu einem Moodle-Drawer bleiben offene Entwürfe erhalten. Hilfe bleibt ein eigenes Panel.</p><p>In den „Notizeinstellungen“ der Übersicht können Sie „Neue Bilder vor dem Hochladen verkleinern“ auswählen. Die Einstellung ist zunächst ausgeschaltet und gilt für Ihre neuen Bilder im Seitenpanel und in der Übersicht.</p>';
$string['adminhelp_overview'] = 'Notizen bereitstellen';
$string['adminhelp_overview_article'] = '<p><strong>„Kursnotizen aktivieren“</strong> stellt persönliche Notizen in zugänglichen Kursen bereit. Kursverantwortliche können die Notizleiste für ihren Kurs oder einzelne Aktivitäten ausschalten. Vorhandene Notizen bleiben beim Ausschalten erhalten.</p><p><strong>„In Kursen standardmäßig aktiv“</strong> gilt für Kurse ohne eigene Side Notes-Einstellung, auch für bestehende Kurse. Hat ein Kurs eine ausdrückliche Einstellung, bleibt diese maßgeblich.</p><p><strong>„Seitenweite Nutzung zusätzlich aktivieren“</strong> erlaubt Notizen außerhalb von Kursen für Administrator/innen und Personen, die bereits das Systemrecht zur Verwendung von Side Notes haben. Der Schalter vergibt dieses Recht nicht und eröffnet keinen Zugriff auf fremde Notizen.</p>';
$string['adminhelp_sourcemove'] = 'Quellverweise nach einem Website-Umzug';
$string['adminhelp_sourcemove_article'] = '<p>Öffnen Sie nach einem Umzug von Moodle auf eine andere Domain oder in einen anderen Unterordner <strong>„Quellverweise nach einem Website-Umzug anpassen“</strong>. Geben Sie die <strong>„Bisherige Moodle-Basis-URL“</strong> einschließlich des alten Unterordners an. Die <strong>„Aktuelle Moodle-Basis-URL“</strong> stammt aus dieser Installation und kann hier nicht geändert werden.</p><p><strong>„Vorschau erstellen“</strong> prüft vorhandene Notizen in Portionen von höchstens 200. Sie sehen die Anzahl der Quellverweise, Zitatverweise und Seitenzuordnungen, ohne private Notizinhalte einzusehen oder Notizen zu verändern. Verweise auf andere Websites oder außerhalb des bisherigen Installationspfads bleiben erhalten.</p><p><strong>„Zuordnung aus der Vorschau übernehmen“</strong> bestätigt beide Adressen und startet die Anpassung. Zitatfragmente bleiben erhalten. Notiztext, Eigentümer, vollständige Titel, Archivstatus, Tags, Anhänge und Zeitstempel bleiben unverändert. Bestätigte alte Verweise bleiben während der Verarbeitung lesbar.</p><p>Lassen Sie die Seite für den automatischen Fortschritt sichtbar. <strong>„Pausieren“</strong> und <strong>„Fortsetzen“</strong> verwenden den gespeicherten Stand. Wenn Sie die Seite schließen, enden weitere Anfragen; kehren Sie zum Fortsetzen zurück. <strong>„Beenden“</strong> schließt den Vorgang ab, ohne abgeschlossene Schritte rückgängig zu machen. Nach der Vorschau neu angelegte Notizen bleiben ausgenommen; erstellen Sie bei Bedarf eine weitere Vorschau. Neue Notizen müssen weiterhin die aktuelle Moodle-Adresse verwenden.</p>';
$string['adminhelpmore'] = 'Mehr dazu im Hilfepanel';
$string['adminhelptopics'] = 'Hilfethemen';
$string['allcourses'] = 'Alle Kurse';
$string['allpages'] = 'Alle Seiten';
$string['alltags'] = 'Alle Tags';
$string['archive:active'] = 'Notizen';
$string['archive:archived'] = 'Notiz archiviert.';
$string['archive:changed'] = 'Das Archiv wurde inzwischen geändert. Bitte prüfen Sie die aktuelle Ansicht und bestätigen Sie das Löschen erneut.';
$string['archive:clear'] = 'Archiv leeren';
$string['archive:clearconfirm'] = 'Alle {$a} archivierten Notizen einschließlich ihrer Bilder endgültig löschen? Das kann nicht rückgängig gemacht werden. Kurs-, Tag- und Suchfilter werden dabei nicht berücksichtigt.';
$string['archive:cleared'] = 'Archiv geleert.';
$string['archive:complete'] = 'Als erledigt archivieren';
$string['archive:delete'] = 'Endgültig löschen';
$string['archive:deleteconfirm'] = 'Diese Notiz einschließlich ihrer Bilder endgültig löschen? Das kann nicht rückgängig gemacht werden.';
$string['archive:draftblocked'] = 'Diese Notiz wurde archiviert. Ihr lokaler Textentwurf bleibt erhalten; bitte kopieren Sie ihn vor dem Schließen.';
$string['archive:empty'] = 'Ihr Archiv ist leer.';
$string['archive:hint'] = 'Erledigte Notizen bleiben hier erhalten. Entfernen Sie das Häkchen im Header, um eine Notiz wiederherzustellen.';
$string['archive:restore'] = 'Aus dem Archiv wiederherstellen';
$string['archive:restored'] = 'Notiz wiederhergestellt.';
$string['archive:title'] = 'Archiv';
$string['archive:views'] = 'Notizenansicht';
$string['bulk:action'] = 'Aktion wählen';
$string['bulk:addtags'] = 'Tag hinzufügen';
$string['bulk:apply'] = 'Anwenden';
$string['bulk:changed'] = 'Die Auswahl hat sich verändert. Diese Sammelaktion hat nichts geändert; bitte neu laden und erneut auswählen.';
$string['bulk:clear'] = 'Auswahl aufheben';
$string['bulk:confirm'] = 'Diese Aktion auf {$a} ausgewählte Notizen anwenden? Ungespeicherter Text in ausgewählten Editoren wird vorher gespeichert.';
$string['bulk:count'] = '{$a} ausgewählt';
$string['bulk:deleteconfirm'] = '{$a} ausgewählte archivierte Notizen einschließlich ihrer Bilder endgültig löschen? Dies kann nicht rückgängig gemacht werden.';
$string['bulk:done'] = '{$a} Notizen aktualisiert.';
$string['bulk:exportsaved'] = 'Bitte Änderungen in ausgewählten Editoren vor dem Export speichern. Exportiert werden gespeicherte Notizen.';
$string['bulk:filtered'] = 'Alle gefilterten Ergebnisse auswählen ({$a})';
$string['bulk:globaloff'] = 'Nicht mehr global anzeigen';
$string['bulk:globalon'] = 'Global in meinem Bereich anzeigen';
$string['bulk:hint'] = 'Shift-Klick wählt einen Bereich. Filteränderungen heben die Auswahl auf; Blättern behält sie.';
$string['bulk:limit'] = 'Bitte höchstens 500 Notizen auswählen. Für größere Sammlungen die Filter eingrenzen.';
$string['bulk:removetags'] = 'Tag entfernen';
$string['bulk:select'] = 'Notizen auswählen';
$string['bulk:selectnote'] = 'Notiz auswählen: {$a}';
$string['bulk:tag'] = 'Tagname';
$string['bulk:taglimit'] = 'Eine ausgewählte Notiz würde mehr als 20 Tags erhalten. Keine Tags wurden geändert.';
$string['bulk:visible'] = 'Sichtbare auswählen';
$string['center:add'] = 'Neue Notiz';
$string['center:addhint'] = 'Neue Notizen bleiben in der Übersicht, bis Sie sie bewusst global schalten.';
$string['center:discard'] = 'Die ungespeicherten Textänderungen verwerfen?';
$string['center:editorhint'] = 'Markdown-Kürzel möglich · Strg+Enter speichert · Screenshots mit Strg+V';
$string['center:immediatehint'] = 'Tags, globale Sichtbarkeit und Bilder werden sofort gespeichert; „Abbrechen“ betrifft nur den Text.';
$string['center:pendingtext'] = 'Änderung gespeichert · Textentwurf noch ungespeichert';
$string['course:enabled'] = 'Kursnotizen erlauben';
$string['course:excluded'] = 'In diesen Aktivitäten deaktivieren';
$string['course:help'] = 'Betrifft nur den Kursbetrieb. Berechtigte Nutzer/innen der zusätzlichen seitenweiten Funktion behalten Zugriff. Vorhandene private Notizen werden nicht gelöscht.';
$string['course:inherit'] = 'Website-Standard verwenden';
$string['course:settings'] = 'Side Notes im Kurs';
$string['editor:bold'] = 'Fett';
$string['editor:bullet'] = 'Aufzählung';
$string['editor:heading'] = 'Überschrift';
$string['editor:hint'] = 'Markdown-Kürzel funktionieren auch hier. Strg+V fügt Screenshots ein.';
$string['editor:italic'] = 'Kursiv';
$string['editor:ordered'] = 'Nummerierte Liste';
$string['editor:paragraph'] = 'Normaler Text';
$string['editor:source'] = 'Markdown-Rohtext';
$string['editor:task'] = 'Checkliste';
$string['editor:unsupported'] = 'Dieser Inhalt bleibt zur Sicherheit im Markdown-Rohtextmodus, damit keine unbekannten Auszeichnungen verloren gehen.';
$string['editor:visual'] = 'Visuell bearbeiten';
$string['error:busy'] = 'Die Notiz wird gerade gespeichert. Bitte versuchen Sie es erneut.';
$string['error:conflict'] = 'Der Text wurde inzwischen anderweitig geändert. Ihre Eingabe bleibt erhalten. Bitte kopieren Sie sie vor dem Neuladen und gleiche die Änderungen ab.';
$string['exportmd'] = 'Als Markdown exportieren';
$string['exportpdf'] = 'Als PDF exportieren';
$string['filterbycourse'] = 'Nach Kurs filtern';
$string['filterbytag'] = 'Nach Tag filtern';
$string['image:close'] = 'Bildansicht schließen';
$string['image:error'] = 'Das Bild konnte nicht geladen werden.';
$string['image:gallery'] = 'Screenshots der Notiz';
$string['image:next'] = 'Nächstes Bild';
$string['image:previous'] = 'Vorheriges Bild';
$string['image:thumbnail'] = 'Bild {$a} anzeigen';
$string['image:zoom'] = 'Bild vergrößern';
$string['import:complete'] = '{$a} Notizen nach Side Notes importiert.';
$string['import:confirm'] = 'Meine Notizen jetzt importieren';
$string['import:explanation'] = 'Kopieren Sie Ihre eigenen QuickNote-Notizen nach Side Notes. Text, Zitate, Seiten-/Kursbezug und Zeitstempel bleiben erhalten; die Originalnotizen bleiben unverändert. Ursprünglicher Klartext bleibt Klartext. Markdown, Tags und Screenshots des erweiterten Forks werden ebenfalls übernommen. Bereits importierte Notizen werden übersprungen, auch wenn Sie die Kopie gelöscht haben. Spätere Änderungen am Original überschreiben Side Notes nicht. Rechte und Plugin-Einstellungen werden nicht importiert. Notizen aus nicht verfügbaren Kursen bleiben schreibgeschützt.';
$string['import:offer'] = '{$a} Ihrer QuickNote-Notizen können nach Side Notes übernommen werden.';
$string['import:pending'] = 'Neue importierbare Notizen: {$a}';
$string['import:title'] = 'Aus QuickNote importieren';
$string['lists'] = 'Übersichten und Notizen pro Seite';
$string['lists_help'] = 'Diese Einstellung bestimmt die Anzahl auf einer Seite der Notizübersicht. Sie begrenzt nicht die gespeicherten Notizen.';
$string['markdown:preview'] = 'Formatierte Vorschau';
$string['note:add'] = 'Neue Notiz';
$string['note:delete'] = 'Notiz löschen';
$string['note:delete_confirm'] = 'Diese Notiz löschen?';
$string['note:edit'] = 'Text bearbeiten';
$string['note:empty'] = 'Noch keine Notizen vorhanden.';
$string['note:error'] = 'Die Notiz konnte nicht gespeichert werden';
$string['note:globalbadge'] = 'Global';
$string['note:globalcourses'] = 'In allen meinen Kursen anzeigen';
$string['note:isglobal'] = 'Auf jeder Seite anzeigen';
$string['note:location'] = 'Seite';
$string['note:placeholder'] = 'Private Notiz schreiben …';
$string['note:readonly'] = 'Dieser Ursprungsbereich ist momentan nicht für die Bearbeitung freigegeben.';
$string['note:saved'] = 'Automatisch gespeichert';
$string['note:saving'] = 'Wird gespeichert …';
$string['note:unbound'] = 'Ohne Seitenbindung';
$string['note:updated'] = 'Aktualisiert';
$string['note:viewintext'] = 'Auf der Seite anzeigen';
$string['notescenter'] = 'Notizübersicht';
$string['noteshelptitle'] = 'Hilfe zu Side Notes';
$string['overview'] = 'Notizen bereitstellen';
$string['overview_help'] = 'Kursnotizen und seitenweite Nutzung sind getrennte Angebote. Eigene Kurseinstellungen haben Vorrang vor der Kursvorgabe; beim Ausschalten bleiben Notizen erhalten.';
$string['overviewshortcut'] = 'Notizübersicht öffnen';
$string['perpage'] = 'Notizen pro Seite';
$string['perpage_desc'] = 'Maximale Zahl der Notizen pro Seite in der Notizübersicht.';
$string['pluginname'] = 'Side Notes';
$string['privacy:metadata:files'] = 'Screenshots, die in private Side Notes-Notizen eingefügt wurden.';
$string['privacy:metadata:imports'] = 'Private QuickNote-Importzuordnungen: besitzende Person, Kurs, ursprüngliche Notiz-ID und Erstellungszeit, Zielnotiz-ID und Importzeit. Nach dem Löschen einzelner Notizen zum Schutz vor erneutem Import aufbewahrt.';
$string['privacy:metadata:local_sidenotes_notes'] = 'Private, von Nutzer/innen erstellte Schnellnotizen.';
$string['privacy:metadata:local_sidenotes_notes:archived'] = 'Ob die Notiz als erledigt archiviert wurde.';
$string['privacy:metadata:local_sidenotes_notes:content'] = 'Textinhalt der Notiz.';
$string['privacy:metadata:local_sidenotes_notes:contentformat'] = 'Moodle-Textformat des Notizinhalts.';
$string['privacy:metadata:local_sidenotes_notes:courseid'] = 'Kurs, in dem die Notiz erstellt wurde.';
$string['privacy:metadata:local_sidenotes_notes:isglobal'] = 'Ob die Notiz auf jeder Seite erscheint.';
$string['privacy:metadata:local_sidenotes_notes:pagehash'] = 'Nicht umkehrbare Kennung der Ursprungsseite.';
$string['privacy:metadata:local_sidenotes_notes:pagetitle'] = 'Titel der Ursprungsseite.';
$string['privacy:metadata:local_sidenotes_notes:quote'] = 'Markiertes Zitat, auf das sich die Notiz bezieht.';
$string['privacy:metadata:local_sidenotes_notes:quoteurl'] = 'URL des zitierten Abschnitts.';
$string['privacy:metadata:local_sidenotes_notes:timearchived'] = 'Zeit der Archivierung, oder null nach Wiederherstellung.';
$string['privacy:metadata:local_sidenotes_notes:timecreated'] = 'Erstellungszeit der Notiz.';
$string['privacy:metadata:local_sidenotes_notes:timemodified'] = 'Zeit der letzten Änderung.';
$string['privacy:metadata:local_sidenotes_notes:url'] = 'Ursprungsseite der Notiz.';
$string['privacy:metadata:local_sidenotes_notes:userid'] = 'Person, die die Notiz erstellt hat.';
$string['privacy:metadata:shortcut'] = 'Persönliche Einstellung für das Tastenkürzel zum Anlegen einer Notiz.';
$string['privacy:metadata:tagcolours'] = 'Eigene Grundfarben für private Side Notes-Tags, gespeichert als Moodle-Nutzereinstellungen.';
$string['privacy:metadata:tags'] = 'Private Kategorisierungs-Tags von Side Notes-Notizen.';
$string['quote:less'] = 'Weniger';
$string['quote:more'] = 'Mehr';
$string['screenshot:attachment'] = 'Screenshot';
$string['screenshot:delete'] = 'Screenshot löschen';
$string['screenshot:deleteconfirm'] = 'Diesen Screenshot dauerhaft aus der Notiz löschen?';
$string['screenshot:pastehint'] = 'Screenshot hier mit Strg+V einfügen.';
$string['screenshot:uploading'] = 'Screenshot wird hochgeladen …';
$string['search'] = 'Suchen';
$string['search:clear'] = 'Suche leeren';
$string['search:noresultstext'] = 'Keine passenden Notizen gefunden.';
$string['search:placeholder'] = 'Meine Notizen durchsuchen …';
$string['search:removefilter'] = 'Filter entfernen: {$a}';
$string['select:highlightlabel'] = 'Markierung als Notiz speichern';
$string['settings:coursedefault'] = 'In Kursen standardmäßig aktiv';
$string['settings:coursedefault_desc'] = 'Standard für Kurse ohne eigene Side Notes-Einstellung.';
$string['settings:courseenabled'] = 'Kursnotizen aktivieren';
$string['settings:courseenabled_desc'] = 'Private Notizen für Teilnehmer/innen und Trainer/innen in zugänglichen Kursen. Kursverantwortliche können Side Notes im Kurs oder einzelnen Aktivitäten deaktivieren. Notizen bleiben erhalten.';
$string['settings:sitewideenabled'] = 'Seitenweite Nutzung zusätzlich aktivieren';
$string['settings:sitewideenabled_desc'] = 'Notizen auch auf Start-, Verwaltungs- und anderen Moodle-Seiten. Nur für Administrator/innen und explizit mit dem Systemrecht „Side Notes verwenden“ ausgestattete Nutzer/innen. Kein Zugriff auf fremde Notizen.';
$string['shortcut:enabled'] = 'Neue Notiz mit Alt+Q';
$string['sidebar:close'] = 'Notizen schließen';
$string['sidebar:globalcount'] = '{$a->visible} von {$a->total}';
$string['sidebar:globalnotes'] = 'Globale Notizen';
$string['sidebar:loaderror'] = 'Notizen konnten nicht geladen werden. Erneut versuchen';
$string['sidebar:loading'] = 'Notizen werden geladen …';
$string['sidebar:pagecount'] = 'Notizen auf dieser Seite: {$a}';
$string['sidebar:pageempty'] = 'Noch keine Notizen für diese Seite.';
$string['sidebar:title'] = 'Meine Notizen';
$string['sidebar:toggle'] = 'Notizen öffnen';
$string['sidenotes:managecourse'] = 'Side Notes-Verfügbarkeit im Kurs einstellen';
$string['sidenotes:use'] = 'Private Side Notes-Notizen verwenden';
$string['sidenotes:usecourse'] = 'Eigene Side Notes-Notizen in zugänglichen Kursen verwenden';
$string['sourcemove'] = 'Quellverweise nach einem Website-Umzug anpassen';
$string['sourcemove_help'] = 'Prüfen Sie die genaue Zuordnung der bisherigen zur aktuellen Installation in der Vorschau. Die Verarbeitung ist begrenzt und fortsetzbar; beim Beenden bleiben abgeschlossene Schritte erhalten.';
$string['sourcemoveapply'] = 'Zuordnung aus der Vorschau übernehmen';
$string['sourcemovebusy'] = 'Eine Anpassung der Quellverweise läuft bereits. Setzen Sie sie fort oder beenden Sie sie, bevor Sie eine neue Vorschau erstellen.';
$string['sourcemovechanged'] = 'Notizen mit Änderungen';
$string['sourcemovecontinue'] = 'Verarbeitung fortsetzen';
$string['sourcemoveerror'] = 'Die letzte Aktion konnte nicht abgeschlossen werden. Prüfen Sie die aktuelle Moodle-Adresse und setzen Sie die Verarbeitung ab dem gespeicherten Stand fort, oder beenden Sie den Vorgang und erstellen Sie eine neue Vorschau.';
$string['sourcemovehashes'] = 'Seitenzuordnungen';
$string['sourcemoveintro'] = 'Nach einem Umzug von Moodle auf eine andere Domain oder in einen anderen Unterordner können Sie die gespeicherten Quell- und Zitatverweise in Side Notes prüfen und anpassen. Das Ziel ist diese Moodle-Installation.';
$string['sourcemoveinvalidbase'] = 'Geben Sie eine absolute Moodle-Basis-URL mit http:// oder https:// an, ohne Zugangsdaten, Abfrageparameter oder Fragment.';
$string['sourcemoveold'] = 'Bisherige Moodle-Basis-URL';
$string['sourcemoveold_help'] = 'Geben Sie die bisherige Moodle-Adresse einschließlich eines Installationsunterordners an, ohne Abfrageparameter oder Fragment. Nur Verweise innerhalb genau dieser Installation werden zugeordnet.';
$string['sourcemovepause'] = 'Pausieren';
$string['sourcemovephase_apply'] = 'Anpassung';
$string['sourcemovephase_preview'] = 'Vorschau';
$string['sourcemovepreview'] = 'Vorschau erstellen';
$string['sourcemoveprogress'] = '{$a->scanned} von {$a->total} Notizen geprüft';
$string['sourcemovequotes'] = 'Zitatverweise';
$string['sourcemoveready'] = 'Die Vorschau hat keine Notizen verändert. Mit „Zuordnung aus der Vorschau übernehmen“ bestätigen Sie die oben angezeigte bisherige und aktuelle Basis-URL. Nach der Vorschau neu angelegte Notizen bleiben ausgenommen; die Zahlen können sich ändern, wenn Nutzer/innen zwischenzeitlich Notizen bearbeiten oder löschen.';
$string['sourcemoveresume'] = 'Fortsetzen';
$string['sourcemoverunning'] = 'Die Verarbeitung läuft automatisch weiter, solange diese Seite sichtbar ist. Sie können pausieren, die Seite schließen und später zurückkehren oder ohne JavaScript „Verarbeitung fortsetzen“ verwenden.';
$string['sourcemoveskipped'] = 'Übersprungene ungültige Datensätze';
$string['sourcemovesources'] = 'Quellverweise';
$string['sourcemovestatus_apply'] = 'Quellverweise werden angepasst';
$string['sourcemovestatus_done'] = 'Anpassung abgeschlossen';
$string['sourcemovestatus_failed'] = 'Verarbeitung unterbrochen';
$string['sourcemovestatus_paused'] = 'Pausiert';
$string['sourcemovestatus_preview'] = 'Vorschau wird erstellt';
$string['sourcemovestatus_ready'] = 'Vorschau ist bereit';
$string['sourcemovestatus_stopped'] = 'Beendet';
$string['sourcemovestop'] = 'Beenden';
$string['sourcemovestophelp'] = '„Pausieren“ und „Beenden“ erhalten alle abgeschlossenen Verarbeitungsschritte. „Beenden“ schließt diesen Vorgang ab und macht bereits übernommene Änderungen nicht rückgängig. Notiztext, Eigentümer, Titel, Archivstatus, Tags, Anhänge und Zeitstempel bleiben erhalten.';
$string['sourcemovetarget'] = 'Aktuelle Moodle-Basis-URL';
$string['sourcemovetargetchanged'] = 'Die aktuelle Moodle-Adresse hat sich geändert. Beenden Sie diesen Vorgang und erstellen Sie eine neue Vorschau.';
$string['tagarea_local_sidenotes_notes'] = 'Side Notes-Notizen';
$string['tagcollection_sidenotes_private'] = 'Private Side Notes-Tags';
$string['tags'] = 'Tags';
$string['tags:add'] = 'Tag hinzufügen';
$string['tags:automatic'] = 'Automatische Farbe';
$string['tags:colour'] = 'Grundfarbe';
$string['tags:delete'] = 'Tag aus meinen Notizen entfernen';
$string['tags:deleteconfirm'] = 'Diesen Tag aus allen Ihren Notizen entfernen? Die Notizen bleiben erhalten.';
$string['tags:empty'] = 'Noch keine Tags. Sie können sie direkt an einer Notiz hinzufügen.';
$string['tags:emptyname'] = 'Bitte einen Tagnamen eingeben.';
$string['tags:filteradd'] = 'Tag hinzufügen …';
$string['tags:filtercount'] = '{$a} ausgewählt';
$string['tags:manage'] = 'Tags verwalten';
$string['tags:managerhint'] = 'Nur Ihre Tags: Umbenennen aktualisiert Ihre Notizen; ein vorhandener Name führt die Zuordnungen zusammen. Löschen entfernt den Tag aus Ihren Notizen, nicht die Notizen selbst. Andere Nutzer/innen bleiben unberührt.';
$string['tags:name'] = 'Tagname';
$string['tags:notecount'] = '{$a} Notizen';
$string['tags:placeholder'] = 'Tags durch Kommas trennen';
$string['tags:readonly'] = 'Dieser Tag wird auch in einer archivierten oder derzeit nicht bearbeitbaren Notiz verwendet. Sie können seine Farbe ändern, aber erst nach Wiederherstellung oder Freigabe aller betroffenen Notizen umbenennen oder entfernen.';
$string['tags:remove'] = 'Tag entfernen: {$a}';
$string['tags:removefilter'] = 'Tagfilter entfernen: {$a}';
$string['tags:selectedfilters'] = 'Ausgewählte Tags – alle müssen zutreffen';
$string['taskdeletecoursenotes'] = 'Notizen eines gelöschten Kurses bereinigen';
$string['unknownpage'] = 'Moodle-Seite';
$string['viewnotescenter'] = 'Notizübersicht öffnen';

$string['preserve_on_unenrol'] = 'Notizen nach Ausschreibung behalten';

$string['preserve_on_unenrol_desc'] = 'Persönliche Kursnotizen behalten, wenn die letzte Einschreibung der verfassenden Person endet. Andernfalls werden die Notizen und ihre Screenshots gelöscht.';

$string['preserve_on_course_delete'] = 'Notizen nach Kurslöschung behalten';

$string['preserve_on_course_delete_desc'] = 'Persönliche Notizen aus gelöschten Kursen behalten. Moodle-Cron verarbeitet die Änderung in Teilmengen. Andernfalls werden diese Notizen und ihre Screenshots gelöscht.';

$string['retention:sourceunavailable'] = 'Aus {$a} behalten. Die ursprüngliche Kursquelle ist nicht verfügbar. Sie können diese persönliche Kopie lesen, exportieren oder löschen.';

$string['adminhelp_retention'] = 'Notizen nach Ende des Kurszugangs behalten';

$string['retention_help'] = 'Legen Sie getrennt fest, was nach der letzten Einschreibung und nach einer Kurslöschung geschieht. Behaltene Notizen bleiben privat und sind in der persönlichen Übersicht schreibgeschützt.';

$string['adminhelp_retention_article'] = '<p>Beide Optionen sind standardmäßig ausgeschaltet. Bei ausgeschalteter Option werden die betroffenen Kursnotizen und Screenshots gelöscht. Solange eine weitere Einschreibung besteht, bleiben die Notizen beim Entfernen einer einzelnen Einschreibung erhalten.</p><p>Bei aktivierter Option bleiben Text, Zitate, Screenshots, private Tags und ursprüngliche Zeitstempel erhalten. Die Übersicht zeigt den bisherigen Kursnamen. Behaltene Notizen sind schreibgeschützt und können exportiert oder gelöscht werden, auch wenn die verfassende Person in keinem Kurs mehr eingeschrieben ist. Bereits archivierte Notizen bleiben im Archiv.</p><p>Eine kursweite Notiz wird zu einem persönlichen Eintrag in der Übersicht und erscheint nicht auf anderen Seiten. Der frühere Kurszugang wird dadurch nicht wiederhergestellt. Bei einer Kurslöschung verarbeitet Moodle-Cron die Notizen mit der zum Löschzeitpunkt gewählten Option. Kontolöschung und Moodles Datenschutz-Löschfunktion entfernen auch behaltene Notizen.</p>';

$string['privacy:metadata:retainedcourseid'] = 'Die ursprüngliche Kurs-ID einer behaltenen persönlichen Notiz.';

$string['privacy:metadata:retainedcoursename'] = 'Der ursprüngliche Kursname einer behaltenen persönlichen Notiz.';

$string['privacy:metadata:retentionreason'] = 'Ob eine Notiz nach einer Ausschreibung oder Kurslöschung behalten wurde.';


$string['retention'] = 'Notizen behalten';
$string['retention:overviewhint'] = 'Ihre behaltenen Kursnotizen sind privat und schreibgeschützt. Sie können diese exportieren oder löschen.';
$string['taskpreservecoursenotes'] = 'Persönliche Notizen aus einem gelöschten Kurs behalten';

$string['sidebar:pagetab'] = 'Diese Seite';

$string['sidebar:coursewidetab'] = 'Kursweit';

$string['sidebar:sitewidetab'] = 'Websiteweit';

$string['sidebar:globalempty'] = 'Hier haben Sie noch keine Notizen. In der Übersicht wählen Sie, wo eine Notiz erscheint.';

$string['settings:imagequota'] = 'Bildspeicher pro Person (MiB)';

$string['settings:imagequota_desc'] = 'Gesamter Screenshot-Speicher einer Person über aktive, archivierte und behaltene Notizen. 0 bedeutet unbegrenzt. Vorhandene Bilder bleiben bei einer niedrigeren Grenze verfügbar.';

$string['screenshot:quotaexceeded'] = 'Ihr Bildspeicher für Side Notes ({$a} MiB) ist ausgeschöpft. Löschen Sie Bilder oder bitten Sie die Administration, die Grenze zu erhöhen.';

$string['screenshot:reduce'] = 'Neue Bilder vor dem Hochladen verkleinern';


$string['images'] = 'Bildspeicher';

$string['adminhelp_images'] = 'Persönlicher Bildspeicher';

$string['images_help'] = 'Die Grenze umfasst Screenshots in allen Notizen einer Person, einschließlich archivierter und behaltener Notizen. Eine niedrigere Grenze blockiert neue Bilder; vorhandene bleiben lesbar und exportierbar.';

$string['adminhelp_images_article'] = '<p>„Bildspeicher pro Person (MiB)“ gilt für alle Screenshots einer Person. 0 bedeutet unbegrenzt. Archivierte und behaltene Notizen zählen mit. Das Löschen eines Screenshots oder einer Notiz gibt den Speicher frei.</p><p>Eine niedrigere Grenze erhält vorhandene Bilder. Neue Uploads und Importe mit Bildern müssen in den verbleibenden Speicher passen. Reine Textnotizen können weiterhin angelegt werden. Für eingefügte Bilder gelten zusätzlich die bisherigen Grenzen von 5 MiB pro Bild und 10 Bildern pro Notiz.</p>';

$string['note:retry'] = 'Ihr Entwurf bleibt geöffnet. Prüfen Sie die Verbindung und bearbeiten Sie die Notiz erneut, um das Speichern nochmals zu versuchen.';

$string['preferences:title'] = 'Notizeinstellungen';

$string['imagepreferences'] = 'Bildverkleinerung';

$string['imagepreferences_help'] = 'Diese persönliche Einstellung gilt für neue Bilder im Seitenpanel und in der Übersicht. Vorhandene Bilder bleiben unverändert.';

$string['adminhelp_imagepreferences'] = 'Neue Bilder verkleinern';

$string['adminhelp_imagepreferences_article'] = '<p>Öffnen Sie die „Notizeinstellungen“ in der Notizübersicht und wählen Sie „Neue Bilder vor dem Hochladen verkleinern“. Die Einstellung ist zunächst ausgeschaltet und wird für Ihr Nutzerkonto gespeichert. Sie gilt für neue Bilder, die Sie im Seitenpanel oder in der Übersicht einfügen.</p><p>PNG-, JPEG- und WebP-Bilder können auf höchstens 2048 Pixel an der längsten Seite verkleinert werden. JPEG und WebP verwenden 85 % Qualität. Side Notes übernimmt das verkleinerte Bild nur, wenn es weniger Speicher benötigt. Prüfen Sie die Lesbarkeit kleiner Schrift. GIFs und bereits gespeicherte Bilder bleiben unverändert.</p>';

$string['privacy:metadata:reduceimages'] = 'Persönliche Einstellung für die Verkleinerung neuer Notizbilder vor dem Hochladen.';

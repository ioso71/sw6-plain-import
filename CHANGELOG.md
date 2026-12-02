# Changelog

## 1.3.1
- Composer-Paketname von `mwendelken/plain-import` zu `wendelken/plain-import` geändert (einheitlich mit den anderen Plugins). Bestehende Installationen per `composer require wendelken/plain-import` neu einbinden und das alte Paket entfernen; die Plugin-Klasse und der Plugin-Name `PlainImport` bleiben gleich.

## 1.3.0
- Stilangaben werden nach dem Speichern serverseitig entfernt aus: Texten von CMS-Textelementen (nur Elementtyp `text`), Produkt- und Kategoriebeschreibungen sowie Text-Overrides in `slot_config` von Produkten und Kategorien. Der Shopware-Kern lässt `style`, `font` und `class` bei Beschreibungen durch.
- `HtmlStyleStripper` arbeitet jetzt regelbasiert statt mit DOM (keine Umkodierung von `href` mit `{{ ... }}` oder Umlauten, unabhängig von der libxml-Version). Entfernt: `style` (außer `text-align`), `class`, `bgcolor`, `color`, `face`, `size`, `width`/`height` an Tabellen, `font`, `span`, `o:p` (Inhalt bleibt), `style`- und `script`-Blöcke, Kommentare. `div` wird zum Zeilenumbruch.
- Version des Datensatzes kommt aus dem Event-Kontext statt fest als Live-Version

## 1.2.0
- Toolbar des `sw-text-editor` ohne Buttons für Farbe, Hintergrundfarbe, Schriftart und Schriftgröße
- Stilangaben in Texten von CMS-Elementen (Erlebniswelten) werden nach dem Speichern serverseitig entfernt (Subscriber auf `cms_slot_translation.written`)
- Tests mit `php tests/run.php` und `node tests/restrict-toolbar.test.mjs`

## 1.1.3
- **Sicherheitsfix**: `href`-Attribute von eingefügten Links werden jetzt auf ein sicheres Schema geprüft (`http(s)`, `mailto`, `tel`, relative Links) – verhindert `javascript:`-URIs in bereinigten Produkttexten
- `target="_blank"` bekommt automatisch `rel="noopener noreferrer"` (Schutz vor Tabnabbing)

## 1.1.2
- Listenpunkte (`ul`/`ol`/`li`) werden im Editor jetzt korrekt mit Aufzählungszeichen angezeigt

## 1.1.1
- `h1`–`h6` werden beim Einfügen zu `<strong>` konvertiert statt nur unwrapped

## 1.1.0
- HTML-Bereinigung beim Einfügen in den `sw-text-editor`
  - Entfernt `style`- und `class`-Attribute automatisch
  - Entfernt `<font>`, `<div>`, `<span>` und andere unerlaubte Tags (Inhalt bleibt erhalten)
  - Erlaubte Tags: `<p>`, `<strong>`, `<em>`, `<ul>`, `<ol>`, `<li>`, `<a>`, `<br>`
  - Läuft unsichtbar im Hintergrund via paste-Event-Interceptor

## 1.0.0
- Erstveröffentlichung (Plugin-Grundgerüst)

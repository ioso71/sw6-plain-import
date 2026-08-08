# Changelog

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

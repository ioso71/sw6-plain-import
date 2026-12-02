# Plain Import

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![Shopware Version](https://img.shields.io/badge/Shopware-6.7%2B-blue.svg)](https://www.shopware.com/)

### Saubere Produkttexte per Copy & Paste

Mit diesem Plugin bereinigen Sie eingefügte Inhalte im Shopware-Texteditor automatisch direkt beim Einfügen. So verhindern Sie, dass unerwünschte Formatierungen aus alten Shopsystemen, Webseiten oder Office-Anwendungen das Layout Ihrer Produktbeschreibungen beschädigen.

Gerade beim Copy & Paste von externen Quellen landen oft überflüssige HTML-Tags, Inline-Styles oder fremde CSS-Klassen im Editor. Das Plugin fängt diesen Einfügevorgang automatisch ab, erkennt problematisches beziehungsweise „dirty" HTML und fügt den Inhalt in bereinigter Form wieder ein. Sauber, einheitlich und ohne zusätzlichen Aufwand.

Erlaubt bleiben dabei nur die wichtigsten HTML-Tags für strukturierte Produkttexte:
`<p>`, `<strong>`, `<em>`, `<ul>`, `<ol>`, `<li>`, `<a>`, `<br>`


### Ihre Vorteile

- Automatische Bereinigung direkt beim Einfügen in den Shopware-Editor
- Kein manuelles Nachbearbeiten in externen Online-Editoren notwendig
- Schutz vor unerwünschten Styles, Klassen und Fremdformatierungen
- Einheitliche und saubere Produktbeschreibungen
- Erhalt sinnvoller Textstruktur und Formatierungen
- Verbesserte Darstellung von Listen im Editor


### So funktioniert das Plugin

1. Ein Nutzer kopiert einen Text aus einem alten Shopsystem, einer Webseite oder einer anderen Quelle.
2. Beim Einfügen in den Produktbeschreibungs-Editor prüft das Plugin den Inhalt auf unerwünschtes HTML.
3. Wird „dirty" HTML erkannt, wird der ursprüngliche Paste-Vorgang abgefangen.
4. Anschließend wird der Inhalt automatisch bereinigt und sauber in den Editor eingefügt.
5. Liegt kein problematisches HTML vor, läuft das normale Einfügen unverändert weiter.


### Was bereinigt wird

- `style="..."` und `class="..."` werden entfernt
- Tags wie `<font>`, `<div>`, `<span>` und andere nicht erlaubte Elemente werden entfernt, der Textinhalt bleibt jedoch erhalten
- Überschriften von `<h1>` bis `<h6>` werden in `<strong>` umgewandelt
- Links bleiben erhalten; bei `<a>`-Tags werden `href` und `target` übernommen
- Es bleiben ausschließlich die freigegebenen HTML-Tags erhalten


### Zusätzliche Einschränkungen (ab 1.2.0, erweitert in 1.3.0)

- Die Toolbar des Texteditors enthält keine Auswahl für Farbe, Schriftart und Schriftgröße mehr
- Nach dem Speichern werden Farben, Schriften und Größen automatisch entfernt aus: Texten von Erlebniswelten-Elementen, Produkt- und Kategoriebeschreibungen und Text-Overrides in Produkt- und Kategorie-Layouts (`text-align` bleibt erhalten)

### Zusatznutzen

Zusätzlich stellt das Plugin die Darstellung von Listen im Editor-CSS wieder her. Dadurch werden Aufzählungen und Nummerierungen im Shopware-Editor wieder korrekt angezeigt, obwohl diese Darstellung von Shopware standardmäßig zurückgesetzt wird.


### Ideal für

- Händler mit vielen importierten oder kopierten Produkttexten
- Agenturen, die für Kunden Inhalte in Shopware pflegen
- Shopbetreiber, die Wert auf sauberen Quellcode und ein konsistentes Layout legen


## Lizenz

Dieses Projekt ist unter der MIT-Lizenz lizenziert - siehe [LICENSE](LICENSE) Datei für Details.  
**Frei zu verwenden, zu modifizieren und zu verteilen** – unter Beibehaltung des Copyright-Hinweises.


### Links

- [GitHub Repository](https://github.com/ioso71/sw6-plain-import)
- [Probleme melden](https://github.com/ioso71/sw6-plain-import/issues)
- [Feature-Wünsche](https://github.com/ioso71/sw6-plain-import/issues)


### Die Community unterstützen

Wenn Ihnen dieses Plugin hilft, erwägen Sie:

- Dieses Repository mit einem Stern versehen ⭐
- Bugs melden oder Verbesserungen vorschlagen
- Code oder Dokumentation beitragen
- Mit anderen Shopware-Entwicklern teilen


**Mit Herz für die Shopware-Community erstellt**

**Version:** 1.3.1  
**Autor:** Wendelken Dienstleistungen  
**Website:** https://wendelken.net

Hat dir das Plugin Zeit gespart oder graue Haare verhindert?  
Dann sag einfach „Danke" mit einem Kaffee ☕ 😄

<a href="https://www.buymeacoffee.com/mwendelken" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/default-orange.png" alt="Buy Me A Coffee" height="41" width="174"></a>

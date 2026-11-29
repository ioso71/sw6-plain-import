# Plain Import

[![Lizenz: MIT](https://img.shields.io/github/license/ioso71/sw6-plain-import?style=flat-square)](https://github.com/ioso71/sw6-plain-import/blob/main/LICENSE)
[![Letztes Release](https://img.shields.io/github/v/release/ioso71/sw6-plain-import?style=flat-square)](https://github.com/ioso71/sw6-plain-import/releases)
[![Shopware 6.7+](https://img.shields.io/badge/Shopware-6.7%2B-189EFF?style=flat-square&logo=shopware&logoColor=white)](https://www.shopware.com/)
![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white)
[![Sterne](https://img.shields.io/github/stars/ioso71/sw6-plain-import?style=flat-square)](https://github.com/ioso71/sw6-plain-import/stargazers)

**Saubere Produkttexte per Copy & Paste.** Das Plugin bereinigt eingefügten Text im Shopware-Editor direkt beim Einfügen und entfernt Styles, Klassen und Fremd-HTML aus alten Shops, Webseiten und Office-Dokumenten.

## So funktioniert es

1. Sie kopieren Text aus einem alten Shop, einer Webseite oder einem Office-Dokument.
2. Beim Einfügen in den Editor prüft das Plugin, ob "dirty" HTML dabei ist.
3. Wenn ja, wird der Inhalt bereinigt eingefügt. Sonst läuft das normale Einfügen unverändert weiter.

## Was bereinigt wird

- `style` und `class` werden entfernt
- `<font>`, `<div>`, `<span>` und andere Tags verschwinden, der Text bleibt
- Überschriften `<h1>` bis `<h6>` werden zu `<strong>`
- Links bleiben mit `href` und `target`
- Erlaubt bleiben nur `<p>`, `<strong>`, `<em>`, `<ul>`, `<ol>`, `<li>`, `<a>`, `<br>`

Zusätzlich stellt das Plugin die Darstellung von Listen im Editor wieder her, die Shopware standardmäßig zurücksetzt.

## Installation

Voraussetzung: Shopware 6.7+ und SSH-Zugang zum Server.

```bash
cd /pfad/zu/ihrem/shopware
bin/console plugin:refresh
bin/console plugin:install --activate PlainImport
bin/build-administration.sh
bin/console cache:clear
```

Details und Update: [INSTALLATION.md](INSTALLATION.md)

## Ideal für

- Händler mit vielen importierten oder kopierten Produkttexten
- Agenturen, die für Kunden Inhalte pflegen
- Shops, die Wert auf sauberen Quellcode legen

## Lizenz

MIT-Lizenz, siehe [LICENSE](LICENSE). Frei zu verwenden, zu modifizieren und zu verteilen, unter Beibehaltung des Copyright-Hinweises.

Änderungen: [Changelog](CHANGELOG.md) · Weitere Projekte: [wendelken.net/projekte](https://wendelken.net/projekte/)

---

Mit Herz für die Shopware-Community erstellt von [Wendelken Dienstleistungen](https://wendelken.net). Wenn Ihnen das Plugin hilft: Stern vergeben ⭐, Fehler melden oder Verbesserungen vorschlagen.

Hat dir das Plugin Zeit gespart oder graue Haare verhindert?
Dann sag einfach „Danke" mit einem Kaffee ☕ 😄

<a href="https://www.buymeacoffee.com/mwendelken" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/default-orange.png" alt="Buy Me A Coffee" height="41" width="174"></a>

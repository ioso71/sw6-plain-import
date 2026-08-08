# Installation

## Voraussetzungen

- **Shopware 6.7+** (Erforderlich)
- SSH-Zugang zum Server

## Deployment

- Dateien auf den Server in das Verzeichnis /pfad/zu/ihrem/shopware/custom/plugins synchronisieren
- 

## Erstinstallation

```bash
cd <dein-shop-root>

bin/console plugin:refresh
bin/console plugin:install --activate PlainImport
bin/build-administration.sh
bin/console cache:clear
```

## Update

```bash
cd /pfad/zu/ihrem/shopware/

bin/console plugin:update PlainImport
bin/build-administration.sh
bin/console cache:clear
```

## Deinstallation

```bash
bin/console plugin:uninstall PlainImport
bin/console cache:clear
```

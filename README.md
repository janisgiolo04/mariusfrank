# mariusfrank.ch - Website

Website für Marius Frank, basierend auf Bootstrap 5 und PHP.
Mail-Versand erfolgt über Microsoft Graph API (M365 / Exchange).

## Ordnerstruktur

```
mariusfrank/
├── index.php              # Startseite / Über Marius
├── sport.php              # Erfolge und Agenda
├── sponsoren.php          # Sponsoren-Seite
├── fanclub.php            # Fanclub mit Anmeldeformular
├── kontakt.php            # Kontaktseite mit Formular
│
├── assets/
│   ├── css/
│   │   └── style.css      # Haupt-Stylesheet mit CI-Farben
│   ├── js/                # (aktuell leer, für spätere Ergänzungen)
│   ├── fonts/             # >>> Hier die Schriftarten platzieren <<<
│   └── img/               # >>> Hier die Bilder platzieren <<<
│
├── includes/
│   ├── header.php         # Navigation (wird in jede Seite eingebunden)
│   ├── footer.php         # Footer
│   ├── mailer.php         # Microsoft Graph Mail-Versand
│   └── form_handler.php   # Formular-Validierung und Verarbeitung
│
├── config/
│   └── config.php         # >>> HIER Azure-Credentials eintragen <<<
│
└── logs/
    └── mailer.log         # Debug-Log (nur im Debug-Modus)
```

## Benötigte Schriftart-Dateien

Die folgenden Files aus deinem Fonts-Ordner nach `assets/fonts/` kopieren:

**Amalfi Coast (für Scripts wie "Marius"):**
- `amalfi_coast.woff2` (umbenennen von `amalfi_coast-webfont.woff2`)
- `amalfi_coast.woff` (umbenennen von `Amalfi Coast.woff`)

**Montserrat (Haupt-Schrift):**
- `Montserrat-Regular.ttf`
- `Montserrat-Medium.ttf`
- `Montserrat-Bold.ttf`
- `Montserrat-Black.ttf`
- `Montserrat-BlackItalic.ttf`

Die anderen Montserrat-Gewichte aus dem Ordner sind nicht zwingend nötig, können aber mitkopiert werden.

## Platzhalter-Bilder

Aktuell sind nur Text-Platzhalter im Code. Sobald die Bilder da sind, einfach nach `assets/img/` legen mit folgenden Namen:

- `hero.jpg` - Hauptbild Startseite
- `action1.jpg` - Action-Bild "Leidenschaft"
- `favicon.png` - Favicon (32x32 px)
- `sponsor1.png` bis `sponsor4.png` - Sponsoren-Logos

Dann in den PHP-Dateien die `<div class="img-placeholder">` durch `<img src="assets/img/hero.jpg">` ersetzen.

## Microsoft 365 Setup (einmalig)

**Siehe detaillierte Anleitung am Ende von `config/config.php`.**

Kurzfassung:
1. Azure Portal -> Entra ID -> App-Registrierungen -> Neue Registrierung
2. Tenant-ID und Client-ID kopieren -> in `config/config.php`
3. "Zertifikate & Geheimnisse" -> Neuer Client-Secret -> Wert kopieren
4. "API-Berechtigungen" -> Microsoft Graph -> Application Permission -> `Mail.Send`
5. Admin-Einwilligung erteilen
6. Optional: ApplicationAccessPolicy für Einschränkung auf ein Postfach
7. `config/config.php` mit deinen Werten füllen

## Lokal testen

Mit eingebautem PHP-Server:

```bash
cd mariusfrank
php -S localhost:8000
```

Dann http://localhost:8000 im Browser öffnen.

## Deployment

Einfach alle Dateien per FTP/SFTP auf den Webserver laden. Benötigt:
- PHP 7.4 oder höher
- cURL-Extension (ist bei fast allen Hostern dabei)
- HTTPS (Pflicht für Graph API)

**Wichtig:** Der `config/`-Ordner und `logs/`-Ordner sollten nicht öffentlich zugänglich sein. Die `.htaccess` im Root regelt das bereits.

## Sicherheit

- Formulare haben Honeypot und Zeit-Check gegen Bots
- `config/config.php` mit Credentials NIE ins Git
- `.gitignore` ist vorbereitet
- Alle User-Inputs werden mit `htmlspecialchars()` escaped

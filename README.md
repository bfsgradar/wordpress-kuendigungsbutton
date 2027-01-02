# Kündigungsbutton für WordPress (§ 312k BGB)

Kostenloses WordPress-Plugin für alle, die Verbrauchern online Abos, Mitgliedschaften, Kurse oder andere Verträge mit Laufzeit anbieten: Footer-Link „Verträge hier kündigen“, barrierefreies Formular mit „jetzt kündigen“, Speicherung mit Datum und Uhrzeit, Bestätigung per E-Mail. Mit und ohne WooCommerce. WordPress ab 6.0, PHP ab 7.4, GPL-2.0-or-later.

*English: WordPress plugin for the cancellation button that German law (§ 312k BGB) requires on websites selling subscriptions and other ongoing contracts to consumers. Footer link, accessible form without login or JavaScript, stored record, e-mail confirmation. Form and settings are in German because the law prescribes German button labels.*

<img src=".github/formular.png" width="320" alt="Kündigungsformular auf dem Smartphone: Art der Kündigung, Kündigungsgrund, Name, Vertrag, Kundennummer, Datum, E-Mail und der Button „jetzt kündigen“">

## Einrichten

1. In WordPress unter *Plugins → Neues Plugin hinzufügen* nach „BFSG-Radar Kündigungsbutton“ suchen, installieren und aktivieren ([Seite im WordPress-Verzeichnis](https://wordpress.org/plugins/bfsg-radar-kuendigungsbutton/), [Live-Vorschau](https://wordpress.org/plugins/bfsg-radar-kuendigungsbutton/?preview=1)).
2. *Kündigungen → Einstellungen* öffnen und „Kündigungsseite anlegen und verlinken“ wählen.
3. Firmenname und E-Mail-Adresse prüfen.
4. Eine Testkündigung an die eigene Adresse schicken. Kommt keine Mail an, fehlt meist ein SMTP-Plugin.

Eigene Platzierung: `[bfsg_kuendigung_link]` gibt den Link aus, `[bfsg_kuendigung]` das Formular (nur auf der ausgewählten Kündigungsseite).

## Entscheidungen im Code

- **Erst speichern, dann mailen.** Fällt der Mailversand aus, bleibt die Kündigung im Backend erhalten, und die Seite verspricht keine Mail, die nicht kommt. Fällt die Datenbank aus, geht die Erklärung per Mail an den Betreiber. Klappt beides nicht, sieht der Kunde einen Fehler.
- **Eine alte Seite aus dem Cache verliert nichts.** Ist die Nonce abgelaufen, bleibt das Formular ausgefüllt und bittet um einen zweiten Klick.
- **Spam-Verdacht löscht nichts.** Honeypot und Limit (10 je IP-Adresse und Stunde) stoppen nur die automatische Bestätigung. Diese Fälle sind in der Liste markiert und müssen von Hand geprüft werden.
- **Keine Angebote zum Bleiben.** Der Bundesgerichtshof hat Zusätze auf der Bestätigungsseite am 16.07.2026 untersagt ([I ZR 200/25](https://bfsgradar.de/tools/kuendigungsbutton-pruefen?utm_source=github#bgh-bestaetigungsseite)).
- **Nur Administratoren** sehen Kündigungen. Export und Hinweis bei Löschanfragen laufen über die Datenschutz-Werkzeuge von WordPress.

## Grenzen

Das Plugin beendet keinen Vertrag und stoppt keine Abbuchung. In der Bestätigung steht das Wunschdatum oder „zum nächstmöglichen Zeitpunkt“; das genaue Vertragsende teilen Sie dem Kunden selbst mit. Getestet am 27.12.2026 mit WordPress 7.1 und 7.2 (PHP 8.4) im Standard-Theme, bei 320 px ohne axe-Fund. Technische Hilfe ohne Gewähr, keine Rechtsberatung.

## Verwandtes

- [Kündigungsbutton-Prüfer](https://bfsgradar.de/tools/kuendigungsbutton-pruefen?utm_source=github): testet eine Website kostenlos
- [widerrufsbutton](https://github.com/bfsgradar/widerrufsbutton): Widerrufs- und Kündigungsbutton für Next.js, Express und Hono, Widerrufsbutton für PHP

Fehler und Wünsche gern als Issue. Betreiber: [BFSG-Radar](https://bfsgradar.de?utm_source=github)

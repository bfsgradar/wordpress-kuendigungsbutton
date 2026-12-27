=== BFSG-Radar Kündigungsbutton ===
Contributors: bfsgradar
Tags: kündigungsbutton, 312k, kündigung, abo, cancellation button
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Kündigungsbutton nach § 312k BGB: Footer-Link, barrierefreies Formular, Speicherung und Bestätigung per E-Mail. Ohne WooCommerce nutzbar.

== Description ==

**Deutsch:** Wer Verbrauchern auf seiner Website kostenpflichtige Laufzeitverträge anbietet, etwa Abos, Mitgliedschaften oder Kurse mit Verlängerung, braucht in der Regel einen Kündigungsbutton (§ 312k BGB). Dieses Plugin hilft bei der technischen Umsetzung:

* Link „Verträge hier kündigen“ am Ende jeder Seite, abschaltbar, dazu der Shortcode `[bfsg_kuendigung_link]` für Menüs und eigene Footer
* Kündigungsseite ohne Anmeldung mit den Angaben aus § 312k Abs. 2 BGB und der Schaltfläche „jetzt kündigen“ (Shortcode `[bfsg_kuendigung]`)
* Kündigung wird zuerst gespeichert, dann verschickt: Fällt der Mailversand aus, bleibt sie im Backend unter „Kündigungen“ erhalten
* Bestätigung an den Kunden mit Inhalt, Datum, Uhrzeit und gewünschtem Vertragsende, Meldung an Sie
* Erklärung zum Speichern als Textdatei
* Barrierefrei gebaut: beschriftete Felder, Fehlerliste mit Sprunglinks, Bedienung per Tastatur, funktioniert ohne JavaScript

Das Plugin beendet keine Verträge und stoppt keine Zahlungen. Die Kündigung bearbeiten Sie selbst in Ihrem Abo- oder Mitgliedersystem.

**English:** German law (§ 312k BGB) requires websites that offer paid ongoing contracts to consumers to provide a cancellation button. This plugin adds the footer link, a page with an accessible form that works without login or JavaScript, a stored record in the dashboard and e-mail confirmations to the customer and to you. It works with any membership, subscription or booking setup and does not need WooCommerce. It does not end contracts or stop payments by itself. Form and settings are in German because the law prescribes German button labels.

**Privacy:** The plugin sends nothing to our servers or to other services, sets no cookies and loads no external files. Cancellations are stored in your own WordPress database. To limit abuse, a hash of the IP address is stored for one hour after the last submission. The plugin supports the WordPress personal data export and suggests a text for your privacy policy.

This is a technical aid, not legal advice. It cannot guarantee that your website meets all legal requirements. Whether and how the rules apply to you is a question for a lawyer.

== Installation ==

1. Plugin installieren und aktivieren.
2. „Kündigungen → Einstellungen“ öffnen und „Kündigungsseite anlegen und verlinken“ wählen.
3. Name des Unternehmens und E-Mail-Adresse prüfen.
4. Eine Testkündigung an die eigene Adresse schicken und prüfen, ob beide Mails ankommen.

== Frequently Asked Questions ==

= Wer braucht einen Kündigungsbutton? =

Unternehmen, über deren Website Verbraucher kostenpflichtige Dauerschuldverhältnisse abschließen können. Ausgenommen sind unter anderem Webseiten zu Finanzdienstleistungen und Verträge, für die das Gesetz eine strengere Form als die Textform verlangt. Im Zweifel hilft eine Rechtsberatung.

= Ist das dasselbe wie der Widerrufsbutton? =

Nein. Der Widerrufsbutton (§ 356a BGB) gilt für den Widerruf innerhalb der Widerrufsfrist, der Kündigungsbutton (§ 312k BGB) beendet laufende Verträge. Wer Abos im Fernabsatz verkauft, braucht oft beide.

= Darf ich auf der Kündigungsseite ein Bleibe-Angebot zeigen? =

Der Bundesgerichtshof hat das mit Urteil vom 16.07.2026 (I ZR 200/25) untersagt. Das Plugin zeigt deshalb nur die gesetzlichen Angaben.

= Es kommen keine Mails an. Was nun? =

Die Kündigungen stehen trotzdem unter „Kündigungen“. Das Plugin nutzt den Mailversand von WordPress. Viele Hoster brauchen dafür ein SMTP-Plugin.

= Funktioniert das mit Caching? =

Ja. Liefert der Cache eine veraltete Fassung aus, bleiben die Angaben beim Absenden erhalten und der Kunde wird gebeten, noch einmal auf „jetzt kündigen“ zu klicken. Um diesen Zwischenschritt zu vermeiden, nehmen Sie die Kündigungsseite vom Cache aus.

= Was passiert beim Löschen des Plugins? =

Die Einstellungen werden entfernt. Eingegangene Kündigungen bleiben als Nachweis in der Datenbank. Löschen Sie sie vorher unter „Kündigungen“, wenn Sie sie nicht mehr brauchen.

== Changelog ==

= 1.0.0 =
* Erste Version.

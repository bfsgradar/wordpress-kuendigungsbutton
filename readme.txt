=== BFSG-Radar Kündigungsbutton ===
Contributors: bfsgradar
Tags: kündigungsbutton, 312k, kündigung, abo, cancellation button
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Cancellation button for German law (§ 312k BGB): footer link, accessible form, stored record and e-mail confirmation. Works without WooCommerce.

== Description ==

German law (§ 312k BGB) generally requires websites on which consumers can sign up for paid ongoing contracts, such as subscriptions, memberships or courses that renew, to provide a cancellation button ("Kündigungsbutton"). This plugin helps with the technical side:

* Link "Verträge hier kündigen" (cancel contracts here) at the end of every page. It can be switched off, and the shortcode `[bfsg_kuendigung_link]` places the link in menus and custom footers.
* Cancellation page without login, with the details listed in § 312k (2) BGB and the button "jetzt kündigen" (cancel now). Shortcode: `[bfsg_kuendigung]`.
* Each cancellation is stored first and e-mailed second. If sending mail fails, it is still available in the dashboard under "Kündigungen" (cancellations).
* Confirmation to the customer with content, date, time and requested end of contract, and a notification to you.
* The customer can save the declaration as a text file.
* Built for accessibility: labelled fields, error list with jump links, keyboard operation, works without JavaScript.

The plugin works alongside any membership, subscription or booking setup and does not need WooCommerce. It does not end contracts or stop payments. You process the cancellation yourself in your subscription or membership system.

**Language:** The form, the e-mails and the settings screen are in German, because the plugin is aimed at websites that fall under German law and the law prescribes the German button labels.

**Privacy:** The plugin sends nothing to our servers or to other services, sets no cookies and loads no external files. Cancellations are stored in your own WordPress database. To limit abuse, a hash of the IP address is stored for one hour after the last submission. The plugin supports the WordPress personal data export and suggests a text for your privacy policy.

This is a technical aid, not legal advice. It cannot guarantee that your website meets all legal requirements. Whether and how the rules apply to you is a question for a lawyer.

== Installation ==

1. Install and activate the plugin.
2. Open "Kündigungen → Einstellungen" (cancellations → settings) and choose "Kündigungsseite anlegen und verlinken" (create and link the cancellation page).
3. Check the company name and the e-mail address.
4. Send a test cancellation to your own address and check that both e-mails arrive.

== Frequently Asked Questions ==

= Who needs a cancellation button? =

Businesses on whose website consumers can conclude paid contracts for ongoing services. Exceptions include websites for financial services and contracts for which the law requires a stricter form than text form. If in doubt, ask a lawyer.

= Is this the same as the withdrawal button (Widerrufsbutton)? =

No. The withdrawal button (§ 356a BGB) is for withdrawing from a contract within the withdrawal period. The cancellation button (§ 312k BGB) is for ending ongoing contracts. Businesses that sell subscriptions online often need both.

= Can I show an offer to stay on the cancellation page? =

The German Federal Court of Justice prohibited this in its judgment of 16 July 2026 (I ZR 200/25). The plugin therefore only shows the details required by law.

= No e-mails arrive. What can I do? =

The cancellations are still listed under "Kündigungen". The plugin uses the WordPress mail function. Many hosts need an SMTP plugin for this.

= Does it work with caching? =

Yes. If the cache serves an outdated copy of the page, the entries are kept on submission and the customer is asked to click "jetzt kündigen" once more. To avoid this extra step, exclude the cancellation page from the cache.

= What happens when I delete the plugin? =

The settings are removed. Cancellations you have received stay in the database as evidence. If you no longer need them, delete them under "Kündigungen" first.

== Screenshots ==

1. Cancellation page with the details listed in § 312k (2) BGB
2. Received cancellations in the dashboard
3. Settings: company, notification address, cancellation page and footer link

== Changelog ==

= 1.0.0 =
* First version.

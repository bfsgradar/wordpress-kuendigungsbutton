<?php
/**
 * Plugin Name:       BFSG-Radar Kündigungsbutton
 * Plugin URI:        https://bfsgradar.de/tools/kuendigungsbutton-pruefen
 * Description:       Cancellation button for subscriptions and other ongoing contracts under German law (§ 312k BGB): footer link "Verträge hier kündigen", accessible form, stored receipt and confirmation by e-mail. Works without WooCommerce.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            BFSG-Radar
 * Author URI:        https://bfsgradar.de
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       bfsg-radar-kuendigungsbutton
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BFSGKB_OPTION', 'bfsgkb_settings' );
define( 'BFSGKB_VERSION', '1.0.0' );
define( 'BFSGKB_TYPE', 'bfsgkb_kuendigung' );
define( 'BFSGKB_LIMIT', 10 );

/**
 * Einstellungen mit Standardwerten.
 *
 * @return array{company:string,email:string,page:int,footer:int}
 */
function bfsgkb_settings() {
	$saved = get_option( BFSGKB_OPTION, array() );
	$s     = wp_parse_args(
		is_array( $saved ) ? $saved : array(),
		array(
			'company' => '',
			'email'   => '',
			'page'    => 0,
			'footer'  => 1,
		)
	);
	if ( '' === $s['company'] ) {
		$s['company'] = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	}
	if ( ! is_email( $s['email'] ) ) {
		$s['email'] = get_option( 'admin_email' );
	}
	return $s;
}

/** Adresse der veröffentlichten Kündigungsseite oder ''. */
function bfsgkb_page_url() {
	$id = (int) bfsgkb_settings()['page'];
	return $id && 'publish' === get_post_status( $id ) ? (string) get_permalink( $id ) : '';
}

/*
 * Kündigungen liegen als eigener, nicht öffentlicher Inhaltstyp in der Datenbank.
 * Alle Rechte hängen an manage_options, anlegen lässt sich im Backend nichts.
 */
add_action(
	'init',
	function () {
		register_post_type(
			BFSGKB_TYPE,
			array(
				'labels'       => array(
					'name'          => 'Kündigungen',
					'singular_name' => 'Kündigung',
					'edit_item'     => 'Kündigung ansehen',
					'search_items'  => 'Kündigungen suchen',
					'not_found'     => 'Noch keine Kündigungen eingegangen.',
				),
				'public'       => false,
				'show_ui'      => true,
				'show_in_rest' => false,
				'menu_icon'    => 'dashicons-dismiss',
				'supports'     => array( 'title' ),
				'capabilities' => array(
					'create_posts'           => 'do_not_allow',
					'edit_post'              => 'manage_options',
					'read_post'              => 'manage_options',
					'delete_post'            => 'manage_options',
					'edit_posts'             => 'manage_options',
					'edit_others_posts'      => 'manage_options',
					'edit_published_posts'   => 'manage_options',
					'edit_private_posts'     => 'manage_options',
					'publish_posts'          => 'manage_options',
					'read_private_posts'     => 'manage_options',
					'delete_posts'           => 'manage_options',
					'delete_private_posts'   => 'manage_options',
					'delete_published_posts' => 'manage_options',
					'delete_others_posts'    => 'manage_options',
				),
				'map_meta_cap' => false,
			)
		);
	}
);

/* ---------- Eingaben ---------- */

/** Einzeiliger Text ohne Steuerzeichen, gekürzt. */
function bfsgkb_line( $value, $max ) {
	$value = is_string( $value ) ? sanitize_text_field( $value ) : '';
	return function_exists( 'mb_substr' ) ? mb_substr( $value, 0, $max ) : substr( $value, 0, $max );
}

/** Datum TT.MM.JJJJ (auch 1.2.2027) in der Form 01.02.2027 oder ''. */
function bfsgkb_date( $value ) {
	if ( ! preg_match( '/^(\d{1,2})\.(\d{1,2})\.(\d{4})$/', $value, $m ) || ! checkdate( (int) $m[2], (int) $m[1], (int) $m[3] ) ) {
		return '';
	}
	return sprintf( '%02d.%02d.%04d', $m[1], $m[2], $m[3] );
}

/**
 * Prüft die Angaben. Pflicht ist nur, was für Zuordnung und Bestätigung nötig ist.
 *
 * @param array $in Rohdaten ohne Slashes.
 * @return array{0:array<string,string>,1:array<string,string>} Daten und Fehler.
 */
function bfsgkb_parse( $in ) {
	$get    = function ( $key ) use ( $in ) {
		return isset( $in[ $key ] ) && is_string( $in[ $key ] ) ? $in[ $key ] : '';
	};
	$reason = str_replace( "\r", '', sanitize_textarea_field( $get( 'grund' ) ) ); // Browser senden CRLF.
	$data   = array(
		'art'     => 'ausserordentlich' === $get( 'art' ) ? 'ausserordentlich' : 'ordentlich',
		'grund'   => function_exists( 'mb_substr' ) ? mb_substr( $reason, 0, 2000 ) : substr( $reason, 0, 2000 ),
		'name'    => bfsgkb_line( $get( 'name' ), 100 ),
		'vertrag' => bfsgkb_line( $get( 'vertrag' ), 120 ),
		'kunde'   => bfsgkb_line( $get( 'kunde' ), 200 ),
		'ende'    => bfsgkb_line( $get( 'ende' ), 20 ),
		'email'   => bfsgkb_line( $get( 'email' ), 200 ),
	);
	$errors = array();
	if ( '' === $data['name'] ) {
		$errors['name'] = 'Bitte geben Sie Ihren Namen ein.';
	}
	if ( '' === $data['vertrag'] ) {
		$errors['vertrag'] = 'Bitte geben Sie an, welchen Vertrag Sie kündigen.';
	}
	if ( '' !== $data['ende'] ) {
		$date = bfsgkb_date( $data['ende'] );
		if ( '' === $date ) {
			$errors['ende'] = 'Bitte geben Sie das Datum so ein: 31.01.2027. Oder lassen Sie das Feld leer.';
		} else {
			$data['ende'] = $date;
		}
	}
	if ( ! is_email( $data['email'] ) ) {
		$errors['email'] = 'Bitte geben Sie eine gültige E-Mail-Adresse ein, z. B. name@beispiel.de.';
	}
	return array( $data, $errors );
}

/** Wortlaut der Erklärung mit Datum und Uhrzeit für Seite, Datei, Mail und Archiv. */
function bfsgkb_declaration( $data, $company, $day, $time ) {
	$lines = array(
		'Kündigungserklärung an ' . $company,
		'Abgegeben am ' . $day . ' um ' . $time . ' Uhr über die Schaltfläche „jetzt kündigen“',
		'- Art der Kündigung: ' . ( 'ausserordentlich' === $data['art'] ? 'außerordentlich' : 'ordentlich' ),
	);
	if ( '' !== $data['grund'] ) {
		$lines[] = '- Kündigungsgrund: ' . $data['grund'];
	}
	$lines[] = '- Name: ' . $data['name'];
	$lines[] = '- Vertrag: ' . $data['vertrag'];
	if ( '' !== $data['kunde'] ) {
		$lines[] = '- Kundennummer oder Anschrift: ' . $data['kunde'];
	}
	$lines[] = '- Kündigung zum: ' . ( '' !== $data['ende'] ? $data['ende'] : 'nächstmöglicher Zeitpunkt' );
	$lines[] = '- E-Mail: ' . $data['email'];
	return implode( "\n", $lines );
}

/** Mehr als BFSGKB_LIMIT Kündigungen je Stunde von einer Adresse? Gespeichert wird nur ein Hash mit Ablauf. */
function bfsgkb_too_many() {
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'bfsgkb_' . substr( wp_hash( $ip ), 0, 20 );
	$count = (int) get_transient( $key ) + 1;
	set_transient( $key, $count, HOUR_IN_SECONDS );
	return $count > BFSGKB_LIMIT;
}

/**
 * Speichert zuerst und verschickt danach. Fällt der Mailversand aus, bleibt die Kündigung erhalten.
 *
 * @param array $data       Geprüfte Angaben.
 * @param bool  $suspicious Verdacht auf Spam: speichern ja, Mail an die eingegebene Adresse nein.
 * @return array{ok:bool,message:string,declaration:string}
 */
function bfsgkb_receive( $data, $suspicious ) {
	$s    = bfsgkb_settings();
	$now  = new DateTimeImmutable( 'now', new DateTimeZone( 'Europe/Berlin' ) );
	$day  = $now->format( 'd.m.Y' );
	$time = $now->format( 'H:i' );
	$text = bfsgkb_declaration( $data, $s['company'], $day, $time );

	$id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => BFSGKB_TYPE,
				'post_status'  => 'private',
				'post_title'   => $data['name'] . ' – ' . $data['vertrag'],
				'post_content' => $text,
				'meta_input'   => array(
					'_bfsgkb_email'    => $data['email'],
					'_bfsgkb_eingang'  => $now->format( DATE_ATOM ),
					'_bfsgkb_verdacht' => $suspicious ? 1 : 0,
				),
			)
		),
		true
	);
	$saved = ! is_wp_error( $id ) && $id > 0;

	// Auch wenn das Speichern scheitert: Der Betreiber bekommt die Erklärung per Mail.
	$note  = $saved ? 'Ansehen: ' . admin_url( 'post.php?action=edit&post=' . (int) $id ) : 'ACHTUNG: Diese Kündigung konnte nicht in WordPress gespeichert werden. Bitte bewahren Sie diese Mail auf.';
	$note .= $suspicious ? "\nHinweis: Verdacht auf Spam. Der Absender hat keine automatische Bestätigung bekommen. Bitte prüfen und bei einer echten Kündigung selbst bestätigen." : '';
	$owner = wp_mail( $s['email'], 'Neue Kündigung – ' . $data['vertrag'], $text . "\n\n" . $note . "\n", array( 'Reply-To: ' . $data['email'] ) );

	if ( ! $saved && ! $owner ) {
		return array(
			'ok'          => false,
			'message'     => 'Ihre Kündigung konnte gerade nicht gespeichert werden. Bitte versuchen Sie es erneut oder schreiben Sie eine E-Mail an ' . $s['email'] . '.',
			'declaration' => '',
		);
	}

	$mailed = false;
	if ( ! $suspicious ) {
		$body   = "Guten Tag {$data['name']},\n\nIhre Kündigung ist am {$day} um {$time} Uhr bei uns eingegangen.\nDas Vertragsverhältnis soll enden: " . ( '' !== $data['ende'] ? $data['ende'] : 'zum nächstmöglichen Zeitpunkt' ) . "\n\n{$text}\n\nFreundliche Grüße\n{$s['company']}\n";
		$mailed = wp_mail( $data['email'], 'Bestätigung Ihrer Kündigung – ' . $data['vertrag'], $body, array( 'Reply-To: ' . $s['email'] ) );
	}
	if ( $saved ) {
		update_post_meta( $id, '_bfsgkb_bestaetigt', $mailed ? 1 : 0 );
	}
	return array(
		'ok'          => true,
		'message'     => "Ihre Kündigung ist am {$day} um {$time} Uhr eingegangen. " . ( $mailed ? "Die Bestätigung ist unterwegs an {$data['email']}." : 'Die Bestätigung schicken wir Ihnen gesondert zu.' ),
		'declaration' => $text,
	);
}

/* ---------- Formular ---------- */

/*
 * Verarbeitet das Formular vor der Ausgabe, damit eine Kündigung auch bei mehrfach
 * ausgeführtem Shortcode (Vorschau, SEO-Plugins) nur einmal gespeichert wird.
 */
add_action(
	'template_redirect',
	function () {
		if ( ! isset( $_POST['bfsgkb'] ) || ! is_array( $_POST['bfsgkb'] ) ) {
			return;
		}
		$page = (int) bfsgkb_settings()['page'];
		if ( ! $page || ! is_page( $page ) ) {
			return;
		}
		nocache_headers();
		$nonce = isset( $_POST['bfsgkb_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['bfsgkb_nonce'] ) ) : '';
		// Jedes Feld wird in bfsgkb_parse() einzeln bereinigt.
		$in = wp_unslash( $_POST['bfsgkb'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		list( $data, $errors ) = bfsgkb_parse( $in );
		if ( ! wp_verify_nonce( $nonce, 'bfsgkb_kuendigen' ) ) {
			// Zum Beispiel eine alte Fassung aus dem Seiten-Cache: Angaben behalten und mit frischer Nonce erneut zeigen, damit keine Kündigung verloren geht.
			$errors['senden'] = 'Ihre Kündigung ist noch nicht abgeschickt, weil die Seite zu lange offen war. Bitte wählen Sie noch einmal „jetzt kündigen“.';
		}
		$state = array(
			'data'   => $data,
			'errors' => $errors,
			'result' => null,
		);
		if ( ! $errors ) {
			$honeypot        = ! empty( $in['website'] );
			$state['result'] = bfsgkb_receive( $data, bfsgkb_too_many() || $honeypot );
		}
		$GLOBALS['bfsgkb_state'] = $state;
	}
);

/* „Fehler:“ im Seitentitel, damit Screenreader es nach dem Laden zuerst ansagen. */
add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( ! empty( $GLOBALS['bfsgkb_state']['errors'] ) ) {
			$parts['title'] = 'Fehler: ' . $parts['title'];
		}
		return $parts;
	}
);

/** Ein Eingabefeld mit Beschriftung und Fehlertext. */
function bfsgkb_field( $id, $label, $data, $errors, $type = 'text', $autocomplete = 'off', $required = false ) {
	$bad   = isset( $errors[ $id ] );
	$html  = '<p class="bfsgkb-feld"><label for="bfsgkb-' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
	$html .= '<input id="bfsgkb-' . esc_attr( $id ) . '" name="bfsgkb[' . esc_attr( $id ) . ']" type="' . esc_attr( $type ) . '" autocomplete="' . esc_attr( $autocomplete ) . '" value="' . esc_attr( isset( $data[ $id ] ) ? $data[ $id ] : '' ) . '"';
	$html .= ( $required ? ' required' : '' ) . ( $bad ? ' aria-invalid="true" aria-describedby="bfsgkb-' . esc_attr( $id ) . '-fehler"' : '' ) . '>';
	$html .= $bad ? '<span class="bfsgkb-fehler" id="bfsgkb-' . esc_attr( $id ) . '-fehler">' . esc_html( $errors[ $id ] ) . '</span>' : '';
	return $html . '</p>';
}

/** Shortcode [bfsg_kuendigung]. */
function bfsgkb_shortcode() {
	$s     = bfsgkb_settings();
	$state = isset( $GLOBALS['bfsgkb_state'] ) ? $GLOBALS['bfsgkb_state'] : array(
		'data'   => array(),
		'errors' => array(),
		'result' => null,
	);
	wp_enqueue_style( 'bfsgkb', plugins_url( 'formular.css', __FILE__ ), array(), BFSGKB_VERSION );

	if ( (int) $s['page'] !== (int) get_queried_object_id() ) {
		return current_user_can( 'manage_options' ) ? '<p>Nur für Administratoren sichtbar: Bitte wählen Sie diese Seite unter „Kündigungen → Einstellungen“ als Kündigungsseite aus. Erst dann erscheint das Formular.</p>' : '';
	}

	$out = '<div class="bfsgkb" id="kuendigung" lang="de">';
	if ( $state['result'] ) {
		$r    = $state['result'];
		$out .= '<p class="bfsgkb-meldung" role="' . ( $r['ok'] ? 'status' : 'alert' ) . '">' . esc_html( $r['message'] ) . '</p>';
		if ( '' !== $r['declaration'] ) {
			$file = 'data:text/plain;charset=utf-8,' . rawurlencode( "\xEF\xBB\xBF" . $r['declaration'] . "\n" );
			$out .= '<h2>Ihre Kündigungserklärung</h2><p class="bfsgkb-erklaerung">' . nl2br( esc_html( $r['declaration'] ) ) . '</p>';
			$out .= '<p><a download="kuendigung.txt" href="' . esc_attr( $file ) . '">Kündigungserklärung speichern (Textdatei)</a></p>';
		}
		return $out . '</div>';
	}

	$data   = $state['data'];
	$errors = $state['errors'];
	$art    = isset( $data['art'] ) ? $data['art'] : 'ordentlich';
	// Nach dem Klick auf „Verträge hier kündigen“ gehören nur die gesetzlichen Angaben auf die Seite, keine Angebote (BGH, 16.07.2026, I ZR 200/25).
	$out .= '<p>Hier kündigen Sie Ihren Vertrag mit ' . esc_html( $s['company'] ) . '. Ein Kundenkonto brauchen Sie dafür nicht.</p>';
	if ( $errors ) {
		$out .= '<div class="bfsgkb-meldung" role="alert"><p><strong>Bitte prüfen Sie Ihre Angaben:</strong></p><ul>';
		foreach ( $errors as $id => $message ) {
			$out .= '<li><a href="#bfsgkb-' . esc_attr( $id ) . '">' . esc_html( $message ) . '</a></li>';
		}
		$out .= '</ul></div>';
	}
	$out .= '<form method="post" action="' . esc_url( get_permalink() ) . '#kuendigung" novalidate>' . wp_nonce_field( 'bfsgkb_kuendigen', 'bfsgkb_nonce', false, false );
	$out .= '<fieldset><legend>Art der Kündigung</legend>';
	foreach ( array(
		'ordentlich'       => 'Ordentliche Kündigung (mit Kündigungsfrist)',
		'ausserordentlich' => 'Außerordentliche Kündigung (aus wichtigem Grund)',
	) as $value => $label ) {
		$out .= '<p class="bfsgkb-wahl"><input id="bfsgkb-' . esc_attr( $value ) . '" type="radio" name="bfsgkb[art]" value="' . esc_attr( $value ) . '"' . checked( $art, $value, false ) . '> <label for="bfsgkb-' . esc_attr( $value ) . '">' . esc_html( $label ) . '</label></p>';
	}
	$out .= '</fieldset>';
	$out .= '<p class="bfsgkb-feld"><label for="bfsgkb-grund">Kündigungsgrund (nur bei außerordentlicher Kündigung)</label><textarea id="bfsgkb-grund" name="bfsgkb[grund]" rows="3">' . esc_textarea( isset( $data['grund'] ) ? $data['grund'] : '' ) . '</textarea></p>';
	$out .= bfsgkb_field( 'name', 'Ihr Name (Pflicht)', $data, $errors, 'text', 'name', true );
	$out .= bfsgkb_field( 'vertrag', 'Welcher Vertrag? Vertragsnummer oder Bezeichnung (Pflicht)', $data, $errors, 'text', 'off', true );
	$out .= bfsgkb_field( 'kunde', 'Kundennummer oder Anschrift, damit wir Sie zuordnen können (freiwillig)', $data, $errors );
	$out .= bfsgkb_field( 'ende', 'Kündigen zum (freiwillig, TT.MM.JJJJ, leer = nächstmöglicher Zeitpunkt)', $data, $errors );
	$out .= bfsgkb_field( 'email', 'E-Mail für die Kündigungsbestätigung (Pflicht)', $data, $errors, 'email', 'email', true );
	$out .= '<div hidden><label for="bfsgkb-website">Bitte leer lassen</label><input id="bfsgkb-website" name="bfsgkb[website]" tabindex="-1" autocomplete="off"></div>';
	return $out . '<p><button type="submit" id="bfsgkb-senden" class="wp-element-button">jetzt kündigen</button></p></form></div>';
}
add_shortcode( 'bfsg_kuendigung', 'bfsgkb_shortcode' );

/* ---------- Link „Verträge hier kündigen“ ---------- */

function bfsgkb_link() {
	$url = bfsgkb_page_url();
	return '' === $url ? '' : '<a class="bfsgkb-link" href="' . esc_url( $url ) . '">Verträge hier kündigen</a>';
}
add_shortcode( 'bfsg_kuendigung_link', 'bfsgkb_link' );

add_action(
	'wp_footer',
	function () {
		if ( bfsgkb_settings()['footer'] && '' !== bfsgkb_page_url() ) {
			echo '<div class="bfsgkb-footer" lang="de" style="text-align:center;padding:12px 16px">' . wp_kses_post( bfsgkb_link() ) . '</div>';
		}
	},
	5
);

require_once __DIR__ . '/verwaltung.php';

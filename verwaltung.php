<?php
/**
 * Backend: Einstellungen, Liste, Einzelansicht, Datenschutz-Werkzeuge.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'bfsgkb',
			BFSGKB_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => function ( $in ) {
					$in    = is_array( $in ) ? $in : array();
					$email = isset( $in['email'] ) ? sanitize_email( $in['email'] ) : '';
					return array(
						'company' => isset( $in['company'] ) ? sanitize_text_field( $in['company'] ) : '',
						'email'   => is_email( $email ) ? $email : '',
						'page'    => isset( $in['page'] ) ? absint( $in['page'] ) : 0,
						'footer'  => empty( $in['footer'] ) ? 0 : 1,
					);
				},
			)
		);
		if ( function_exists( 'wp_add_privacy_policy_content' ) ) {
			wp_add_privacy_policy_content(
				'BFSG-Radar Kündigungsbutton',
				'<p>Wenn Sie einen Vertrag über unser Kündigungsformular kündigen, speichern wir Ihre Angaben (Name, Vertrag, Art und Zeitpunkt der Kündigung, E-Mail-Adresse und freiwillige Angaben) mit Datum und Uhrzeit, um die Kündigung zu bearbeiten und ihren Eingang zu bestätigen. Zum Schutz vor Missbrauch wird ein Hash Ihrer IP-Adresse für eine Stunde gespeichert.</p>'
			);
		}
	}
);

add_action(
	'admin_menu',
	function () {
		add_submenu_page( 'edit.php?post_type=' . BFSGKB_TYPE, 'Kündigungsbutton: Einstellungen', 'Einstellungen', 'manage_options', 'bfsgkb', 'bfsgkb_settings_page' );
	}
);

function bfsgkb_settings_url() {
	return admin_url( 'edit.php?post_type=' . BFSGKB_TYPE . '&page=bfsgkb' );
}

add_filter(
	'plugin_action_links_' . plugin_basename( __DIR__ . '/bfsg-radar-kuendigungsbutton.php' ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( bfsgkb_settings_url() ) . '">Einstellungen</a>' );
		return $links;
	}
);

/* Seite mit dem Formular per Klick anlegen. */
add_action(
	'admin_post_bfsgkb_seite',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Keine Berechtigung.' );
		}
		check_admin_referer( 'bfsgkb_seite' );
		if ( '' === bfsgkb_page_url() ) {
			$id = wp_insert_post(
				array(
					'post_type'      => 'page',
					'post_status'    => 'publish',
					'post_title'     => 'Verträge hier kündigen',
					'post_name'      => 'kuendigen',
					'post_content'   => "<!-- wp:shortcode -->\n[bfsg_kuendigung]\n<!-- /wp:shortcode -->",
					'comment_status' => 'closed',
				)
			);
			if ( $id && ! is_wp_error( $id ) ) {
				$saved         = get_option( BFSGKB_OPTION, array() );
				$saved         = is_array( $saved ) ? $saved : array();
				$saved['page'] = $id;
				update_option( BFSGKB_OPTION, wp_parse_args( $saved, array( 'footer' => 1 ) ) );
			}
		}
		wp_safe_redirect( bfsgkb_settings_url() );
		exit;
	}
);

function bfsgkb_settings_page() {
	$s   = bfsgkb_settings();
	$url = bfsgkb_page_url();
	?>
	<div class="wrap" lang="de">
		<h1>Kündigungsbutton nach § 312k BGB</h1>
		<?php settings_errors(); ?>
		<?php if ( '' === $url ) : ?>
			<div class="notice notice-warning inline"><p>Es gibt noch keine Kündigungsseite. Solange erscheint weder Formular noch Link.</p></div>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="bfsgkb_seite">
				<?php wp_nonce_field( 'bfsgkb_seite' ); ?>
				<?php submit_button( 'Kündigungsseite anlegen und verlinken', 'primary', 'bfsgkb-anlegen' ); ?>
			</form>
		<?php else : ?>
			<p>Die Kündigungsseite ist aktiv: <a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $url ); ?></a></p>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'bfsgkb' ); ?>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><label for="bfsgkb-company">Name Ihres Unternehmens</label></th>
					<td><input class="regular-text" type="text" id="bfsgkb-company" name="<?php echo esc_attr( BFSGKB_OPTION ); ?>[company]" value="<?php echo esc_attr( $s['company'] ); ?>"></td></tr>
				<tr><th scope="row"><label for="bfsgkb-email">Kündigungen melden an</label></th>
					<td><input class="regular-text" type="email" id="bfsgkb-email" name="<?php echo esc_attr( BFSGKB_OPTION ); ?>[email]" value="<?php echo esc_attr( $s['email'] ); ?>"></td></tr>
				<tr><th scope="row"><label for="bfsgkb-page">Kündigungsseite</label></th>
					<td>
					<?php
					wp_dropdown_pages(
						array(
							'name'              => esc_attr( BFSGKB_OPTION . '[page]' ),
							'id'                => 'bfsgkb-page',
							'selected'          => (int) $s['page'],
							'show_option_none'  => '– keine –',
							'option_none_value' => 0,
						)
					);
					?>
					<p class="description">Die Seite muss den Shortcode <code>[bfsg_kuendigung]</code> enthalten.</p></td></tr>
				<tr><th scope="row">Link im Footer</th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( BFSGKB_OPTION ); ?>[footer]" value="1" <?php checked( $s['footer'], 1 ); ?>> „Verträge hier kündigen“ am Ende jeder Seite anzeigen</label>
					<p class="description">Alternativ setzen Sie den Link selbst mit <code>[bfsg_kuendigung_link]</code> oder als Menüpunkt. Er muss ständig verfügbar, unmittelbar und leicht zugänglich sein.</p></td></tr>
			</table>
			<?php submit_button( 'Speichern' ); ?>
		</form>
		<h2>Nach der Einrichtung</h2>
		<ol>
			<li>Schicken Sie eine Testkündigung an Ihre eigene Adresse und prüfen Sie, ob beide Mails ankommen. Kommen sie nicht an, hilft meist ein SMTP-Plugin.</li>
			<li>Schreiben Sie auf die Kündigungsseite keine Angebote zum Bleiben. Der Bundesgerichtshof hat das am 16.07.2026 untersagt (I ZR 200/25).</li>
			<li>Prüfen Sie, dass auch Menü und Footer der Kündigungsseite ohne Anmeldung erreichbar sind.</li>
		</ol>
		<p>Verkaufen Sie auch per Fernabsatz an Verbraucher, brauchen Sie zusätzlich einen Widerrufsbutton (§ 356a BGB). Beide Buttons prüft unser kostenloser <a href="https://bfsgradar.de/tools/kuendigungsbutton-pruefen" target="_blank" rel="noopener">Kündigungsbutton-Prüfer (neues Fenster)</a>. Dieses Plugin ist eine technische Hilfe und keine Rechtsberatung.</p>
	</div>
	<?php
}

/* ---------- Liste und Einzelansicht ---------- */

add_filter(
	'manage_' . BFSGKB_TYPE . '_posts_columns',
	function () {
		return array(
			'cb'             => '<input type="checkbox">',
			'title'          => 'Name und Vertrag',
			'bfsgkb_eingang' => 'Eingegangen',
			'bfsgkb_mail'    => 'Bestätigung',
		);
	}
);

function bfsgkb_mail_status( $id ) {
	if ( get_post_meta( $id, '_bfsgkb_bestaetigt', true ) ) {
		return 'an den Mailserver übergeben';
	}
	return get_post_meta( $id, '_bfsgkb_verdacht', true ) ? 'nicht verschickt (Spamverdacht), bitte prüfen' : 'nicht verschickt, bitte selbst bestätigen';
}

function bfsgkb_received( $id ) {
	$iso = (string) get_post_meta( $id, '_bfsgkb_eingang', true );
	$t   = '' !== $iso ? date_create_immutable( $iso ) : false;
	return $t ? $t->setTimezone( new DateTimeZone( 'Europe/Berlin' ) )->format( 'd.m.Y, H:i' ) . ' Uhr' : '–';
}

add_action(
	'manage_' . BFSGKB_TYPE . '_posts_custom_column',
	function ( $column, $id ) {
		if ( 'bfsgkb_eingang' === $column ) {
			echo esc_html( bfsgkb_received( $id ) );
		} elseif ( 'bfsgkb_mail' === $column ) {
			echo esc_html( bfsgkb_mail_status( $id ) );
		}
	},
	10,
	2
);

/* Nur ansehen: kein Speichern, kein QuickEdit, damit der Nachweis unverändert bleibt. */
add_filter(
	'post_row_actions',
	function ( $actions, $post ) {
		if ( BFSGKB_TYPE === $post->post_type ) {
			unset( $actions['inline hide-if-no-js'], $actions['view'] );
		}
		return $actions;
	},
	10,
	2
);
add_filter(
	'bulk_actions-edit-' . BFSGKB_TYPE,
	function ( $actions ) {
		unset( $actions['edit'] );
		return $actions;
	}
);
add_action(
	'add_meta_boxes_' . BFSGKB_TYPE,
	function () {
		remove_meta_box( 'submitdiv', BFSGKB_TYPE, 'side' );
		remove_meta_box( 'slugdiv', BFSGKB_TYPE, 'normal' );
		remove_post_type_support( BFSGKB_TYPE, 'title' );
		add_meta_box( 'bfsgkb-text', 'Kündigungserklärung', 'bfsgkb_box', BFSGKB_TYPE, 'normal', 'high' );
	}
);

function bfsgkb_box( $post ) {
	echo '<p><strong>Eingegangen:</strong> ' . esc_html( bfsgkb_received( $post->ID ) ) . '<br><strong>Bestätigung:</strong> ' . esc_html( bfsgkb_mail_status( $post->ID ) ) . '</p>';
	echo '<p style="white-space:pre-line;overflow-wrap:anywhere">' . esc_html( $post->post_content ) . '</p>';
	$trash = get_delete_post_link( $post->ID );
	if ( $trash ) {
		echo '<p><a href="' . esc_url( $trash ) . '">In den Papierkorb verschieben</a></p>';
	}
}

/* ---------- Datenschutz: Export und Löschung über „Werkzeuge“ ---------- */

function bfsgkb_by_email( $email, $page ) {
	return get_posts(
		array(
			'post_type'      => BFSGKB_TYPE,
			'post_status'    => array( 'private', 'trash' ),
			'posts_per_page' => 50,
			'paged'          => $page,
			'orderby'        => 'ID',
			'order'          => 'ASC',
			'meta_key'       => '_bfsgkb_email', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $email, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
}

add_filter(
	'wp_privacy_personal_data_exporters',
	function ( $exporters ) {
		$exporters['bfsgkb'] = array(
			'exporter_friendly_name' => 'Kündigungen',
			'callback'               => function ( $email, $page = 1 ) {
				$posts = bfsgkb_by_email( $email, $page );
				$items = array();
				foreach ( $posts as $p ) {
					$items[] = array(
						'group_id'    => 'bfsgkb',
						'group_label' => 'Kündigungen',
						'item_id'     => 'bfsgkb-' . $p->ID,
						'data'        => array(
							array(
								'name'  => 'Kündigungserklärung',
								'value' => $p->post_content,
							),
						),
					);
				}
				return array(
					'data' => $items,
					'done' => count( $posts ) < 50,
				);
			},
		);
		return $exporters;
	}
);

/* Kündigungen sind Nachweise mit Aufbewahrungsinteresse. Das Plugin löscht sie nicht automatisch, sondern weist darauf hin. */
add_filter(
	'wp_privacy_personal_data_erasers',
	function ( $erasers ) {
		$erasers['bfsgkb'] = array(
			'eraser_friendly_name' => 'Kündigungen',
			'callback'             => function ( $email, $page = 1 ) {
				$found = count( bfsgkb_by_email( $email, $page ) );
				return array(
					'items_removed'  => false,
					'items_retained' => $found > 0,
					'messages'       => $found ? array( 'Kündigungen bleiben als Nachweis gespeichert. Bitte prüfen Sie Ihre Aufbewahrungsfrist und löschen Sie sie danach unter „Kündigungen“ selbst.' ) : array(),
					'done'           => $found < 50,
				);
			},
		);
		return $erasers;
	}
);

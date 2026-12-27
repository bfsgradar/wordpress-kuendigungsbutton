<?php
// Entfernt nur die Einstellungen. Eingegangene Kündigungen sind Nachweise und bleiben in der Datenbank.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'bfsgkb_settings' );

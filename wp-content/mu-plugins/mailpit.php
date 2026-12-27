<?php
// Desenvolvimento local: envia todo e-mail do WordPress para o Mailpit.
// MAILPIT_HOST vem do compose.yaml; sem ela (produção), não faz nada.
if ( getenv( 'MAILPIT_HOST' ) ) {
	add_action( 'phpmailer_init', function ( $phpmailer ) {
		$phpmailer->isSMTP();
		$phpmailer->Host = getenv( 'MAILPIT_HOST' );
		$phpmailer->Port = 1025;
	}, PHP_INT_MAX );

	// O remetente padrão em localhost (wordpress@localhost) é recusado pelo PHPMailer.
	add_filter( 'wp_mail_from', function ( $from ) {
		return 'wordpress@localhost' === $from ? 'wordpress@example.com' : $from;
	} );
}

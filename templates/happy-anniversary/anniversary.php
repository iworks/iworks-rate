<?php
defined( 'ABSPATH' ) || exit; // Exit if accessed directly
/**
 * Notice displayed in admin panel.
 */
?>
<div class="notice notice-success is-dismissible notice-iworks-rate"
	data-action="hide-anniversary"
	data-slug="<?php echo esc_attr( $args['slug'] ); ?>"
	data-id="<?php echo esc_attr( $args['plugin_id'] ); ?>"
	data-ajax-url="<?php echo esc_url( $args['ajax_url'] ); ?>"
	data-nonce="<?php echo esc_attr( wp_create_nonce( 'iworks-rate' ) ); ?>"
>
	<div class="<?php echo esc_attr( implode( ' ', $args['classes'] ) ); ?>">
		<h4><?php
		if ( ! empty( $args['logo'] ) ) {
			printf( '<span class="iworks-rate-logo" style="background-image:url(%s)"></span>', esc_url( $args['logo'] ) ); }
		?><span><?php printf( '<strong>%s</strong>', esc_html( $args['title'] ) ); ?></span></h4>
		<p style="margin-top: 1em; font-size: 1.5em;"><strong><?php esc_html_e( '🎉 Happy Anniversary! 🎉', 'IWORKS_RATE_TEXTDOMAIN' ); ?></strong></p>
<?php
echo wp_kses_post( wpautop( esc_html__( 'Wow, it has already been a whole year since you started to use our plugin. Thank you so much for being part of our journey! We truly appreciate your support and hope the plugin has made your work easier and more enjoyable.', 'IWORKS_RATE_TEXTDOMAIN' ) ) );
echo wp_kses_post( wpautop( esc_html__( 'If our plugin helps you and you want to support its development, buy us a coffee. Every donation keeps the updates and new features coming.', 'IWORKS_RATE_TEXTDOMAIN' ) ) );
echo wp_kses_post( wpautop( '<a class="button" href="' . esc_url( add_query_arg( 'utm_campaign', 'happy-anniversary', $args['donate_url'] ) ) . '">' . esc_html__( '☕ Buy Me a Coffee', 'IWORKS_RATE_TEXTDOMAIN' ) . '</a>' ) );
echo wp_kses_post( wpautop( esc_html__( 'Thank you for your support.', 'IWORKS_RATE_TEXTDOMAIN' ) ) );
echo wp_kses_post(
	sprintf(
		'%s<br>%s<br>%s',
		esc_html__( 'With gratitude', 'IWORKS_RATE_TEXTDOMAIN' ),
		sprintf(
			'<a target="_blank" href="%s">%s</a>',
			esc_url( 'https://profiles.wordpress.org/iworks/' ),
			esc_html__( 'Marcin Pietrzak', 'IWORKS_RATE_TEXTDOMAIN' )
		),
		esc_html__( 'Plugin Author', 'IWORKS_RATE_TEXTDOMAIN' )
	)
);
?>
</div>
</div>

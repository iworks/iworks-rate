<?php defined( 'ABSPATH' ) || exit; // Exit if accessed directly ?>
<p><?php echo wp_kses_post( __( 'Working on this plugin and answering support threads takes many hours. If the plugin saves you time, buy me a coffee. Every donation lets me spend more time on it. Thank you!', 'IWORKS_RATE_TEXTDOMAIN' ) ); ?></p>
 <p class="iworks-rate-center"><a href="<?php echo esc_url( add_query_arg( array( 'utm_source' => $args['slug'], 'utm_medium' => 'widget-donate' ), 'https://ko-fi.com/iworks/' ) ); ?>" target="_blank" class="iworks-rate-button iworks-rate-button--blue dashicons-heart"><?php echo esc_html( __( 'Provide me a coffee', 'IWORKS_RATE_TEXTDOMAIN' ) ); ?></a></p>


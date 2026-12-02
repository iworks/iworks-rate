<?php defined( 'ABSPATH' ) || exit; // Exit if accessed directly ?>
<p><?php echo wp_kses_post( __( 'However, working on plugins and technical support requires many hours of work. If you want to appreciate it, you can provide me a coffee.', 'IWORKS_RATE_TEXTDOMAIN' ) ); ?></p>
<p><?php echo wp_kses_post( __( 'If every plugin user did it, I could devote myself fully to working on this plugin. Thanks everyone!', 'IWORKS_RATE_TEXTDOMAIN' ) ); ?></p>
 <p class="iworks-rate-center"><a href="<?php echo esc_url( add_query_arg( array( 'utm_source' => $args['slug'], 'utm_medium' => 'widget-donate' ), 'https://ko-fi.com/iworks/' ) ); ?>" target="_blank" class="iworks-rate-button iworks-rate-button--blue dashicons-heart"><?php echo esc_html( __( 'Provide me a coffee', 'IWORKS_RATE_TEXTDOMAIN' ) ); ?></a></p>


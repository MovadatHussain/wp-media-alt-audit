<?php
/**
 * Plugin Name: Media Alt Audit
 * Description: Find images with missing alternative text in the media library.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */
defined( 'ABSPATH' ) || exit;

if ( defined( 'WP_CLI' ) && WP_CLI ) {
    WP_CLI::add_command( 'media-alt-audit', function () {
        $page = 1;
        do {
            $images = get_posts( array(
                'post_type' => 'attachment', 'post_status' => 'inherit', 'post_mime_type' => 'image',
                'posts_per_page' => 100, 'paged' => $page++, 'orderby' => 'ID', 'order' => 'ASC',
            ) );
            foreach ( $images as $image ) {
                if ( '' === trim( (string) get_post_meta( $image->ID, '_wp_attachment_image_alt', true ) ) ) {
                    WP_CLI::line( $image->ID . "\t" . preg_replace( '/\s+/u', ' ', $image->post_title ) );
                }
            }
        } while ( 100 === count( $images ) );
    } );
}

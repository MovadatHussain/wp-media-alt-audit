<?php
defined( 'WP_CLI' ) && WP_CLI || exit;
if ( ! ( WP_CLI::has_command( 'media-alt-audit' ) ) ) {
    WP_CLI::error( 'Unexpected plugin behaviour.' );
}
WP_CLI::success( 'Smoke check passed.' );

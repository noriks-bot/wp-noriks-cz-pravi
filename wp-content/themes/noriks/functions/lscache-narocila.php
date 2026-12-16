<?php
/**
 * LiteSpeed Cache: naročila ne praznijo cache. [lscache-narocila 2026-12-16]
 *
 * LiteSpeed na dogodku wp_update_comment_count kliče purge_post(). Ko WooCommerce naročilu doda opombo
 * (oddaja, plačilo, sprememba statusa), to izprazni domačo stran in VSE strani (landinge) – ob vsakem nakupu.
 * Tu dogodek prevzamemo sami: za naročila ne praznimo ničesar, za vse ostalo (npr. ocene izdelkov) kot prej.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_filter( 'litespeed_purge_post_events', function ( $events ) {
    return array_values( array_diff( (array) $events, array( 'wp_update_comment_count' ) ) );
} );

add_action( 'wp_update_comment_count', function ( $post_id ) {
    $tip = get_post_type( $post_id );
    if ( ! $tip || strpos( $tip, 'shop_order' ) === 0 ) {
        return;
    }
    if ( class_exists( '\LiteSpeed\Purge' ) ) {
        \LiteSpeed\Purge::cls()->purge_post( $post_id );
    }
} );

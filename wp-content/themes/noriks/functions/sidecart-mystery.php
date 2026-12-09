<?php
/**
 * Stranska kosarica: predlagani izdelki (vticnik Side Cart, nastavitev "Custom Product IDS").
 *
 * 9. 12. 2026 (Dejan): "1x Mystery majica" ven; prve so "2x sive bokserice", za njimi "2x Mystery majica".
 * (18. 11. 2026 je bila tu enkratna dopolnitev, ki je pred 2x Mystery vstavila 1x Mystery — ni vec v rabi.)
 *
 * 1) Enkratna ureditev seznama: bokserice, 2x Mystery, nato morebitni drugi ID-ji s seznama; 1x Mystery odpade.
 *    Izvede se enkrat (zastavica noriks_sc_bokserice_2x) in samo, ce oba izdelka na trgu obstajata —
 *    potem se seznam ureja v adminu kot doslej (Side Cart > Suggested Products).
 * 2) Vrstni red: vticnik predloge sicer izpise v NAKLJUCNEM vrstnem redu (orderby rand); tu velja vrstni red seznama.
 */
add_action( 'init', function () {
    if ( get_option( 'noriks_sc_bokserice_2x' ) || ! function_exists( 'wc_get_product_id_by_sku' ) ) { return; }
    $box = (int) wc_get_product_id_by_sku( 'NORIKS-BOXERS-GRAY-2X-UPSELL' );
    $m2  = (int) wc_get_product_id_by_sku( 'NORIKS-MYSTERY-SHIRT-2X' );
    $m1  = (int) wc_get_product_id_by_sku( 'NORIKS-MYSTERY-SHIRT-1X' );
    if ( ! $box || ! $m2 ) { return; }                       // izdelka (se) ni: poskusi ob naslednjem obisku
    $o = get_option( 'xoo-wsc-gl-options' );
    if ( ! is_array( $o ) ) { return; }
    $ids    = array_values( array_filter( array_map( 'absint', explode( ',', (string) ( isset( $o['scsp-ids'] ) ? $o['scsp-ids'] : '' ) ) ) ) );
    $ostali = array_values( array_diff( $ids, array( $box, $m2, $m1 ) ) );
    $novi   = array_merge( array( $box, $m2 ), $ostali );
    $o['scsp-ids'] = implode( ',', $novi );
    if ( (int) ( isset( $o['scsp-count'] ) ? $o['scsp-count'] : 0 ) < count( $novi ) ) { $o['scsp-count'] = count( $novi ); }
    update_option( 'xoo-wsc-gl-options', $o );
    update_option( 'noriks_sc_mystery_1x', 1 );              // stara dopolnitev (1x pred 2x) je s tem zakljucena
    update_option( 'noriks_sc_bokserice_2x', 1 );
}, 30 );

add_filter( 'xoo_wsc_suggested_product_args', function ( $args ) {
    if ( is_array( $args ) && ! empty( $args['post__in'] ) ) { $args['orderby'] = 'post__in'; }
    return $args;
} );

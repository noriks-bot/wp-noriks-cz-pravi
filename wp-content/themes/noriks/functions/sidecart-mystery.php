<?php
/**
 * Stranska kosarica: predlagani izdelki (vticnik Side Cart, nastavitev "Custom Product IDS").
 *
 * 22. 12. 2026 (Dejan): tri ponudbe v tem vrstnem redu —
 *   1. 2x sive bokserice (NORIKS-BOXERS-GRAY-2X-UPSELL)
 *   2. 4x bokserice mesanih barv: crna, siva, plava, zelena — brez rdece (NORIKS-BOX-MIX-4-PACK-UPSELL)
 *   3. 2x Mystery majica (NORIKS-MYSTERY-SHIRT-2X)
 * 1x Mystery majica odpade. (18. 11. je bila tu dopolnitev 1x pred 2x; 9. 12. bokserice + 2x, razveljavljeno.)
 *
 * 1) Enkratna ureditev seznama (zastavica noriks_sc_bokserice_v2), samo ce vsi trije izdelki na trgu obstajajo —
 *    potem se seznam ureja v adminu kot doslej (Side Cart > Suggested Products).
 * 2) Vrstni red: vticnik predloge sicer izpise v NAKLJUCNEM vrstnem redu (orderby rand); tu velja vrstni red seznama.
 * 3) Postavka 4x mesanih bokseric dobi barve po kosih (1..4 = "Barva - Velikost"), kot orto ponudba,
 *    da skladisce in Metakocka vidita, katere barve gredo v paket.
 */

/** Barve 4x mesanega paketa, v jeziku trga (vrstni red = vrstni red kosov na sliki). */
function noriks_sc_mix4_barve() {
    return array( 'Černá', 'Šedá', 'Modrá', 'Zelená' );
}

add_action( 'init', function () {
    if ( get_option( 'noriks_sc_bokserice_v2' ) || ! function_exists( 'wc_get_product_id_by_sku' ) ) { return; }
    $box = (int) wc_get_product_id_by_sku( 'NORIKS-BOXERS-GRAY-2X-UPSELL' );
    $mix = (int) wc_get_product_id_by_sku( 'NORIKS-BOX-MIX-4-PACK-UPSELL' );
    $m2  = (int) wc_get_product_id_by_sku( 'NORIKS-MYSTERY-SHIRT-2X' );
    $m1  = (int) wc_get_product_id_by_sku( 'NORIKS-MYSTERY-SHIRT-1X' );
    if ( ! $box || ! $mix || ! $m2 ) { return; }             // izdelka (se) ni: poskusi ob naslednjem obisku
    $o = get_option( 'xoo-wsc-gl-options' );
    if ( ! is_array( $o ) ) { return; }
    $ids    = array_values( array_filter( array_map( 'absint', explode( ',', (string) ( isset( $o['scsp-ids'] ) ? $o['scsp-ids'] : '' ) ) ) ) );
    $ostali = array_values( array_diff( $ids, array( $box, $mix, $m2, $m1 ) ) );
    $novi   = array_merge( array( $box, $mix, $m2 ), $ostali );
    $o['scsp-ids'] = implode( ',', $novi );
    if ( (int) ( isset( $o['scsp-count'] ) ? $o['scsp-count'] : 0 ) < count( $novi ) ) { $o['scsp-count'] = count( $novi ); }
    update_option( 'xoo-wsc-gl-options', $o );
    update_option( 'noriks_sc_mystery_1x', 1 );              // stara dopolnitev (1x pred 2x) ne sme vec vstaviti 1x
    update_option( 'noriks_sc_bokserice_2x', 1 );
    update_option( 'noriks_sc_bokserice_v2', 1 );
}, 30 );

add_filter( 'xoo_wsc_suggested_product_args', function ( $args ) {
    if ( is_array( $args ) && ! empty( $args['post__in'] ) ) { $args['orderby'] = 'post__in'; }
    return $args;
} );

add_action( 'woocommerce_checkout_create_order_line_item', function ( $item, $cart_item_key, $values, $order ) {
    $p = $item->get_product();
    if ( ! $p ) { return; }
    $stars = $p->get_parent_id() ? wc_get_product( $p->get_parent_id() ) : $p;
    if ( ! $stars || strtoupper( (string) $stars->get_sku() ) !== 'NORIKS-BOX-MIX-4-PACK-UPSELL' ) { return; }
    $vel = '';
    foreach ( (array) $p->get_attributes() as $v ) { if ( is_string( $v ) && $v !== '' ) { $vel = $v; break; } }
    $barve = noriks_sc_mix4_barve();
    foreach ( $barve as $i => $b ) {
        $item->add_meta_data( (string) ( $i + 1 ), trim( $b . ( $vel !== '' ? ' - ' . strtoupper( $vel ) : '' ) ), true );
    }
    $item->add_meta_data( '_bundle_pairs', count( $barve ), true );
    $item->add_meta_data( '_noriks_upsell_pieces', count( $barve ), true );
    $item->add_meta_data( '_noriks_upsell_sku', 'NORIKS-BOX-MIX-4-PACK-UPSELL', true );
}, 20, 4 );

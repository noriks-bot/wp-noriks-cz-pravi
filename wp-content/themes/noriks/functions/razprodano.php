<?php
/**
 * Razprodane velikosti navadnih majic (7. 12. 2026, Dejan: »nobene navadne majice L nimamo več na zalogi«).
 *
 * Pravilo: izbira velikosti ostane VIDNA (z oznako »vyprodáno«); ko jo kupec izbere, se izpiše sporočilo
 * in izdelka ni mogoče dodati v košarico.
 *
 * ENO MESTO ZA VKLOP/IZKLOP: noriks_rv_velikosti(). Ko L spet pride na zalogo, vrni prazen seznam
 * (array()) IN prek API-ja vrni različicam L status »na zalogi« — nič drugega ni treba spreminjati.
 *
 * Kje velja:
 *  1) Navadni variabilni izdelki (posamezne majice, paketi majic, kompleti majice + bokserice):
 *     stanje pride iz zaloge različice v WooCommerce (stock_status = outofstock, nastavljeno prek API-ja).
 *     Tema razprodano velikost že zasivi (functions.php, gumbi .variation-button); tu se doda sporočilo ob kliku.
 *  2) Izdelki z izbirnikom ponudb (vtičnik orto-product; enostavni izdelki brez različic):
 *     pravilo po SKU-ju (enak na vseh trgih) — noriks_rv_pravilo(). Oznaka in blokada sta v tej datoteki
 *     (skripta v nogi strani + preverjanje na strežniku), vtičnika ni treba spreminjati.
 *  3) Black Friday / Cyber Monday / božične strani (functions/black-friday.php, page-black-friday.php):
 *     noriks_rv_za_kartico() označi razprodane vrednosti, stran jih izpiše in blokira.
 *  4) Ponudba po nakupu (functions/thankyou_offers.php, woocommerce/checkout/thankyou.php):
 *     noriks_rv_razprodane_izdelka() — velikost je v izbirniku vidna, a je ni mogoče izbrati.
 *
 * @package noriks
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Razprodane velikosti navadnih majic. Prazen seznam = vse izklopljeno. */
function noriks_rv_velikosti() {
	static $v = null;
	if ( $v === null ) {
		$v = array_values( array_filter( array_map( 'strval', (array) apply_filters( 'noriks_rv_velikosti', array( 'L', 'M' ) ) ) ) );
	}
	return $v;
}

/** Besedila (jezik trga). {V} = velikost. */
function noriks_rv_besedila() {
	return array(
		'oznaka'    => 'vyprodáno',
		'sporocilo' => 'Velikost {V} momentálně není skladem. Vyberte si jinou velikost.',
	);
}

function noriks_rv_sporocilo( $velikost ) {
	$b = noriks_rv_besedila();
	return str_replace( '{V}', (string) $velikost, $b['sporocilo'] );
}

/** Napis možnosti v izbirniku: "L – vyprodáno". */
function noriks_rv_napis( $napis ) {
	$b = noriks_rv_besedila();
	return trim( (string) $napis ) . ' – ' . $b['oznaka'];
}

/** Je ta vrednost razprodana velikost majice? */
function noriks_rv_je( $vrednost ) {
	$v = strtoupper( trim( (string) $vrednost ) );
	if ( $v === '' ) { return false; }
	foreach ( noriks_rv_velikosti() as $x ) { if ( strtoupper( $x ) === $v ) { return true; } }
	return false;
}

/**
 * Izdelki z izbirnikom ponudb (vtičnik): kateri velikostni atributi so NAVADNE MAJICE.
 *   'vse'  — vsi velikostni atributi (ponudbe samih majic; starter z 2 majicama)
 *   'prva' — samo prvi velikostni atribut (majice + bokserice: majica je vedno prva)
 *   false  — izdelek nima navadnih majic
 * SKU-ji so enaki na vseh trgih.
 */
function noriks_rv_pravilo( $product ) {
	if ( ! noriks_rv_velikosti() ) { return false; }
	$p = is_numeric( $product ) ? wc_get_product( $product ) : $product;
	if ( ! $p || ! is_object( $p ) ) { return false; }
	$sku = strtoupper( (string) $p->get_sku() );
	$pr  = false;
	if ( $sku === 'NORIKS-STARTER-ORTO-3' ) {                                   // 2 bokserici
		$pr = false;
	} elseif ( $sku === 'NORIKS-STARTER-ORTO-1' || strpos( $sku, 'NORIKS-SHIRTS-' ) === 0 ) {   // same majice
		$pr = 'vse';
	} elseif ( strpos( $sku, 'NORIKS-ORTO-SHBOX' ) === 0 || strpos( $sku, 'NORIKS-ORTO-SHGIFTS' ) === 0 || strpos( $sku, 'NORIKS-STARTER-ORTO' ) === 0 ) {   // tudi -SHBOX-1 (HU)
		$pr = 'prva';
	}
	return apply_filters( 'noriks_rv_pravilo', $pr, $p );
}

/** Ključi velikostnih atributov izdelka po vrsti (ključ = sanitize_title imena, kot ga uporablja vtičnik). */
function noriks_rv_velikostni_atributi( $p ) {
	$out = array();
	foreach ( $p->get_attributes() as $kljuc => $a ) {
		if ( ! is_object( $a ) || $a->is_taxonomy() ) { continue; }
		$opc = array();
		foreach ( (array) $a->get_options() as $x ) { $opc[] = strtoupper( trim( (string) $x ) ); }
		if ( count( array_intersect( $opc, array( 'S', 'M', 'L', 'XL', '2XL', 'XXL', '3XL' ) ) ) >= 3 ) { $out[] = (string) $kljuc; }
	}
	return $out;
}

/** Imena polj (pairs[ponudba][n][<polje>]), ki pri tem izdelku pomenijo velikost navadne majice. */
function noriks_rv_kljuci( $p ) {
	$pr = noriks_rv_pravilo( $p );
	if ( ! $pr ) { return array(); }
	$va = noriks_rv_velikostni_atributi( $p );
	if ( $pr === 'prva' ) { $va = array_slice( $va, 0, 1 ); }
	$k = array( 'majica_size' );                                              // paket z darili (orto-majica-darila)
	foreach ( $va as $x ) { $k[] = 'attribute_' . $x; }
	return $k;
}

/** Oddani obrazec izbirnika ponudb: vrne razprodano velikost majice v IZBRANI ponudbi ali ''. */
function noriks_rv_preveri_post( $product_id ) {
	$p = wc_get_product( $product_id );
	$kljuci = $p ? noriks_rv_kljuci( $p ) : array();
	if ( ! $kljuci || empty( $_POST['pairs'] ) || ! is_array( $_POST['pairs'] ) ) { return ''; }
	$ponudba = isset( $_POST['bundle_option'] ) ? sanitize_text_field( wp_unslash( $_POST['bundle_option'] ) ) : '';
	$pari    = wp_unslash( $_POST['pairs'] );
	$vrste   = ( $ponudba !== '' && isset( $pari[ $ponudba ] ) ) ? array( $pari[ $ponudba ] ) : $pari;
	foreach ( $vrste as $vr ) {
		foreach ( (array) $vr as $par ) {
			foreach ( (array) $par as $k => $v ) {
				if ( is_scalar( $v ) && in_array( (string) $k, $kljuci, true ) && noriks_rv_je( $v ) ) { return trim( (string) $v ); }
			}
		}
	}
	return '';
}

/* Strežnik: tudi če stran pride iz predpomnilnika ali kdo zaobide skripto, razprodana majica ne gre v košarico. */
add_filter( 'woocommerce_add_to_cart_validation', function ( $ok, $product_id ) {
	if ( ! $ok ) { return $ok; }
	$v = noriks_rv_preveri_post( $product_id );
	if ( $v !== '' ) {
		wc_add_notice( noriks_rv_sporocilo( $v ), 'error' );
		return false;
	}
	return $ok;
}, 20, 2 );

/**
 * Variabilni izdelek: vrednosti atributov, za katere NI nobene različice na zalogi.
 * Vrne array( 'attribute_<kljuc>' => array( vrednost, ... ) ).
 */
function noriks_rv_razprodane_variabilnega( $p ) {
	static $pomni = array();
	if ( ! $p || ! $p->is_type( 'variable' ) ) { return array(); }
	$id = $p->get_id();
	if ( isset( $pomni[ $id ] ) ) { return $pomni[ $id ]; }
	$vse = array(); $na_zalogi = array();
	foreach ( $p->get_children() as $vid ) {
		$v = wc_get_product( $vid );
		if ( ! $v || ! $v->exists() || $v->get_status() !== 'publish' ) { continue; }
		$je = $v->is_in_stock() && $v->is_purchasable();
		foreach ( $v->get_variation_attributes() as $kljuc => $vrednost ) {
			$vrednost = (string) $vrednost;
			if ( $vrednost === '' ) { continue; }                             // »katerakoli« vrednost
			$vse[ $kljuc ][ $vrednost ] = true;
			if ( $je ) { $na_zalogi[ $kljuc ][ $vrednost ] = true; }
		}
	}
	$out = array();
	foreach ( $vse as $kljuc => $vrednosti ) {
		foreach ( array_keys( $vrednosti ) as $vrednost ) {
			if ( empty( $na_zalogi[ $kljuc ][ $vrednost ] ) ) { $out[ $kljuc ][] = (string) $vrednost; }
		}
	}
	return $pomni[ $id ] = $out;
}

/** Vse razprodane vrednosti izdelka kot ploščat seznam (za ponudbo po nakupu: velikosti brez zaloge). */
function noriks_rv_razprodane_izdelka( $p ) {
	$p = is_numeric( $p ) ? wc_get_product( $p ) : $p;
	if ( ! $p ) { return array(); }
	$out = array();
	if ( $p->is_type( 'variable' ) ) {
		foreach ( noriks_rv_razprodane_variabilnega( $p ) as $vrednosti ) { foreach ( $vrednosti as $v ) { $out[] = $v; } }
	} elseif ( noriks_rv_pravilo( $p ) ) {
		$out = noriks_rv_velikosti();
	}
	return array_values( array_unique( $out ) );
}

/**
 * Kartica na BF / božični strani: vsakemu izbirniku pripiše razprodane vrednosti ('oos').
 * $attrs = array( array( 'p' => ime polja, 'ime' => napis, 'v' => array( array( vrednost, napis ), ... ) ), ... )
 */
function noriks_rv_za_kartico( $p, $nacin, $attrs ) {
	if ( ! $attrs || ! $p ) { return $attrs; }
	if ( $nacin === 'orto' ) {
		$kljuci = noriks_rv_kljuci( $p );
		if ( ! $kljuci ) { return $attrs; }
		foreach ( $attrs as $i => $a ) {
			if ( ! in_array( (string) $a['p'], $kljuci, true ) ) { continue; }
			$o = array();
			foreach ( (array) $a['v'] as $v ) { if ( noriks_rv_je( $v[0] ) ) { $o[] = (string) $v[0]; } }
			if ( $o ) { $attrs[ $i ]['oos'] = $o; }
		}
	} elseif ( $nacin === 'var' ) {
		$raz = noriks_rv_razprodane_variabilnega( $p );
		if ( ! $raz ) { return $attrs; }
		foreach ( $attrs as $i => $a ) {
			$kljuc = (string) $a['p'];
			if ( empty( $raz[ $kljuc ] ) ) { continue; }
			$o = array();
			foreach ( (array) $a['v'] as $v ) { if ( in_array( (string) $v[0], $raz[ $kljuc ], true ) ) { $o[] = (string) $v[0]; } }
			if ( $o ) { $attrs[ $i ]['oos'] = $o; }
		}
	}
	return $attrs;
}

/* ------------------------------------------------------------------ *
 * Stran izdelka: slog + skripta
 * ------------------------------------------------------------------ */

add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) { return; }
	?>
	<style id="noriks-rv-css">
	.noriks-rv-obv{margin:8px 0 4px;padding:9px 12px;border-radius:6px;background:#fff4f2;border:1px solid #f3b4ab;color:#b42318;font-size:14px;font-weight:600;line-height:1.35;text-align:left;clear:both}
	.noriks-rv-obv.je-utrip{animation:noriksRvUtrip .5s ease 2}
	@keyframes noriksRvUtrip{0%,100%{transform:none}25%{transform:translateX(-3px)}75%{transform:translateX(3px)}}
	.single_add_to_cart_button.noriks-rv-blok{opacity:.45!important;cursor:not-allowed!important}
	.variation-button.disabled{cursor:pointer}
	</style>
	<?php
}, 50 );

/* Izbirnik ponudb (vtičnik): oznaka ob velikosti, sporočilo ob izbiri, blokada gumba. */
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) { return; }
	$id = get_queried_object_id();
	$pr = $id ? noriks_rv_pravilo( $id ) : false;
	if ( ! $pr ) { return; }
	$b   = noriks_rv_besedila();
	$cfg = array(
		'vel'       => array_map( 'strtoupper', noriks_rv_velikosti() ),
		'skupine'   => $pr,
		'kljuci'    => noriks_rv_kljuci( wc_get_product( $id ) ),
		'oznaka'    => $b['oznaka'],
		'sporocilo' => $b['sporocilo'],
	);
	?>
	<script id="noriks-rv-js">
	(function () {
		var C = <?php echo wp_json_encode( $cfg ); ?>;
		function zazeni() {
			var box = document.getElementById('bundle-selector');
			if (!box || box.getAttribute('data-rv')) { return; }
			box.setAttribute('data-rv', '1');
			function jeRazp(v) { return C.vel.indexOf(String(v == null ? '' : v).trim().toUpperCase()) > -1; }
			// majica = izbirnik, katerega ime se konca z enim od polj majic: pairs[ponudba][n][<polje>]
			function jeMajica(s) {
				var ime = s.getAttribute('name') || '';
				for (var i = 0; i < (C.kljuci || []).length; i++) { if (ime.slice(-(C.kljuci[i].length + 2)) === '[' + C.kljuci[i] + ']') { return true; } }
				return false;
			}
			// seznam po meri (vticnik .gck-dd): razprodana moznost je siva, kot na bozicnih straneh
			function posivi() {
				box.querySelectorAll('.gck-dd [role="option"]').forEach(function (o) {
					if (o.getAttribute('data-rv')) { return; }
					var t = (o.textContent || '').trim();
					if (t.slice(-C.oznaka.length) === C.oznaka && t.indexOf('\u2013') > -1) {
						o.setAttribute('data-rv', '1');
						o.style.setProperty('color', '#9aa0a6', 'important');
						o.style.setProperty('font-weight', '500', 'important');
					}
				});
			}
			function oznaci() {
				box.querySelectorAll('select.gck-size-select').forEach(function (s) {
					if (!jeMajica(s)) { return; }
					s.setAttribute('data-rv', '1');
					Array.prototype.forEach.call(s.options, function (o) {
						if (jeRazp(o.value) && !o.getAttribute('data-rv')) {
							o.setAttribute('data-rv', '1');
							o.textContent = o.textContent.trim() + ' – ' + C.oznaka;
						}
					});
				});
				posivi();
			}
			function gumbi() { return document.querySelectorAll('form.cart .single_add_to_cart_button, .single_add_to_cart_button'); }
			function stanje() {
				var slab = null;
				box.querySelectorAll('.bundle-pairs:not(.hidden) select.gck-size-select[data-rv]').forEach(function (s) {
					if (!slab && jeRazp(s.value)) { slab = s; }
				});
				var n = document.getElementById('noriks-rv-obv');
				if (slab) {
					if (!n) { n = document.createElement('div'); n.id = 'noriks-rv-obv'; n.className = 'noriks-rv-obv'; n.setAttribute('role', 'alert'); }
					n.textContent = C.sporocilo.replace('{V}', slab.value);
					var kam = slab.closest('.bundle-pairs') || box;
					if (n.parentNode !== kam) { kam.appendChild(n); }
				} else if (n && n.parentNode) {
					n.parentNode.removeChild(n);
				}
				gumbi().forEach(function (g) { g.classList.toggle('noriks-rv-blok', !!slab); });
				return slab;
			}
			function opozori() {
				var n = document.getElementById('noriks-rv-obv');
				if (!n) { return; }
				try { n.scrollIntoView({ block: 'center', behavior: 'smooth' }); } catch (e) {}
				n.classList.remove('je-utrip'); void n.offsetWidth; n.classList.add('je-utrip');
			}
			oznaci();
			box.addEventListener('change', function () { setTimeout(stanje, 0); }, true);
			box.addEventListener('click', function () { setTimeout(function () { oznaci(); stanje(); }, 40); setTimeout(posivi, 250); }, true);
			document.addEventListener('click', function (e) {
				var g = e.target && e.target.closest ? e.target.closest('.single_add_to_cart_button') : null;
				if (!g) { return; }
				if (stanje()) { e.preventDefault(); e.stopImmediatePropagation(); opozori(); }
			}, true);
			var f = document.querySelector('form.cart');
			if (f) { f.addEventListener('submit', function (e) { if (stanje()) { e.preventDefault(); e.stopImmediatePropagation(); opozori(); } }, true); }
			stanje();
			setTimeout(function () { oznaci(); stanje(); }, 600);       // po sinhronizaciji velikosti in alternativnih izbirnikih
		}
		if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', zazeni); } else { zazeni(); }
	})();
	</script>
	<?php
}, 99 );

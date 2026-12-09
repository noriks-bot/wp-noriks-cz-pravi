<?php
/**
 * 6 izdelkov, prenesenih s HR 3. 12. 2026 (CZ): Comfort (tank), UtilityPants, PureTitan, ShapeBody (gordura), Leash, KneeSleeve.
 * Tabele velikosti (zavihek + modal) in cena tave po premeru. Samo barve in velikosti, ki so v dobavi.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! function_exists( 'noriks_port6_tip' ) ) {
	function noriks_port6_tip( $product_id = null ) {
		if ( ! function_exists( 'noriks_is_type' ) ) { return ''; }
		foreach ( array( 'tank', 'utilitypants', 'puretitan', 'gordura', 'leash', 'kneesleeve', 'grandpa', 'straw' ) as $t ) {
			if ( noriks_is_type( $t, $product_id ) ) { return $t; }
		}
		return '';
	}

	function noriks_port6_tabela( $product_id = null ) {
		$t = array(
			'tank' => array(
				'uvod' => 'Velikost zvolte podle <strong>obvodu přes prsa</strong> – měřte metrem přes nejvýraznější část prsou.',
				'glava' => array( 'Velikost', 'Obvod přes prsa' ),
				'vrstice' => array( array( 'S', '84 – 89 cm' ), array( 'M', '89 – 97 cm' ), array( 'L', '97 – 104 cm' ), array( 'XL', '104 – 112 cm' ), array( '2XL', '112 – 119 cm' ), array( '3XL', '119 – 127 cm' ) ),
				'opomba' => 'Mezi dvěma velikostmi? Pro volnější střih zvolte větší, pro pevnější oporu menší.',
			),
			'kneesleeve' => array(
				'uvod' => 'Velikost zvolte podle <strong>obvodu stehna</strong> – změřte ho metrem v nejširším místě stehna.',
				'glava' => array( 'Velikost', 'Obvod stehna' ),
				'vrstice' => array( array( 'S', '35 – 45 cm' ), array( 'M', '46 – 50 cm' ), array( 'L', '51 – 57 cm' ), array( 'XL', '58 – 63 cm' ), array( '2XL', '64 – 69 cm' ), array( '3XL', '70 – 75 cm' ) ),
				'opomba' => 'Mezi dvěma velikostmi? Vezměte si menší.',
			),
			'gordura' => array(
				'uvod' => 'Body se dodává v <strong>šesti velikostech</strong>, od S do 3XL.',
				'glava' => array( 'Velikost', 'Konfekční velikost (EU)' ),
				'vrstice' => array( array( 'S', '36 – 38' ), array( 'M', '38 – 40' ), array( 'L', '40 – 42' ), array( 'XL', '42 – 44' ), array( '2XL', '44 – 46' ), array( '3XL', '46 – 48' ) ),
				'opomba' => 'Zvolte velikost, kterou běžně nosíte.',
			),
			'puretitan' => array(
				'uvod' => 'Pánev se dodává ve třech průměrech – vyberte podle <strong>počtu osob, pro které vaříte</strong>.',
				'glava' => array( 'Průměr', 'Pro koho' ),
				'vrstice' => array( array( '26 cm', '3 vejce · 1–2 porce – pro rychlé každodenní vaření' ), array( '28 cm', '5 vajec · 2–3 porce – nejčastější volba na každý den' ), array( '30 cm', '8 vajec · 3–4 porce – pro rodinu a větší jídla' ) ),
				'opomba' => '',
			),
			'utilitypants' => array(
				'uvod' => '<strong>Střih: běžný až úzký.</strong> Pokud jste mezi dvěma velikostmi, <strong>doporučujeme větší velikost</strong>. Všechny míry jsou v cm.',
				'glava' => array( 'Velikost', 'Pas', 'Boky', 'Výška', 'Délka', 'Vnitřní délka nohavice' ),
				'vrstice' => array( array( 'S', '78–82', '94–98', '170–175', '102', '76,2' ), array( 'M', '82–86', '98–102', '175–180', '104', '77' ), array( 'L', '86–91', '102–107', '180–185', '106', '77,8' ), array( 'XL', '91–96', '107–112', '185–190', '108', '78,6' ), array( '2XL', '96–102', '112–118', '185–190', '110', '79,4' ), array( '3XL', '102–107', '119–125', '190–195', '111', '80,2' ) ),
				'opomba' => '<strong>Pas:</strong> obvod v polovině mezi horním okrajem pánevní kosti a spodním okrajem žeber. <strong>Boky:</strong> přes nejširší část, asi 4 cm pod zipem. <strong>Vnitřní délka nohavice:</strong> od rozkroku ke kotníku (míra kalhot, ne těla).',
			),
		);
		$k = noriks_port6_tip( $product_id );
		return isset( $t[ $k ] ) ? $t[ $k ] : array();
	}

	/** PureTitan: cena na kos po premeru => array( redna, array( 1 kos, 2 kosa, 3 kosi ) ). Paket = vsota cen na kos izbranih premerov. */
	function noriks_puretitan_cene() {
		return array(
			'26 cm' => array( 2919, array( 1459, 1169, 1019 ) ),
			'28 cm' => array( 3159, array( 1579, 1259, 1119 ) ),
			'30 cm' => array( 3399, array( 1699, 1359, 1189 ) ),
		);
	}
}
